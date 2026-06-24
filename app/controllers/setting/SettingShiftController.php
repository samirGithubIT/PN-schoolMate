<?php

class SettingShiftController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.setting.shift_setup');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}



	public function index() {

		$title = 'Easy SchoolMate - Shift';
		$breadcrumb = 'setting.shift.index:Shift|Dashboard';
		$shifts = Shift::orderBy('id')->paginate(Esm::paginate());

		return View::make('setting.shift.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withShifts($shifts);

	}



	public function create() {

		$title = 'Easy SchoolMate - Add Shift';
		$breadcrumb = 'setting.shift.index:Shift|Add Shift';

		return View::make('setting.shift.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);

	}



	public function store() {

		$data = Input::all();

		$validation = Shift::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	


		//Insert Shift
		$shift = new Shift;
		$shift->name = Input::get('name');
		$shift->save();

		//Page
		$page = ceil(Shift::count()/Esm::paginate());
		$id = $shift->id;

		$message = 'You have successfully created a new shift';
		return Redirect::route('setting.shift.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function show($id) {

		$exist = Shift::whereId($id)->count();

		if($exist == 0) :
			$error_message = 'There is no shift with this id';
			return Redirect::route('setting.shift.index')->withError_message($error_message);
		endif;	

		$shift = Shift::find($id);

		$title = 'Easy SchoolMate - Shift - ' . $shift->name;
		$breadcrumb = 'setting.shift.index:Shift|Shift - ' . $shift->name;

		return View::make('setting.shift.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withShift($shift);

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Shift';
		$breadcrumb = 'setting.shift.index:Shift|Edit Shift';
		$shift = Shift::find($id);

		return View::make('setting.shift.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withShift($shift);

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';			
			return Redirect::back()->withError_message($error_message);
		endif;	

		$data = Input::all();
		$validation = Shift::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		//Update Shift
		$shift = Shift::find($id);
		$shift->name = Input::get('name');
		$shift->update();

		//Page
		$count = Shift::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the shift';
		return Redirect::route('setting.shift.index', ['page' => $page])
						->withMessage($message)
						->withId($id);		

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$shift = Shift::find($id);
		$shift->delete();

		$error_message = 'You have deleted the shift';
		return Redirect::back()->withError_message($error_message);		

	}



}

?>