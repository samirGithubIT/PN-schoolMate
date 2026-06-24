<?php

class SettingStudentpanelController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.setting.student_panel');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}



	public function index() {

		$title = 'Easy SchoolMate - Student Panel';
		$breadcrumb = 'setting.studentpanel.index:Student Panel|Control Student Panel';

		$school_id = Session::get('school_id');
		$school = School::find($school_id);

		return View::make('setting.studentpanel.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withSchool($school);

	}



	public function status($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again 1';
			return Redirect::back()->withError_message($error_message);
		endif;

		$school_id = Session::get('school_id');

		if($id != $school_id) :
			$error_message = 'Something went wrong! Please try again 2';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$studentpanel = Input::get('studentpanel');

		if($studentpanel != 1 && $studentpanel != 0) :
			$error_message = 'Something went wrong! Please try again 3';
			return Redirect::back()->withError_message($error_message);
		endif;		
		
		$school = School::find($id);
		$school->studentpanel = $studentpanel;
		$school->update();

		if($studentpanel == 1) :
			$message = 'You have opened student panel';
			return Redirect::back()->withMessage($message)->withId($id);
		else :
			$error_message = 'You have closed student panel';
			return Redirect::back()->withError_message($error_message)->withId($id);		
		endif;			

	}		



}