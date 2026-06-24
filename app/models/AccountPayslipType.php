<?php

class AccountPayslipType extends Eloquent {

	protected $connection = 'school';
	protected $table = 'account_payslip_types';
	public $timestamps = false;
	protected $fillable = ['name'];


	//Create Notice Rules & Validation
	public static $rules = [
                            'name'	=> 'required',
						
							];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}

	

	//Eloquent Relationship


}