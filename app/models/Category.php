<?php

class Category extends Eloquent {


	protected $connection = 'school';
	protected $table = 'category';
	public $timestamps = false;
	protected $fillable = ['name'];


	//Create Class Rules & Validation

	public static function validate($data,$update=false,$id='') 
	{
		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');
		$rules =['name'	             => 'required|unique:category' 
				
				];
		if($update)
		{			
			$rules =['name'	             => 'required|unique:category,name,'.$id			
				     				 
					];
			      							
		}

		return Validator::make($data, $rules);

	}	
		


}