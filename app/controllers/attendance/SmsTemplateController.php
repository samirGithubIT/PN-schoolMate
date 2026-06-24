<?php

class SmsTemplateController extends BaseController {

	public function __construct() {

		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.attendance.smscontent');
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);
	}



	public function index() {

		$title = 'Easy SchoolMate - SMS Template';
		$breadcrumb = 'attendance.smscontent.index:SMS Template|Dashboard';

		$smstemplates = SmsContent::orderBy('id')->paginate(Esm::paginate());
		return View::make('attendance.smstemplate.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withSmstemplates($smstemplates);
	}



	public function create() {

		$title = 'Easy SchoolMate - Add SMS Template';
		$breadcrumb = 'attendance.smscontent.index:SMS Template|Add SMS Template';

		return View::make('attendance.smstemplate.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);
	}



	public function store() {

		$data = Input::all();
		$validation = SmsContent::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$smstemplate = new SmsContent;
		$smstemplate->content = Input::get('content');
		$smstemplate->save();

		$id = $smstemplate->id;

		$page = ceil(SmsContent::count()/Esm::paginate());

		$message = 'You have successfully created a new SMS template';
		return Redirect::route('attendance.smscontent.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Edit SMS Template';
		$breadcrumb = 'attendance.smscontent.index:SMS Template|Edit SMS Template';

		$smstemplate = SmsContent::find($id);
		return View::make('attendance.smstemplate.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withSmstemplate($smstemplate);		

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$data = Input::all();
		$validation = SmsContent::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;		

		$smstemplate = SmsContent::find($id);
		$smstemplate->content = Input::get('content');
		$smstemplate->update();

		$count = SmsContent::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the SMS template';
		return Redirect::route('attendance.smscontent.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$smstemplate = SmsContent::find($id);
		$smstemplate->delete();

		$error_message = 'You have deleted the SMS template';
		return Redirect::back()->withError_message($error_message);		

	}



}