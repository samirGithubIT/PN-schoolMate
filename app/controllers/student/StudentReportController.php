<?php

class StudentReportController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.student.admission');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}

	public function index() {

		$title = 'Easy SchoolMate - Students Report';
		$breadcrumb = 'student.report.index:Report|Dashboard';
		$academic_infos = AcademicInfo::orderBy('id', 'desc')->paginate(Esm::paginate());

		//Search Form List
		$year_lists = ['' => 'Select Year','2018'=>'2018'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');		
		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name', 'id');	
		$section_lists = ['' => 'Select section'] + Section::orderBy('id')->lists('name', 'id');
		$shift_lists = ['' => 'Select shift'] + Shift::orderBy('id')->lists('name', 'id');		

		return View::make('student.report.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_infos($academic_infos)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withShift_lists($shift_lists)
					->withYear_lists($year_lists);

	}

	public function create() {

		//
	}

	public function store() {

		//
	}

	public function show($id) {

	}

	public function edit($id) {

		//
	}

	public function update($id) {

		//
	}

	public function destroy($id) {

		//
	}



	public function search() {

		$title = 'Easy SchoolMate - Search Report';
		$breadcrumb = 'student.report.index:Report|Dashboard';

		// Search Session
		if($_POST)
		{
			Session::set('report_search_academic_year',Esm::filterInput('academic_year',Input::get('academic_year')));
			Session::set('report_search_classe_id',Esm::filterInput('classe_id',Input::get('classe_id')));
			Session::set('report_search_department_id',Esm::filterInput('department_id',Input::get('department_id')));
			Session::set('report_search_section_id',Esm::filterInput('section_id',Input::get('section_id')));
			Session::set('report_search_shift_id',Esm::filterInput('shift_id',Input::get('shift_id')));
			Session::set('report_search_roll',Esm::filterInput('roll',Input::get('roll')));
		}
		
		//Search Admission
		$academic_year = Session::get('report_search_academic_year');
		$classe_id = Session::get('report_search_classe_id');
		$department_id = Session::get('report_search_department_id');
		$section_id = Session::get('report_search_section_id');
		$shift_id = Session::get('report_search_shift_id');
		$roll = Session::get('report_search_roll');

		$academic_infos = Esm::searchAdmission($academic_year, $classe_id, $department_id, $section_id, $shift_id, $roll);

		//Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');		
		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name', 'id');
		$section_lists = ['' => 'Select section'] + Section::orderBy('id')->lists('name', 'id');
		$shift_lists = ['' => 'Select shift'] + Shift::orderBy('id')->lists('name', 'id');		

		return View::make('student.report.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_infos($academic_infos)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withShift_lists($shift_lists)
					->withYear_lists($year_lists);
	}	



	public function getCsv() {

		//
	}


	public function postCsv() {

		//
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



	// public function csvDefault() {

	// 	$file_path = public_path() . '/csv/default.csv';
	// 	return Response::download($file_path);		

	// }

	// public function csvFourth() {

	// 	$file_path = public_path() . '/csv/admission-fourth-subject.csv';
	// 	return Response::download($file_path);		

	// }
	


	public function createReport()
	{
		return View::make('student.report.generateReport');
	}
	

	public function generateReport() {

		$name = Input::get('name');
		$roll1 = Input::get('roll');
		$academic_year = Input::get('academic_year');
		$class = Input::get('class');
		$dept = Input::get('dept');
		$section = Input::get('section');
		$shifts = Input::get('shifts');
		$date_of_birth = Input::get('date_of_birth');
		$religion = Input::get('religion');
		$mobile = Input::get('mobile');
		$father_name = Input::get('father_name');
		$mother_name = Input::get('mother_name');
		$guardian_name = Input::get('guardian_name');
		$father_occupation = Input::get('father_occupation');
		$mother_occupation = Input::get('mother_occupation');
		$guardian_occupation = Input::get('guardian_occupation');
		$father_mobile = Input::get('father_mobile');
		$guardian_mobile = Input::get('guardian_mobile');
		$guardian_email = Input::get('guardian_email');
		$relation = Input::get('relation');
		$guardian_income = Input::get('guardian_income');
		$address = Input::get('address');

		$chooseField=[];
		$reportsArray=array();
		if(!empty($name))
		{
			$reportsArray[0][0]=$name;
			$chooseField[]='students.name as Students';
		}
	    if(!empty($roll1))
	    {
			$reportsArray[0][1]=$roll1;
		    $chooseField[]='academic_infos.roll';
		}
	    if(!empty($academic_year))
	    {
			$reportsArray[0][2]=$academic_year;
			$chooseField[]='academic_infos.academic_year';
	    }
	    if(!empty($class))
	    {
			$reportsArray[0][3]=$class;
			$chooseField[]='classes.name as class';
	    }
	    if(!empty($dept))
	    {
			$reportsArray[0][4]=$dept;
			$chooseField[]='departments.name as dept';
	    }
	    if(!empty($section))
	    {
			$reportsArray[0][5]=$section;
			$chooseField[]='sections.name as section';
	    }
	    if(!empty($shifts))
	    {
			$reportsArray[0][6]=$shifts;
			$chooseField[]='shifts.name as shifts';
	    }
	    if(!empty($date_of_birth))
	    {
			$reportsArray[0][7]=$date_of_birth;
			$chooseField[]='students.date_of_birth';
	    }
	    if(!empty($religion))
	    {
			$reportsArray[0][8]=$religion;
			$chooseField[]='students.religion';
	    }
	    if(!empty($mobile))
	    {
			$reportsArray[0][9]=$mobile;
			$chooseField[]='students.mobile';
	    }
	    if(!empty($father_name))
	    {
			$reportsArray[0][10]=$father_name;
			$chooseField[]='guardians.father_name';
	    }
	    if(!empty($mother_name))
	    {
			$reportsArray[0][11]=$mother_name;
			$chooseField[]='guardians.mother_name';
	    }
	    if(!empty($guardian_name))
	    {
			$reportsArray[0][12]=$guardian_name;
			$chooseField[]='guardians.guardian_name';
	    }
	    if(!empty($father_occupation))
	    {
			$reportsArray[0][13]=$father_occupation;
			$chooseField[]='guardians.father_occupation';
	    }
	    if(!empty($mother_occupation))
	    {
			$reportsArray[0][14]=$mother_occupation;
			$chooseField[]='guardians.mother_occupation';
	    }
	    if(!empty($guardian_occupation))
	    {
			$reportsArray[0][15]=$guardian_occupation;
			$chooseField[]='guardians.guardian_occupation';
	    }
	    if(!empty($father_mobile))
	    {
			$reportsArray[0][16]=$father_mobile;
			$chooseField[]='guardians.father_mobile';
	    }
	    if(!empty($guardian_mobile))
	    {
			$reportsArray[0][17]=$guardian_mobile;
			$chooseField[]='guardians.guardian_mobile';
	    }
	    if(!empty($guardian_email))
	    {
			$reportsArray[0][18]=$guardian_email;
			$chooseField[]='guardians.guardian_email';
	    }
	    if(!empty($relation))
	    {
			$reportsArray[0][19]=$relation;
			$chooseField[]='guardians.guardian_income';
		}
		if(!empty($guardian_income))
		{
			$reportsArray[0][20]=$guardian_income;
			$chooseField[]='guardians.relation';
		}
		if(!empty($address))
		{
			$reportsArray[0][21]=$address;
			$chooseField[]=DB::raw('CONCAT(IFNULL(village,"")," ",IFNULL(post_office,"")," ",IFNULL(postal_code,"")," ",IFNULL(thana,"")," ",IFNULL(district,"")," ",IFNULL(division,"")," ",IFNULL(country,"")) as address');
		}


		$academic_year = Session::get('report_search_academic_year');
		$classe_id = Session::get('report_search_classe_id');
		$department_id = Session::get('report_search_department_id');
		$section_id = Session::get('report_search_section_id');
		$shift_id = Session::get('report_search_shift_id');
		$roll = Session::get('report_search_roll');


      	$reports = AcademicInfo::join('students', 'students.id', '=', 'academic_infos.student_id')
				    			->join('classes', 'classes.id', '=', 'academic_infos.classe_id')
				    			->join('departments','departments.id','=', 'academic_infos.department_id')
				    			->join('sections', 'sections.id', '=', 'academic_infos.section_id')
				    			->join('shifts', 'shifts.id', '=', 'academic_infos.shift_id')
				    			->leftjoin('guardians','guardians.student_id','=','academic_infos.student_id')
				    			->leftJoin('address_infos','address_infos.student_id','=','academic_infos.student_id')
					            ->select($chooseField)
						        ->where(function($query) use ($academic_year, $classe_id, $department_id, $section_id, $shift_id, $roll) {

									if(isset($academic_year) && $academic_year != '') :
										$query->whereAcademic_year($academic_year);
									endif;	

									if(isset($classe_id) && $classe_id != '') :
										$query->whereClasse_id($classe_id);
									endif;		

									if(isset($department_id) && $department_id != '') :
										$query->whereDepartment_id($department_id);
									endif;	

									if(isset($section_id) && $section_id != '') :
										$query->whereSection_id($section_id);
									endif;	

									if(isset($shift_id) && $shift_id != '') :
										$query->whereShift_id($shift_id);
									endif;	

									if(isset($roll) && $roll != '') :
										$query->whereRoll($roll);
									endif;	

								})
							    ->orderBy('roll', 'asc')   
						        ->get(); 


	    // Convert each member of the returned collection into an array,
	    // and append it to the reports array.
	    foreach ($reports as $report) {
	    	$reportsArray[] = $report->toArray();
	    }

	    // Generate and return the spreadsheet
	    Excel::create('reports', function($excel) use ($reportsArray) {

	        // Build the spreadsheet, passing in the reports array
	        $excel->sheet('Sheet1', function($sheet) use ($reportsArray) {
	            $sheet->fromArray($reportsArray, null, 'A1', false, false);
	        });

	    })->download('xlsx');
	}
}

?>