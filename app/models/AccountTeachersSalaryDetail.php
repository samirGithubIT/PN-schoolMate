<?php

class AccountTeachersSalaryDetail extends Eloquent {

	protected $connection = 'school';
	protected $table = 'account_teachers_salary_details';
	public $timestamps = false;
	protected $fillable = ['emp_id','account_teachers_salary_master_id','salary_amount','khat_id'];



	
	public function emp() {
		return $this->belongsTo('HRMEmployee','emp_id');
	}



	//Eloquent Relationship


}