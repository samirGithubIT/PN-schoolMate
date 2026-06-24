<?php

class AccountTeacherSalaryMaster extends Eloquent {

	protected $connection = 'school';
	protected $table = 'account_teacher_salary_masters';
	public $timestamps = false;
	protected $fillable = ['particulars','month','year','total','date'];



	




	//Eloquent Relationship


}