<?php

class ReqDetail extends Eloquent {

	
	protected $connection = 'school';
	protected $table = 'req_details';
	//public $timestamps = false;
	

	//Eloquent Relationship

	public function item()
	{
		return $this->belongsTo('Item','item_id');
	}
	
	public function req()
	{
		return $this->belongsTo('ReqMaster','req_master_id');
	}

		public function unit()
	{
		return $this->belongsTo('Unit','unit_id');
	}

	
}