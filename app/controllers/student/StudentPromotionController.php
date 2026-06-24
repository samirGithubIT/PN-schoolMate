<?php

class StudentPromotionController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.student.promotion');
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}



	public function index() {

		$title = 'Easy SchoolMate - Promotion';
		$breadcrumb = 'student.promotion.index:Promotion|Dashboard';
		$classes = Classe::orderBy('id')->get();

		//Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');	
		$current_year = date('Y') - 1;

		return View::make('student.promotion.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes)
					->withYear_lists($year_lists)
					->withCurrent_year($current_year);

	}



	public function studentlist() {

		if(isset($_POST['academic_year'])) :
			$data = Input::all();
			$validation = AcademicInfo::sectionPerValidate($data);

			if($validation->fails()) :
				$error_message = 'Something went wrong! Please try again';
				return Redirect::back()->withError_message($error_message);			
			endif;
		endif;		

		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));
		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$department_id = Esm::filterInput('department_id', Input::get('department_id'));
		$section_id = Esm::filterInput('section_id', Input::get('section_id'));

		//Dropdown list
		$academic_years_list = [];
		$academic_years_list[''] = 'Academic year';
		$current_year = date('Y');
		$initial_year = $current_year - 1;
		$final_year = $current_year + 1;

		foreach(range($initial_year, $final_year) as $index) :
			$academic_years_list[$index] = $index;
		endforeach;	

		$class_lists = ['' => 'Class'] + Classe::orderBy('id')->lists('name','id');
		$department_lists = ['' => 'Department'] + Department::orderBy('id')->lists('name', 'id');
		$section_lists = ['' => 'Section'] + Section::orderBy('id')->lists('name', 'id');
		$shift_lists = ['' => 'Shift'] + Shift::orderBy('id')->lists('name', 'id');
		$fourth_subject_lists = ['' => 'Fourth Subject'] + Subject::whereOptional(1)->lists('short_name', 'id');

		$academic_infos = AcademicInfo::whereAcademic_year($academic_year)
									  ->whereClasse_id($classe_id)
									  ->whereDepartment_id($department_id)
									  ->whereSection_id($section_id)
									  ->get();

		if($academic_infos->count() == 0) :
			$error_message = 'There is no student found';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$title = 'Easy SchoolMate - Promotion - Students List';
		$breadcrumb = 'student.promotion.index:Promotion|Students List';									

		return View::make('student.promotion.studentlist')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id)
					->withAcademic_infos($academic_infos)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withShift_lists($shift_lists)
					->withAcademic_years_list($academic_years_list)
					->withFourth_subject_lists($fourth_subject_lists);

	}



	public function postSearch() {

		$academic_year = Input::get('academic_year');

		if($academic_year == '') :
			$error_message = 'Academic year is required';
			return Redirect::back()->withError_message($error_message);
		endif;	

		if(!ctype_digit($academic_year)) :
			$error_message = 'Invalid academic year';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$db_year_lists = AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');		
		
		if(!in_array($academic_year, $db_year_lists)) :
			$error_message = 'Invalid academic year';
			return Redirect::back()->withError_message($error_message);
		endif;	

		return Redirect::route('student.promotion.getsearch', $academic_year);

	}	



	public function getSearch($academic_year) {

		if($academic_year == '') :
			$error_message = 'Academic year is required';
			return Redirect::route('student.idcard.index')->withError_message($error_message);
		endif;	

		if(!ctype_digit($academic_year)) :
			$error_message = 'Invalid academic year';
			return Redirect::route('student.idcard.index')->withError_message($error_message);
		endif;	

		$db_year_lists = AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');		
		
		if(!in_array($academic_year, $db_year_lists)) :
			$error_message = 'Invalid academic year';
			return Redirect::route('student.idcard.index')->withError_message($error_message);
		endif;			

		$title = 'Easy SchoolMate - Promotion';
		$breadcrumb = 'student.promotion.index:Promotion|Dashboard';
		$classes = Classe::orderBy('id')->get();		

		//Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');	
		$current_year = $academic_year;

		return View::make('student.promotion.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes)
					->withYear_lists($year_lists)
					->withCurrent_year($current_year);

	}	



	public function store($academic_year, $classe_id, $department_id, $section_id) {

		$academic_infos = Input::get('academicinfo');

		$promotional_combo = [];

		foreach($academic_infos as $checker_academic_info) :

			$this_academic_info = AcademicInfo::whereId($checker_academic_info)->first();
			$this_roll = $this_academic_info->roll;		

			$checker_academic_year = Input::get('academicyear-' . $checker_academic_info);
			$checker_class = Input::get('class-' . $checker_academic_info);
			$checker_department = Input::get('department-' . $checker_academic_info);
			$checker_shift = Input::get('shift-' . $checker_academic_info);
			$checker_section = Input::get('section-' . $checker_academic_info);
			$checker_roll = Input::get('roll-' . $checker_academic_info);
			$checker_fourth = Input::get('fourthsubject-' . $checker_academic_info);

			if($checker_academic_year == '') :
				$error_message = 'Promotional academic year field is required (Existing roll ' . $this_roll . ')';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;	

			if($checker_class == '') :
				$error_message = 'Promotional class field is required (Existing roll ' . $this_roll . ')';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;

			if($checker_department == '') :
				$error_message = 'Promotional department field is required (Existing roll ' . $this_roll . ')';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;

			if($checker_shift == '') :
				$error_message = 'Promotional shift field is required (Existing roll ' . $this_roll . ')';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;	
			
			if($checker_section == '') :
				$error_message = 'Promotional section field is required (Existing roll ' . $this_roll . ')';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;	
			
			if($checker_roll == '') :
				$error_message = 'Promotional roll field is required (Existing roll ' . $this_roll . ')';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;		

			$exist_academic_info = AcademicInfo::whereAcademic_year($checker_academic_year)
											   ->whereClasse_id($checker_class)
											   ->whereDepartment_id($checker_department)
											   ->whereShift_id($checker_shift)
											   ->whereSection_id($checker_section)
											   ->whereRoll($checker_roll)
											   ->count();

			if($exist_academic_info > 0) :
				$error_message = 'There is student with same promotional information (Existing roll ' . $this_roll . ')';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;	

			$single_promotional_combo = $checker_academic_year . $checker_class . $checker_department . $checker_shift . $checker_section . $checker_roll;					   										

			if(in_array($single_promotional_combo, $promotional_combo)) : 
				$error_message = 'Promotional information is repeated (Existing roll ' . $this_roll . ')';
				return Redirect::back()->withInput()->withError_message($error_message);
			endif;	

			$class_has_fourth = Classe::whereId($checker_class)->pluck('has_optional_subject');

			if($class_has_fourth == 1) :
				if($checker_fourth == '') :
					$error_message = 'Fourth subject field is required (Existing roll ' . $this_roll . ')';
					return Redirect::back()->withInput()->withError_message($error_message);
				endif;	
			endif;	

			$promotional_combo[] = $single_promotional_combo;

		endforeach;	

		foreach($academic_infos as $academicinfo_id) :

			$academic_info = AcademicInfo::whereId($academicinfo_id)->first();
			$student_id = $academic_info->student_id;

			$promotion_academic_year = Input::get('academicyear-' . $academicinfo_id);
			$promotion_class = Input::get('class-' . $academicinfo_id);
			$promotion_department = Input::get('department-' . $academicinfo_id);
			$promotion_shift = Input::get('shift-' . $academicinfo_id);
			$promotion_section = Input::get('section-' . $academicinfo_id);
			$promotion_roll = trim(Input::get('roll-' . $academicinfo_id));
			$promotion_fourth = Input::get('fourthsubject-' . $academicinfo_id);

			$has_optional_subject = Classe::whereId($promotion_class)->pluck('has_optional_subject');			

			$promotion_academic_info = new AcademicInfo;
			$promotion_academic_info->student_id = $student_id;
			$promotion_academic_info->classe_id = $promotion_class;
			$promotion_academic_info->department_id = $promotion_department;
			$promotion_academic_info->section_id = $promotion_section;
			$promotion_academic_info->shift_id = $promotion_shift;
			$promotion_academic_info->academic_year = $promotion_academic_year;
			$promotion_academic_info->roll = $promotion_roll;
			$promotion_academic_info->save();

			if($has_optional_subject == 1) :
				$fourth_subject = new FourthSubject;
				$fourth_subject->academicinfo_id = $promotion_academic_info->id;
				$fourth_subject->subject_id = $promotion_fourth;
				$fourth_subject->save();
			endif;		

		endforeach;	

		$message = 'You have successfully promoted student';
		return Redirect::route('student.promotion.getsearch', $academic_year)->withMessage($message);		

	}



}