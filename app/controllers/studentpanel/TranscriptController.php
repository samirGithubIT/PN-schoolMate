<?php

class TranscriptController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
	}


	public function create() {

		$guardian_mobile = Session::get('guardian_mobile');
		$guardian = Guardian::whereGuardian_mobile($guardian_mobile)->first();
		$academic_infos = AcademicInfo::whereStudent_id($guardian->student_id)
									->orderBy('academic_year','desc')
									->first();

		$exams_list = ['' => 'Select Exam'] +ClasseExam::whereClasse_id($academic_infos->classe_id)
									->join('exams','exams.id','=','classe_exam.exam_id')
									->selectRaw('exams.*')
									->lists('name','id')+['0' => 'All Exam'];
		
		$title = 'Easy SchoolMate - Transcript Create';
		$breadcrumb = 'transcript.create:Transcript Form';

		$classes_list = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');
		$departments_list = ['' => 'Select department'];
		$sections_list = ['' => 'Select section'];

		//Academic Year dropdown list
		$academic_years_list = [];
		$academic_years_list[''] = 'Select academic year';
		$current_year = date('Y');
		$initial_year = $current_year - 10;
		$final_year = $current_year + 1;

		foreach(range($initial_year, $final_year) as $index) :
			$academic_years_list[$index] = $index;
		endforeach;	

		return View::make('studentpanel.transcript.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses_list($classes_list)
					->withDepartments_list($departments_list)
					->withSections_list($sections_list)
					->withExams_list($exams_list)
					->withAcademic_years_list($academic_years_list)
					->withCurrent_year($current_year);
	}


	public function generate() {

		$data = Input::all();
		$validation = ConfigMark::transcriptValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$academic_year = Input::get('academic_year');
		$classe_id = Input::get('classe_id');
		$class = Classe::whereId($classe_id)->first();
		$class_percentage_rule = 33;
		$percentage_pass_value = PassPercentageValue::whereClasse_id($class->id)->pluck('percentage_pass_val');
		if(isset($percentage_pass_value)) :
			$class_percentage_rule = $percentage_pass_value;
		endif;			
		$roll = Input::get('roll');
		$department_id = Input::get('department_id');
		$section_id = Input::get('section_id');
		$exam_id = Input::get('exam_id');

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
			$error_message = 'The result is not published yet';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		$academic_info = AcademicInfo::whereClasse_id($classe_id)
									->whereDepartment_id($department_id)
									->whereSection_id($section_id)
									->whereAcademic_year($academic_year)
									->whereRoll($roll)
									->first();

		if(!isset($academic_info)) :
			$error_message = 'Student information is not correct';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		$student_subjects = [];
		$student_total = 0;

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
				//Count Total Overall by Part Part Left
				$count_total = ConfigExamParticle::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSubject_id($subject->id)->sum('percentage');
				$total = ConfigExamParticle::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSubject_id($subject->id)->sum('total');					
				$this_subject_mark = Mark::whereConfigmark_id($configmark_id)
											->whereAcademicinfo_id($academic_info->id)
											->sum('mark');
				$add_total = number_format(($this_subject_mark * $count_total) / $total);						

				//Calculate Optional
				if($class->has_optional_subject == 1) :
					$this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($subject->id)->count();
					if($this_is_optional > 0) :
						
						$fourty_percent = $total * (40/100);

						if($this_subject_mark <= $fourty_percent) :
							$this_subject_mark = 0;
						endif;	

						if($this_subject_mark > $fourty_percent) :
							$this_subject_mark = $this_subject_mark - $fourty_percent;
						endif;	

						$add_total = $this_subject_mark;

					endif;
				endif;

				$student_subjects[] = $subject->id;
				$student_total += $add_total;
			endif;											

		endforeach;	

		$xmparticle_count = Xmparticle::count();
		$xmparticles = Xmparticle::get();

		$school_name = School::whereId(Session::get('school_id'))->pluck('name');

		$title = 'Easy SchoolMate - Transcript';
		$breadcrumb = 'transcript.create:Transcript Form|Transcript';

		return View::make('studentpanel.transcript.generate')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withSubjects($subjects)
					->withAcademic_info($academic_info)
					->withExam_id($exam_id)
					->withRoll($roll)
					->withStudent_subjects($student_subjects)
					->withXmparticle_count($xmparticle_count)
					->withStudent_total($student_total)
					->withXmparticles($xmparticles)
					->withClass($class)
					->withClass_percentage_rule($class_percentage_rule);				

	}



	public function generateB() {

		$data = Input::all();
		$validation = ConfigMark::transcriptValidate($data);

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
		$roll = Input::get('roll');
		$department_id = Input::get('department_id');
		$section_id = Input::get('section_id');
		$exam_id = Input::get('exam_id');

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
			$error_message = 'The result is not published yet';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		$academic_info = AcademicInfo::whereClasse_id($classe_id)
									->whereDepartment_id($department_id)
									->whereSection_id($section_id)
									->whereAcademic_year($academic_year)
									->whereRoll($roll)
									->first();

		if(!isset($academic_info)) :
			$error_message = 'Student information is not correct';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		$student_subjects = [];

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

		$xmparticle_count = Xmparticle::count();
		$xmparticles = Xmparticle::get();

		$school = School::whereId(Session::get('school_id'))->first();

		$student_total_mark = Mark::join('config_marks', 'marks.configmark_id', '=', 'config_marks.id')
									->where(function($query) use ($academic_info, $exam_id) {

										if(isset($academic_info) && $academic_info !='') :
											$query->whereAcademicinfo_id($academic_info->id);
										endif;	

										if(isset($exam_id) && $exam_id != '') :
											$query->whereExam_id($exam_id);
										endif;	

									})->sum('mark');

		//Calculate Optional
		$minus_value = 0;
		if($class->has_optional_subject == 1) :
			$fourth_subject_id = FourthSubject::whereAcademicinfo_id($academic_info->id)->pluck('subject_id');	
			if(isset($fourth_subject_id) && in_array($fourth_subject_id, $student_subjects)) :
				$this_total_mark = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department_id)->whereSubject_id($fourth_subject_id)->sum('total');
    			$config_4th = ConfigMark::whereAcademic_year($academic_info->academic_year)
    									->whereClasse_id($academic_info->classe_id)
    									->whereDepartment_id($academic_info->department_id)
    									->whereSection_id($academic_info->section_id)
    									->whereExam_id($exam_id)
    									->whereSubject_id($fourth_subject_id)
    									->first();
				$this_subject_total = Mark::whereAcademicinfo_id($academic_info->id)
	        							->whereConfigmark_id($config_4th->id)
	        							->sum('mark');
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
						$this_paper_mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($paper_config_mark->id)->sum('mark');
						$this_paper_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department_id)->whereSubject_id($paper_subject->subject_id)->sum('total'); 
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
		//End Calculation Optional

		$student_total_mark = $student_total_mark - $minus_value;

		$title = 'Easy SchoolMate - Transcript';
		$breadcrumb = 'transcript.create:Transcript Form|Transcript';

		return View::make('studentpanel.transcript.generate-b')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withSubjects($subjects)
					->withAcademic_info($academic_info)
					->withExam_id($exam_id)
					->withRoll($roll)
					->withStudent_subjects($student_subjects)
					->withXmparticle_count($xmparticle_count)
					->withXmparticles($xmparticles)
					->withClass($class)
					->withClass_percentage_rule($class_percentage_rule)
					->withStudent_total_mark($student_total_mark);			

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