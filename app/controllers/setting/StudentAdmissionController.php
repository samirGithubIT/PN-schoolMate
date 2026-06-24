<?php

class StudentAdmissionController extends BaseController {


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
		$title = 'Easy SchoolMate - Admission';
		$breadcrumb = 'student.admission.index:Admission|Dashboard';
		// $academic_infos = AcademicInfo::groupBy('classe_id')->orderBy('roll', 'asc')->paginate(Esm::paginate());
		$academic_infos = AcademicInfo::orderBy('id', 'desc')->paginate(Esm::paginate());

		// Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');		
		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name', 'id');	
		$section_lists = ['' => 'Select section'] + Section::orderBy('id')->lists('name', 'id');
		$shift_lists = ['' => 'Select shift'] + Shift::orderBy('id')->lists('name', 'id');		

		return View::make('student.admission.index')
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

		$title = 'Easy SchoolMate - Admission Form';
		$breadcrumb = 'student.admission.index:Admission|Admission Form';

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
		$fourth_subject_lists = ['' => 'Select fourth subject'];
	
		return View::make('student.admission.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_years_list($academic_years_list)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withShift_lists($shift_lists)
					->withFourth_subject_lists($fourth_subject_lists);
	}



	public function store() {

		$data = Input::all();
		$validation = Student::studentValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withErrors($validation);
		endif;	

		$classe_id = Input::get('classe_id');
		$department_id = Input::get('department_id');
		$section_id = Input::get('section_id');
		$shift_id = Input::get('shift_id');
		$roll = Input::get('roll');
		$academic_year = Input::get('academic_year');

		// Class Exist Checker
		$class_exist = Classe::whereId($classe_id)->count();

		if($class_exist == 0) :
			$error_message = 'Invalid class selection';
			return Redirect::back()->withError_message($error_message);
		endif;	

		// Class Has Department Checker
		$class_has_department = ClasseDepartment::whereClasse_id($classe_id)->whereDepartment_id($department_id)->count();

		if($class_has_department == 0) :
			$error_message = 'The class has not the department';
			return Redirect::back()->withError_message($error_message);
		endif;	

		// Class Has Section Checker
		$class_has_section = ClasseSection::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSection_id($section_id)->count();

		if($class_has_section == 0) :
			$error_message = 'The class has not the section';
			return Redirect::back()->withError_message($error_message);
		endif;		

		// Class Has Shift Checker
		$class_has_shift = ClasseShift::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereShift_id($shift_id)->count();

		if($class_has_shift == 0) :
			$error_message = 'The class has not the shift';
			return Redirect::back()->withError_message($error_message);
		endif;

		// In this Class, Department, Section, Shift, Academic Year has already the roll checker		
		$roll_exist = AcademicInfo::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSection_id($section_id)->whereShift_id($shift_id)->whereAcademic_year($academic_year)->whereRoll($roll)->count();

		if($roll_exist > 0) :
			$error_message = 'This roll has already taken';
			return Redirect::back()->withError_message($error_message);
		endif;	

		// In this Class has optional subject
		$has_optional_subject = Classe::whereId($classe_id)->pluck('has_optional_subject');

		if($has_optional_subject == 1) :

			$subject_id = Input::get('subject_id');

			if($subject_id == '') :
				$error_message = 'Fourth subject field is required';
				return Redirect::back()->withError_message($error_message);
			endif;	

			if(!ctype_digit($subject_id)) :
				$error_message = 'Fourth subject id field must be an integer';
				return Redirect::back()->withError_message($error_message);
			endif;	

			$is_it_optional_subject = Subject::whereId($subject_id)->pluck('optional');

			if($is_it_optional_subject != 1) :
				$error_message = 'The subject can\'t consider as fourth subject';
				return Redirect::back()->withError_message($error_message);
			endif;	

			$is_this_subject_exist = ClasseSubject::whereClasse_id($classe_id)
													->whereDepartment_id($department_id)
													->whereSubject_id($subject_id)
													->count();

			if($is_this_subject_exist == 0) :
				$error_message = 'The subject does not exist in the class & department';
				return Redirect::back()->withError_message($error_message);
			endif;
		endif;

		$school_code = 'test';
	  $school = School::whereId(Session::get('school_id'))->first();
	  if ($school->database == 'easysch2_skhscl') 
	  {

		  // Insert Student Information
	  	$sections= Section::whereId($section_id)->first();
	  	$classes= Classe::whereId($classe_id)->first();

	  	$section_no=$sections->section_no;
	  	$class_no = $classes->class_no;
	  	// For Section RED or GREEN
	  	if ($section_no != "") {
				$student_id = $academic_year.str_pad($class_no,2,"0",STR_PAD_LEFT).str_pad($section_no,2,"0",STR_PAD_LEFT).str_pad($roll,2,"0",STR_PAD_LEFT);
	  	}
	  	// For Section N/A 
	  	else
	  	{
				$student_id = $academic_year.str_pad($class_no,2,"0",STR_PAD_LEFT).str_pad($roll,2,"0",STR_PAD_LEFT);
	  	}
	 
			$student = new Student;
			$student->id = $student_id;
			$student->name = Input::get('name');
			$student->save();
	  }
	  else if ($school->database == 'easysch2_mainam') 
	  {
	  	$yearprefix=substr($academic_year,2,2);
		  // Insert Student Information
	  	$sections= Section::whereId($section_id)->first();
	  	$classes= Classe::whereId($classe_id)->first();
		$class_no = $classes->class_no;
		$section_no=$sections->section_no;	
		if ($section_no != "") {
				$student_id = $yearprefix.str_pad($class_no,2,"0",STR_PAD_LEFT).str_pad($section_no,2,"0",STR_PAD_LEFT).str_pad($roll,2,"0",STR_PAD_LEFT);
	  	}
	  	// For Section N/A 
	  	else
	  	{
				$student_id = $yearprefix.str_pad($class_no,2,"0",STR_PAD_LEFT).str_pad($roll,2,"0",STR_PAD_LEFT);
	  	}
			$student = new Student;
			$student->id = $student_id;
			$student->name = Input::get('name');
			$student->save();
	  }
	  else
	  {
			// Insert Student
			$student = new Student;
			$student->name = Input::get('name');
			$student->save();
			$student_id = $student->id;
		}

		// Insert Academic Info
		$academic_info = new AcademicInfo;
		$academic_info->student_id = $student_id;
		$academic_info->classe_id = Input::get('classe_id');
		$academic_info->department_id = Input::get('department_id');
		$academic_info->section_id = Input::get('section_id');
		$academic_info->shift_id = Input::get('shift_id');
		$academic_info->academic_year = Input::get('academic_year');
		$academic_info->roll = Input::get('roll');
		$academic_info->save();

		if($has_optional_subject == 1) :

			// Insert Fourth Subject
			$fourth_subject = new FourthSubject;
			$fourth_subject->academicinfo_id = $academic_info->id;
			$fourth_subject->subject_id = $subject_id;
			$fourth_subject->save();
		endif;

		$id = $academic_info->id;
		$message = 'You have successfully admit a new student';
		return Redirect::route('student.admission.index')
						->withMessage($message)
						->withId($id);
	}


