<?php

class LibraryCirculationController extends BaseController {



	public function __construct() {

		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.library.circulation');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}



	public function index() {

		$title = 'Easy CollegeMate - Library Circulation';
		$breadcrumb = 'library.circulation.index:Library Circulation|Dashboard';
		$libcirculations = Libcirculation::paginate(Study::paginate());
		$book_status_lists = ['' => 'Select Book Status', 1 => 'Issued', 2 => 'Returned'];

		return View::make('library.circulation.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLibcirculations($libcirculations)
					->withBook_status_lists($book_status_lists);

	}



	public function check() {

		$title = 'Easy ColllegeMate - Library Circulation';
		$breadcrumb = 'library.circulation.index:Library Circulation|Issue-Return Book';
		$libraryuser_lists = ['' => 'Select User Type'] + LibraryUser::lists('user_type', 'id');

		return View::make('library.circulation.check')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLibraryuser_lists($libraryuser_lists);

	}



	public function checkpost() {

		$libraryuser_id = Study::filterInput('libraryuser_id', Input::get('libraryuser_id'));
		$libmember_id = Study::filterInput('libmember_id', Input::get('libmember_id'));		

		if((!isset($libraryuser_id)) || (!isset($libmember_id))) :
			return Redirect::route('library.circulation.check');
		endif;	

		if(isset($_POST['libraryuser_id']) && isset($_POST['libmember_id'])) :
			$data = Input::all();
			$validation = Libcirculation::checkValidate($data);

			if($validation->fails()) :
				return Redirect::back()->withInput()->withErrors($validation);
			endif;	

			//Check Library User Exist
			$libraryuser_exist = LibraryUser::whereId($libraryuser_id)->count();

			if($libraryuser_exist == 0) :
				$error_message = 'Invalid library user type';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;			

			//Check User exist or Not
			$member_exist = Libmember::whereId($libmember_id)->count();

			if($member_exist == 0) :
				$error_message = 'Invalid ID No, Not Found';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;

			//Match with member and user type
			$member_usertype = Libmember::whereId($libmember_id)->whereLibraryuser_id($libraryuser_id)->count();

			if($member_usertype == 0) :
				$error_message = 'The member is not associated with the user type! Please try again';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;	
		endif;	

		$title = 'Easy CollegeMate - Library Circulation';
		$breadcrumb = 'library.circulation.index:Library Circulation|Issue-Return Book';
		$libraryuser_lists = ['' => 'Select User Type'] + LibraryUser::lists('user_type', 'id');		
		$circulation = Circulation::whereLibraryuser_id($libraryuser_id)->first();
		$libcirculations = Libcirculation::whereLibmember_id($libmember_id)->whereStatus(1)->get();

		return View::make('library.circulation.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLibraryuser_lists($libraryuser_lists)	
					->withLibmember_id($libmember_id)
					->withLibraryuser_id($libraryuser_id)
					->withCirculation($circulation)
					->withLibcirculations($libcirculations);

	}



	public function store() {

		$data = Input::all();
		$validation = Libcirculation::customValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$maccession_id = Maccession::whereAccession_no(Input::get('accession_no'))->pluck('id');

		if($maccession_id == NULL) :
			$error_message = 'Invalid accession no';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		$libmember_id = Input::get('libmember_id');

		$libraryuser_id = Libmember::whereId($libmember_id)->pluck('libraryuser_id');
		$maximum_issue = Circulation::whereLibraryuser_id($libraryuser_id)->pluck('maximum_issue');
		$no_of_books_issued = Libcirculation::whereLibmember_id($libmember_id)->whereStatus(1)->count();

		//Maximum book issue checker
		if($no_of_books_issued >= $maximum_issue) :
			$error_message = 'The member already issued maximum ' . $maximum_issue . ' no of books';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		//The book in issued status :: Checker
		$is_this_book_issued = Libcirculation::whereMaccession_id($maccession_id)->whereStatus(1)->count();

		if($is_this_book_issued != 0) :
			$error_message = 'The book is in issued status';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		//Calculate Issued date and return date
		$issued_days = Circulation::whereLibraryuser_id($libraryuser_id)->pluck('issued_days');

		$issue_date = date('Y-m-d', time());
		$return_date = date('Y-m-d', strtotime($issue_date . '+' . $issued_days . ' days'));

		//Insert Library Circulation
		$libcirculation = new Libcirculation;
		$libcirculation->libmember_id = Input::get('libmember_id');
		$libcirculation->maccession_id = $maccession_id;
		$libcirculation->issue_date = $issue_date;
		$libcirculation->return_date = $return_date;
		$libcirculation->status = 1;	
		$libcirculation->save();

		$message = 'You have successfully issued the book with the Id';		

		return Redirect::back()->withMessage($message);

	}



	public function returnBook() {

		$libmember_id_checker = Session::has('libmember_id') ? Session::get('libmember_id') : NULL;

		$libmember_id = Input::get('libmember_id');

		if($libmember_id != $libmember_id_checker) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$issued_books = Libcirculation::whereLibmember_id($libmember_id)->whereStatus(1)->get();

		if($issued_books->count() == 0) :
			$error_message = 'There is no book issued with this Id ' . $libmember_id . ' now';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$how_many_return_books = 0;
		$member_return_date = date('Y-m-d', time());

		foreach($issued_books as $issued_book) :
			$libcirculation_id = $issued_book->id;
			if(Input::get($libcirculation_id) == $libcirculation_id) :
				$how_many_return_books++;
				$libcirculation = Libcirculation::find($libcirculation_id);
				$libcirculation->status = 2;
				$libcirculation->member_return_date = $member_return_date;
				$libcirculation->update();
			endif;
		endforeach;	

		if($how_many_return_books == 0) :
			$error_message = 'You have not selected any book to return';
			return Redirect::back()->withError_message($error_message);
		endif;	

		if($how_many_return_books == 1) :
			$message = 'You have returned the book';
			return Redirect::back()->withMessage($message);
		endif;
		
		if($how_many_return_books > 1) :
			$message = 'You have returned ' . $how_many_return_books . ' no of books';
			return Redirect::back()->withMessage($message);
		endif;		
		
	}



	public function show($id) {

		$libcirculation = Libcirculation::find($id);

		$title = 'Easy CollegeMate - Library Circulation - Member Id - ' . $libcirculation->libmember_id;
		$breadcrumb = 'library.circulation.index:Library Circulation|Member Id - ' . $libcirculation->libmember_id;

		return View::make('library.circulation.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLibcirculation($libcirculation);		

	}



	public function edit($id) {

		$title = 'Easy CollegeMate - Edit Library Circulation';
		$breadcrumb = 'library.circulation.index:Library Circulation|Edit Circulation';
		$libcirculation = Libcirculation::find($id);

		//Issued Days
		$libmember_id = $libcirculation->libmember_id;
		$libraryuser_id = Libmember::whereId($libmember_id)->pluck('libraryuser_id');		
		$issued_days = Circulation::whereLibraryuser_id($libraryuser_id)->pluck('issued_days');	
		$status_lists = [1 => 'Issued', 2 => 'Returned'];	

		return View::make('library.circulation.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLibcirculation($libcirculation)
					->withIssued_days($issued_days)
					->withStatus_lists($status_lists);

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$data = Input::all();
		$validation = Libcirculation::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$accession_no_exist = Maccession::whereAccession_no(Input::get('accession_no'))->count();

		if($accession_no_exist == 0) :
			$error_message = 'Invalid accession no';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		$maccession_id = Maccession::whereAccession_no(Input::get('accession_no'))->pluck('id');

		$libcirculation = Libcirculation::find($id);
		$libcirculation->maccession_id = $maccession_id;
		$libcirculation->issue_date = Input::get('issue_date');
		$libcirculation->return_date = Input::get('return_date');
		$libcirculation->status = Input::get('status');
		$libcirculation->update();

		//Page
		$count = Libcirculation::where('id', '<=', $id)->count();
		$page = ceil($count/Study::paginate());

		$message = 'You have successfully updated the library circulation';
		return Redirect::route('library.circulation.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$id = Input::get('id');
		$libcirculation = Libcirculation::find($id); 
		$libcirculation->delete();

		$error_message = 'You have deleted the library circulation';
		return Redirect::back()->withError_message($error_message);

	}



	public function search() {

		$title = 'Easy CollegeMate - Library Circulation';
		$breadcrumb = 'library.circulation.index:Library Circulation|Dashboard';

		//Search Library Circulation
		$status = Study::filterInput('status', Input::get('status'));
		$libmember_id = Study::filterInput('libmember_id', Input::get('libmember_id'));
		$accession_no = Study::filterInput('accession_no', Input::get('accession_no'));
		$call_no = Study::filterInput('call_no', Input::get('call_no'));

		$libcirculations = Study::searchLibcirculation($status, $libmember_id, $accession_no, $call_no);

		//Form Element
		$book_status_lists = ['' => 'Select Book Status', 1 => 'Issued', 2 => 'Returned'];

		return View::make('library.circulation.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLibcirculations($libcirculations)
					->withBook_status_lists($book_status_lists)
					->withStatus($status)
					->withLibmember_id($libmember_id)
					->withAccession_no($accession_no)
					->withCall_no($call_no);		

	}



}