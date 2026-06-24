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
		$student_id = Esm::filterInput('student_id', Input::get('student_id'));
		$guardian_mobile = Esm::filterInput('guardian_mobile', Input::get('guardian_mobile'));
		// $student_password	= Input::get('password');
		
		if($school_id == '') :
			$error_message = 'Please Select School';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;

	/*	if($student_id == '') :
			$error_message = 'Please Enter Student ID';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif; */
		
		if($guardian_mobile == '') :
			$error_message = 'Please Enter Guardian Mobile Number';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;

		/*if($student_password == '') :
			$error_message = 'Please Enter Password';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;*/	
		// $studentpanel = User::whereSchool_id($school_id)->whereName($student_id)->whereType(3)->get();

		$database = School::whereId($school_id)->pluck('database');
		Session::put('school_db', $database);
		Session::put('school_id', $school_id);

		$studentpanel = AcademicInfo::whereStudent_id($student_id)->get();
		if($studentpanel->count() == 0) :
			$error_message = 'No Student Found';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;
		
		$guardian = Guardian::whereGuardian_mobile($guardian_mobile)->get(); 
		if($guardian->count() == 0) :
			$error_message = 'Guardian Mobile Number does not match';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;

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

/*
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
		$validation = School::loginValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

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

		$database = School::whereId($school_id)->pluck('database');
		Session::put('school_db', $database);	
		Session::put('school_id', $school_id);	

		return Redirect::route('studentpanel.home');

	}



	public function home() {

		$title = 'Easy SchoolMate - Student Panel Home';

		return View::make('studentpanel.home')->withTitle($title);

	}



	public function exitStudentPanel() {

		Session::forget('school_db');
		Session::forget('school_id');

		$message = 'Thank you for visiting';
		return Redirect::route('studentpanel.login')->withMessage($message);

	}
*/


}