	public function show($id) {

	}


	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Admission';
		$breadcrumb = 'student.admission.index:Admission|Edit Admission';
		$academic_info = AcademicInfo::find($id);

		$classe_id = $academic_info->classe_id;
		$department_id = $academic_info->department_id;

		// Academic Year dropdown list
		$academic_years_list = [];
		$academic_years_list[''] = 'Select academic year';		
		$current_year = date('Y');
		$initial_year = $current_year - 10;
		$final_year = $current_year + 1;

		foreach(range($initial_year, $final_year) as $index) :
			$academic_years_list[$index] = $index;
		endforeach;

		// Class Lists
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');		

	    $department_lists = ['' => 'Select department'] + 
	    					Department::join('classe_department', 'classe_department.department_id', '=', 'departments.id')
									->where(function($query) use ($classe_id) {

										if(isset($classe_id) && $classe_id != '') :
											$query->whereClasse_id($classe_id);
										endif;	

									})->select('departments.*')->orderBy('id')->lists('name', 'id');

	    $section_lists = ['' => 'Select section'] +
    					Section::join('classe_section', 'classe_section.section_id', '=', 'sections.id')
								->where(function($query) use ($classe_id, $department_id) {

									if(isset($classe_id) && $classe_id != '') :
										$query->whereClasse_id($classe_id);
									endif;	

									if(isset($department_id) && $department_id != '') :
										$query->whereDepartment_id($department_id);
									endif;											

								})->select('sections.*')->orderBy('id')->lists('name', 'id');	

