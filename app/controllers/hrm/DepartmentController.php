<?php

class DepartmentController extends BaseController {


	public function __construct() {

		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		// $this->beforeFilter('auth.inventory.item');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);		

	}


	public function index() {

		$title = 'Easy SchoolMate - HRM';
		$breadcrumb = 'Index';

		$depts = HRMDepartment::orderBy('id')->paginate(Esm::paginate());

		return View::make('hrm.department.index')
					->withDepts($depts)
					->withTitle($title)
					->withBreadcrumb($breadcrumb);
	}


	public function create() {

		$title = 'Easy SchoolMate - Add New Department';
		$breadcrumb = 'hrm.department.index:Index|Add New Department';

		return View::make('hrm.department.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);

	}


	public function store() {

		$data = Input::all();

		$validation = HRMDepartment::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$hrm_dept = new HRMDepartment;
		$hrm_dept->name = Input::get('name');
		$hrm_dept->display_name = Input::get('display_name');	
		$hrm_dept->save();

		$id = $hrm_dept->id;	

		$page = ceil(HRMDepartment::count()/Esm::paginate());

		$message = 'You have successfully created a new Department';
		return Redirect::route('hrm.department.index', ['page' => $page])
						->withMessage($message)
						->withId($id);
	}


	public function show($id) {

		// $studentfee = PaymentHead::find($id);
		// $title = 'Easy SchoolMate - Payment Title - ' . $studentfee->title;
		// $breadcrumb = 'studentfee.paymenthead.index:Studentfee Fee|Studentfee Fee Title - ' . $studentfee->title;

		// return View::make('studentfee.paymentHead.show')
		// 			->withTitle($title)
		// 			->withBreadcrumb($breadcrumb)
		// 			->withStudentfee($studentfee);

	}


	public function edit($id) {
		//dd($id);

		$title = 'Easy SchoolMate - Edit Payment Head';
		$breadcrumb = 'hrm.department.index:Index|Edit Department';
		$dept = HRMDepartment::find($id);

		return View::make('hrm.department.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withDept($dept);

	}



	public function update($id) {
		//dd(Input::get('id'));
		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$data = Input::all();
		$validation = HRMDepartment::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		// Update Payment Head and Description
		$hrm_dept = HRMDepartment::find($id);	
		$hrm_dept->name = Input::get('name');
		$hrm_dept->display_name = Input::get('display_name');		
		$hrm_dept->update();

		$count = HRMDepartment::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the department';
		return Redirect::route('hrm.department.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function destroy($id) {
		// if($id !== Input::get('id')) :
		// 	$error_message = 'Something went wrong! Please try again';
		// 	return Redirect::back()->withError_message($error_message);
		// endif;

		// $hrm_dept = HRMDepartment::find($id);
		// $hrm_dept->delete();

		// $error_message = 'You have deleted the department';
		//return Redirect::back()->withError_message($error_message);
		
		return Redirect::back();
	}



}