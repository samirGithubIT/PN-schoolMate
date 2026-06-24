<?php

class Store extends Eloquent {



	protected $connection = 'school';
	protected $table = 'stores';
	public $timestamps = false;
	protected $fillable = ['name'];


	//Create shift Rules & Validation
	/*public static $rules = ['name' => 'required|unique:stores'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');
		return Validator::make($data, self::$rules);
	}*/

	public static function validate($data,$update=false,$id='') 
	{
		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');
		$rules = ['name'=> 'required|unique:stores'];
		if($update)
		{
			$rules = ['name'=> 'required|unique:stores,name,'.$id];			
		}

		return Validator::make($data, $rules);

	}

	//Update shift Rules & Validation
	/*public static function updateValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');
		$id = $data['id'];
		$rules = ["name" => "required|unique:stores,name,$id"];
		return Validator::make($data, $rules);

	}*/




}

?>