<?php

class NoticeController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.notice.noticeboard');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}


	public function index() {

    $title = 'Easy SchoolMate - Notice Board';
    $breadcrumb = 'notice.index:Notice Board|Dashboard';

    $notices = Notice::orderBy('id')->paginate(Esm::paginate());
    return View::make('notice.noticeBoard.index')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withNotices($notices);
  }


	public function create() {

		$title = 'Easy SchoolMate - Notice Create Form';
    $breadcrumb = 'notice.index:Notice Board|Notice Create Form';

		// Academic Year dropdown list
		$academic_years_list = [];
		$academic_years_list[''] = 'Select academic year';
		$current_year = date('Y');
		$initial_year = $current_year - 1;
		$final_year = $current_year + 1;

		foreach(range($initial_year, $final_year) as $index) :
			$academic_years_list[$index] = $index;
		endforeach;	

		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');
		$department_lists = ['' => 'Select department'];
		$section_lists = ['' => 'Select section'];
		$shift_lists = ['' => 'Select shift'];
		$status_lists = [1 => 'Actice',
										0 => 'Inactice'];
	
		return View::make('notice.noticeBoard.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_years_list($academic_years_list)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withShift_lists($shift_lists)
					->withStatus_lists($status_lists);
	}


	public function store() {

		$data = Input::all();
		$academic_year = Input::get('academic_year');
		$classe_id = Input::get('classe_id');
		$department_id = Input::get('department_id');
		$section_id = Input::get('section_id');
		$shift_id = Input::get('shift_id');
		$notice_title = Input::get('notice_title');
		$notice_description = Input::get('notice_description');
		$start_date = Input::get('start_date');
		$end_date = Input::get('end_date');
		$status = Input::get('status');
		//$attachments = Input::get('attachments');

		// Insert Notices Table
		$notice = new Notice;
		$notice->academic_year = $academic_year;
		$notice->classe_id = $classe_id;
		$notice->department_id = $department_id;
		$notice->section_id = $section_id;
		$notice->shift_id = $shift_id;
		$notice->notice_title = $notice_title;
		$notice->notice_description = $notice_description;
		$notice->status = $status;
		$notice->start_date = $start_date;
		$notice->end_date = $end_date;
		$notice->save();

		// if ($file = Input::hasFile('attachments')) {

		// 	$file = Input::file('attachments') ;
		// 	$extension = $file->getClientOriginalExtension();
    
		// 	if ($extension == 'doc' || $extension == 'pdf' || $extension == 'docx' || $extension == 'jpeg' || $extension == 'jpg' || $extension == 'png' || $extension == 'zip') {
				
	    //   $fileName   = $notice->id.".".$extension;
	    //   $destinationPath = public_path().'/upload/notice';
	    //   $file->move($destinationPath,$fileName);
	    //   $notice->attachments	=  $fileName;
	    //   $notice->save();
		// 	}
		// 	else
		// 	{
		// 		$error_message = 'Invalid File Formate';
		// 		return Redirect::route('notice.create')->withError_message($error_message);
		// 	}
	  	// }

    $id = $notice->id;
		$page = ceil(Notice::count()/Esm::paginate());
		$message = 'You have successfully create a new notice';
		return Redirect::route('notice.index', ['page' => $page])
						->withMessage($message)
						->withId($id);
	}


	public function show($id) {
		# Code.....
	}


	public function edit($id) {

		$notice = Notice::find($id);
		$status_lists = [1 => 'Actice',
										0 => 'Inactice'];

		$title = 'Easy SchoolMate - Edit Notice';
		$breadcrumb = 'notice.index:Index|Edit Notice';
		return View::make('notice.noticeBoard.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withNotice($notice)
					->withStatus_lists($status_lists);
	}


	public function update($id) {

		$data = Input::all();

		// Update Notice
		$notice = Notice::find($id);
		$notice->start_date = Input::get('start_date');
		$notice->end_date = Input::get('end_date');
		$notice->notice_title = Input::get('notice_title');
		$notice->notice_description = Input::get('notice_description');
		$notice->status = Input::get('status');
		$notice->update();

		// if ($file = Input::hasFile('attachments')) {

		// 	$file = Input::file('attachments') ;
		// 	$extension = $file->getClientOriginalExtension();
    
		// 	if ($extension == 'doc' || $extension == 'pdf' || $extension == 'docx' || $extension == 'jpeg' || $extension == 'jpg' || $extension == 'png' || $extension == 'zip') {
				
	    //   $fileName   = $notice->id.".".$extension;
	    //   $destinationPath = public_path().'/upload/notice';
	    //   $file->move($destinationPath,$fileName);
	    //   $notice->attachments	=  $fileName;
	    //   $notice->update();
		// 	}
		// 	else
		// 	{
		// 		$error_message = 'Invalid File Formate';
		// 		return Redirect::back()->withError_message($error_message);
		// 	}
	  	// }

		$count = Notice::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());
		$message = 'You have successfully updated the notice';
		return Redirect::route('notice.index', ['page' => $page])
						->withMessage($message)
						->withId($id);
	}


	public function destroy($id) {

		$notice = Notice::find($id);
		$fileName = $notice->attachments;
		$notice->delete();
			
	  $destinationPath = public_path().'/upload/notice/'.$fileName;
	  File::delete($destinationPath);
	  
		$error_message = 'You have deleted the notice';
		return Redirect::back()->withError_message($error_message);	
	}


	public function getFilterload($classe_id) {

    $departments = Department::join('classe_department', 'classe_department.department_id', '=', 'departments.id')
								->where(function($query) use ($classe_id) {

									if(isset($classe_id) && $classe_id != '') :
										$query->whereClasse_id($classe_id);
									endif;

								})->select('departments.*')->orderBy('id')->lists('name', 'id');

    return Response::json(['success' => true, 'departments' => $departments]);

	}


	public function getFilterloadA($classe_id, $department_id) {

    $sections = Section::join('classe_section', 'classe_section.section_id', '=', 'sections.id')
						->where(function($query) use ($classe_id, $department_id) {

							if(isset($classe_id) && $classe_id != '') :
								$query->whereClasse_id($classe_id);
							endif;	

							if(isset($department_id) && $department_id != '') :
								$query->whereDepartment_id($department_id);
							endif;											

		})->select('sections.*')->orderBy('id')->lists('name', 'id');

    $shifts = Shift::join('classe_shift', 'classe_shift.shift_id', '=', 'shifts.id')
					->where(function($query) use ($classe_id, $department_id) {

						if(isset($classe_id) && $classe_id != '') :
							$query->whereClasse_id($classe_id);
						endif;	

						if(isset($department_id) && $department_id != '') :
							$query->whereDepartment_id($department_id);
						endif;											

		})->select('shifts.*')->orderBy('id')->lists('name', 'id');

		$has_optional_subject = Classe::whereId($classe_id)->pluck('has_optional_subject');

		if($has_optional_subject == 1) :

	    $subjects = Subject::join('classe_subject', 'classe_subject.subject_id', '=', 'subjects.id')
									->where(function($query) use ($classe_id, $department_id) {

										if(isset($classe_id) && $classe_id != '') :
											$query->whereClasse_id($classe_id);
										endif;

										if(isset($department_id) && $department_id != '') :
											$query->whereDepartment_id($department_id);
										endif;

			})->whereOptional(1)->select('subjects.*')->orderBy('id')->lists('name', 'id');

		endif;			

		if($has_optional_subject == 0) :
			$subjects = NULL;
		endif;											

		return Response::json(['success' => true, 'sections' => $sections, 'shifts' => $shifts, 'subjects' => $subjects]);

	}


	public function getFilterloadB($academicinfo_id,$classe_id) {

    $departments = Department::join('classe_department', 'classe_department.department_id', '=', 'departments.id')
								->where(function($query) use ($classe_id) {

									if(isset($classe_id) && $classe_id != '') :
										$query->whereClasse_id($classe_id);
									endif;

		})->select('departments.*')->orderBy('id')->lists('name', 'id');

    return Response::json(['success' => true, 'departments' => $departments]);

	}	


	public function getFilterloadC($academicinfo_id,$classe_id,$department_id) {

		$has_optional_subject = Classe::whereId($classe_id)->pluck('has_optional_subject');

		if($has_optional_subject == 1) :

	    $subjects = Subject::join('classe_subject', 'classe_subject.subject_id', '=', 'subjects.id')
									->where(function($query) use ($classe_id, $department_id) {

										if(isset($classe_id) && $classe_id != '') :
											$query->whereClasse_id($classe_id);
										endif;	

										if(isset($department_id) && $department_id != '') :
											$query->whereDepartment_id($department_id);
										endif;										

			})->whereOptional(1)->select('subjects.*')->orderBy('id')->lists('name', 'id');

		endif;			

		if($has_optional_subject == 0) :
			$subjects = NULL;
		endif;		

    $sections = Section::join('classe_section', 'classe_section.section_id', '=', 'sections.id')
								->where(function($query) use ($classe_id, $department_id) {

									if(isset($classe_id) && $classe_id != '') :
										$query->whereClasse_id($classe_id);
									endif;	

									if(isset($department_id) && $department_id != '') :
										$query->whereDepartment_id($department_id);
									endif;											

								})->select('sections.*')->orderBy('id')->lists('name', 'id');

    $shifts = Shift::join('classe_shift', 'classe_shift.shift_id', '=', 'shifts.id')
								->where(function($query) use ($classe_id, $department_id) {

									if(isset($classe_id) && $classe_id != '') :
										$query->whereClasse_id($classe_id);
									endif;	

									if(isset($department_id) && $department_id != '') :
										$query->whereDepartment_id($department_id);
									endif;											

								})->select('shifts.*')->orderBy('id')->lists('name', 'id');								

	  return Response::json(['success' => true, 'sections' => $sections, 'shifts' => $shifts, 'subjects' => $subjects]);		

	}


}

?>