<?php

class AssignedCatelogL1 extends Eloquent {


	protected $connection = 'school';
	protected $table = 'assigned_level1_category';
	protected $fillable = ['store_id', 'catelog_id'];


	public static $rules = ['store_id'	=> 'required|integer',
							'catelog_id'	=> 'required|integer'];

	public static function validate($data) {
		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');
		return Validator::make($data, self::$rules);

	}


	public function store() {
		return $this->belongsTo('Store','store_id');
	}

	public function catelog() {
		return $this->belongsTo('LogFile','catelog_id');
	}



}