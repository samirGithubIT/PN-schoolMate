<?php

class EmployeeController extends BaseController {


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

		$employees = HRMEmployee::orderBy('id')->paginate(Esm::paginate());

		return View::make('hrm.employee.index')
					->withEmployees($employees)
					->withTitle($title)
					->withBreadcrumb($breadcrumb);
	}


	public function create() {

		$title = 'Easy SchoolMate - Add New Designation';
		$breadcrumb = 'hrm.employee.index:Index|Add New Employee';

		$departments = HRMDepartment::all();
		$designations = HRMDesignation::all();

		return View::make('hrm.employee.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withDepartments($departments)
					->withDesignations($designations);

	}


	public function store() {

		$data = Input::all();

		$validation = HRMEmployee::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$hrm_employee = new HRMEmployee;
		$hrm_employee->full_name = Input::get('full_name');
		$hrm_employee->department = Input::get('department');
		$hrm_employee->designation = Input::get('designation');
		$hrm_employee->employee_id = Input::get('employee_id');
		$hrm_employee->account_number = Input::get('account_number');
		$hrm_employee->email = Input::get('email');
		$hrm_employee->personal_mobile = Input::get('personal_mobile');
		$hrm_employee->save();

		$id = $hrm_employee->id;	

		$page = ceil(HRMEmployee::count()/Esm::paginate());

		$message = 'You have successfully create a new employee';
		return Redirect::route('hrm.employee.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}


	public function show($id) {

		$title = 'Easy SchoolMate - Employee Details';
		$breadcrumb = 'hrm.employee.index:Index|Employee Details';

		$employee = HRMEmployee::find($id);
		$department = HRMDepartment::where('id', $employee->department)->first();
		$designation = HRMDesignation::where('id', $employee->designation)->first();
		$educations = HRMEmployeeEducation::where('employee_id', $id)->orderBy('order')->get();
		$experiences = HRMEmployeeExperience::where('employee_id', $id)->orderBy('order')->get();

		return View::make('hrm.employee.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withEmployee($employee)
					->withDepartment($department)
					->withDesignation($designation)
					->withEducations($educations)
					->withExperiences($experiences);
	}


	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Payment Head';
		$breadcrumb = 'hrm.employee.index:Index|Edit Employee';
		$employee = HRMEmployee::find($id);
		$departments = HRMDepartment::all();
		$designations = HRMDesignation::all();

		return View::make('hrm.employee.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withEmployee($employee)
					->withDepartments($departments)
					->withDesignations($designations);

	}



	public function update($id) {
		//dd(Input::get('id'));

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$data = Input::all();
		$validation = HRMEmployee::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		// Update Payment Head and Description
		$hrm_employee = HRMEmployee::find($id);	
		$hrm_employee->full_name = Input::get('full_name');
		$hrm_employee->department = Input::get('department');
		$hrm_employee->designation = Input::get('designation');
		$hrm_employee->employee_id = Input::get('employee_id');
		$hrm_employee->email = Input::get('email');
		$hrm_employee->personal_mobile = Input::get('personal_mobile');
		$hrm_employee->dateofjoining = Input::get('dateofjoining');
		$hrm_employee->employee_class = Input::get('employee_class');
		$hrm_employee->salary = Input::get('salary');
		$hrm_employee->nickname = Input::get('nickname');
		$hrm_employee->father_name = Input::get('father_name');
		$hrm_employee->mother_name = Input::get('mother_name');
		$hrm_employee->dateofbirth = Input::get('dateofbirth');
		$hrm_employee->mobile_official = Input::get('mobile_official');
		$hrm_employee->mobile_emergency = Input::get('mobile_emergency');
		$hrm_employee->home_phone = Input::get('home_phone');
		$hrm_employee->curr_addr_street = Input::get('curr_addr_street');
		$hrm_employee->curr_addr_ward = Input::get('curr_addr_ward');
		$hrm_employee->curr_addr_post = Input::get('curr_addr_post');
		$hrm_employee->curr_addr_postcode = Input::get('curr_addr_postcode');
		$hrm_employee->curr_addr_thana = Input::get('curr_addr_thana');
		$hrm_employee->curr_addr_district = Input::get('curr_addr_district');
		$hrm_employee->curr_addr_state = Input::get('curr_addr_state');
		$hrm_employee->curr_addr_country = Input::get('curr_addr_country');
		$hrm_employee->perm_addr_street = Input::get('perm_addr_street');
		$hrm_employee->perm_addr_ward = Input::get('perm_addr_ward');
		$hrm_employee->perm_addr_post = Input::get('perm_addr_post');
		$hrm_employee->perm_addr_postcode = Input::get('perm_addr_postcode');
		$hrm_employee->perm_addr_thana = Input::get('perm_addr_thana');
		$hrm_employee->perm_addr_district = Input::get('perm_addr_district');
		$hrm_employee->perm_addr_state = Input::get('perm_addr_state');
		$hrm_employee->perm_addr_country = Input::get('perm_addr_country');
		$hrm_employee->nid = Input::get('nid');
		$hrm_employee->birthid = Input::get('birthid');
		$hrm_employee->drivinglicense = Input::get('drivinglicense');
		$hrm_employee->incometax = Input::get('incometax');
		$hrm_employee->update();

		$count = HRMEmployee::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the employee data';
		return Redirect::back()
						->withMessage($message)
						->withId($id);

	}



	public function destroy($id) {
		//dd($id);

		// if($id !== Input::get('id')) :
		// 	$error_message = 'Something went wrong! Please try again';
		// 	return Redirect::back()->withError_message($error_message);
		// endif;
		// 
		// $hrm_employee = HRMEmployee::find($id);
		// $hrm_employee->delete();
		// 
		// $error_message = 'Employee deleted';
		// return Redirect::back()->withError_message($error_message);

		return Redirect::back();
	}



	public function education_create($id) {
		//dd($id);

		$title = 'Easy SchoolMate - Add New Education';
		$breadcrumb = 'hrm.employee.index:Index|Add New Education';

		$educations = HRMEmployeeEducation::where('employee_id', $id)->orderBy('order')->get();

		return View::make('hrm.employee.education-create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withEducations($educations)
					->withId($id);

	}



	public function education_store() {

		$data = Input::all();

		$validation = HRMEmployeeEducation::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$hrm_employee_edu = new HRMEmployeeEducation;
		$hrm_employee_edu->employee_id = Input::get('employee_id');
		$hrm_employee_edu->degree = Input::get('degree');
		$hrm_employee_edu->group = Input::get('group');
		$hrm_employee_edu->institute = Input::get('institute');
		$hrm_employee_edu->result = Input::get('result');
		$hrm_employee_edu->pass_year = Input::get('pass_year');
		$hrm_employee_edu->order = Input::get('order');
		$hrm_employee_edu->save();

		$id = $hrm_employee_edu->id;	

		$page = ceil(HRMEmployeeEducation::count()/Esm::paginate());

		$message = 'You have successfully created a new education';
		return Redirect::back()
						->withMessage($message)
						->withId($id);

	}

	public function education_edit($id) {

		$title = 'Easy SchoolMate - Edit Education';
		$breadcrumb = 'hrm.employee.index:Index|hrm.employee.create:Employee Create|hrm.employee.education-create:Education Create|Edit Education';
		
		$education = HRMEmployeeEducation::find($id);

		return View::make('hrm.employee.education-edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withEducation($education);
	}

	public function education_update($id) {
		//dd(Input::get('id'));

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$data = Input::all();

		$validation = HRMEmployeeEducation::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		// Update Payment Head and Description
		$hrm_employee_edu = HRMEmployeeEducation::find($id);	
		$hrm_employee_edu->degree = Input::get('degree');
		$hrm_employee_edu->group = Input::get('group');
		$hrm_employee_edu->institute = Input::get('institute');
		$hrm_employee_edu->result = Input::get('result');
		$hrm_employee_edu->pass_year = Input::get('pass_year');
		$hrm_employee_edu->order = Input::get('order');
		$hrm_employee_edu->update();

		$count = HRMEmployeeEducation::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the education data';
		return Redirect::back()
						->withMessage($message)
						->withId($id);

	}



	public function education_destroy($id) {
		//dd($id);

		// if($id !== Input::get('id')) :
		// 	$error_message = 'Something went wrong! Please try again';
		// 	return Redirect::back()->withError_message($error_message);
		// endif;
		// 
		// $hrm_employee_edu = HRMEmployeeEducation::find($id);
		// $hrm_employee_edu->delete();
		// 
		// $error_message = 'Education deleted';
		// return Redirect::back()->withError_message($error_message);

		return Redirect::back();
	}



	public function experience_create($id) {
		//dd($id);

		$title = 'Easy SchoolMate - Add New experience';
		$breadcrumb = 'hrm.employee.index:Index|Add New Experience';

		$experiences = HRMEmployeeExperience::where('employee_id', $id)->orderBy('order')->get();

		return View::make('hrm.employee.experience-create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withExperiences($experiences)
					->withId($id);

	}


	public function experience_store() {

		$data = Input::all();

		$validation = HRMEmployeeExperience::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$hrm_employee_exp = new HRMEmployeeExperience;
		$hrm_employee_exp->employee_id = Input::get('employee_id');
		$hrm_employee_exp->company_name = Input::get('company_name');
		$hrm_employee_exp->designation = Input::get('designation');
		$hrm_employee_exp->duration = Input::get('duration');
		$hrm_employee_exp->responsibility = Input::get('responsibility');
		$hrm_employee_exp->order = Input::get('order');
		$hrm_employee_exp->save();

		$id = $hrm_employee_exp->id;	

		$page = ceil(HRMEmployeeExperience::count()/Esm::paginate());

		$message = 'You have successfully created a new experience';
		return Redirect::back()
						->withMessage($message)
						->withId($id);

	}

	public function experience_edit($id) {

		$title = 'Easy SchoolMate - Edit Experience';
		$breadcrumb = 'hrm.employee.index:Index|hrm.employee.create:Employee Create|hrm.employee.experience-create:Experience Create|Edit Education';
		
		$experience = HRMEmployeeExperience::find($id);

		return View::make('hrm.employee.experience-edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withExperience($experience);
	}


	public function experience_update($id) {
		//dd(Input::get('id'));

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$data = Input::all();

		$validation = HRMEmployeeExperience::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		// Update Payment Head and Description
		$hrm_employee_exp = HRMEmployeeExperience::find($id);	
		$hrm_employee_exp->company_name = Input::get('company_name');
		$hrm_employee_exp->designation = Input::get('designation');
		$hrm_employee_exp->duration = Input::get('duration');
		$hrm_employee_exp->responsibility = Input::get('responsibility');
		$hrm_employee_exp->order = Input::get('order');
		$hrm_employee_exp->update();

		$count = HRMEmployeeExperience::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the experience data';
		return Redirect::back()
						->withMessage($message)
						->withId($id);

	}


	public function experience_destroy($id) {
		//dd($id);

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;
		
		$hrm_employee_exp = HRMEmployeeExperience::find($id);
		$hrm_employee_exp->delete();
		
		$error_message = 'Experience deleted';
		return Redirect::back()->withError_message($error_message);

		return Redirect::back();
	}

	public function payroll_create($emp_id) {
		//dd($id);
		$title = 'Easy SchoolMate - HRM Payroll Assign';
		//$breadcrumb = 'hrm.employee.index:Index|hrm.employee.create:Employee Create|hrm.employee.experience-create:Experience Create|Edit Education';
		$employee=HRMEmployee::find($emp_id);
		$payrolls=HrmPayrollKhat::all();
		return View::make('hrm.employee.hrm_payroll')
					->withTitle($title)
					->withEmployee($employee)
					->withPayrolls($payrolls);
		
	}
	public function payroll_store() {
		//dd($id);
		$title = 'Easy SchoolMate - HRM Payroll Assign';
		//$breadcrumb = 'hrm.employee.index:Index|hrm.employee.create:Employee Create|hrm.employee.experience-create:Experience Create|Edit Education';
		$emp_id=Input::get('emp_id');
		$khats=Input::get('khat');
		$is_active=Input::get('is_active');

		$emp_payroll_khat_count=TeachersPayrollSalary::where('employee_id',$emp_id)->count();
		if($emp_payroll_khat_count>0){
			TeachersPayrollSalary::where('employee_id',$emp_id)->delete();
		}
		if (isset($is_active)) {
			$is_active=1;
		}
		else{
			$is_active=0;

		}
		$basic=0;
		foreach($khats as $key=>$value){
			$teacher_payroll_salary=new TeachersPayrollSalary;
			$teacher_payroll_salary->employee_id=$emp_id;
			$teacher_payroll_salary->hrm_payroll_khat_id=$value;
			if($value==1){
				$basic=Input::get('amount_'.$value);
			}
			if($value==2){
				$house_rent_count=HRMHouseRent::where('emp_id',$emp_id)->get();
				if(count($house_rent_count)>0){
					HRMHouseRent::where('emp_id',$emp_id)->first()->delete();
				}
				$new_row=new HRMHouseRent;
				$new_row->emp_id=$emp_id;
				$new_row->house_rent_percent=Input::get('amount_'.$value);
				$new_row->save();

				$percent=($basic*$new_row->house_rent_percent)/100;
				$teacher_payroll_salary->amount=round($percent);
			}
			else{
				$teacher_payroll_salary->amount=Input::get('amount_'.$value);
			}
			$teacher_payroll_salary->type=HrmPayrollKhat::find($value)->type;
			$teacher_payroll_salary->is_active=$is_active;
			$teacher_payroll_salary->save();
		}

		$message = 'You have successfully saved Teacher payroll Khats';
		return Redirect::back()
						->withMessage($message);
		
	}


}