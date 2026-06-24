<?php

class SettingParentSubjectController extends BaseController {




	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.setting.subject_setup');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}



	public function index() {

		$title = 'Easy SchoolMate - Parent Subject';
		$breadcrumb = 'setting.parent_subject.index:Parent Subject|Dashboard';
		$parent_subjects = ParentSubject::orderBy('id')->paginate(Esm::paginate());

		return View::make('setting.parent_subject.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withParent_subjects($parent_subjects);

	}



	public function create() {

		$title = 'Easy SchoolMate - Add Parent Subject';
		$breadcrumb = 'setting.parent_subject.index:Parent Subject|Add Parent Subject';

		return View::make('setting.parent_subject.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);

	}



	public function store() {

		$data = Input::all();

		$validation = ParentSubject::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	


		//Insert parent subject
		$parent_subject = new ParentSubject;
		$parent_subject->name = Input::get('name');
		$parent_subject->short_name = Input::get('short_name');
		$parent_subject->save();

		//Page
		$page = ceil(ParentSubject::count()/Esm::paginate());
		$id = $parent_subject->id;

		$message = 'You have successfully created a new parent subject';
		return Redirect::route('setting.parent_subject.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function show($id) {

		$exist = ParentSubject::whereId($id)->count();

		if($exist == 0) :
			$error_message = 'There is no parent subject with this id';
			return Redirect::route('setting.parent_subject.index')->withError_message($error_message);
		endif;	

		$parent_subject = ParentSubject::find($id);

		$title = 'Easy SchoolMate - parent subject - ' . $parent_subject->name;
		$breadcrumb = 'setting.parent_subject.index:Parent Subject|Parent Subject - ' . $parent_subject->name;

		return View::make('setting.parent_subject.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withParent_subject($parent_subject);

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Parent Subject';
		$breadcrumb = 'setting.parent_subject.index:Parent Subject|Edit Parent Subject';
		$parent_subject = ParentSubject::find($id);

		return View::make('setting.parent_subject.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withParent_subject($parent_subject);

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';			
			return Redirect::back()->withError_message($error_message);
		endif;	

		$data = Input::all();
		$validation = ParentSubject::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		//Update subject
		$parent_subject = ParentSubject::find($id);
		$parent_subject->name = Input::get('name');
		$parent_subject->short_name = Input::get('short_name');		
		$parent_subject->update();

		//Page
		$count = ParentSubject::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the parent subject';
		return Redirect::route('setting.parent_subject.index', ['page' => $page])
						->withMessage($message)
						->withId($id);		

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$parent_subject = ParentSubject::find($id);
		$parent_subject->delete();

		$error_message = 'You have deleted the parent subject';
		return Redirect::back()->withError_message($error_message);		

	}



}

?>