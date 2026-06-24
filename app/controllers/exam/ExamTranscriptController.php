<?php

class ExamTranscriptController extends BaseController {

	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.exam.transcript');
	}
	

	public function create() {

		$title = 'Easy SchoolMate - Transcript Form';
		$breadcrumb = 'Transcript Form';
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name', 'id');
		$department_lists = ['' => 'Select department'];
		$section_lists = ['' => 'Select section'];
		$exam_lists = ['' => 'Select exam'];

		// Academic Year dropdown list
		$academic_years_list = [];
		$academic_years_list[''] = 'Select academic year';
		$current_year = date('Y');
		$initial_year = $current_year - 3;
		$final_year = $current_year + 1;

		foreach(range($initial_year, $final_year) as $index) :
			$academic_years_list[$index] = $index;
		endforeach;

		return View::make('exam.transcript.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withExam_lists($exam_lists)
					->withAcademic_years_list($academic_years_list);
	}


	public function studentlist() {
		
		if(isset($_POST['academic_year'])) :
			$data = Input::all();
			$validation = ConfigMark::transcriptGenerateValidate($data);

			if($validation->fails()) :
				return Redirect::route('exam.transcript.create')->withErrors($validation);
			endif;
		endif;

		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));

		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$class = Classe::whereId($classe_id)->first();

		$department_id = Esm::filterInput('department_id', Input::get('department_id'));
		$department = Department::whereId($department_id)->first();

		$section_id = Esm::filterInput('section_id', Input::get('section_id'));
		$section = Section::whereId($section_id)->first();

		$exam_id = Esm::filterInput('exam_id', Input::get('exam_id'));
		$exam = Exam::whereId($exam_id)->first();

		// What are those subjects?
    $subjects = Subject::join('classe_subject', 'classe_subject.subject_id', '=', 'subjects.id')
							->where(function($query) use ($classe_id, $department_id) {

								if(isset($classe_id) && $classe_id != '') :
									$query->whereClasse_id($classe_id);
								endif;

								if(isset($department_id) && $department_id != '') :
									$query->whereDepartment_id($department_id);
								endif;
							})->select('subjects.*')->orderBy('id')->get();

		$not_submitted_subjects = [];

		// When Single Exams is Selected
		if($exam_id != 0) :

			// When single section selected
			if($section_id != '') :
				foreach($subjects as $subject) :
					$fourth_subject_exist = FourthSubject::join('academic_infos','academic_infos.id','=','fourth_subjects.academicinfo_id')
														->whereAcademic_year($academic_year)
														->whereClasse_id($classe_id) // Class 9
														->whereDepartment_id($department_id) // Science
														->count();

					$config_mark_exist = ConfigMark::whereAcademic_year($academic_year)
														->whereClasse_id($classe_id)
														->whereDepartment_id($department_id)
														->whereSection_id($section_id)
														->whereExam_id($exam_id)
														->whereSubject_id($subject->id)
														->count();

					if($config_mark_exist == 0 && $fourth_subject_exist == 0) :
						$not_submitted_subjects[] = $subject->id; 
					endif;
				endforeach;
			endif;

			// When all sections selected
			if($section_id == '') :
				$classe_sections = ClasseSection::whereClasse_id($classe_id)->whereDepartment_id($department_id)->get();
				foreach($subjects as $subject) :
					foreach($classe_sections as $classe_section) :

						$config_mark_exist = ConfigMark::whereAcademic_year($academic_year)
															->whereClasse_id($classe_id)
															->whereDepartment_id($department_id)
															->whereSection_id($classe_section->section_id)
															->whereExam_id($exam_id)
															->whereSubject_id($subject->id)
															->count();

						if($config_mark_exist == 0) :
							$not_submitted_subjects[] = $subject->id;
						endif;
					endforeach;
				endforeach;
			endif;

			$total_non_submitted = count($not_submitted_subjects);

			if($total_non_submitted > 0) :

				$error_message = '';
				$i = 0;
				foreach($not_submitted_subjects as $not_submitted_subject) :
					if(++$i == $total_non_submitted) :
						$error_message .= ucfirst(Subject::whereId($not_submitted_subject)->pluck('name')) . ' ';
					else :
						$error_message .= ucfirst(Subject::whereId($not_submitted_subject)->pluck('name')) . ', ';
					endif;
				endforeach;

				if($total_non_submitted == 1) :
					$error_message .= 'marks is not submitted';
				endif;

				if($total_non_submitted > 1) :
					$error_message .= 'marks are not submitted';
				endif;

				return Redirect::route('exam.transcript.create')->withError_message($error_message);
			endif;
		endif;
		// When Single Exam is Selected

		// If All Exams is Selected
		if($exam_id == 0) :

			$exams = Exam::join('classe_exam', 'exams.id', '=', 'classe_exam.exam_id')
										->whereClasse_id($classe_id)
										->select('exams.*')
										->orderBy('id')
										->get();

			$exams_count = $exams->count();

			// When single section selected
			if($section_id != '') :
				foreach($exams as $single_exam) :
					$not_submitted_subjects = [];
					foreach($subjects as $subject) :
						$config_mark_exist = ConfigMark::whereAcademic_year($academic_year)
														->whereClasse_id($classe_id)
														->whereDepartment_id($department_id)
														->whereSection_id($section_id)
														->whereExam_id($single_exam->id)
														->whereSubject_id($subject->id)
														->count();
						if($config_mark_exist == 0) :
							$not_submitted_subjects[] = $subject->id;
						endif;
					endforeach;
					$total_non_submitted = count($not_submitted_subjects);
					if($total_non_submitted > 0) :
						$error_message = 'The result of ' . $single_exam->name . ' exam is not published yet';
						return Redirect::back()->withError_message($error_message);
					endif;
				endforeach;
			endif;

			// When all Sections selected
			if($section_id == '') :
				$sections = Section::join('classe_section', 'sections.id', '=', 'classe_section.section_id')
									->whereClasse_id($classe_id)
									->whereDepartment_id($department_id)
									->select('sections.*')
									->orderBy('id')
									->get();

				foreach($sections as $single_section) :
					foreach($exams as $single_exam) :
						$not_submitted_subjects = [];
						foreach($subjects as $subject) :
							$config_mark_exist = ConfigMark::whereAcademic_year($academic_year)
															->whereClasse_id($classe_id)
															->whereDepartment_id($department_id)
															->whereSection_id($single_section->id)
															->whereExam_id($single_exam->id)
															->whereSubject_id($subject->id)
															->count();
							if($config_mark_exist == 0) :
								$not_submitted_subjects[] = $subject->id;
							endif;
						endforeach;
						$total_non_submitted = count($not_submitted_subjects);
						if($total_non_submitted > 0) :
							$error_message = 'The result of section ' . $single_section->name . ' ' . $single_exam->name . ' exam is not published yet';
							return Redirect::back()->withError_message($error_message);
						endif;
					endforeach;
				endforeach;
			endif;
		endif;
		// If All exams are selected

		// What are those students
		$academic_infos = AcademicInfo::where(function($query) use ($academic_year,$classe_id, $department_id, $section_id) {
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
										})->orderBy('roll')->get();

		$title = 'Easy SchoolMate - Student Transcript List';
		$breadcrumb = 'exam.transcript.create:Transcript Form|Student Transcript List';

		return View::make('exam.transcript.studentlistNew')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_year($academic_year)
					->withExam_id($exam_id)
					->withClass($class)
					->withDepartment($department)
					->withSection($section)
					->withSubjects($subjects)
					->withAcademic_infos($academic_infos);

		/* return View::make('exam.transcript.studentlist')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_year($academic_year)
					->withExam_id($exam_id)
					->withClass($class)
					->withDepartment($department)
					->withSection($section)
					->withSubjects($subjects)
					->withAcademic_infos($academic_infos);*/
	}


	public function generateNew()
	{
		$academic_info_ids = [];

		$academic_year = Input::get('academic_year');
		$classe_id = Input::get('classe_id');
		$class = Classe::whereId($classe_id)->first();

		$class_percentage_rule = 33;
		$percentage_pass_value = PassPercentageValue::whereClasse_id($class->id)->pluck('percentage_pass_val');
		if(isset($percentage_pass_value)) :
			$class_percentage_rule = $percentage_pass_value;
		endif;
		if($class->meritlist == 1) :
			$based = 'Mark Based';
		elseif($class->meritlist == 2) :
			$based = 'GPA Based';
		else :
			$based = 'Mark Based';
		endif;

		$department_id = Input::get('department_id');
		$section_id = Input::get('section_id');
		$exam_id = Input::get('exam_id');

    $subjects = Subject::join('classe_subject', 'classe_subject.subject_id', '=', 'subjects.id')
								->where(function($query) use ($classe_id, $department_id) {

									if(isset($classe_id) && $classe_id != '') :
										$query->whereClasse_id($classe_id);
									endif;

									if(isset($department_id) && $department_id != '') :
										$query->whereDepartment_id($department_id);
									endif;

								})->select('subjects.*')->orderBy('id')->get();

		// What are those students
		$academic_infos = AcademicInfo::where(function($query) use ($academic_year,$classe_id, $department_id, $section_id) {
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
										})->orderBy('roll')->get();

		foreach($academic_infos as $academic_info) :
			$field_name = 'academicinfo-' . $academic_info->id;
			if($academic_info->id == Input::get($field_name)) :
				$academic_info_ids[] = $academic_info->id;
			endif;
		endforeach;

		if(count($academic_info_ids) == 0) :
			$error_message = 'You have not requested any student transcript';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;

		$academic_infos = AcademicInfo::whereIn('id',$academic_info_ids)->orderBy('roll')->get();

		// When Single Exam Is Selected
		if ($exam_id > 0)
		{

			$result_merit_sections = ResultTotal::join('academic_infos','academic_infos.id','=','result_totals.academicinfo_id')
														->join('students','students.id','=','academic_infos.student_id')
	                          ->where('academic_infos.section_id','=',$section_id)
	                          ->where('academic_infos.classe_id','=',$classe_id)
	                          ->where('result_totals.exam_id','=',$exam_id)
	                          ->where('academic_infos.academic_year','=',$academic_year)
	                          ->selectRaw('*')
	                          ->orderBy('result_totals.accumulate_gpa','DSC')  
	                      		->orderBy('result_totals.total_mark','DSC')
	                      		->orderBy('academic_infos.roll','ASC')
	                          ->get();
	   	
			// return $result_merit_sections;
	    $result_merit_class = ResultTotal::join('academic_infos','academic_infos.id','=','result_totals.academicinfo_id')
	                        ->where('academic_infos.classe_id','=',$classe_id)
	                        ->where('result_totals.exam_id','=',$exam_id)
	                        ->where('academic_infos.academic_year','=',$academic_year)
	                        ->selectRaw('*')
	                        ->orderBy('result_totals.gpa','DSC')
	                        ->orderBy('result_totals.total_mark','DSC')
	                        ->orderBy('academic_infos.roll','ASC')
	                        ->get();

			$result_exam_sub_particles = ConfigExamParticle::join('xmparticles','xmparticles.id','=','config_exam_particles.xmparticle_id')
																->join('subjects','subjects.id','=','config_exam_particles.subject_id')
																->whereClasse_id($classe_id)
																->whereDepartment_id($department_id)
																->select('xmparticles.name as xmparticles_name','xmparticles.short_name as xmparticles_short_name','config_exam_particles.*','subjects.*','subjects.id as subjectID','xmparticles.id as xmparticles_id')
																->get();

			$classe_subject_ids= ClasseSubject::whereClasse_id($classe_id)
														->whereDepartment_id($department_id)
														->lists('subject_id');

			$result_exam_subs = ConfigExamParticle::join('subjects','subjects.id','=','config_exam_particles.subject_id')
												->whereClasse_id($classe_id)
												->whereDepartment_id($department_id)
												->whereIn('subjects.id',$classe_subject_ids)
												->selectRaw('*,sum(config_exam_particles.total) as Sub_Total')
												->orderBy('subjects.id')
												->groupBy('config_exam_particles.subject_id')
												->get();

			$parentsubjects = Subject::leftjoin('paper_subjects','paper_subjects.subject_id','=','subjects.id')
											->leftjoin('parent_subjects','parent_subjects.id','=','paper_subjects.parentsubject_id')
											->leftjoin('config_exam_particles','config_exam_particles.subject_id','=','subjects.id')
											->whereClasse_id($classe_id)
											->whereIn('subjects.id',$classe_subject_ids)
											->whereDepartment_id($department_id)
											->orderBy('subjects.id')
											->selectRaw('DISTINCT  IFNULL(parent_subjects.name, subjects.name)  SubjectName,IFNULL(parent_subjects.short_name,subjects.short_name) SubShortName, IFNULL(paper_subjects.parentsubject_id,subjects.id) SubjectID')
											->get();

			$xmparticles = Xmparticle::where('status',1)->get();
			$school = School::whereId(Session::get('school_id'))->first();

			// Check School Database
			$template_transcript = "exam.transcript.transcript";
			if ($school->database == 'easysch2_rglhs') {
				$template_transcript = "exam.transcript.labtranscript";
			}
			elseif ($school->database == 'easysch2_skhscl') {
				$template_transcript = 'exam.transcript.ssctranscript';
			}
			// elseif ($school->database == 'easysch2_pnschool') {
			// 	$template_transcript = 'exam.transcript.pntranscript';
			// }
			

		  $logo_path = ltrim($school->logo, '/');
		  $school_logo = "<img src='" . $logo_path . "' class='logo'/>";
		  $logo_path = explode('/', $logo_path);

		  include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
		 	$mpdf = new mPDF();
		 	$mpdf->allow_charset_conversion = true;
		  $mpdf->charset_in = 'UTF-8';

		  if ($school->database == 'easysch2_skhscl' || $school->database == 'easysch2_pnschool') {
		   $mpdf->AddPage('L');
		  }
		  else
		  {
		    $mpdf->AddPage('L');
		  }

		  $mpdf->SetFont('siyamrupali', 'R', 10);
		  if ($school->database == 'easysch2_skhscl') {
		    $mpdf->SetHTMLFooter('<div width="100%" style="text-align:left; width:100%;padding-top:20px;margin-top:10px;">
	      <div style=" width:15%; float:left;border-collapse: collapse;border-top:1px solid #000; display:inline-block; text-align:center; font-weight: 500;" class="subtitles"><strong>Class Teacher</strong></div>
	      <div class="subtitles" style=" width:75%; float:left;display:inline-block; text-align:center; font-size: 10px;">*For optional subject, obtained marks & GPA will be calculated by deducting 40/80 marks & GP 2.0 accordingly.</div>
	      <div class="subtitles" style=" width:10%; float:left;border-collapse: collapse;border-top:1px solid #000; display:inline-block; text-align:center; font-weight: 700;"><strong>' . $school->highest_post . '</strong></div>
	       <div width="100%" style="text-align:center; width:100%;padding-top:0px;">
	      <div style=" width:100%; border-collapse: collapse;border-top:1px solid #ccc; display:inline-block; text-align:center; color:blue;font-size:10px; padding-top:5px;" class="subtitles">এই ফলাফল পত্রটি সাময়িক ব্যবস্থাপত্র মাত্র। বিশেষ করে যারা অনলাইনে ফলাফল দেখতে অসমর্থ বা অনভ্যস্ত তাদের জন্য। সাংবৎসরিক ফলাফল পত্র স্থায়ী ব্যবস্থাপত্র হিসেবে গণ্য।</div>
	      </div>
		    </div>');
		  }
		  else
		  {
			  $mpdf->SetHTMLFooter('<div width="100%" style="text-align:left; width:100%;padding-top:20px;margin-top:20px;">
		      <div style=" width:10%; float:left;border-collapse: collapse;border-top:1px solid #000; display:inline-block; text-align:center; font-weight: 700;" class="subtitles"><strong>Guardian</strong></div>
		      <div style=" width:30%; float:left;" class="subtitles">&nbsp;</div>
		      <div class="subtitles" style=" width:15%; float:left; float:left;border-collapse: collapse;border-top:1px solid #000; display:inline-block; text-align:center; font-weight: 700;"><strong>Class Teacher</strong></div>
		      <div style=" width:30%; float:left;" class="subtitles">&nbsp;</div>
		      <div class="subtitles" style=" width:12%; float:left;border-collapse: collapse;border-top:1px solid #000; display:inline-block; text-align:center; font-weight: 700;"><strong>' . $school->highest_post . '</strong></div>
		       <div width="100%" style="text-align:center; width:100%;padding-top:0px;">
		      <div style=" width:100%; border-collapse: collapse;border-top:1px solid #ccc; display:inline-block; text-align:center; color:blue;font-size:10px; padding-top:5px;" class="subtitles">Powered by: raj IT Solutions Ltd. (An ISO 9001:2015 Certified Company).</div>
		      </div>
		    </div>');
			}
		  $mpdf->WriteHTML(View::make($template_transcript)->withAcademic_infos($academic_infos)->withAcademic_year($academic_year)->withSubjects($subjects)->withSchool($school)->withLogo_path($logo_path)->withExam_id($exam_id)->withResult_merit_sections($result_merit_sections)->withResult_merit_class($result_merit_class)->withXmparticles($xmparticles)->withResult_exam_subs($result_exam_subs)->withClasse_id($classe_id)->withSection_id($section_id)->withParentsubjects($parentsubjects));
		 	$mpdf->Output('transcript.pdf', 'D');

		} // End When Single Exam Is Selected
		else
		{
			$ClasseExams_ids = ClasseExam::whereClasse_id($classe_id)->lists('exam_id');
			$exam_lists= Exam::whereIn('id',$ClasseExams_ids)->orderBy('id','ASC')->get();
			$result_merit_sections = ResultFinal::join('academic_infos','academic_infos.id','=','result_finals.academicinfo_id')
														->join('students','students.id','=','academic_infos.student_id')
	                          ->where('academic_infos.section_id','=',$section_id)
	                          ->where('academic_infos.classe_id','=',$classe_id)
	                          ->where('result_finals.exam_id','=',0)
	                          ->where('academic_infos.academic_year','=',$academic_year)
	                          ->selectRaw('*')
	                          ->orderBy('result_finals.accumulate_gpa','DSC')  
	                      		->orderBy('result_finals.total_mark','DSC')
	                      		->orderBy('academic_infos.roll','ASC')
	                          ->get();
	    
			// return $result_merit_sections;
	    $result_merit_class = ResultFinal::join('academic_infos','academic_infos.id','=','result_finals.academicinfo_id')
	                        ->where('academic_infos.classe_id','=',$classe_id)
	                        ->where('result_finals.exam_id','=',$exam_id)
	                        ->where('academic_infos.academic_year','=',$academic_year)
	                        ->selectRaw('*')
	                        ->orderBy('result_finals.gpa','DSC')
	                        ->orderBy('result_finals.total_mark','DSC')
	                        ->orderBy('academic_infos.roll','ASC')
	                        ->get();

	     $result_exam_sub_particles = ConfigExamParticle::join('xmparticles','xmparticles.id','=','config_exam_particles.xmparticle_id')
																->join('subjects','subjects.id','=','config_exam_particles.subject_id')
																->whereClasse_id($classe_id)
																->whereDepartment_id($department_id)
																->select('xmparticles.name as xmparticles_name','xmparticles.short_name as xmparticles_short_name','config_exam_particles.*','subjects.*','subjects.id as subjectID','xmparticles.id as xmparticles_id')
																->get();

			$classe_subject_ids= ClasseSubject::whereClasse_id($classe_id)
														->whereDepartment_id($department_id)
														->lists('subject_id');

			$result_exam_subs = ConfigExamParticle::join('subjects','subjects.id','=','config_exam_particles.subject_id')
												->whereClasse_id($classe_id)
												->whereDepartment_id($department_id)
												->whereIn('subjects.id',$classe_subject_ids)
												->selectRaw('*,sum(config_exam_particles.total) as Sub_Total')
												->groupBy('config_exam_particles.subject_id')
												->get();

			$parentsubjects = Subject::leftjoin('paper_subjects','paper_subjects.subject_id','=','subjects.id')
								->leftjoin('parent_subjects','parent_subjects.id','=','paper_subjects.parentsubject_id')
								->leftjoin('config_exam_particles','config_exam_particles.subject_id','=','subjects.id')
								->whereIn('subjects.id',$classe_subject_ids)
								->whereClasse_id($classe_id)
								->whereDepartment_id($department_id)
								->orderBy('subjects.id')
								->selectRaw('DISTINCT  IFNULL(parent_subjects.name, subjects.name)  SubjectName,IFNULL(parent_subjects.short_name,subjects.short_name) SubShortName, IFNULL(paper_subjects.parentsubject_id,subjects.id) SubjectID')
								->get();

			$xmparticles = Xmparticle::where('status',1)->get();
			$school = School::whereId(Session::get('school_id'))->first();
			$template_transcript = "exam.transcript.PdfTranscriptAll";
			if ($school->database == 'easysch2_skhscl') {
		    $template_transcript = 'exam.transcript.ssctranscriptAll';
		  }
		  if ($school->database == 'easysch2_rglhs') {
		  	$template_transcript = 'exam.transcript.lab_final_transcript';
		  }

		  $logo_path = ltrim($school->logo, '/');
		  $school_logo = "<img src='" . $logo_path . "' class='logo'/>";
		  $logo_path = explode('/', $logo_path);

		  include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
		 	$mpdf = new mPDF();
		 	if ($school->database == 'easysch2_brscl') {
    		   $mpdf = new mPDF('utf-8', array(216,356));
    		  }
		 	$mpdf->allow_charset_conversion = true;
		  $mpdf->charset_in = 'UTF-8';

		  if ($school->database == 'easysch2_skhscl') {
		   $mpdf->AddPage('P','','','','',10,10,5,10,0,5);
		  }
		  else
		  {
		    $mpdf->AddPage('L');
		  }

		  if ($school->database == 'easysch2_skhscl') {
		    $mpdf->SetHTMLFooter('<div width="100%" style="text-align:left; width:100%;padding-top:20px;margin-top:10px;">
	      <div style=" width:15%; float:left;border-collapse: collapse;border-top:1px; display:inline-block; text-align:center; font-weight: 500;" class="subtitles">&nbsp;</div>
	      <div class="subtitles" style=" width:75%; float:left;display:inline-block; text-align:center; font-size: 10px;">*For optional subject, obtained marks & GPA will be calculated by deducting 40/80 marks & GP 2.0 accordingly.</div>
	      <div class="subtitles" style=" width:10%; float:left;border-collapse: collapse;border-top:1px solid #000; display:inline-block; text-align:center; font-weight: 700;"><strong>' . $school->highest_post . '</strong></div>
	       <div width="100%" style="text-align:center; width:100%;padding-top:0px;">
		    </div>');
		  }
		  else
		  {
			  $mpdf->SetHTMLFooter('<div width="100%" style="text-align:left; width:100%;padding-top:20px;margin-top:20px;">
		      <div style=" width:10%; float:left;border-collapse: collapse;border-top:1px solid #000; display:inline-block; text-align:center; font-weight: 700;" class="subtitles"><strong>Guardian</strong></div>
		      <div style=" width:35%; float:left;" class="subtitles">&nbsp;</div>
		      <div class="subtitles" style=" width:15%; float:left; float:left;border-collapse: collapse;border-top:1px solid #000; display:inline-block; text-align:center; font-weight: 700;"><strong>Class Teacher</strong></div>
		      <div style=" width:30%; float:left;" class="subtitles">&nbsp;</div>
		      <div class="subtitles" style=" width:10%; float:left;border-collapse: collapse;border-top:1px solid #000; display:inline-block; text-align:center; font-weight: 700;"><strong>' . $school->highest_post . '</strong></div>
		       <div width="100%" style="text-align:center; width:100%;padding-top:0px;">
		      <div style=" width:100%; border-collapse: collapse;border-top:1px solid #ccc; display:inline-block; text-align:center; color:blue;font-size:10px; padding-top:5px;" class="subtitles">Powered by: raj IT Solutions Ltd. (An ISO 9001:2015 Certified Company).</div>
		      </div>
		    </div>');
			}
		  $mpdf->WriteHTML(View::make($template_transcript)->withAcademic_infos($academic_infos)->withAcademic_year($academic_year)->withSubjects($subjects)->withSchool($school)->withLogo_path($logo_path)->withExam_id($exam_id)->withResult_merit_sections($result_merit_sections)->withResult_merit_class($result_merit_class)->withXmparticles($xmparticles)->withResult_exam_subs($result_exam_subs)->withClasse_id($classe_id)->withSection_id($section_id)->withParentsubjects($parentsubjects)->withExam_lists($exam_lists));
		 	$mpdf->Output('final-transcript.pdf', 'D');

		}


	}


	public function generate() {

		$academic_info_ids = [];

		$academic_year = Input::get('academic_year');
		$classe_id = Input::get('classe_id');
		$class = Classe::whereId($classe_id)->first();
		$class_percentage_rule = 33;
		$percentage_pass_value = PassPercentageValue::whereClasse_id($class->id)->pluck('percentage_pass_val');
		if(isset($percentage_pass_value)) :
			$class_percentage_rule = $percentage_pass_value;
		endif;
		if($class->meritlist == 1) :
			$based = 'Mark Based';
		elseif($class->meritlist == 2) :
			$based = 'GPA Based';
		else :
			$based = 'Mark Based';
		endif;
		$department_id = Input::get('department_id');
		$section_id = Input::get('section_id');
		$exam_id = Input::get('exam_id');

    $subjects = Subject::join('classe_subject', 'classe_subject.subject_id', '=', 'subjects.id')
								->where(function($query) use ($classe_id, $department_id) {

									if(isset($classe_id) && $classe_id != '') :
										$query->whereClasse_id($classe_id);
									endif;

									if(isset($department_id) && $department_id != '') :
										$query->whereDepartment_id($department_id);
									endif;

								})->select('subjects.*')->orderBy('id')->get();

		// What are those students
		$academic_infos = AcademicInfo::where(function($query) use ($academic_year,$classe_id, $department_id, $section_id) {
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
										})->orderBy('roll')->get();

		foreach($academic_infos as $academic_info) :
			$field_name = 'academicinfo-' . $academic_info->id;
			if($academic_info->id == Input::get($field_name)) :
				$academic_info_ids[] = $academic_info->id;
			endif;
		endforeach;

		if(count($academic_info_ids) == 0) :
			$error_message = 'You have not requested any student transcript';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;

		if(count($academic_info_ids) > 10) :
			$error_message = 'You have requested more than 10 students transcript at a time!';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;

		$master_content = '';
		$total_student = count($academic_info_ids);
		$single_student = 0;

		// If single exam is selected
		if($exam_id != 0) :

			foreach($academic_info_ids as $academic_info_id) :

				$single_student++;

				$academic_info = AcademicInfo::whereId($academic_info_id)->first();
				$student_subjects = [];
				foreach($subjects as $subject) :

					$configmark_id = ConfigMark::whereAcademic_year($academic_year)
												->whereClasse_id($classe_id)
												->whereDepartment_id($department_id)
												->whereSection_id($academic_info->section_id)
												->whereExam_id($exam_id)
												->whereSubject_id($subject->id)
												->pluck('id');

					$mark_exists = Mark::whereConfigmark_id($configmark_id)
										->whereAcademicinfo_id($academic_info->id)
										->count();

					if($mark_exists > 0) :
						$student_subjects[] = $subject->id;
					endif;
				endforeach;

				$xmparticle_count = Xmparticle::where('status',1)->count();
				$xmparticles = Xmparticle::where('status',1)->get();

				$school = School::whereId(Session::get('school_id'))->first();

				$uncount_sub = UncountSubject::whereClasse_id($classe_id)->whereDepartment_id($department_id)->get();

				$uncount_sub_exit = UncountSubject::whereClasse_id($classe_id)->whereDepartment_id($department_id)->count();
				// return $uncount_sub;

				$student_total_mark = Mark::join('config_marks', 'marks.configmark_id', '=', 'config_marks.id')
													->where(function($query) use ($academic_info, $exam_id) {

														if(isset($academic_info) && $academic_info !='') :
															$query->whereAcademicinfo_id($academic_info->id);
														endif;

														if(isset($exam_id) && $exam_id != '') :
															$query->whereExam_id($exam_id);
														endif;
													})->sum('converted_mark');
													// })->sum('mark');

					// return $student_total_mark;

				$un_cat_total_mark = 0;
				$un_sub_gpa = 0;
				$uncount_sub_count = 0;
				if($uncount_sub_exit > 0) :
					foreach ($uncount_sub as $value) :
						$uncount_sub_count++;
						$unct = ConfigMark::whereAcademic_year($academic_info->academic_year)
		    									->whereClasse_id($academic_info->classe_id)
		    									->whereDepartment_id($academic_info->department_id)
		    									->whereSection_id($academic_info->section_id)
		    									->whereExam_id($exam_id)
		    									->whereSubject_id($value->subject_id)
		    									->first();
						$unmark = Mark::whereAcademicinfo_id($academic_info->id)
			        							->whereConfigmark_id($unct->id)
			        							->sum('converted_mark');
	        	$un_sub_total = ConfigExamParticle::whereClasse_id($academic_info->classe_id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($value->subject_id)->get();
			        	// return $un_sub_total;
	        	$this_tot = 0;
	        	foreach ($un_sub_total as $val) :
	        		$this_tot += $val->particle_convert;
	        	endforeach;
	        	// return $this_tot;
	        	$un_sub_gpa_list = Esm::gradePoint($unmark, $this_tot);
	        	$un_sub_gpa += $un_sub_gpa_list['point'];
	        	$un_cat_total_mark += $unmark;

				    endforeach;
			    endif;
					// return $uncount_sub_count.' '.$un_sub_gpa;

				// Calculate Optional
				$minus_value = 0;
				if($class->has_optional_subject == 1) :
					$fourth_subject_id = FourthSubject::whereAcademicinfo_id($academic_info->id)->pluck('subject_id');

					if(isset($fourth_subject_id) && in_array($fourth_subject_id, $student_subjects)) :
						$this_total_mark = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department_id)->whereSubject_id($fourth_subject_id)->sum('particle_convert');
		    			$config_4th = ConfigMark::whereAcademic_year($academic_info->academic_year)
		    									->whereClasse_id($academic_info->classe_id)
		    									->whereDepartment_id($academic_info->department_id)
		    									->whereSection_id($academic_info->section_id)
		    									->whereExam_id($exam_id)
		    									->whereSubject_id($fourth_subject_id)
		    									->first();
						$this_subject_total = Mark::whereAcademicinfo_id($academic_info->id)
			        							->whereConfigmark_id($config_4th->id)
			        							->sum('converted_mark');
						$is_it_paper = PaperSubject::whereSubject_id($fourth_subject_id)->count();
						if($is_it_paper == 0) :
							$fourty_percent = $this_total_mark * (40/100);
							if($this_subject_total <= $fourty_percent) :
								$minus_value = $this_subject_total;
							endif;
							if($this_subject_total > $fourty_percent) :
								$minus_value = $fourty_percent;
							endif;
						endif;

						if($is_it_paper > 0) :
							$parent_id = PaperSubject::whereSubject_id($fourth_subject_id)->pluck('parentsubject_id');
							$paper_subjects = PaperSubject::whereParentsubject_id($parent_id)->get();
							$get_total_paper = 0;
							$paper_total = 0;
							foreach($paper_subjects as $paper_subject) :
								$paper_config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department_id)->whereSection_id($academic_info->section_id)->whereExam_id($exam_id)->whereSubject_id($paper_subject->subject_id)->first();
								$this_paper_mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($paper_config_mark->id)->sum('converted_mark');
								$this_paper_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department_id)->whereSubject_id($paper_subject->subject_id)->sum('particle_convert');
								$get_total_paper += $this_paper_mark;
								$paper_total += $this_paper_total;
							endforeach;
							$fourty_percent = $paper_total * (40/100);
							if($get_total_paper <= $fourty_percent) :
								$minus_value = $get_total_paper;
							endif;
							if($get_total_paper > $fourty_percent) :
								$minus_value = $fourty_percent;
							endif;
						endif;
					endif;
				endif;
				// End Calculation Optional

				$student_total_mark = $student_total_mark - $minus_value - $un_cat_total_mark;

				// Calculate Section Position and Overall Position
				$section_position = '';
				$overall_position = '';

				$section_config_merit = ConfigMerit::whereAcademic_year($academic_year)
														 ->whereClasse_id($classe_id)
														 ->whereDepartment_id($department_id)
														 ->whereSection_id($academic_info->section_id)
														 ->whereExam_id($exam_id)
														 ->first();

				$sections = ClasseSection::whereClasse_id($classe_id)->whereDepartment_id($department_id)->get();
				$config_merit_ids = [];
				foreach($sections as $section) :
					$config_merit_id = ConfigMerit::whereAcademic_year($academic_year)
													 ->whereClasse_id($classe_id)
													 ->whereDepartment_id($department_id)
													 ->whereSection_id($section->section_id)
													 ->whereExam_id($exam_id)
													 ->pluck('id');
					if(isset($config_merit_id)) :
						$config_merit_ids[] = $config_merit_id;
					endif;
				endforeach;

				if(isset($section_config_merit)) :
					$student_merit = Merit::whereConfigmerit_id($section_config_merit->id)
										  ->whereAcademicinfo_id($academic_info->id)
										  ->first();

					if(isset($student_merit)) :
						if($class->meritlist == 1) :
							$merits = Merit::join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
											->whereConfigmerit_id($section_config_merit->id)
											->orderBy('pass', 'DESC')
											->orderBy('total_mark', 'DESC')
											->orderBy('gpa', 'DESC')
											->orderBy('roll')
											->select('merits.*')
											->get();
							$merits_array = $merits->toArray();
							$section_position = array_search($academic_info->id, array_column($merits_array, 'academicinfo_id')) + 1;
							$section_position = str_pad($section_position, 2, 0, STR_PAD_LEFT);

							if($sections->count() == count($config_merit_ids)) :
								$overall_merits = Merit::join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
														->whereIn('configmerit_id',$config_merit_ids)
														->orderBy('pass', 'DESC')
														->orderBy('total_mark', 'DESC')
														->orderBy('gpa', 'DESC')
														->orderBy('roll')
														->select('merits.*')
														->get();
								$overall_merits_array = $overall_merits->toArray();
								$overall_position = array_search($academic_info->id, array_column($overall_merits_array, 'academicinfo_id')) + 1;
								$overall_position = str_pad($overall_position, 2, 0, STR_PAD_LEFT);
							endif;
						elseif($class->meritlist == 2) :
							$merits = Merit::join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
											->whereConfigmerit_id($section_config_merit->id)
											->orderBy('pass', 'DESC')
											->orderBy('gpa', 'DESC')
											->orderBy('total_mark', 'DESC')
											->orderBy('roll')
											->select('merits.*')
											->get();
							$merits_array = $merits->toArray();
							$section_position = array_search($academic_info->id, array_column($merits_array, 'academicinfo_id')) + 1;
							$section_position = str_pad($section_position, 2, 0, STR_PAD_LEFT);

							if($sections->count() == count($config_merit_ids)) :
								$overall_merits = Merit::join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
																->whereIn('configmerit_id',$config_merit_ids)
																->orderBy('pass', 'DESC')
																->orderBy('gpa', 'DESC')
																->orderBy('total_mark', 'DESC')
																->orderBy('roll')
																->select('merits.*')
																->get();
								$overall_merits_array = $overall_merits->toArray();
								$overall_position = array_search($academic_info->id, array_column($overall_merits_array, 'academicinfo_id')) + 1;
								$overall_position = str_pad($overall_position, 2, 0, STR_PAD_LEFT);
							endif;
						else :
							$merits = Merit::join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
											->whereConfigmerit_id($section_config_merit->id)
											->orderBy('pass', 'DESC')
											->orderBy('total_mark', 'DESC')
											->orderBy('gpa', 'DESC')
											->orderBy('roll')
											->select('merits.*')
											->get();
							$merits_array = $merits->toArray();
							$section_position = array_search($academic_info->id, array_column($merits_array, 'academicinfo_id')) + 1;
							$section_position = str_pad($section_position, 2, 0, STR_PAD_LEFT);

							if($sections->count() == count($config_merit_ids)) :
								$overall_merits = Merit::join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
														->whereIn('configmerit_id',$config_merit_ids)
														->orderBy('pass', 'DESC')
														->orderBy('total_mark', 'DESC')
														->orderBy('gpa', 'DESC')
														->orderBy('roll')
														->select('merits.*')
														->get();
								$overall_merits_array = $overall_merits->toArray();
								$overall_position = array_search($academic_info->id, array_column($overall_merits_array, 'academicinfo_id')) + 1;
								$overall_position = str_pad($overall_position, 2, 0, STR_PAD_LEFT);
							endif;
						endif; // Class Merit List 1,2 or else
					endif; // Student Has Merit
				endif; // Section Merit Published

				// Transcript Marks Table
       	$table = "<table border='1' cellspacing='0' cellpadding='2' class='marks-table'>";

        $student_total_subject = count($student_subjects);

        $title_colspan = ($xmparticle_count*2)+5;

        $mark_dist = $xmparticle_count;
        $xmparticle_span = 0;
        $rest_span = 2;
        if($xmparticle_count <= 7) :
        	$mark_dist = $xmparticle_count * 2;
        	$xmparticle_span = 2;
        	$rest_span = 3;
        endif;

		    $table .="
		        	<tr>
		        		<th rowspan=" . $rest_span . ">Subject</th>
		        		<th rowspan=" . $rest_span . ">Exam Mark</th>
		        		<th colspan=" . $mark_dist . ">Marks Distribution</th>
		        		<th rowspan=" . $rest_span . ">Sub Total</th>
		        		<th rowspan=" . $rest_span . ">Subject Mark</th>
		        		<th rowspan=" . $rest_span . ">Top Mark</th>
		            <th rowspan=" . $rest_span . ">Total Mark</th>
		        	</tr><tr>";

				foreach($xmparticles as $xmparticle) :
					    $table .= "<th colspan=" . $xmparticle_span . ">" . $xmparticle->name . "</th>";
				endforeach;

        $table .= "</tr>";

        if($xmparticle_count <= 7) :
        	$table .= "<tr>";
	        foreach($xmparticles as $xmparticle) :
	        	$table .= "<th>Obtained</th><th>Highest<br>Total</th>";
	        endforeach;
	        $table .= "</tr>";
        endif;

        $row = 0;

		    	foreach($student_subjects as $student_subject) :
	    		  $this_mm_check = 0;
	    		  $this_mm = 0;
	    		  $this_mm2 = 0;
	    		  $this_mm3 = 0;

	          $row++;
						$config_mark = ConfigMark::whereAcademic_year($academic_info->academic_year)
												->whereClasse_id($academic_info->classe_id)
												->whereDepartment_id($academic_info->department_id)
												->whereSection_id($academic_info->section_id)
												->whereExam_id($exam_id)
												->whereSubject_id($student_subject)
												->first();

            $pick_config_marks = ConfigMark::whereAcademic_year($academic_info->academic_year)
                                            ->whereClasse_id($academic_info->classe_id)
                                            ->whereDepartment_id($academic_info->department_id)
                                            ->whereExam_id($exam_id)
                                            ->whereSubject_id($student_subject)
                                            ->get();

	        	$fourth_mention = '';
	        	$is_it_fourth = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
	        	if($is_it_fourth > 0) :
	        		$fourth_mention = ' (4th)';
	        	endif;

            $subject_name = Subject::whereId($student_subject)->pluck('name');
            if(strlen($subject_name) > 17) :
							$subject_name = Subject::whereId($student_subject)->pluck('short_name');
            endif;

		    		$table .= "<tr>
		    			<td style='text-align: left'>" . $subject_name . $fourth_mention . "</td>";

						$subject_total = ConfigExamParticle::whereClasse_id($academic_info->classe_id)
															->whereDepartment_id($academic_info->department_id)
															->whereSubject_id($student_subject)
															->sum('total');

			   		$table .= "<td>" . $subject_total . "</td>";

		    		foreach($xmparticles as $xmparticle) :

              $this_particle_mark = Mark::whereAcademicinfo_id($academic_info->id)
                                          ->whereConfigmark_id($config_mark->id)
                                          ->whereXmparticle_id($xmparticle->id)
                                          ->pluck('mark');

              $this_particle_highest = Mark::whereConfigmark_id($config_mark->id)
                                          ->whereXmparticle_id($xmparticle->id)
                                          ->max('mark');
              $this_particle_converted_mark = Mark::whereConfigmark_id($config_mark->id)
				                                          ->whereXmparticle_id($xmparticle->id)
				                                          ->pluck('converted_mark');

              $highest_marks = [];
              foreach($pick_config_marks as $pick_config_mark) :
                $highest_marks[] = Mark::whereConfigmark_id($pick_config_mark->id)->whereXmparticle_id($xmparticle->id)->max('mark');
              endforeach;
              $this_particle_highest = max($highest_marks);
              $this_particle_total = ConfigExamParticle::whereClasse_id($academic_info->classe_id)
                                                      ->whereDepartment_id($academic_info->department_id)
                                                      ->whereSubject_id($student_subject)
                                                      ->whereXmparticle_id($xmparticle->id)
                                                      ->pluck('total');

							if(isset($this_particle_mark)) :
								$table .= "<td>" . $this_particle_mark ."</td>";
							else :
								$table .= "<td>-</td>";
							endif;
							// this_particle_highest
							if($xmparticle_count <= 7)
							{
	              if(isset($this_particle_total))
	              {
                  if(isset($this_particle_highest))
                  {
                    $table .= "<td>" . $this_particle_highest . " <br/> " . number_format($this_particle_total, 2, '.', '') . "</td>";
                  }
                else
                    $table .= "<td>-<br/> " . number_format($this_particle_total, 2, '.', '') . "</td>";
	              }
              	else
                	$table .= "<td>-</td>";
              }

		    		endforeach;

						$sum_mark = Mark::whereAcademicinfo_id($academic_info->id)
											->whereConfigmark_id($config_mark->id)
											->sum('converted_mark');
						$sum_org_mark = Mark::whereAcademicinfo_id($academic_info->id)
											->whereConfigmark_id($config_mark->id)
											->sum('mark');

						$this_mm = Mark::whereAcademicinfo_id($academic_info->id)
		                ->whereConfigmark_id($config_mark->id)
                    ->whereXmparticle_id(1)
                    ->pluck('converted_mark');
	          $this_mm2 = Mark::whereAcademicinfo_id($academic_info->id)
                      ->whereConfigmark_id($config_mark->id)
                      ->whereXmparticle_id(2)
                      ->pluck('converted_mark');
	          $this_mm_check = Mark::whereAcademicinfo_id($academic_info->id)
                          ->whereConfigmark_id($config_mark->id)
                          ->whereXmparticle_id(1)
                          ->pluck('mark');

          // Show Sub Total Mark
          if($this_mm != $this_mm_check) {

          	$this_mm3 = $this_mm + $this_mm2;

          	$school_code = 'test';
				    $school = School::whereId(Session::get('school_id'))->first();

				    if ($school->database == 'easysch2_helenabad2') {
						$table .= "<td>" .number_format((float)$this_mm3, 2, '.', '') . "</td>";
				    }
				    else
						$table .= "<td>" .number_format((float)$sum_org_mark, 2, '.', '') . "</td>";
					}
					else
					$table .= "<td>" .'-' . "</td>";

					$this_mm = 0;

        	$table .= "<td>" .number_format((float)$sum_mark, 2, '.', ''). "</td>";

					$highest_subject_marks = [];

          foreach($pick_config_marks as $pick_config_mark) :
						$student_wise_marks = Mark::whereConfigmark_id($pick_config_mark->id)->groupBy('academicinfo_id')->get();

						foreach($student_wise_marks as $student_wise_mark) :
							$highest_subject_marks[] = $student_wise_mark->whereConfigmark_id($student_wise_mark->configmark_id)->whereAcademicinfo_id($student_wise_mark->academicinfo_id)->sum('converted_mark');
						endforeach;
          endforeach;

					$highest_subject_mark = max($highest_subject_marks);

					$table .= "<td>" .number_format((float)$highest_subject_mark, 2, '.', '') . "</td>";

            if($row == 1) :
              $table .= "<td rowspan=" . $student_total_subject . ">"
              	. round($student_total_mark) .
                "</td>";
            endif;

		    		$table .= "</tr>";
		    	endforeach;

		      $table .= "</table>";

	        // Student Info Table
					$student_table = "<table style='width: 67%' border='1' cellspacing='0' cellpadding='3' class='info'>
								<tr>
									<td><h4>Name:</h4></td>
									<td>" . $academic_info->student->name . "</td>
									<td><h4>Roll</h4></td>
									<td>" . $academic_info->roll . "</td>
								</tr>
								<tr>
									<td><h4>Shift:</h4></td>
									<td>" . $academic_info->shift->name . "</td>
									<td><h4>Class</h4></td>
									<td>" . $academic_info->classe->name . "</td>
								</tr>
								<tr>
									<td><h4>Section:</h4></td>
									<td>" . $academic_info->section->name . "</td>
									<td><h4>Group</h4></td>
									<td>" . $academic_info->department->name . "</td>
								</tr>
								<tr>
									<td><h4>Obtained Marks:</h4></td>
									<td>" . round($student_total_mark) . "</td>
									<td><h4>Position<br/>(" . $based . ")</h4></td>
									<td>
										Section: " . $section_position . "<br/>
										Overall: " . $overall_position . "
									</td>
								</tr>
							 </table>";

					// GPA Table
		       	$gpa_table = "<h4>" . Exam::whereId($exam_id)->pluck('name') . " GPA</h4>" .
		       	"<table border='1' cellspacing='0' cellpadding='2' class='gpa'><tr>";

		        $parent_subject_list = [];
		        $this_student_fails = [];
		        $this_student_points = 0;
		        $subject_count = 0;


		        foreach($student_subjects as $student_subject) :

		        	$uncount_sub_cnt = UncountSubject::whereClasse_id($classe_id)->whereDepartment_id($department_id)->wheresubject_id($student_subject)->count();

	            $is_it_paper = PaperSubject::whereSubject_id($student_subject)->count();

		        	$fourth_mention = '';
		        	$is_it_fourth = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
		        	if($is_it_fourth > 0) :
		        		$fourth_mention = ' (4th)';
		        	endif;

	            if($is_it_paper > 0) :

								$paper_subject = PaperSubject::whereSubject_id($student_subject)->first();
								$parent_subject_id = $paper_subject->parentsubject_id;
								$parent_subject = ParentSubject::find($parent_subject_id);
								$this_counted_before = in_array($parent_subject->name, $parent_subject_list);

								if($this_counted_before == false) :
								    $gpa_table .= "<th>" . $parent_subject->name . $fourth_mention . "</th>";
								endif;

								$parent_subject_list[] = $parent_subject->name;

	            else :

		            $subject_name = Subject::whereId($student_subject)->pluck('name');
		            if(strlen($subject_name) > 17) :
									$subject_name = Subject::whereId($student_subject)->pluck('short_name');
		            endif;

                $gpa_table .= "<th>" . $subject_name . $fourth_mention . "</th>";
	            endif;
		        endforeach;

		        $gpa_table .= "<th>GPA</th></tr><tr>";

					$parent_subject_list = [];

		        foreach($student_subjects as $student_subject) :

		          $is_it_paper = PaperSubject::whereSubject_id($student_subject)->count();
		        	$uncount_sub_cnt = UncountSubject::whereClasse_id($classe_id)->whereDepartment_id($department_id)->wheresubject_id($student_subject)->count();

	            if($is_it_paper == 0) :

                $this_subject_fails = [];
                $this_subject_total = 0;
                $subject_total = 0;
                $this_subject_has = 1;

                $this_total_mark = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($student_subject)->sum('particle_convert');
                $this_subject_particles = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($student_subject)->get();
                $config_mark = ConfigMark::whereAcademic_year($academic_info->academic_year)->whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSection_id($academic_info->section_id)->whereExam_id($exam_id)->whereSubject_id($student_subject)->first();

		               // return  $this_total_mark;
                $fourth_subject_class = '';
                if($class->has_optional_subject == 1) :
                    $this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
                    if($this_is_optional > 0) :
                        $fourth_subject_class = 'fourth-subject';
                    endif;
                endif;

                foreach($this_subject_particles as $this_subject_particle) :

                  $pass_mark = $this_subject_particle->pass_particle_convert;
                  $mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($config_mark->id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->first();
                  if($mark->converted_mark != '' || $mark->converted_mark == 0) :
                  	if($uncount_sub_cnt != 1) :
                      if($mark->converted_mark < $pass_mark) :
                          if($fourth_subject_class == '') :
                              $this_student_fails[] = 'fail';
                          endif;
                          $this_subject_fails[] = 'fail';
                      endif;
                    endif;

                    if(is_numeric($mark->converted_mark)) :
                        $this_subject_total += $mark->converted_mark;
                        $subject_total += $this_subject_particle->particle_convert;
                    endif;

                  else :

                    $this_subject_has = 0;
                  endif;
                endforeach;

                if($this_subject_has == 1) :

                  if($fourth_subject_class == '') :
                      $subject_count++;
                      $passing_limit = floor(($subject_total * $class_percentage_rule)/100);
                      if($uncount_sub_cnt != 1) :
                        if($this_subject_total < $passing_limit) :
                            $this_student_fails[] = 'fail';
                            $this_subject_fails[] = 'fail';
                        endif;
                      endif;
                  endif;

                  if(count($this_subject_fails) > 0) :
                      $this_subject_total = 0;
                  endif;

                  $grade_point = Esm::gradePoint(round($this_subject_total), round($this_total_mark));
                  $show_single_point = $grade_point['point'];
                 // return  $uncount_sub_cnt.' '.$this_subject_total.''.$passing_limit;

                  //Calculate Optional
                  if($class->has_optional_subject == 1) :
                    $this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
                    if($this_is_optional > 0) :

                        $fourty_percent = $this_total_mark * (40/100);

                        $fourty_percent_grade_point = Esm::gradePoint($fourty_percent, $this_total_mark);

                        $minus_point = $fourty_percent_grade_point['point'];

                        if($grade_point['point'] <= $minus_point) :
                            $grade_point['point'] = 0;
                        endif;

                        if($grade_point['point'] > $minus_point) :
                            $grade_point['point'] = $grade_point['point'] - $minus_point;
                        endif;
                    endif;
                  endif;

                  $this_student_points += $grade_point['point'];
                endif;

	                $fail_class = '';
	                if(count($this_subject_fails) > 0) :
	                    $fail_class = 'red';
	                endif;

	                if($this_subject_has == 1) :
	                    $gpa_table .= "<td>" . $grade_point['grade'] . "<br/>(" . $show_single_point . ")</td>";
	                endif;

		            else :

	                $fourth_subject_class = '';
	                if($class->has_optional_subject == 1) :

	                    $this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
	                    if($this_is_optional > 0) :
	                        $fourth_subject_class = 'fourth-subject';
	                    endif;

	                    if($this_is_optional == 0) :
	                        $parent_id = PaperSubject::whereSubject_id($student_subject)->pluck('parentsubject_id');
	                        $rest_papers = PaperSubject::whereParentsubject_id($parent_id)->where('subject_id', '!=', $student_subject)->get();
	                        foreach($rest_papers as $rest_paper) :
	                            $this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($rest_paper->subject_id)->count();
	                            if($this_is_optional > 0) :
	                                $fourth_subject_class = 'fourth-subject';
	                                break;
	                            endif;
	                        endforeach;
	                    endif;
	                endif;

	                $paper_subject = PaperSubject::whereSubject_id($student_subject)->first();
	                $parent_subject_id = $paper_subject->parentsubject_id;
	                $parent_subject = ParentSubject::find($parent_subject_id);
	                $this_counted_before = in_array($parent_subject->name, $parent_subject_list);

		                if($this_counted_before == false) :

		                    $this_subject_fails = [];
		                    $this_subject_total = 0;
		                    $this_subject_total_mark = 0;
		                    $this_subject_has = 1;
		                    $papers_no = 0;

		                    foreach($student_subjects as $call_subject) :

	                        $is_this_paper = PaperSubject::whereSubject_id($call_subject)
                                        ->whereParentsubject_id($parent_subject_id)
                                        ->count();

		                        if($is_this_paper > 0) :

	                            $this_total_mark = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($call_subject)->sum('particle_convert');

	                            $this_subject_total_mark += $this_total_mark;
	                            $this_subject_particles = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($call_subject)->get();

	                            $config_mark = ConfigMark::whereAcademic_year($academic_info->academic_year)->whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSection_id($academic_info->section_id)->whereExam_id($exam_id)->whereSubject_id($call_subject)->first();

	                            foreach($this_subject_particles as $this_subject_particle) :

                                $pass_mark = $this_subject_particle->pass_particle_convert;
                                $mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($config_mark->id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->first();

                                if($mark->converted_mark == 0 || $mark->converted_mark != '') :

                                  $particle_total_mark = 0;
                                  $particle_total_pass = 0;
                                  $particle_total_total = 0;
                                  $particular_xmparticle = $this_subject_particle->xmparticle_id;

                                  foreach($student_subjects as $subject_find) :

                                    $is_this_calculative = PaperSubject::whereSubject_id($subject_find)->whereParentsubject_id($parent_subject_id)->count();

                                    if($is_this_calculative > 0) :

                                      $pick_config_mark = ConfigMark::whereAcademic_year($academic_info->academic_year)->whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSection_id($academic_info->section_id)->whereExam_id($exam_id)->whereSubject_id($subject_find)->first();

                                      $pick_mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($pick_config_mark->id)->whereXmparticle_id($particular_xmparticle)->first();

                                      $pick_xmparticle = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($subject_find)->whereXmparticle_id($particular_xmparticle)->first();

                                      if(isset($pick_mark) && isset($pick_xmparticle)) :
                                        $particle_total_mark += $pick_mark->converted_mark;
                                        $particle_total_pass += $pick_xmparticle->pass_particle_convert;
                                        $particle_total_total += $pick_xmparticle->particle_convert;
                                      endif;
                                    endif;
                                  endforeach;

                                  $paper_sumpass_particle = floor(($particle_total_total * $class_percentage_rule)/100);
                                  if($uncount_sub_cnt != 1) :
                                    if($particle_total_mark < $paper_sumpass_particle) :
                                        $this_student_fails[] = 'fail';
                                        $this_subject_fails[] = 'fail';
                                    endif;
                                  endif;

                                  if(is_numeric($mark->converted_mark)) :
                                      $this_subject_total += $mark->converted_mark;
                                  endif;

                                else :

                                  $this_subject_has = 0;

                                endif;

	                            endforeach;

		                            $papers_no++;

		                        endif;

		                    endforeach;

		                    if($this_subject_has == 1) :

	                        if($fourth_subject_class == '') :
	                            $subject_count++;
	                        endif;

	                        if(count($this_subject_fails) > 0) :
	                            $this_subject_total = 0;
	                        endif;
	                        // return $this_subject_total.' '.$this_subject_total_mark;
	                        $grade_point = Esm::gradePoint(round($this_subject_total), round($this_subject_total_mark));
	                        $show_single_point = $grade_point['point'];

	                        // Calculate Optional
	                        if($class->has_optional_subject == 1) :

                            if($this_is_optional > 0) :

                              $parent_id = PaperSubject::whereSubject_id($student_subject)->pluck('parentsubject_id');
                              $paper_subjects = PaperSubject::whereParentsubject_id($parent_id)->get();

                              $paper_total = 0;
                              foreach($paper_subjects as $paper_subject) :
                                $paper_config_mark = ConfigMark::whereAcademic_year($academic_info->academic_year)->whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSection_id($academic_info->section_id)->whereExam_id($exam_id)->whereSubject_id($paper_subject->subject_id)->first();
                                $this_paper_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($paper_subject->subject_id)->sum('particle_convert');
                                $paper_total += $this_paper_total;
                              endforeach;

                              $fourty_percent = $paper_total * (40/100);
                              $fourty_percent_grade_point = Esm::gradePoint($fourty_percent, $paper_total);
                              $minus_point = $fourty_percent_grade_point['point'];

                              if($grade_point['point'] <= $minus_point) :
                                  $grade_point['point'] = 0;
                              endif;

                              if($grade_point['point'] > $minus_point) :
                                  $grade_point['point'] = $grade_point['point'] - $minus_point;
                              endif;
                            endif;
	                        endif;

		                      $this_student_points += $grade_point['point'];
		                    endif;

		                    $fail_class = '';
		                    if(count($this_subject_fails) > 0) :
		                        $fail_class = 'red';
		                    endif;

		                    if($this_subject_has == 1) :
		                      $gpa_table .= "<td>" . $grade_point['grade'] . "<br/>(" . $show_single_point . ")</td>";
		                    endif;
		                endif;

		                $parent_subject_list[] = $parent_subject->name;
		            endif;
		        endforeach;

            $this_student_points = $this_student_points - $un_sub_gpa;
		      	$subject_count = $subject_count - $uncount_sub_count;

		        if(count($this_student_fails) > 0) :
		            $gpa_table .= "<td>0.00</td>";
		        else :
		            $gpa_table .= "<td>" . Esm::gpa($this_student_points, $subject_count) . "</td>";
		        // $gpa_table .= "<td>" . "4" . "</td>";
		        endif;
		       // return count($this_student_fails);
		        $gpa_table .= "</tr></table>";

		        // Xtra
				$grade_table = "<table style='width: 170px' border='1' cellspacing='0' cellpadding='1' class='grade'>
									<tr>
										<th>Grade</th>
										<th>Marks</th>
										<th>Point</th>
									</tr>
									<tr>
										<td>A+</td>
										<td>80-100</td>
										<td>5.0</td>
									</tr>
									<tr>
										<td>A</td>
										<td>70-79</td>
										<td>4.0</td>
									</tr>
									<tr>
										<td>A-</td>
										<td>60-69</td>
										<td>3.5</td>
									</tr>
									<tr>
										<td>B</td>
										<td>50-59</td>
										<td>3.0</td>
									</tr>
									<tr>
										<td>C</td>
										<td>40-49</td>
										<td>2.0</td>
									</tr>
									<tr>
										<td>D</td>
										<td>33-39</td>
										<td>1.0</td>
									</tr>
									<tr>
										<td>F</td>
										<td>00-32</td>
										<td>0.0</td>
									</tr>
								 </table>";

				$guardian = "<p class='guardian'><strong>Guardian</strong></p>";
				$class_teacher = "<p class='class-teacher'><strong>Class Teacher</strong></p>";
				$headmaster = "<p class='headmaster'><strong>" . $school->highest_post . "</strong></p>";
				$powered_by = "<p class='power_by'>Powered by: rajIT Solutions Ltd.</p>";

				// PDF HTML Data
				$html_header = "<!DOCTYPE html>
									<html lang='en'>
										<head>
											<meta http-equiv='Content-Type' content='text/html; charset=utf-8'/>
											<meta http-equiv='X-UA-Compatible' content='IE=edge'>
											<meta name='viewport' content='width=device-width, initial-scale=1'>

											<title>Tabulation Sheet</title>

											<link rel='stylesheet' type='text/css' href='css/pdf-transcript.css'/>
										</head>

										<body>
													<div id='main-container' class='container-fluid'>";

				$html_footer = "</div> <!-- end main-container -->
										</body>
									</html>	";

				$logo_path = ltrim($school->logo, '/');

				$school_logo = "<img src='" . $logo_path . "' class='logo'/>";

				$school_signature = '';
				if(isset($school->signature) && $school->signature!= '') :
					$signature_path = ltrim($school->signature, '/');
					$school_signature = "<p  class='signature'><img src='" . $signature_path . "'/></p>";
				endif;


				$school_name = "<h1>" . $school_logo . $school->name . "</h1>";

				$exam_trans = "<h3>" . Exam::whereId($exam_id)->pluck('name') . " Exam Transcript - " . $academic_year . "</h3>";
				$content = $school_name . $exam_trans . $student_table . $grade_table . $table . $gpa_table . $guardian . $class_teacher . $headmaster . $school_signature . $powered_by;

				if($single_student < $total_student) :
					$content .= "<div class='page-break'></div>";
				endif;

				$master_content .= $content;

			endforeach;

		endif;
		// if single exam

		// if All exam is selected
		if($exam_id == 0) :

			$exams = Exam::join('classe_exam', 'exams.id', '=', 'classe_exam.exam_id')
										->whereClasse_id($classe_id)
										->select('exams.*')
										->orderBy('id')
										->get();

			$exams_count = $exams->count();

			foreach($academic_info_ids as $academic_info_id) :

				$single_student++;

				$academic_info = AcademicInfo::whereId($academic_info_id)->first();
				$student_subjects = [];
				foreach($exams as $exam) :
					foreach($subjects as $subject) :
						$configmark_id = ConfigMark::whereAcademic_year($academic_year)
													->whereClasse_id($classe_id)
													->whereDepartment_id($department_id)
													->whereSection_id($academic_info->section_id)
													->whereExam_id($exam->id)
													->whereSubject_id($subject->id)
													->pluck('id');
						$mark_exists = Mark::whereConfigmark_id($configmark_id)
												->whereAcademicinfo_id($academic_info->id)
												->count();
						if($mark_exists > 0) :
							if(in_array($subject->id, $student_subjects) == false) :
								$student_subjects[] = $subject->id;
							endif;
						endif;
					endforeach;
				endforeach;

				$xmparticle_count = Xmparticle::where('status',1)->count();
				$xmparticles = Xmparticle::where('status',1)->get();

				$school = School::whereId(Session::get('school_id'))->first();

				// Calculate Overall Student Total Mark
				$overall_student_total = 0;
				$overall_get_4th = 0;
				$overall_have_4th = 0;

				foreach($exams as $exam) :

					$xm_id = $exam->id;
					$student_total_mark = Mark::join('config_marks', 'marks.configmark_id', '=', 'config_marks.id')
														->where(function($query) use ($academic_info, $xm_id) {

															if(isset($academic_info) && $academic_info !='') :
																$query->whereAcademicinfo_id($academic_info->id);
															endif;

															if(isset($xm_id) && $xm_id != '') :
																$query->whereExam_id($xm_id);
															endif;

														})->sum('converted_mark');
														//})->sum('mark');

					// Minus Uncountable Subjects Marks
					$uncount_sub = UncountSubject::whereClasse_id($classe_id)->whereDepartment_id($department_id)->get();
					$uncount_sub_exit = UncountSubject::whereClasse_id($classe_id)->whereDepartment_id($department_id)->count();

					$un_sub_gpa = 0;
					$uncount_sub_count = 0;
					$uncount_total = 0;
					if($uncount_sub_exit > 0) :
						foreach ($uncount_sub as $value) :
						  $un_cat_total_mark = 0;
						  $uncc = 0;
							$uncount_sub_count++;
							$this_tot = 0;
							$unmark = 0;
							foreach($exams as $exam2) :

								$unct = ConfigMark::whereAcademic_year($academic_info->academic_year)
	  									->whereClasse_id($academic_info->classe_id)
	  									->whereDepartment_id($academic_info->department_id)
	  									->whereSection_id($academic_info->section_id)
	  									->whereExam_id($exam2->id)
	  									->whereSubject_id($value->subject_id)
	  									->first();
	  									// return $unct;
								$unmark += Mark::whereAcademicinfo_id($academic_info->id)
	        							->whereConfigmark_id($unct->id)
	        							->sum('converted_mark');
			        	$un_sub_total = ConfigExamParticle::whereClasse_id($academic_info->classe_id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($value->subject_id)->get();
					        	//return $un_sub_total;
			        
			        	foreach ($un_sub_total as $val) :
			        		$this_tot += $val->total;
			        	endforeach;
			        	
			        	//return $this_tot;
			        	//$un_sub_gpa_list=Esm::gradePoint($unmark, $this_tot);
			        	//$un_sub_gpa+=$un_sub_gpa_list['point'];			        	
	        		endforeach;

        			$uncc += $this_tot;
        			$un_cat_total_mark += $unmark;
        			$uncount_total += $un_cat_total_mark;
				      $un_sub_gpa_list = Esm::gradePoint($un_cat_total_mark, $uncc);
				      $un_sub_gpa += $un_sub_gpa_list['point'];
				    endforeach;
			    endif;

					// Calculate Optional
					$minus_value = 0;
					if($class->has_optional_subject == 1) :
						$fourth_subject_id = FourthSubject::whereAcademicinfo_id($academic_info->id)->pluck('subject_id');
						if(isset($fourth_subject_id) && in_array($fourth_subject_id, $student_subjects)) :
							$this_total_mark = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department_id)->whereSubject_id($fourth_subject_id)->sum('particle_convert');
		    			$config_4th = ConfigMark::whereAcademic_year($academic_info->academic_year)
		    									->whereClasse_id($academic_info->classe_id)
		    									->whereDepartment_id($academic_info->department_id)
		    									->whereSection_id($academic_info->section_id)
		    									->whereExam_id($xm_id)
		    									->whereSubject_id($fourth_subject_id)
		    									->first();
							$this_subject_total = Mark::whereAcademicinfo_id($academic_info->id)
					        							->whereConfigmark_id($config_4th->id)
					        							->sum('converted_mark');
							$is_it_paper = PaperSubject::whereSubject_id($fourth_subject_id)->count();
							if($is_it_paper == 0) :
								$overall_get_4th += $this_subject_total;
								$overall_have_4th += $this_total_mark;
							endif;

							if($is_it_paper > 0) :
								$parent_id = PaperSubject::whereSubject_id($fourth_subject_id)->pluck('parentsubject_id');
								$paper_subjects = PaperSubject::whereParentsubject_id($parent_id)->get();
								$get_total_paper = 0;
								$paper_total = 0;
								foreach($paper_subjects as $paper_subject) :
									$paper_config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department_id)->whereSection_id($academic_info->section_id)->whereExam_id($xm_id)->whereSubject_id($paper_subject->subject_id)->first();
									$this_paper_mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($paper_config_mark->id)->sum('converted_mark');
									$this_paper_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department_id)->whereSubject_id($paper_subject->subject_id)->sum('particle_convert');
									$get_total_paper += $this_paper_mark;
									$paper_total += $this_paper_total;
								endforeach;
								$overall_get_4th = $get_total_paper;
								$overall_have_4th = $paper_total;
							endif;
						endif;
					endif;
					// End Calculation Optional

					$overall_student_total += $student_total_mark;

				endforeach;
				// Exam endforeach for finding student total

				if($class->has_optional_subject == 1) :
					$fourty_percent = $overall_have_4th * (40/100);
					if($overall_get_4th <= $fourty_percent) :
						$minus_value = $overall_get_4th;
					endif;
					if($overall_get_4th > $fourty_percent) :
						$minus_value = $fourty_percent;
					endif;

					$overall_student_total = $overall_student_total - $minus_value;
				endif;
					$overall_student_total = $overall_student_total - $uncount_total;


				// Calculate Section Position and Overall Position
				$section_position = '';
				$overall_position = '';

				$section_config_merit = ConfigMerit::whereAcademic_year($academic_year)
													 ->whereClasse_id($classe_id)
													 ->whereDepartment_id($department_id)
													 ->whereSection_id($academic_info->section_id)
													 ->whereExam_id($exam_id)
													 ->first();

				$sections = ClasseSection::whereClasse_id($classe_id)->whereDepartment_id($department_id)->get();

				$config_merit_ids = [];

				foreach($sections as $section) :
					$config_merit_id = ConfigMerit::whereAcademic_year($academic_year)
													 ->whereClasse_id($classe_id)
													 ->whereDepartment_id($department_id)
													 ->whereSection_id($section->section_id)
													 ->whereExam_id($exam_id)
													 ->pluck('id');
					if(isset($config_merit_id)) :
						$config_merit_ids[] = $config_merit_id;
					endif;
				endforeach;

				if(isset($section_config_merit)) :
					$student_merit = Merit::whereConfigmerit_id($section_config_merit->id)
										  ->whereAcademicinfo_id($academic_info->id)
										  ->first();

					if(isset($student_merit)) :
						if($class->meritlist == 1) :
							$merits = Merit::join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
											->whereConfigmerit_id($section_config_merit->id)
											->orderBy('pass', 'DESC')
											->orderBy('total_mark', 'DESC')
											->orderBy('gpa', 'DESC')
											->orderBy('roll')
											->select('merits.*')
											->get();
							$merits_array = $merits->toArray();
							$section_position = array_search($academic_info->id, array_column($merits_array, 'academicinfo_id')) + 1;
							$section_position = str_pad($section_position, 2, 0, STR_PAD_LEFT);

							if($sections->count() == count($config_merit_ids)) :
								$overall_merits = Merit::join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
																				->whereIn('configmerit_id',$config_merit_ids)
																				->orderBy('pass', 'DESC')
																				->orderBy('total_mark', 'DESC')
																				->orderBy('gpa', 'DESC')
																				->orderBy('roll')
																				->select('merits.*')
																				->get();
								$overall_merits_array = $overall_merits->toArray();
								$overall_position = array_search($academic_info->id, array_column($overall_merits_array, 'academicinfo_id')) + 1;
								$overall_position = str_pad($overall_position, 2, 0, STR_PAD_LEFT);
							endif;
						elseif($class->meritlist == 2) :
							$merits = Merit::join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
															->whereConfigmerit_id($section_config_merit->id)
															->orderBy('pass', 'DESC')
															->orderBy('gpa', 'DESC')
															->orderBy('total_mark', 'DESC')
															->orderBy('roll')
															->select('merits.*')
															->get();
							$merits_array = $merits->toArray();
							$section_position = array_search($academic_info->id, array_column($merits_array, 'academicinfo_id')) + 1;
							$section_position = str_pad($section_position, 2, 0, STR_PAD_LEFT);

							if($sections->count() == count($config_merit_ids)) :
								$overall_merits = Merit::join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
																				->whereIn('configmerit_id',$config_merit_ids)
																				->orderBy('pass', 'DESC')
																				->orderBy('gpa', 'DESC')
																				->orderBy('total_mark', 'DESC')
																				->orderBy('roll')
																				->select('merits.*')
																				->get();
								$overall_merits_array = $overall_merits->toArray();
								$overall_position = array_search($academic_info->id, array_column($overall_merits_array, 'academicinfo_id')) + 1;
								$overall_position = str_pad($overall_position, 2, 0, STR_PAD_LEFT);
							endif;
						else :
							$merits = Merit::join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
															->whereConfigmerit_id($section_config_merit->id)
															->orderBy('pass', 'DESC')
															->orderBy('total_mark', 'DESC')
															->orderBy('gpa', 'DESC')
															->orderBy('roll')
															->select('merits.*')
															->get();
							$merits_array = $merits->toArray();
							$section_position = array_search($academic_info->id, array_column($merits_array, 'academicinfo_id')) + 1;
							$section_position = str_pad($section_position, 2, 0, STR_PAD_LEFT);

							if($sections->count() == count($config_merit_ids)) :
								$overall_merits = Merit::join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
																				->whereIn('configmerit_id',$config_merit_ids)
																				->orderBy('pass', 'DESC')
																				->orderBy('total_mark', 'DESC')
																				->orderBy('gpa', 'DESC')
																				->orderBy('roll')
																				->select('merits.*')
																				->get();
								$overall_merits_array = $overall_merits->toArray();
								$overall_position = array_search($academic_info->id, array_column($overall_merits_array, 'academicinfo_id')) + 1;
								$overall_position = str_pad($overall_position, 2, 0, STR_PAD_LEFT);
							endif;
						endif; // Class Merit List 1,2 or else
					endif; // Student Has Merit
				endif; // Section Merit Published

				// Transcript table
				if($exams_count <= 2 && $xmparticle_count <= 4) :

					$double_xmparticle_count = $xmparticle_count*2;

					$transcript_table = "<table border='1' cellspacing='0' cellpadding='2' class='marks-table'>";

			        $student_total_subject = count($student_subjects);

			        $transcript_table .= "<tr><th rowspan='3' style='width: 13%'>Subject</th>";

			        foreach($exams as $exam) :
			        	$transcript_table .= "<th colspan=" . $double_xmparticle_count . ">" . $exam->name . "</th>";
			        endforeach;

			        $transcript_table .= "<th colspan='3' style='width: 25%'>Final</th></tr><tr>";

			        foreach(range(1, $exams_count) as $per_exam) :
			        	foreach($xmparticles as $xmparticle) :
			        		$transcript_table .= "<th colspan='2'>" . $xmparticle->short_name . "</th>";
			        	endforeach;
			        endforeach;

			        $transcript_table .= "<th rowspan='2'>Subject Mark</th>
			        					  <th rowspan='2'>Percentage(%)</th>
			        					  <th rowspan='2'>Total Mark</th></tr>";

		        	$transcript_table .= "<tr>";
		        	foreach(range(1, $exams_count) as $per_exam) :
				        foreach($xmparticles as $xmparticle) :
				            $transcript_table .= "<th>Obtained</th><th>Highest<br>Total</th>";
				        endforeach;
				    endforeach;
			        $transcript_table .= "</tr>";

			        $row = 0;
			        $subjects_mark_array = [];
			        $subjects_total_array = [];
			        foreach($student_subjects as $student_subject) :
			            $row++;

			          $uncount_sub_cnt = UncountSubject::whereClasse_id($classe_id)->whereDepartment_id($department_id)->wheresubject_id($student_subject)->count();
			        	$this_subject_total = 0;

								$subject_total = ConfigExamParticle::whereClasse_id($academic_info->classe_id)
																	->whereDepartment_id($academic_info->department_id)
																	->whereSubject_id($student_subject)
																	->sum('particle_convert');

								$all_over_subject_total = $subject_total * $exams_count;

		            $subject_name = Subject::whereId($student_subject)->pluck('name');
		            if(strlen($subject_name) > 17) :
									$subject_name = Subject::whereId($student_subject)->pluck('short_name');
		            endif;

			        	$fourth_mention = '';
			        	$is_it_fourth = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
			        	if($is_it_fourth > 0) :
			        		$fourth_mention = ' (4th)';
			        	endif;

			        	$transcript_table .= "<tr>
			        								<td style='text-align: left'>" . $subject_name . $fourth_mention . "</td>";

			       		foreach($exams as $exam) :
									$config_mark = ConfigMark::whereAcademic_year($academic_info->academic_year)
															->whereClasse_id($academic_info->classe_id)
															->whereDepartment_id($academic_info->department_id)
															->whereSection_id($academic_info->section_id)
															->whereExam_id($exam->id)
															->whereSubject_id($student_subject)
															->first();

			            $pick_config_marks = ConfigMark::whereAcademic_year($academic_info->academic_year)
			                                            ->whereClasse_id($academic_info->classe_id)
			                                            ->whereDepartment_id($academic_info->department_id)
			                                            ->whereExam_id($exam->id)
			                                            ->whereSubject_id($student_subject)
			                                            ->get();

									foreach($xmparticles as $xmparticle) :
			                $this_particle_mark = Mark::whereAcademicinfo_id($academic_info->id)
			                                            ->whereConfigmark_id($config_mark->id)
			                                            ->whereXmparticle_id($xmparticle->id)
			                                            ->pluck('converted_mark');

			                $this_particle_highest = Mark::whereConfigmark_id($config_mark->id)
		                                            ->whereXmparticle_id($xmparticle->id)
		                                            ->max('converted_mark');

			                $highest_marks = [];
			                foreach($pick_config_marks as $pick_config_mark) :
			                    $highest_marks[] = Mark::whereConfigmark_id($pick_config_mark->id)->whereXmparticle_id($xmparticle->id)->max('converted_mark');
			                endforeach;
			                $this_particle_highest = max($highest_marks);

			                $this_particle_total = ConfigExamParticle::whereClasse_id($academic_info->classe_id)
			                                                        ->whereDepartment_id($academic_info->department_id)
			                                                        ->whereSubject_id($student_subject)
			                                                        ->whereXmparticle_id($xmparticle->id)
			                                                        ->pluck('particle_convert');

											if(isset($this_particle_mark)) :
												$this_subject_total += $this_particle_mark;
												$transcript_table .= "<td>" . $this_particle_mark . "</td>";
											else :
												$transcript_table .= "<td>-</td>";
											endif;

			                if(isset($this_particle_total)) :
			                    if(isset($this_particle_highest)) :
			                        $transcript_table .= "<td>" . $this_particle_highest . " <br/> " . number_format($this_particle_total, 2, '.', '') . "</td>";
			                    else :
			                        $transcript_table .= "<td>- <br/> " . number_format($this_particle_total, 2, '.', '') . "</td>";
			                    endif;
			                else :
			                    $transcript_table .= "<td>-</td>";
			                endif;

									endforeach;	// Xmparticle endforeach
			       		endforeach;	// Exam endforeach

			       		$subjects_mark_array[$student_subject] = $this_subject_total;
			       		$subjects_total_array[$student_subject] = $all_over_subject_total;

			       		$transcript_table .= "<td>" . number_format($this_subject_total, 2, '.', '') . "</td>";
			       		$transcript_table .= "<td> " . Esm::percentageValue($this_subject_total, $all_over_subject_total) . "</td>";

			            if($row == 1) :

			                $transcript_table .= "<td rowspan=" . $student_total_subject . ">"
			                    					. round($overall_student_total) .
			                    				 "</td>";
			            endif;

			            $transcript_table .= "</tr>";

			        endforeach;	//Student Subject endforeach

			        $transcript_table .= "</table>";

				else :

					$transcript_table = "<table border='1' cellspacing='0' cellpadding='7' class='marks-table'>";

	        $student_total_subject = count($student_subjects);

	        $transcript_table .= "<tr><th rowspan='2'>Subject</th>";

	        foreach($exams as $exam) :
	        	$transcript_table .= "<th colspan=" . $xmparticle_count . ">" . $exam->name . "</th>";
	        endforeach;

	        $transcript_table .= "<th colspan='3'>Final</th></tr><tr>";

	        foreach(range(1, $exams_count) as $per_exam) :
	        	foreach($xmparticles as $xmparticle) :
	        		$transcript_table .= "<th>" . $xmparticle->short_name . "</th>";
	        	endforeach;
	        endforeach;

	        $transcript_table .= "<th>Subject Mark</th>
	        					  <th>Percentage(%)</th>
	        					  <th>Total Mark</th></tr>";

	        $row = 0;
	        $subjects_mark_array = [];
	        $subjects_total_array = [];
	        foreach($student_subjects as $student_subject) :
	          $row++;

	        	$this_subject_total = 0;

						$subject_total = ConfigExamParticle::whereClasse_id($academic_info->classe_id)
													->whereDepartment_id($academic_info->department_id)
													->whereSubject_id($student_subject)
													->sum('particle_convert');

						$all_over_subject_total = $subject_total * $exams_count;

            $subject_name = Subject::whereId($student_subject)->pluck('name');
            if(strlen($subject_name) > 17) :
							$subject_name = Subject::whereId($student_subject)->pluck('short_name');
            endif;

	        	$fourth_mention = '';
	        	$is_it_fourth = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
	        	if($is_it_fourth > 0) :
	        		$fourth_mention = ' (4th)';
	        	endif;

	        	$transcript_table .= "<tr>
	        								<td style='text-align: left'>" . $subject_name . $fourth_mention . "</td>";

	       		foreach($exams as $exam) :
							$config_mark = ConfigMark::whereAcademic_year($academic_info->academic_year)
													->whereClasse_id($academic_info->classe_id)
													->whereDepartment_id($academic_info->department_id)
													->whereSection_id($academic_info->section_id)
													->whereExam_id($exam->id)
													->whereSubject_id($student_subject)
													->first();

							foreach($xmparticles as $xmparticle) :
	                $this_particle_mark = Mark::whereAcademicinfo_id($academic_info->id)
	                                            ->whereConfigmark_id($config_mark->id)
	                                            ->whereXmparticle_id($xmparticle->id)
	                                            ->pluck('converted_mark');

	                $this_particle_total = ConfigExamParticle::whereClasse_id($academic_info->classe_id)
	                                                        ->whereDepartment_id($academic_info->department_id)
	                                                        ->whereSubject_id($student_subject)
	                                                        ->whereXmparticle_id($xmparticle->id)
	                                                        ->pluck('particle_convert');

								if(isset($this_particle_mark)) :
									$this_subject_total += $this_particle_mark;
									$transcript_table .= "<td>" . $this_particle_mark . "</td>";
								else :
									$transcript_table .= "<td>-</td>";
								endif;

							endforeach;	// Xmparticle endforeach
	       		endforeach;	// Exam endforeach

	       		$subjects_mark_array[$student_subject] = $this_subject_total;
	       		$subjects_total_array[$student_subject] = $all_over_subject_total;

	       		$transcript_table .= "<td>" . number_format($this_subject_total, 2, '.', '') . "</td>";
	       		$transcript_table .= "<td> " . Esm::percentageValue($this_subject_total, $all_over_subject_total) . "</td>";

            if($row == 1) :

              $transcript_table .= "<td rowspan=" . $student_total_subject . ">"
		                    					. number_format($overall_student_total, 2, '.', '') .
		                    				 "</td>";
            endif;

	            $transcript_table .= "</tr>";

	        endforeach;	//Student Subject endforeach

	        $transcript_table .= "</table>";

				endif;

		      // Student Info Table
					$student_table = "<table style='width: 67%' border='1' cellspacing='0' cellpadding='3' class='info'>
									<tr>
										<td><h4>Name:</h4></td>
										<td>" . $academic_info->student->name . "</td>
										<td><h4>Roll</h4></td>
										<td>" . str_pad($academic_info->roll, 2, 0, STR_PAD_LEFT) . "</td>
									</tr>
									<tr>
										<td><h4>Shift:</h4></td>
										<td>" . $academic_info->shift->name . "</td>
										<td><h4>Class</h4></td>
										<td>" . $academic_info->classe->name . "</td>
									</tr>
									<tr>
										<td><h4>Section:</h4></td>
										<td>" . $academic_info->section->name . "</td>
										<td><h4>Group</h4></td>
										<td>" . $academic_info->department->name . "</td>
									</tr>
									<tr>
										<td><h4>Obtained Marks:</h4></td>
										<td>" . round($overall_student_total) . "</td>
										<td><h4>Position<br/>(" . $based . ")</h4></td>
										<td>
											Section: " . $section_position . "<br/>
											Overall: " . $overall_position . "
										</td>
									</tr>
								 </table>";

		        // GPA Table
		       	$gpa_table = "<h4>Overall CGPA</h4>" .
		       	"<table border='1' cellspacing='0' cellpadding='2' class='gpa'><tr>";

		        $parent_subject_list = [];
		        $this_student_fails = [];
		        $this_student_points = 0;
		        $subject_count = 0;

		        foreach($student_subjects as $student_subject) :

	            $is_it_paper = PaperSubject::whereSubject_id($student_subject)->count();

	            
		        	$fourth_mention = '';
		        	$is_it_fourth = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
		        	if($is_it_fourth > 0) :
		        		$fourth_mention = ' (4th)';
		        	endif;

	            if($is_it_paper > 0) :

								$paper_subject = PaperSubject::whereSubject_id($student_subject)->first();
								$parent_subject_id = $paper_subject->parentsubject_id;
								$parent_subject = ParentSubject::find($parent_subject_id);
								$this_counted_before = in_array($parent_subject->name, $parent_subject_list);

								if($this_counted_before == false) :
								    $gpa_table .= "<th>" . $parent_subject->name . $fourth_mention . "</th>";
								endif;

								$parent_subject_list[] = $parent_subject->name;

	            else :

					      $subject_name = Subject::whereId($student_subject)->pluck('name');
		            if(strlen($subject_name) > 17) :
									$subject_name = Subject::whereId($student_subject)->pluck('short_name');
		            endif;

				        $gpa_table .= "<th>" . $subject_name . $fourth_mention . "</th>";

	            endif;
		        endforeach;

		        $gpa_table .= "<th>CGPA</th></tr><tr>";

						$parent_subject_list = [];

		        foreach($student_subjects as $student_subject) :

		            $is_it_paper = PaperSubject::whereSubject_id($student_subject)->count();
		            $uncount_sub_cnt = UncountSubject::whereClasse_id($classe_id)->whereDepartment_id($department_id)->wheresubject_id($student_subject)->count();

		            if($is_it_paper == 0) :

		                $this_subject_fails = [];

		                $fourth_subject_class = '';
		                if($class->has_optional_subject == 1) :
		                    $this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
		                    if($this_is_optional > 0) :
		                        $fourth_subject_class = 'fourth-subject';
		                    endif;
		                endif;

		            	$this_subject_total = $subjects_mark_array[$student_subject];
		            	$this_total_mark = $subjects_total_array[$student_subject];

                  if($fourth_subject_class == '') :
                      $subject_count++;
                      $passing_limit = floor(($this_total_mark * $class_percentage_rule)/100);
                      
                    if($uncount_sub_cnt != 1) :
                    	// Check particle pass marks /
                      $config_mark_id1 = ConfigMark::whereAcademic_year($academic_year)
														->whereClasse_id($classe_id)
														->whereDepartment_id($department_id)
														->whereSection_id($section_id)
														->whereExam_id($exams[0]->id)
														->whereSubject_id($student_subject)
														->pluck('id');
											$config_mark_id2 = ConfigMark::whereAcademic_year($academic_year)
														->whereClasse_id($classe_id)
														->whereDepartment_id($department_id)
														->whereSection_id($section_id)
														->whereExam_id($exams[1]->id)
														->whereSubject_id($student_subject)
														->pluck('id');
											$this_subject_config_mark = ConfigExamParticle::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSubject_id($student_subject)->get();

											foreach ($this_subject_config_mark as  $this_conf):
										
												$xm1_conv_mark = Mark::whereAcademicinfo_id($academic_info->id)
			        							->whereConfigmark_id($config_mark_id1)->whereXmparticle_id($this_conf->xmparticle_id)
			        							->pluck('mark');

			        					$xm_2conv_mark = Mark::whereAcademicinfo_id($academic_info->id)
			        							->whereConfigmark_id($config_mark_id2)->whereXmparticle_id($this_conf->xmparticle_id)
			        							->pluck('mark');
			        					if($this_conf->pass != 0) :
		        							if(($xm1_conv_mark + $xm_2conv_mark) < ($this_conf->pass*2)):
		        								$this_student_fails[] = 'fail';
		        								$this_subject_fails[] = 'fail';
		        							endif;
	        							endif;	 
											endforeach;
											// End Check particle pass marks /
                      if($this_subject_total < $passing_limit) :
                          $this_student_fails[] = 'fail';
                          $this_subject_fails[] = 'fail';
                      endif;
                    endif;
                  endif;

                  if(count($this_subject_fails) > 0) :
                      $this_subject_total = 0;
                  endif;

                  $grade_point = Esm::gradePoint(round($this_subject_total), round($this_total_mark));
                  $show_single_point = $grade_point['point'];

                  //Calculate Optional
                  if($class->has_optional_subject == 1) :
                      $this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
                      if($this_is_optional > 0) :

                          $fourty_percent = $this_total_mark * (40/100);

                          $fourty_percent_grade_point = Esm::gradePoint($fourty_percent, $this_total_mark);

                          $minus_point = $fourty_percent_grade_point['point'];

                          if($grade_point['point'] <= $minus_point) :
                              $grade_point['point'] = 0;
                          endif;

                          if($grade_point['point'] > $minus_point) :
                              $grade_point['point'] = $grade_point['point'] - $minus_point;
                          endif;

                      endif;
                  endif;

	                $this_student_points += $grade_point['point'];
		               // return  $this_student_points;
		              $gpa_table .= "<td>" . $grade_point['grade'] . "<br/>(" . $show_single_point . ")</td>";

		            else :

	                $paper_subject = PaperSubject::whereSubject_id($student_subject)->first();
	                $parent_subject_id = $paper_subject->parentsubject_id;
	                $parent_subject = ParentSubject::find($parent_subject_id);
	                $this_counted_before = in_array($parent_subject->name, $parent_subject_list);

		         		$this_subject_total = 0;
		         		$this_total_mark = 0;

                if($this_counted_before == false) :

                  $this_subject_fails = [];
                  $fourth_subject_class = '';
	                if($class->has_optional_subject == 1) :
	                  $this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
                    if($this_is_optional > 0) :
                        $fourth_subject_class = 'fourth-subject';
                    endif;
                    if($this_is_optional == 0) :
                        $parent_id = PaperSubject::whereSubject_id($student_subject)->pluck('parentsubject_id');
                        $rest_papers = PaperSubject::whereParentsubject_id($parent_id)->where('subject_id', '!=', $student_subject)->get();
                        foreach($rest_papers as $rest_paper) :
                            $this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($rest_paper->subject_id)->count();
                            if($this_is_optional > 0) :
                                $fourth_subject_class = 'fourth-subject';
                                break;
                            endif;
                        endforeach;
                    endif;
	                endif;

                  foreach($student_subjects as $call_subject) :

                    $is_this_paper = PaperSubject::whereSubject_id($call_subject)
                                                ->whereParentsubject_id($parent_subject_id)
                                                ->count();

                    if($is_this_paper > 0) :
					         		$this_subject_total += $subjects_mark_array[$call_subject];
					         		$this_total_mark += $subjects_total_array[$call_subject];
                    endif;

                  endforeach;

                  if($fourth_subject_class == '') :
                      $subject_count++;
                      $passing_limit = floor(($this_total_mark * $class_percentage_rule)/100);
                    if($uncount_sub_cnt != 1) :
                    	//return "Fail-2";
                      if($this_subject_total < $passing_limit) :
                          $this_student_fails[] = 'fail';
                          $this_subject_fails[] = 'fail';
                      endif;
                    endif;
                  endif;

                  if(count($this_subject_fails) > 0) :
                      $this_subject_total = 0;
                  endif;

                  $grade_point = Esm::gradePoint(round($this_subject_total), round($this_total_mark));
                  $show_single_point = $grade_point['point'];

                  //Calculate Optional
                  if($class->has_optional_subject == 1) :
                      if($this_is_optional > 0) :
                        $fourty_percent = $this_total_mark * (40/100);

                        $fourty_percent_grade_point = Esm::gradePoint($fourty_percent, $this_total_mark);

                        $minus_point = $fourty_percent_grade_point['point'];

                        if($grade_point['point'] <= $minus_point) :
                            $grade_point['point'] = 0;
                        endif;

                        if($grade_point['point'] > $minus_point) :
                            $grade_point['point'] = $grade_point['point'] - $minus_point;
                        endif;
                      endif;
                  endif;

                	$this_student_points += $grade_point['point'];
	                $gpa_table .= "<td>" . $grade_point['grade'] . "<br/>(" . $show_single_point . ")</td>";

                	$parent_subject_list[] = $parent_subject->name;

		            	endif; // if this counted before

		            endif; // if it is paper == 0

		        endforeach;

		      	// return  $this_student_points.' '.$un_sub_gpa;
		        // Minus uncountable Subjects GPA
		        $this_student_points = $this_student_points - $un_sub_gpa;
		      	$subject_count = $subject_count - $uncount_sub_exit;

		        if(count($this_student_fails) > 0) :
		            $gpa_table .= "<td>0.00</td>";
		        else :
		            $gpa_table .= "<td>" . Esm::gpa($this_student_points, $subject_count) . "</td>";
		         // $gpa_table .= "<td>" .'1'. "</td>";
		        endif;

		        $gpa_table .= "</tr></table>";

		        // Xtra
					$grade_table = "<table style='width: 170px' border='1' cellspacing='0' cellpadding='1' class='grade'>
									<tr>
										<th>Grade</th>
										<th>Marks</th>
										<th>Point</th>
									</tr>
									<tr>
										<td>A+</td>
										<td>80-100</td>
										<td>5.0</td>
									</tr>
									<tr>
										<td>A</td>
										<td>70-79</td>
										<td>4.0</td>
									</tr>
									<tr>
										<td>A-</td>
										<td>60-69</td>
										<td>3.5</td>
									</tr>
									<tr>
										<td>B</td>
										<td>50-59</td>
										<td>3.0</td>
									</tr>
									<tr>
										<td>C</td>
										<td>40-49</td>
										<td>2.0</td>
									</tr>
									<tr>
										<td>D</td>
										<td>33-39</td>
										<td>1.0</td>
									</tr>
									<tr>
										<td>F</td>
										<td>00-32</td>
										<td>0.0</td>
									</tr>
								 </table>";

				$guardian = "<p class='guardian'><strong>Guardian</strong></p>";
				$class_teacher = "<p class='class-teacher'><strong>Class Teacher</strong></p>";
				$headmaster = "<p class='headmaster'><strong>" . $school->highest_post . "</strong></p>";
				$powered_by = "<p class='power_by'>Powered by: rajIT Solutions Ltd.</p>";

				//PDF HTML Data
				$html_header = "<!DOCTYPE html>
									<html lang='en'>
										<head>
											<meta http-equiv='Content-Type' content='text/html; charset=utf-8'/>
											<meta http-equiv='X-UA-Compatible' content='IE=edge'>
											<meta name='viewport' content='width=device-width, initial-scale=1'>

											<title>Tabulation Sheet</title>

											<link rel='stylesheet' type='text/css' href='css/pdf-transcript.css'/>
										</head>

										<body>
													<div id='main-container' class='container-fluid'>";

				$html_footer = "					</div> <!-- end main-container -->
										</body>
									</html>	";

				$logo_path = ltrim($school->logo, '/');

				$school_logo = "<img src='" . $logo_path . "' class='logo'/>";

				$school_signature = '';
				if(isset($school->signature) && $school->signature!= '') :
					$signature_path = ltrim($school->signature, '/');
					$school_signature = "<p  class='signature'><img src='" . $signature_path . "'/></p>";
				endif;

				$school_name = "<h1>" . $school_logo . $school->name . "</h1>";

				$exam_trans = "<h3>Academic Transcript - " . $academic_year . "</h3>";

				$content = $school_name . $exam_trans . $student_table . $grade_table . $transcript_table . $gpa_table . $guardian . $class_teacher . $headmaster . $school_signature . $powered_by;

				if($single_student < $total_student) :
					$content .= "<div class='page-break'></div>";
				endif;

				$master_content .= $content;

			endforeach;

		endif;
		// End If All Exam is selected

		$title = 'Easy SchoolMate - Transcript Generate';
		$breadcrumb = 'exam.transcript.create:Transcript Form|exam.transcript.studentlist:Student List|Transcript Generate';

		return View::make('exam.transcript.generate')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withMaster_content($master_content)
					->withExam_id($exam_id)
					->withClasse_id($classe_id);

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

	    $sections = Section::join('classe_section', 'classe_section.section_id', '=', 'sections.id')
									->where(function($query) use ($classe_id, $department_id) {

										if(isset($classe_id) && $classe_id != '') :
											$query->whereClasse_id($classe_id);
										endif;

										if(isset($department_id) && $department_id != '') :
											$query->whereDepartment_id($department_id);
										endif;

									})->select('sections.*')->orderBy('id')->lists('name', 'id');

	    return Response::json(['success' => true, 'sections' => $sections]);

	}
}
