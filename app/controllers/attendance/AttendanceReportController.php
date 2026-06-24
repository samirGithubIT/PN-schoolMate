<?php

class AttendanceReportController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.attendance.dailypresent');
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
	}


	public function index() {

		$title = 'Easy SchoolMate - Student Attendance Report';
		$breadcrumb = 'attendance.report.index:Attendance Report|Dashboard';
		$academic_infos = AcademicInfo::orderBy('id', 'desc')->paginate(Esm::paginate());

		// Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');
		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name', 'id');
		$section_lists = ['' => 'Select section'] + Section::orderBy('id')->lists('name', 'id');
		$shift_lists = ['' => 'Select shift'] + Shift::orderBy('id')->lists('name', 'id');		

		return View::make('attendance.dailyAttendance.report')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_infos($academic_infos)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withShift_lists($shift_lists)
					->withYear_lists($year_lists);
	}


	public function search() {

		$title = 'Easy SchoolMate - Student Attendance Report';
		$breadcrumb = 'attendance.report.index:Attendance Report|Dashboard';

		// Search Admission
		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));
		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$department_id = Esm::filterInput('department_id', Input::get('department_id'));
		$section_id = Esm::filterInput('section_id', Input::get('section_id'));
		$shift_id = Esm::filterInput('shift_id', Input::get('shift_id'));
		$roll = Esm::filterInput('roll', Input::get('roll'));

		$academic_infos = Esm::searchAdmission($academic_year, $classe_id, $department_id, $section_id, $shift_id, $roll);

		// Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');
		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name', 'id');
		$section_lists = ['' => 'Select section'] + Section::orderBy('id')->lists('name', 'id');
		$shift_lists = ['' => 'Select shift'] + Shift::orderBy('id')->lists('name', 'id');

		return View::make('attendance.dailyAttendance.searchReport')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_infos($academic_infos)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withShift_lists($shift_lists)
					->withYear_lists($year_lists)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id)
					->withShift_id($shift_id)
					->withRoll($roll);
	}


	public function show($id) {

		$title = 'Easy SchoolMate - Student Attendance Report';
    $breadcrumb = 'attendance.report.index:Attendance Report|Attendance Report Show';
    
		$academic_info = AcademicInfo::whereStudent_id($id)->first();
    $showreports = Attendance::whereStudent_id($id)->whereAcademic_year($academic_info->academic_year)->groupBy('entry_month')->selectRaw('entry_month,sum(is_present) as TotalPresent,count(*)-sum(is_present) as TotalAbsent,count(*) as TotalDay ')->get();

    return View::make('attendance.dailyAttendance.showReport')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withAcademic_info($academic_info)
          ->withShowreports($showreports);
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