	    $shift_lists = ['' => 'Select shift'] + 
	    				Shift::join('classe_shift', 'classe_shift.shift_id', '=', 'shifts.id')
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
			$optional_subject_lists = ['' => 'Select fourth subject'] + 
										Subject::join('classe_subject', 'classe_subject.subject_id', '=', 'subjects.id')
												->where(function($query) use ($classe_id, $department_id) {
				
													if(isset($classe_id) && $classe_id != '') :
														$query->whereClasse_id($classe_id);
													endif;	

													if(isset($department_id) && $department_id != '') :
														$query->whereDepartment_id($department_id);
													endif;	

												})->whereOptional(1)->select('subjects.*')->lists('name', 'id');	

			$fourth_subject_id = FourthSubject::whereAcademicinfo_id($id)->pluck('subject_id');		
		endif;	

		if($has_optional_subject == 0) :		
			$optional_subject_lists = ['' => 'Select fourth subject'];	

			$fourth_subject_id = NULL;		
		endif;		

		return View::make('student.admission.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_info($academic_info)
					->withAcademic_years_list($academic_years_list)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withShift_lists($shift_lists)
					->withHas_optional_subject($has_optional_subject)
					->withOptional_subject_lists($optional_subject_lists)
					->withFourth_subject_id($fourth_subject_id);
	}

	// Set Student Password
	public function setPassword($id)
	{
		$title = 'Easy SchoolMate - Set Student Password';
		$breadcrumb = 'student.admission.index:Admission|Set Password';
		$academic_info = AcademicInfo::find($id);

		return View::make('student.admission.create-password')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_info($academic_info);
	}
	
	
	public function updatePassword()
	{
	
		// Insert User
		// $school = School::whereId(Session::get('school_id'))->first();
		
		// Insert User
		$pheadamount = User::whereName(Input::get('student_id'))->delete();
		$user = new User;
		$user->name = Input::get('student_id');		
		$user->school_id =Session::get('school_id');
		$user->type = 3;
		$user->password = Hash::make(Input::get('password'));
		$user->save();

		// $id = $user->id;
		// $page = ceil(User::whereType(2)->count()/Esm::paginate());

		$message = 'You have successfully created a new user';
		return Redirect::route('student.admission.index')
						->withMessage($message);
						// ->withId($id);
	}


	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$data = Input::all();
		$validation = Student::studentUpdateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$student_id = AcademicInfo::whereId($id)->pluck('student_id');

		$classe_id = Input::get('classe_id');
		$department_id = Input::get('department_id');
		$section_id = Input::get('section_id');
		$shift_id = Input::get('shift_id');
		$roll = Input::get('roll');
		$academic_year = Input::get('academic_year');

		// Class Exist Checker
		$class_exist = Classe::whereId($classe_id)->count();

		if($class_exist == 0) :
			$error_message = 'Invalid class selection';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		// Class Has Department Checker
		$class_has_department = ClasseDepartment::whereClasse_id($classe_id)->whereDepartment_id($department_id)->count();

		if($class_has_department == 0) :
			$error_message = 'The class has not the department';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		// Class Has Section Checker
		$class_has_section = ClasseSection::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSection_id($section_id)->count();

