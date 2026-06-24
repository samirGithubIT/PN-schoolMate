<?php

class StudentBookController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);

	}


	public function index() {

    $title = 'Easy SchoolMate - Student Panel';
	$breadcrumb = 'Student Board Book';

    	$student_id= Session::get('student_id');
		$curdate = date('y-m-d');
		$academic_info = AcademicInfo::whereStudent_id($student_id)->orderBy('academic_year', 'DESC')->first();
		$books = Book::whereAcademic_year($academic_info->academic_year)->whereClasse_id($academic_info->classe_id)->whereDepartment_id($academic_info->department_id)->whereSection_id($academic_info->section_id)->whereShift_id($academic_info->shift_id)->whereStatus(1)->orderBy('id')->paginate(Esm::paginate());

    return View::make('studentpanel.book.index')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withBooks($books);
  }


  public function show() {

    $title = 'Easy SchoolMate - Student View E-learning';
		$breadcrumb = 'student.E-learning.NoE-learning View';    

    $student_id= Session::get('student_id');
		$academic_info = AcademicInfo::whereStudent_id($student_id)->orderBy('academic_year', 'DESC')->first();
		$videos = Video::whereAcademic_year($academic_info->academic_year)->whereClasse_id($academic_info->classe_id)->whereDepartment_id($academic_info->department_id)->whereSection_id($academic_info->section_id)->whereShift_id($academic_info->shift_id)->whereStatus(1)->orderBy('id')->paginate(Esm::paginate());

    return View::make('studentpanel.elearning.index')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withVideos($videos);
  }


//   public function getDownload($id) {

// 		$notice = Notice::find($id);
// 		$destinationPath = public_path().'/upload/notice/'.$notice->attachments;
// 		return Response::download($destinationPath);
// 	}

}