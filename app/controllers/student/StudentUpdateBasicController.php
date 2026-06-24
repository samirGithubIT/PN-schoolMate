<?php

class StudentUpdateBasicController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.student.update');
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}



	public function index() {

		$title = 'Easy SchoolMate - Update Info';
		$breadcrumb = 'student.updatebasic.index:Update Info|Dashboard';
		$classes = Classe::orderBy('id')->get();

		//Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');	
		$current_year = date('Y');

		return View::make('student.update.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes)
					->withYear_lists($year_lists)
					->withCurrent_year($current_year);

	}



	public function edit($academic_year, $classe_id, $department_id, $section_id) {

		$title = 'Easy SchoolMate - Edit Basic Info';
		$breadcrumb = 'student.updatebasic.index:Update Info|Edit Basic Info';

		$academic_infos = AcademicInfo::whereAcademic_year($academic_year)->whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSection_id($section_id)->get();

		if($academic_infos->count() == 0) :
			$error_message = 'There is no student to edit basic information';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$gender_lists = ['' => 'Select gender', 1 => 'Male', 2 => 'Female'];
		$religion_lists = ['' => 'Select religion', 'Islam' => 'Islam', 'Hindu' => 'Hindu', 'Buddhist' => 'Buddhist', 'Christian' => 'Christian', 'Other' => 'Other'];			

		return View::make('student.update.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_infos($academic_infos)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id)
					->withGender_lists($gender_lists)
					->withReligion_lists($religion_lists);

	}



	public function update($academic_year, $classe_id, $department_id, $section_id) {

		if($academic_year !== Input::get('academic_year')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	
		
		if($classe_id !== Input::get('classe_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		if($department_id !== Input::get('department_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		if($section_id !== Input::get('section_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	
		
		$academic_infos = AcademicInfo::whereAcademic_year($academic_year)
									  ->whereClasse_id($classe_id)
									  ->whereDepartment_id($department_id)
									  ->whereSection_id($section_id)
									  ->get();

		$selected_academicinfo_ids = [];
		
		foreach($academic_infos as $academic_info) :
			$field_nm = 'academicinfo-' . $academic_info->id;
			if($academic_info->id == Input::get($field_nm)) :
				$selected_academicinfo_ids[$academic_info->id] = $academic_info->id;
			endif;	
		endforeach; 

		foreach($selected_academicinfo_ids as $selected_academicinfo_id) :

			$field_studentname = 'studentname-' . $selected_academicinfo_id;
			$field_studentno = 'studentno-' . $selected_academicinfo_id;
			$field_ledgerno = 'ledgerno-' . $selected_academicinfo_id;
			$field_gender = 'gender-' . $selected_academicinfo_id;
			$field_birthdate = 'birthdate-' . $selected_academicinfo_id;
			$field_religion = 'religion-' . $selected_academicinfo_id;
			$field_mobile = 'mobile-' . $selected_academicinfo_id;
			$field_email = 'email-' . $selected_academicinfo_id;

			$student_id = AcademicInfo::whereId($selected_academicinfo_id)->pluck('student_id');			

			if(isset($student_id)) :
				$student = Student::find($student_id);
				$student->name = Input::get($field_studentname);
				
				if(Input::get($field_studentno) != '') :
					$student->student_no = Input::get($field_studentno);
				endif;
				if(Input::get($field_ledgerno) != '') :
					$student->ledgerno = Input::get($field_ledgerno);
				endif;

				if(Input::get($field_gender) != '') :
					$student->gender = Input::get($field_gender);
				endif;

				if(Input::get($field_birthdate) != '') :
					$student->date_of_birth = Input::get($field_birthdate);
				endif;

				if(Input::get($field_religion) != '') :
					$student->religion = Input::get($field_religion);
				endif;

				if(Input::get($field_mobile) != '') :
					$student->mobile = Input::get($field_mobile);
				endif;

				if(Input::get($field_email) != '') :
					$student->email = Input::get($field_email);
				endif;																

				$student->update();
			else :
				$student = new Student;
				$student->name = Input::get($field_studentname);

				if(Input::get($field_studentno) != '') :
					$student->student_no = Input::get($field_studentno);
				endif;
				if(Input::get($field_ledgerno) != '') :
					$student->ledgerno = Input::get($field_ledgerno);
				endif;

				if(Input::get($field_gender) != '') :
					$student->gender = Input::get($field_gender);
				endif;

				if(Input::get($field_birthdate) != '') :
					$student->date_of_birth = Input::get($field_birthdate);
				endif;

				if(Input::get($field_religion) != '') :
					$student->religion = Input::get($field_religion);
				endif;

				if(Input::get($field_mobile) != '') :
					$student->mobile = Input::get($field_mobile);
				endif;

				if(Input::get($field_email) != '') :
					$student->email = Input::get($field_email);
				endif;

				$student->save();

				$new_student_id = $student->id;

				$this_academic_info = AcademicInfo::find($selected_academicinfo_id);
				$this_academic_info->student_id = $new_student_id;
				$this_academic_info->update();
			endif;	

		endforeach;		

		$current_year = date('Y');	
		
		if($academic_year == $current_year) :
			$message = 'You have successfully updated students basic information';
			return Redirect::route('student.updatebasic.index')
							->withMessage($message)
							->withId($classe_id)
							->withDepartment_id($department_id)
							->withSection_id($section_id);
		else :
			$message = 'You have successfully updated students basic information';
			return Redirect::route('student.updatebasic.getsearch', $academic_year)
							->withMessage($message)
							->withId($classe_id)
							->withDepartment_id($department_id)
							->withSection_id($section_id);
		endif;		

	}



	public function excelEdit($academic_year, $classe_id, $department_id, $section_id) {

	}



	public function excelUpdate($academic_year, $classe_id, $department_id, $section_id) {

	}



	public function postSearch() {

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

		return Redirect::route('student.updatebasic.getsearch', $academic_year);

	}



	public function getSearch($academic_year) {

		if($academic_year == '') :
			$error_message = 'Academic year is required';
			return Redirect::route('student.updatebasic.index')->withError_message($error_message);
		endif;	

		if(!ctype_digit($academic_year)) :
			$error_message = 'Invalid academic year';
			return Redirect::route('student.updatebasic.index')->withError_message($error_message);
		endif;	

		$db_year_lists = AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');		
		
		if(!in_array($academic_year, $db_year_lists)) :
			$error_message = 'Invalid academic year';
			return Redirect::route('student.updatebasic.index')->withError_message($error_message);
		endif;			

		$title = 'Easy SchoolMate - Update Info';
		$breadcrumb = 'student.updatebasic.index:Update Info|Dashboard';
		$classes = Classe::orderBy('id')->get();

		//Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');	
		$current_year = $academic_year;

		return View::make('student.update.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes)
					->withYear_lists($year_lists)
					->withCurrent_year($current_year);

	}	



}