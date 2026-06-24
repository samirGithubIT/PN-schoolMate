<?php

class ApproveQty extends Eloquent {

	protected $connection = 'school';
	protected $table = 'approve_qty';
	//public $timestamps = false;


	public function item()
	{
		return $this->belongsTo('Item','item_id');
	}
	
	public function issue()
	{
		return $this->belongsTo('IssueMaster','issue_mst_id');
	}

	



}