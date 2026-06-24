<?php

class Month extends Eloquent {

	protected $connection = 'school';
	protected $table = 'months';
	public $timestamps = false;
	protected $fillable = ['name'];



}