<?php

class MessagingPhonebookCategoryController extends BaseController {



	public function __construct() {

		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}



	public function index() {

		$title = 'Easy SchoolMate - Phonebook Category';
		$breadcrumb = 'messaging.phonebook_category.index:Phonebook Category|Dashboard';

		$phonebook_categories = PhonebookCategory::orderBy('id')->paginate(Esm::paginate());

		return View::make('messaging.phonebook_category.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withPhonebook_categories($phonebook_categories);

	}



	public function create() {

		$title = 'Easy SchoolMate - Add New Category';
		$breadcrumb = 'messaging.phonebook_category.index:Phonebook Category|Add New Category';

		return View::make('messaging.phonebook_category.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);

	}



	public function store() {

		$data = Input::all();
		$validation = PhonebookCategory::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$phonebook_category = new PhonebookCategory;
		$phonebook_category->name = Input::get('name');
		$phonebook_category->save();

		$id = $phonebook_category->id;

		$page = ceil(PhonebookCategory::count()/Esm::paginate());

		$message = 'You have successfully created a new phonebook category';
		return Redirect::route('messaging.phonebook_category.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Category';
		$breadcrumb = 'messaging.phonebook_category.index:Phonebook Category|Edit Category';

		$phonebook_category = PhonebookCategory::find($id);

		return View::make('messaging.phonebook_category.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withPhonebook_category($phonebook_category);		

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$data = Input::all();
		$validation = PhonebookCategory::updateValidate($data);	
		
		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$phonebook_category = PhonebookCategory::find($id);
		$phonebook_category->name = Input::get('name');
		$phonebook_category->update();	

		$count = PhonebookCategory::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the phonebook category';
		return Redirect::route('messaging.phonebook_category.index', ['page' => $page])
						->withMessage($message)
						->withId($id);		

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$phonebook_category = PhonebookCategory::find($id);
		$phonebook_category->delete();

		Phonebook::wherePhonebookcategory_id($id)->delete();

		$error_message = 'You have deleted the phonebook category';
		return Redirect::back()->withError_message($error_message);			

	}



}