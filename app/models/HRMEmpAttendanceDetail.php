<?php

class HRMEmpAttendanceDetail extends Eloquent {

	protected $connection = 'school';
	protected $table = 'hrm_emp_attendance_details';
	public $timestamps = false;
	protected $fillable = ['hrm_emp_attendance_id','hrm_employee_id','date','in_time','out_time'];

	//Create Department Rules & Validation



	//Update Department Rules & Validation

	public function empName(){
		return $this->belongsTo(HRMEmployee::class,'hrm_employee_id');
	}
}


?>