		if($class_has_section == 0) :
			$error_message = 'The class has not the section';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;		

		// Class Has Shift Checker
		$class_has_shift = ClasseShift::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereShift_id($shift_id)->count();

		if($class_has_shift == 0) :
			$error_message = 'The class has not the shift';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;				

		// In this Class, Department, Section, Shift, Academic Year has already the roll checker		
		$roll_exist = AcademicInfo::where('id', '!=', $id)->whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSection_id($section_id)->whereShift_id($shift_id)->whereAcademic_year($academic_year)->whereRoll($roll)->count();

		if($roll_exist > 0) :
			$error_message = 'This roll has already taken';
			return Redirect::back()->withInput()->withError_message($error_message);			
		endif;		

		// In this Class has optional subject
		$has_optional_subject = Classe::whereId($classe_id)->pluck('has_optional_subject');

		if($has_optional_subject == 1) :

			$subject_id = Input::get('subject_id');

			if($subject_id == '') :
				$error_message = 'Fourth subject field is required';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;	

			if(!ctype_digit($subject_id)) :
				$error_message = 'Fourth subject id field must be an integer';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;	

			$is_it_optional_subject = Subject::whereId($subject_id)->pluck('optional');

			if($is_it_optional_subject != 1) :
				$error_message = 'The subject can not consider as fourth subject';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;	

			$is_this_subject_exist = ClasseSubject::whereClasse_id($classe_id)
													->whereDepartment_id($department_id)
													->whereSubject_id($subject_id)
													->count();

			if($is_this_subject_exist == 0) :
				$error_message = 'The subject does not exist in the class & department';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;

		endif;

		// Update Student
		$student = Student::find($student_id);
		$student->name = Input::get('name');
		$student->update();

		// Insert Academic Info
		$academic_info = AcademicInfo::find($id);
		$academic_info->classe_id = Input::get('classe_id');
		$academic_info->department_id = Input::get('department_id');
		$academic_info->section_id = Input::get('section_id');
		$academic_info->shift_id = Input::get('shift_id');
		$academic_info->academic_year = Input::get('academic_year');
		$academic_info->roll = Input::get('roll');
		$academic_info->save();		

		// Delete + Insert = Update Fourth Subject
		FourthSubject::whereAcademicinfo_id($id)->delete();

		if($has_optional_subject == 1) :
			$fourth_subject = new FourthSubject;
			$fourth_subject->academicinfo_id = $id;
			$fourth_subject->subject_id = $subject_id;
			$fourth_subject->save();
		endif;

		$count = AcademicInfo::where('id', '>=', $id)->count();
		$page = ceil($count/Esm::paginate());
		$message = 'You have successfully updated the admission info';		
		return Redirect::route('student.admission.index', ['page' => $page])
						->withMessage($message)
						->withId($id);
	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	
		
		$student_id = AcademicInfo::whereId($id)->pluck('student_id');

		$academic_info = AcademicInfo::find($id);
		$academic_info->delete();

		$rest_records = AcademicInfo::whereStudent_id($student_id)->count();

		Mark::whereAcademicinfo_id($id)->delete();

		if($rest_records == 0) :
			$student = 	Student::find($student_id);
			$student->delete();

			Guardian::whereStudent_id($student_id)->delete();
			AddressInfo::whereStudent_id($student_id)->delete();
			MedicalInfo::whereStudent_id($student_id)->delete();			
		endif;			

