<?php

class AccountPayslip extends Eloquent {

	protected $connection = 'school';
	protected $table = 'account_payslips';
	public $timestamps = false;
	protected $fillable = ['name','payslip_type','classe_id','department_id','section_id','shift_id','academic_year','status'];

	//Create Notice Rules & Validation
	public static $rules = [
                            'name'	=> 'required',
                            'payslip_type'	=> 'required',
                            'classe_id'	=> 'required',
                            'department_id'	=> 'required',
                            'section_id'	=> 'required',
                            'shift_id'	=> 'required',
                            'academic_year'	=> 'required'
						
							];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}

	public static function all_category(){
		$categories = Self::all();
        $options = array('' => '--Please Select--');
        foreach($categories as $category)
        {
            $options[$category->id] = $category->name;
        }
        return $options;
	}

	public function sectors(){
		return $this->belongsToMany(AccountSector::class,'account_payslip_account_sector','account_payslip_id','account_sector_id')
		->withPivot(['amount']);
    }

	public function classe() {
		return $this->belongsTo('Classe');
	}
	public function payslipType() {
		return $this->belongsTo(AccountPayslipType::class,'payslip_type');
	}
	public function department() {
		return $this->belongsTo('Department');
	}

	//Eloquent Relationship


}