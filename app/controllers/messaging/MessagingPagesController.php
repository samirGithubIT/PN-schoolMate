<?php

class MessagingPagesController extends BaseController {



	public function __construct() {

		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);		

	}



	public function balance() {

		$balance = json_decode(Esm::smsBalanceQuery());
	
		$remaining_sms = $balance->{'message'};
		$sms_status = $balance->{'status'};

		$title = 'Easy SchoolMate - Messaging Balance Status';
		$breadcrumb = 'messaging.balance:Balance Status';

		return View::make('messaging.balance.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withRemaining_sms($remaining_sms)
					->withSms_status($sms_status);

	}



}