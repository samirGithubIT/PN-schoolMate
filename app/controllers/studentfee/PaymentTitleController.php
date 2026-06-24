<?php

class PaymentTitleController extends BaseController {


	public function __construct() {

		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		// $this->beforeFilter('auth.inventory.item');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);		

	}


	public function index() {

		$title = 'Easy SchoolMate - Payment Type';
		$breadcrumb = 'studentfee.paymentitle.index:Payment Type|Dashboard';

		$studentfees = PaymentType::orderBy('id')->paginate(Esm::paginate());

		return View::make('studentfee.paymentType.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withStudentfees($studentfees);

	}


	public function create() {

		$title = 'Easy SchoolMate - Add Payment Type';
		$breadcrumb = 'studentfee.paymentitle.index:Payment Title|Add New Payment Type';

		return View::make('studentfee.paymentType.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);

	}


	public function store() {

		$data = Input::all();
		$validation = PaymentType::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$studentfee = new PaymentType;
		$studentfee->title = Input::get('title');
		$studentfee->description = Input::get('description');	
		$studentfee->save();

		$id = $studentfee->id;	

		$page = ceil(PaymentType::count()/Esm::paginate());

		$message = 'You have successfully create a new payment type';
		return Redirect::route('studentfee.paymentitle.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}


	public function show($id) {

		// $studentfee = PaymentType::find($id);
		// $title = 'Easy SchoolMate - Payment Title - ' . $studentfee->title;
		// $breadcrumb = 'studentfee.paymentitle.index:Studentfee Fee|Studentfee Fee Title - ' . $studentfee->title;

		// return View::make('studentfee.paymentType.show')
		// 			->withTitle($title)
		// 			->withBreadcrumb($breadcrumb)
		// 			->withStudentfee($studentfee);

	}


	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Payment Type';
		$breadcrumb = 'studentfee.paymentitle.index:Payment Title|Edit Payment Type';
		$studentfee = PaymentType::find($id);

		return View::make('studentfee.paymentType.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withStudentfee($studentfee);

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$data = Input::all();
		$validation = PaymentType::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		// Update Payment Name and Description
		$studentfee = PaymentType::find($id);	
		$studentfee->title = Input::get('title');
		$studentfee->description = Input::get('description');		
		$studentfee->update();

		$count = PaymentType::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the payment type and description';
		return Redirect::route('studentfee.paymentitle.index', ['page' => $page])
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