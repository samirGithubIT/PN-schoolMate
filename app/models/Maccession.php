<?php

class Maccession extends Eloquent {

	protected $connection = 'school';
	protected $table = 'maccessions';
	protected $fillable = ['material_id', 'accession_no'];

	// Create Maccession Rules and Validation
	public static $rules = ['material_id'	=> 'required|integer',
							'accession_no'	=> 'required|integer',
							'condition'		=> 'integer|in:0,1,2']; // 0 = damage, 1 = usable, 2 = repairable

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);
	}

	// Eloquent Relationship
	public function material() {
		return $this->belongsTo('Material');
	}

	public function libcirculations() {
		$this->hasMany('Libcirculation');
	}

}