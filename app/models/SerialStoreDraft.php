<?php

class SerialStoreDraft extends Eloquent {



	protected $connection = 'school';
	protected $table = 'serial_store_draft';
	//public $timestamps = false;
	//protected $fillable = ['item_id', 'serial_no','req_master_id','store_id'];



	public function store()
	{
		return $this->belongsTo('Store','store_id');
	}

	public function catlog1()
	{
		return $this->belongsTo('LogFile','level_1');
	}

	public function catlog2()
	{
		return $this->belongsTo('LogFile','level_2');
	}

	public function catlog3()
	{
		return $this->belongsTo('LogFile','level_3');
	}


}