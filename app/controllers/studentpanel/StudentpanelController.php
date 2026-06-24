<?php

class StudentpanelController extends BaseController {


	public function __construct() {

		parent::__construct(); 
		$this->beforeFilter('csrf', ['on' =>['post', 'put', 'delete']]);
	}


	public function login() {

		$title = 'Easy SchoolMate - Student Panel';
		$school_lists = ['' => 'Select school'] + School::where('name', '!=', 'Demo School')->orderBy('name', 'asc')->lists('name', 'id');
		return View::make('student-login')
					->withTitle($title)
					->withSchool_lists($school_lists);
	}


	public function postLogin() {

	
		$data = Input::all();
		$school_id = Input::get('id');
		$guardian_mobile = Esm::filterInput('guardian_mobile', Input::get('guardian_mobile'));
		Session::put('guardian_mobile', $guardian_mobile);
		
		
		if($school_id == '') :
			$error_message = 'Please Select School';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;

	

		$student_id=0;
		$database = School::whereId($school_id)->pluck('database');
		Session::put('school_db', $database);
		Session::put('school_id', $school_id);
		//For Laboraatory 
		if($database=="_rglhs2")
		{
			$school_id = Input::get('id');

		$studentpanel = School::whereId($school_id)->pluck('studentpanel');
		$studentpanel_password = School::whereId($school_id)->pluck('studentpanel_password');		

		if($studentpanel == 0) :
			$error_message = 'Student panel is temporarily closed';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

			if($studentpanel_password != Input::get('password')) :
				$error_message = 'School & password combination was incorrect';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;	

		}
		else
		{
		  if($guardian_mobile == '') :
			$error_message = 'Please Enter Guardian Mobile Number';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;
			$guardian = Guardian::whereGuardian_mobile($guardian_mobile)->get();
			if($guardian->count() == 0) :
				$error_message = 'Guardian Mobile Number does not match';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;
			$student_id=$guardian[0]->student_id;
			Session::put('student_id', $student_id);
		}

		

	    /*$studentpanel = AcademicInfo::whereStudent_id($student_id)->get();
		if($studentpanel->count() == 0) :
			$error_message = 'No Student Found';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;*/
		
		

		return Redirect::route('studentpanel.home');
	}


	public function home() {

		$title = 'Easy SchoolMate - Student Panel Home';

		return View::make('studentpanel.home')->withTitle($title);
	}


	public function exitStudentPanel() {

		// Session::forget('school_db');
		// Session::forget('school_id');

		$message = 'Thank you for visiting';
		return Redirect::route('studentpanel.login')->withMessage($message);
	}

}