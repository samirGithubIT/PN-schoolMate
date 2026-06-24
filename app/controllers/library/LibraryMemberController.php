<?php

class LibraryMemberController extends BaseController {


	public function __construct() {

		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.library.member');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}



	public function index() {

		$title = 'Easy CollegeMate - Library Member';
		$breadcrumb = 'library.member.index:Library Member|Dashboard';
		$libraryuser_lists = ['' => 'Select User Type'] + LibraryUser::lists('user_type', 'id');		
		$libmembers = Libmember::paginate(Study::paginate());

		return View::make('library.member.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLibraryuser_lists($libraryuser_lists)
					->withLibmembers($libmembers);

	}



	public function create() {

		$title = 'Easy CollegeMate - Add Library Member';
		$breadcrumb = 'library.member.index:Library Member|Add New Member';
		$libraryuser_lists = ['' => 'Select User Type'] + LibraryUser::lists('user_type', 'id');

		return View::make('library.member.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLibraryuser_lists($libraryuser_lists);

	}



	public function store() {

		$data = Input::all();
		$validation = Libmember::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		//Insert Library Member
		$libmember = new Libmember;
		$libmember->libraryuser_id = Input::get('libraryuser_id');
		$libmember->full_name = Input::get('full_name');
		$libmember->date_of_birth = Input::get('date_of_birth');
		$libmember->contact_no = Input::get('contact_no');
		$libmember->gender = Input::get('gender');
		$libmember->save();

		//Page
		$page = ceil(Libmember::count()/Study::paginate());

		$id = $libmember->id;

		$message = 'You have successfully created new library member';
		return Redirect::route('library.member.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function show($id) {

		$libmember = Libmember::find($id);
		$title = "Easy CollegeMate - Library Member - " . $libmember->full_name;
		$breadcrumb = 'library.member.index:Library Member|Member - ' . $libmember->full_name;

		return View::make('library.member.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLibmember($libmember);

	}



	public function edit($id) {

		$title = 'Easy CollegeMate - Edit Library Member';
		$breadcrumb = 'library.member.index:Library Member|Edit Member';
		$libraryuser_lists = ['' => 'Select User Type'] + LibraryUser::lists('user_type', 'id');		
		$libmember = Libmember::find($id);

		return View::make('library.member.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLibraryuser_lists($libraryuser_lists)
					->withLibmember($libmember);

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$data = Input::all();
		$validation = Libmember::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		//Update Library Member
		$libmember = Libmember::find($id);
		$libmember->libraryuser_id = Input::get('libraryuser_id');
		$libmember->full_name = Input::get('full_name');
		$libmember->date_of_birth = Input::get('date_of_birth');
		$libmember->contact_no = Input::get('contact_no');
		$libmember->gender = Input::get('gender');
		$libmember->update();

		//Page
		$count = Libmember::where('id', '<=', $id)->count();
		$page = ceil($count/Study::paginate());

		$message = 'You have successfully updated the library member';
		return Redirect::route('library.member.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$libmember = Libmember::find($id);
		$libmember->delete();

		$error_message = 'You have deleted the library member';
		return Redirect::back()->withError_message($error_message);		

	}



	public function search() {

		$title = 'Easy CollegeMate - Library Member';
		$breadcrumb = 'library.member.index:Library Member|Dashboard';

		//Search Material
		$member_id = Study::filterInput('member_id', Input::get('member_id'));
		$full_name = Study::filterInput('full_name', Input::get('full_name'));
		$libraryuser_id = Study::filterInput('libraryuser_id', Input::get('libraryuser_id'));

		$libmembers = Study::searchMember($member_id, $full_name, $libraryuser_id);

		//Form Element
		$libraryuser_lists = ['' => 'Select User Type'] + LibraryUser::lists('user_type', 'id');		

		return View::make('library.member.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLibraryuser_lists($libraryuser_lists)
					->withLibmembers($libmembers)
					->withMember_id($member_id)
					->withFull_name($full_name)
					->withLibraryuser_id($libraryuser_id);		

	}



}