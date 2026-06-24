<?php

use Illuminate\Auth\UserTrait;
use Illuminate\Auth\UserInterface;
use Illuminate\Auth\Reminders\RemindableTrait;
use Illuminate\Auth\Reminders\RemindableInterface;
use Zizaco\Entrust\HasRole;

class User extends Eloquent implements UserInterface, RemindableInterface {

	use UserTrait, RemindableTrait, HasRole;

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'users';
	protected $fillable = ['name', 'school_id', 'type', 'status', 'password'];



	//Create User Rules & Validation
	public static $rules = ['name'					=> 'required|unique:users',
							'school_id'				=> 'required|integer',
							'type'					=> 'integer|in:1,2',
							'status'				=> 'integer|boolean',							
							'password'				=> 'required|min:6|confirmed',
							'password_confirmation'	=> 'required|min:6'];

	public static function validate($data) {

		return Validator::make($data, self::$rules);

	}



	//Update User Rules & Validation
	public static function updateValidate($data) {

		$id = $data['id'];

		$rules = ["name"		=> "required|unique:users,name,$id",
				  "school_id"	=> "required|integer"];

		return Validator::make($data, $rules);		  

	}



	//Reset User Password Rules And Validation
	public static $reset_rules = ['password'				=> 'required|min:6|confirmed',
								  'password_confirmation'	=> 'required|min:6'];	

	public static function resetValidate($data) {

		return Validator::make($data, self::$reset_rules);

	}		



	//Login User Rules And Validation
	public static $login_rules = ['name'	=> 'required',
								  'password'=> 'required'];

	public static function loginValidate($data) {

		return Validator::make($data, self::$login_rules);

	}	



	//Eloquent Relationship
	public function school() {
		return $this->belongsTo('School');
	}	

	public function assignedrole() {
		return $this->hasOne('AssignedRole');
	}

	


	/**
	 * The attributes excluded from the model's JSON form.
	 *
	 * @var array
	 */
	protected $hidden = array('password', 'remember_token');

}
