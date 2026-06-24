<?php

class SettingAssignSubjectController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.setting.subject_setup');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}



	public function index() {

		$title = 'Easy SchoolMate - Subject Assign';
		$breadcrumb = 'setting.assign_subject.index:Class Subject|Dashboard';
		$classes = Classe::orderBy('id')->paginate(Esm::paginate());

		return View::make('setting.assign_subject.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes);

	}



	public function edit($class_id,$department_id) {

		$title = 'Easy SchoolMate - Assign Subject';
		$breadcrumb = 'setting.assign_subject.index:Class Subject|Assign Class Subject';
		$subjects = Subject::orderBy('id')->get();		

		return View::make('setting.assign_subject.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClass_id($class_id)
					->withDepartment_id($department_id)
					->withSubjects($subjects);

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

		//Delete & Insert = Update ClasseSubject
		ClasseSubject::whereClasse_id($class_id)->whereDepartment_id($department_id)->delete();

		$subjects_id = [];
		$subjects = Subject::get();
		if($subjects->count() > 0) :
			foreach($subjects as $subject) :
				$sub_id = $subject->id;

				if(Input::get('subject-' . $sub_id) == $sub_id) :
					$subjects_id[] = $sub_id;
				endif;	
			endforeach;

			if(count($subjects_id) > 0) :
				foreach($subjects_id as $subject_id) :
					$data_array = ['classe_id' => $class_id, 'department_id' => $department_id, 'subject_id' => $subject_id];
					ClasseSubject::create($data_array);
				endforeach;	
			endif;	
		endif;

		$count = Classe::where('id', '<=', $class_id)->count();
		$page = ceil($count/Esm::paginate());			

		$message = 'You have successfully updated the class subject';		
		return Redirect::route('setting.assign_subject.index', ['page' => $page])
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

		ClasseSubject::whereClasse_id($class_id)->whereDepartment_id($department_id)->delete();

		$error_message = 'You have unassigned all subject';
		return Redirect::back()->withError_message($error_message);				

	}



}