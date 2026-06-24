<?php

class ExamNewMeritlistController extends BaseController {

	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.exam.meritlist');
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);
	}


	public function index() {

	}


	public function create() {

		$title = 'Easy SchoolMate - Generate Merit List Form';
		$breadcrumb = 'exam.meritlist.index:Merit List|Generate Merit List';
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name', 'id');
		$department_lists = ['' => 'Select department'];
		$section_lists = ['' => 'Select section'];
		$exam_lists = ['' => 'Select exam'];

		// Academic Year dropdown list
		$academic_years_list = [];
		$academic_years_list[''] = 'Select academic year';
		$current_year = date('Y');
		$initial_year = $current_year -3;
		$final_year = $current_year + 1;

		foreach(range($initial_year, $final_year) as $index) :
			$academic_years_list[$index] = $index;
		endforeach;	

		return View::make('exam.meritlist.createNew')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withExam_lists($exam_lists)
					->withAcademic_years_list($academic_years_list);
	}


	public function store() {


	    
		ini_set('memory_limit', '2G');
		ini_set('max_execution_time', 3600); // Adjust as needed

		$data = Input::all();
		$validation = ConfigMerit::validate($data);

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
		$result_merit_prev = ResultMerit::where('result_merits.classe_id','=',$classe_id)
												->where('result_merits.department_id','=',$department_id)
												->where('result_merits.section_id','=',$section_id)
												->where('result_merits.exam_id','=',$exam_id)
												->where('result_merits.academic_year','=',$academic_year)->get();

		 if (count($result_merit_prev) > 0)
			{
				$error_message = 'The merit list is already generated';
				return Redirect::back()->withError_message($error_message);
			}
			if ($exam_id == 0)
			{
				$check_merit_count = ResultMerit::where('result_merits.classe_id','=',$classe_id)
												->where('result_merits.department_id','=',$department_id)
												->where('result_merits.section_id','=',$section_id)
												->where('result_merits.exam_id','!=',0)
												->where('result_merits.academic_year','=',$academic_year)->count();
												
				$check_class_exam_count= ClasseExam::whereClasse_id($classe_id)->count();	
				if ($check_merit_count < $check_class_exam_count)	
				{
					$error_message = 'You should generate all single exam merit list';
					return Redirect::back()->withError_message($error_message);
				}
			}									

		// For Single Exam
		if ($exam_id > 0)
		{
			$subject_class_assign = ClasseSubject::where('classe_id','=',$classe_id)
														->where('department_id','=',$department_id)
														->count();

			$subject_config_marks =	ConfigMark::where('classe_id','=',$classe_id)
														->where('department_id','=',$department_id)
														->where('academic_year','=',$academic_year)
														->groupBy('config_marks.subject_id')
														->get();

			if (count($subject_config_marks) < $subject_class_assign)
			{
				$error_message = 'Insert All Subject Mark First';
				return Redirect::route('exam.meritlist.index')->withError_message($error_message);
			}

			foreach ($subject_config_marks as $subject_config_mark) 
			{
				$marks_exist = Mark::whereConfigmark_id($subject_config_mark->id)->get();			
				
				if (count($marks_exist) < 1)
				{
					$subjectName= Subject::whereId($subject_config_mark->subject_id)->first();
					$error_message = 'Insert '.$subjectName->name.' Subject Mark First';
					return Redirect::route('exam.meritlist.index')->withError_message($error_message);
				}
			}

			if (count($result_merit_prev) > 0)
			{
				$error_message = 'The merit list is already generated';
				return Redirect::back()->withError_message($error_message);
			}

			$config_marks = ConfigMark::whereAcademic_year($academic_year)
																->whereClasse_id($classe_id)
																->whereDepartment_id($department_id)
																->whereSection_id($section_id)
																->whereExam_id($exam_id)->get();
																
																
			

			$student_count = AcademicInfo::whereAcademic_year($academic_year)
															->whereClasse_id($classe_id)
															->whereDepartment_id($department_id)
															->whereSection_id($section_id)
															->get();

			if (count($student_count) == 0)
			{
				$error_message = 'Student not found in this class';
				return Redirect::route('exam.meritlist.index')
											->withError_message($error_message);
			}

			// Result Merit
			$result_merit = new ResultMerit;
			$result_merit->academic_year = $academic_year;
			$result_merit->classe_id = $classe_id;
			$result_merit->department_id = $department_id;
			$result_merit->section_id = $section_id;
			$result_merit->exam_id = $exam_id;		
			$result_merit->save();
			
			// Insert result_particle_converts table
			$insert_result_pertical_convert = [];
			foreach ($config_marks as $config_mark)
			{
				$particalmarks = Mark::whereConfigmark_id($config_mark->id)->get();
				
				foreach ($particalmarks as $particalmark)
				{
					$academicinfo_id = $particalmark->academicinfo_id;
					$subject_id = $config_mark->subject_id;
					$configmark_id = $config_mark->id;
					$xmparticle_id = $particalmark->xmparticle_id;
					$xmpartical_mark = $particalmark->mark;
					$xmpartical_input_mark = $particalmark->input_mark;

					$partical_info = ConfigExamParticle::whereXmparticle_id($xmparticle_id)
												->whereClasse_id($classe_id)
												->whereDepartment_id($department_id)
												->whereSubject_id($subject_id)->first();

					$exam_total_mark=$partical_info->total;
					$pass_mark = $partical_info->pass;
					$is_passed = 1;
					$is_absent = 0;

						if($xmpartical_input_mark=='A'){
							$is_absent=1;
						}


					if(!isset($partical_info->pass)){
						return $xmparticle_id.'-'.$classe_id.'-'.$department_id.'-'.$subject_id;
					}
					
                    
                    
					$pass_mark = $partical_info->pass;
					$is_passed = 1;
					$partical_convertion_rate	= $partical_info->per_centage;
					$partical_convertion_mark = ($xmpartical_mark/100) * $partical_convertion_rate;
					$partical_accumulate_mark = $partical_convertion_mark;
					$pass_mark_convert = ($pass_mark/100) * $partical_convertion_rate;
					// if ($partical_accumulate_mark < $pass_mark)
					// {
					// 	$is_passed = 0;
					// }
					if ($partical_accumulate_mark < $pass_mark_convert)
					{
						$is_passed = 0;
					}

					$result_convert = new ResultPerticalConvert;
					$result_convert->academicinfo_id = $academicinfo_id;
					$result_convert->subject_id = $subject_id;
					$result_convert->configmark_id = $configmark_id;
					$result_convert->xmparticle_id = $xmparticle_id;
					$result_convert->xmpartical_mark = $xmpartical_mark;
					$result_convert->partical_convertion_rate = $partical_convertion_rate;
					$result_convert->partical_convertion_mark = $partical_convertion_mark;
					$result_convert->partical_accumulate_mark = $partical_accumulate_mark;
					$result_convert->total_mark = $exam_total_mark;
					$result_convert->pass_mark = $pass_mark;
					$result_convert->is_passed = $is_passed;
					$result_convert->is_absent = $is_absent;
					$result_convert->exam_id = $exam_id;
					$insert_result_pertical_convert[] = $result_convert->attributesToArray();
					// $result_convert->save();
				}
			}

			ResultPerticalConvert::insert($insert_result_pertical_convert);

			// Insert result_sub_particle_marks table
			$insert_result_subject_particalmark = [];
			foreach ($config_marks as $config_mark)
			{
				$subject_part_marks =	ResultPerticalConvert::where('result_particle_converts.configmark_id','=',$config_mark->id)
														->selectRaw('sum(result_particle_converts.partical_accumulate_mark) as TotalSubMark,sum(result_particle_converts.xmpartical_mark) as TotalSubMainMark,result_particle_converts.*')
														->join('config_marks','config_marks.id','=','result_particle_converts.configmark_id')
														->groupBy('result_particle_converts.academicinfo_id','result_particle_converts.configmark_id')
														->get();

				foreach ($subject_part_marks as $subject_part_mark)
				{
					$academicinfo_id = $subject_part_mark->academicinfo_id;
					$subject_id = $subject_part_mark->subject_id;
					$configmark_id = $subject_part_mark->configmark_id;
					$total_subject_mark = $subject_part_mark->TotalSubMark;
					$total_subject_main_mark = $subject_part_mark->TotalSubMainMark;

					$result_sub_mark = new ResultSubjectParticalMark;
					$result_sub_mark->academicinfo_id = $academicinfo_id;
					$result_sub_mark->subject_id = $subject_id;
					$result_sub_mark->configmark_id = $configmark_id;
					$result_sub_mark->total_subject_mark = $total_subject_mark;
					$result_sub_mark->total_subject_main_mark = $total_subject_main_mark;
					$result_sub_mark->exam_id = $exam_id;
					$insert_result_subject_particalmark[] = $result_sub_mark->attributesToArray();
				}
			}
			ResultSubjectParticalMark::insert($insert_result_subject_particalmark);

			// Insert result_subject_converts table
			$insert_result_subject_convert = [];
			foreach ($config_marks as $config_mark)
			{
				$subject_partical_marks =	ResultSubjectParticalMark::where('result_sub_particle_marks.configmark_id','=',$config_mark->id)
																->selectRaw('result_sub_particle_marks.*')	
																->join('config_marks','config_marks.id','=','result_sub_particle_marks.configmark_id')
																->get();

				foreach ($subject_partical_marks as $subject_partical_mark) 
				{
					$academicinfo_id = $subject_partical_mark->academicinfo_id;
					$subject_id = $subject_partical_mark->subject_id;
					$configmark_id = $subject_partical_mark->configmark_id;
					$subject_mark = $subject_partical_mark->total_subject_mark;

					$config_exam_subject = ConfigExamSubject::where('classe_id','=',$classe_id)
																->where('department_id','=',$department_id)
																->where('subject_id','=',$subject_id)
																->first();
					
					$pass_mark = $config_exam_subject->pass;
					$subject_convertion = $config_exam_subject->subject_convert / $config_exam_subject->total;	
					// $subject_convertion_rate = ($config_exam_subject->subject_convert / $config_exam_subject->total)*100; 
					$subject_convertion_rate = $config_exam_subject->subject_convert;
					$subject_convert_mark = $subject_mark * $subject_convertion;

					$forth_subjects = FourthSubject::where('academicinfo_id','=',$academicinfo_id)
													->where('subject_id','=',$subject_id)->get();

					$subject_accumulater_mark = $subject_convert_mark;
					$isforthsubject = 0;
					$iscountable = 0;
					if (count($forth_subjects) > 0)	{
						$subject_accumulater_mark = $subject_convert_mark - 40; // $subject_convert_mark * (40/100);
						if ($subject_accumulater_mark < 0)
						{
						  $subject_accumulater_mark = 0;
						}
						$isforthsubject = 1;
					}

					$uncount_subjects = UncountSubject::where('classe_id','=',$classe_id)
													->where('department_id','=',$department_id)
													->where('subject_id','=',$subject_id)
													->get();

					if (count($uncount_subjects) > 0) {
						$iscountable = 1;
					}

					$sub_convert = new ResultSubjectConvert;
					$sub_convert->academicinfo_id = $academicinfo_id;
					$sub_convert->subject_id = $subject_id;
					$sub_convert->configmark_id = $configmark_id;
					$sub_convert->subject_mark = $subject_mark;
					$sub_convert->subject_convertion_rate = $subject_convertion_rate;
					$sub_convert->subject_convert_mark = $subject_convert_mark;
					$sub_convert->isforthsubject = $isforthsubject;
					$sub_convert->iscountable = $iscountable;
					$sub_convert->pass_mark = $pass_mark;
					$sub_convert->exam_id = $exam_id;
					$sub_convert->subject_accumulate_mark = $subject_accumulater_mark;
					$insert_result_subject_convert[] = $sub_convert->attributesToArray();
					// $sub_convert->save();
				}
			}
			ResultSubjectConvert::insert($insert_result_subject_convert);

			// Insert result_subjects table
			$insert_result_subject = [];
			foreach ($config_marks as $config_mark)
			{
				$result_subject_converts =	ResultSubjectConvert::where('result_subject_converts.configmark_id','=',$config_mark->id)
															->selectRaw('result_subject_converts.*')
															->join('config_marks','config_marks.id','=','result_subject_converts.configmark_id')
															->get();

				foreach ($result_subject_converts as $result_subject_convert) 
				{
					$academicinfo_id = $result_subject_convert->academicinfo_id;
					$subject_id = $result_subject_convert->subject_id;
					$configmark_id = $result_subject_convert->configmark_id;
					$subject_mark = $result_subject_convert->subject_convert_mark;
					$accumulate_mark = $result_subject_convert->subject_accumulate_mark;
					$subject_convertion_rate = $result_subject_convert->subject_convertion_rate;

					$config_exam_subject = ConfigExamSubject::where('classe_id','=',$classe_id)
																->where('department_id','=',$department_id)
																->where('subject_id','=',$subject_id)
																->first();


					$result_particle_converts=ResultPerticalConvert::where('academicinfo_id',$academicinfo_id)
					                            ->where('subject_id',$subject_id)->where('exam_id',$exam_id)->get();
					 $total_exam_subject_mark=0;
					 foreach($result_particle_converts as $result_particle_convert){
					     $total_exam_subject_mark+=$result_particle_convert->total_mark;
					 }

					$subject_convert = $config_exam_subject->subject_convert;

					$sub_per_mark = ($subject_mark/$subject_convert)*100;
					$sub_acc_per_mark = ($accumulate_mark/$subject_convert)*100;
					try
					{
						$gradeScales = GradeScale::select('*')->whereRaw(round($sub_per_mark)." between range_low and range_high")->first();
						$accumulateGpa = GradeScale::select('*')->whereRaw(round($sub_acc_per_mark)." between range_low and range_high")->first();

						$gpa = $gradeScales->point;
						$grade = $gradeScales->letter_grade;
						$accumulate_gpa = $accumulateGpa->point;
						$iscalculated_subject = 1; 
					}
					catch(Exception $ex)
					{
						return "A".$academicinfo_id.'-'.$sub_per_mark.'-'.$sub_acc_per_mark.'-'.$subject_id;
					}


					// Partical Passed
					$partical_failed = ResultPerticalConvert::whereAcademicinfo_id($academicinfo_id)
														->whereConfigmark_id($configmark_id)
														->whereIs_passed(0)
														->get();

					$is_fourthsubject = 0;
					if ($result_subject_convert->isforthsubject == 1)
					{
						$accumulate_gpa =  $gpa - 2;
						$is_fourthsubject = 1;
					}

					if (count($partical_failed)>0)
					{
						$accumulate_gpa = 0;
						$grade = "F";
					}
					
					if ($result_subject_convert->iscountable == 1)
					{
						$accumulate_gpa =  0;
						$iscalculated_subject= 0;
					}
					if($result_subject_convert->pass_mark > $subject_mark)
					{
						$accumulate_gpa = 0;
						$grade = "F";
						$gpa = 0;
						$grade = "F";
					}

					$ParentSubjects = Subject::where('subjects.id','=',$subject_id)
													->selectRaw('subjects.*,IFNULL(paper_subjects.parentsubject_id,subjects.id) parentsubject_id')
													->leftjoin('paper_subjects','subjects.id','=','paper_subjects.subject_id')
													->first();

					$parentsubject_id = $ParentSubjects->parentsubject_id;
					$result_subject = new ResultSubject;
					$result_subject->academicinfo_id = $academicinfo_id;
					$result_subject->subject_id = $subject_id;
					$result_subject->configmark_id = $configmark_id;
					$result_subject->subject_mark = $subject_mark;
					$result_subject->accumulate_mark = $accumulate_mark;
					$result_subject->exam_id = $exam_id;
					$result_subject->gpa = $gpa;
					$result_subject->grade = $grade;
					$result_subject->accumulate_gpa = $accumulate_gpa;
					$result_subject->iscalculated_subject = $iscalculated_subject;
					$result_subject->parentsubject_id = $parentsubject_id;
					$result_subject->sub_per_mark = $sub_per_mark;
					$result_subject->sub_acc_per_mark = $sub_acc_per_mark;
					$result_subject->total_exam_subject_mark = $total_exam_subject_mark;
					$insert_result_subject[] = $result_subject->attributesToArray();
					// $result_subject->save();
				}
			}
			ResultSubject::insert($insert_result_subject);

			// Insert result_subjects table
			$insert_result_total = [];
			$ResultSubjects = ResultSubject::where('result_subjects.exam_id','=',$exam_id)
				->where('academic_infos.academic_year','=',$academic_year)
				->where('academic_infos.classe_id','=',$classe_id)
				->where('academic_infos.department_id','=',$department_id)
				->where('academic_infos.section_id','=',$section_id)
				->selectRaw('sum(result_subjects.accumulate_gpa) as Total_Gpa ,sum(result_subjects.iscalculated_subject) as calc_subject,result_subjects.academicinfo_id,sum(result_subjects.subject_mark) Total_Subject_Mark,sum(result_subjects.accumulate_mark) Total_Accumulate_Mark,result_subjects.parentsubject_id as Subject_Id,count(result_subjects.subject_id) Subjects,
					sum(result_subjects.sub_per_mark) / count(result_subjects.subject_id) Avg_Subject_Mark,
					sum(result_subjects.sub_acc_per_mark) / count(result_subjects.subject_id) Avg_Accumulate_Mark,
					sum(COALESCE(result_subjects.total_exam_subject_mark, 0)) as Total_exam_subject_mark
					')	
				->join('academic_infos','academic_infos.id','=','result_subjects.academicinfo_id')
				->groupBy('result_subjects.academicinfo_id','result_subjects.exam_id','result_subjects.parentsubject_id')
				->get();

			$insert_result_subject_full = [];
			foreach ($ResultSubjects as $ResultSubject)
			{
				$subject_id = $ResultSubject->Subject_Id;
				$subject_mark = $ResultSubject->Total_Subject_Mark;
				$accumulate_mark = $ResultSubject->Total_Accumulate_Mark;
				$academicinfo_id = $ResultSubject->academicinfo_id;
				$Avg_Subject_Mark = $ResultSubject->Avg_Subject_Mark;
				$Avg_Accumulate_Mark = $ResultSubject->Avg_Accumulate_Mark;
				$total_exam_subject_mark = $ResultSubject->Total_exam_subject_mark;

				if($total_exam_subject_mark>100){
					$Avg_Subject_Mark=($subject_mark*100)/$total_exam_subject_mark;
					$Avg_Accumulate_Mark=($accumulate_mark*100)/$total_exam_subject_mark;
				}

				$configmark_id = 0;
				// $gradeScales = GradeScale::where('range_low', '<=', $Avg_Subject_Mark)
                //          ->where('range_high', '>=', $Avg_Subject_Mark)
                //          ->first();
				// $accumulateGpa = GradeScale::where('range_low', '<=', $Avg_Accumulate_Mark)
				// 		->where('range_high', '>=', $Avg_Accumulate_Mark)
				// 		->first();
				$gradeScales = GradeScale::select('*')->whereRaw(round($Avg_Subject_Mark,2)." between range_low and range_high")->first();
				$accumulateGpa = GradeScale::select('*')->whereRaw(round($Avg_Accumulate_Mark,2)." between range_low and range_high")->first();

				try
				{
					$gpa = $gradeScales->point;
					$grade = $gradeScales->letter_grade;
					$accumulate_gpa = $accumulateGpa->point;
				}
				catch(Exception $e)
				{
					return $academicinfo_id.'-'.$Avg_Subject_Mark;
				}

				$iscalculated_subject = 1; 
				$isforthsubject = 0;
				$iscountable = 0;
				$forth_subjects = FourthSubject::where('academicinfo_id','=',$academicinfo_id)
												->where('subject_id','=',$subject_id)->get();

				$uncount_subjects = UncountSubject::where('classe_id','=',$classe_id)
												->where('department_id','=',$department_id)
												->where('subject_id','=',$subject_id)
												->get();

				if (count($forth_subjects) > 0)
				{
					if($gpa>0)
					{						
				  		$accumulate_gpa = $gpa - 2;
					}
					else
					{
						$accumulate_gpa =0;
					}

					$isforthsubject = 1;
				}

				if (count($uncount_subjects))
				{
					$accumulate_gpa =  0;
					$iscalculated_subject = 0;
				}

				if($isforthsubject == 0)
				{
					$fail_subject = ResultSubject::join('academic_infos','academic_infos.id','=','result_subjects.academicinfo_id')
												->where('result_subjects.exam_id','=',$exam_id)
												->where('academic_infos.classe_id','=',$classe_id)
												->where('academic_infos.department_id','=',$department_id)
												->where('academic_infos.section_id','=',$section_id)
												->where('result_subjects.iscalculated_subject','=',1)
												->where('result_subjects.grade','=','F')
												->where('result_subjects.parentsubject_id','=',$subject_id)
												->where('result_subjects.academicinfo_id','=',$academicinfo_id)
												->get();

				$has_paperSubject = PaperSubject::whereParentsubject_id($subject_id)->count();

					if (count($fail_subject) > 0 && $has_paperSubject < 1)
					{
						$accumulate_gpa = 0;
						$grade = "F";
					}
				}
				
				$result_subject_full = new ResultSubjectFull;
				$result_subject_full->academicinfo_id = $academicinfo_id;
				$result_subject_full->subject_id = $subject_id;
				$result_subject_full->configmark_id = $configmark_id;
				$result_subject_full->subject_mark = $subject_mark;
				$result_subject_full->accumulate_mark = $accumulate_mark;
				$result_subject_full->exam_id = $exam_id;
				$result_subject_full->gpa = $gpa;
				$result_subject_full->grade = $grade;
				$result_subject_full->accumulate_gpa = $accumulate_gpa;
				$result_subject_full->iscalculated_subject = $iscalculated_subject;
				$result_subject_full->isforthsubject = $isforthsubject;
				$insert_result_subject_full[] = $result_subject_full->attributesToArray();
			}

			ResultSubjectFull::insert($insert_result_subject_full);

			$result_subject_fulls = ResultSubjectFull::where('result_subject_fulls.exam_id','=',$exam_id)
											->where('academic_infos.academic_year','=',$academic_year)
											->where('academic_infos.classe_id','=',$classe_id)
											->where('academic_infos.department_id','=',$department_id)
											->where('academic_infos.section_id','=',$section_id)
											->where('result_subject_fulls.iscalculated_subject','=',1)
											->selectRaw('sum(result_subject_fulls.accumulate_gpa) as Total_Gpa ,sum(result_subject_fulls.iscalculated_subject) as calc_subject,result_subject_fulls.academicinfo_id,sum(result_subject_fulls.accumulate_mark) Total_mark')	
											->join('academic_infos','academic_infos.id','=','result_subject_fulls.academicinfo_id')
											->groupBy('result_subject_fulls.academicinfo_id','result_subject_fulls.exam_id')
											->get();
		
			foreach ($result_subject_fulls as $result_subject_full)
			{
				$total_calc_subject = ResultSubjectFull::where('result_subject_fulls.exam_id','=',$exam_id)
										->where('result_subject_fulls.iscalculated_subject','=',1)
										->where('result_subject_fulls.isforthsubject','!=',1)
										->where('result_subject_fulls.academicinfo_id','=',$result_subject_full->academicinfo_id)
										->count();

				// $gpa = $result_subject_full->Total_Gpa / $result_subject_full->calc_subject;
			  $gpa = $result_subject_full->Total_Gpa / $total_calc_subject;
				$academicinfo_id = $result_subject_full->academicinfo_id;
				if ($gpa > 5)
				{
					$gpa = 5;
				}

				$accumulate_gpa = $gpa;
				$fail_subject = ResultSubjectFull::join('academic_infos','academic_infos.id','=','result_subject_fulls.academicinfo_id')
											->where('result_subject_fulls.exam_id','=',$exam_id)
											->where('academic_infos.classe_id','=',$classe_id)
											->where('academic_infos.department_id','=',$department_id)
											->where('academic_infos.section_id','=',$section_id)
											->where('result_subject_fulls.iscalculated_subject','=',1)
											->where('result_subject_fulls.isforthsubject','=','0')
											->where('result_subject_fulls.grade','=','F')
											->where('result_subject_fulls.academicinfo_id','=',$academicinfo_id)
											->get();

				$total_mark = $result_subject_full->Total_mark;

				$gradeScales = GradeScale::where('gpa_high','>=',$gpa)
																	->where('gpa_low','<=',$gpa)->get();
				try
				{
					$accumulate_grade = $grade = $gradeScales[0]->letter_grade;
				}
				catch(Exception $e)
				{
					$accumulate_grade = $grade = 0;
				}

				if (count($fail_subject) > 0)
				{
					$accumulate_gpa = 0;
					$accumulate_grade = 'F';
				}

				// Insert result_totals table
				$result_total = new ResultTotal;
				$result_total->result_merit_id = $result_merit->id;
				$result_total->academicinfo_id = $academicinfo_id;
				$result_total->exam_id = $exam_id;
				$result_total->total_mark = $total_mark;
				$result_total->gpa = $gpa;
				$result_total->grade = $grade;
				$result_total->accumulate_gpa = $accumulate_gpa;
				$result_total->accumulate_grade = $accumulate_grade;
				$insert_result_total[] = $result_total->attributesToArray();
				// $result_total->save();
			}
			
			ResultTotal::insert($insert_result_total);

			$result_merits = ResultTotal::join('academic_infos','academic_infos.id','=','result_totals.academicinfo_id')
											->where('result_totals.exam_id','=',$exam_id)
											->where('academic_infos.classe_id','=',$classe_id)
											->where('academic_infos.department_id','=',$department_id)
											->where('academic_infos.section_id','=',$section_id)
											->where('academic_infos.academic_year','=',$academic_year)
											->where('result_totals.accumulate_gpa','=',0)
											->count();

			$total_students =	ResultTotal::join('academic_infos','academic_infos.id','=','result_totals.academicinfo_id')
											->where('result_totals.exam_id','=',$exam_id)
											->where('academic_infos.classe_id','=',$classe_id)
											->where('academic_infos.department_id','=',$department_id)
											->where('academic_infos.section_id','=',$section_id)
											->where('academic_infos.academic_year','=',$academic_year)
											->get();

			$total_fail_students = $result_merits;
			$total_pass_students = count($total_students) - $total_fail_students;

			$result_merit->pass = $total_pass_students;
			$result_merit->fail = $total_fail_students;
			$result_merit->total_student = count($total_students);
			$result_merit->update();

		} // End Single Exam

		// Final Exam
		/*
			Table : result_final_exm_subjects -> All exam subject wise mark input
			Table : result_final_exm_sub_alls -> subject wise average overall mark
			Table : result_final_subjects_fulls -> parent subject wise average  oberall mark
			Table : result_finals -> overall merit list mark
		*/
		elseif ($exam_id == 0) 
		{
		 

			$exams_all = Exam::all();
			$exam_count = count($exams_all);
			// Result Merit
			$result_merit = new ResultMerit;
			$result_merit->academic_year = $academic_year;
			$result_merit->classe_id = $classe_id;
			$result_merit->department_id = $department_id;
			$result_merit->section_id = $section_id;
			$result_merit->exam_id = 0;		
			$result_merit->save();

			$ClasseExams_ids = ClasseExam::whereClasse_id($classe_id)->lists('exam_id');
			$exam_count = count($ClasseExams_ids);

			$result_subjects = ResultSubject::whereIn('exam_id',$ClasseExams_ids)
												->join('academic_infos','academic_infos.id','=','result_subjects.academicinfo_id')
												->whereClasse_id($classe_id)
												->whereDepartment_id($department_id)
												->where('academic_year',$academic_year)
												->whereSection_id($section_id)
												->get();

			$insert_result_final_exm_subjects = [];
			foreach ($result_subjects as $result_subject) 
			{
				$marks = Mark::whereConfigmark_id($result_subject->configmark_id)
								->whereAcademicinfo_id($result_subject->academicinfo_id)
								->selectRaw('sum(marks.mark) as Total_Exam_Sub_Mark,marks.academicinfo_id')
								->first();
				/* $config_exam_subjects = ConfigExamParticle::whereDepartment_id($department_id)
															->whereClasse_id($classe_id)
															->whereSubject_id($result_subject->subject_id)
															->selectRaw('sum(config_exam_particles.total) as Total_Mark')
															->first(); */
				$config_exam_subjects = ConfigExamSubject::whereDepartment_id($department_id)
															->whereClasse_id($classe_id)
															->whereSubject_id($result_subject->subject_id)
															->first();											

				$forth_subjects =	FourthSubject::whereAcademicinfo_id($result_subject->academicinfo_id)		
															->whereSubject_id($result_subject->subject_id)	
															->count();

				$is_forth_subject = 0;
				if ($forth_subjects > 0)
				{
					$is_forth_subject = 1;
				}

				$Total_Exam_Sub_Mark = $marks->Total_Exam_Sub_Mark;
				$academicinfo_id = $result_subject->academicinfo_id;
				$academic_year = $result_subject->academic_year;
				$subject_id = $result_subject->subject_id;
				$parent_subject_id = $result_subject->parentsubject_id;
				$exam_id = $result_subject->exam_id;
				$subject_total_mark = $result_subject->subject_mark; //Converted Total Mark
				$total_exam_mark  = $config_exam_subjects->subject_convert; // Exam Mark
				$average_percentage = 50;
				$is_countable  = $result_subject->iscalculated_subject;
				$is_forth_subject = $is_forth_subject;
				$total_exam_subject_mark = $Total_Exam_Sub_Mark; //TOTAL Obtain Mark 
				$total_subject_accumulate_mark = $result_subject->accumulate_mark; // Accumulate Mark

				$final_exmsubject = new ResultFinalExamSubject;
				$final_exmsubject->academicinfo_id = $academicinfo_id;
				$final_exmsubject->academic_year = $academic_year;
				$final_exmsubject->subject_id = $subject_id;
				$final_exmsubject->parent_subject_id = $parent_subject_id;
				$final_exmsubject->exam_id = $exam_id;
				$final_exmsubject->subject_total_mark = $subject_total_mark;
				$final_exmsubject->total_exam_mark = $total_exam_mark;
				$final_exmsubject->average_percentage = $average_percentage;
				$final_exmsubject->is_countable = $is_countable;
				$final_exmsubject->is_forth_subject = $is_forth_subject;
				$final_exmsubject->total_exam_subject_mark = $total_exam_subject_mark;
				$final_exmsubject->total_subject_accumulate_mark = $total_subject_accumulate_mark;
				$insert_result_final_exm_subjects[] = $final_exmsubject->attributesToArray();
			}
			
			ResultFinalExamSubject::insert($insert_result_final_exm_subjects);

			$result_final_exm_subjects = ResultFinalExamSubject::join('academic_infos','academic_infos.id','=','result_final_exm_subjects.academicinfo_id')
															->whereClasse_id($classe_id)
															->whereDepartment_id($department_id)
															->whereSection_id($section_id)
															->where('result_final_exm_subjects.academic_year',$academic_year)
															->whereIn('exam_id',$ClasseExams_ids)
															->selectRaw("sum(result_final_exm_subjects.subject_total_mark)  total_converted_mark,
															sum(result_final_exm_subjects.total_subject_accumulate_mark)  total_obtain_mark,
															sum(result_final_exm_subjects.subject_total_mark)/$exam_count average_mark,
															result_final_exm_subjects.*")
															->groupBy('result_final_exm_subjects.academicinfo_id','result_final_exm_subjects.subject_id')
															->get();
															
            
			$insert_result_final_exm_sub_alls = [];
			foreach ($result_final_exm_subjects as $result_final_exm_subject) 
			{
			 	$academicinfo_id  = $result_final_exm_subject->academicinfo_id;
			 	$academic_year  = $result_final_exm_subject->academic_year;
			 	$exam_id  = $result_final_exm_subject->exam_id;
			 	$subject_id  = $result_final_exm_subject->subject_id;
			 	$parent_subject_id  = $result_final_exm_subject->parent_subject_id;
			 	$total_obtain_mark  = $result_final_exm_subject->total_obtain_mark;
			 	$total_converted_mark  = $result_final_exm_subject->total_converted_mark;
			 	$total_exam_mark  = $result_final_exm_subject->total_exam_mark;
			 	$average_mark = $result_final_exm_subject->average_mark;
			 	$average_accumulate_mark = $average_mark;
			 	$is_countable = $result_final_exm_subject->is_countable;
			 	$is_forth_subject = $result_final_exm_subject->is_forth_subject;

			 	if ($is_forth_subject == 1)	
			 	{
					$average_accumulate_mark = $average_mark - 40; //$average_mark * (40/100);
					if($average_accumulate_mark < 0)
					{
						$average_accumulate_mark = 0;
					}
				}

		 		$config_exam_subject = ConfigExamSubject::where('classe_id','=',$classe_id)
									->where('department_id','=',$department_id)
									->where('subject_id','=',$subject_id)
									->first();

				$subject_convert = $config_exam_subject->subject_convert;

				$sub_per_mark = ($average_mark/$subject_convert)*100;
				$sub_acc_per_mark = ($average_accumulate_mark/$subject_convert)*100;

				$gradeScales = GradeScale::select('*')->whereRaw(round($sub_per_mark)." between range_low and range_high")->first();
				$accumulateGpa = GradeScale::select('*')->whereRaw(round($sub_acc_per_mark)." between range_low and range_high")->first();
                
                try {
					$gpa = $gradeScales->point;
					$grade = $gradeScales->letter_grade;
					$accumulate_gpa = $gpa;
					$accumulate_grade = $accumulateGpa->letter_grade;
					
				} catch (Exception $e) {
					return 'subject id: '.$subject_id. ' Academic_info_id '.$academicinfo_id.' Average Marks '.$sub_per_mark;
				}

				if ($is_forth_subject == 1)
				{
					$accumulate_gpa =  $gpa - 2;
				}
				if ($is_countable == 0)
				{
					$accumulate_gpa =  0;
					$iscalculated_subject= 0;
				}
				if ($gradeScales->letter_grade == "F")
				{
					$accumulate_gpa = 0;
					$gpa = 0;
					$grade = "F";
				}

				$result_final_exm_sub_alls = new ResultFinalExmSubjectAll;
				$result_final_exm_sub_alls->academicinfo_id = $academicinfo_id;
				$result_final_exm_sub_alls->academic_year = $academic_year;
				$result_final_exm_sub_alls->exam_id = 0;
				$result_final_exm_sub_alls->subject_id = $subject_id;
				$result_final_exm_sub_alls->parent_subject_id = $parent_subject_id;
				$result_final_exm_sub_alls->total_obtain_mark = $total_obtain_mark;
				$result_final_exm_sub_alls->total_converted_mark = $total_converted_mark;
				$result_final_exm_sub_alls->total_exam_mark = $total_exam_mark;
				$result_final_exm_sub_alls->average_mark = $average_mark;
				$result_final_exm_sub_alls->average_accumulate_mark = $average_accumulate_mark;
				$result_final_exm_sub_alls->is_countable = $is_countable;
				$result_final_exm_sub_alls->is_forth_subject = $is_forth_subject;
				$result_final_exm_sub_alls->gpa = $gpa;
				$result_final_exm_sub_alls->grade = $grade;
				$result_final_exm_sub_alls->accumulate_gpa = $accumulate_gpa;
				$result_final_exm_sub_alls->accumulate_grade = $accumulate_grade;
				$insert_result_final_exm_sub_alls[] = $result_final_exm_sub_alls->attributesToArray();
			}
		   ResultFinalExmSubjectAll::insert($insert_result_final_exm_sub_alls);

			$result_subjects_alls = ResultFinalExmSubjectAll::where('result_final_exm_sub_alls.exam_id','=',0)
											->where('academic_infos.classe_id','=',$classe_id)
											->where('academic_infos.department_id','=',$department_id)
											->where('academic_infos.section_id','=',$section_id)
											->where('result_final_exm_sub_alls.academic_year',$academic_year)
											->selectRaw('sum(result_final_exm_sub_alls.accumulate_gpa) as Total_Gpa ,sum(result_final_exm_sub_alls.is_countable) as calc_subject,result_final_exm_sub_alls.*,sum(result_final_exm_sub_alls.total_obtain_mark) total_obtain_mark,sum(result_final_exm_sub_alls.total_converted_mark)/count(result_final_exm_sub_alls.subject_id)  	total_converted_mark,

												sum(result_final_exm_sub_alls.total_exam_mark)/count(result_final_exm_sub_alls.subject_id)  	total_exam_mark,

												sum(result_final_exm_sub_alls.average_mark)/count(result_final_exm_sub_alls.subject_id)  average_mark,

												sum(result_final_exm_sub_alls.average_accumulate_mark)/count(result_final_exm_sub_alls.subject_id)  average_accumulate_mark,

												result_final_exm_sub_alls.is_countable,

												result_final_exm_sub_alls.parent_subject_id as Subject_Id,count(result_final_exm_sub_alls.subject_id) Subjects')	
											
											->join('academic_infos','academic_infos.id','=','result_final_exm_sub_alls.academicinfo_id')
											->groupBy('result_final_exm_sub_alls.academicinfo_id','result_final_exm_sub_alls.exam_id','result_final_exm_sub_alls.parent_subject_id')
											->get();

			$insert_result_final_subjects_fulls = [];
			foreach ($result_subjects_alls as $result_subjects_all) 
			{
				$academicinfo_id = $result_subjects_all->academicinfo_id;
				$academic_year = $result_subjects_all->academic_year;
				$subject_id = $result_subjects_all->subject_id;
				$parent_subject_id = $result_subjects_all->parent_subject_id;
				$total_obtain_mark = $result_subjects_all->total_obtain_mark;
				$total_converted_mark = $result_subjects_all->total_converted_mark;
				$total_exam_mark = $result_subjects_all->total_exam_mark;
				$average_mark = $result_subjects_all->average_mark;
				$is_countable = $result_subjects_all->is_countable;
				$average_accumulate_mark = $result_subjects_all->average_accumulate_mark;

				$sub_per_mark = ($average_mark/$total_exam_mark)*100;
				$sub_acc_per_mark = ($average_accumulate_mark/$total_exam_mark)*100;

				$gradeScales = GradeScale::select('*')->whereRaw(round($sub_per_mark)." between range_low and range_high")->first();
				$accumulateGpa = GradeScale::select('*')->whereRaw(round($sub_acc_per_mark)." between range_low and range_high")->first();

				$gpa = $gradeScales->point;
				$accumulate_grade = $grade = $gradeScales->letter_grade;
				$accumulate_gpa = $accumulateGpa->point;
				$iscalculated_subject = 1; 
				
				//IF Particale Failed withTwo Exam Then Failed
				//-------------------------------------------------------------------------------
                $configXamParticles = ConfigExamParticle::whereDepartment_id($department_id)
        											->whereClasse_id($classe_id)
        											->whereSubject_id($subject_id)
        											->get();
				foreach ($configXamParticles as $configXamParticle) 
				{

						$total_XmPrticalMarks = ResultPerticalConvert::whereAcademicinfo_id($academicinfo_id)
																				->whereSubject_id($subject_id)
																				->whereXmparticle_id($configXamParticle->xmparticle_id)
																				->whereIn('exam_id',$ClasseExams_ids)
																				->sum('xmpartical_mark');
						$total_XmPrticalPassMars = ResultPerticalConvert::whereAcademicinfo_id($academicinfo_id)
																				->whereSubject_id($subject_id)
																				->whereXmparticle_id($configXamParticle->xmparticle_id)
																				->whereIn('exam_id',$ClasseExams_ids)
																				->sum('pass_mark');

						if($total_XmPrticalMarks<$total_XmPrticalPassMars)	
						{
							$gpa ='0';
							$accumulate_grade = $grade = 'F';
							$accumulate_gpa = '0';
							break;					
						}							
							
					
				}

			    $parent_subjects=PaperSubject::whereParentsubject_id($parent_subject_id)->get();
			  
				if(count($parent_subjects)>0)
				{
				   
				      
					foreach ($parent_subjects as $parent_subject) 
					{
						$configXamParticles = ConfigExamParticle::whereDepartment_id($department_id)
        											->whereClasse_id($classe_id)
        											->whereSubject_id($parent_subject->subject_id)
        											->get();
				   
						foreach ($configXamParticles as $configXamParticle) 
						{

								$total_XmPrticalMarks = ResultPerticalConvert::whereAcademicinfo_id($academicinfo_id)
																						->whereSubject_id($parent_subject->subject_id)
																						->whereXmparticle_id($configXamParticle->xmparticle_id)
																						->whereIn('exam_id',$ClasseExams_ids)
																						->sum('xmpartical_mark');
								$total_XmPrticalPassMars = ResultPerticalConvert::whereAcademicinfo_id($academicinfo_id)
																						->whereSubject_id($parent_subject->subject_id)
																						->whereXmparticle_id($configXamParticle->xmparticle_id)
																						->whereIn('exam_id',$ClasseExams_ids)
																						->sum('pass_mark');

								if($total_XmPrticalMarks<$total_XmPrticalPassMars)	
								{
								    
									$gpa ='0';
									$accumulate_grade = $grade = 'F';
									$accumulate_gpa = '0';
									break;					
								}							
							
					
							}
							if($grade == 'F')
							{
							    break;
							}
					}
				}
	
			
				//------------------------------------------------------------------------------------------------
				$forth_subjects =	FourthSubject::whereAcademicinfo_id($academicinfo_id)
																				->whereSubject_id($parent_subject_id)
																				->count();
				$is_forth_subject = 0;
				if ($forth_subjects > 0)
				{
					if($gpa>0)
          {           
            $accumulate_gpa = $gpa - 2;
          }
          else
          {
            $accumulate_gpa =0;
          }

          $is_forth_subject = 1;
				}
				if($is_forth_subject == 0)
        {
          $fail_subject = ResultFinalExmSubjectAll::join('academic_infos','academic_infos.id','=','result_final_exm_sub_alls.academicinfo_id')
                        ->where('result_final_exm_sub_alls.exam_id','=',0)
                        ->where('academic_infos.classe_id','=',$classe_id)
                        ->where('academic_infos.department_id','=',$department_id)
                        ->where('academic_infos.section_id','=',$section_id)
                        ->where('result_final_exm_sub_alls.academic_year',$academic_year)
                        ->where('result_final_exm_sub_alls.is_countable','=',1)
                        ->where('result_final_exm_sub_alls.grade','=','F')
                        ->where('result_final_exm_sub_alls.parent_subject_id','=',$subject_id)
                        ->where('result_final_exm_sub_alls.academicinfo_id','=',$academicinfo_id)
                        ->get();

        $has_paperSubject = PaperSubject::whereParentsubject_id($subject_id)->count();

          if (count($fail_subject) > 0 && $has_paperSubject < 1)
          {
            $accumulate_gpa = 0;
            $grade = "F";
          }
        }

				$result_final_subjects_fulls = new ResultFinalSubjectFull;
				$result_final_subjects_fulls->academicinfo_id = $academicinfo_id;
				$result_final_subjects_fulls->academic_year = $academic_year;
				$result_final_subjects_fulls->exam_id = 0;
				$result_final_subjects_fulls->subject_id = $parent_subject_id;
				$result_final_subjects_fulls->total_obtain_mark = $total_obtain_mark;
				$result_final_subjects_fulls->total_converted_mark = $total_converted_mark;
				$result_final_subjects_fulls->total_exam_mark = $total_exam_mark;
				$result_final_subjects_fulls->average_mark = $average_mark;
				$result_final_subjects_fulls->average_accumulate_mark = $average_accumulate_mark;
				$result_final_subjects_fulls->is_countable = $is_countable;
				$result_final_subjects_fulls->isforthsubject = $is_forth_subject;
				$result_final_subjects_fulls->gpa = $gpa;
				$result_final_subjects_fulls->grade = $grade;
				$result_final_subjects_fulls->accumulate_gpa = $accumulate_gpa;
				$result_final_subjects_fulls->accumulate_grade = $accumulate_grade;
				$insert_result_final_subjects_fulls[] = $result_final_subjects_fulls->attributesToArray();
			}
				
		   ResultFinalSubjectFull::insert($insert_result_final_subjects_fulls);

			$result_final_subject_fulls = ResultFinalSubjectFull::where('result_final_subjects_fulls.exam_id','=',0)
															->where('academic_infos.classe_id','=',$classe_id)
															->where('academic_infos.department_id','=',$department_id)
															->where('academic_infos.section_id','=',$section_id)
															->where('result_final_subjects_fulls.academic_year',$academic_year)
															->where('result_final_subjects_fulls.is_countable','=',1)
															->selectRaw('sum(result_final_subjects_fulls.accumulate_gpa) as Total_Gpa ,sum(result_final_subjects_fulls.is_countable) as calc_subject,result_final_subjects_fulls.academicinfo_id,sum(result_final_subjects_fulls.total_obtain_mark) Total_mark,
																result_final_subjects_fulls.academic_year')	
															->join('academic_infos','academic_infos.id','=','result_final_subjects_fulls.academicinfo_id')
															->groupBy('result_final_subjects_fulls.academicinfo_id','result_final_subjects_fulls.exam_id')
															->get();

			$insert_result_final = [];
			foreach ($result_final_subject_fulls as $result_final_subject_full) 
			{

				$total_calc_subject = ResultFinalSubjectFull::where('result_final_subjects_fulls.exam_id','=',0)
										->where('result_final_subjects_fulls.is_countable','=',1)
										->where('result_final_subjects_fulls.isforthsubject','!=',1)
										->where('result_final_subjects_fulls.academicinfo_id','=',$result_final_subjects_fulls->academicinfo_id)
										->where('result_final_subjects_fulls.academic_year',$academic_year)
										->count();

				$academicinfo_id = $result_final_subject_full->academicinfo_id;
				$academic_year = $result_final_subject_full->academic_year;
		 		$gpa = $result_final_subject_full->Total_Gpa / $total_calc_subject;
	      $academicinfo_id = $result_final_subject_full->academicinfo_id;
        if ($gpa > 5)
        {
          $gpa = 5;
        }

			 
			  $fail_subject = ResultFinalSubjectFull::join('academic_infos','academic_infos.id','=','result_final_subjects_fulls.academicinfo_id')
                      ->where('result_final_subjects_fulls.exam_id','=',0)
                      ->where('academic_infos.classe_id','=',$classe_id)
                      ->where('academic_infos.department_id','=',$department_id)
                      ->where('academic_infos.section_id','=',$section_id)
                      ->where('result_final_subjects_fulls.is_countable','=',1)
                      ->where('result_final_subjects_fulls.grade','=','F')
                      ->where('result_final_subjects_fulls.isforthsubject','=','0')
                      ->where('result_final_subjects_fulls.academic_year',$academic_year)
                      ->where('result_final_subjects_fulls.academicinfo_id','=',$academicinfo_id)
                      ->get();

			  $total_mark = $result_final_subject_full->Total_mark;

			  $gradeScales = GradeScale::where('gpa_high','>=',$gpa)
			                ->where('gpa_low','<=',$gpa)->get();

			  $result_sum_total_mark= ResultTotal::whereAcademicinfo_id($academicinfo_id)
			       							->whereIn('exam_id',$ClasseExams_ids)
			       							->sum('total_mark');


        $result_sum_total_gpa=ResultTotal::whereAcademicinfo_id($academicinfo_id)
			       							->whereIn('exam_id',$ClasseExams_ids)
			       							->sum('accumulate_gpa');
			      

			  $result_sum_total_mark_avg=    $result_sum_total_mark/$exam_count;
			  $result_sum_total_gpa_avg= 		$result_sum_total_gpa	/$exam_count;			 
				
				$school = School::whereId(Session::get('school_id'))->first();
				if ($school->database == 'easysch2_skhscl') {
					$gpa =  $result_sum_total_gpa_avg; 
				}
				if ($school->database != 'easysch2_brscl') {
				   $total_mark= $result_sum_total_mark_avg; 
				}
			  $accumulate_gpa = $gpa;
			    
        try
        {
          $accumulate_grade = $grade= $gradeScales[0]->letter_grade;
        }
        catch(Exception $e)
        {
          $accumulate_grade = $grade = 0;
        }

        if (count($fail_subject) > 0)
        {
          $accumulate_gpa = 0;
          $accumulate_grade = 'F';
        }
			  
	       // Insert result_finals table
	      $result_final = new ResultFinal;
	      $result_final->result_merit_id = $result_merit->id;
	      $result_final->academicinfo_id = $academicinfo_id;
	      $result_final->academic_year = $academic_year;
	      $result_final->exam_id = 0;
	      $result_final->total_mark = $total_mark;
	      $result_final->gpa = $gpa;
	      $result_final->grade = $grade;
	      $result_final->accumulate_gpa = $accumulate_gpa;
	      $result_final->accumulate_grade = $accumulate_grade;
	      $insert_result_final[] = $result_final->attributesToArray();           
			}
		 ResultFinal::insert($insert_result_final);

			$result_merits= ResultFinal::join('academic_infos','academic_infos.id','=','result_finals.academicinfo_id')
											->where('result_finals.exam_id','=',0)
											->where('academic_infos.classe_id','=',$classe_id)
											->where('academic_infos.department_id','=',$department_id)
											->where('academic_infos.section_id','=',$section_id)
											->where('result_finals.accumulate_gpa','=',0)
											->where('result_finals.academic_year',$academic_year)
											->count();

			$total_students =	ResultFinal::join('academic_infos','academic_infos.id','=','result_finals.academicinfo_id')
											->where('result_finals.exam_id','=',0)
											->where('academic_infos.classe_id','=',$classe_id)
											->where('academic_infos.department_id','=',$department_id)
											->where('academic_infos.section_id','=',$section_id)
											->where('result_finals.academic_year',$academic_year)
											->get();

			$total_fail_students = $result_merits;
			$total_pass_students = count($total_students) - $total_fail_students;

			$result_merit->pass = $total_pass_students;
			$result_merit->fail = $total_fail_students;
			$result_merit->total_student = count($total_students);
			$result_merit->update();

		}
		
		$message = 'You have successfully generated a new merit list';
		return Redirect::route('exam.meritlist.index')
						// ->withId($configmerit_id)
						->withMessage($message);
	}


	public function show($id) {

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

		return View::make('exam.meritlist.show')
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

		$config_meritlists = Esm::searchConfigMerit($academic_year, $classe_id, $department_id, $section_id, $exam_id);

		//Search Form List
		$year_lists = ['' => 'Select Year'] + ConfigMark::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');		
		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name', 'id');	
		$section_lists = ['' => 'Select section'] + Section::orderBy('id')->lists('name', 'id');
		$exam_lists = ['' => 'Select exam'] + Exam::orderBy('id')->lists('name', 'id');

		return View::make('exam.meritlist.search')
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

	if($section_id!='')
	{
			$configmerit = ResultMerit::whereAcademic_year($academic_year)
										->whereClasse_id($classe_id)
										->whereDepartment_id($department_id)
										->whereSection_id($section_id)
										->whereExam_id($exam_id)
										->first();
			if(!isset($configmerit)) :
				$error_message = 'The merit list is not generated';
				return Redirect::back()->withError_message($error_message);
			endif;
		}
		else
		{
			$classeSections= ClasseSection::whereClasse_id($classe_id)->get();
			foreach ($classeSections as $classeSection) 
			{
				$configmerit = ResultMerit::whereAcademic_year($academic_year)
										->whereClasse_id($classe_id)
										->whereDepartment_id($department_id)
										->whereSection_id($classeSection->section_id)
										->whereExam_id($exam_id)
										->first();
				if(!isset($configmerit)) :
					$error_message = 'The merit list is not generated for all sections' ;
					return Redirect::back()->withError_message($error_message);
				endif;
			}
			
		}
	
    if ($exam_id > 0)
		{
			$exam = Exam::whereId($exam_id)->first();
			$exam_name = $exam->name;
			if($section_id=='')
			{
				$result_merit_sections = ResultTotal::join('academic_infos','academic_infos.id','=','result_totals.academicinfo_id')
							->join('students','students.id','=','academic_infos.student_id')
	                        ->where('academic_infos.classe_id','=',$classe_id)
	                        ->where('result_totals.exam_id','=',$exam_id)
	                        ->where('academic_infos.academic_year','=',$academic_year)
	                        ->selectRaw('*')
	                        ->orderBy('result_totals.accumulate_gpa','DSC')  
	                        ->orderBy('result_totals.total_mark','DSC')
	                        ->orderBy('academic_infos.roll','ASC')
	                        ->count();
        }
        else
        {
        	$result_merit_sections = ResultTotal::join('academic_infos','academic_infos.id','=','result_totals.academicinfo_id')
													->join('students','students.id','=','academic_infos.student_id')
	                        ->where('academic_infos.section_id','=',$section_id)
	                        ->where('academic_infos.classe_id','=',$classe_id)
	                        ->where('result_totals.exam_id','=',$exam_id)
	                        ->where('academic_infos.academic_year','=',$academic_year)
	                        ->selectRaw('*')
	                        ->orderBy('result_totals.accumulate_gpa','DSC')  
	                        ->orderBy('result_totals.total_mark','DSC')
	                        ->orderBy('academic_infos.roll','ASC')
	                        ->count();
        }
    }
   else
   {
   	$exam_name = "Final Exam";
   		if($section_id=='')
			{
				$result_merit_sections = ResultFinal::join('academic_infos','academic_infos.id','=','result_finals.academicinfo_id')
									->join('students','students.id','=','academic_infos.student_id')
		              ->where('academic_infos.classe_id','=',$classe_id)
		              ->where('result_finals.exam_id','=',$exam_id)
		              ->where('academic_infos.academic_year','=',$academic_year)
		              ->selectRaw('*')
		              ->orderBy('result_finals.accumulate_gpa','DSC')  
		              ->orderBy('result_finals.total_mark','DSC')
		              ->count();
            }
            else
            {
            		$result_merit_sections = ResultFinal::join('academic_infos','academic_infos.id','=','result_finals.academicinfo_id')
							->join('students','students.id','=','academic_infos.student_id')
              ->where('academic_infos.section_id','=',$section_id)
              ->where('academic_infos.classe_id','=',$classe_id)
              ->where('result_finals.exam_id','=',$exam_id)
              ->where('academic_infos.academic_year','=',$academic_year)
              ->selectRaw('*')
              ->orderBy('result_finals.accumulate_gpa','DSC')  
              ->orderBy('result_finals.total_mark','DSC')
              ->count();
            }
   }

	$pagesize = 42;
   	$pages = ceil(($result_merit_sections)/$pagesize);
 
	if($section !='')
	{
		$title = 'Easy SchoolMate - ' . $class->name . ' - ' . $department->name . ' - '  . $section->name . ' - ' . $exam_name . ' - ' . $academic_year . ' - Merit List';
	}
	else
	{
		$title = 'Easy SchoolMate - ' . $class->name . ' - ' . $department->name . ' - '. $exam_name . ' - ' . $academic_year . ' - Merit List';
	}
		$breadcrumb = 'exam.meritlist.index:Merit List| ' . $exam_name . ' - ' . $academic_year . ' - Merit List';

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
	  $mpdf->WriteHTML(View::make('exam.meritlist.meritListPDFCustom')->withExam_id($exam_id)->withClass($class)->withSection($section)->withSection_id($section_id)->withResult_merit_sections($result_merit_sections)->withDepartment($department)->withAcademic_year($academic_year)->withSchool($school)->withLogo_path($logo_path)->withExam_name($exam_name)->withPages($pages)->withPagesize($pagesize));
	 	$mpdf->Output('allsectionmeritlist.pdf', 'D');


	}

	public function generateCustomMeritOld() {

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