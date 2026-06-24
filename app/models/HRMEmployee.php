<?php

class HRMEmployee extends Eloquent {

	protected $connection = 'school';
	protected $table = 'hrm_employees';
	public $timestamps = false;
	protected $fillable = ['full_name', 'department', 'designation', 'employee_id', 'email', 'personal_mobile', 'dateofjoining', 'employee_class', 'salary',  'nickname', 'father_name', 'mother_name', 'dateofbirth', 'mobile_official', 'mobile_emergency', 'home_phone', 'curr_addr_street', 'curr_addr_ward', 'curr_addr_post', 'curr_addr_postcode', 'curr_addr_thana', 'curr_addr_district', 'curr_addr_state', 'curr_addr_country', 'perm_addr_street', 'perm_addr_ward', 'perm_addr_post', 'perm_addr_postcode', 'perm_addr_thana', 'perm_addr_district', 'perm_addr_state', 'perm_addr_country',  'nid', 'birthid', 'drivinglicense', 'incometax'];

	//Create Department Rules & Validation
	public static $rules = ['full_name' => 'required',
							'department' => 'required',
							'designation' => 'required'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
    	$verifier->setConnection('school');

    	return Validator::make($data, self::$rules);

	}



	//Update Department Rules & Validation
	public static function updateValidate($data) {

		$verifier = App::make('validation.presence');
    	$verifier->setConnection('school');		

		$id = $data['id'];

		$rules = ["full_name" => "required"];

		return Validator::make($data, $rules);
		
	}

	public function designationName(){
		return $this->belongsTo(HRMDesignation::class,'designation');
    }



}

?>