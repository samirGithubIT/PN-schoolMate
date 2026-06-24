<?php

class VoucharCounter extends Eloquent {

	protected $connection = 'school';
	protected $table = 'vouchar_counter';
	public $timestamps = false;
	protected $fillable = ['current_use', 'type'];



}