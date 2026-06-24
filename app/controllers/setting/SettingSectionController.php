<?php

class SettingSectionController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.setting.section_setup');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);		

	}



	public function index() {

		$title = 'Easy SchoolMate - Section';
		$breadcrumb = 'setting.section.index:Section|Dashboard';
		$sections = Section::orderBy('id')->paginate(Esm::paginate());

		return View::make('setting.section.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withSections($sections);

	}



	public function create() {

		$title = 'Easy SchoolMate - Add Section';
		$breadcrumb = 'setting.section.index:Section|Add Section';

		return View::make('setting.section.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);

	}



	public function store() {

		$data = Input::all();

		$validation = Section::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	


		//Insert Section
		$section = new Section;
		$section->name = Input::get('name');
		$section->save();

		//Page
		$page = ceil(Section::count()/Esm::paginate());
		$id = $section->id;

		$message = 'You have successfully created a new section';
		return Redirect::route('setting.section.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function show($id) {

		$exist = Section::whereId($id)->count();

		if($exist == 0) :
			$error_message = 'There is no section with this id';
			return Redirect::route('setting.section.index')->withError_message($error_message);
		endif;	

		$section = Section::find($id);

		$title = 'Easy SchoolMate - Section - ' . $section->name;
		$breadcrumb = 'setting.section.index:Section|Section - ' . $section->name;

		return View::make('setting.section.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withSection($section);

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Section';
		$breadcrumb = 'setting.section.index:Section|Edit Section';
		$section = Section::find($id);

		return View::make('setting.section.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withSection($section);

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';			
			return Redirect::back()->withError_message($error_message);
		endif;	

		$data = Input::all();
		$validation = Section::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		//Update Section
		$section = Section::find($id);
		$section->name = Input::get('name');
		$section->update();

		//Page
		$count = Section::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the section';
		return Redirect::route('setting.section.index', ['page' => $page])
						->withMessage($message)
						->withId($id);		

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$section = Section::find($id);
		$section->delete();

		$error_message = 'You have deleted the section';
		return Redirect::back()->withError_message($error_message);		

	}



}

?>