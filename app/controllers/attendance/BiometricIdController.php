<?php

class BiometricIdController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.attendance.biometric');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);
	}


	public function index() {

    $title = 'Easy SchoolMate - Biometric ID';
    $breadcrumb = 'attendance.biometric.index:Biometric|Dashboard';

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
	
		return View::make('attendance.biometric.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_years_list($academic_years_list)
					->withClass_lists($class_lists);
  }


	public function create() {
		# code...
	}


	public function biometricId() {

		if(isset($_POST['classe_id'])) :
			$data = Input::all();
		endif;

		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));

		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$class_name = Classe::whereId($classe_id)->pluck('name');

		if((Session::get('academic_year') == '') || (Session::get('classe_id') == '') ) :
		endif;

		$academic_infos = AcademicInfo::whereClasse_id($classe_id)
										->select('academic_infos.student_id','biometrics.mobileno','biometrics.biometrics_id','academic_infos.roll')
										->leftjoin('biometrics','biometrics.student_id','=','academic_infos.student_id')
										->whereAcademic_year($academic_year)
										->get();

		$title = 'Easy SchoolMate - Biometric Info Entry Form';
    $breadcrumb = 'attendance.biometric.index:Biometric|Dashboard';

    return View::make('attendance.biometric.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withAcademic_infos($academic_infos);
	}


	public function store() {

		$data = Input::all();
		$academic_year = Input::get('academic_year');
		$classe_id = Input::get('classe_id');
		$biometrics_id = Input::get('biometrics_id');
		$mobileno = Input::get('mobileno');

		$academic_infos = AcademicInfo::whereClasse_id($classe_id)
										->whereAcademic_year($academic_year)
										->get();

		foreach ($academic_infos as $key => $value) {
	 		$this_attendance = Biometric::whereStudent_id($value->student_id);
			$this_attendance->delete();

			$bioId = 0;
			$mobno = '';
			if(!empty(Input::get('biometrics_id-'.$value->student_id)))	{
					$bioId=Input::get('biometrics_id-'.$value->student_id);
			}
			if(!empty(Input::get('mobileno-'.$value->student_id)))
			{
					$mobno=Input::get('mobileno-'.$value->student_id);
			}
			// Insert Biometric Table
			$biometric = new Biometric;
			$biometric->student_id = $value->student_id;
			$biometric->biometrics_id = $bioId; 
			$biometric->mobileno = $mobno;
			$biometric->save();
		}

		$message = 'You have successfully insert Biometric information';
		return Redirect::route('attendance.biometric.index')
						->withMessage($message);
	}


	public function show($id) {

	}


	public function edit($id) {

		# Code.....
	}


	public function update($id) {

		# Code.....
	}



	public function destroy($id) {

		# Code.....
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