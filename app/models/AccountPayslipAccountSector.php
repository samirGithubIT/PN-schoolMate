<?php

class AccountPayslipAccountSector extends Eloquent {

	protected $connection = 'school';
	protected $table = 'account_payslip_account_sectors';
	public $timestamps = false;
	protected $fillable = ['account_payslip_id','account_sector_id','amount'];


	//Create Notice Rules & Validation
	// public static $rules = [
    //                         'name'	=> 'required',
    //                         'classe_id'	=> 'required',
    //                         'academic_year'	=> 'required'
						
	// 						];

	// public static function validate($data) {

	// 	$verifier = App::make('validation.presence');
	// 	$verifier->setConnection('school');

	// 	return Validator::make($data, self::$rules);

	// }

	public function payslipName() {
		return $this->belongsTo('AccountSector','account_sector_id');
	}



	//Eloquent Relationship


}