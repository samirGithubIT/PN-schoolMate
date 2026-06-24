<?php

class ExamTabulationController extends BaseController {

	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.exam.tabulation_sheet');			

	}

	public function create() {

		$title = 'Easy SchoolMate - Tabulation Form';
		$breadcrumb = 'Tabulation Form';
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name', 'id');
		$department_lists = ['' => 'Select department'];
		$section_lists = ['' => 'Select section'];
		$exam_lists = ['' => 'Select exam'];

		// Academic Year dropdown list
		$academic_years_list = [];
		$academic_years_list[''] = 'Select academic year';
		$current_year = date('Y');
		$initial_year = $current_year - 1;
		$final_year = $current_year + 1;

		foreach(range($initial_year, $final_year) as $index) :
			$academic_years_list[$index] = $index;
		endforeach;			

		// return View::make('exam.tabulation.create')
		return View::make('exam.tabulation.createNew')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withAcademic_years_list($academic_years_list)
					->withCurrent_year($current_year)
					->withSection_lists($section_lists)
					->withExam_lists($exam_lists);
	}


	public function result() {

		$data = Input::all();
		$validation = ConfigMark::tabulationValidate($data);

		if($validation->fails()) :
			return Redirect::route('exam.tabulation.create')->withErrors($validation);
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

		$type = Input::get('type');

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
		
		// When specific section selected
		if($section_id != '') :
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
		endif;

		// When all sections selected	
		if($section_id == '') :
			$classe_sections = ClasseSection::whereClasse_id($classe_id)->whereDepartment_id($department_id)->get();
			foreach($subjects as $subject) :
				foreach($classe_sections as $classe_section) :
					$fourth_subject_exist = FourthSubject::join('academic_infos','academic_infos.id','=','fourth_subjects.academicinfo_id')
																->whereAcademic_year($academic_year)
																->whereClasse_id($classe_id)
																->whereDepartment_id($department_id)
																->count();
					$config_mark_exist = ConfigMark::whereAcademic_year($academic_year)
															->whereClasse_id($classe_id)
															->whereDepartment_id($department_id)
															->whereSection_id($classe_section->section_id)
															->whereExam_id($exam_id)
															->whereSubject_id($subject->id)
															->count();

					if($config_mark_exist == 0 && $fourth_subject_exist == 0) :
						$not_submitted_subjects[] = $subject->id;
					endif;	
				endforeach;
			endforeach;	
		endif;	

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

			return Redirect::route('exam.tabulation.create')->withError_message($error_message);
		endif;

		$total_students_ids =	ResultTotal::join('academic_infos','academic_infos.id','=','result_totals.academicinfo_id')
												->where('result_totals.exam_id','=',$exam_id)
												->where('academic_infos.classe_id','=',$classe_id)
												->where('academic_infos.department_id','=',$department_id)
												->where('academic_infos.section_id','=',$section_id)
												->lists('result_totals.academicinfo_id');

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
										})->whereIn('id', $total_students_ids)->orderBy('roll')->get();

		$parentsubjects = Subject::leftjoin('paper_subjects','paper_subjects.subject_id','=','subjects.id')
										->leftjoin('parent_subjects','parent_subjects.id','=','paper_subjects.parentsubject_id')
										->leftjoin('config_exam_particles','config_exam_particles.subject_id','=','subjects.id')
										->whereClasse_id($classe_id)
										->whereDepartment_id($department_id)
										->selectRaw('DISTINCT  IFNULL(parent_subjects.name, subjects.name)  SubjectName,IFNULL(parent_subjects.short_name,subjects.short_name) SubShortName, IFNULL(paper_subjects.parentsubject_id,subjects.id) SubjectID')
										->get();

		$parentsubjects_total_marks = ConfigExamParticle::leftjoin('subjects','config_exam_particles.subject_id','=','subjects.id')
															->leftjoin('paper_subjects','paper_subjects.subject_id','=','subjects.id')
															->whereClasse_id($classe_id)
															->whereDepartment_id($department_id)
															->selectRaw('IFNULL(paper_subjects.parentsubject_id,subjects.id) SubjectID,sum(config_exam_particles.total) as Total_Mark')
															->groupBy('config_exam_particles.subject_id')
															->get();

		$title = 'Easy SchoolMate - Tabulation Sheet';
		$breadcrumb = 'Tabulation Sheet - ' . $exam->name . ' - ' . $academic_year . ' - class ' . $class->name;

		// return View::make('exam.tabulation.result')
		return View::make('exam.tabulation.resultNew')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_year($academic_year)
					->withExam($exam)
					->withClass($class)
					->withDepartment($department)
					->withSection($section)
					->withSubjects($subjects)
					->withAcademic_infos($academic_infos)
					->withResult_type($type)
					->withParentsubjects($parentsubjects)
					->withExam_id($exam_id)
					->withParentsubjects_total_marks($parentsubjects_total_marks);
	}


	public function PDFTabulation()
	{
	    ini_set('memory_limit', '2G');
		ini_set('max_execution_time', 3600); // Adjust as needed


		$data = Input::all();
		$academic_info_ids = Input::get('academic_info_ids');
		$academic_year = Input::get('academic_year');

		$classe_id = Input::get('classe_id');
		$class = Classe::whereId($classe_id)->first();

		$department_id = Input::get('department_id');
		$department = Department::whereId($department_id)->first();

		$section_id = Input::get('section_id');
		$section = Section::whereId($section_id)->first();

		$exam_id = Input::get('exam_id');
		$exam = Exam::whereId($exam_id)->first();

		$type = Input::get('type');
		if(count($academic_info_ids) == 0) :
			$error_message = 'You have not requested any student transcript';
			return Redirect::back()->withInput()->withError_message($error_message);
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

		// When specific section selected
		if($section_id != '') :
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
		endif;

		

		$total_students_ids =	ResultTotal::join('academic_infos','academic_infos.id','=','result_totals.academicinfo_id')
										->where('result_totals.exam_id','=',$exam_id)
										->where('academic_infos.classe_id','=',$classe_id)
										->where('academic_infos.department_id','=',$department_id)
										->where('academic_infos.section_id','=',$section_id)
										->whereIn('result_totals.academicinfo_id',$academic_info_ids)
										->lists('result_totals.academicinfo_id');	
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
										})->whereIn('id', $total_students_ids)
										->orderBy('roll')
										->get();

		$parentsubjects = Subject::leftjoin('paper_subjects','paper_subjects.subject_id','=','subjects.id')
											->leftjoin('parent_subjects','parent_subjects.id','=','paper_subjects.parentsubject_id')
											->leftjoin('config_exam_particles','config_exam_particles.subject_id','=','subjects.id')
											->whereClasse_id($classe_id)
											->whereDepartment_id($department_id)
											->selectRaw('DISTINCT  IFNULL(parent_subjects.name, subjects.name)  SubjectName,IFNULL(parent_subjects.short_name,subjects.short_name) SubShortName, IFNULL(paper_subjects.parentsubject_id,subjects.id) SubjectID')
											->get();
	
		$classe_subject_ids = ClasseSubject::whereClasse_id($classe_id)
							->whereDepartment_id($department_id)
							->lists('subject_id');

		$parentsubjects = Subject::leftjoin('config_exam_particles','config_exam_particles.subject_id','=','subjects.id')
											->whereClasse_id($classe_id)
											->whereDepartment_id($department_id)
											->whereIn('subjects.id',$classe_subject_ids)
											->selectRaw('DISTINCT  subjects.name  SubjectName,subjects.short_name SubShortName, subjects.id SubjectID')
											->orderBy('subjects.id')
											->get();

    $parentsubjects_total_marks = ConfigExamParticle::leftjoin('subjects','config_exam_particles.subject_id','=','subjects.id')
																->whereClasse_id($classe_id)
																->whereDepartment_id($department_id)
																->whereIn('subjects.id',$classe_subject_ids)
																->selectRaw('subjects.id SubjectID, sum(config_exam_particles.total) as Total_Mark')
																->groupBy('config_exam_particles.subject_id')
																->orderBy('subjects.id')
																->get();

	  $xmparticles = Xmparticle::all();

		/* $parentsubjects_total_marks = ConfigExamParticle::leftjoin('subjects','config_exam_particles.subject_id','=','subjects.id')
																	->leftjoin('paper_subjects','paper_subjects.subject_id','=','subjects.id')
																	->whereClasse_id($classe_id)
																	->whereDepartment_id($department_id)
																	->selectRaw('paper_subjects.parentsubject_id,subjects.id) SubjectID,sum(config_exam_particles.total) as Total_Mark')
																	->groupBy('config_exam_particles.subject_id')
																	->get(); */

    $academic_infos_count = AcademicInfo::whereAcademic_year($academic_year)
				                  ->whereClasse_id($classe_id)
				                  ->whereDepartment_id($department_id)
				                  ->whereSection_id($section_id)
				                  ->orderBy('roll','ASC')
				                  ->count();

    $pagesize = 13;                      
    $pages = ceil(($academic_infos_count)/$pagesize);

		$school = School::whereId(Session::get('school_id'))->first();
	  $logo_path = ltrim($school->logo, '/');
	  $school_logo = "<img src='" . $logo_path . "' class='logo'/>";
	  $logo_path = explode('/', $logo_path);

		include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
	 	$mpdf = new mPDF();
	 	$mpdf->allow_charset_conversion = true;
	  $mpdf->charset_in = 'UTF-8';
	  $mpdf->AddPage('L');
	  $mpdf->defaultfooterline = false;
	  $mpdf->SetHTMLFooter('<div width="100%" style="text-align:left; width:100%;padding-top:15px;margin-top:15px;">
      <div style=" width:10%; float:left;border-collapse: collapse;border-top:1px solid #000; display:inline-block; text-align:center; font-weight: 700;" class="subtitles"><strong>Prepared by</strong></div>
      <div style=" width:30%; float:left;" class="subtitles">&nbsp;</div>
      <div class="subtitles" style=" width:15%; float:left; float:left;border-collapse: collapse;border-top:1px solid #000; display:inline-block; text-align:center; font-weight: 700;"><strong>Class Teacher</strong></div>
      <div style=" width:29%; float:left;" class="subtitles">&nbsp;</div>
      <div class="subtitles" style=" width:15%; float:left;border-collapse: collapse;border-top:1px solid #000; display:inline-block; text-align:center; font-weight: 700;"><strong>' . $school->highest_post . '</strong></div>
       <div width="100%" style="text-align:center; width:100%;padding-top:0px;">
      <div style=" width:100%; border-collapse: collapse;border-top:1px solid #ccc; display:inline-block; text-align:center; color:blue;font-size:10px; padding-top:5px;" class="subtitles">
      	<div style=" width:80%; float:left; text-align: left;">Powered by: raj IT Solutions Ltd. (An ISO 9001:2015 Certified Company).</div>
      <div style="width:20%; float:right !important; text-align:right;">Page No {PAGENO} of {nbpg}</div>
      </div>
      </div>
    </div>');
	  $mpdf->WriteHTML(View::make('exam.tabulation.pdfTabulation')->withAcademic_infos($academic_infos)->withAcademic_year($academic_year)->withParentsubjects($parentsubjects)->withParentsubjects_total_marks($parentsubjects_total_marks)->withClass($class)->withClasse_id($classe_id)->withDepartment($department)->withDepartment_id($department_id)->withSection($section)->withSubjects($subjects)->withExam($exam)->withExam_id($exam_id)->withSchool($school)->withLogo_path($logo_path)->withPages($pages)->withSection_id($section_id)->withPagesize($pagesize)->withXmparticles($xmparticles));

	 	$mpdf->Output('tabulation.pdf', 'I');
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