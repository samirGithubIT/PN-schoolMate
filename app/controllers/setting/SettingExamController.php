<?php

class SettingExamController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.setting.exam_setup');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);		

	}



	public function index() {

		$title = 'Easy SchoolMate - Exam List';
		$breadcrumb = 'setting.exam.index:Exam List|Dashboard';
		$exams = Exam::orderBy('id')->paginate(Esm::paginate());

		return View::make('setting.exam.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withExams($exams);

	}



	public function create() {

		$title = 'Easy SchoolMate - Add Exam';
		$breadcrumb = 'setting.exam.index:Exam List|Add Exam';

		return View::make('setting.exam.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);		

	}



	public function store() {

		$data = Input::all();

		$validation = Exam::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		//Insert Exam
		$exam = new Exam;
		$exam->name = Input::get('name');
		$exam->save();

		//Page
		$page = ceil(Exam::count()/Esm::paginate());
		$id = $exam->id;

		$message = 'You have successfully created a new exam';
		return Redirect::route('setting.exam.index', ['page' => $page])
						->withMessage($message)
						->withId($id);		

	}



	public function show($id) {

		$exist = Exam::whereId($id)->count();

		if($exist == 0) :
			$error_message = 'There is no exam with this id';
			return Redirect::route('setting.exam.index')->withError_message($error_message);
		endif;	

		$exam = Exam::find($id);

		$title = 'Easy SchoolMate - Exam - ' . $exam->name;
		$breadcrumb = 'setting.exam.index:Exam List|Exam - ' . $exam->name;

		return View::make('setting.exam.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withExam($exam);		

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Exam';
		$breadcrumb = 'setting.exam.index:Exam|Edit Exam';
		$exam = Exam::find($id);

		return View::make('setting.exam.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withExam($exam);

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';			
			return Redirect::back()->withError_message($error_message);
		endif;	

		$data = Input::all();
		$validation = Exam::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		//Update Exam
		$exam = Exam::find($id);
		$exam->name = Input::get('name');
		$exam->update();

		//Page
		$count = Exam::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the exam';
		return Redirect::route('setting.exam.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$exam = Exam::find($id);
		$exam->delete();

		ClasseExam::whereExam_id($id)->delete();

		$error_message = 'You have deleted the exam';
		return Redirect::back()->withError_message($error_message);	

	}



}