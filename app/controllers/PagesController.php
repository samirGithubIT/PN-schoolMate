<?php

class PagesController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
	
	}



	public function home() {

		if(Auth::check()) :
			$type = Auth::user()->type;
			if($type == 1) :
				return Redirect::route('admin.home');
			endif;

			if($type == 2) :
				$school_id = Auth::user()->school_id;
				
				$database = School::whereId($school_id)->pluck('database');
				Session::put('school_db', $database);
				Session::put('school_id', $school_id);
				return Redirect::route('dashboard');
			endif;			
		else :
			return Redirect::route('user.login');
		endif;

	}



	public function dashboard() {

		$title = 'Easy SchoolMate - Home';

		return View::make('dashboard')->withTitle($title);

	}



}