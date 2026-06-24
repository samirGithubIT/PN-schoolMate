<?php

class StudentClassResetController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.student.classreset');
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'studentlist','store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);		

	}



	public function index() {

		$title = 'Easy SchoolMate - Class Reset';
		$breadcrumb = 'student.classreset.index:Class Reset|Dashboard';
		$classes = Classe::orderBy('id')->get();
		$current_year = date('Y');

		return View::make('student.classreset.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes)
					->withCurrent_year($current_year);

	}	



	public function create() {

		$title = 'Easy SchoolMate - Custom Class Reset';
		$breadcrumb = 'student.classreset.index:Class Reset|Custom Class Reset';
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name', 'id');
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

		return View::make('student.classreset.create')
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
										
		if($academic_infos->count() == 0) :
			$error_message = 'There is no student found!';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$title = 'Easy SchoolMate - Student List';
		$breadcrumb = 'student.classreset.index:Class Reset|Student List';

		return View::make('student.classreset.studentlist')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_year($academic_year)
					->withClass($class)
					->withDepartment($department)
					->withSection($section)
					->withAcademic_infos($academic_infos);

	}	



	public function show($academic_year, $classe_id, $department_id, $section_id) {

		$class = Classe::whereId($classe_id)->first();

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
										
		$title = 'Easy SchoolMate - Student List';
		$breadcrumb = 'student.classreset.index:Class Reset|Student List';

		return View::make('student.classreset.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_infos($academic_infos)
					->withAcademic_year($academic_year)
					->withClass($class)
					->withDepartment_id($department_id)
					->withSection_id($section_id);		

	}



	public function destroy() {

		$academic_year = Input::get('academic_year');
		$classe_id = Input::get('classe_id');
		$class = Classe::whereId($classe_id)->first();		
		$department_id = Input::get('department_id');
		$section_id = Input::get('section_id');	
		
		//What are those students
		$academic_infos = AcademicInfo::whereAcademic_year($academic_year)
										->whereClasse_id($classe_id)
										->whereDepartment_id($department_id)
										->whereSection_id($section_id)
										->orderBy('roll')
										->get();	

		$delete_academicinfo_ids = [];
		
		foreach($academic_infos as $academic_info) :
			if(Input::get($academic_info->id) == $academic_info->id) :
				$delete_academicinfo_ids[] = $academic_info->id;
			endif;
		endforeach;	

		if(count($delete_academicinfo_ids) == 0) :
			$error_message = 'You have not selected any student to delete';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		foreach($delete_academicinfo_ids as $delete_academicinfo_id) :
			$student_id = AcademicInfo::whereId($delete_academicinfo_id)->pluck('student_id');

			$academic_info = AcademicInfo::find($delete_academicinfo_id);
			$academic_info->delete();

			$rest_records = AcademicInfo::whereStudent_id($student_id)->count();

			Mark::whereAcademicinfo_id($delete_academicinfo_id)->delete();

			if($rest_records == 0) :
				$student = 	Student::find($student_id);
				$student->delete();

				Guardian::whereStudent_id($student_id)->delete();
				AddressInfo::whereStudent_id($student_id)->delete();
				MedicalInfo::whereStudent_id($student_id)->delete();
			endif;
		endforeach;	

		if(count($delete_academicinfo_ids) == 1) :
			$error_message = 'You have deleted selected student from the class';
		endif;	

		if(count($delete_academicinfo_ids) > 1) :
			$error_message = 'You have deleted selected students from the class';
		endif;		

		return Redirect::route('student.classreset.show', [$academic_year, $classe_id, $department_id, $section_id])
						->withError_message($error_message);						

	}



}