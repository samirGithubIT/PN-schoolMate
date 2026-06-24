<?php

class StudentUpdateAddressController extends BaseController {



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

		$title = 'Easy SchoolMate - Edit Address Info';
		$breadcrumb = 'student.updatebasic.index:Update Info|Edit Address Info';

		$academic_infos = AcademicInfo::whereAcademic_year($academic_year)->whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSection_id($section_id)->get();

		if($academic_infos->count() == 0) :
			$error_message = 'There is no student to edit address information';
			return Redirect::back()->withError_message($error_message);
		endif;	

		return View::make('student.update.edit-address')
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

			$field_village = 'village-' . $selected_academicinfo_id;
			$field_postoffice = 'postoffice-' . $selected_academicinfo_id;
			$field_postalcode = 'postalcode-' . $selected_academicinfo_id;
			$field_thana = 'thana-' . $selected_academicinfo_id;
			$field_district = 'district-' . $selected_academicinfo_id;
			$field_division = 'division-' . $selected_academicinfo_id;
			$field_country = 'country-' . $selected_academicinfo_id;

			$student_id = AcademicInfo::whereId($selected_academicinfo_id)->pluck('student_id');			
			$addressinfo_id = AddressInfo::whereStudent_id($student_id)->pluck('id');

			if(isset($addressinfo_id)) :
				$addressinfo = AddressInfo::find($addressinfo_id);
				
				if(Input::get($field_village) != '') :
					$addressinfo->village = Input::get($field_village);
				endif;

				if(Input::get($field_postoffice) != '') :
					$addressinfo->post_office = Input::get($field_postoffice);
				endif;	
				
				if(Input::get($field_postalcode) != '') :
					$addressinfo->postal_code = Input::get($field_postalcode);
				endif;	

				if(Input::get($field_thana) != '') :
					$addressinfo->thana = Input::get($field_thana);
				endif;	

				if(Input::get($field_district) != '') :
					$addressinfo->district = Input::get($field_district);
				endif;	

				if(Input::get($field_division) != '') :
					$addressinfo->division = Input::get($field_division);
				endif;	

				if(Input::get($field_country) != '') :
					$addressinfo->country = Input::get($field_country);
				endif;	

				$addressinfo->update();
			else :
				$addressinfo = new AddressInfo;

				$addressinfo->student_id = $student_id;

				if(Input::get($field_village) != '') :
					$addressinfo->village = Input::get($field_village);
				endif;

				if(Input::get($field_postoffice) != '') :
					$addressinfo->post_office = Input::get($field_postoffice);
				endif;	
				
				if(Input::get($field_postalcode) != '') :
					$addressinfo->postal_code = Input::get($field_postalcode);
				endif;	

				if(Input::get($field_thana) != '') :
					$addressinfo->thana = Input::get($field_thana);
				endif;	

				if(Input::get($field_district) != '') :
					$addressinfo->district = Input::get($field_district);
				endif;	

				if(Input::get($field_division) != '') :
					$addressinfo->division = Input::get($field_division);
				endif;	

				if(Input::get($field_country) != '') :
					$addressinfo->country = Input::get($field_country);
				endif;		

				$addressinfo->save();
			endif;	

		endforeach;		

		$current_year = date('Y');	
		
		if($academic_year == $current_year) :
			$message = 'You have successfully updated students address information';
			return Redirect::route('student.updatebasic.index')
							->withMessage($message)
							->withId($classe_id)
							->withDepartment_id($department_id)
							->withSection_id($section_id);
		else :
			$message = 'You have successfully updated students address information';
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