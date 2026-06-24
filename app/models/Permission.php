<?php

use Zizaco\Entrust\EntrustPermission;



class Permission extends EntrustPermission {



	//Eloquent Relationship
	public function permissionroles() {
		return $this->hasMany('PermissionRole');
	}


	
}