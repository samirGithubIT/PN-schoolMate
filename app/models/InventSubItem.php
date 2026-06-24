<?php

class InventSubItem extends Eloquent {



	protected $connection = 'school';
	protected $table = 'inventory_sub_items';
	public $timestamps = false;	
	protected $fillable = ['inventory_id', 'icost_id', 'identifier_tag', 'status'];



	//Create InventSubItem Rules and Validation
	public static $rules = ['inventory_id'	=> 'required|integer',
							'icost_id'		=> 'required|integer',
							'identifier_tag'=> 'required|unique:inventory_sub_items,identifier_tag',
							'status'		=> 'integer'];

	public function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');		

		return Validator::make($data, self::$rules);

	}	



	//Eloquent Relationship
	public function inventory() {
		return $this->belongsTo('Inventory');
	}		

	public function icost() {
		return $this->belongsTo('Icost');
	}			



}