<?php

class MessagingPhonebookController extends BaseController {



	public function __construct() {

		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}



	public function index() {

		$title = 'Easy SchoolMate - Phonebook';
		$breadcrumb = 'messaging.phonebook.index:Phonebook|Dashboard';

		$phonebooks = Phonebook::orderBy('id')->paginate(Esm::paginate());
		$phonebook_category_lists = ['' => 'Select category'] + PhonebookCategory::orderBy('id')->lists('name', 'id');		

		return View::make('messaging.phonebook.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withPhonebooks($phonebooks)
					->withPhonebook_category_lists($phonebook_category_lists);

	}



	public function create() {

		$title = 'Easy SchoolMate - Phonebook - Add New Contact';
		$breadcrumb = 'messaging.phonebook.index:Phonebook|Add New Contact';

		$phonebook_category_lists = ['' => 'Select category'] + PhonebookCategory::orderBy('id')->lists('name', 'id');			

		return View::make('messaging.phonebook.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withPhonebook_category_lists($phonebook_category_lists);

	}



	public function store() {

		$data = Input::all();
		$validation = Phonebook::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$phonebook = new Phonebook;
		$phonebook->phonebookcategory_id = Input::get('phonebookcategory_id');
		$phonebook->contact_name = Input::get('contact_name');
		$phonebook->mobile_no = Input::get('mobile_no');
		$phonebook->save();

		$id = $phonebook->id;

		$page = ceil(Phonebook::count()/Esm::paginate());

		$message = 'You have successfully created a new contact';
		return Redirect::route('messaging.phonebook.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Phonebook - Edit Contact';
		$breadcrumb = 'messaging.phonebook.index:Phonebook|Edit Contact';

		$phonebook = Phonebook::find($id);
		$phonebook_category_lists = ['' => 'Select category'] + PhonebookCategory::orderBy('id')->lists('name', 'id');			

		return View::make('messaging.phonebook.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withPhonebook($phonebook)
					->withPhonebook_category_lists($phonebook_category_lists);		

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$data = Input::all();
		$validation = Phonebook::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$phonebook = Phonebook::find($id);
		$phonebook->phonebookcategory_id = Input::get('phonebookcategory_id');
		$phonebook->contact_name = Input::get('contact_name');
		$phonebook->mobile_no = Input::get('mobile_no');
		$phonebook->update();	

		$count = Phonebook::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the contact no';
		return Redirect::route('messaging.phonebook.index', ['page' => $page])
						->withMessage($message)
						->withId($id);			

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$phonebook = Phonebook::find($id);
		$phonebook->delete();

		$error_message = 'You have deleted the contact';
		return Redirect::back()->withError_message($error_message);			

	}



	public function search() {

		$title = 'Easy SchoolMate - Phonebook';
		$breadcrumb = 'messaging.phonebook.index:Phonebook|Dashboard';

		$phonebookcategory_id = Esm::filterInput('phonebookcategory_id', Input::get('phonebookcategory_id'));
		$contact_name = Esm::filterInput('contact_name', Input::get('contact_name'));
		$mobile_no = Esm::filterInput('mobile_no', Input::get('mobile_no'));

		$phonebooks = Phonebook::orderBy('id')->paginate(Esm::paginate());

		$phonebooks = Esm::searchPhonebook($phonebookcategory_id, $contact_name, $mobile_no);

		$phonebook_category_lists = ['' => 'Select category'] + PhonebookCategory::orderBy('id')->lists('name', 'id');		

		return View::make('messaging.phonebook.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withPhonebooks($phonebooks)
					->withPhonebook_category_lists($phonebook_category_lists)
					->withPhonebookcategory_id($phonebookcategory_id)
					->withContact_name($contact_name)
					->withMobile_no($mobile_no);					

	}



}