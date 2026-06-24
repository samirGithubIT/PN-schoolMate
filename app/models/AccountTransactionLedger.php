<?php

class AccountTransactionLedger extends Eloquent {

	protected $connection = 'school';
	protected $table = 'account_transaction_ledgers';
	public $timestamps = false;
	protected $fillable = ['sector_id','debit','credit','student_fees_id','student_fee_sector_id','date_time'];


	public function coa() {
		return $this->belongsTo('AccountSector','sector_id','id');
	}
	public function payslip() {
		return $this->belongsTo('AccountPayslip','payslip_id');
	}

	public function className() {
		return $this->belongsTo('Classe','classe_id');
	}

	public function studentName() {
		return $this->belongsTo('Student','student_id');
	}
	




	//Eloquent Relationship


}