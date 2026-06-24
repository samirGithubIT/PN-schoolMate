<?php

class ExamMarkController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.exam.exam_marks');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);		

	}



	public function index() {

		$title = 'Easy SchoolMate - Exam Mark';
		$breadcrumb = 'exam.mark.index:Exam Mark|Dashboard';
		$config_marks = ConfigMark::orderBy('id', 'desc')->paginate(Esm::paginate());

		//Search Form List
		$year_lists = ['' => 'Select Year'] + ConfigMark::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');		
		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name', 'id');	
		$section_lists = ['' => 'Select section'] + Section::orderBy('id')->lists('name', 'id');
		$exam_lists = ['' => 'Select exam'] + Exam::orderBy('id')->lists('name', 'id');
		$subject_lists = ['' => 'Select subject'] + Subject::orderBy('id')->lists('name', 'id');		

		return View::make('exam.mark.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withConfig_marks($config_marks)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withExam_lists($exam_lists)
					->withSubject_lists($subject_lists)
					->withYear_lists($year_lists);

	}



	public function create() {

		$title = 'Easy SchoolMate - Input Exam Mark';
		$breadcrumb = 'exam.mark.index:Exam Mark|Input Exam Mark - Form A';
		$classes_list = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');
		$departments_list = ['' => 'Select department'];
		$sections_list = ['' => 'Select section'];
		$exams_list = ['' => 'Select exam'];
		$subjects_list = ['' => 'Select subject'];

		//Academic Year dropdown list
		$academic_years_list = [];
		$academic_years_list[''] = 'Select academic year';
		$current_year = date('Y');
		$initial_year = $current_year - 1;
		$final_year = $current_year + 1;

		foreach(range($initial_year, $final_year) as $index) :
			$academic_years_list[$index] = $index;
		endforeach;		

		return View::make('exam.mark.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses_list($classes_list)
					->withDepartments_list($departments_list)
					->withSections_list($sections_list)
					->withExams_list($exams_list)
					->withSubjects_list($subjects_list)
					->withAcademic_years_list($academic_years_list)
					->withCurrent_year($current_year);						

	}



	public function inputMark() {

		if(isset($_POST['classe_id'])) :

			$data = Input::all();
			$validation = ConfigMark::validate($data);

			if($validation->fails()) :
				return Redirect::back()->withErrors($validation);
			endif;

		endif;		
		
		if (Auth::user()->roles()->where('name', 'Input Teacher')->exists() && Auth::user()->school_id==13) {
			$subjectPermission = UserSubjectPermission::where('user_id', Auth::user()->id)
				->where('classe_id', Input::get('classe_id'))
				->where('department_id', Input::get('department_id'))
				->where('section_id', Input::get('section_id'))
				->where('subject_id', Input::get('subject_id'))
				->count();

			if ($subjectPermission == 0) {
				return Redirect::back()->with('error_message', 'Permission denied!');
			}
		}

		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));

		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$class_name = Classe::whereId($classe_id)->pluck('name');

		$department_id = Esm::filterInput('department_id', Input::get('department_id'));
		$department_name = Department::whereId($department_id)->pluck('name');

		$section_id = Esm::filterInput('section_id', Input::get('section_id'));
		$section_name = Section::whereId($section_id)->pluck('name');

		$exam_id = Esm::filterInput('exam_id', Input::get('exam_id'));
		$exam_name = Exam::whereId($exam_id)->pluck('name');

		$subject_id = Esm::filterInput('subject_id', Input::get('subject_id'));
		$subject_name = Subject::whereId($subject_id)->pluck('name');

		if((Session::get('academic_year') == '') || (Session::get('classe_id') == '') || (Session::get('department_id') == '') || (Session::get('section_id') == '') || (Session::get('exam_id') == '') || (Session::get('subject_id') == '')) :
			return Redirect::route('exam.mark.create');
		endif;	

		$class_has_department = ClasseDepartment::whereClasse_id($classe_id)->whereDepartment_id($department_id)->count();
		if($class_has_department == 0) :
			$error_message = 'Class ' . $class_name . ' has not department ' . $department_name;
			return Redirect::route('exam.mark.create')->withError_message($error_message);
		endif;		

		$class_has_section = ClasseSection::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSection_id($section_id)->count();	
		if($class_has_section == 0) :
			$error_message = 'Class ' . $class_name . ' has not section ' . $section_name;
			return Redirect::route('exam.mark.create')->withError_message($error_message);
		endif;	

		$class_has_exam = ClasseExam::whereClasse_id($classe_id)->whereExam_id($exam_id)->count();
		if($class_has_exam == 0) :
			$error_message = 'Class ' . $class_name . ' has not exam ' . $exam_name;
			return Redirect::route('exam.mark.create')->withError_message($error_message);
		endif;	

		$class_has_subject = ClasseSubject::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSubject_id($subject_id)->count();
		if($class_has_subject == 0) :
			$error_message = 'Class ' . $class_name . ' has not subject ' . $subject_name . ' in the ' . $department_name . ' department';
			return Redirect::route('exam.mark.create')->withError_message($error_message);
		endif;	

		$academic_infos = AcademicInfo::whereClasse_id($classe_id)
										->whereDepartment_id($department_id)
										->whereSection_id($section_id)
										->whereAcademic_year($academic_year)
										->whereStatus(1)
										->orderBy('roll')
										->get();

		if($academic_infos->count() == 0) :
			$error_message = 'There is no student academic year ' . $academic_year . ', in the class ' . $class_name . ', department ' . $department_name . ', section ' . $section_name; 
			return Redirect::back()->withError_message($error_message);	
		endif;	

		$config_exam_particles = ConfigExamParticle::whereClasse_id($classe_id)
													->whereDepartment_id($department_id)
													->whereSubject_id($subject_id)
													->get();

		if($config_exam_particles->count() == 0) :
			$error_message = 'The subject has no mark distribuation set up.';
			return Redirect::back()->withError_message($error_message);
		endif;		

		//Already Inserted This Exam Mark Checker
		$is_exam_mark_inserted = ConfigMark::whereAcademic_year($academic_year)
											->whereClasse_id($classe_id)
											->whereDepartment_id($department_id)
											->whereSection_id($section_id)
											->whereExam_id($exam_id)
											->whereSubject_id($subject_id)
											->count();	

		if($is_exam_mark_inserted > 0) :

			$this_config = ConfigMark::whereAcademic_year($academic_year)
										->whereClasse_id($classe_id)
										->whereDepartment_id($department_id)
										->whereSection_id($section_id)
										->whereExam_id($exam_id)
										->whereSubject_id($subject_id)
										->first();

			$message = 'This exam mark already insearted. You can update exam mark only';
			return Redirect::route('exam.mark.edit', $this_config->id)->withMessage($message);

		endif;	

		$title = 'Easy SchoolMate - Input Exam Mark';
		$breadcrumb = 'exam.mark.index:Exam Mark|Input Exam Mark - Form B';	

		return View::make('exam.mark.create-b')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id)
					->withExam_id($exam_id)
					->withSubject_id($subject_id)
					->withAcademic_infos($academic_infos)
					->withConfig_exam_particles($config_exam_particles);				
		
	}



	public function store() {

		$data = Input::all();
		$validation = ConfigMark::validate($data);

		if($validation->fails()) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));

		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$class_name = Classe::whereId($classe_id)->pluck('name');

		$department_id = Esm::filterInput('department_id', Input::get('department_id'));
		$department_name = Department::whereId($department_id)->pluck('name');

		$section_id = Esm::filterInput('section_id', Input::get('section_id'));
		$section_name = Section::whereId($section_id)->pluck('name');

		$exam_id = Esm::filterInput('exam_id', Input::get('exam_id'));
		$exam_name = Exam::whereId($exam_id)->pluck('name');

		$subject_id = Esm::filterInput('subject_id', Input::get('subject_id'));
		$subject_name = Subject::whereId($subject_id)->pluck('name');

		if(!Session::has('academic_year') || !Session::has('classe_id') || !Session::has('department_id') || !Session::has('section_id') || !Session::has('exam_id') || !Session::has('subject_id')) :
			return Redirect::route('exam.mark.create');
		endif;					

		$class_has_department = ClasseDepartment::whereClasse_id($classe_id)->whereDepartment_id($department_id)->count();
		if($class_has_department == 0) :
			$error_message = 'Class ' . $class_name . ' has not department ' . $department_name;
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;		

		$class_has_section = ClasseSection::whereClasse_id($classe_id)->whereSection_id($section_id)->count();	
		if($class_has_section == 0) :
			$error_message = 'Class ' . $class_name . ' has not section ' . $section_name;
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		$class_has_exam = ClasseExam::whereClasse_id($classe_id)->whereExam_id($exam_id)->count();
		if($class_has_exam == 0) :
			$error_message = 'Class ' . $class_name . ' has not exam ' . $exam_name;
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		$class_has_subject = ClasseSubject::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSubject_id($subject_id)->count();
		if($class_has_subject == 0) :
			$error_message = 'Class ' . $class_name . ' has not subject ' . $subject_name . ' in the ' . $department_name . ' department';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;		

		$academic_infos = AcademicInfo::whereClasse_id($classe_id)
										->whereDepartment_id($department_id)
										->whereSection_id($section_id)
										->whereAcademic_year($academic_year)
										->whereStatus(1)
										->orderBy('roll')
										->get();

		if($academic_infos->count() == 0) :
			$error_message = 'There is no student academic year ' . $academic_year . ', in the class ' . $class_name . ', department ' . $department_name . ', section ' . $section_name; 
			return Redirect::back()->withInput()->withError_message($error_message);	
		endif;	

		$config_exam_particles = ConfigExamParticle::whereClasse_id($classe_id)
													->whereDepartment_id($department_id)
													->whereSubject_id($subject_id)
													->get();

		if($config_exam_particles->count() == 0) :
			$error_message = 'The subject has no mark distribuation set up.';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		//Empty, Numeric, Greater Than Total Checker
		foreach($academic_infos as $academic_info) :
			$academicinfo_field = 'academicinfo-' . $academic_info->id;
			if(Input::get($academicinfo_field) == $academic_info->id) :
				foreach($config_exam_particles as $config_exam_particle) :
					$field_name = $config_exam_particle->xmparticle->short_name . '-' . $config_exam_particle->xmparticle->id . '-' . $academic_info->id;
					$field_value = trim(Input::get($field_name));
					if($field_value != '') :
						if(!is_numeric($field_value)) :
							$error_message = $config_exam_particle->xmparticle->name . ' field must be numeric';
							return Redirect::back()->withInput()->withError_message($error_message);	
						else :
							$total = $config_exam_particle->total;
							if($field_value > $total) :
								$error_message = $config_exam_particle->xmparticle->name . ' field value should not to be greater than ' . $total;
								return Redirect::back()->withInput()->withError_message($error_message);
							endif;	

							if($field_value < 0) :
								$error_message = $config_exam_particle->xmparticle->name . ' field value should not be negative';
								return Redirect::back()->withInput()->withError_message($error_message);
							endif;												
						endif;	
					// else :
					// 	$error_message = $config_exam_particle->xmparticle->name . ' field is required';
					// 	return Redirect::back()->withInput()->withError_message($error_message);						
					endif;	
				endforeach;
			endif;
		endforeach;	

		//Insert ConfigMark
		$configmark = new ConfigMark;
		$configmark->academic_year = $academic_year;
		$configmark->classe_id = $classe_id;
		$configmark->department_id = $department_id;
		$configmark->section_id = $section_id;
		$configmark->exam_id = $exam_id;
		$configmark->subject_id = $subject_id;
		$configmark->save();

		$configmark_id = $configmark->id;

		//Insert Mark
		foreach($academic_infos as $academic_info) :
			$academicinfo_field = 'academicinfo-' . $academic_info->id;
			if(Input::get($academicinfo_field) == $academic_info->id) :		
				foreach($config_exam_particles as $config_exam_particle) :

					$mark_field = $config_exam_particle->xmparticle->short_name . '-' . $config_exam_particle->xmparticle->id . '-' . $academic_info->id;
					$this_particle_mark = trim(Input::get($mark_field));

					$mark = new Mark;
					$mark->academicinfo_id = $academic_info->id;
					$mark->configmark_id = $configmark_id;
					$mark->xmparticle_id = $config_exam_particle->xmparticle->id;
					$mark->mark = $this_particle_mark;
					$mark->converted_mark =($this_particle_mark*$config_exam_particle->per_centage)/100;
					
					$mark->save();

				endforeach;
			endif;	
		endforeach;	

		$duplicate_configmarks = ConfigMark::whereAcademic_year($academic_year)
										   ->whereClasse_id($classe_id)
										   ->whereDepartment_id($department_id)
										   ->whereSection_id($section_id)
										   ->whereExam_id($exam_id)
										   ->whereSubject_id($subject_id)
										   ->where('id', '!=', $configmark_id)
										   ->get();

		if($duplicate_configmarks->count() > 0) :
			foreach($duplicate_configmarks as $duplicate_configmark) :
				$this_configmark = ConfigMark::find($duplicate_configmark->id);
				$this_configmark->delete();
				Mark::whereConfigmark_id($duplicate_configmark->id)->delete();
			endforeach;	
		endif;								   

		$message = 'You have successfully inserted exam mark';
		return Redirect::route('exam.mark.index')
						->withMessage($message)
						->withId($configmark_id);			

	}



	public function show($id) {

		$exist = ConfigMark::whereId($id)->count();

		if($exist == 0) :
			$error_message = 'There is no exam mark with this id';
			return Redirect::route('exam.mark.index')->withError_message($error_message);
		endif;	

		$configmark = ConfigMark::find($id);
		// $marks = Mark::whereConfigmark_id($id)->groupBy('academicinfo_id')->get();
	    $marks = Mark::whereConfigmark_id($id)
						->leftjoin('academic_infos','academic_infos.id','=','marks.academicinfo_id')
						->groupBy('academicinfo_id')
						->orderBy('academic_infos.roll')->get();

		$config_exam_particles = ConfigExamParticle::whereClasse_id($configmark->classe_id)
													->whereDepartment_id($configmark->department_id)
													->whereSubject_id($configmark->subject_id)
													->get();	

		$total_exam_particles = $config_exam_particles->count();												

		$title = 'Easy SchoolMate - ' . $configmark->academic_year . ' - ' . $configmark->classe->name . ' - ' . $configmark->department->name . ' - '  . $configmark->section->name . ' - ' . $configmark->exam->name . ' - ' . $configmark->subject->name;
		$breadcrumb = 'exam.mark.index:Exam Mark| ' . $configmark->subject->name;

		//get pagination page
		$count = ConfigMark::where('id', '>=', $id)->count();
		$page = ceil($count/Esm::paginate());		

		return View::make('exam.mark.show')
					->withTitle($title)	
					->withBreadcrumb($breadcrumb)
					->withConfigmark($configmark)
					->withMarks($marks)
					->withConfig_exam_particles($config_exam_particles)
					->withPage($page)
					->withTotal_exam_particles($total_exam_particles);	

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Exam Mark';
		$breadcrumb = 'exam.mark.index:Exam Mark|Edit Exam Mark';
		$configmark = ConfigMark::find($id);

		$academic_infos = AcademicInfo::whereClasse_id($configmark->classe_id)
										->whereDepartment_id($configmark->department_id)
										->whereSection_id($configmark->section_id)
										->whereAcademic_year($configmark->academic_year)
										->whereStatus(1)
										->orderBy('roll')
										->get();		

		$config_exam_particles = ConfigExamParticle::whereClasse_id($configmark->classe_id)
													->whereDepartment_id($configmark->department_id)
													->whereSubject_id($configmark->subject_id)
													->get();	

		return View::make('exam.mark.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withConfigmark($configmark)
					->withAcademic_infos($academic_infos)
					->withConfig_exam_particles($config_exam_particles);

	}



	public function update($id) {		

		if($id !== Input::get('configmark_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$configmark = ConfigMark::find($id);

		$config_exam_particles = ConfigExamParticle::whereClasse_id($configmark->classe_id)
													->whereDepartment_id($configmark->department_id)
													->whereSubject_id($configmark->subject_id)
													->get();		

		$academic_infos = AcademicInfo::whereClasse_id($configmark->classe_id)
										->whereDepartment_id($configmark->department_id)
										->whereSection_id($configmark->section_id)
										->whereAcademic_year($configmark->academic_year)
										->whereStatus(1)
										->orderBy('roll')
										->get();		

		//Empty, Numeric, Greater Than Total Checker
		foreach($academic_infos as $academic_info) :
			$academicinfo_field = 'academicinfo-' . $academic_info->id;
			if(Input::get($academicinfo_field) == $academic_info->id) :
				foreach($config_exam_particles as $config_exam_particle) :
					$field_name = $config_exam_particle->xmparticle->short_name . '-' . $config_exam_particle->xmparticle->id . '-' . $academic_info->id;
					$field_value = trim(Input::get($field_name));
					if($field_value != '') :
						if(!is_numeric($field_value)) :
							$error_message = $config_exam_particle->xmparticle->name . ' field must be numeric';
							return Redirect::back()->withInput()->withError_message($error_message);	
						else :
							$total = $config_exam_particle->total;
							if($field_value > $total) :
								$error_message = $config_exam_particle->xmparticle->name . ' field value should not to be greater than ' . $total;
								return Redirect::back()->withInput()->withError_message($error_message);
							endif;	

							if($field_value < 0) :
								$error_message = $config_exam_particle->xmparticle->name . ' field value should not be negative';
								return Redirect::back()->withInput()->withError_message($error_message);
							endif;												
						endif;	
					// else :
					// 	$error_message = $config_exam_particle->xmparticle->name . ' field is required';
					// 	return Redirect::back()->withInput()->withError_message($error_message);						
					endif;	
				endforeach;
			endif;
		endforeach;	

		Mark::whereConfigmark_id($id)->delete();

		foreach($academic_infos as $academic_info) :
			$academicinfo_field = 'academicinfo-' . $academic_info->id;
			if(Input::get($academicinfo_field) == $academic_info->id) :		
				foreach($config_exam_particles as $config_exam_particle) :

					
					$mark_field = $config_exam_particle->xmparticle->short_name . '-' . $config_exam_particle->xmparticle->id . '-' . $academic_info->id;
					$this_particle_mark = trim(Input::get($mark_field));

					$mark = new Mark;
					$mark->academicinfo_id = $academic_info->id;
					$mark->configmark_id = $id;
					$mark->xmparticle_id = $config_exam_particle->xmparticle->id;
					$mark->mark = $this_particle_mark;
					$mark->converted_mark =($this_particle_mark*$config_exam_particle->per_centage)/100;
					$mark->save();

				endforeach;
			endif;	
		endforeach;			

		$count = ConfigMark::where('id', '>=', $id)->count();
		$page = ceil($count/Esm::paginate());			

		$message = 'You have successfully updated the exam mark';		
		return Redirect::route('exam.mark.index', ['page' => $page])
						->withMessage($message)
						->withId($id);			

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$configmark = ConfigMark::find($id);
		$configmark->delete();

		Mark::whereConfigmark_id($id)->delete();	
		
		$error_message = 'You have deleted the exam mark';
		return Redirect::back()->withError_message($error_message);				

	}



	public function search() {

		$title = 'Easy SchoolMate - Exam Mark';
		$breadcrumb = 'exam.mark.index:Exam Mark|Dashboard';

		//Search ConfigMark
		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));
		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$department_id = Esm::filterInput('department_id', Input::get('department_id'));
		$section_id = Esm::filterInput('section_id', Input::get('section_id'));
		$exam_id = Esm::filterInput('exam_id', Input::get('exam_id'));
		$subject_id = Esm::filterInput('subject_id', Input::get('subject_id'));		

		$config_marks = Esm::searchConfigMark($academic_year, $classe_id, $department_id, $section_id, $exam_id, $subject_id);

		//Search Form List
		$year_lists = ['' => 'Select Year'] + ConfigMark::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');		
		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name', 'id');	
		$section_lists = ['' => 'Select section'] + Section::orderBy('id')->lists('name', 'id');
		$exam_lists = ['' => 'Select exam'] + Exam::orderBy('id')->lists('name', 'id');
		$subject_lists = ['' => 'Select subject'] + Subject::orderBy('id')->lists('name', 'id');		

		return View::make('exam.mark.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withConfig_marks($config_marks)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withExam_lists($exam_lists)
					->withSubject_lists($subject_lists)
					->withYear_lists($year_lists)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id)
					->withExam_id($exam_id)
					->withSubject_id($subject_id);		

	}



	public function getFilterload($classe_id) {

	    $departments = Department::join('classe_department', 'classe_department.department_id', '=', 'departments.id')
									->where(function($query) use ($classe_id) {

										if(isset($classe_id) && $classe_id != '') :
											$query->whereClasse_id($classe_id);
										endif;	

									})->select('departments.*')->orderBy('id')->lists('name', 'id');

	    $exams = Exam::join('classe_exam', 'classe_exam.exam_id', '=', 'exams.id')
									->where(function($query) use ($classe_id) {

										if(isset($classe_id) && $classe_id != '') :
											$query->whereClasse_id($classe_id);
										endif;	

									})->select('exams.*')->orderBy('id')->lists('name', 'id');	


	    return Response::json(['success' => true, 'departments' => $departments, 'exams' => $exams]);

	}	



	public function getFilterloadB($classe_id, $department_id) {

	    $subjects = Subject::join('classe_subject', 'classe_subject.subject_id', '=', 'subjects.id')
									->where(function($query) use ($classe_id, $department_id) {

										if(isset($classe_id) && $classe_id != '') :
											$query->whereClasse_id($classe_id);
										endif;	

										if(isset($department_id) && $department_id != '') :
											$query->whereDepartment_id($department_id);
										endif;										

									})->select('subjects.*')->orderBy('id')->lists('name', 'id');

	    $sections = Section::join('classe_section', 'classe_section.section_id', '=', 'sections.id')
									->where(function($query) use ($classe_id, $department_id) {

										if(isset($classe_id) && $classe_id != '') :
											$query->whereClasse_id($classe_id);
										endif;	

										if(isset($department_id) && $department_id != '') :
											$query->whereDepartment_id($department_id);
										endif;											

									})->select('sections.*')->orderBy('id')->lists('name', 'id');


	    return Response::json(['success' => true, 'sections' => $sections, 'subjects' => $subjects]);

	}			



}