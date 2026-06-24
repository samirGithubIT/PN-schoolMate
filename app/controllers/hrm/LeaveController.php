<?php

class LeaveController extends BaseController {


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
		$breadcrumb = 'hrm.leave.index:Salary|hrm.index:Dashboard';

		$leaves = HRMLeave::orderBy('id', 'DESC')->get();

		return View::make('hrm.leave.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLeaves($leaves);
	}


	public function create() {

		$title = 'Easy SchoolMate - Leave Entry';
		$breadcrumb = 'hrm.leave.index:Index|Add New Leave';

		$employees = HRMEmployee::all();
		$leave_types = HRMLeaveType::all();

		return View::make('hrm.leave.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withEmployees($employees)
					->withLeave_types($leave_types);

	}


	public function store() {

		$data = Input::all();

		$validation = HRMLeave::validate($data);

		if($validation->fails()):
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$hrm_leave = new HRMLeave;
		$hrm_leave->employee_id = Input::get('employee_id');
		$hrm_leave->leave_type = Input::get('leave_type');
		$hrm_leave->start_date = Input::get('start_date');
		$hrm_leave->end_date = Input::get('end_date');
		$hrm_leave->in_days = Input::get('in_days');
		$hrm_leave->save();

		$id = $hrm_leave->id;

		$page = ceil(HRMLeave::count()/Esm::paginate());

		$message = 'You have successfully created a leave';
		return Redirect::route('hrm.leave.index', ['page' => $page])
						->withMessage($message)
						->withId($id);
	}


	public function show() {
		
		$title = 'Easy SchoolMate - Leave Report';
		$breadcrumb = 'hrm.leave.index:Index|Leave Report';

		if(Input::get('start_date') && Input::get('end_date')) {
			//dd(Input::get('start_date'));

			$leaves = HRMLeave::where('start_date', '>=', Input::get('start_date'))
							  ->where('end_date', '<=', Input::get('end_date'))
							  ->get();

			return View::make('hrm.leave.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLeaves($leaves);
		}

		return View::make('hrm.leave.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);

	}


	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Leave';
		$breadcrumb = 'hrm.leave.index:Index|Edit Leave';
		$leave = HRMLeave::find($id);

		$employees = HRMEmployee::all();
		$leave_types = HRMLeaveType::all();

		return View::make('hrm.leave.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLeave($leave)
					->withEmployees($employees)
					->withLeave_types($leave_types);
	}



	public function update($id) {

		//dd($id);

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$data = Input::all();
		$validation = HRMLeave::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		// Update Payment Head and Description
		$hrm_leave = HRMLeave::find($id);	
		$hrm_leave->employee_id = Input::get('employee_id');
		$hrm_leave->leave_type = Input::get('leave_type');
		$hrm_leave->start_date = Input::get('start_date');
		$hrm_leave->end_date = Input::get('end_date');
		$hrm_leave->in_days = Input::get('in_days');	
		$hrm_leave->update();

		$count = HRMLeave::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the leave data';
		return Redirect::route('hrm.leave.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}


	public function destroy($id) {
		//dd($id);

		// if($id !== Input::get('id')) :
		// 	$error_message = 'Something went wrong! Please try again';
		// 	return Redirect::back()->withError_message($error_message);
		// endif;

		// $hrm_leave = HRMLeave::find($id);
		// $hrm_leave->delete();

		// $error_message = 'You have deleted the leave';
		// return Redirect::back()->withError_message($error_message);

		return Redirect::back();

	}


	public function leave_type_create() {

		$title = 'Easy SchoolMate - Add Payment Head';
		$breadcrumb = 'hrm.leave.index:Index|Leave Type';

		$leave_types = HRMLeaveType::all();

		return View::make('hrm.leave.leave-type-create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLeave_types($leave_types);

	}


	public function leave_type_store() {

		$data = Input::all();

		//dd($data);

		$validation = HRMLeaveType::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$hrm_leave_type = new HRMLeaveType;
		$hrm_leave_type->name = Input::get('name');
		$hrm_leave_type->days = Input::get('days');
		$hrm_leave_type->save();

		$id = $hrm_leave_type->id;	

		$page = ceil(HRMLeaveType::count()/Esm::paginate());

		$message = 'You have successfully create a new leave type';
		return Redirect::route('hrm.leave-type.create', ['page' => $page])
						->withMessage($message)
						->withId($id);
	}


	public function Leave_type_edit($id) {

		$title = 'Easy SchoolMate - Edit Leave Type';
		$breadcrumb = 'hrm.leave.index:Index|hrm.leave-type.create:Leave Type Create|Edit Leave Type';
		$leave_type = HRMLeaveType::find($id);

		return View::make('hrm.leave.leave-type-edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLeave_type($leave_type);
	}


	public function leave_type_update($id) {

		//dd($id);

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$data = Input::all();
		$validation = HRMLeaveType::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		// Update Payment Head and Description
		$hrm_leave_type = HRMLeaveType::find($id);	
		$hrm_leave_type->name = Input::get('name');
		$hrm_leave_type->days = Input::get('days');		
		$hrm_leave_type->update();

		$count = HRMLeaveType::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the leave type';
		return Redirect::route('hrm.leave-type.create', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}


	public function leave_type_destroy($id) {

		// if($id !== Input::get('id')) :
		// 	$error_message = 'Something went wrong! Please try again';
		// 	return Redirect::back()->withError_message($error_message);
		// endif;

		// $hrm_leave_type = HRMLeaveType::find($id);
		// $hrm_leave_type->delete();

		// $error_message = 'You have deleted the leave-type';
		// return Redirect::back()->withError_message($error_message);

		return Redirect::back();
	}
}