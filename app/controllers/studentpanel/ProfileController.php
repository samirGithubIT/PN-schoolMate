<?php

class ProfileController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);

	}


	public function viewProfile()
	{

		$title = 'Easy SchoolMate - Student Profile';
		$breadcrumb = 'student.profile:Profile Details';
	
		$student_id= Session::get('student_id');

		// return $student_id;

		$academic_info = AcademicInfo::whereStudent_id($student_id)->whereAcademic_year(date('Y'))->orderBy('academic_year', 'DESC')->get();

		return View::make('studentpanel.profile.showProfile')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_info($academic_info);
					
	}

}