<?php

class SalaryGenerateDetail extends Eloquent {

	protected $connection = 'school';
	protected $table = 'salary_generate_details';
	public $timestamps = false;
	protected $fillable = ['emp_id','salary_generate_id','hrm_payroll_khat_id','amount'];

	public function empName(){
		return $this->belongsTo(HRMEmployee::class,'emp_id');
    }
	public function designation(){
		return $this->belongsTo(HRMDesignation::class,'emp_id');
	}
	public function designationName(){
		return $this->belongsTo(HRMDesignation::class,'designation');
    }

}

?>