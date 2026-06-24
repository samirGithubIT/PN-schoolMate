<?php

class AccountExpensesMaster extends Eloquent {

	protected $connection = 'school';
	protected $table = 'account_expenses_master';
	public $timestamps = false;
	protected $fillable = ['sector_id','date','vouchar','particulars_des','status'];


	//Create Notice Rules & Validation
	public static $rules = [
                            'sector_list'	=> 'required',
                            'date'	=> 'required',
                            'vouchar'	=> 'required',
                            'particular_head'	=> 'required',
						
							];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}

	public function coa() {
		return $this->belongsTo('AccountSector','sector_id');
	}

}