<?php

class StudentNoticeController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);

	}


	public function index() {

    $title = 'Easy SchoolMate - Student Notice';
		$breadcrumb = 'student.notice.Notice Board';

    $student_id= Session::get('student_id');
		$curdate = date('y-m-d');
		$academic_info = AcademicInfo::whereStudent_id($student_id)->orderBy('academic_year', 'DESC')->first();
		$notices = Notice::whereAcademic_year($academic_info->academic_year)->whereClasse_id($academic_info->classe_id)->whereDepartment_id($academic_info->department_id)->whereSection_id($academic_info->section_id)->whereShift_id($academic_info->shift_id)->whereStatus(1)->where('start_date','<=',$curdate)->where('end_date','>=',$curdate)->orderBy('id')->paginate(Esm::paginate());

    return View::make('studentpanel.notice.index')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withNotices($notices);
  }


  public function show($id) {

    $title = 'Easy SchoolMate - Student View Notice';
		$breadcrumb = 'student.notice.Notice View';    
    $notice = Notice::find($id);

    return View::make('studentpanel.notice.show')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withNotice($notice);
  }


  public function getDownload($id) {

		$notice = Notice::find($id);
		$destinationPath = public_path().'/upload/notice/'.$notice->attachments;
		return Response::download($destinationPath);
	}

}