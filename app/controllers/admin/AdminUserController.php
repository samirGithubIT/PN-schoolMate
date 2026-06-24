<?php

class AdminUserController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);

	}



	public function index() {

		$title = 'Easy SchoolMate - User Management';
		$breadcrumb = 'admin.user.index:User Management|Dashboard';
		$users = User::orderBy('id')->whereType(2)->paginate(Esm::paginate());

		//Search Form List
		$school_lists = ['' => 'Select school'] + School::orderBy('name')->lists('name', 'id');
		$status_lists = ['' => 'Select status', 1 => 'Active', 0 => 'Inactive'];
		$role_lists = ['' => 'Select Role'] + Role::orderBy('name')->lists('name', 'id');

		return View::make('admin.user.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withUsers($users)
					->withSchool_lists($school_lists)
					->withStatus_lists($status_lists)
					->withRole_lists($role_lists);

	}



	public function create() {

		$title = 'Easy SchoolMate - Add User';
		$breadcrumb = 'admin.user.index:User Management|Add User';
		$school_lists = ['' => 'Select school'] + School::lists('name', 'id');
		$roles_list = ['' => 'Select Role',0 => 'None'] + Role::lists('name', 'id');

		return View::make('admin.user.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withSchool_lists($school_lists)
					->withRoles_list($roles_list);

	}



	public function store() {

		$data = Input::all();
		$validation = User::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		//Role Checker
		if(Input::get('role_id') == '') :
			$error_message = 'Please select a role!';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		if(Input::get('role_id') != 0) :
			$role_exists = Role::whereId(Input::get('role_id'))->count();
			if($role_exists == 0) :
				$error_message = 'Something went wrong! Please try again';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;		
		endif;	

		//Insert User
		$user = new User;
		$user->name = Input::get('name');		
		$user->school_id = Input::get('school_id');
		$user->password = Hash::make(Input::get('password'));
		$user->save();

		$id = $user->id;		

		//Insert AssignedRole
		if(Input::get('role_id') != 0) :		
			$assigned_role = new AssignedRole;
			$assigned_role->user_id = $id;
			$assigned_role->role_id = Input::get('role_id');
			$assigned_role->save();	
		endif;	

		//page
		$page = ceil(User::whereType(2)->count()/Esm::paginate());

		$message = 'You have successfully created a new user';
		return Redirect::route('admin.user.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function show($id) {

		$exist = User::whereId($id)->count();

		if($exist == 0) :
			$error_message = 'There is no user with this id';
			return Redirect::route('admin.user.index')->withError_message($error_message);
		endif;	

		$user = User::find($id);

		$title = 'Easy SchoolMate - User - ' . $user->name;
		$breadcrumb = 'admin.user.index:User Management|User - ' . $user->name;

		return View::make('admin.user.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withUser($user);

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Edit User';
		$breadcrumb = 'admin.user.index:User Management|Edit User';
		$user = User::find($id);
		$school_lists = ['' => 'Select school'] + School::lists('name', 'id');	
		$roles_list = ['' => 'Select Role',0 => 'None'] + Role::lists('name', 'id');		
		$assigned_role = AssignedRole::whereUser_id($id)->first();

		return View::make('admin.user.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withUser($user)
					->withSchool_lists($school_lists)
					->withRoles_list($roles_list)
					->withAssigned_role($assigned_role);

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';			
			return Redirect::back()->withError_message($error_message);
		endif;		

		$data = Input::all();
		$validation = User::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		//Role Checker
		if(Input::get('role_id') == '') :
			$error_message = 'Please select a role!';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		if(Input::get('role_id') != 0) :
			$role_exists = Role::whereId(Input::get('role_id'))->count();
			if($role_exists == 0) :
				$error_message = 'Something went wrong! Please try again';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;		
		endif;			

		//Update User
		$user = User::find($id);
		$user->name = Input::get('name');
		$user->school_id = Input::get('school_id');
		$user->update();

		//Delete + Insert = Update AssignedRole
		AssignedRole::whereUser_id($id)->delete();

		if(Input::get('role_id') != 0) :		
			$assigned_role = new AssignedRole;
			$assigned_role->user_id = $id;
			$assigned_role->role_id = Input::get('role_id');
			$assigned_role->save();	
		endif;		

		//Page Count
		$count = User::whereType(2)->where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the user';
		return Redirect::route('admin.user.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$user = User::find($id);
		$user->delete();

		$error_message = 'You have deleted the user';
		return Redirect::back()->withError_message($error_message);		

	}



	public function status($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$status = Input::get('status');

		if($status != 1 && $status != 0) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		
		
		$user = User::find($id);
		$user->status = $status;
		$user->update();

		if($status == 1) :
			$message = 'You have activated the user';
			return Redirect::back()->withMessage($message)->withId($id);
		else :
			$error_message = 'You have inactivate the user';
			return Redirect::back()->withError_message($error_message)->withId($id);		
		endif;			

	}



	public function reset($id) {

		$title = 'Easy SchoolMate - Reset User Password';
		$breadcrumb = 'admin.user.index:User Management|Reset User Password';

		$user = User::find($id);

		return View::make('admin.user.reset')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withUser($user);

	}



	public function postReset($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';			
			return Redirect::back()->withError_message($error_message);
		endif;

		$data = Input::all();
		$validation = User::resetValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$user = User::find($id);
		$user->password = Hash::make(Input::get('password'));
		$user->update();

		//Page count
		$count = User::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully reset the user password';
		return Redirect::route('admin.user.index', ['page' => $page])
						->withMessage($message)
						->withId($id);			

	}



	public function search() {

		$title = 'Easy SchoolMate - User Management';
		$breadcrumb = 'admin.user.index:User Management|Dashboard';

		//Search User
		$name = Esm::filterInput('name', Input::get('name'));
		$school_id = Esm::filterInput('school_id', Input::get('school_id'));
		$status = Esm::filterInput('status', Input::get('status'));
		$role_id = Esm::filterInput('role_id', Input::get('role_id'));

		$users = Esm::searchUser($name, $school_id, $status, $role_id);

		//Search Form List
		$school_lists = ['' => 'Select school'] + School::orderBy('name')->lists('name', 'id');
		$status_lists = ['' => 'Select status', 1 => 'Active', 0 => 'Inactive'];
		$role_lists = ['' => 'Select Role'] + Role::orderBy('name')->lists('name', 'id');

		return View::make('admin.user.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withUsers($users)
					->withSchool_lists($school_lists)
					->withStatus_lists($status_lists)
					->withRole_lists($role_lists)
					->withName($name)
					->withSchool_id($school_id)
					->withStatus($status)
					->withRole_id($role_id);

	}



}

?>