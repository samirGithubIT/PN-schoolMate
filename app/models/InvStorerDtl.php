<?php

class InvStorerDtl extends Eloquent {


	protected $connection = 'school';
	protected $table = 'inventorey_store_dtl';
	
	public function item() {
		return $this->belongsTo('Item','item_id');
	}

	public function store() {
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