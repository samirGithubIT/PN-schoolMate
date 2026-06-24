<?php

class LogFile extends Eloquent {

	protected $connection = 'school';
	protected $table = 'logs';
	//public $timestamps = false;
	protected $fillable = ['name'];



	public static function validate($data,$update=false,$id='') 
	{
		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');
		$rules =     [ 'name'=> 'required|unique:logs'];
		if($update)
		{			
			$rules = [ 'name'	=> 'required|unique:logs,name,'.$id];								
		}

		return Validator::make($data, $rules);

	}




}