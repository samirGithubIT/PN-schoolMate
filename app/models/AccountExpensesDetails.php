<?php

class AccountExpensesDetails extends Eloquent {

	protected $connection = 'school';
	protected $table = 'account_expenses_details';
	public $timestamps = false;
	protected $fillable = ['account_expenses_master_id','sector_id','particulars_des','amount'];


	//Create Notice Rules & Validation
	
	public function coa() {
		return $this->belongsTo('AccountSector','sector_id');
	}
}