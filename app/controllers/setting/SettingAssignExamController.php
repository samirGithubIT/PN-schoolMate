<?php

class SettingAssignExamController extends BaseController {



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

		$title = 'Easy SchoolMate - Exam Assign';
		$breadcrumb = 'setting.assign_exam.index:Class Exam|Dashboard';
		$classes = Classe::orderBy('id')->paginate(Esm::paginate());

		return View::make('setting.assign_exam.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes);

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Assign Exam';
		$breadcrumb = 'setting.assign_exam.index:Class Exam|Assign Class Exam';
		$exams = Exam::orderBy('id')->get();

		return View::make('setting.assign_exam.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withExams($exams)
					->withClass_id($id);

	}



	public function update($id) {

		if($id !== Input::get('class_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		//Delete & Insert = Update ClasseExam
		ClasseExam::whereClasse_id($id)->delete();

		$exams_id = [];
		$exams = Exam::get();
		if($exams->count() > 0) :
			foreach($exams as $exam) :
				$exam_id = $exam->id;

				if(Input::get('exam-' . $exam_id) == $exam_id) :
					$exams_id[] = $exam_id;
				endif;	
			endforeach;

			if(count($exams_id) > 0) :
				foreach($exams_id as $exam_id) :
					$data_array = ['classe_id' => $id, 'exam_id' => $exam_id];
					ClasseExam::create($data_array);
				endforeach;	
			endif;	
		endif;

		$count = Classe::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());			

		$message = 'You have successfully updated the class exam';		
		return Redirect::route('setting.assign_exam.index', ['page' => $page])
						->withMessage($message)
						->withId($id);		

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$class_name = Classe::whereId($id)->pluck('name');

		ClasseExam::whereClasse_id($id)->delete();

		$error_message = 'You have unassigned all exam from class ' . $class_name;
		return Redirect::back()->withError_message($error_message);		

	}



}

?>