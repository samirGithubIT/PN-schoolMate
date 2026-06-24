<?php

class AssignedCatelogL3 extends Eloquent {


	protected $connection = 'school';
	protected $table = 'assigned_level_3_category';
	protected $fillable = ['store_id', 'level_1_catelog_id','level_2_catelog_id','level_3_catelog_id'];


	public static $rules = ['store_id'	=> 'required|integer',
							'level_1_catelog_id'	=> 'required|integer',
							'level_2_catelog_id'	=> 'required|integer',
						    'level_3_catelog_id'	=> 'required|integer'];

	public static function validate($data) {
		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');
		return Validator::make($data, self::$rules);

	}


	public function store() {
		return $this->belongsTo('Store','store_id');
	}

	public function catelog1() {
		return $this->belongsTo('LogFile','level_1_catelog_id');
	}

	public function catelog2() {
		return $this->belongsTo('LogFile','level_2_catelog_id');
	}
	public function catelog3() {
		return $this->belongsTo('LogFile','level_3_catelog_id');
	}


}