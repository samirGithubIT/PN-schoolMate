<?php

class Icost extends Eloquent {



	protected $connection = 'school';
	protected $table = 'icosts';
	public $timestamps = false;	
	protected $fillable = ['inventory_id', 'date', 'quantity', 'per_unit_price', 'total_cost'];



	//Create Icost Rules & Validation
	public static $rules = ['inventory_id'		=> 'required|integer',
							'date'				=> 'required|date',
							'quantity'			=> 'required|integer|min:1',
							'per_unit_price'	=> 'required|numeric',
							'total_cost'		=> 'required|numeric'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');		

		return Validator::make($data, self::$rules);

	}	



	//Eloquent Relationship
	public function inventory() {
		return $this->belongsTo('Inventory');
	}

	public function inventsubitems() {
		return $this->hasMany('InventSubItem');
	}	



}