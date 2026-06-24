<?php

class ExamMeritlistController extends BaseController {

	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.exam.meritlist');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);
	}


	public function index() {

		$title = 'Easy SchoolMate - Merit List';
		$breadcrumb = 'exam.meritlist.index:Merit List|Dashboard';
		$result_meritlists = ResultMerit::orderBy('id', 'DESC')->paginate(Esm::paginate());

		//Search Form List
		//$year_lists = ['' => 'Select Year'] + ConfigMerit::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');		
		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name', 'id');	
		$section_lists = ['' => 'Select section'] + Section::orderBy('id')->lists('name', 'id');
		$exam_lists = ['' => 'Select exam'] + Exam::orderBy('id')->lists('name', 'id');

		return View::make('exam.meritlist.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withResult_meritlists($result_meritlists)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withExam_lists($exam_lists)
					->withYear_lists($year_lists);
	}


	public function indexOld() {

		$title = 'Easy SchoolMate - Merit List';
		$breadcrumb = 'exam.meritlist.index:Merit List|Dashboard';
		$config_meritlists = ConfigMerit::orderBy('id', 'DESC')->paginate(Esm::paginate());

		//Search Form List
		$year_lists = ['' => 'Select Year'] + ConfigMerit::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');		
		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name', 'id');	
		$section_lists = ['' => 'Select section'] + Section::orderBy('id')->lists('name', 'id');
		$exam_lists = ['' => 'Select exam'] + Exam::orderBy('id')->lists('name', 'id');

		return View::make('exam.meritlist.indexold')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withConfig_meritlists($config_meritlists)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withExam_lists($exam_lists)
					->withYear_lists($year_lists);
	}
	

	public function create() {

		$title = 'Easy SchoolMate - Generate Merit List Form';
		$breadcrumb = 'exam.meritlist.index:Merit List|Generate Merit List';
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name', 'id');
		$department_lists = ['' => 'Select department'];
		$section_lists = ['' => 'Select section'];
		$exam_lists = ['' => 'Select exam'];

		//Academic Year dropdown list
		$academic_years_list = [];
		$academic_years_list[''] = 'Select academic year';
		$current_year = date('Y');
		$initial_year = $current_year -1;
		$final_year = $current_year + 1;

		foreach(range($initial_year, $final_year) as $index) :
			$academic_years_list[$index] = $index;
		endforeach;	

		return View::make('exam.meritlist.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withExam_lists($exam_lists)
					->withAcademic_years_list($academic_years_list);
	}


	public function store() {

		$data = Input::all();
		$validation = ConfigMerit::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withErrors($validation);			
		endif;	

		$academic_year = Input::get('academic_year');

		$classe_id = Input::get('classe_id');
		$class = Classe::whereId($classe_id)->first();
		$class_percentage_rule = 33;
		$percentage_pass_value = PassPercentageValue::whereClasse_id($class->id)->pluck('percentage_pass_val');
		if(isset($percentage_pass_value)) :
			$class_percentage_rule = $percentage_pass_value;
		endif;		

		$department_id = Input::get('department_id');
		$department = Department::whereId($department_id)->first();

		$section_id = Input::get('section_id');
		$section = Section::whereId($section_id)->first();

		$exam_id = Input::get('exam_id');
		$exam = Exam::whereId($exam_id)->first();

		$config_merit_exists = ConfigMerit::whereAcademic_year($academic_year)
											->whereClasse_id($classe_id)
											->whereDepartment_id($department_id)
											->whereSection_id($section_id)
											->whereExam_id($exam_id)
											->count();

		if($config_merit_exists > 0) :
			$error_message = 'The merit list is already generated';
			return Redirect::back()->withError_message($error_message);
		endif;	

		// What are those subjects?
        $subjects = Subject::join('classe_subject', 'classe_subject.subject_id', '=', 'subjects.id')
							->where(function($query) use ($classe_id, $department_id) {

								if(isset($classe_id) && $classe_id != '') :
									$query->whereClasse_id($classe_id);
								endif;

								if(isset($department_id) && $department_id != '') :
									$query->whereDepartment_id($department_id);
								endif;

							})->select('subjects.*')->orderBy('id')->get();


		$not_submitted_subjects = [];

		if($exam_id != 0) :

			foreach($subjects as $subject) :
				$config_mark_exist = ConfigMark::whereAcademic_year($academic_year)
												->whereClasse_id($classe_id)
												->whereDepartment_id($department_id)
												->whereSection_id($section_id)
												->whereExam_id($exam_id)
												->whereSubject_id($subject->id)
												->count();

				if($config_mark_exist == 0) :
					$not_submitted_subjects[] = $subject->id;
				endif;								
			endforeach;

			$total_non_submitted = count($not_submitted_subjects);

			if($total_non_submitted > 0) :

				$error_message = '';
				$i = 0;
				foreach($not_submitted_subjects as $not_submitted_subject) :
					if(++$i == $total_non_submitted) :
						$error_message .= ucfirst(Subject::whereId($not_submitted_subject)->pluck('name')) . ' ';
					else :
						$error_message .= ucfirst(Subject::whereId($not_submitted_subject)->pluck('name')) . ', ';				
					endif;
				endforeach;	

				if($total_non_submitted == 1) :
					$error_message .= 'marks is not submitted';
				endif;	

				if($total_non_submitted > 1) :
					$error_message .= 'marks are not submitted';
				endif;
				return Redirect::back()->withError_message($error_message);
			endif;	

			// What are those students
			$academic_infos = AcademicInfo::where(function($query) use ($academic_year,$classe_id, $department_id, $section_id) {
												if(isset($academic_year) && $academic_year != '') :
													$query->whereAcademic_year($academic_year);
												endif;	

												if(isset($classe_id) && $classe_id != '') :
													$query->whereClasse_id($classe_id);
												endif;	

												if(isset($department_id) && $department_id != '') :
													$query->whereDepartment_id($department_id);
												endif;	

												if(isset($section_id) && $section_id != '') :
													$query->whereSection_id($section_id);
												endif;												
											})->orderBy('roll')->get();					

			// Insert Config Merit
			$config_merit = new ConfigMerit;
			$config_merit->academic_year = $academic_year;
			$config_merit->classe_id = $classe_id;
			$config_merit->department_id = $department_id;
			$config_merit->section_id = $section_id;
			$config_merit->exam_id = $exam_id;
			$config_merit->save();

			$configmerit_id = $config_merit->id;

			foreach($academic_infos as $academic_info) :

				$student_subjects = [];

				$uncount_sub = UncountSubject::whereClasse_id($class->id)->whereDepartment_id($department->id)->get();
				$uncount_sub_exit = UncountSubject::whereClasse_id($class->id)->whereDepartment_id($department->id)->count();

				$un_cat_total_mark = 0;
				$un_sub_gpa = 0;
				$uncount_sub_count = 0;
				if($uncount_sub_exit > 0) :	
					foreach ($uncount_sub as $key => $value) {
						$uncount_sub_count++;
						$unct = ConfigMark::whereAcademic_year($academic_info->academic_year)
		    									->whereClasse_id($class->id)
		    									->whereDepartment_id($department->id)
		    									->whereSection_id($academic_info->section_id)
		    									->whereExam_id($exam->id)
		    									->whereSubject_id($value->subject_id)
		    									->first();
						$unmark = Mark::whereAcademicinfo_id($academic_info->id)
			        							->whereConfigmark_id($unct->id)
			        							->sum('converted_mark');	
	        	$un_sub_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($value->subject_id)->get();
	        	// return $un_sub_total;
	        	$this_tot = 0;
	        	foreach ($un_sub_total as $key => $val) {
	        		$this_tot += $val->particle_convert;
	        	}
	        	// return $this_tot;
	        	$un_sub_gpa_list = Esm::gradePoint($unmark, $this_tot);
	        	$un_sub_gpa += $un_sub_gpa_list['point'];
	        	$un_cat_total_mark += $unmark;														
			    }
		    endif;

				foreach($subjects as $subject) :

					$configmark_id = ConfigMark::whereAcademic_year($academic_year)
												->whereClasse_id($classe_id)
												->whereDepartment_id($department_id)
												->whereSection_id($section_id)
												->whereExam_id($exam_id)
												->whereSubject_id($subject->id)
												->pluck('id');

					$mark_exists = Mark::whereConfigmark_id($configmark_id)
											->whereAcademicinfo_id($academic_info->id)
											->count();

					if($mark_exists > 0) :
						$student_subjects[] = $subject->id;
					endif;
				endforeach;	

				$student_total_mark = Mark::join('config_marks', 'marks.configmark_id', '=', 'config_marks.id')
													->where(function($query) use ($academic_info, $exam_id) {

														if(isset($academic_info) && $academic_info !='') :
															$query->whereAcademicinfo_id($academic_info->id);
														endif;	

														if(isset($exam_id) && $exam_id != '') :
															$query->whereExam_id($exam_id);
														endif;	

													})->sum('converted_mark');

				// Calculate Optional
				$minus_value = 0;
				if($class->has_optional_subject == 1) :
					$fourth_subject_id = FourthSubject::whereAcademicinfo_id($academic_info->id)->pluck('subject_id');	
					if(isset($fourth_subject_id) && in_array($fourth_subject_id, $student_subjects)) :
						$this_total_mark = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department_id)->whereSubject_id($fourth_subject_id)->sum('particle_convert');
		    			$config_4th = ConfigMark::whereAcademic_year($academic_info->academic_year)
		    									->whereClasse_id($academic_info->classe_id)
		    									->whereDepartment_id($academic_info->department_id)
		    									->whereSection_id($academic_info->section_id)
		    									->whereExam_id($exam_id)
		    									->whereSubject_id($fourth_subject_id)
		    									->first();
						$this_subject_total = Mark::whereAcademicinfo_id($academic_info->id)
			        							->whereConfigmark_id($config_4th->id)
			        							->sum('converted_mark');
						$is_it_paper = PaperSubject::whereSubject_id($fourth_subject_id)->count();		        							
						if($is_it_paper == 0) :
							$fourty_percent = $this_total_mark * (40/100);
							if($this_subject_total <= $fourty_percent) :
								$minus_value = $this_subject_total;
							endif;	
							if($this_subject_total > $fourty_percent) :
								$minus_value = $fourty_percent;
							endif;	
						endif;

						if($is_it_paper > 0) :
							$parent_id = PaperSubject::whereSubject_id($fourth_subject_id)->pluck('parentsubject_id');
							$paper_subjects = PaperSubject::whereParentsubject_id($parent_id)->get();
							
							$get_total_paper = 0;
							$paper_total = 0;
							foreach($paper_subjects as $paper_subject) :
								$paper_config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department_id)->whereSection_id($academic_info->section_id)->whereExam_id($exam_id)->whereSubject_id($paper_subject->subject_id)->first(); 
								$this_paper_mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($paper_config_mark->id)->sum('converted_mark');
								$this_paper_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department_id)->whereSubject_id($paper_subject->subject_id)->sum('particle_convert'); 
								$get_total_paper += $this_paper_mark;
								$paper_total += $this_paper_total;
							endforeach;
							$fourty_percent = $paper_total * (40/100);
							if($get_total_paper <= $fourty_percent) :
								$minus_value = $get_total_paper;
							endif;	
							if($get_total_paper > $fourty_percent) :
								$minus_value = $fourty_percent;
							endif;	
						endif;
					endif;
				endif;
				// End Calculation Optional

				$student_total_mark = $student_total_mark - $minus_value - $un_cat_total_mark;			

				$parent_subject_list = []; 
        $this_student_fails = [];
        $this_student_points = 0;
        $subject_count = 0;  		

        foreach($student_subjects as $student_subject) :

        	$uncount_sub_cnt = UncountSubject::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSubject_id($student_subject)->count();

          $is_it_paper = PaperSubject::whereSubject_id($student_subject)->count();

          if($is_it_paper == 0) :

            $this_subject_fails = [];
            $this_subject_total = 0;
            $subject_total = 0;                 
            $this_subject_has = 1;

            $this_total_mark = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($student_subject)->sum('particle_convert');
            $this_subject_particles = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($student_subject)->get(); 
            $config_mark = ConfigMark::whereAcademic_year($academic_info->academic_year)->whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSection_id($academic_info->section_id)->whereExam_id($exam_id)->whereSubject_id($student_subject)->first(); 

            $fourth_subject_class = '';
            if($class->has_optional_subject == 1) :
                $this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
                if($this_is_optional > 0) :
                    $fourth_subject_class = 'fourth-subject';
                endif;
            endif;  

            foreach($this_subject_particles as $this_subject_particle) :

              $pass_mark = $this_subject_particle->pass_particle_convert;
              $mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($config_mark->id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->first(); 

              if($mark->converted_mark == 0 || $mark->converted_mark != '') :

                  if($mark->converted_mark < $pass_mark) :
                    if($fourth_subject_class == '') :
                      $this_student_fails[] = 'fail';
                    endif;
                    $this_subject_fails[] = 'fail';
                  endif;  

                  if(is_numeric($mark->converted_mark)) :
                    $this_subject_total += $mark->converted_mark;
                    $subject_total += $this_subject_particle->particle_convert;
                  endif;

              else :  

                $this_subject_has = 0;

              endif;
            endforeach;

            if($this_subject_has == 1) :

              if($fourth_subject_class == '') :
                $subject_count++;
                $passing_limit = floor(($subject_total * $class_percentage_rule)/100);
                if($uncount_sub_cnt !=1) :
                  if($this_subject_total < $passing_limit) :
                      $this_student_fails[] = 'fail';
                      $this_subject_fails[] = 'fail';
                  endif;
                endif;
              endif;                                          

              if(count($this_subject_fails) > 0) :
                  $this_subject_total = 0;
              endif;  

                $grade_point = Esm::gradePoint(round($this_subject_total), round($this_total_mark));
                $show_single_point = $grade_point['point'];
                
                // Calculate Optional
                if($class->has_optional_subject == 1) :
                    $this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
                    if($this_is_optional > 0) :
                        
                        $fourty_percent = $this_total_mark * (40/100);
                        
                        $fourty_percent_grade_point = Esm::gradePoint($fourty_percent, $this_total_mark);

                        $minus_point = $fourty_percent_grade_point['point'];

                        if($grade_point['point'] <= $minus_point) :
                            $grade_point['point'] = 0;
                        endif;  

                        if($grade_point['point'] > $minus_point) :
                            $grade_point['point'] = $grade_point['point'] - $minus_point;
                        endif;  

                    endif;
                endif;          

                $this_student_points += $grade_point['point'];

            endif;

          else :

            $fourth_subject_class = '';
            if($class->has_optional_subject == 1) :

                $this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
                if($this_is_optional > 0) :
                    $fourth_subject_class = 'fourth-subject';
                endif;

                if($this_is_optional == 0) :
                  $parent_id = PaperSubject::whereSubject_id($student_subject)->pluck('parentsubject_id');
                  
                  $rest_papers = PaperSubject::whereParentsubject_id($parent_id)->where('subject_id', '!=', $student_subject)->get();                 
                  foreach($rest_papers as $rest_paper) :
                      $this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($rest_paper->subject_id)->count();
                      if($this_is_optional > 0) :
                          $fourth_subject_class = 'fourth-subject';
                          break;
                      endif;  
                  endforeach; 
                endif;  

            endif;              

            $paper_subject = PaperSubject::whereSubject_id($student_subject)->first();
            $parent_subject_id = $paper_subject->parentsubject_id;
            $parent_subject = ParentSubject::find($parent_subject_id);
            $this_counted_before = in_array($parent_subject->name, $parent_subject_list);
                
            if($this_counted_before == false) :

              $this_subject_fails = [];
              $this_subject_total = 0;
              $this_subject_total_mark = 0;
              $this_subject_has = 1;                      

              $papers_no = 0;
              foreach($student_subjects as $call_subject) :

                $is_this_paper = PaperSubject::whereSubject_id($call_subject)
                                            ->whereParentsubject_id($parent_subject_id)
                                            ->count();

                if($is_this_paper > 0) :

                  $this_total_mark = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($call_subject)->sum('particle_convert');
                  $this_subject_total_mark += $this_total_mark;
                  $this_subject_particles = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($call_subject)->get(); 
                  $config_mark = ConfigMark::whereAcademic_year($academic_info->academic_year)->whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSection_id($academic_info->section_id)->whereExam_id($exam_id)->whereSubject_id($call_subject)->first(); 

                  foreach($this_subject_particles as $this_subject_particle) :

                    $pass_mark = $this_subject_particle->pass_particle_convert;
                    $mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($config_mark->id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->first(); 

                    if($mark->converted_mark == 0 || $mark->converted_mark != '') :
                
                      $particle_total_mark = 0;
                      $particle_total_pass = 0;
                      $particle_total_total = 0;                              
                      $particular_xmparticle = $this_subject_particle->xmparticle_id;

                      foreach($student_subjects as $subject_find) :

                        $is_this_calculative = PaperSubject::whereSubject_id($subject_find)->whereParentsubject_id($parent_subject_id)->count();

                        if($is_this_calculative > 0) :

                          $pick_config_mark = ConfigMark::whereAcademic_year($academic_info->academic_year)->whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSection_id($academic_info->section_id)->whereExam_id($exam_id)->whereSubject_id($subject_find)->first();                     

                          $pick_mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($pick_config_mark->id)->whereXmparticle_id($particular_xmparticle)->first();

                          $pick_xmparticle = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($subject_find)->whereXmparticle_id($particular_xmparticle)->first(); 

                          if(isset($pick_mark) && isset($pick_xmparticle)) :
                              $particle_total_mark += $pick_mark->converted_mark;
                              $particle_total_pass += $pick_xmparticle->pass_particle_convert;
                              $particle_total_total += $pick_xmparticle->particle_convert;
                          endif;
                        endif;
                      endforeach; 

                      $paper_sumpass_particle = floor(($particle_total_total * $class_percentage_rule)/100);
                      if($uncount_sub_cnt!=1) :
                        if($particle_total_mark < $paper_sumpass_particle) :
                            $this_student_fails[] = 'fail';
                            $this_subject_fails[] = 'fail';
                        endif;
                      endif;

                      if(is_numeric($mark->converted_mark)) :
                          $this_subject_total += $mark->converted_mark;
                      endif;

                    else :  

                      $this_subject_has = 0;

                    endif;

                endforeach; 

                $papers_no++;

            endif;

	        endforeach; 

            if($this_subject_has == 1) :

                if($fourth_subject_class == '') :
                    $subject_count++;
                endif;

                if(count($this_subject_fails) > 0) :
                    $this_subject_total = 0;
                endif;  

                $grade_point = Esm::gradePoint($this_subject_total, $this_subject_total_mark);
                $show_single_point = $grade_point['point'];

	              // Calculate Optional
	              if($class->has_optional_subject == 1) :

	                  if($this_is_optional > 0) :

                      $parent_id = PaperSubject::whereSubject_id($student_subject)->pluck('parentsubject_id');

                      $paper_subjects = PaperSubject::whereParentsubject_id($parent_id)->get();

                      $paper_total = 0;
                      foreach($paper_subjects as $paper_subject) :
                          $paper_config_mark = ConfigMark::whereAcademic_year($academic_info->academic_year)->whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSection_id($academic_info->section_id)->whereExam_id($exam_id)->whereSubject_id($paper_subject->subject_id)->first(); 
                          $this_paper_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($paper_subject->subject_id)->sum('particle_convert'); 
                          $paper_total += $this_paper_total;
                      endforeach;

                      $fourty_percent = $paper_total * (40/100);

                      $fourty_percent_grade_point = Esm::gradePoint($fourty_percent, $paper_total);

                      $minus_point = $fourty_percent_grade_point['point'];

                      if($grade_point['point'] <= $minus_point) :
                          $grade_point['point'] = 0;
                      endif;  

                      if($grade_point['point'] > $minus_point) :
                          $grade_point['point'] = $grade_point['point'] - $minus_point;
                      endif;  

	                  endif;

	              endif;  

                $this_student_points += $grade_point['point'];

              endif;

            endif;

                $parent_subject_list[] = $parent_subject->name; 
          endif; 

        endforeach;

		        if(count($this_student_fails) > 0) :
		            $gpa = 0;
		        else : 
		            $gpa = Esm::gpa($this_student_points - $un_sub_gpa,$subject_count - $uncount_sub_count);
		        endif;

		        if($gpa == 0) :
		        	$pass = 0;
		        else :
		        	$pass = 1;
		        endif;

		        $merit = new Merit;
		        $merit->configmerit_id = $configmerit_id;
		        $merit->academicinfo_id = $academic_info->id;
		        $merit->total_mark = round($student_total_mark);
		        $merit->gpa = $gpa;
		        $merit->pass = $pass;
		        $merit->save();

			endforeach;	

			$message = 'You have successfully generated a new merit list';
			return Redirect::route('exam.meritlist.index')
							->withId($configmerit_id)
							->withMessage($message);

		endif;
		// End If exam id not equal to 0		

    // If All Exam is Selected
		if($exam_id == 0) :

			$classe_exams = ClasseExam::whereClasse_id($classe_id)->get();
			foreach($classe_exams as $classe_exam) :
				$configmerit = ConfigMerit::whereAcademic_year($academic_year)
											->whereClasse_id($classe_id)
											->whereDepartment_id($department_id)
											->whereSection_id($section_id)
											->whereExam_id($classe_exam->exam_id)
											->first();	
				if(!isset($configmerit)) :
					$error_message = 'The merit list of ' . Exam::whereId($classe_exam->exam_id)->pluck('name') . ' exam is not generated';
					return Redirect::back()->withError_message($error_message);
				endif;										
			endforeach;

			// What are those students
			$academic_infos = AcademicInfo::where(function($query) use ($academic_year,$classe_id, $department_id, $section_id) {
												if(isset($academic_year) && $academic_year != '') :
													$query->whereAcademic_year($academic_year);
												endif;	

												if(isset($classe_id) && $classe_id != '') :
													$query->whereClasse_id($classe_id);
												endif;	

												if(isset($department_id) && $department_id != '') :
													$query->whereDepartment_id($department_id);
												endif;	

												if(isset($section_id) && $section_id != '') :
													$query->whereSection_id($section_id);
												endif;												
											})->orderBy('roll')->get();	

			$exams = Exam::join('classe_exam', 'exams.id', '=', 'classe_exam.exam_id')
							->whereClasse_id($classe_id)
							->select('exams.*')
							->orderBy('id')
							->get();

			$exams_count = $exams->count();	

			// Insert Config Merit
			$config_merit = new ConfigMerit;
			$config_merit->academic_year = $academic_year;
			$config_merit->classe_id = $classe_id;
			$config_merit->department_id = $department_id;
			$config_merit->section_id = $section_id;
			$config_merit->exam_id = $exam_id;
			$config_merit->save();

			$configmerit_id = $config_merit->id;

			foreach($academic_infos as $academic_info) :

				$student_subjects = [];

				// Past new function
			    
				foreach($exams as $exam) :
					foreach($subjects as $subject) :
						$configmark_id = ConfigMark::whereAcademic_year($academic_year)
													->whereClasse_id($classe_id)
													->whereDepartment_id($department_id)
													->whereSection_id($academic_info->section_id)
													->whereExam_id($exam->id)
													->whereSubject_id($subject->id)
													->pluck('id');
						$mark_exists = Mark::whereConfigmark_id($configmark_id)
											->whereAcademicinfo_id($academic_info->id)
											->count();
						if($mark_exists > 0) :
							if(in_array($subject->id, $student_subjects) == false) :
								$student_subjects[] = $subject->id;
							endif;
						endif;
					endforeach;	
				endforeach;	

				$xmparticle_count = Xmparticle::count();
				$xmparticles = Xmparticle::get();		
				
				// Calculate Overall Student Total Mark
				$overall_student_total = 0;
				$overall_get_4th = 0;
				$overall_have_4th = 0;

				foreach($exams as $exam) :

					$xm_id = $exam->id;

					$student_total_mark = Mark::join('config_marks', 'marks.configmark_id', '=', 'config_marks.id')
												->where(function($query) use ($academic_info, $xm_id) {

													if(isset($academic_info) && $academic_info !='') :
														$query->whereAcademicinfo_id($academic_info->id);
													endif;	

													if(isset($xm_id) && $xm_id != '') :
														$query->whereExam_id($xm_id);
													endif;	

												})->sum('converted_mark');

					//Minus Uncountable All Exams Subjects Marks
					$uncount_sub = UncountSubject::whereClasse_id($classe_id)->whereDepartment_id($department_id)->get();

					$uncount_sub_exit = UncountSubject::whereClasse_id($classe_id)->whereDepartment_id($department_id)->count();
					
					$tot_uncountable = 0;
					$un_sub_gpa = 0;
					$uncount_sub_count = 0;
					
					if($uncount_sub_exit > 0) :	
						foreach ($uncount_sub as $key => $value) :
							$un_cat_total_mark = 0;
							$uncc = 0;
							foreach($exams as $exam2) :

								$uncount_sub_count++;
								$unct = ConfigMark::whereAcademic_year($academic_info->academic_year)
				    									->whereClasse_id($academic_info->classe_id)
				    									->whereDepartment_id($academic_info->department_id)
				    									->whereSection_id($academic_info->section_id)
				    									->whereExam_id($exam2->id)
				    									->whereSubject_id($value->subject_id)
				    									->first();
			    									
								$unmark = Mark::whereAcademicinfo_id($academic_info->id)
				        							->whereConfigmark_id($unct->id)
				        							->sum('converted_mark');	
			        	$un_sub_total = ConfigExamParticle::whereClasse_id($academic_info->classe_id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($value->subject_id)->get();
			        	
			        	$this_tot = 0;
			        	foreach ($un_sub_total as $val) :
			        		$this_tot += $val->total;
			        	endforeach;
			        	$uncc += $this_tot;
			        				        	
			        	$un_cat_total_mark += $unmark;      
	        		endforeach;

					      $un_sub_gpa_list = Esm::gradePoint($un_cat_total_mark, $uncc);
					      $un_sub_gpa += $un_sub_gpa_list['point'];
					      $tot_uncountable += $un_cat_total_mark;
				    endforeach;			    
					    
			    endif; 


					// Calculate Optional
					$minus_value = 0;
					if($class->has_optional_subject == 1) :
						$fourth_subject_id = FourthSubject::whereAcademicinfo_id($academic_info->id)->pluck('subject_id');	
						if(isset($fourth_subject_id) && in_array($fourth_subject_id, $student_subjects)) :
							$this_total_mark = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department_id)->whereSubject_id($fourth_subject_id)->sum('particle_convert');
			    			$config_4th = ConfigMark::whereAcademic_year($academic_info->academic_year)
			    									->whereClasse_id($academic_info->classe_id)
			    									->whereDepartment_id($academic_info->department_id)
			    									->whereSection_id($academic_info->section_id)
			    									->whereExam_id($xm_id)
			    									->whereSubject_id($fourth_subject_id)
			    									->first();
							$this_subject_total = Mark::whereAcademicinfo_id($academic_info->id)
				        							->whereConfigmark_id($config_4th->id)
				        							->sum('converted_mark');
							$is_it_paper = PaperSubject::whereSubject_id($fourth_subject_id)->count();		        							
							if($is_it_paper == 0) :
								$overall_get_4th += $this_subject_total;
								$overall_have_4th += $this_total_mark;							
							endif;

							if($is_it_paper > 0) :
								$parent_id = PaperSubject::whereSubject_id($fourth_subject_id)->pluck('parentsubject_id');
								$paper_subjects = PaperSubject::whereParentsubject_id($parent_id)->get();
								$get_total_paper = 0;
								$paper_total = 0;
								foreach($paper_subjects as $paper_subject) :
									$paper_config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department_id)->whereSection_id($academic_info->section_id)->whereExam_id($xm_id)->whereSubject_id($paper_subject->subject_id)->first(); 
									$this_paper_mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($paper_config_mark->id)->sum('converted_mark');
									$this_paper_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department_id)->whereSubject_id($paper_subject->subject_id)->sum('particle_convert'); 
									$get_total_paper += $this_paper_mark;
									$paper_total += $this_paper_total;
								endforeach;
								$overall_get_4th = $get_total_paper;
								$overall_have_4th = $paper_total;								
							endif;
						endif;
					endif;
					// End Calculation Optional

					$overall_student_total += $student_total_mark;

				endforeach; 
				// Exam endforeach for finding student total

				if($class->has_optional_subject == 1) :
					$fourty_percent = $overall_have_4th * (40/100);
					if($overall_get_4th <= $fourty_percent) :
						$minus_value = $overall_get_4th;
					endif;	
					if($overall_get_4th > $fourty_percent) :
						$minus_value = $fourty_percent;
					endif;

					$overall_student_total = $overall_student_total - $minus_value ;
				endif;	

	        $subjects_mark_array = [];
	        $subjects_total_array = [];
	        foreach($student_subjects as $student_subject) :

	        	$this_subject_total = 0;

						$subject_total = ConfigExamParticle::whereClasse_id($academic_info->classe_id)
															->whereDepartment_id($academic_info->department_id)
															->whereSubject_id($student_subject)
															->sum('particle_convert');

						$all_over_subject_total = $subject_total * $exams_count;								
		       		
	       		foreach($exams as $exam) :
							$config_mark = ConfigMark::whereAcademic_year($academic_info->academic_year)
													->whereClasse_id($academic_info->classe_id)
													->whereDepartment_id($academic_info->department_id)
													->whereSection_id($academic_info->section_id)
													->whereExam_id($exam->id)
													->whereSubject_id($student_subject)
													->first();

							foreach($xmparticles as $xmparticle) :
	                $this_particle_mark = Mark::whereAcademicinfo_id($academic_info->id)
	                                            ->whereConfigmark_id($config_mark->id)
	                                            ->whereXmparticle_id($xmparticle->id)
	                                            ->pluck('converted_mark');	

	                $this_particle_total = ConfigExamParticle::whereClasse_id($academic_info->classe_id)
	                                                        ->whereDepartment_id($academic_info->department_id)
	                                                        ->whereSubject_id($student_subject)
	                                                        ->whereXmparticle_id($xmparticle->id)
	                                                        ->pluck('particle_convert');   

									if(isset($this_particle_mark)) :
										$this_subject_total += $this_particle_mark;
									endif;   
									                                                        		                                            				
							endforeach;	// Xmparticle endforeach					
	       		endforeach;	// Exam endforeach

		       		$subjects_mark_array[$student_subject] = $this_subject_total;
		       		$subjects_total_array[$student_subject] = $all_over_subject_total;

	        endforeach;	//Student Subject endforeach	

		        $parent_subject_list = []; 
		        $this_student_fails = [];
		        $this_student_points = 0;
		        $subject_count = 0; 

		        foreach($student_subjects as $student_subject) :

		        	$uncount_sub_cnt = UncountSubject::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSubject_id($student_subject)->count();

		            $is_it_paper = PaperSubject::whereSubject_id($student_subject)->count();	        	

		            if($is_it_paper == 0) :

		                $this_subject_fails = [];	            	

		                $fourth_subject_class = '';
		                if($class->has_optional_subject == 1) :
		                    $this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
		                    if($this_is_optional > 0) :
		                        $fourth_subject_class = 'fourth-subject';
		                    endif;
		                endif;  	            	

		            	$this_subject_total = $subjects_mark_array[$student_subject];
		            	$this_total_mark = $subjects_total_array[$student_subject];

                  if($fourth_subject_class == '') :
                      $subject_count++;
                      $passing_limit = floor(($this_total_mark * $class_percentage_rule)/100);
                      if($uncount_sub_cnt != 1) :

	                      // Check Pass particle mark /
	                      $config_mark_id1 = ConfigMark::whereAcademic_year($academic_year)
															->whereClasse_id($classe_id)
															->whereDepartment_id($department_id)
															->whereSection_id($section_id)
															->whereExam_id($exams[0]->id)
															->whereSubject_id($student_subject)
															->pluck('id');
												$config_mark_id2 = ConfigMark::whereAcademic_year($academic_year)
															->whereClasse_id($classe_id)
															->whereDepartment_id($department_id)
															->whereSection_id($section_id)
															->whereExam_id($exams[1]->id)
															->whereSubject_id($student_subject)
															->pluck('id');			
												$this_subject_config_mark = ConfigExamParticle::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSubject_id($student_subject)->get();

												foreach ($this_subject_config_mark as  $this_conf):
											
													$xm1_conv_mark = Mark::whereAcademicinfo_id($academic_info->id)
				        							->whereConfigmark_id($config_mark_id1)->whereXmparticle_id($this_conf->xmparticle_id)
				        							->pluck('mark');

				        					$xm_2conv_mark = Mark::whereAcademicinfo_id($academic_info->id)
				        							->whereConfigmark_id($config_mark_id2)->whereXmparticle_id($this_conf->xmparticle_id)
				        							->pluck('mark');

		        							if($this_conf->pass != 0) :
			        							if(($xm1_conv_mark + $xm_2conv_mark) < ($this_conf->pass*2)):
			        								 $this_student_fails[] = 'fail';
			        								 $this_subject_fails[] = 'fail';
			        							endif;	 
		        							endif;
												endforeach;
												// End Check Pass particle mark /

                        if($this_subject_total < $passing_limit) :
                            $this_student_fails[] = 'fail';
                            $this_subject_fails[] = 'fail';
                        endif;
	                    endif;
                  endif;      

                  if(count($this_subject_fails) > 0) :
                      $this_subject_total = 0;
                  endif;   

                  $grade_point = Esm::gradePoint(round($this_subject_total), round($this_total_mark));
                  $show_single_point = $grade_point['point'];   
	                    
                  // Calculate Optional
                  if($class->has_optional_subject == 1) :
                      $this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
                      if($this_is_optional > 0) :
                          
                          $fourty_percent = $this_total_mark * (40/100);
                          
                          $fourty_percent_grade_point = Esm::gradePoint($fourty_percent, $this_total_mark);

                          $minus_point = $fourty_percent_grade_point['point'];

                          if($grade_point['point'] <= $minus_point) :
                              $grade_point['point'] = 0;
                          endif;  

                          if($grade_point['point'] > $minus_point) :
                              $grade_point['point'] = $grade_point['point'] - $minus_point;
                          endif;  

                      endif;
                  endif;  
	                    
	                $this_student_points += $grade_point['point'];                                                          

		            else :

	                $paper_subject = PaperSubject::whereSubject_id($student_subject)->first();
	                $parent_subject_id = $paper_subject->parentsubject_id;
	                $parent_subject = ParentSubject::find($parent_subject_id);
	                $this_counted_before = in_array($parent_subject->name, $parent_subject_list);

			         		$this_subject_total = 0;
			         		$this_total_mark = 0;

	                if($this_counted_before == false) :	

                  $this_subject_fails = [];
	                $fourth_subject_class = '';
	                if($class->has_optional_subject == 1) :
	                    $this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
	                    if($this_is_optional > 0) :
	                        $fourth_subject_class = 'fourth-subject';
	                    endif;
	                    if($this_is_optional == 0) :
	                        $parent_id = PaperSubject::whereSubject_id($student_subject)->pluck('parentsubject_id');
	                        $rest_papers = PaperSubject::whereParentsubject_id($parent_id)->where('subject_id', '!=', $student_subject)->get();                 
	                        foreach($rest_papers as $rest_paper) :
	                            $this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($rest_paper->subject_id)->count();
	                            if($this_is_optional > 0) :
	                                $fourth_subject_class = 'fourth-subject';
	                                break;
	                            endif;  
	                        endforeach; 
	                    endif;
		                endif;  	                	

                  foreach($student_subjects as $call_subject) :

                    $is_this_paper = PaperSubject::whereSubject_id($call_subject)
                                                ->whereParentsubject_id($parent_subject_id)
                                                ->count();

                    if($is_this_paper > 0) :
					         		$this_subject_total += $subjects_mark_array[$call_subject];
					         		$this_total_mark += $subjects_total_array[$call_subject];                       	
                    endif;	                                                    

                  endforeach;	     

                  if($fourth_subject_class == '') :
                      $subject_count++;
                      $passing_limit = floor(($this_total_mark * $class_percentage_rule)/100);
                      if($uncount_sub_cnt != 1) :
                        if($this_subject_total < $passing_limit) :
                            $this_student_fails[] = 'fail';
                            $this_subject_fails[] = 'fail';
                        endif;
                      endif;
                  endif;  	
                  
                  if(count($this_subject_fails) > 0) :
                      $this_subject_total = 0;
                  endif; 	

                  $grade_point = Esm::gradePoint(round($this_subject_total), round($this_total_mark));
                  $show_single_point = $grade_point['point'];	                     
                  
                    // Calculate Optional
                    if($class->has_optional_subject == 1) :
                        if($this_is_optional > 0) :	   
                          $fourty_percent = $this_total_mark * (40/100);
                          
                          $fourty_percent_grade_point = Esm::gradePoint($fourty_percent, $this_total_mark);

                          $minus_point = $fourty_percent_grade_point['point'];

                          if($grade_point['point'] <= $minus_point) :
                              $grade_point['point'] = 0;
                          endif;  

                          if($grade_point['point'] > $minus_point) :
                              $grade_point['point'] = $grade_point['point'] - $minus_point;
                          endif;  
                        endif;
                    endif;  

	                	$this_student_points += $grade_point['point'];
	                	$parent_subject_list[] = $parent_subject->name;	            	

		            	endif; // if this counted before

		            endif; // if it is paper == 0	

		        endforeach;

		        // return $this_student_fails;
		        if(count($this_student_fails) > 0) :
		            $gpa = 0;
		        else : 
		        {
		        	$this_student_points = $this_student_points - $un_sub_gpa;
		      		$subject_count = $subject_count - $uncount_sub_exit;
		          $gpa = Esm::gpa($this_student_points,$subject_count);
		        }
		        endif;	  

		        if($gpa == 0) :
		        	$pass = 0;
		        else :
		        	$pass = 1;
		        endif;
		        //$merit->total_mark = $overall_student_total-$tot_uncountable;

		        $merit = new Merit;
		        $merit->configmerit_id = $configmerit_id;
		        $merit->academicinfo_id = $academic_info->id;
		        $merit->total_mark = $overall_student_total - $tot_uncountable;
		        $merit->gpa = $gpa;
		        $merit->pass = $pass;
		        $merit->save();	  			

			endforeach;
			// Academic Infos endforeach	

			$message = 'You have successfully generated a new merit list';
			return Redirect::route('exam.meritlist.index')
							->withId($configmerit_id)
							->withMessage($message);																			
			
		endif;		

	}


	public function show($id) {

		$exist = ResultMerit::whereId($id)->count();

		if ($exist == 0) :
			$error_message = 'There is no merit list with this id';
			return Redirect::route('exam.meritlist.index')->withError_message($error_message);
		endif;	

		$result_meritlist = ResultMerit::whereId($id)->first();
		$result_totals = ResultTotal::whereResult_merit_id($id)->get();

		if ($result_meritlist->exam_id > 0)
		{
			$exam= Exam::whereId($result_meritlist->exam_id)->first();
			$exam_name = $exam->name;
			$result_merit_sections = ResultTotal::join('academic_infos','academic_infos.id','=','result_totals.academicinfo_id')
												->join('students','students.id','=','academic_infos.student_id')
												->where('academic_infos.department_id','=',$result_meritlist->department_id)
                        ->where('academic_infos.section_id','=',$result_meritlist->section_id)
                        ->where('academic_infos.classe_id','=',$result_meritlist->classe_id)
                        ->where('result_totals.exam_id','=',$result_meritlist->exam_id)
                        ->where('academic_infos.academic_year','=',$result_meritlist->academic_year)
                        ->selectRaw('*')
                        ->orderBy('result_totals.accumulate_gpa','DSC')  
                        ->orderBy('result_totals.total_mark','DSC')
                        ->orderBy('academic_infos.roll','ASC')
                        ->get();
		}
		else {
			$exam_name = "Final Exam";
			$result_merit_sections = ResultFinal::join('academic_infos','academic_infos.id','=','result_finals.academicinfo_id')
												->join('students','students.id','=','academic_infos.student_id')
												->where('academic_infos.department_id','=',$result_meritlist->department_id)
                        ->where('academic_infos.section_id','=',$result_meritlist->section_id)
                        ->where('academic_infos.classe_id','=',$result_meritlist->classe_id)
                        ->where('result_finals.exam_id','=',$result_meritlist->exam_id)
                        ->where('academic_infos.academic_year','=',$result_meritlist->academic_year)
                        ->selectRaw('*')
                        ->orderBy('result_finals.accumulate_gpa','DSC')  
                        ->orderBy('result_finals.total_mark','DSC')
                        ->orderBy('academic_infos.roll','ASC')
                        ->get();
              
		}
			
		$title = 'Easy SchoolMate - ' . $result_meritlist->classe->name . ' - ' . $result_meritlist->department->name . ' - '  . $result_meritlist->section->name . ' - ' . $exam_name . ' - ' . $result_meritlist->academic_year . ' - Merit List';
		$breadcrumb = 'exam.meritlist.index:Merit List| ' . $exam_name . ' - ' . $result_meritlist->academic_year . ' - Merit List';

		// get pagination page
		$count = ConfigMerit::where('id', '>=', $id)->count();
		$page = ceil($count/Esm::paginate());
		$based = "GPA";
		return View::make('exam.meritlist.show')
					->withTitle($title)	
					->withExam_name($exam_name)	
					->withBreadcrumb($breadcrumb)
					->withBased($based)
					->withResult_meritlist($result_meritlist)
					->withId($id)
					->withResult_merit_sections($result_merit_sections)
					->withPage($page);		

	}

	public function RemarksAdd($id) {
		
		$exist = ResultMerit::whereId($id)->count();

		if ($exist == 0) :
			$error_message = 'There is no merit list with this id';
			return Redirect::route('exam.meritlist.index')->withError_message($error_message);
		endif;	

		$result_meritlist = ResultMerit::whereId($id)->first();
		$result_totals = ResultTotal::whereResult_merit_id($id)->get();

		if ($result_meritlist->exam_id > 0)
		{
			$exam = Exam::whereId($result_meritlist->exam_id)->first();
			$exam_name = $exam->name;
			$result_merit_sections = ResultTotal::join('academic_infos','academic_infos.id','=','result_totals.academicinfo_id')
												->join('students','students.id','=','academic_infos.student_id')
												->where('academic_infos.department_id','=',$result_meritlist->department_id)
                        ->where('academic_infos.section_id','=',$result_meritlist->section_id)
                        ->where('academic_infos.classe_id','=',$result_meritlist->classe_id)
                        ->where('result_totals.exam_id','=',$result_meritlist->exam_id)
                        ->where('academic_infos.academic_year','=',$result_meritlist->academic_year)
                        ->selectRaw('*,result_totals.id as result_total_id,result_totals.status as stutaslist')
                        /*->orderBy('result_totals.accumulate_gpa','DSC')  
                        ->orderBy('result_totals.total_mark','DSC')*/
                        ->orderBy('academic_infos.roll','ASC')
                        ->get();  
		}
		else {
			$exam_name = "Final Exam";
			$result_merit_sections = ResultFinal::join('academic_infos','academic_infos.id','=','result_finals.academicinfo_id')
												->join('students','students.id','=','academic_infos.student_id')
												->where('academic_infos.department_id','=',$result_meritlist->department_id)
                        ->where('academic_infos.section_id','=',$result_meritlist->section_id)
                        ->where('academic_infos.classe_id','=',$result_meritlist->classe_id)
                        ->where('result_finals.exam_id','=',$result_meritlist->exam_id)
                        ->where('academic_infos.academic_year','=',$result_meritlist->academic_year)
                        ->selectRaw('*,result_finals.id as result_total_id')
                        /*->orderBy('result_finals.accumulate_gpa','DSC')
                        ->orderBy('result_finals.total_mark','DSC')*/
                        ->orderBy('academic_infos.roll','ASC')
                        ->get();
		}
		$remark_lists = [0 => 'Select',
                    1 => 'Excellent',
                    2 => 'Very Good',
                    3 => 'Good',
                    4 => 'Need to improve'];

    $status_lists = [1 => 'Publish Result ',
                    0 => 'Hide Result'];
			
		$title = 'Easy SchoolMate - ' . $result_meritlist->classe->name . ' - ' . $result_meritlist->department->name . ' - '  . $result_meritlist->section->name . ' - ' . $exam_name . ' - ' . $result_meritlist->academic_year . ' - Merit List';
		$breadcrumb = 'exam.meritlist.index:Merit List| ' . $exam_name . ' - ' . $result_meritlist->academic_year . ' - Merit List';

		// Get Pagination Page
		$count = ConfigMerit::where('id', '>=', $id)->count();
		$page = ceil($count/Esm::paginate());
		$based = "GPA";

		return View::make('exam.meritlist.createRemarks')
					->withTitle($title)	
					->withExam_name($exam_name)	
					->withBreadcrumb($breadcrumb)
					->withBased($based)
					->withResult_meritlist($result_meritlist)
					->withId($id)
					->withResult_merit_sections($result_merit_sections)
					->withRemark_lists($remark_lists)
					->withStatus_lists($status_lists)
					->withPage($page);
	}


	public function remarkstore()	{

	$data = Input::all();
		/*$validation = ResultTotal::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withErrors($validation);
		endif;*/

		$id = Input::get('id');	
		$result_meritlist = ResultMerit::whereId($id)->first();
		$exam_id= $result_meritlist->exam_id;
		if($exam_id>0)
		{
				$result_merit_sections = ResultTotal::join('academic_infos','academic_infos.id','=','result_totals.academicinfo_id')
                        ->join('students','students.id','=','academic_infos.student_id')
                        ->where('academic_infos.department_id','=',$result_meritlist->department_id)
                        ->where('academic_infos.section_id','=',$result_meritlist->section_id)
                        ->where('academic_infos.classe_id','=',$result_meritlist->classe_id)
                        ->where('result_totals.exam_id','=',$result_meritlist->exam_id)
                        ->where('academic_infos.academic_year','=',$result_meritlist->academic_year)
                        ->selectRaw('*,result_totals.id as result_total_id')
                        ->orderBy('result_totals.accumulate_gpa','DSC')  
                        ->orderBy('result_totals.total_mark','DSC')
                        ->orderBy('academic_infos.roll','ASC')
                        ->get();

      foreach ($result_merit_sections as $result_merit_section) 
      {
        $total_class =  Input::get('total_class-'.$result_merit_section->result_total_id);
        $total_present =  Input::get('total_present-'.$result_merit_section->result_total_id);
        $remark_lists =  Input::get('remark_lists-'.$result_merit_section->result_total_id);
        $status_lists =  Input::get('status-'.$result_merit_section->result_total_id);
        
        if ($total_class > 0 && $remark_lists > 0)
        {
          $result_total = ResultTotal::find($result_merit_section->result_total_id);
          $result_total->total_class = $total_class;
          $result_total->total_present = $total_present;
          $result_total->remark_lists = $remark_lists;
          $result_total->status = $status_lists;
          $result_total->update();
        }
      }
		}
		else
		{
			$result_merit_sections = ResultFinal::join('academic_infos','academic_infos.id','=','result_finals.academicinfo_id')
														->join('students','students.id','=','academic_infos.student_id')
														->where('academic_infos.department_id','=',$result_meritlist->department_id)
		                        ->where('academic_infos.section_id','=',$result_meritlist->section_id)
		                        ->where('academic_infos.classe_id','=',$result_meritlist->classe_id)
		                        ->where('result_finals.exam_id','=',0)
		                        ->where('academic_infos.academic_year','=',$result_meritlist->academic_year)
		                        ->selectRaw('*,result_finals.id as result_total_id')
		                        ->orderBy('result_finals.accumulate_gpa','DSC')  
		                        ->orderBy('result_finals.total_mark','DSC')
		                        ->orderBy('academic_infos.roll','ASC')
		                        ->get();

					foreach ($result_merit_sections as $result_merit_section) 
					{
					  $total_class =  Input::get('total_class-'.$result_merit_section->result_total_id);
					  $total_present =  Input::get('total_present-'.$result_merit_section->result_total_id);
					  $remark_lists =  Input::get('remark_lists-'.$result_merit_section->result_total_id);
					  $status_lists =  Input::get('status-'.$result_merit_section->result_total_id);
					  
			      if ($total_class > 0 && $remark_lists > 0)
			      {
				      $result_total = ResultFinal::find($result_merit_section->result_total_id);
		  				$result_total->total_class = $total_class;
		  				$result_total->total_present = $total_present;
		  				$result_total->remark_lists = $remark_lists;
		  				$result_total->status = $status_lists;
		  				$result_total->update();
			      }
					}
		}
		$message = 'You have successfully inserted remarks';
		return Redirect::route('exam.meritlist.index')
										->withMessage($message);
	}


	public function PDFDownload() {

		$id= Input::get('id');
		$exist = ResultMerit::whereId($id)->count();

		if($exist == 0) :
			$error_message = 'There is no merit list with this id';
			return Redirect::route('exam.meritlist.index')->withError_message($error_message);
		endif;	

		$result_meritlist = ResultMerit::whereId($id)->first();
		$result_totals= ResultTotal::whereResult_merit_id($id)->get();

		if ($result_meritlist->exam_id>0)
		{
			$exam = Exam::whereId($result_meritlist->exam_id)->first();
			$exam_name = $exam->name;
			$result_merit_sections = ResultTotal::join('academic_infos','academic_infos.id','=','result_totals.academicinfo_id')
												->join('students','students.id','=','academic_infos.student_id')
						->where('academic_infos.department_id','=',$result_meritlist->department_id)
                        ->where('academic_infos.section_id','=',$result_meritlist->section_id)
                        ->where('academic_infos.classe_id','=',$result_meritlist->classe_id)
                        ->where('result_totals.exam_id','=',$result_meritlist->exam_id)
                        ->where('academic_infos.academic_year','=',$result_meritlist->academic_year)
                        ->selectRaw('*')
                        ->orderBy('result_totals.accumulate_gpa','DSC')  
                        ->orderBy('result_totals.total_mark','DSC')
                        ->orderBy('academic_infos.roll','ASC')
                        ->count();
    }
   else
   {
   	$exam_name = "Final Exam";
		$result_merit_sections = ResultFinal::join('academic_infos','academic_infos.id','=','result_finals.academicinfo_id')
							->join('students','students.id','=','academic_infos.student_id')
			  ->where('academic_infos.department_id','=',$result_meritlist->department_id)
              ->where('academic_infos.section_id','=',$result_meritlist->section_id)
              ->where('academic_infos.classe_id','=',$result_meritlist->classe_id)
              ->where('result_finals.exam_id','=',$result_meritlist->exam_id)
              ->where('academic_infos.academic_year','=',$result_meritlist->academic_year)
              ->selectRaw('*')
              ->orderBy('result_finals.accumulate_gpa','DSC')  
              ->orderBy('result_finals.total_mark','DSC')
              ->count();
   }

		$pagesize = 40;
   	$pages = (ceil($result_merit_sections)/$pagesize);
	
		$title = 'Easy SchoolMate - ' . $result_meritlist->classe->name . ' - ' . $result_meritlist->department->name . ' - '  . $result_meritlist->section->name . ' - ' . $exam_name . ' - ' . $result_meritlist->academic_year . ' - Merit List';
		$breadcrumb = 'exam.meritlist.index:Merit List| ' . $exam_name . ' - ' . $result_meritlist->academic_year . ' - Merit List';

		$school = School::whereId(Session::get('school_id'))->first();

	  $logo_path = ltrim($school->logo, '/');
	  $school_logo = "<img src='" . $logo_path . "' class='logo'/>";
	  $logo_path = explode('/', $logo_path);

	  include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
	 	$mpdf = new mPDF();
	 	$mpdf->allow_charset_conversion = true;
	  $mpdf->charset_in = 'UTF-8';
	  $mpdf->SetHTMLFooter('<div width="100%" style="text-align:left; width:100%;padding-top:20px;margin-top:20px;">
      <div style=" width:15%; float:left;border-collapse: collapse;border-top:1px solid #000; display:inline-block; text-align:center; font-weight: 700;" class="subtitles"><strong>Class Teacher</strong></div>
      <div style=" width:30%; float:left;" class="subtitles">&nbsp;</div>
      <div class="subtitles" style=" width:10%; float:left; float:left;border-collapse: collapse; display:inline-block; text-align:center; font-weight: 700;">&nbsp;</div>
      <div style=" width:29%; float:left;" class="subtitles">&nbsp;</div>
      <div class="subtitles" style=" width:15%; float:left;border-collapse: collapse;border-top:1px solid #000; display:inline-block; text-align:center; font-weight: 700;"><strong>' . $school->highest_post . '</strong></div>
       <div width="100%" style="text-align:center; width:100%;padding-top:0px;">
      <div style=" width:100%; border-collapse: collapse;border-top:1px solid #ccc; display:inline-block; text-align:center; color:blue;font-size:10px; padding-top:5px;" class="subtitles">
      	<div style=" width:80%; float:left; text-align: left;">Powered by: raj IT Solutions Ltd. (An ISO 9001:2015 Certified Company).</div>
      <div style="width:20%; float:right !important; text-align:right;">Page No {PAGENO} of {nbpg}</div>
      </div>
      </div>
    </div>');
	  $mpdf->WriteHTML(View::make('exam.meritlist.meritListPDF')->withResult_meritlist($result_meritlist)->withResult_merit_sections($result_merit_sections)->withSchool($school)->withLogo_path($logo_path)->withExam_name($exam_name)->withResult_meritlist($result_meritlist)->withPages($pages)->withPagesize($pagesize));
	 	$mpdf->Output('meritlist.pdf', 'D');

	}


	public function showold($id) {

		$exist = ConfigMerit::whereId($id)->count();

		if($exist == 0) :
			$error_message = 'There is no merit list with this id';
			return Redirect::route('exam.meritlist.index')->withError_message($error_message);
		endif;	

		$config_merit = ConfigMerit::find($id);

		if($config_merit->classe->meritlist == 1) :
			$merits = Merit::join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
							->whereConfigmerit_id($id)
							->orderBy('pass', 'DESC')
							->orderBy('total_mark', 'DESC')
							->orderBy('gpa', 'DESC')
							->orderBy('roll')
							->select('merits.*')
							->get();
		elseif($config_merit->classe->meritlist == 2) :
			$merits = Merit::join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
							->whereConfigmerit_id($id)
							->orderBy('pass', 'DESC')
							->orderBy('gpa', 'DESC')
							->orderBy('total_mark', 'DESC')
							->orderBy('roll')
							->select('merits.*')
							->get();
		else :	
			$merits = Merit::join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
							->whereConfigmerit_id($id)
							->orderBy('pass', 'DESC')
							->orderBy('total_mark', 'DESC')
							->orderBy('gpa', 'DESC')
							->orderBy('roll')
							->select('merits.*')
							->get();
		endif;	

		if($config_merit->exam_id != 0) :
			$exam_name = $config_merit->exam->name . " Exam";
		endif;

		if($config_merit->exam_id == 0) :
			$exam_name = "All Exams";
		endif;		
			
		$title = 'Easy SchoolMate - ' . $config_merit->classe->name . ' - ' . $config_merit->department->name . ' - '  . $config_merit->section->name . ' - ' . $exam_name . ' - ' . $config_merit->academic_year . ' - Merit List';
		$breadcrumb = 'exam.meritlist.index:Merit List| ' . $exam_name . ' - ' . $config_merit->academic_year . ' - Merit List';

		//get pagination page
		$count = ConfigMerit::where('id', '>=', $id)->count();
		$page = ceil($count/Esm::paginate());

		return View::make('exam.meritlist.showold')
					->withTitle($title)	
					->withBreadcrumb($breadcrumb)
					->withConfig_merit($config_merit)
					->withMerits($merits)
					->withPage($page);		

	}


	public function destroy($id) {

	if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$result_merit = ResultMerit::find($id);
		$classe_id = $result_merit->classe_id;
		$department_id = $result_merit->department_id;
		$section_id = $result_merit->section_id;
		$exam_id = $result_merit->exam_id;
		$academic_year = $result_merit->academic_year;

		if ($exam_id > 0)
		{
			ResultPerticalConvert::join('academic_infos','academic_infos.id','=','result_particle_converts.academicinfo_id')
														->where('academic_infos.classe_id','=',$classe_id)
														->where('academic_infos.department_id','=',$department_id)
														->where('academic_infos.section_id','=',$section_id)
														->where('academic_infos.academic_year','=',$academic_year)
														->where('result_particle_converts.exam_id','=',$exam_id)->delete();

			ResultSubjectParticalMark::join('academic_infos','academic_infos.id','=','result_sub_particle_marks.academicinfo_id')
																->where('academic_infos.classe_id','=',$classe_id)
																->where('academic_infos.department_id','=',$department_id)
																->where('academic_infos.section_id','=',$section_id)
																->where('academic_infos.academic_year','=',$academic_year)
																->where('result_sub_particle_marks.exam_id','=',$exam_id)->delete();

			ResultSubjectConvert::join('academic_infos','academic_infos.id','=','result_subject_converts.academicinfo_id')
													->where('academic_infos.classe_id','=',$classe_id)
													->where('academic_infos.department_id','=',$department_id)
													->where('academic_infos.section_id','=',$section_id)
													->where('academic_infos.academic_year','=',$academic_year)
													->where('result_subject_converts.exam_id','=',$exam_id)->delete();

			ResultSubject::join('academic_infos','academic_infos.id','=','result_subjects.academicinfo_id')
										->where('academic_infos.classe_id','=',$classe_id)
										->where('academic_infos.department_id','=',$department_id)
										->where('academic_infos.section_id','=',$section_id)
										->where('academic_infos.academic_year','=',$academic_year)
										->where('result_subjects.exam_id','=',$exam_id)->delete();

			ResultSubjectFull::join('academic_infos','academic_infos.id','=','result_subject_fulls.academicinfo_id')
												->where('academic_infos.classe_id','=',$classe_id)
												->where('academic_infos.department_id','=',$department_id)
												->where('academic_infos.section_id','=',$section_id)
												->where('academic_infos.academic_year','=',$academic_year)
												->where('result_subject_fulls.exam_id','=',$exam_id)->delete();

			ResultTotal::join('academic_infos','academic_infos.id','=','result_totals.academicinfo_id')
									->where('academic_infos.classe_id','=',$classe_id)
									->where('academic_infos.department_id','=',$department_id)
									->where('academic_infos.section_id','=',$section_id)
									->where('academic_infos.academic_year','=',$academic_year)
									->where('result_totals.exam_id','=',$exam_id)->delete();
		}
		else
		{
			$ClasseExams_ids = ClasseExam::whereClasse_id($classe_id)->lists('exam_id');
 			$exam_count = count($ClasseExams_ids);

			ResultFinalExamSubject::join('academic_infos','academic_infos.id','=','result_final_exm_subjects.academicinfo_id')
													->where('academic_infos.classe_id','=',$classe_id)
													->where('academic_infos.department_id','=',$department_id)
													->where('academic_infos.section_id','=',$section_id)
													->where('academic_infos.academic_year','=',$academic_year)
													->whereIn('result_final_exm_subjects.exam_id',$ClasseExams_ids)->delete();

			ResultFinalExmSubjectAll::join('academic_infos','academic_infos.id','=','result_final_exm_sub_alls.academicinfo_id')
										->where('academic_infos.classe_id','=',$classe_id)
										->where('academic_infos.department_id','=',$department_id)
										->where('academic_infos.section_id','=',$section_id)
										->where('academic_infos.academic_year','=',$academic_year)
										->where('result_final_exm_sub_alls.exam_id','=',$exam_id)->delete();

			ResultFinalSubjectFull::join('academic_infos','academic_infos.id','=','result_final_subjects_fulls.academicinfo_id')
												->where('academic_infos.classe_id','=',$classe_id)
												->where('academic_infos.department_id','=',$department_id)
												->where('academic_infos.section_id','=',$section_id)
												->where('academic_infos.academic_year','=',$academic_year)
												->where('result_final_subjects_fulls.exam_id','=',$exam_id)->delete();

			ResultFinal::join('academic_infos','academic_infos.id','=','result_finals.academicinfo_id')
									->where('academic_infos.classe_id','=',$classe_id)
									->where('academic_infos.department_id','=',$department_id)
									->where('academic_infos.section_id','=',$section_id)
									->where('academic_infos.academic_year','=',$academic_year)
									->where('result_finals.exam_id','=',$exam_id)->delete();
		}

		ResultMerit::whereid($id)->delete();

		$error_message = 'You have deleted the merit list';
		return Redirect::back()->withError_message($error_message);		

	}
	

	public function destroyold($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$config_merit = ConfigMerit::find($id);
		$config_merit->delete();

		Merit::whereConfigmerit_id($id)->delete();

		$error_message = 'You have deleted the merit list';
		return Redirect::back()->withError_message($error_message);		

	}


	public function search() {

		$title = 'Easy SchoolMate - Merit List';
		$breadcrumb = 'exam.meritlist.index:Merit List|Dashboard';

		//Search ConfigMark
		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));
		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$department_id = Esm::filterInput('department_id', Input::get('department_id'));
		$section_id = Esm::filterInput('section_id', Input::get('section_id'));
		$exam_id = Esm::filterInput('exam_id', Input::get('exam_id'));

		$result_meritlists = ResultMerit::whereAcademic_year($academic_year)
													->whereClasse_id($classe_id)
													->whereDepartment_id($department_id)
													->whereSection_id($section_id)
													->whereExam_id($exam_id)
													->orderBy('id', 'DESC')->paginate(Esm::paginate());

		// Search Form List
		$year_lists = ['' => 'Select Year'] + ConfigMark::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');		
		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name', 'id');	
		$section_lists = ['' => 'Select section'] + Section::orderBy('id')->lists('name', 'id');
		$exam_lists = ['' => 'Select exam'] + Exam::orderBy('id')->lists('name', 'id');

		return View::make('exam.meritlist.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withResult_meritlists($result_meritlists)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withExam_lists($exam_lists)
					->withYear_lists($year_lists)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id)
					->withExam_id($exam_id);
	}	


	public function searchold() {

		$title = 'Easy SchoolMate - Merit List';
		$breadcrumb = 'exam.meritlist.index:Merit List|Dashboard';

		//Search ConfigMark
		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));
		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$department_id = Esm::filterInput('department_id', Input::get('department_id'));
		$section_id = Esm::filterInput('section_id', Input::get('section_id'));
		$exam_id = Esm::filterInput('exam_id', Input::get('exam_id'));

		$config_meritlists = Esm::searchConfigMerit($academic_year, $classe_id, $department_id, $section_id, $exam_id);

		// Search Form List
		$year_lists = ['' => 'Select Year'] + ConfigMark::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');		
		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name', 'id');	
		$section_lists = ['' => 'Select section'] + Section::orderBy('id')->lists('name', 'id');
		$exam_lists = ['' => 'Select exam'] + Exam::orderBy('id')->lists('name', 'id');

		return View::make('exam.meritlist.searchOld')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withConfig_meritlists($config_meritlists)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withExam_lists($exam_lists)
					->withYear_lists($year_lists)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id)
					->withExam_id($exam_id);
	}	



	public function customMerit() {

		$title = 'Easy SchoolMate - Custom Merit List Form';
		$breadcrumb = 'Custom Merit List';
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name', 'id');
		$department_lists = ['' => 'Select department'];
		$section_lists = ['' => 'Select section'];
		$exam_lists = ['' => 'Select exam'];

		//Academic Year dropdown list
		$academic_years_list = [];
		$academic_years_list[''] = 'Select academic year';
		$current_year = date('Y');
		$initial_year = $current_year - 10;
		$final_year = $current_year + 1;

		foreach(range($initial_year, $final_year) as $index) :
			$academic_years_list[$index] = $index;
		endforeach;	

		return View::make('exam.meritlist.custom-create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withExam_lists($exam_lists)
					->withAcademic_years_list($academic_years_list);

	}



	public function generateCustomMerit() {

		$data = Input::all();
		$validation = ConfigMerit::customMeritValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withErrors($validation);			
		endif;	

		$academic_year = Input::get('academic_year');

		$classe_id = Input::get('classe_id');
		$class = Classe::whereId($classe_id)->first();

		$department_id = Input::get('department_id');
		$department = Department::whereId($department_id)->first();

		$section_id = Input::get('section_id');
		$section = Section::whereId($section_id)->first();

		$exam_id = Input::get('exam_id');
		$exam = Exam::whereId($exam_id)->first();

		//Single Section and Single Exam Checker
		if($section_id != '' && $exam_id !=0) :
			$case = 1;
			$configmerit = ConfigMerit::whereAcademic_year($academic_year)
										->whereClasse_id($classe_id)
										->whereDepartment_id($department_id)
										->whereSection_id($section_id)
										->whereExam_id($exam_id)
										->first();
			if(!isset($configmerit)) :
				$error_message = 'The merit list is not generated';
				return Redirect::back()->withError_message($error_message);
			endif;
		endif;
		
		//All section and Single exam Checker
		if($section_id == '' && $exam_id != 0) :
		   
			$case = 2;
			$classe_sections = ClasseSection::whereClasse_id($classe_id)
											->whereDepartment_id($department_id)
											->get();
			foreach($classe_sections as $classe_section) :				
				$configmerit = ConfigMerit::whereAcademic_year($academic_year)
											->whereClasse_id($classe_id)
											->whereDepartment_id($department_id)
											->whereSection_id($classe_section->section_id)
											->whereExam_id($exam_id)
											->first();											
				if(!isset($configmerit)) :
					$error_message = 'The merit list of the section ' . Section::whereId($classe_section->section_id)->pluck('name') . ' is not generated';
					return Redirect::back()->withError_message($error_message);
				endif;
			endforeach;	
		endif;	

		//All Section and All Exam
		if($section_id == '' && $exam_id == 0) :
			$case = 3;
			$classe_sections = ClasseSection::whereClasse_id($classe_id)
											->whereDepartment_id($department_id)
											->get();
			$classe_exams = ClasseExam::whereClasse_id($classe_id)->get();
			foreach($classe_sections as $classe_section) :
				foreach($classe_exams as $classe_exam) :
					$configmerit = ConfigMerit::whereAcademic_year($academic_year)
												->whereClasse_id($classe_id)
												->whereDepartment_id($department_id)
												->whereSection_id($classe_section->section_id)
												->whereExam_id($classe_exam->exam_id)
												->first();
					if(!isset($configmerit)) :
						$error_message = 'The merit list of section ' . Section::whereId($classe_section->section_id)->pluck('name') . '  of ' . Exam::whereId($classe_exam->exam_id)->pluck('name') . ' exam is not generated';
						return Redirect::back()->withError_message($error_message);					
					endif;							
				endforeach;
			endforeach;
		endif;	

		//Single Section and All Exam
		if($section_id != '' and $exam_id == 0) :
			$case = 4;
			$classe_exams = ClasseExam::whereClasse_id($classe_id)->get();
			foreach($classe_exams as $classe_exam) :
				$configmerit = ConfigMerit::whereAcademic_year($academic_year)
											->whereClasse_id($classe_id)
											->whereDepartment_id($department_id)
											->whereSection_id($section_id)
											->whereExam_id($classe_exam->exam_id)
											->first();	
				if(!isset($configmerit)) :
					$error_message = 'The merit list of ' . Exam::whereId($classe_exam->exam_id)->pluck('name') . ' exam is not generated';
					return Redirect::back()->withError_message($error_message);
				endif;										
			endforeach;
		endif;	

		if($case == 1 || $case == 2) :
		    return $class;
			if($class->meritlist == 1) :
				$merits = Merit::join('config_merits', 'merits.configmerit_id', '=', 'config_merits.id')
								->join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
								->where(function($query) use ($academic_year, $classe_id, $department_id, $section_id, $exam_id) {

									if(isset($academic_year) && $academic_year != '') :
										$query->where('config_merits.academic_year', '=', $academic_year);
									endif;	

									if(isset($classe_id) && $classe_id != '') :
										$query->where('config_merits.classe_id', '=', $classe_id);
									endif;

									if(isset($department_id) && $department_id != '') :
										$query->where('config_merits.department_id', '=', $department_id);
									endif;

									if(isset($section_id) && $section_id != '') :
										$query->where('config_merits.section_id', '=', $section_id);
									endif;	

									if(isset($exam_id) && $exam_id != '') :
										$query->where('config_merits.exam_id', '=', $exam_id);
									endif;																																

								})
								->orderBy('pass', 'DESC')
								->orderBy('total_mark', 'DESC')
								->orderBy('gpa', 'DESC')
								->orderBy('roll')
								->select('merits.*')
								->get();
			elseif($class->meritlist == 2) :
				$merits = Merit::join('config_merits', 'merits.configmerit_id', '=', 'config_merits.id')
								->join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
								->where(function($query) use ($academic_year, $classe_id, $department_id, $section_id, $exam_id) {

									if(isset($academic_year) && $academic_year != '') :
										$query->where('config_merits.academic_year', '=', $academic_year);
									endif;	

									if(isset($classe_id) && $classe_id != '') :
										$query->where('config_merits.classe_id', '=', $classe_id);
									endif;

									if(isset($department_id) && $department_id != '') :
										$query->where('config_merits.department_id', '=', $department_id);
									endif;

									if(isset($section_id) && $section_id != '') :
										$query->where('config_merits.section_id', '=', $section_id);
									endif;	

									if(isset($exam_id) && $exam_id != '') :
										$query->where('config_merits.exam_id', '=', $exam_id);
									endif;																																

								})
								->orderBy('pass', 'DESC')
								->orderBy('gpa', 'DESC')
								->orderBy('total_mark', 'DESC')
								->orderBy('roll')
								->select('merits.*')
								->get();
			else :	
				$merits = Merit::join('config_merits', 'merits.configmerit_id', '=', 'config_merits.id')
								->join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
								->where(function($query) use ($academic_year, $classe_id, $department_id, $section_id, $exam_id) {

									if(isset($academic_year) && $academic_year != '') :
										$query->where('config_merits.academic_year', '=', $academic_year);
									endif;	

									if(isset($classe_id) && $classe_id != '') :
										$query->where('config_merits.classe_id', '=', $classe_id);
									endif;

									if(isset($department_id) && $department_id != '') :
										$query->where('config_merits.department_id', '=', $department_id);
									endif;

									if(isset($section_id) && $section_id != '') :
										$query->where('config_merits.section_id', '=', $section_id);
									endif;	

									if(isset($exam_id) && $exam_id != '') :
										$query->where('config_merits.exam_id', '=', $exam_id);
									endif;																																

								})
								->orderBy('pass', 'DESC')
								->orderBy('total_mark', 'DESC')
								->orderBy('gpa', 'DESC')
								->orderBy('roll')
								->select('merits.*')
								->get();
			endif;	
			// Merit List Type 1=Mark, 2=GPA, Else endif

			$title = 'Easy SchoolMate - Custom Merit List';
			$breadcrumb = 'exam.custom.meritlist.create:Custom Merit List Form|Generate Custom Merit List';

			return View::make('exam.meritlist.show-custom')
						->withTitle($title)	
						->withBreadcrumb($breadcrumb)
						->withMerits($merits)
						->withCase($case)
						->withClass($class)
						->withDepartment($department)
						->withSection($section)
						->withExam($exam)
						->withAcademic_year($academic_year);			
		endif;	
		//$case = 1 || 2 endif	

		if($case == 3 || $case == 4) :
			if($section_id != '') :
				$configmerit = ConfigMerit::whereAcademic_year($academic_year)
											->whereClasse_id($classe_id)
											->whereDepartment_id($department_id)
											->whereSection_id($section_id)
											->whereExam_id(0)
											->first();	
				if(!isset($configmerit)) :
					$error_message = 'The merit list of overall exams basis is not generated';
					return Redirect::back()->withError_message($error_message);
				endif;					
			endif;
			
			if($section_id == '') :
				foreach($classe_sections as $classe_section) :
					$configmerit = ConfigMerit::whereAcademic_year($academic_year)
												->whereClasse_id($classe_id)
												->whereDepartment_id($department_id)
												->whereSection_id($classe_section->section_id)
												->whereExam_id(0)
												->first();	
					if(!isset($configmerit)) :
						$error_message = 'The merit list of section ' . Section::whereId($classe_section->section_id)->pluck('name') . ' of overall exams basis is not generated';
						return Redirect::back()->withError_message($error_message);
					endif;					
				endforeach;								
			endif;	

			if($class->meritlist == 1) :
				$merits = Merit::join('config_merits', 'merits.configmerit_id', '=', 'config_merits.id')
								->join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
								->where(function($query) use ($academic_year, $classe_id, $department_id, $section_id, $exam_id) {

									if(isset($academic_year) && $academic_year != '') :
										$query->where('config_merits.academic_year', '=', $academic_year);
									endif;	

									if(isset($classe_id) && $classe_id != '') :
										$query->where('config_merits.classe_id', '=', $classe_id);
									endif;

									if(isset($department_id) && $department_id != '') :
										$query->where('config_merits.department_id', '=', $department_id);
									endif;

									if(isset($section_id) && $section_id != '') :
										$query->where('config_merits.section_id', '=', $section_id);
									endif;	

									if(isset($exam_id) && $exam_id != '') :
										$query->where('config_merits.exam_id', '=', $exam_id);
									endif;																																

								})
								->orderBy('pass', 'DESC')
								->orderBy('total_mark', 'DESC')
								->orderBy('gpa', 'DESC')
								->orderBy('roll')
								->select('merits.*')
								->get();
			elseif($class->meritlist == 2) :
				$merits = Merit::join('config_merits', 'merits.configmerit_id', '=', 'config_merits.id')
								->join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
								->where(function($query) use ($academic_year, $classe_id, $department_id, $section_id, $exam_id) {

									if(isset($academic_year) && $academic_year != '') :
										$query->where('config_merits.academic_year', '=', $academic_year);
									endif;	

									if(isset($classe_id) && $classe_id != '') :
										$query->where('config_merits.classe_id', '=', $classe_id);
									endif;

									if(isset($department_id) && $department_id != '') :
										$query->where('config_merits.department_id', '=', $department_id);
									endif;

									if(isset($section_id) && $section_id != '') :
										$query->where('config_merits.section_id', '=', $section_id);
									endif;	

									if(isset($exam_id) && $exam_id != '') :
										$query->where('config_merits.exam_id', '=', $exam_id);
									endif;																																

								})
								->orderBy('pass', 'DESC')
								->orderBy('gpa', 'DESC')
								->orderBy('total_mark', 'DESC')
								->orderBy('roll')
								->select('merits.*')
								->get();
			else :	
				$merits = Merit::join('config_merits', 'merits.configmerit_id', '=', 'config_merits.id')
								->join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
								->where(function($query) use ($academic_year, $classe_id, $department_id, $section_id, $exam_id) {

									if(isset($academic_year) && $academic_year != '') :
										$query->where('config_merits.academic_year', '=', $academic_year);
									endif;	

									if(isset($classe_id) && $classe_id != '') :
										$query->where('config_merits.classe_id', '=', $classe_id);
									endif;

									if(isset($department_id) && $department_id != '') :
										$query->where('config_merits.department_id', '=', $department_id);
									endif;

									if(isset($section_id) && $section_id != '') :
										$query->where('config_merits.section_id', '=', $section_id);
									endif;	

									if(isset($exam_id) && $exam_id != '') :
										$query->where('config_merits.exam_id', '=', $exam_id);
									endif;																																

								})
								->orderBy('pass', 'DESC')
								->orderBy('total_mark', 'DESC')
								->orderBy('gpa', 'DESC')
								->orderBy('roll')
								->select('merits.*')
								->get();
			endif;	
			// Merit List Type 1=Mark, 2=GPA, Else endif

			$title = 'Easy SchoolMate - Custom Merit List';
			$breadcrumb = 'exam.custom.meritlist.create:Custom Merit List Form|Generate Custom Merit List';

			return View::make('exam.meritlist.show-custom')
						->withTitle($title)	
						->withBreadcrumb($breadcrumb)
						->withMerits($merits)
						->withCase($case)
						->withClass($class)
						->withDepartment($department)
						->withSection($section)
						->withExam($exam)
						->withAcademic_year($academic_year);
		endif;	
		
	}



	public function getFilterload($classe_id) {

	    $departments = Department::join('classe_department', 'classe_department.department_id', '=', 'departments.id')
									->where(function($query) use ($classe_id) {

										if(isset($classe_id) && $classe_id != '') :
											$query->whereClasse_id($classe_id);
										endif;	

									})->select('departments.*')->orderBy('id')->lists('name', 'id');

	    $exams = Exam::join('classe_exam', 'classe_exam.exam_id', '=', 'exams.id')
									->where(function($query) use ($classe_id) {

										if(isset($classe_id) && $classe_id != '') :
											$query->whereClasse_id($classe_id);
										endif;	

									})->select('exams.*')->orderBy('id')->lists('name', 'id');	


	    return Response::json(['success' => true, 'departments' => $departments, 'exams' => $exams]);

	}	



	public function getFilterloadB($classe_id, $department_id) {

	    $sections = Section::join('classe_section', 'classe_section.section_id', '=', 'sections.id')
									->where(function($query) use ($classe_id, $department_id) {

										if(isset($classe_id) && $classe_id != '') :
											$query->whereClasse_id($classe_id);
										endif;	

										if(isset($department_id) && $department_id != '') :
											$query->whereDepartment_id($department_id);
										endif;											

									})->select('sections.*')->orderBy('id')->lists('name', 'id');


	    return Response::json(['success' => true, 'sections' => $sections]);

	}			

}