		$error_message = 'You have deleted the admission';
		return Redirect::back()->withError_message($error_message);

	}



	public function search() {

		$title = 'Easy SchoolMate - Admission';
		$breadcrumb = 'student.admission.index:Admission|Dashboard';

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

		return View::make('student.admission.search')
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



	public function getCsv() {

		$title = 'Easy SchoolMate - Admission Form - CSV';
		$breadcrumb = 'student.admission.index:Admission|Admission Form - CSV';

		// Academic Year dropdown list
		$academic_years_list = [];
		$academic_years_list[''] = 'Select academic year';		
		$current_year = date('Y');
		$initial_year = $current_year - 1;
		$final_year = $current_year + 1;

		foreach(range($initial_year, $final_year) as $index) :
			$academic_years_list[$index] = $index;
		endforeach;	

		// Class Lists
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');		
		$department_lists = ['' => 'Select department'];
		$section_lists = ['' => 'Select section'];
		$shift_lists = ['' => 'Select shift'];

		return View::make('student.admission.create-csv')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_years_list($academic_years_list)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withShift_lists($shift_lists);
	}



	public function postCsv() {

		$data = Input::all();
		$validation = AcademicInfo::csvValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withErrors($validation);
		endif;	

		if(Input::hasFile('csv_file')) :

			$file = Input::file('csv_file');
			$extension = $file->getClientOriginalExtension();

			if(strtolower($extension) == 'csv') :

				$classe_id = Input::get('classe_id');
				$department_id = Input::get('department_id');
				$section_id = Input::get('section_id');
				$shift_id = Input::get('shift_id');
				$academic_year = Input::get('academic_year');

				// Class Exist Checker
				$class_exist = Classe::whereId($classe_id)->count();

				if($class_exist == 0) :
					$error_message = 'Invalid class selection';
					return Redirect::back()->withError_message($error_message);
				endif;	

				// Class Has Department Checker
				$class_has_department = ClasseDepartment::whereClasse_id($classe_id)->whereDepartment_id($department_id)->count();

				if($class_has_department == 0) :
					$error_message = 'The class has not the department';
					return Redirect::back()->withError_message($error_message);
				endif;	

				// Class Has Section Checker
				$class_has_section = ClasseSection::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSection_id($section_id)->count();

				if($class_has_section == 0) :
					$error_message = 'The class has not the section';
					return Redirect::back()->withError_message($error_message);
				endif;		

				// Class Has Shift Checker
				$class_has_shift = ClasseShift::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereShift_id($shift_id)->count();

				if($class_has_shift == 0) :
					$error_message = 'The class has not the shift';
					return Redirect::back()->withError_message($error_message);
				endif;

				$csv_format = 9;

				// In this Class has optional subject
				$has_optional_subject = Classe::whereId($classe_id)->pluck('has_optional_subject');

				if($has_optional_subject == 1) :
					$csv_format = 10;
				endif;

				ini_set("auto_detect_line_endings", true);

				$tmp_file = $file->getRealPath();

				$handle = fopen($tmp_file, 'r');

				$csv_rolls = [];

				$row = 1;
				// Check CSV File When Class Has No Optional Subject
				if($has_optional_subject == 0) :

					while(($fileop = fgetcsv($handle, 1000,",")) !== FALSE ) :
						if($row != 1) :
							if(count($fileop) == $csv_format) :	

								if($fileop[0] && $fileop[1]) :

									$roll = $fileop[0];
									$name = $fileop[1];

									// Roll Checker
									if(!ctype_digit($roll)) :
										$error_message = 'The roll no must be an integer. Problem find out in row no ' . $row;
										return Redirect::back()->withError_message($error_message);
									endif;

									if(in_array($roll, $csv_rolls)) :
										$error_message = 'The roll no is repeated. Problem find out in row no ' . $row;
										return Redirect::back()->withError_message($error_message);
									endif;	

									$roll_exist = AcademicInfo::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSection_id($section_id)->whereShift_id($shift_id)->whereAcademic_year($academic_year)->whereRoll($roll)->count();

									if($roll_exist > 0) :
										$error_message = 'This roll has already taken. Problem find out in row no ' . $row;
										return Redirect::back()->withError_message($error_message);			
									endif;

									$csv_rolls[] = $roll;
								endif;
				
							else :

								$error_message = 'Invalid CSV data format';
								return Redirect::back()->withError_message($error_message);
							endif;
						endif;	
						$row++;	
					endwhile;
					fclose($handle);					
				endif;	

				// Check CSV File When Class Has Optional Subject
				if($has_optional_subject == 1) :
					while(($fileop = fgetcsv($handle, 1000,",")) !== FALSE ) :
						if($row != 1) :
							if(count($fileop) == $csv_format) :	

								if($fileop[0] && $fileop[1] && $fileop[2]) :

									$roll = $fileop[0];
									$name = $fileop[1];
									$fourth_subject_name = $fileop[2];

									// Roll Checker
									if(!ctype_digit($roll)) :
										$error_message = 'The roll no must be an integer. Problem find out in row no ' . $row;
										return Redirect::back()->withError_message($error_message);
									endif;

									if(in_array($roll, $csv_rolls)) :
										$error_message = 'The roll no is repeated. Problem find out in row no ' . $row;
										return Redirect::back()->withError_message($error_message);
									endif;	

									$roll_exist = AcademicInfo::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSection_id($section_id)->whereShift_id($shift_id)->whereAcademic_year($academic_year)->whereRoll($roll)->count();

									if($roll_exist > 0) :
										$error_message = 'This roll has already taken. Problem find out in row no ' . $row;
										return Redirect::back()->withError_message($error_message);			
									endif;

									$csv_rolls[] = $roll;
						
									// Fourth Subject Checker	
									$subject_has = Subject::whereName($fourth_subject_name)->count();
									if($subject_has == 0) :
										$error_message = 'The fourth subject is not found. Problem find out in row no ' . $row;
										return Redirect::back()->withError_message($error_message);	
									endif;	

									$subject_id = Subject::whereName($fourth_subject_name)->pluck('id');
									$is_it_optional_subject = Subject::whereId($subject_id)->pluck('optional');

									if($is_it_optional_subject != 1) :
										$error_message = 'The subject can not consider as fourth subject. Problem find out in row no ' . $row;
										return Redirect::back()->withError_message($error_message);
									endif;	

									$is_this_subject_exist = ClasseSubject::whereClasse_id($classe_id)
																			->whereDepartment_id($department_id)
																			->whereSubject_id($subject_id)
																			->count();

									if($is_this_subject_exist == 0) :
										$error_message = 'The subject does not exist in the class & department. Problem find out in row no ' . $row;
										return Redirect::back()->withError_message($error_message);
									endif;
								endif;
				
							else :

								$error_message = 'Invalid CSV data format';
								return Redirect::back()->withError_message($error_message);	

							endif;
						endif;	
						$row++;	
					endwhile;
					fclose($handle);					
				endif;	

				$row = 1;

				// Save To Database Class Has No Optional Subject
				if($has_optional_subject == 0) :
					$handle = fopen($tmp_file, 'r');					
					while(($fileop = fgetcsv($handle, 1000,",")) !== FALSE ) :
						if($row != 1) :

							// Define CSV Column
							if($fileop[0] && $fileop[1]) :

								$roll = $fileop[0];
								$name = $fileop[1];
								$genderCSV = $fileop[2];
								$date_of_birth = $fileop[3]; 
								$student_id = $fileop[4];
								$father_name = $fileop[5];
								$mother_name = $fileop[6];
								$guardian_name = $fileop[7];
								$guardian_mobile = $fileop[8];
								
								$gender = 0;
								if ($genderCSV == "Male")	{
									$gender = 1;
								}	elseif ($genderCSV == "Female") {
									$gender = 2;
								}

								$school_code = 'test';
							  $school = School::whereId(Session::get('school_id'))->first();
							  if ($school->database == 'easysch2_skhscl') {

								  // Insert Student Information
							  	$sections = Section::whereId($section_id)->first();
							  	$classes = Classe::whereId($classe_id)->first();

							  	$section_no = $sections->section_no;
							  	$class_no = $classes->class_no;
							  	// For Section RED or GREEN
							  	if ($section_no != "") {
										$student_id = $academic_year.str_pad($class_no,2,"0",STR_PAD_LEFT).str_pad($section_no,2,"0",STR_PAD_LEFT).str_pad($roll,2,"0",STR_PAD_LEFT);
							  	}
							  	// For Section N/A 
							  	else
							  	{
										$student_id = $academic_year.str_pad($class_no,2,"0",STR_PAD_LEFT).str_pad($roll,2,"0",STR_PAD_LEFT);
							  	}

									$student = new Student;
									$student->name = $name;
									$student->id = $student_id;
									$student->gender = $gender;
									$student->date_of_birth = $date_of_birth;
									$student->save();
							  }
							  else if ($school->database == 'easysch2_mainam') 
                        	 {
                        	     
								  	$yearprefix = substr($academic_year,2,2);
									  // Insert Student Information
								  	$sections = Section::whereId($section_id)->first();
								  	$classes = Classe::whereId($classe_id)->first();
										$class_no = $classes->class_no;
										
								  $section_no=$sections->section_no;
							  	// Where Section RED or GREEN
							  	if($section_no!="")
							  	{
										$student_id = 	$yearprefix.str_pad($class_no,2,"0",STR_PAD_LEFT).str_pad($section_no,2,"0",STR_PAD_LEFT).str_pad($roll,2,"0",STR_PAD_LEFT);
							  	}
							  	// Where Section N/A 
							  	else
							  	{
										$student_id = 	$yearprefix.str_pad($class_no,2,"0",STR_PAD_LEFT).str_pad($roll,2,"0",STR_PAD_LEFT);
							  	}
										$student = new Student;
									  $student->name = $name;
									  $student->id = $student_id;
									  $student->gender = $gender;
									  $student->date_of_birth = $date_of_birth;
									  $student->save();
	  							}
							  else
							  {
									$student = new Student;
									$student->name = $name;
									$student->gender = $gender;
									$student->date_of_birth = $date_of_birth;
									$student->save();
									$student_id = $student->id;
							  }

								// Insert Academic Information
								$academic_info = new AcademicInfo;
								$academic_info->student_id = $student_id;
								$academic_info->classe_id = $classe_id;
								$academic_info->department_id = $department_id;
								$academic_info->section_id = $section_id;
								$academic_info->shift_id = $shift_id;
								$academic_info->academic_year = $academic_year;
								$academic_info->roll = $roll;
								$academic_info->save();

								// Insert Guardian Information
								$guardian = new Guardian;
								$guardian->student_id = $student_id;
								$guardian->father_name = $father_name;
								$guardian->mother_name = $mother_name;
								$guardian->guardian_name = $guardian_name;
								$guardian->guardian_mobile = $guardian_mobile;
								$guardian->save();
							endif;

						endif;
						$row++;
					endwhile;
				endif;

				// Save To Database Class Has Optional Subject
				if($has_optional_subject == 1) :
				  
					$handle = fopen($tmp_file, 'r');					
					while(($fileop = fgetcsv($handle, 1000,",")) !== FALSE ) :
					      
						if($row != 1) :
						    
							// Define CSV Column
							if($fileop[0] && $fileop[1] && $fileop[2]) :

								$roll = $fileop[0];
							 	$name = $fileop[1];
								$fourth_subject_name = $fileop[2];
								$genderCSV = $fileop[3];
								$date_of_birth = $fileop[4]; 
								$student_id = $fileop[5];
								$father_name = $fileop[6];
								$mother_name = $fileop[7];
								$guardian_name = $fileop[8];
								$guardian_mobile = $fileop[9];

								$gender = 0;
								if ($genderCSV == "Male")	{
									$gender = 1;
								}	elseif ($genderCSV == "Female") {
									$gender = 2;
								}

								$subject_id = Subject::whereName($fourth_subject_name)->pluck('id');								
							 	$school_code = 'test';
							  $school = School::whereId(Session::get('school_id'))->first();
							  if ($school->database == 'easysch2_skhscl') {

								  // Insert Student Information
							  	$sections = Section::whereId($section_id)->first();
							  	$classes = Classe::whereId($classe_id)->first();

							  	$section_no=$sections->section_no;
							  	$class_no = $classes->class_no;
							  	// Where Section RED or GREEN
							  	if($section_no!="")
							  	{
										$student_id = $academic_year.str_pad($class_no,2,"0",STR_PAD_LEFT).str_pad($section_no,2,"0",STR_PAD_LEFT).str_pad($roll,2,"0",STR_PAD_LEFT);
							  	}
							  	// Where Section N/A 
							  	else
							  	{
										$student_id = $academic_year.str_pad($class_no,2,"0",STR_PAD_LEFT).str_pad($roll,2,"0",STR_PAD_LEFT);
							  	}

									$student = new Student;
									$student->name = $name;
									$student->id = $student_id;
									$student->gender = $gender;
									$student->date_of_birth = $date_of_birth;
									$student->save();
							  }
							  else if ($school->database == 'easysch2_mainam') 
	  						    {
                        	     
								  	$yearprefix = substr($academic_year,2,2);
									  // Insert Student Information
								  	$sections = Section::whereId($section_id)->first();
								  	$classes = Classe::whereId($classe_id)->first();
										$class_no = $classes->class_no;
										
								  $section_no=$sections->section_no;
							  	// Where Section RED or GREEN
							  	if($section_no!="")
							  	{
										$student_id = $yearprefix.str_pad($class_no,2,"0",STR_PAD_LEFT).str_pad($section_no,2,"0",STR_PAD_LEFT).str_pad($roll,2,"0",STR_PAD_LEFT);
							  	}
							  	// Where Section N/A 
							  	else
							  	{
										$student_id = $yearprefix.str_pad($class_no,2,"0",STR_PAD_LEFT).str_pad($roll,2,"0",STR_PAD_LEFT);
							  	}
										$student = new Student;
									  $student->name = $name;
									  $student->id = $student_id;
									  $student->gender = $gender;
									  $student->date_of_birth = $date_of_birth;
									  $student->save();
	  							}
							  else {
									// Insert Student
									$student = new Student;
									$student->name = $name;
									$student->gender = $gender;
									$student->date_of_birth = $date_of_birth;
									$student->save();

									$student_id = $student->id;
								}

								// Insert Academic Info
								$academic_info = new AcademicInfo;
								$academic_info->student_id = $student_id;
								$academic_info->classe_id = $classe_id;
								$academic_info->department_id = $department_id;
								$academic_info->section_id = $section_id;
								$academic_info->shift_id = $shift_id;
								$academic_info->academic_year = $academic_year;
								$academic_info->roll = $roll;
								$academic_info->save();	

								// Insert Fourth Subject
								$fourth_subject = new FourthSubject;
								$fourth_subject->academicinfo_id = $academic_info->id;
								$fourth_subject->subject_id = $subject_id;
								$fourth_subject->save();		

								// Insert Guardian Information
								$guardian = new Guardian;
								$guardian->student_id = $student_id;
								$guardian->father_name = $father_name;
								$guardian->mother_name = $mother_name;
								$guardian->guardian_name = $guardian_name;
								$guardian->guardian_mobile = $guardian_mobile;
								$guardian->save();
							endif;

						endif;
						$row++;
					endwhile;
				endif;

				fclose($handle);
				$message = 'You have successfully admit students';
				return Redirect::route('student.admission.index')
								->withMessage($message);

			else :

				$error_message = 'Only CSV file type is acceptable';
				return Redirect::back()->withError_message($error_message);

			endif;
		
		else :

			$error_message = 'You have not selected any file';
			return Redirect::back()->withError_message($error_message);	

		endif;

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


	public function csvDefault() {

		$file_path = public_path() . '/csv/default.csv';
		return Response::download($file_path);

	}


	public function csvFourth() {

		$file_path = public_path() . '/csv/admission-fourth-subject.csv';
		return Response::download($file_path);

	}	



}

?>