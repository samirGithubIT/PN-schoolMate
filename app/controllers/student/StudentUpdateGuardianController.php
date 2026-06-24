<?php

class StudentUpdateGuardianController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.student.update');
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}



	public function edit($academic_year, $classe_id, $department_id, $section_id) {

		$title = 'Easy SchoolMate - Edit Guardian Info';
		$breadcrumb = 'student.updatebasic.index:Update Info|Edit Guardian Info';

		$academic_infos = AcademicInfo::whereAcademic_year($academic_year)->whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSection_id($section_id)->orderBy('roll')->get();

		if($academic_infos->count() == 0) :
			$error_message = 'There is no student to edit guardian information';
			return Redirect::back()->withError_message($error_message);
		endif;	

		return View::make('student.update.edit-guardian')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_infos($academic_infos)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id);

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

			$field_fathername = 'fathername-' . $selected_academicinfo_id;
			$field_mothername = 'mothername-' . $selected_academicinfo_id;
			$field_guardianname = 'guardianname-' . $selected_academicinfo_id;
			$field_fatheroccupation = 'fatheroccupation-' . $selected_academicinfo_id;
			$field_motheroccupation = 'motheroccupation-' . $selected_academicinfo_id;
			$field_guardianoccupation = 'guardianoccupation-' . $selected_academicinfo_id;
			$field_fathermobile = 'fathermobile-' . $selected_academicinfo_id;
			$field_mothermobile = 'mothermobile-' . $selected_academicinfo_id;
			$field_guardianmobile = 'guardianmobile-' . $selected_academicinfo_id;
			$field_guardianemail = 'guardianemail-' . $selected_academicinfo_id;
			$field_guardianincome = 'guardianincome-' . $selected_academicinfo_id;
			$field_relation = 'relation-' . $selected_academicinfo_id;			

			$student_id = AcademicInfo::whereId($selected_academicinfo_id)->pluck('student_id');			
			$guardian_id = Guardian::whereStudent_id($student_id)->pluck('id');

			if(isset($guardian_id)) :
				$guardian = Guardian::find($guardian_id);
				
				if(Input::get($field_fathername) != '') :
					$guardian->father_name = Input::get($field_fathername);
				endif;

				if(Input::get($field_mothername) != '') :
					$guardian->mother_name = Input::get($field_mothername);
				endif;	
				
				if(Input::get($field_guardianname) != '') :
					$guardian->guardian_name = Input::get($field_guardianname);
				endif;	

				if(Input::get($field_fatheroccupation) != '') :
					$guardian->father_occupation = Input::get($field_fatheroccupation);
				endif;	

				if(Input::get($field_motheroccupation) != '') :
					$guardian->mother_occupation = Input::get($field_motheroccupation);
				endif;	

				if(Input::get($field_guardianoccupation) != '') :
					$guardian->guardian_occupation = Input::get($field_guardianoccupation);
				endif;	

				if(Input::get($field_fathermobile) != '') :
					$guardian->father_mobile = Input::get($field_fathermobile);
				endif;	

				if(Input::get($field_mothermobile) != '') :
					$guardian->mother_mobile = Input::get($field_mothermobile);
				endif;	

				if(Input::get($field_guardianmobile) != '') :
					$guardian->guardian_mobile = Input::get($field_guardianmobile);
				endif;	

				if(Input::get($field_guardianemail) != '') :
					$guardian->guardian_email = Input::get($field_guardianemail);
				endif;	

				if(Input::get($field_guardianincome) != '') :
					$guardian->guardian_income = Input::get($field_guardianincome);
				endif;

				if(Input::get($field_relation) != '') :
					$guardian->relation = Input::get($field_relation);
				endif;																																			

				$guardian->update();
			else :
				$guardian = new Guardian;

				$guardian->student_id = $student_id;

				if(Input::get($field_fathername) != '') :
					$guardian->father_name = Input::get($field_fathername);
				endif;

				if(Input::get($field_mothername) != '') :
					$guardian->mother_name = Input::get($field_mothername);
				endif;	
				
				if(Input::get($field_guardianname) != '') :
					$guardian->guardian_name = Input::get($field_guardianname);
				endif;	

				if(Input::get($field_fatheroccupation) != '') :
					$guardian->father_occupation = Input::get($field_fatheroccupation);
				endif;	

				if(Input::get($field_motheroccupation) != '') :
					$guardian->mother_occupation = Input::get($field_motheroccupation);
				endif;	

				if(Input::get($field_guardianoccupation) != '') :
					$guardian->guardian_occupation = Input::get($field_guardianoccupation);
				endif;	

				if(Input::get($field_fathermobile) != '') :
					$guardian->father_mobile = Input::get($field_fathermobile);
				endif;	

				if(Input::get($field_mothermobile) != '') :
					$guardian->mother_mobile = Input::get($field_mothermobile);
				endif;	

				if(Input::get($field_guardianmobile) != '') :
					$guardian->guardian_mobile = Input::get($field_guardianmobile);
				endif;	

				if(Input::get($field_guardianemail) != '') :
					$guardian->guardian_email = Input::get($field_guardianemail);
				endif;	

				if(Input::get($field_guardianincome) != '') :
					$guardian->guardian_income = Input::get($field_guardianincome);
				endif;

				if(Input::get($field_relation) != '') :
					$guardian->relation = Input::get($field_relation);
				endif;		

				$guardian->save();
			endif;	

		endforeach;		

		$current_year = date('Y');	
		
		if($academic_year == $current_year) :
			$message = 'You have successfully updated students guardian information';
			return Redirect::route('student.updatebasic.index')
							->withMessage($message)
							->withId($classe_id)
							->withDepartment_id($department_id)
							->withSection_id($section_id);
		else :
			$message = 'You have successfully updated students guardian information';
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

	

}