<?php

class SettingGradeSystemController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.setting.letter_grade_setup');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);	

	}



	public function index() {

		$title = 'Easy SchoolMate - Grade System';
		$breadcrumb = 'setting.grade_system.index:Grade System|Dashboard';
		$grade_systems = GradeSystem::orderBy('id')->get();

		return View::make('setting.grade_system.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withGrade_systems($grade_systems);	

	}



	public function create() {

		$title = 'Easy SchoolMate - Add Grade System';
		$breadcrumb = 'setting.grade_system.index:Grade System|Add Grade System';

		return View::make('setting.grade_system.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);

	}



	public function store() {

		$data = Input::all();

		$validation = GradeSystem::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		//Insert Grade System
		$grade_system = new GradeSystem;
		$grade_system->name = Input::get('name');
		$grade_system->save();

		$id = $grade_system->id;

		$message = 'You have successfully created a new grade system';
		return Redirect::route('setting.grade_system.index')
						->withMessage($message)
						->withId($id);

	}



	public function show($id) {

	}



	public function assignScale($id) {

		$title = 'Easy SchoolMate - Add Grade Scale';
		$breadcrumb = 'setting.grade_system.index:Grade System|Add Grade Scale';
		$grade_system = GradeSystem::find($id);

		return View::make('setting.grade_system.create_scale')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withGrade_system($grade_system);

	}



	public function assignScaleStore($id) {

		if($id !== Input::get('gradesystem_id')) :
			$error_message = 'Something went wrong! Please try again';			
			return Redirect::back()->withError_message($error_message);
		endif;			

		$data = Input::all();
		$validation = GradeScale::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		//Number & GPA Range Checker
		$grade_number = Input::get('grade_number');
		$range_low = Input::get('range_low');
		$range_high = Input::get('range_high');

		$point = Input::get('point');
		$gpa_low = Input::get('gpa_low');
		$gpa_high = Input::get('gpa_high');

		$existing_grade_scales = GradeScale::whereGradesystem_id($id)->get();

		foreach($existing_grade_scales as $existing_grade_scale) :

			$existing_range_low = $existing_grade_scale->range_low;
			$existing_range_high = $existing_grade_scale->range_high;

			$existing_gpa_low = $existing_grade_scale->gpa_low;
			$existing_gpa_high = $existing_grade_scale->gpa_high;			

			if($grade_number >= $existing_range_low && $grade_number <= $existing_range_high) :
				$error_message = 'Grade number conflicts with another existing scale of the grading system';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;	

			if($range_low >= $existing_range_low && $range_low <= $existing_range_high) :
				$error_message = 'Range low conflicts with another existing scale of the grading system';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;		

			if($range_high >= $existing_range_low && $range_high <= $existing_range_high) :
				$error_message = 'Range high conflicts with another existing scale of the grading system';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;	

			if($point >= $existing_gpa_low && $point <= $existing_gpa_high) :
				$error_message = 'Point conflicts with another existing scale of the grading system';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;		

			if($gpa_low >= $existing_gpa_low && $gpa_low <= $existing_gpa_high) :
				$error_message = 'GPA low with another existing scale of the grading system';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;		

			if($gpa_high >= $existing_gpa_low && $gpa_high <= $existing_gpa_high) :
				$error_message = 'GPA high with another existing scale of the grading system';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;							

		endforeach;	

		//Insert Grade Scale
		$grade_scale = new GradeScale;
		$grade_scale->gradesystem_id = Input::get('gradesystem_id');
		$grade_scale->letter_grade = Input::get('letter_grade');
		$grade_scale->grade_number = Input::get('grade_number');
		$grade_scale->point = Input::get('point');
		$grade_scale->range_low = Input::get('range_low');
		$grade_scale->range_high = Input::get('range_high');
		$grade_scale->gpa_low = Input::get('gpa_low');
		$grade_scale->gpa_high = Input::get('gpa_high');
		$grade_scale->save();

		$message = 'You have successfully created a new grade scale';
		return Redirect::route('setting.grade_system.index')
						->withMessage($message)
						->withId($id);

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Grade System';
		$breadcrumb = 'setting.grade_system.index:Grade System|Edit Grade System';
		$grade_system = GradeSystem::find($id);

		return View::make('setting.grade_system.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withGrade_system($grade_system);

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';			
			return Redirect::back()->withError_message($error_message);
		endif;	

		$data = Input::all();
		$validation = GradeSystem::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		//Update GradeSystem
		$grade_system = GradeSystem::find($id);
		$grade_system->name = Input::get('name');
		$grade_system->update();

		$message = 'You have successfully updated the grade system';
		return Redirect::route('setting.grade_system.index')
						->withMessage($message)
						->withId($id);


	}



	public function status($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$status = Input::get('status');

		if($status != 1 && $status != 0) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		if($status == 1) :
			//has grade scale checker
			$total_grade_scale = GradeScale::whereGradesystem_id($id)->count();

			if($total_grade_scale == 0) :
				$error_message = 'This grade system has not any scale set up. Please set up grade scale before activated it.';
				return Redirect::back()->withError_message($error_message);
			endif;	

			$grade_systems = GradeSystem::all();

			foreach($grade_systems as $grade_system) :
				$grade_system_id = $grade_system->id;
				$grade_system = GradeSystem::find($grade_system_id);
				$grade_system->status = 0;
				$grade_system->update();
			endforeach;	
		endif;			
		
		$grade_system = GradeSystem::find($id);
		$grade_system->status = $status;
		$grade_system->update();

		if($status == 1) :
			$message = 'You have activated the grade system';
			return Redirect::back()->withMessage($message)->withId($id);
		else :
			$error_message = 'You have deactivated the grade system';
			return Redirect::back()->withError_message($error_message)->withId($id);		
		endif;			

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$grade_system = GradeSystem::find($id);
		$grade_system->delete();

		GradeScale::whereGradesystem_id($id)->delete();

		$error_message = 'You have deleted the grade system';
		return Redirect::back()->withError_message($error_message);			

	}



	public function destroyScale($scale_id) {

		if($scale_id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$grade_scale = GradeScale::find($scale_id);
		$grade_scale->delete();

		$error_message = 'You have deleted the grade scale';
		return Redirect::back()->withError_message($error_message);

	}



}