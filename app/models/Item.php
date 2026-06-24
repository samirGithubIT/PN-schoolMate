<?php

class Item extends Eloquent {


	protected $connection = 'school';
	protected $table = 'items';
	public $timestamps = false;

	//Create Class Rules & Validation
	protected $fillable = ['name','code','category_id','description','unit_id','reorder_level','have_serial'];

		

	public static function validate($data,$update=false,$id='') 
	{
		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');
		$rules =['name'	             => 'required|unique:items', 		
				 'code'              =>'required|unique:items',				 
				 'category_id'		 => 'required|integer',				 
				 'unit'		         => 'required',							
				 'reorder_level'	 => 'required'
				
				];
		if($update)
		{			
			$rules =['name'	             => 'required|unique:items,name,'.$id,			
				     'code'		         => 'required|unique:items,name,'.$id,					
					 'category_id'		     => 'required|integer',					 
					 'unit'		         => 'required',				 			
					 'reorder_level'	 => 'required'					 
					];
			      							
		}

		return Validator::make($data, $rules);

	}	

	public function unit()
	{
		return $this->belongsTo('Unit');
	}	

	public function category()
	{
		return $this->belongsTo('Category','category_id');
	}	


}