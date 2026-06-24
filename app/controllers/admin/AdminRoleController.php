<?php

class AdminRoleController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);

	}



	public function index() {

		$title = 'Easy SchoolMate - Role Management';
		$breadcrumb = 'admin.role.index:Role Management|Dashboard';
		$roles = Role::paginate(Esm::paginate());

		return View::make('admin.role.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withRoles($roles);

	}



	public function create() {

		$title = 'Easy SchoolMate - Add New Role';
		$breadcrumb = 'admin.role.index:Role Management|Add New Role';

		$modules = Permission::where('name', 'LIKE', '%module%')->get();
		$accesses = Permission::where('name', 'NOT LIKE', '%.%')->get();

		return View::make('admin.role.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withModules($modules)
					->withAccesses($accesses);

	}



	public function store() {

		//Regular Validation
		$validation = Validator::make(Input::all(),Role::$rules);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		//Dublicate Role Name Checker
		$name = Input::get('name');

		$role_exists = Role::whereName($name)->count();

		if($role_exists > 0) :
			$error_message = 'The Role name is already taken';
			return Redirect::back()->withInput(Input::only('name'))->withError_message($error_message);
		endif;			

		//Permission Setup Checker
		$permissions_count = Permission::count();

		if($permissions_count == 0) :
			$error_message = 'Please setup permissions before create a role';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		//Pick Selected Permissions
		$selected_permissions = [];

		$permissions = Permission::all();

		foreach($permissions as $permission) :
			if(Input::get($permission->id) == $permission->id) :
				$selected_permissions[] = $permission->id;
			endif;
		endforeach;

		//Selected Permissions Checker
		if(count($selected_permissions) == 0) :
			$error_message = 'Please select access & module permission';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		//Access Permission exist checker
		$accesses = Permission::where('name', 'NOT LIKE', '%.%')->get();

		$selected_accesses = [];

		foreach($selected_permissions as $selected_permission) :
			foreach($accesses as $access) :
				if($access->id == $selected_permission) :
					$selected_accesses = $access->id;
				endif;	
			endforeach;
		endforeach;		

		if(count($selected_accesses) == 0) :
			$error_message = 'Please select at least one access permission';
			return Redirect::back()->withInput(Input::only('name'))->withError_message($error_message);
		endif;	

		//Module Permission exist checker
		$modules = Permission::where('name', 'LIKE', '%module%')->get();

		$selected_modules = [];	

		foreach($selected_permissions as $selected_permission) :
			foreach($modules as $module) :
				if($module->id == $selected_permission) :
					$selected_modules = $module->id;
				endif;	
			endforeach;
		endforeach;	

		if(count($selected_modules) == 0) :
			$error_message = 'Please select at least one module permission';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;						

		//Insert Role
		$role = new Role;
		$role->name = Input::get('name');
		$role->save();

		$role_id = $role->id;

		//Insert PermissionRole
		foreach($selected_permissions as $selected_permission) :
			$permission_role = new PermissionRole;
			$permission_role->permission_id = $selected_permission;
			$permission_role->role_id = $role_id;
			$permission_role->save();
		endforeach;	

		$id = $role_id;

		$page = ceil(Role::count()/Esm::paginate());

		$message = 'You have successfully created a new role';
		return Redirect::route('admin.role.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function show($id) {

		$role = Role::find($id);
		$title = 'Easy SchoolMate - Role ' . $role->name;
		$breadcrumb = 'admin.role.index:Role Management|Role - ' . $role->name;

		return View::make('admin.role.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withRole($role);

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Role';
		$breadcrumb = 'admin.role.index:Role Management|Edit Role';

		$role = Role::find($id);

		$modules = Permission::where('name', 'LIKE', '%module%')->get();
		$accesses = Permission::where('name', 'NOT LIKE', '%.%')->get();

		return View::make('admin.role.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withModules($modules)
					->withAccesses($accesses)
					->withRole($role);		

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';			
			return Redirect::back()->withError_message($error_message);
		endif;

		//Regular Validation
		$validation = Validator::make(Input::all(),Role::$rules);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;			

		//Role Name Dublicate Checkers
		$name = Input::get('name');

		$role_exists = Role::where('id', '!=', $id)->whereName($name)->count();

		if($role_exists > 0) :
			$error_message = 'The role name is already taken';
			return Redirect::back()->withInput(Input::only('name'))->withError_message($error_message);
		endif;		

		//Permission Setup Checker
		$permissions_count = Permission::count();

		if($permissions_count == 0) :
			$error_message = 'Please setup permissions before create a role';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		//Pick Selected Permissions
		$selected_permissions = [];

		$permissions = Permission::all();

		foreach($permissions as $permission) :
			if(Input::get($permission->id) == $permission->id) :
				$selected_permissions[] = $permission->id;
			endif;
		endforeach;

		//Selected Permissions Checker
		if(count($selected_permissions) == 0) :
			$error_message = 'Please select access & module permission';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		//Access Permission exist checker
		$accesses = Permission::where('name', 'NOT LIKE', '%.%')->get();

		$selected_accesses = [];

		foreach($selected_permissions as $selected_permission) :
			foreach($accesses as $access) :
				if($access->id == $selected_permission) :
					$selected_accesses = $access->id;
				endif;	
			endforeach;
		endforeach;		

		if(count($selected_accesses) == 0) :
			$error_message = 'Please select at least one access permission';
			return Redirect::back()->withInput(Input::only('name'))->withError_message($error_message);
		endif;	

		//Module Permission exist checker
		$modules = Permission::where('name', 'LIKE', '%module%')->get();

		$selected_modules = [];	

		foreach($selected_permissions as $selected_permission) :
			foreach($modules as $module) :
				if($module->id == $selected_permission) :
					$selected_modules = $module->id;
				endif;	
			endforeach;
		endforeach;	

		if(count($selected_modules) == 0) :
			$error_message = 'Please select at least one module permission';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;						

		//Update Role
		$role = Role::find($id);
		$role->name = Input::get('name');
		$role->update();

		$role_id = $role->id;

		//Delete & Insert = Update PermissionRole
		PermissionRole::whereRole_id($role_id)->delete();

		foreach($selected_permissions as $selected_permission) :
			$permission_role = new PermissionRole;
			$permission_role->permission_id = $selected_permission;
			$permission_role->role_id = $role_id;
			$permission_role->save();
		endforeach;	

		$id = $role_id;

		$count = Role::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the role';
		return Redirect::route('admin.role.index', ['page' => $page])
						->withMessage($message)
						->withId($id);			

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$role = Role::find($id);
		$role->delete();

		PermissionRole::whereRole_id($id)->delete();
		AssignedRole::whereRole_id($id)->delete();	

		$error_message = 'You have deleted the role';
		return Redirect::back()->withError_message($error_message);				

	}



}