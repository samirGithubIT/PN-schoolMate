<?php

class FestivalGenerate extends Eloquent {

	protected $connection = 'school';
	protected $table = 'festival_generates';
	public $timestamps = false;
	protected $fillable = ['year', 'month','total_amount', 'date'];

	//Create Department Rules & Validation
	public static $rules = [
							'festival_khat' => 'required',
							'month' => 'required',
							'year' => 'required',
							'date' => 'required'];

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

		$rules = ["month" => "required"];

		return Validator::make($data, $rules);
		
	}
	public function festivalName(){
		return $this->belongsTo(HrmPayrollFestivalKhat::class,'hrm_payroll_festival_khat_id');
    }

}

?>