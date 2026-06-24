<?php

class UserController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);

	}



	public function getLogin() {

		$title = 'Easy SchoolMate - Login';
		return View::make('login')->withTitle($title);

	}



	public function postLogin() {

		$data = Input::all();
		$validation = User::loginValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$user_data = ['name' => Input::get('name'), 'password' => Input::get('password')];		
		$user_status = User::whereName(Input::get('name'))->pluck('status');	

		if(isset($user_status) && $user_status != true) :
			$error_message = 'Your account has been deactivated';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;		

		if(Auth::attempt($user_data)) :
			return Redirect::route('home');
		else :
			$error_message = 'Invalid username & password combination';				
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;					

	}	



	public function getLogout() {

		Auth::logout();
		Session::forget('school_db');
		Session::forget('school_id');
		
		$message = 'You are now logged out';
		return Redirect::route('user.login')->withMessage($message);

	}	



}