<?php

class StudentFourthSubjectController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.student.fourthsubject');
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'studentlist', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}



	public function index() {

		$title = 'Easy SchoolMate - Fourth Subject Assign';
		$breadcrumb = 'student.fourthsubject.index:Fourth Subject Assign|Dashboard';
		$classes = Classe::whereHas_optional_subject(1)->orderBy('id')->get();
		$current_year = date('Y');

		return View::make('student.fourthsubject.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes)
					->withCurrent_year($current_year);

	}



	public function create() {

		$title = 'Easy SchoolMate - Custom Fourth Subject Assign';
		$breadcrumb = 'student.fourthsubject.index:Fourth Subject Assign|Custom Fourth Subject Assign';
		$class_lists = ['' => 'Select class'] + Classe::whereHas_optional_subject(1)->orderBy('id')->lists('name', 'id');
		$department_lists = ['' => 'Select department'];
		$section_lists = ['' => 'Select section'];

		//Academic Year dropdown list
		$academic_years_list = [];
		$academic_years_list[''] = 'Select academic year';
		$current_year = date('Y');
		$initial_year = $current_year - 10;
		$final_year = $current_year + 1;

		foreach(range($initial_year, $final_year) as $index) :
			$academic_years_list[$index] = $index;
		endforeach;	

		return View::make('student.fourthsubject.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withAcademic_years_list($academic_years_list);

	}



	public function studentlist() {

		if(isset($_POST['academic_year'])) :
			$data = Input::all();
			$validation = AcademicInfo::sectionPerValidate($data);

			if($validation->fails()) :
				return Redirect::back()->withErrors($validation);			
			endif;
		endif;		

		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));

		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$class = Classe::whereId($classe_id)->first();

		$department_id = Esm::filterInput('department_id', Input::get('department_id'));
		$department = Department::whereId($department_id)->first();

		$section_id = Esm::filterInput('section_id', Input::get('section_id'));
		$section = Section::whereId($section_id)->first();

		if($class->has_optional_subject == 0) :
			$error_message = 'The class does not have fourth subject';
			return Redirect::back()->withError_message($error_message);
		endif;	

		//What are those students
		$academic_infos = AcademicInfo::whereAcademic_year($academic_year)
										->whereClasse_id($classe_id)
										->whereDepartment_id($department_id)
										->whereSection_id($section_id)
										->orderBy('roll')
										->get();
										
		if($academic_infos->count() == 0) :
			$error_message = 'There is no student found!';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$optional_subject_lists = ['' => 'Select fourth subject'] + 
									Subject::join('classe_subject', 'classe_subject.subject_id', '=', 'subjects.id')
											->where(function($query) use ($classe_id, $department_id) {
			
												if(isset($classe_id) && $classe_id != '') :
													$query->whereClasse_id($classe_id);
												endif;	

												if(isset($department_id) && $department_id != '') :
													$query->whereDepartment_id($department_id);
												endif;	

											})->whereOptional(1)->select('subjects.*')->lists('name', 'id');		

		$title = 'Easy SchoolMate - Student Fourth Subject List';
		$breadcrumb = 'student.fourthsubject.index:Fourth Subject Assign|Student Fourth Subject List';

		return View::make('student.fourthsubject.studentlist')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_year($academic_year)
					->withClass($class)
					->withDepartment($department)
					->withSection($section)
					->withAcademic_infos($academic_infos)
					->withOptional_subject_lists($optional_subject_lists);

	}



	public function store() {

		$academic_year = Input::get('academic_year');
		$classe_id = Input::get('classe_id');
		$class = Classe::whereId($classe_id)->first();		
		$department_id = Input::get('department_id');
		$section_id = Input::get('section_id');

		if($class->has_optional_subject == 0) :
			$error_message = 'The class does not have fourth subject';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;			

		//What are those students
		$academic_infos = AcademicInfo::whereAcademic_year($academic_year)
										->whereClasse_id($classe_id)
										->whereDepartment_id($department_id)
										->whereSection_id($section_id)
										->orderBy('roll')
										->get();

		$optional_subjects = Subject::join('classe_subject', 'classe_subject.subject_id', '=', 'subjects.id')
											->where(function($query) use ($classe_id, $department_id) {
			
												if(isset($classe_id) && $classe_id != '') :
													$query->whereClasse_id($classe_id);
												endif;	

												if(isset($department_id) && $department_id != '') :
													$query->whereDepartment_id($department_id);
												endif;	

											})->whereOptional(1)
											  ->select('subjects.id')
											  ->get()
											  ->toArray();	

		//Checker
		foreach($academic_infos as $academic_info) :
			$this_4th_sub_id = Input::get($academic_info->id);

			if(!isset($this_4th_sub_id)) :
				$error_message = 'Invalid field name';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;	

			if($this_4th_sub_id == '') :
				$error_message = 'Fourth subject field is required';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;	

			$is_valid_4th = array_search($this_4th_sub_id, array_column($optional_subjects, 'id'));

			if($is_valid_4th === false) :
				$error_message = 'Fourth subject id is invalid';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;	
		endforeach;	

		//Update Fourth Subject
		foreach($academic_infos as $academic_info) :
			FourthSubject::whereAcademicinfo_id($academic_info->id)->delete();

			$fourth_subject = new FourthSubject;
			$fourth_subject->academicinfo_id = $academic_info->id;
			$fourth_subject->subject_id = Input::get($academic_info->id);
			$fourth_subject->save();
		endforeach;		

		$message = 'You have successfully assigned fourth subject';
		return Redirect::route('student.fourthsubject.show', [$academic_year, $classe_id, $department_id, $section_id])
						->withMessage($message);

	}



	public function show($academic_year, $classe_id, $department_id, $section_id) {

		$class = Classe::whereId($classe_id)->first();

		if($class->has_optional_subject == 0) :
			$error_message = 'The class does not have fourth subject';
			return Redirect::back()->withError_message($error_message);
		endif;	

		//What are those students
		$academic_infos = AcademicInfo::whereAcademic_year($academic_year)
										->whereClasse_id($classe_id)
										->whereDepartment_id($department_id)
										->whereSection_id($section_id)
										->orderBy('roll')
										->get();
										
		if($academic_infos->count() == 0) :
			$error_message = 'There is no student found!';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$title = 'Easy SchoolMate - Student Fourth Subject List';
		$breadcrumb = 'student.fourthsubject.index:Fourth Subject Assign|Student Fourth Subject List';


		return View::make('student.fourthsubject.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_infos($academic_infos)
					->withAcademic_year($academic_year)
					->withClass($class)
					->withDepartment_id($department_id)
					->withSection_id($section_id);		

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