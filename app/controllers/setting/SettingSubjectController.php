<?php

class SettingSubjectController extends BaseController {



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

		$title = 'Easy SchoolMate - Subject';
		$breadcrumb = 'setting.subject.index:Subject|Dashboard';
		$subjects = Subject::orderBy('id')->paginate(Esm::paginate());
		$parent_subject_lists = ['' => 'Select parent'] + ParentSubject::orderBy('id')->lists('name', 'id');
		$subject_type_lists = ['' => 'Select type', 0 => 'Compulsory', 1 => 'Optional'];

		return View::make('setting.subject.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withSubjects($subjects)
					->withParent_subject_lists($parent_subject_lists)
					->withSubject_type_lists($subject_type_lists);

	}



	public function create() {

		$title = 'Easy SchoolMate - Add Subject';
		$breadcrumb = 'setting.subject.index:Subject|Add Subject';
		$parent_subjects = ParentSubject::orderBy('id')->get();

		return View::make('setting.subject.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withParent_subjects($parent_subjects);

	}



	public function store() {

		$data = Input::all();

		$validation = Subject::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$parent_subject = Input::get('parent_subject');

		if($parent_subject != 0) :
			$parent_subject_exists = ParentSubject::whereId($parent_subject)->count();

			if($parent_subject_exists == 0) :
				$error_message = 'Invalid parent subject';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;	
		endif;

		//Insert subject
		$subject = new Subject;
		$subject->name = Input::get('name');
		$subject->short_name = Input::get('short_name');		
		$subject->optional = Input::get('optional');
		$subject->save();

		if($parent_subject != 0) :
			$paper_subject = new PaperSubject;
			$paper_subject->parentsubject_id = $parent_subject;
			$paper_subject->subject_id = $subject->id;
			$paper_subject->save();
		endif;	

		//Page
		$page = ceil(Subject::count()/Esm::paginate());
		$id = $subject->id;

		$message = 'You have successfully created a new subject';
		return Redirect::route('setting.subject.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function show($id) {

		$exist = Subject::whereId($id)->count();

		if($exist == 0) :
			$error_message = 'There is no subject with this id';
			return Redirect::route('setting.subject.index')->withError_message($error_message);
		endif;	

		$subject = Subject::find($id);

		$title = 'Easy SchoolMate - subject - ' . $subject->name;
		$breadcrumb = 'setting.subject.index:Subject|Subject - ' . $subject->name;

		return View::make('setting.subject.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withSubject($subject);

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Subject';
		$breadcrumb = 'setting.subject.index:Subject|Edit Subject';
		$subject = Subject::find($id);
		$parent_subjects = ParentSubject::orderBy('id')->get();

		return View::make('setting.subject.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withSubject($subject)
					->withParent_subjects($parent_subjects);

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';			
			return Redirect::back()->withError_message($error_message);
		endif;	

		$data = Input::all();
		$validation = Subject::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$parent_subject = Input::get('parent_subject');		

		if($parent_subject != 0) :
			$parent_subject_exists = ParentSubject::whereId($parent_subject)->count();

			if($parent_subject_exists == 0) :
				$error_message = 'Invalid parent subject';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;	
		endif;		

		//Update subject
		$subject = Subject::find($id);
		$subject->name = Input::get('name');
		$subject->short_name = Input::get('short_name');		
		$subject->optional = Input::get('optional');		
		$subject->update();

		if($parent_subject == 0) :
			PaperSubject::whereSubject_id($id)->delete();
		endif;		

		if($parent_subject != 0) :
			PaperSubject::whereSubject_id($id)->delete();
			$paper_subject = new PaperSubject;
			$paper_subject->parentsubject_id = $parent_subject;
			$paper_subject->subject_id = $subject->id;
			$paper_subject->save();
		endif;			

		//Page
		$count = Subject::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the subject';
		return Redirect::route('setting.subject.index', ['page' => $page])
						->withMessage($message)
						->withId($id);		

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$subject = Subject::find($id);
		$subject->delete();

		$error_message = 'You have deleted the subject';
		return Redirect::back()->withError_message($error_message);		

	}



	public function search() {

		$title = 'Easy SchoolMate - Subject';
		$breadcrumb = 'setting.subject.index:Subject|Dashboard';

		//Search Subject
		$subject_name = Esm::filterInput('subject_name', Input::get('subject_name'));
		$parent_subject = Esm::filterInput('parent_subject', Input::get('parent_subject'));
		$optional = Esm::filterInput('optional', Input::get('optional'));
	
		$subjects = Esm::searchSubject($subject_name, $parent_subject, $optional);

		$parent_subject_lists = ['' => 'Select parent'] + ParentSubject::orderBy('id')->lists('name', 'id');
		$subject_type_lists = ['' => 'Select type', 0 => 'Compulsory', 1 => 'Optional'];

		return View::make('setting.subject.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withSubjects($subjects)
					->withParent_subject_lists($parent_subject_lists)
					->withSubject_type_lists($subject_type_lists)
					->withSubject_name($subject_name)
					->withParent_subject($parent_subject)
					->withOptional($optional);		

	}



}

?>