<?php

class SettingSubjectPermissionController extends BaseController {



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
		$user=Auth::user();
		$users = User::where('school_id',$user->school_id)->paginate(Esm::paginate());

		return View::make('setting.subject_permission.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withUsers($users);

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

		$title = 'Easy SchoolMate - Assign Subject';
		$breadcrumb = 'setting.subPermission.index:Permission|Assign Subject';
		$user=User::find($id);
		$classes = Classe::orderBy('id')->get();

		return View::make('setting.subject_permission.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes)
					->withUser($user);

	}



	public function update($id) {
		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		if(Input::get('subject')==""){
			$error_message = 'Please select subject.';
			return Redirect::back()->withError_message($error_message);
		}
		$subjects=Input::get('subject');
		$user=User::find($id);
		if(Auth::user()->school_id!=$user->school_id){
			$error_message = 'Permission denied!';
			return Redirect::back()->withError_message($error_message);
		}
		UserSubjectPermission::where('user_id',$user->id)->delete();
		$data=[];

		foreach($subjects as $subject){
			$subjectData=explode("-",$subject);
			$rowData=[
				'user_id'=>$user->id,
				'classe_id'=>$subjectData[0],
				'department_id'=>$subjectData[1],
				'section_id'=>$subjectData[2],
				'subject_id'=>$subjectData[3],
			];

			$data[]=$rowData;
		}


		// $validation = UserSubjectPermission::validate($data);

		// if($validation->fails()) :
		// 	return Redirect::back()->withInput()->withErrors($validation);
		// endif;

		
		
		UserSubjectPermission::insert($data);
		$message = 'You have successfully assigned subject to '.$user->name;		
		return Redirect::route('setting.subPermission.index')
						->withMessage($message);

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