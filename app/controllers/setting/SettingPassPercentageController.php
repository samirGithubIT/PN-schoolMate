<?php

class SettingPassPercentageController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.setting.exam_setup');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);		

	}



	public function index() {

		$title = 'Easy SchoolMate - Passing Percentage';
		$breadcrumb = 'setting.pass_percentage.index:Passing Percentage|Dashboard';
		$pass_percentages = PassPercentageValue::orderBy('id')->paginate(Esm::paginate());

		return View::make('setting.pass_percentage.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withPass_percentages($pass_percentages);	

	}



	public function create() {

		$title = 'Easy SchoolMate - Add Passing Percentage Value';
		$breadcrumb = 'setting.pass_percentage.index:Passing Percentage|Add Passing Percentage';
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name', 'id');
		
		return View::make('setting.pass_percentage.create')
					->withTitle($title)
					->withClass_lists($class_lists)
					->withBreadcrumb($breadcrumb);

	}



	public function store() {

		$data = Input::all();

		$validation = PassPercentageValue::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$pass_percentage = new PassPercentageValue;
		$pass_percentage->classe_id = Input::get('classe_id');
		$pass_percentage->name = Input::get('name');
		$pass_percentage->percentage_pass_val = Input::get('percentage_pass_val');		
		$pass_percentage->save();

		$id = $pass_percentage->id;

		$message = 'You have successfully created a new passing percentage value';
		return Redirect::route('setting.pass_percentage.index')
						->withMessage($message)
						->withId($id);

	}



	public function show($id) {

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Passing Percentage Value';
		$breadcrumb = 'setting.pass_percentage.index:Passing Percentage|Edit Passing Percentage';
		$pass_percentage = PassPercentageValue::find($id);
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name', 'id');

		return View::make('setting.pass_percentage.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withPass_percentage($pass_percentage)
					->withClass_lists($class_lists);

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';			
			return Redirect::back()->withError_message($error_message);
		endif;	

		$data = Input::all();
		$validation = PassPercentageValue::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$pass_percentage = PassPercentageValue::find($id);
		$pass_percentage->classe_id = Input::get('classe_id');
		$pass_percentage->name = Input::get('name');
		$pass_percentage->percentage_pass_val = Input::get('percentage_pass_val');		
		$pass_percentage->update();

		$count = PassPercentageValue::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());			

		$message = 'You have successfully updated the passing percentage';
		return Redirect::route('setting.pass_percentage.index')
						->withMessage($message)
						->withId($id);


	}


	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$pass_percentage = PassPercentageValue::find($id);
		$pass_percentage->delete();

		$error_message = 'You have deleted the passing percentage';
		return Redirect::back()->withError_message($error_message);			

	}



}