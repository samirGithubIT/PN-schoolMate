<?php

class IssueDetail extends Eloquent {

	
	protected $connection = 'school';
	protected $table = 'issue_details';
	//public $timestamps = false;
	

	//Eloquent Relationship

	public function item()
	{
		return $this->belongsTo('Item','item_id');
	}
	
	public function issue()
	{
		return $this->belongsTo('IssueMaster','issue_master_id');
	}

		public function unit()
	{
		return $this->belongsTo('Unit','unit_id');
	}

	
}