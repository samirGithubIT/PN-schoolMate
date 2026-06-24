<?php

class StudentAdmitcardController extends BaseController {

	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.student.idcard');
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);
	}

	public function index() {

		$title = 'Easy SchoolMate - Admit Card';
		$breadcrumb = 'student.admitcard.index:Admit Card|Dashboard';
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name', 'id');
		$department_lists = ['' => 'Select department'];
		$section_lists = ['' => 'Select section'];
		$exam_lists = ['' => 'Select exam'];

		//Academic Year dropdown list
		$academic_years_list = [];
		$academic_years_list[''] = 'Select academic year';
		$current_year = date('Y');
		$initial_year = $current_year - 1;
		$final_year = $current_year + 1;

		foreach(range($initial_year, $final_year) as $index) :
			$academic_years_list[$index] = $index;
		endforeach;	

		return View::make('student.admitcard.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClass_lists($class_lists)
					->withAcademic_years_list($academic_years_list)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withExam_lists($exam_lists)
					->withCurrent_year($current_year);

	}	
	public function studentlist() {

		if(isset($_POST['academic_year'])) :
			$data = Input::all();
			$validation = AcademicInfo::sectionPerValidate($data);

			if($validation->fails()) :
				$error_message = 'Something went wrong! Please try again';
				return Redirect::back()->withError_message($error_message);			
			endif;
		endif;		

		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));
		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$department_id = Esm::filterInput('department_id', Input::get('department_id'));
		$section_id = Esm::filterInput('section_id', Input::get('section_id'));
		$exam_id = Esm::filterInput('exam_id', Input::get('exam_id'));
		$exam = Exam::whereId($exam_id)->first();

		$academic_infos = AcademicInfo::whereAcademic_year($academic_year)
									  ->whereClasse_id($classe_id)
									  ->whereDepartment_id($department_id)
									  ->whereSection_id($section_id)
									  ->get();

		if($academic_infos->count() == 0) :
			$error_message = 'There is no student to download ID card';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$title = 'Easy SchoolMate - Admit Card - Students List';
		$breadcrumb = 'student.admitcard.index:Admit Card|Students List';									

		return View::make('student.admitcard.studentlist')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withExam_id($exam_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id)
					->withAcademic_infos($academic_infos);
	}


	public function studentlist12() {

		if(isset($_POST['academic_year'])) :
			$data = Input::all();
			/*$validation = ConfigMark::transcriptGenerateValidate($data);

			if($validation->fails()) :
				return Redirect::route('exam.transcript.create')->withErrors($validation);			
			endif;*/
		endif;		

		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));

		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$class = Classe::whereId($classe_id)->first();

		$department_id = Esm::filterInput('department_id', Input::get('department_id'));
		$department = Department::whereId($department_id)->first();

		$section_id = Esm::filterInput('section_id', Input::get('section_id'));
		$section = Section::whereId($section_id)->first();

		$exam_id = Esm::filterInput('exam_id', Input::get('exam_id'));
		$exam = Exam::whereId($exam_id)->first();

		//What are those subjects?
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
		
		/*//When Single Exams is Selected
		if($exam_id != 0) :

			//When single section selected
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

			//When all sections selected	
			if($section_id == '') :
				$classe_sections = ClasseSection::whereClasse_id($classe_id)->whereDepartment_id($department_id)->get();
				foreach($subjects as $subject) :
						foreach($classe_sections as $classe_section) :
							$config_mark_exist = ConfigMark::whereAcademic_year($academic_year)
															->whereClasse_id($classe_id)
															->whereDepartment_id($department_id)
															->whereSection_id($classe_section->section_id)
															->whereExam_id($exam_id)
															->whereSubject_id($subject->id)
															->count();

							if($config_mark_exist == 0) :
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

				return Redirect::route('student.admitcard.index')->withError_message($error_message);
			endif;	

		endif;	*/
		//When Single Exam is Selected

		//If All Exams is Selected
		if($exam_id == 0) :

			$exams = Exam::join('classe_exam', 'exams.id', '=', 'classe_exam.exam_id')
				->whereClasse_id($classe_id)
				->select('exams.*')
				->orderBy('id')
				->get();

			$exams_count = $exams->count();	

			//When single section selected
			if($section_id != '') :
				foreach($exams as $single_exam) :
					$not_submitted_subjects = [];				
					foreach($subjects as $subject) :
						$config_mark_exist = ConfigMark::whereAcademic_year($academic_year)
														->whereClasse_id($classe_id)
														->whereDepartment_id($department_id)
														->whereSection_id($section_id)
														->whereExam_id($single_exam->id)
														->whereSubject_id($subject->id)
														->count();
						if($config_mark_exist == 0) :
							$not_submitted_subjects[] = $subject->id;
						endif;								
					endforeach;
					$total_non_submitted = count($not_submitted_subjects);
					if($total_non_submitted > 0) :
						$error_message = 'The result of ' . $single_exam->name . ' exam is not published yet';
						return Redirect::back()->withError_message($error_message);
					endif;
				endforeach;		
			endif;	

			//When all Sections selected	
			if($section_id == '') :		
				$sections = Section::join('classe_section', 'sections.id', '=', 'classe_section.section_id')
									->whereClasse_id($classe_id)
									->whereDepartment_id($department_id)
									->select('sections.*')
									->orderBy('id')
									->get();	
				foreach($sections as $single_section) :
					foreach($exams as $single_exam) :
						$not_submitted_subjects = [];				
						foreach($subjects as $subject) :
							$config_mark_exist = ConfigMark::whereAcademic_year($academic_year)
															->whereClasse_id($classe_id)
															->whereDepartment_id($department_id)
															->whereSection_id($single_section->id)
															->whereExam_id($single_exam->id)
															->whereSubject_id($subject->id)
															->count();
							if($config_mark_exist == 0) :
								$not_submitted_subjects[] = $subject->id;
							endif;								
						endforeach;
						$total_non_submitted = count($not_submitted_subjects);
						if($total_non_submitted > 0) :
							$error_message = 'The result of section ' . $single_section->name . ' ' . $single_exam->name . ' exam is not published yet';
							return Redirect::back()->withError_message($error_message);
						endif;
					endforeach;	
				endforeach;		
			endif;			

		endif;	
		//If All exams are selected

		//What are those students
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

		$title = 'Easy SchoolMate - Student Transcript List';
		$breadcrumb = 'exam.transcript.admitcard:Admit Card Form|Student Admit Card List';										

		return View::make('student.admitcard.studentlist')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_year($academic_year)
					->withExam_id($exam_id)
					->withClass($class)
					->withDepartment($department)
					->withSection($section)
					->withSubjects($subjects)
					->withAcademic_infos($academic_infos);
	}

	public function generate() {

		$academic_info_ids = [];

		$academic_year = Input::get('academic_year');
		$classe_id = Input::get('classe_id');
		$class = Classe::whereId($classe_id)->first();
					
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

		//What are those students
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

		foreach($academic_infos as $academic_info) :			
			$field_name = 'academicinfo-' . $academic_info->id;
			if($academic_info->id == Input::get($field_name)) :
				$academic_info_ids[] = $academic_info->id;
			endif;
		endforeach;	

		if(count($academic_info_ids) == 0) :
			$error_message = 'You have not requested any student transcript';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;		

		if(count($academic_info_ids) > 10) :
			$error_message = 'You have requested more than 10 students transcript at a time!';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		$master_content = '';	
		$total_student = count($academic_info_ids);	
		$single_student = 0;			        	

		$school = School::whereId(Session::get('school_id'))->first();			       		
    

        //Student Info Table
		$student_table = "<table style='width: 67%' border='1' cellspacing='0' cellpadding='3' class='info'>
							<tr>
								<td><h4>Name:</h4></td>
								<td>" . $academic_info->student->name . "</td>
								<td><h4>Roll</h4></td>
								<td>" . str_pad($academic_info->roll, 2, 0, STR_PAD_LEFT) . "</td>
							</tr>
							<tr>
								<td><h4>Shift:</h4></td>
								<td>" . $academic_info->shift->name . "</td>
								<td><h4>Class</h4></td>
								<td>" . $academic_info->classe->name . "</td>
							</tr>	
							<tr>
								<td><h4>Section:</h4></td>
								<td>" . $academic_info->section->name . "</td>
								<td><h4>Group</h4></td>
								<td>" . $academic_info->department->name . "</td>
							</tr>														
							<tr>
								<td><h4>Obtained Marks:</h4></td>
								<td>hello</td>
								<td><h4>Position<br/>()</h4></td>
								<td>
									Section:<br/>
									Overall: 
								</td>
							</tr>
						 </table>";	        

        //GPA Table
       	$gpa_table = "<h4>Overall CGPA</h4>" .
       	"<table border='1' cellspacing='0' cellpadding='2' class='gpa'><tr>";			


		     

        //Xtra
		$grade_table = "<table style='width: 170px' border='1' cellspacing='0' cellpadding='1' class='grade'>
							<tr>
								<th>Grade</th>
								<th>Marks</th>
								<th>Point</th>																
							</tr>
							<tr>
								<td>A+</td>
								<td>80-100</td>
								<td>5.0</td>
							</tr>	
							<tr>
								<td>A</td>
								<td>70-79</td>
								<td>4.0</td>
							</tr>
							<tr>
								<td>A-</td>
								<td>60-69</td>
								<td>3.5</td>
							</tr>
							<tr>
								<td>B</td>
								<td>50-59</td>
								<td>3.0</td>
							</tr>
							<tr>
								<td>C</td>
								<td>40-49</td>
								<td>2.0</td>
							</tr>
							<tr>
								<td>D</td>
								<td>33-39</td>
								<td>1.0</td>
							</tr>
							<tr>
								<td>F</td>
								<td>00-32</td>
								<td>0.0</td>
							</tr>																																		
						 </table>";	

		$guardian = "<p class='guardian'>Guardian</p>";
		$class_teacher = "<p class='class-teacher'>Class Teacher</p>";
		$headmaster = "<p class='headmaster'>" . $school->highest_post . "</p>";          
		$powered_by = "<p class='power_by'>Powered by: rajIT Solutions Ltd.</p>";

		//PDF HTML Data
		$html_header = "<!DOCTYPE html>
							<html lang='en'>	
								<head>
									<meta http-equiv='Content-Type' content='text/html; charset=utf-8'/>
									<meta http-equiv='X-UA-Compatible' content='IE=edge'>		
									<meta name='viewport' content='width=device-width, initial-scale=1'>

									<title>Tabulation Sheet</title>

									<link rel='stylesheet' type='text/css' href='css/pdf-transcript.css'/>								
								</head>

								<body>
											<div id='main-container' class='container-fluid'>";

		$html_footer = "					</div> <!-- end main-container -->	
								</body>
							</html>	";	

		$logo_path = ltrim($school->logo, '/');

		$school_logo = "<img src='" . $logo_path . "' class='logo'/>";	

		$school_signature = '';
		if(isset($school->signature) && $school->signature!= '') :
			$signature_path = ltrim($school->signature, '/');
			$school_signature = "<p  class='signature'><img src='" . $signature_path . "'/></p>";		
		endif;							

		$school_name = "<h1>" . $school_logo . $school->name . "</h1>";

		$exam_trans = "<h3>Academic Transcript - " . $academic_year . "</h3>"; 					

		$content = $school_name . $exam_trans . $student_table . $grade_table  . $gpa_table . $guardian . $class_teacher . $headmaster . $school_signature . $powered_by;	

		if($single_student < $total_student) :
			$content .= "<div class='page-break'></div>";
		endif;
		
		$master_content .= $content;

	
		//End If All Exam is selected
		$title = 'Easy SchoolMate - Transcript Generate';
		$breadcrumb = 'exam.transcript.create:Transcript Form|exam.transcript.studentlist:Student List|Transcript Generate';			

		return View::make('student.admitcard.generate')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withMaster_content($master_content)
					->withExam_id($exam_id)
					->withClasse_id($classe_id);

	}




