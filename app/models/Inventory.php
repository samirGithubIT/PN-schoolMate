<?php

class Inventory extends Eloquent {

	protected $connection = 'school';
	protected $table = 'inventory';
	public $timestamps = false;	
	
	
	public function item()
	{
		return $this->belongsTo('Item','item_id');
	}	
	
	public function ReqMaster()
	{
		return $this->belongsTo('ReqMaster','req_master_id');
	}

	public function IssueMaster()
	{
		return $this->belongsTo('IssueMaster','issue_master_id');
	}

	
}