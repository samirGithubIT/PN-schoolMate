<?php

class AccountIncomeDetails extends Eloquent {

	protected $connection = 'school';
	protected $table = 'account_income_details';
	public $timestamps = false;
	protected $fillable = ['account_income_master_id','sector_id','particulars_des','amount'];


	//Create Notice Rules & Validation
	
	public function coa() {
		return $this->belongsTo('AccountSector','sector_id');
	}
}