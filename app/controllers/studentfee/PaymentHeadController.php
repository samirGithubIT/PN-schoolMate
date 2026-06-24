<?php

class PaymentHeadController extends BaseController {


	public function __construct() {

		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		// $this->beforeFilter('auth.inventory.item');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);		

	}


	public function index() {

		$title = 'Easy SchoolMate - Payment Head';
		$breadcrumb = 'studentfee.paymenthead.index:Payment Head|Dashboard';

		$paymentheads = PaymentHead::orderBy('id')->paginate(Esm::paginate());

		return View::make('studentfee.paymentHead.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withPaymentheads($paymentheads);

	}


	public function create() {

		$title = 'Easy SchoolMate - Add Payment Head';
		$breadcrumb = 'studentfee.paymenthead.index:Payment Head|Add New Payment Head';

		return View::make('studentfee.paymentHead.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);

	}


	public function store() {

		$data = Input::all();
		$validation = PaymentHead::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$paymenthead = new PaymentHead;
		$paymenthead->payment_head_title = Input::get('payment_head_title');
		$paymenthead->payment_description = Input::get('payment_description');	
		$paymenthead->save();

		$id = $paymenthead->id;	

		$page = ceil(PaymentHead::count()/Esm::paginate());

		$message = 'You have successfully create a new payment head';
		return Redirect::route('studentfee.paymenthead.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}


	public function show($id) {

		// $studentfee = PaymentHead::find($id);
		// $title = 'Easy SchoolMate - Payment Title - ' . $studentfee->title;
		// $breadcrumb = 'studentfee.paymenthead.index:Studentfee Fee|Studentfee Fee Title - ' . $studentfee->title;

		// return View::make('studentfee.paymentHead.show')
		// 			->withTitle($title)
		// 			->withBreadcrumb($breadcrumb)
		// 			->withStudentfee($studentfee);

	}


	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Payment Head';
		$breadcrumb = 'studentfee.paymenthead.index:Payment Head|Edit Payment Head';
		$paymenthead = PaymentHead::find($id);

		return View::make('studentfee.paymentHead.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withPaymenthead($paymenthead);

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$data = Input::all();
		$validation = PaymentHead::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		// Update Payment Head and Description
		$paymenthead = PaymentHead::find($id);	
		$paymenthead->payment_head_title = Input::get('payment_head_title');
		$paymenthead->payment_description = Input::get('payment_description');		
		$paymenthead->update();

		$count = PaymentHead::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the payment head and description';
		return Redirect::route('studentfee.paymenthead.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function destroy($id) {

		// if($id !== Input::get('id')) :
		// 	$error_message = 'Something went wrong! Please try again';
		// 	return Redirect::back()->withError_message($error_message);
		// endif;

		// $inventory = Inventory::find($id);
		// $inventory->delete();

		// Icost::whereInventory_id($id)->delete();
		// InventSubItem::whereInventory_id($id)->delete();

		// $error_message = 'You have deleted the inventory item';
		// return Redirect::back()->withError_message($error_message);

	}



}