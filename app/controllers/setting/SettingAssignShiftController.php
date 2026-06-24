<?php

class SettingAssignShiftController extends BaseController {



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

		$title = 'Easy SchoolMate - Shift Assign';
		$breadcrumb = 'setting.assign_shift.index:Class Shift|Dashboard';
		$classes = Classe::orderBy('id')->paginate(Esm::paginate());

		return View::make('setting.assign_shift.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes);

	}



	public function edit($class_id,$department_id) {

		$title = 'Easy SchoolMate - Assign Shift';
		$breadcrumb = 'setting.assign_shift.index:Class Shift|Assign Class Shift';
		$shifts = Shift::orderBy('id')->get();		

		return View::make('setting.assign_shift.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClass_id($class_id)
					->withDepartment_id($department_id)
					->withShifts($shifts);

	}



	public function update($class_id,$department_id) {

		if($class_id !== Input::get('class_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		if($department_id !== Input::get('department_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$class_has_department = ClasseDepartment::whereClasse_id($class_id)->whereDepartment_id($department_id)->count();

		if($class_has_department == 0) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		//Delete & Insert = Update Classeshift
		ClasseShift::whereClasse_id($class_id)->whereDepartment_id($department_id)->delete();

		$shifts_id = [];
		$shifts = Shift::get();
		if($shifts->count() > 0) :
			foreach($shifts as $shift) :
				$shft_id = $shift->id;

				if(Input::get('shift-' . $shft_id) == $shft_id) :
					$shifts_id[] = $shft_id;
				endif;	
			endforeach;

			if(count($shifts_id) > 0) :
				foreach($shifts_id as $shift_id) :
					$data_array = ['classe_id' => $class_id, 'department_id' => $department_id, 'shift_id' => $shift_id];
					ClasseShift::create($data_array);
				endforeach;	
			endif;	
		endif;

		$count = Classe::where('id', '<=', $class_id)->count();
		$page = ceil($count/Esm::paginate());			

		$message = 'You have successfully updated the class shift';		
		return Redirect::route('setting.assign_shift.index', ['page' => $page])
						->withMessage($message)
						->withId($class_id)
						->withDepartment_id($department_id);			

	}



	public function destroy($class_id,$department_id) {

		if($class_id !== Input::get('class_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		if($department_id !== Input::get('department_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$class_has_department = ClasseDepartment::whereClasse_id($class_id)->whereDepartment_id($department_id)->count();

		if($class_has_department == 0) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		ClasseShift::whereClasse_id($class_id)->whereDepartment_id($department_id)->delete();

		$error_message = 'You have unassigned all shift';
		return Redirect::back()->withError_message($error_message);				

	}	



}

?>