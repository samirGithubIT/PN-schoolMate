<?php

class StudentUpdateMedicalController extends BaseController {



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

		$title = 'Easy SchoolMate - Edit Medical Info';
		$breadcrumb = 'student.updatebasic.index:Update Info|Edit Medical Info';

		$academic_infos = AcademicInfo::whereAcademic_year($academic_year)->whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSection_id($section_id)->get();

		if($academic_infos->count() == 0) :
			$error_message = 'There is no student to edit medical information';
			return Redirect::back()->withError_message($error_message);
		endif;	

		return View::make('student.update.edit-medical')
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

			$field_height = 'height-' . $selected_academicinfo_id;
			$field_weight = 'weight-' . $selected_academicinfo_id;
			$field_eyecolor = 'eyecolor-' . $selected_academicinfo_id;
			$field_bloodgroup = 'bloodgroup-' . $selected_academicinfo_id;
			$field_specialdisease = 'specialdisease-' . $selected_academicinfo_id;

			$student_id = AcademicInfo::whereId($selected_academicinfo_id)->pluck('student_id');			
			$medicalinfo_id = MedicalInfo::whereStudent_id($student_id)->pluck('id');

			if(isset($medicalinfo_id)) :
				$medicalinfo = MedicalInfo::find($medicalinfo_id);
				
				if(Input::get($field_height) != '') :
					$medicalinfo->height = Input::get($field_height);
				endif;

				if(Input::get($field_weight) != '') :
					$medicalinfo->weight = Input::get($field_weight);
				endif;

				if(Input::get($field_eyecolor) != '') :
					$medicalinfo->eye_color = Input::get($field_eyecolor);
				endif;

				if(Input::get($field_bloodgroup) != '') :
					$medicalinfo->blood_group = Input::get($field_bloodgroup);
				endif;

				if(Input::get($field_specialdisease) != '') :
					$medicalinfo->special_disease = Input::get($field_specialdisease);
				endif;																

				$medicalinfo->update();
			else :
				$medicalinfo = new MedicalInfo;

				$medicalinfo->student_id = $student_id;

				if(Input::get($field_height) != '') :
					$medicalinfo->height = Input::get($field_height);
				endif;

				if(Input::get($field_weight) != '') :
					$medicalinfo->weight = Input::get($field_weight);
				endif;

				if(Input::get($field_eyecolor) != '') :
					$medicalinfo->eye_color = Input::get($field_eyecolor);
				endif;

				if(Input::get($field_bloodgroup) != '') :
					$medicalinfo->blood_group = Input::get($field_bloodgroup);
				endif;

				if(Input::get($field_specialdisease) != '') :
					$medicalinfo->special_disease = Input::get($field_specialdisease);
				endif;		

				$medicalinfo->save();
			endif;	

		endforeach;		

		$current_year = date('Y');	
		
		if($academic_year == $current_year) :
			$message = 'You have successfully updated students medical information';
			return Redirect::route('student.updatebasic.index')
							->withMessage($message)
							->withId($classe_id)
							->withDepartment_id($department_id)
							->withSection_id($section_id);
		else :
			$message = 'You have successfully updated students medical information';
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