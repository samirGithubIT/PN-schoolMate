<?php

class SettingPublishResultController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.setting.publish_result');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}



	public function index() {

		$title = 'Easy SchoolMate - Publish Result';
		$breadcrumb = 'setting.publish_result.index:Publish Result|Dashboard';
		$classes = Classe::orderBy('id')->get();
		$current_year = date('Y');

		//Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');

		return View::make('setting.publish_result.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes)
					->withCurrent_year($current_year)
					->withYear_lists($year_lists);

	}



	public function edit($academic_year, $classe_id, $exam_id) {

		$title = 'Easy SchoolMate - Publish Result Form';
		$breadcrumb = 'setting.publish_result.index:Publish Result|Publish Result Form';
		$publish_result = PublishResult::whereAcademic_year($academic_year)->whereClasse_id($classe_id)->whereExam_id($exam_id)->first();
		if(isset($publish_result)) :
			$publish_date = $publish_result->publish_date;
			$close_date = $publish_result->close_date;		
		else :
			$publish_date = NULL;
			$close_date = NULL;
		endif;	

		return View::make('setting.publish_result.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withExam_id($exam_id)
					->withPublish_date($publish_date)
					->withClose_date($close_date);

	}



	public function update($academic_year, $classe_id, $exam_id) {

		if($academic_year !== Input::get('academic_year')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		if($classe_id !== Input::get('classe_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	
		
		if($exam_id !== Input::get('exam_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$data = Input::all();
		$validation = PublishResult::validate($data);	
		
		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$publish_date = Input::get('publish_date');
		$close_date = Input::get('close_date');

		if($publish_date > $close_date) :
			$error_message = 'Closing date should not before than publishing date';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		$has_publish_result = PublishResult::whereAcademic_year($academic_year)->whereClasse_id($classe_id)->whereExam_id($exam_id)->first();

		if(isset($has_publish_result)) :
			$publish_result = PublishResult::find($has_publish_result->id);
			$publish_result->publish_date = $publish_date;
			$publish_result->close_date = $close_date;
			$publish_result->update();
		else :
			$publish_result = new PublishResult;
			$publish_result->academic_year = $academic_year;
			$publish_result->classe_id = $classe_id;
			$publish_result->exam_id = $exam_id;
			$publish_result->publish_date = $publish_date;
			$publish_result->close_date = $close_date;
			$publish_result->save();
		endif;	

		$current_year = date('Y');						

		if($academic_year == $current_year) :
			$message = 'You have successfully published the exam result';
			return Redirect::route('setting.publish_result.index')
							->withId($classe_id)
							->withExam_id($exam_id)
							->withMessage($message);
		else :
			$message = 'You have successfully published the exam result';
			return Redirect::route('setting.publish_result.getsearch', $academic_year)
							->withId($classe_id)
							->withExam_id($exam_id)
							->withMessage($message);							
		endif;							

	}



	public function destroy($academic_year, $classe_id, $exam_id) {

		if($academic_year !== Input::get('academic_year')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		if($classe_id !== Input::get('classe_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	
		
		if($exam_id !== Input::get('exam_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		PublishResult::whereAcademic_year($academic_year)->whereClasse_id($classe_id)->whereExam_id($exam_id)->delete();

		$error_message = 'You have removed publishing & closing date of the exam result';		
		return Redirect::back()->withError_message($error_message);

	}



	public function postSearch() {

		$academic_year = Input::get('academic_year');

		if($academic_year == '') :
			$error_message = 'Academic year is required';
			return Redirect::back()->withError_message($error_message);
		endif;	

		return Redirect::route('setting.publish_result.getsearch', $academic_year);
		
	}



	public function getSearch($academic_year) {

		$title = 'Easy SchoolMate - Publish Result';
		$breadcrumb = 'setting.publish_result.index:Publish Result|Dashboard';
		$classes = Classe::orderBy('id')->get();
		$current_year = $academic_year;

		//Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');

		return View::make('setting.publish_result.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes)
					->withCurrent_year($current_year)
					->withYear_lists($year_lists);		

	} 



}