<?php

class SettingDepartmentController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post','put','delete']]);
		$this->beforeFilter('auth.setting.class_setup');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}



	public function index() {

		$title = 'Easy SchoolMate - Department';
		$breadcrumb = 'setting.department.index:Department|Dashboard';
		$departments = Department::orderBy('id')->paginate(Esm::paginate());

		return View::make('setting.department.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withDepartments($departments);

	}



	public function create() {

		$title = 'Easy SchoolMate - Add Department';
		$breadcrumb = 'setting.department.index:Department|Add Department';

		return View::make('setting.department.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);

	}



	public function store() {

		$data = Input::all();

		$validation = Department::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	


		//Insert Department
		$department = new Department;
		$department->name = Input::get('name');
		$department->save();

		//Page
		$page = ceil(Department::count()/Esm::paginate());
		$id = $department->id;

		$message = 'You have successfully created a new department';
		return Redirect::route('setting.department.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function show($id) {

		$exist = Department::whereId($id)->count();

		if($exist == 0) :
			$error_message = 'There is no department with this id';
			return Redirect::route('setting.department.index')->withError_message($error_message);
		endif;	

		$department = Department::find($id);

		$title = 'Easy SchoolMate - Department - ' . $department->name;
		$breadcrumb = 'setting.department.index:Department|Department - ' . $department->name;

		return View::make('setting.department.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withDepartment($department);

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Department';
		$breadcrumb = 'setting.department.index:Department|Edit Department';
		$department = Department::find($id);

		return View::make('setting.department.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withDepartment($department);

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';			
			return Redirect::back()->withError_message($error_message);
		endif;	

		$data = Input::all();
		$validation = Department::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		//Update Department
		$department = Department::find($id);
		$department->name = Input::get('name');
		$department->update();

		//Page
		$count = Department::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the department';
		return Redirect::route('setting.department.index', ['page' => $page])
						->withMessage($message)
						->withId($id);		

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$department = Department::find($id);
		$department->delete();

		$error_message = 'You have deleted the department';
		return Redirect::back()->withError_message($error_message);		

	}



}

?>