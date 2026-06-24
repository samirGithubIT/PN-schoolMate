<?php

class SettingClassController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.setting.class_setup');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}



	public function index() {

		$title = 'Easy SchoolMate - Class';
		$breadcrumb = 'setting.class.index:Class|Dashboard';
		$classes = Classe::orderBy('id')->paginate(Esm::paginate());

		return View::make('setting.class.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes);

	}



	public function create() {

		$title = 'Easy SchoolMate - Add Class';
		$breadcrumb = 'setting.class.index:Class|Add Class';
		$departments = Department::orderBy('id')->get();

		return View::make('setting.class.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withDepartments($departments);

	}



	public function store() {

		$data = Input::all();

		$validation = Classe::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$class = new Classe;
		$class->name = Input::get('name');
		$class->has_optional_subject = Input::get('has_optional_subject');
		$class->meritlist = Input::get('meritlist');
		$class->save();

		$classe_id = $class->id;

		//Insert ClasseDepartment
		$departments_id = [];
		$departments = Department::get();
		if($departments->count() > 0) :
			foreach($departments as $department) :
				$dept_id = $department->id;

				if(Input::get('department-' . $dept_id) == $dept_id) :
					$departments_id[] = $dept_id;
				endif;	
			endforeach;

			if(count($departments_id) > 0) :
				foreach($departments_id as $department_id) :
					$data_array = ['classe_id' => $classe_id, 'department_id' => $department_id];
					ClasseDepartment::create($data_array);
				endforeach;	
			endif;	
		endif;

		$page = ceil(classe::count()/Esm::paginate());	

		$message = 'You have successfully created a new class';
		return Redirect::route('setting.class.index', ['page' => $page])
						->withMessage($message)
						->withId($classe_id);						

	}



	public function show($id) {

		$exist = Classe::whereId($id)->count();

		if($exist == 0) :
			$error_message = 'There is no class with this id';
			return Redirect::route('setting.class.index')->withError_message($error_message);
		endif;	

		$class = Classe::find($id);
		$title = 'Easy SchoolMate - Class - ' . $class->name;
		$breadcrumb = 'setting.class.index:Class|Class - ' . $class->name;

		return View::make('setting.class.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClass($class);		

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Class';
		$breadcrumb = 'setting.class.index:Class|Edit Class';
		$departments = Department::orderBy('id')->get();
		$class = Classe::find($id);

		return View::make('setting.class.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withDepartments($departments)
					->withClass($class);		

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$data = Input::all();
		$validation = Classe::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$class = Classe::find($id);
		$class->name = Input::get('name');
		$class->has_optional_subject = Input::get('has_optional_subject');
		$class->meritlist = Input::get('meritlist');				
		$class->update();	

		$classe_id = $id;

		//Delete & Insert = Update ClasseDepartment
		ClasseDepartment::whereClasse_id($id)->delete();

		$departments_id = [];
		$departments = Department::get();
		if($departments->count() > 0) :
			foreach($departments as $department) :
				$dept_id = $department->id;

				if(Input::get('department-' . $dept_id) == $dept_id) :
					$departments_id[] = $dept_id;
				endif;	
			endforeach;

			if(count($departments_id) > 0) :
				foreach($departments_id as $department_id) :
					$data_array = ['classe_id' => $classe_id, 'department_id' => $department_id];
					ClasseDepartment::create($data_array);
				endforeach;	
			endif;	
		endif;

		$count = Classe::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());			

		$message = 'You have successfully updated the class';		
		return Redirect::route('setting.class.index', ['page' => $page])
						->withMessage($message)
						->withId($id);					

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$class = classe::find($id);
		$class->delete();

		ClasseDepartment::whereClasse_id($id)->delete();
		ClasseSection::whereClasse_id($id)->delete();
		ClasseShift::whereClasse_id($id)->delete();	
		AcademicInfo::whereClasse_id($id)->delete();
		ClasseSubject::whereClasse_id($id)->delete();
		ClasseExam::whereClasse_id($id)->delete();			

		$error_message = 'You have deleted the class';
		return Redirect::back()->withError_message($error_message);		

	}



}

?>