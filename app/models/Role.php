<?php

use Zizaco\Entrust\EntrustRole;



class Role extends EntrustRole {



	//Eloquent Relationship
	public function assignedroles() {
		return $this->hasMany('AssignedRole');
	}

	public function permissionroles() {
		return $this->hasMany('PermissionRole');
	}



}