/*	public function studentlist() {

		if(isset($_POST['academic_year'])) :
			$data = Input::all();
			$validation = AcademicInfo::sectionPerValidate($data);

			if($validation->fails()) :
				$error_message = 'Something went wrong! Please try again';
				return Redirect::back()->withError_message($error_message);			
			endif;
		endif;		

		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));
		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$department_id = Esm::filterInput('department_id', Input::get('department_id'));
		$section_id = Esm::filterInput('section_id', Input::get('section_id'));

		$academic_infos = AcademicInfo::whereAcademic_year($academic_year)
									  ->whereClasse_id($classe_id)
									  ->whereDepartment_id($department_id)
									  ->whereSection_id($section_id)
									  ->get();

		if($academic_infos->count() == 0) :
			$error_message = 'There is no student to download ID card';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$title = 'Easy SchoolMate - ID Card - Students List';
		$breadcrumb = 'student.idcard.index:ID Card|Students List';									

		return View::make('student.admitcard.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id)
					->withAcademic_infos($academic_infos);		

	}*/



/*	public function postSearch() {

		$academic_year = Input::get('academic_year');

		if($academic_year == '') :
			$error_message = 'Academic year is required';
			return Redirect::back()->withError_message($error_message);
		endif;	

		if(!ctype_digit($academic_year)) :
			$error_message = 'Invalid academic year';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$db_year_lists = AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');		
		
		if(!in_array($academic_year, $db_year_lists)) :
			$error_message = 'Invalid academic year';
			return Redirect::back()->withError_message($error_message);
		endif;	

		return Redirect::route('student.idcard.getsearch', $academic_year);

	}	
*/


/*	public function getSearch($academic_year) {

		if($academic_year == '') :
			$error_message = 'Academic year is required';
			return Redirect::route('student.idcard.index')->withError_message($error_message);
		endif;	

		if(!ctype_digit($academic_year)) :
			$error_message = 'Invalid academic year';
			return Redirect::route('student.idcard.index')->withError_message($error_message);
		endif;	

		$db_year_lists = AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');		
		
		if(!in_array($academic_year, $db_year_lists)) :
			$error_message = 'Invalid academic year';
			return Redirect::route('student.idcard.index')->withError_message($error_message);
		endif;			

		$title = 'Easy SchoolMate - ID Card';
		$breadcrumb = 'student.idcard.index:ID Card|Dashboard';
		$classes = Classe::orderBy('id')->get();

		//Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');	
		$current_year = $academic_year;

		return View::make('student.idcard.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes)
					->withYear_lists($year_lists)
					->withCurrent_year($current_year);

	}*/	



}