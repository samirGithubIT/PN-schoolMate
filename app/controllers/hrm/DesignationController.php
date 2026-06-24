<?php

class DesignationController extends BaseController {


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

		$designations = HRMDesignation::orderBy('id')->paginate(Esm::paginate());

		return View::make('hrm.designation.index')
					->withDesignations($designations)
					->withTitle($title)
					->withBreadcrumb($breadcrumb);
	}


	public function create() {

		$title = 'Easy SchoolMate - Add New Designation';
		$breadcrumb = 'hrm.designation.index:Index|Add New Designation';

		return View::make('hrm.designation.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);

	}


	public function store() {

		$data = Input::all();

		$validation = HRMDesignation::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$hrm_desig = new HRMDesignation;
		$hrm_desig->name = Input::get('name');
		$hrm_desig->display_name = Input::get('display_name');	
		$hrm_desig->save();

		$id = $hrm_desig->id;	

		$page = ceil(HRMDesignation::count()/Esm::paginate());

		$message = 'You have successfully created a new Designation';
		return Redirect::route('hrm.designation.index', ['page' => $page])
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

		$title = 'Easy SchoolMate - Edit Payment Head';
		$breadcrumb = 'hrm.designation.index:Index|Edit Department';
		$designation = HRMDesignation::find($id);

		return View::make('hrm.designation.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withDesignation($designation);

	}



	public function update($id) {

		//dd(Input::get('id'));
		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$data = Input::all();
		$validation = HRMDesignation::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		// Update Payment Head and Description
		$hrm_desig = HRMDesignation::find($id);	
		$hrm_desig->name = Input::get('name');
		$hrm_desig->display_name = Input::get('display_name');		
		$hrm_desig->update();

		$count = HRMDesignation::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the designation';
		return Redirect::route('hrm.designation.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function destroy($id) {

		// if($id !== Input::get('id')) :
		// 	$error_message = 'Something went wrong! Please try again';
		// 	return Redirect::back()->withError_message($error_message);
		// endif;

		// $hrm_desig = HRMDesignation::find($id);
		// $hrm_desig->delete();

		// $error_message = 'You have deleted the department';
		// return Redirect::back()->withError_message($error_message);
		
		return Redirect::back();

	}



}