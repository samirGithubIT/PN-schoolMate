<?php

class BookController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.notice.noticeboard');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}


	public function index() {

    $title = 'Easy SchoolMate - Book';
    $breadcrumb = 'book.index:Book | Dashboard';

    $books = Book::orderBy('id')->paginate(Esm::paginate());
    return View::make('book.book.index')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withBooks($books);
  }


	public function create() {

		$title = 'Easy SchoolMate - Book Create Form';
    $breadcrumb = 'book.index:Book | Book Create Form';

		// Academic Year dropdown list
		$academic_years_list = [];
		$academic_years_list[''] = 'Select academic year';
		$current_year = date('Y');
		$initial_year = $current_year - 1;
		$final_year = $current_year + 1;

		foreach(range($initial_year, $final_year) as $index) :
			$academic_years_list[$index] = $index;
		endforeach;	

		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');
		$department_lists = ['' => 'Select department'];
		$section_lists = ['' => 'Select section'];
		$shift_lists = ['' => 'Select shift'];
		$status_lists = [1 => 'Actice',
										0 => 'Inactice'];
	
		return View::make('book.book.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_years_list($academic_years_list)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withShift_lists($shift_lists)
					->withStatus_lists($status_lists);
	}


	public function store() {

		$data = Input::all();
		$validation = Book::Validate($data);

		if($validation->fails()) :
			return Redirect::back()->withErrors($validation);
		endif;
		$academic_year = Input::get('academic_year');
		$classe_id = Input::get('classe_id');
		$department_id = Input::get('department_id');
		$section_id = Input::get('section_id');
		$shift_id = Input::get('shift_id');
		$book_title = Input::get('book_title');
		$book_description = Input::get('book_description');
		$status = Input::get('status');
		$attachments = Input::get('attachments');

		// Insert Notices Table
		$book = new Book;
		$book->academic_year = $academic_year;
		$book->classe_id = $classe_id;
		$book->department_id = $department_id;
		$book->section_id = $section_id;
		$book->shift_id = $shift_id;
		$book->book_title = $book_title;
		$book->book_description = $book_description;
		$book->status = $status;
		$book->save();

		if ($file = Input::hasFile('attachments')) {

      $file = Input::file('attachments') ;
      $extension = $file->getClientOriginalExtension();
    
			if ($extension == 'doc' || $extension == 'pdf' || $extension == 'docx' || $extension == 'jpeg' || $extension == 'jpg' || $extension == 'png' || $extension == 'zip') {
				
	      $fileName   = $book->id.".".$extension;
	      $destinationPath = public_path().'/upload/books';
	      $file->move($destinationPath,$fileName);
	      $book->attachments	=  $fileName;
	      $book->save();
			}
			else
			{
				$error_message = 'Invalid File Formate';
				return Redirect::route('book.create')->withError_message($error_message);
			}
	  }

    $id = $book->id;
		$page = ceil(Book::count()/Esm::paginate());
		$message = 'You have successfully create a new book';
		return Redirect::route('book.index', ['page' => $page])
						->withMessage($message)
						->withId($id);
	}


	public function show($id) {
		# Code.....
	}


	public function edit($id) {

		$book = Book::find($id);
		$status_lists = [1 => 'Actice',0 => 'Inactice'];

		$title = 'Easy SchoolMate - Edit Book';
		$breadcrumb = 'book.index:Index|Edit Book';
		return View::make('book.book.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withBook($book)
					->withStatus_lists($status_lists);
	}


	public function update($id) {

		$data = Input::all();

		// Update Notice
		$book = Book::find($id);
		$book->book_title = Input::get('book_title');
		$book->book_description = Input::get('book_description');
		$book->status = Input::get('status');
		$book->update();

		if ($file = Input::hasFile('attachments')) {

      $file = Input::file('attachments') ;
      $extension = $file->getClientOriginalExtension();
    
			if ($extension == 'doc' || $extension == 'pdf' || $extension == 'docx' || $extension == 'jpeg' || $extension == 'jpg' || $extension == 'png' || $extension == 'zip') {
				
	      $fileName   = $book->id.".".$extension;
	      $destinationPath = public_path().'/upload/books';
	      $file->move($destinationPath,$fileName);
	      $book->attachments	=  $fileName;
	      $book->update();
			}
			else
			{
				$error_message = 'Invalid File Formate';
				return Redirect::back()->withError_message($error_message);
			}
	  }

		$count = Book::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());
		$message = 'You have successfully updated the Book';
		return Redirect::route('book.index', ['page' => $page])
						->withMessage($message)
						->withId($id);
	}


	public function destroy($id) {

		$book = Book::find($id);
		$fileName = $book->attachments;
		$book->delete();
			
	  $destinationPath = public_path().'/upload/books/'.$fileName;
	  File::delete($destinationPath);
	  
		$error_message = 'You have deleted the book';
		return Redirect::back()->withError_message($error_message);	
	}


	public function getFilterload($classe_id) {

    $departments = Department::join('classe_department', 'classe_department.department_id', '=', 'departments.id')
								->where(function($query) use ($classe_id) {

									if(isset($classe_id) && $classe_id != '') :
										$query->whereClasse_id($classe_id);
									endif;

								})->select('departments.*')->orderBy('id')->lists('name', 'id');

    return Response::json(['success' => true, 'departments' => $departments]);

	}


	public function getFilterloadA($classe_id, $department_id) {

    $sections = Section::join('classe_section', 'classe_section.section_id', '=', 'sections.id')
						->where(function($query) use ($classe_id, $department_id) {

							if(isset($classe_id) && $classe_id != '') :
								$query->whereClasse_id($classe_id);
							endif;	

							if(isset($department_id) && $department_id != '') :
								$query->whereDepartment_id($department_id);
							endif;											

		})->select('sections.*')->orderBy('id')->lists('name', 'id');

    $shifts = Shift::join('classe_shift', 'classe_shift.shift_id', '=', 'shifts.id')
					->where(function($query) use ($classe_id, $department_id) {

						if(isset($classe_id) && $classe_id != '') :
							$query->whereClasse_id($classe_id);
						endif;	

						if(isset($department_id) && $department_id != '') :
							$query->whereDepartment_id($department_id);
						endif;											

		})->select('shifts.*')->orderBy('id')->lists('name', 'id');

		$has_optional_subject = Classe::whereId($classe_id)->pluck('has_optional_subject');

		if($has_optional_subject == 1) :

	    $subjects = Subject::join('classe_subject', 'classe_subject.subject_id', '=', 'subjects.id')
									->where(function($query) use ($classe_id, $department_id) {

										if(isset($classe_id) && $classe_id != '') :
											$query->whereClasse_id($classe_id);
										endif;

										if(isset($department_id) && $department_id != '') :
											$query->whereDepartment_id($department_id);
										endif;

			})->whereOptional(1)->select('subjects.*')->orderBy('id')->lists('name', 'id');

		endif;			

		if($has_optional_subject == 0) :
			$subjects = NULL;
		endif;											

		return Response::json(['success' => true, 'sections' => $sections, 'shifts' => $shifts, 'subjects' => $subjects]);

	}


	public function getFilterloadB($academicinfo_id,$classe_id) {

    $departments = Department::join('classe_department', 'classe_department.department_id', '=', 'departments.id')
								->where(function($query) use ($classe_id) {

									if(isset($classe_id) && $classe_id != '') :
										$query->whereClasse_id($classe_id);
									endif;

		})->select('departments.*')->orderBy('id')->lists('name', 'id');

    return Response::json(['success' => true, 'departments' => $departments]);

	}	


	public function getFilterloadC($academicinfo_id,$classe_id,$department_id) {

		$has_optional_subject = Classe::whereId($classe_id)->pluck('has_optional_subject');

		if($has_optional_subject == 1) :

	    $subjects = Subject::join('classe_subject', 'classe_subject.subject_id', '=', 'subjects.id')
									->where(function($query) use ($classe_id, $department_id) {

										if(isset($classe_id) && $classe_id != '') :
											$query->whereClasse_id($classe_id);
										endif;	

										if(isset($department_id) && $department_id != '') :
											$query->whereDepartment_id($department_id);
										endif;										

			})->whereOptional(1)->select('subjects.*')->orderBy('id')->lists('name', 'id');

		endif;			

		if($has_optional_subject == 0) :
			$subjects = NULL;
		endif;		

    $sections = Section::join('classe_section', 'classe_section.section_id', '=', 'sections.id')
								->where(function($query) use ($classe_id, $department_id) {

									if(isset($classe_id) && $classe_id != '') :
										$query->whereClasse_id($classe_id);
									endif;	

									if(isset($department_id) && $department_id != '') :
										$query->whereDepartment_id($department_id);
									endif;											

								})->select('sections.*')->orderBy('id')->lists('name', 'id');

    $shifts = Shift::join('classe_shift', 'classe_shift.shift_id', '=', 'shifts.id')
								->where(function($query) use ($classe_id, $department_id) {

									if(isset($classe_id) && $classe_id != '') :
										$query->whereClasse_id($classe_id);
									endif;	

									if(isset($department_id) && $department_id != '') :
										$query->whereDepartment_id($department_id);
									endif;											

								})->select('shifts.*')->orderBy('id')->lists('name', 'id');								

	  return Response::json(['success' => true, 'sections' => $sections, 'shifts' => $shifts, 'subjects' => $subjects]);		

	}


}

?>