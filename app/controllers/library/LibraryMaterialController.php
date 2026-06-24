<?php

class LibraryMaterialController extends BaseController {


	public function __construct() {

		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.library.material');
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);
	}


	public function index() {

		$title = 'Easy SchoolMate - Library Material';
		$breadcrumb = 'library.material.index:Library Material|Dashboard';
		$maccessions = Maccession::orderBy('id')->paginate(Esm::paginate());

		// Form Element
		$physical_form_lists = ['' => 'Select physical form','book' => 'Book','journal' => 'Journal','cd/dvd' => 'CD/DVD','manuscript' => 'Manuscript','others' => 'Others'];

		return View::make('library.material.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withMaccessions($maccessions)
					->withPhysical_form_lists($physical_form_lists);
	}


	public function create() {

		$title = 'Easy SchoolMate - Add Material';
		$breadcrumb = 'library.material.index:Library Material|Add New Material';

		// Form Element
		$physical_form_lists = ['' => 'Select physical form','book' => 'Book','journal' => 'Journal','cd/dvd' => 'CD/DVD','manuscript' => 'Manuscript','others' => 'Others'];
		$size_lists = ['' => 'Select book size','tiny' => 'Tiny','small' => 'Small','medium' => 'Medium','large' => 'Large','huge' => 'Huge'];
		$source_details_lists = ['' => 'Select source details','local_purchase' => 'Local Purchase','university' => 'University','dge_donation' => 'DGE Donation','personal_donation' => 'Personal Donation','others' => 'Others'];
		$subjects = Subject::all();

		return View::make('library.material.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withPhysical_form_lists($physical_form_lists)
					->withSize_lists($size_lists)
					->withSource_details_lists($source_details_lists)
					->withSubjects($subjects);

	}



	public function store() {

		$data = Input::all();
		$validation = Material::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		// Accession Number checker
		$initial_accession_no = Input::get('accession_no');
		$no_of_books = Input::get('no_of_books');
		$final_accession_no = $initial_accession_no + $no_of_books - 1;

		foreach(range($initial_accession_no, $final_accession_no) as $index) :
			$accession_no_exists = Maccession::whereAccession_no($index)->count();
			if($accession_no_exists > 0) :
				$error_message = 'The accession no ' . $index . ' is already taken';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif; 
		endforeach;		

		// Insert Material
		$material = new Material;
		$material->isbn = Input::get('isbn');
		$material->call_no = Input::get('call_no');
		$material->physical_form = Input::get('physical_form');
		$material->title = Input::get('title');
		$material->subtitle = Input::get('subtitle');
		$material->author = Input::get('author');
		$material->editor = Input::get('editor');
		$material->edition = Input::get('edition');
		$material->edition_year = Input::get('edition_year');
		$material->publisher = Input::get('publisher');
		$material->publishing_year = Input::get('publishing_year');
		$material->place_of_publication = Input::get('place_of_publication');
		$material->location = Input::get('location');
		$material->price = Input::get('price');
		$material->series = Input::get('series');
		$material->size = Input::get('size');
		$material->no_of_pages = Input::get('no_of_pages');
		$material->clue_page = Input::get('clue_page');
		$material->no_of_books = Input::get('no_of_books');
		$material->source_details = Input::get('source_details');
		$material->save();

		$material_id = $material->id;

		// Insert Maccession
		foreach(range($initial_accession_no,$final_accession_no) as $index) :

			$maccession = new Maccession;
			$maccession->material_id = $material_id;
			$maccession->accession_no = $index;
			$maccession->save();
		endforeach;	

		// Insert Msubject
		$subjects_id = [];
		$subjects = Subject::get();

		if($subjects->count() > 0) :
			foreach($subjects as $subject) :
					$s_id = $subject->id;
					if(Input::get($s_id) == $s_id) :
						$subjects_id[] = $s_id;
					endif;
			endforeach;		

			if(count($subjects_id) > 0) :
				foreach($subjects_id as $subject_id) :
						$msubject = new Msubject;
						$msubject->subject_id = $subject_id;
						$msubject->material_id = $material_id;
						$msubject->save();
				endforeach;
			endif;	
		endif;	

		// Page
		$page = ceil(Maccession::count()/Study::paginate());
		$id = $material_id;
		$message = 'You have successfully created new library material';

		return Redirect::route('library.material.index',['page' => $page])
						->withMessage($message)
						->withId($id);
	}


	public function show($id) {

		$maccession = Maccession::find($id);
		$title = 'Easy SchoolMate - Library Material - ' . $maccession->material->title;
		$breadcrumb = 'library.material.index:Library Material|Material - ' . $maccession->material->title;

		// Page
		$count = Maccession::where('id', '<=', $id)->count();
		$page = ceil($count/Study::paginate());
		return View::make('library.material.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withMaccession($maccession)
					->withPage($page);
	}


	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Library Material';
		$breadcrumb = 'library.material.index:Library Material|Edit Material';
		$maccession = Maccession::find($id);
		$material = Material::find($maccession->material_id);

		// Form Element
		$physical_form_lists = ['' => 'Select physical form','book' => 'Book','journal' => 'Journal','cd/dvd' => 'CD/DVD','manuscript' => 'Manuscript','others' => 'Others'];
		$size_lists = ['' => 'Select book size','tiny' => 'Tiny','small' => 'Small','medium' => 'Medium','large' => 'Large','huge' => 'Huge'];
		$source_details_lists = ['' => 'Select source details','local_purchase' => 'Local Purchase','university' => 'University','dge_donation' => 'DGE Donation','personal_donation' => 'Personal Donation','others' => 'Others'];
		$subjects = Subject::all();		

		return View::make('library.material.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withMaterial($material)
					->withMaccession($maccession)
					->withPhysical_form_lists($physical_form_lists)
					->withSize_lists($size_lists)
					->withSource_details_lists($source_details_lists)
					->withSubjects($subjects);
	}


	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$data = Input::all();
		$validation = Material::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$maccession = Maccession::find($id);
		$material_id = $maccession->material_id;

		// Material Update
		$material = Material::find($material_id);
		$material->isbn = Input::get('isbn');
		$material->call_no = Input::get('call_no');
		$material->physical_form = Input::get('physical_form');
		$material->title = Input::get('title');
		$material->subtitle = Input::get('subtitle');
		$material->author = Input::get('author');
		$material->editor = Input::get('editor');
		$material->edition = Input::get('edition');
		$material->edition_year = Input::get('edition_year');
		$material->publisher = Input::get('publisher');
		$material->publishing_year = Input::get('publishing_year');
		$material->place_of_publication = Input::get('place_of_publication');
		$material->location = Input::get('location');
		$material->price = Input::get('price');
		$material->series = Input::get('series');
		$material->size = Input::get('size');
		$material->no_of_pages = Input::get('no_of_pages');
		$material->clue_page = Input::get('clue_page');
		$material->source_details = Input::get('source_details');
		$material->update();	

		// Delete + Insert = Update Msubject
		Msubject::whereMaterial_id($material_id)->delete();

		$subjects_id = [];
		$subjects = Subject::get();

		if($subjects->count() > 0) :
			foreach($subjects as $subject) :
					$s_id = $subject->id;
					if(Input::get($s_id) == $s_id) :
						$subjects_id[] = $s_id;
					endif;
			endforeach;		

			if(count($subjects_id) > 0) :
				foreach($subjects_id as $subject_id) :
						$msubject = new Msubject;
						$msubject->subject_id = $subject_id;
						$msubject->material_id = $material_id;
						$msubject->save();
				endforeach;
			endif;	
		endif;	

		// Page
		$count = Maccession::where('id', '<=', $id)->count();
		$page = ceil($count/Study::paginate());
		$message = 'You have successfully updated the material';
		return Redirect::route('library.material.index', ['page' => $page])
						->withMessage($message)
						->withId($material_id);
	}


	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$id = Input::get('id');
		$maccession = Maccession::find($id); 
		$material_id = $maccession->material_id;
		$maccession->delete();

		$have_maccession = Maccession::whereMaterial_id($material_id)->count();

		if($have_maccession == 0) :
			Material::whereId($material_id)->delete();
			Msubject::whereMaterial_id($material_id)->delete();
		endif;	

		$error_message = 'You have deleted the material';
		return Redirect::back()->withError_message($error_message);
	}


	public function search() {

		$title = 'Easy SchoolMate - Library Material';
		$breadcrumb = 'library.material.index:Library Material|Dashboard';	
		
		//Search Material
		$physical_form = Study::filterInput('physical_form', Input::get('physical_form'));
		$accession_no = Study::filterInput('accession_no', Input::get('accession_no'));
		$call_no = Study::filterInput('call_no', Input::get('call_no'));
		$book_title = Study::filterInput('book_title', Input::get('title'));
		$author = Study::filterInput('author', Input::get('author'));

		$maccessions = Study::searchMaterial($physical_form, $accession_no, $call_no, $book_title, $author);

		//Form Element
		$physical_form_lists = ['' => 'Select physical form','book' => 'Book','journal' => 'Journal','cd/dvd' => 'CD/DVD','manuscript' => 'Manuscript','others' => 'Others'];		

		return View::make('library.material.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withMaccessions($maccessions)
					->withPhysical_form_lists($physical_form_lists)
					->withPhysical_form($physical_form)
					->withAccession_no($accession_no)
					->withCall_no($call_no)
					->withBook_title($book_title)
					->withAuthor($author);
	}


	public function upload() {

		$title = 'Easy SchoolMate - Upload Material From CSV';
		$breadcrumb = 'library.material.index:Library Material|Upload Material From CSV';
		return View::make('library.material.upload')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);
	}


	public function postUpload() {
		return 1;
		$data = Input::all();
		$validation = Material::uploadValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$file = Input::file('material_csv');
		$extension = $file->getClientOriginalExtension();

		if(strtolower($extension) == 'csv') :	

			ini_set("auto_detect_line_endings", true);
			$tmp_file = $file->getRealPath();
			$handle = fopen($tmp_file, 'r');
			$row = 1;

			$material_ids = [];

			while(($fileop = fgetcsv($handle, 1000,",")) !== FALSE) : 
				if($row != 1) :
					if(count($fileop) == 22) :
						if($fileop[0] && $fileop[1] && $fileop[2] && $fileop[3] && $fileop[4] && $fileop[5] && $fileop[6] && $fileop[7] && $fileop[8] && $fileop[9] && $fileop[10] && $fileop[11] && $fileop[12] && $fileop[13] && $fileop[14] && $fileop[15] && $fileop[16] && $fileop[17] && $fileop[18] && $fileop[19] && $fileop[20] && $fileop[21]) :

							$accession_no = $fileop[0];
							$no_of_books = $fileop[1];
							$isbn = $fileop[2];
							$call_no = $fileop[3];
							$physical_form = $fileop[4];
							$title = $fileop[5];
							$subtitle = $fileop[6];
							$author = $fileop[7];
							$editor = $fileop[8];
							$edition = $fileop[9];
							$edition_year = $fileop[10];
							$publisher = $fileop[11];
							$publishing_year = $fileop[12];
							$publication_place = $fileop[13];
							$location = $fileop[14];
							$price = $fileop[15];
							$series = $fileop[16];
							$size = $fileop[17];
							$no_of_pages = $fileop[18];
							$clue_page = $fileop[19];
							$source_details = $fileop[20];
							$subjects = $fileop[21];

							// Accession Number checker
							$initial_accession_no = $accession_no;
							$no_of_books = $no_of_books;
							$final_accession_no = $initial_accession_no + $no_of_books - 1;

							foreach(range($initial_accession_no, $final_accession_no) as $index) :
								$accession_no_exists = Maccession::whereAccession_no($index)->count();
								if($accession_no_exists > 0) :
									if($row == 2) :							
										$error_message = 'The accession no ' . $index . ' in row no ' . $row . ' is already taken';
										return Redirect::back()->withInput()->withError_message($error_message);
									endif;

									if($row > 2) :							
										$error_message = 'The accession no ' . $index . ' in row no ' . $row . ' is already taken. Rows of before row ' . $row . ' are successfully inserted';

										// Page
										$page = ceil(Maccession::count()/Study::paginate());
										$id = $material_ids;
										$message = 'You have successfully created new library material';

										return Redirect::route('library.material.index',['page' => $page])
														->withMessage($message)
														->withError_message($error_message)
														->withId($id);	
									endif;								
								endif; 
							endforeach;		

							// Subject Checker
							$subject_ids = [];
							if(strpos($subjects,',') !== FALSE) :
								$subject_array = explode(',',$subjects);
								foreach($subject_array as $subject) :
									$subject_exist = Subject::whereSubject_name($subject)->count();
									if($subject_exist > 0) :
										$subject_id = Subject::whereSubject_name($subject)->pluck('id');
										$subject_ids[] = $subject_id;
									else :
										if($row > 2) :
											$error_message = 'There is invalid subject entry in row no ' . $row . '. Rows of before row ' . $row . ' are successfully inserted';
											
											// Page
											$page = ceil(Maccession::count()/Study::paginate());

											$id = $material_ids;

											$message = 'You have successfully created new library material';

											return Redirect::route('library.material.index',['page' => $page])
															->withMessage($message)
															->withError_message($error_message)
															->withId($id);	
										endif;
										
										if($row == 2) :
											$error_message = 'There is invalid subject entry in row no ' . $row;
											return Redirect::back()->withInput()->withError_message($error_message);
										endif;	
									endif;
								endforeach;	
							else :
								$subject = $subjects;
								$subject_exist = Subject::whereSubject_name($subject)->count();
								if($subject_exist > 0) :
									$subject_id = Subject::whereSubject_name($subject)->pluck('id');
									$subject_ids[] = $subject_id;
								else :
									if($row > 2) :
										$error_message = 'There is invalid subject entry in row no ' . $row . '. Rows of before row ' . $row . ' is successfully inserted';
										
										// Page
										$page = ceil(Maccession::count()/Study::paginate());
										$id = $material_ids;
										$message = 'You have successfully created new library material';

										return Redirect::route('library.material.index',['page' => $page])
														->withMessage($message)
														->withError_message($error_message)
														->withId($id);	
									endif;
									
									if($row == 2) :
										$error_message = 'There is invalid subject entry in row no ' . $row;
										return Redirect::back()->withInput()->withError_message($error_message);
									endif;	
								endif;
							endif;	

							// Insert Material
							$material = new Material;
							$material->isbn = $isbn;
							$material->call_no = $call_no;
							$material->physical_form = $physical_form;
							$material->title = $title;
							$material->subtitle = $subtitle;
							$material->author = $author;
							$material->editor = $editor;
							$material->edition = $edition;
							$material->edition_year = $edition_year;
							$material->publisher = $publisher;
							$material->publishing_year = $publishing_year;
							$material->place_of_publication = $publication_place;
							$material->location = $location;
							$material->price = $price;
							$material->series = $series;
							$material->size = $size;
							$material->no_of_pages = $no_of_pages;
							$material->clue_page = $clue_page;
							$material->no_of_books = $no_of_books;
							$material->source_details = $source_details;
							$material->save();

							$material_id = $material->id;
							$material_ids[] = $material_id;

							//Insert Maccession
							foreach(range($initial_accession_no,$final_accession_no) as $index) :

								$maccession = new Maccession;
								$maccession->material_id = $material_id;
								$maccession->accession_no = $index;
								$maccession->save();

							endforeach;		

							//Insert Msubject
							if(count($subject_ids) > 0) :
								foreach($subject_ids as $subject_id) :
										$msubject = new Msubject;
										$msubject->subject_id = $subject_id;
										$msubject->material_id = $material_id;
										$msubject->save();
								endforeach;
							endif;												

						endif;	
					else :
						$error_message = 'Invalid CSV data format';
						return Redirect::back()->withError_message($error_message);
					endif;	
				endif;
				$row++;
			endwhile;

			// Page
			$page = ceil(Maccession::count()/Study::paginate());
			$id = $material_ids;
			$message = 'You have successfully created new library material';

			return Redirect::route('library.material.index',['page' => $page])
							->withMessage($message)
							->withId($id);			

		else :

			$error_message = 'The material csv must be a file of type: csv';
			return Redirect::back()->withError_message($error_message);
		
		endif;

	}


	public function csv() {

		return Response::download(public_path() .'/csv/library-material.csv');
	}

}