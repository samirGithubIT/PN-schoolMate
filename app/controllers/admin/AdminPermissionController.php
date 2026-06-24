<?php

class AdminPermissionController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);

	}



	public function index() {

		$title = 'Easy SchoolMate - Permission Management';
		$breadcrumb = 'admin.role.index:Role Management|admin.permission.index:Permission Management';

		return View::make('admin.permission.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);

	}



	public function store() {

		$agree = Input::get('agree');

		if($agree == 1) :

			$permissions = Esm::$permissions;

			foreach($permissions as $permission) :

				$permission_exist = Permission::whereName($permission)->count();

				if($permission_exist == false) :

					if($lastPos = strpos($permission, '.')) :
						$display_name = substr($permission, $lastPos+1);
						$display_name = str_replace('_', ' ', $display_name);
						$display_name = ucfirst($display_name);
					else :
						$display_name = ucfirst($permission);	
					endif;	

					$new_permission = new Permission;
					$new_permission->name = $permission;
					$new_permission->display_name = $display_name;
					$new_permission->save();

				endif;

			endforeach;	

			$message = 'You have successfully set all permissions';
			return Redirect::back()->withMessage($message);

		elseif($agree == 0) :	

			DB::table('permission_role')->delete();
			DB::table('permissions')->delete();

			$error_message = 'You have removed all permissions';
			return Redirect::back()->withError_message($error_message);

		else :

			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);

		endif;

	}



}