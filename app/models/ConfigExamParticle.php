<?php

class ConfigExamParticle extends Eloquent {

	protected $connection = 'school';
	protected $table = 'config_exam_particles';
	public $timestamps = false;
	protected $fillable = ['classe_id', 'department_id', 'subject_id', 'xmparticle_id', 'total', 'pass', 'per_centage', 'particle_convert', 'pass_particle_convert'];

	// Create ConfigExamParticle Rules & Validation
	public static $rules = ['classe_id'	=> 'required|integer',
				'department_id'	=> 'required|integer',
				'subject_id'	=> 'required|integer',
				'xmparticle_id'	=> 'required|integer',
				'total'		=> 'required|integer',
				'pass'		=> 'required|integer',
				'per_centage'	=> 'required|integer',
				'particle_convert' => 'required|integer',
				'pass_particle_convert' => 'required|integer'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}	


	// Eloquent Relationship
	public function classe() {
		return $this->belongsTo('Classe');
	}

	public function department() {
		return $this->belongsTo('Department');
	}

	public function subject() {
		return $this->belongsTo('Subject');
	}

	public function xmparticle() {
		return $this->belongsTo('Xmparticle');
	}

}