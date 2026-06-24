<?php

class PdfTranscriptController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
	}


	public function index() {

		$data = Input::all();
		$validation = ConfigMark::transcriptValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$academic_year = Input::get('academic_year');
		$classe_id = Input::get('classe_id');
		$class = Classe::whereId($classe_id)->first();

		$class_percentage_rule = 33;
		$percentage_pass_value = PassPercentageValue::whereClasse_id($class->id)->pluck('percentage_pass_val');
		if(isset($percentage_pass_value)) :
			$class_percentage_rule = $percentage_pass_value;
		endif;

		$roll = Input::get('roll');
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

		$not_submitted_subjects = [];
		
		foreach($subjects as $subject) :
			$config_mark_exist = ConfigMark::whereAcademic_year($academic_year)
											->whereClasse_id($classe_id)
											->whereDepartment_id($department_id)
											->whereSection_id($section_id)
											->whereExam_id($exam_id)
											->whereSubject_id($subject->id)
											->count();

			if($config_mark_exist == 0) :
				$not_submitted_subjects[] = $subject->id;
			endif;								
		endforeach;

		$total_non_submitted = count($not_submitted_subjects);

		if($total_non_submitted > 0) :
			$error_message = 'The result is not published yet';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		$academic_info = AcademicInfo::whereClasse_id($classe_id)
									->whereDepartment_id($department_id)
									->whereSection_id($section_id)
									->whereAcademic_year($academic_year)
									->whereRoll($roll)
									->first();

		if(!isset($academic_info)) :
			$error_message = 'Student information is not correct';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		$student_subjects = [];
		$student_total = 0;

		foreach($subjects as $subject) :

			$configmark_id = ConfigMark::whereAcademic_year($academic_year)
										->whereClasse_id($classe_id)
										->whereDepartment_id($department_id)
										->whereSection_id($section_id)
										->whereExam_id($exam_id)
										->whereSubject_id($subject->id)
										->pluck('id');

			$mark_exists = Mark::whereConfigmark_id($configmark_id)
								->whereAcademicinfo_id($academic_info->id)
								->count();

			if($mark_exists > 0) :
				// Count Total Overall by Part Part Left
				$count_total = ConfigExamParticle::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSubject_id($subject->id)->sum('percentage');
				$total = ConfigExamParticle::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSubject_id($subject->id)->sum('total');					
				$this_subject_mark = Mark::whereConfigmark_id($configmark_id)
											->whereAcademicinfo_id($academic_info->id)
											->sum('mark');
				$add_total = number_format(($this_subject_mark * $count_total) / $total, 2, '.', '');						

				// Calculate Optional
				if($class->has_optional_subject == 1) :
					$this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($subject->id)->count();
					if($this_is_optional > 0) :
						
						$fourty_percent = $total * (40/100);

						if($this_subject_mark <= $fourty_percent) :
							$this_subject_mark = 0;
						endif;	

						if($this_subject_mark > $fourty_percent) :
							$this_subject_mark = $this_subject_mark - $fourty_percent;
						endif;	

						$add_total = $this_subject_mark;

					endif;
				endif;

				$student_subjects[] = $subject->id;
				$student_total += $add_total;
			endif;											

		endforeach;	

		$xmparticle_count = Xmparticle::count();
		$rowspanvalue = $xmparticle_count + 2;
		$xmparticles = Xmparticle::get();

		$school_name = School::whereId(Session::get('school_id'))->pluck('name');	
		

		// Transcript Table
    $table = "<table border='1' cellspacing='0' cellpadding='2' class='marks-table'>";

    $table .= "<tr>
        				<th colspan='2'></th>";

      	foreach($student_subjects as $student_subject) :
	        $table .= "<th colspan='2'>" . Subject::whereId($student_subject)->pluck('name') . "</th>";
	    endforeach;
	    
	    $table .=    	"<th>Total Marks</th>
	        		</tr>";	

	    $table .=   "<tr>
	        	<td rowspan=". $rowspanvalue .">" . Exam::whereId($exam_id)->pluck('name') . " Marks</td>
	        	<td></td>";
    	
    	foreach($student_subjects as $student_subject) :
    		$table .= "<td>Obtained</td>
    				  <td>Highest <br/> Total</td>";
    	endforeach;

	    $table .= "<td rowspan=". $rowspanvalue .">". number_format($student_total, 2, '.', '') . "</td>
	        		</tr>";


        foreach($xmparticles as $xmparticle) :
        	
        	$table .= "<tr>	        	
        				<td>" . $xmparticle->name . "</td>";

        		foreach($student_subjects as $student_subject) :

					$configmark_id = ConfigMark::whereAcademic_year($academic_info->academic_year)
												->whereClasse_id($academic_info->classe_id)
												->whereDepartment_id($academic_info->department_id)
												->whereSection_id($academic_info->section_id)
												->whereExam_id($exam_id)
												->whereSubject_id($student_subject)
												->pluck('id');

					$pick_config_marks = ConfigMark::whereAcademic_year($academic_info->academic_year)
													->whereClasse_id($academic_info->classe_id)
													->whereDepartment_id($academic_info->department_id)
													->whereExam_id($exam_id)
													->whereSubject_id($student_subject)
													->get(); 

					$this_particle_mark = Mark::whereConfigmark_id($configmark_id)
												->whereAcademicinfo_id($academic_info->id)
												->whereXmparticle_id($xmparticle->id)
												->pluck('mark');

					$this_particle_highest = Mark::whereConfigmark_id($configmark_id)
												->whereXmparticle_id($xmparticle->id)
												->max('mark');	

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
        				$table .= "<td>" . $this_particle_mark . "</td>";
        			else : 
        				$table .= "<td>-</td>";
        			endif;

        			if(isset($this_particle_total)) :
        				if(isset($this_particle_highest)) :
        					$table .= "<td>" . $this_particle_highest . "<br/>" . number_format($this_particle_total, 2, '.', '') . "</td>";
        				else :
        					$table .= "<td> - <br/> " . number_format($this_particle_total, 2, '.', '') . "</td>";
        				endif;
        			else : 
        				$table .= "<td>-</td>";
        			endif;

        		endforeach;
        	$table .= "</tr>";	        		
        endforeach;

	    $table .= "<tr>
	        	<td>Total</td>";
	        	foreach($student_subjects as $student_subject) :

					$configmark_id = ConfigMark::whereAcademic_year($academic_info->academic_year)
												->whereClasse_id($academic_info->classe_id)														->whereDepartment_id($academic_info->department_id)
												->whereSection_id($academic_info->section_id)
												->whereExam_id($exam_id)
												->whereSubject_id($student_subject)
												->pluck('id');

					$this_subject_obtained = Mark::whereConfigmark_id($configmark_id)
												->whereAcademicinfo_id($academic_info->id)
												->sum('mark');

					$this_subject_total = ConfigExamParticle::whereClasse_id($academic_info->classe_id)
															->whereDepartment_id($academic_info->department_id)
															->whereSubject_id($student_subject)
															->sum('total');				
				
					$table .= "<td colspan='2'>" . $this_subject_obtained . " (" . $this_subject_total . ")" . "</td>";

				endforeach;									
	        
		$table .= "</tr></table>";

		//Gpa Table

		$gpa_table = "<table border='1' cellspacing='0' cellpadding='2'>";

		$gpa_table .= "<tr>
						<th rowspan='2'>" . Exam::whereId($exam_id)->pluck('name') . " GPA</th>";

		$parent_subject_list = [];

		foreach($student_subjects as $student_subject) :

			$is_it_paper = PaperSubject::whereSubject_id($student_subject)->count();

			if($is_it_paper > 0) :

				$paper_subject = PaperSubject::whereSubject_id($student_subject)->first();
				$parent_subject_id = $paper_subject->parentsubject_id;
				$parent_subject = ParentSubject::find($parent_subject_id);
				$this_counted_before = in_array($parent_subject->name, $parent_subject_list);

				if($this_counted_before == false) :
					$gpa_table .= "<th>" . $parent_subject->name . "</th>";
				endif;

				$parent_subject_list[] = $parent_subject->name;

			else :
				$gpa_table .= "<th>". Subject::whereId($student_subject)->pluck('name') ."</th>";		
			endif;			
		endforeach;		

		$gpa_table .= "<th>GPA</th></tr>";

		/////////// CHECK ||||||||||||||||||||||||

		$gpa_table .= "<tr>";

		$parent_subject_list = [];	
		$subject_count = 0;
		$this_student_points = 0;
		$this_student_fails = [];
		foreach($student_subjects as $student_subject) :

			$is_it_paper = PaperSubject::whereSubject_id($student_subject)->count();

			if($is_it_paper == 0) :

					$this_subject_fails = [];
					$this_subject_total = 0;
					$subject_total = 0;					
					$this_subject_has = 1;

					$this_total_mark = ConfigExamParticle::whereClasse_id($academic_info->classe_id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($student_subject)->sum('total');
					$this_subject_particles = ConfigExamParticle::whereClasse_id($academic_info->classe_id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($student_subject)->get(); 
					$config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department_id)->whereSection_id($section_id)->whereExam_id($exam_id)->whereSubject_id($student_subject)->first(); 

					$fourth_subject_class = '';
					if($class->has_optional_subject == 1) :
						$this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
						if($this_is_optional > 0) :
							$fourth_subject_class = 'fourth-subject';
						endif;
					endif;	

					foreach($this_subject_particles as $this_subject_particle) :

						$pass_mark = $this_subject_particle->pass;
						$mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($config_mark->id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->first(); 

						if(isset($mark->mark) && $mark->mark != '') :

							if($mark->mark < $pass_mark) :
								if($fourth_subject_class == '') :
									$this_student_fails[] = 'fail';
								endif;								
								$this_subject_fails[] = 'fail';
							endif;	

							if(is_numeric($mark->mark)) :
								$this_subject_total += $mark->mark;
								$subject_total += $this_subject_particle->total;
							endif;

						else :	

							$this_subject_has = 0;

						endif;

					endforeach;

					if($this_subject_has == 1) :

						if($fourth_subject_class == '') :
							$subject_count++;
							$passing_limit = floor(($subject_total * $class_percentage_rule)/100);
							if($this_subject_total < $passing_limit) :
								$this_student_fails[] = 'fail';
								$this_subject_fails[] = 'fail';
							endif;
						endif;											

						if(count($this_subject_fails) > 0) :
							$this_subject_total = 0;
						endif;	

						$grade_point = Esm::gradePoint($this_subject_total, $this_total_mark);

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


				$gpa_table .= "<td>" . $grade_point['grade'] . "</td>";

			else : 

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
						foreach($student_subjects as $pick_student_subject) :

							$is_this_paper = PaperSubject::whereSubject_id($pick_student_subject)
														->whereParentsubject_id($parent_subject_id)
														->count();

							if($is_this_paper > 0) :

								$this_total_mark = ConfigExamParticle::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSubject_id($pick_student_subject)->sum('total');
								$this_subject_total_mark += $this_total_mark;
								$this_subject_particles = ConfigExamParticle::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSubject_id($pick_student_subject)->get(); 
								$config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSection_id($section_id)->whereExam_id($exam_id)->whereSubject_id($pick_student_subject)->first(); 

								foreach($this_subject_particles as $this_subject_particle) :

									$pass_mark = $this_subject_particle->pass;
									$mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($config_mark->id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->first(); 

									if(isset($mark->mark) && $mark->mark != '') :
								
										$particle_total_mark = 0;
										$particle_total_pass = 0;
										$particle_total_total = 0;								
										$particular_xmparticle = $this_subject_particle->xmparticle_id;

										foreach($student_subjects as $subject_find) :

											$is_this_calculative = PaperSubject::whereSubject_id($subject_find)->whereParentsubject_id($parent_subject_id)->count();

											if($is_this_calculative > 0) :

												$pick_config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSection_id($section_id)->whereExam_id($exam_id)->whereSubject_id($subject_find)->first(); 					

												$pick_mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($pick_config_mark->id)->whereXmparticle_id($particular_xmparticle)->first();

												$pick_xmparticle = ConfigExamParticle::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSubject_id($subject_find)->whereXmparticle_id($particular_xmparticle)->first(); 

												if(isset($pick_mark) && isset($pick_xmparticle)) :

													$particle_total_mark += $pick_mark->mark;
													$particle_total_pass += $pick_xmparticle->pass;
													$particle_total_total += $pick_xmparticle->total;

												endif;	

											endif;	

										endforeach;	

										$paper_sumpass_particle = floor(($particle_total_total * $class_percentage_rule)/100);

										if($particle_total_mark < $paper_sumpass_particle) :
											$this_student_fails[] = 'fail';
											$this_subject_fails[] = 'fail';
										endif;	

										if(is_numeric($mark->mark)) :
											$this_subject_total += $mark->mark;
										endif;

									else :	

										$this_subject_has = 0;

									endif;

								endforeach;	

								$papers_no++;

							endif;

						endforeach;	

						if($this_subject_has == 1) :

							$subject_count++;

							if(count($this_subject_fails) > 0) :
								$this_subject_total = 0;
							endif;	

							$grade_point = Esm::gradePoint($this_subject_total, $this_subject_total_mark);

							$this_student_points += $grade_point['point'];

						endif;

						$gpa_table .= "<td>" . $grade_point['grade'] . "</td>";	

					endif;

					$parent_subject_list[] = $parent_subject->name;	

			endif;	

		endforeach;

		if(count($this_student_fails) > 0) :
			$gpa_table .= "<td>0.00</td></tr>";
		else :
			$gpa_table .= "<td>" . Esm::gpa($this_student_points,$subject_count) . "</td></tr>";		
		endif;	

		/////////// CHECK ||||||||||||||||||||||||

		$gpa_table .= "</table>";					

		$student_table = "<table style='width: 50%' border='1' cellspacing='0' cellpadding='3' class='info'>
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
								<td>" . number_format($student_total, 2, '.', '') . "</td>
								<td><h4>Position</h4></td>
								<td></td>
							</tr>
						 </table>";

		$grade_table = "<table style='width: 300px' border='1' cellspacing='0' cellpadding='3' class='grade'>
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
								<td>70-79.99</td>
								<td>4.0</td>
							</tr>
							<tr>
								<td>A-</td>
								<td>60-69.99</td>
								<td>3.5</td>
							</tr>
							<tr>
								<td>B</td>
								<td>50-59.99</td>
								<td>3.0</td>
							</tr>
							<tr>
								<td>C</td>
								<td>40-49.99</td>
								<td>2.0</td>
							</tr>
							<tr>
								<td>D</td>
								<td>33-39.99</td>
								<td>1.0</td>
							</tr>
							<tr>
								<td>F</td>
								<td>00-32.99</td>
								<td>0.0</td>
							</tr>																																		
						 </table>";	

		$guardian = "<p class='guardian'>Guardian</p>";
		$class_teacher = "<p class='class-teacher'>Class Teacher</p>";
		$headmaster = "<p class='headmaster'>Headmaster / Principal</p>";

		//PDF HTML Data
		$html_header = "<!DOCTYPE html>
							<html lang='en'>	
								<head>
									<meta http-equiv='Content-Type' content='text/html; charset=utf-8'/>
									<meta http-equiv='X-UA-Compatible' content='IE=edge'>		
									<meta name='viewport' content='width=device-width, initial-scale=1'>

									<title>Tabulation Sheet</title>

									<link rel='stylesheet' type='text/css' href='css/pdf-transcript-v1.css'/>								
								</head>

								<body>
											<div id='main-container' class='container-fluid'>";

		$html_footer = "					</div> <!-- end main-container -->	
								</body>
							</html>	";	

		$content = "<h2>" . $school_name . "</h2>
					<h3>" . Exam::whereId($exam_id)->pluck('name') . " Exam Transcript - " . $academic_year . "</h3>";								
		$content .= $student_table . $grade_table;
		$content .= $table . $gpa_table . $guardian . $class_teacher . $headmaster;
		//END PDF HTML DATA	

		$html = $html_header . $content . $html_footer;	

		$pdf = App::make('dompdf');
		$pdf->loadHTML($html);
		
		$customPaper = array(0,0,750,1350);		

		if(count($student_subjects) <= 10) :
			$customPaper = 'a3';
		endif;	

		return PDF::loadHTML($html)->setPaper($customPaper, 'landscape')->setWarnings(false)->stream('transcript.pdf');

	}


	public function indexB() {

		$data = Input::all();
		/* $validation = ConfigMark::transcriptValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withErrors($validation);
		endif; */

		$guardian_mobile = Session::get('guardian_mobile');
		$guardian = Guardian::whereGuardian_mobile($guardian_mobile)->first();
		$academic_infos = AcademicInfo::whereStudent_id($guardian->student_id)
										  ->orderBy('academic_year','desc')
										  ->first();

		$academic_year = $academic_infos->academic_year;
		$classe_id = $academic_infos->classe_id;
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

		$section_position = '';
		$overall_position = '';
		$roll = $academic_infos->roll;
		$department_id = $academic_infos->department_id;
		$section_id = $academic_infos->section_id;
		$exam_id = Input::get('exam_id');

		// Result Publish Checker
		$publish_result = PublishResult::whereAcademic_year($academic_year)
									   ->whereClasse_id($classe_id)
									   ->whereExam_id($exam_id)
									   ->first();

		if(isset($publish_result)) :
			$today = date('Y-m-d');
			$publish_date = $publish_result->publish_date;
			$close_date = $publish_result->close_date;

			if($today < $publish_date) :
				$error_message = 'The result is not yet published';
				return Redirect::back()->withError_message($error_message);
			endif;	

			if($today > $close_date) :
				$error_message = 'Results have already been published and is now closed!';
				return Redirect::back()->withError_message($error_message);
			endif;
		else :
			$error_message = 'The result is not yet published';
			return Redirect::back()->withError_message($error_message);
		endif;
		// End Result Publish Checker

		$academic_infos = AcademicInfo::whereClasse_id($classe_id)
									->whereDepartment_id($department_id)
									->whereSection_id($section_id)
									->whereAcademic_year($academic_year)
									->whereRoll($roll)
									->get();

    if(!count($academic_infos)) :
			$error_message = 'Student information is not correct';
			return Redirect::back()->withError_message($error_message);
		endif;
if(	$exam_id >0)
{		$check_status = ResultTotal::whereAcademicinfo_id($academic_infos[0]->id)
											->whereStatus(1)
											->whereExam_id($exam_id)
											->count();
}
else 
{
    	$check_status = ResultFinal::whereAcademicinfo_id($academic_infos[0]->id)
											->whereStatus(1)
											->whereExam_id($exam_id)
											->count();
}

		if($check_status < 1) :
			$error_message = 'You can not download your transcript please contact your teacher';
			return Redirect::back()->withError_message($error_message);
		endif;

    $subjects = Subject::join('classe_subject', 'classe_subject.subject_id', '=', 'subjects.id')
								->where(function($query) use ($classe_id, $department_id) {

									if(isset($classe_id) && $classe_id != '') :
										$query->whereClasse_id($classe_id);
									endif;

									if(isset($department_id) && $department_id != '') :
										$query->whereDepartment_id($department_id);
									endif;
								})->select('subjects.*')->orderBy('id')->get();
		
		// For Single Exam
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
	                          ->get();
	    
	    $result_merit_class = ResultTotal::join('academic_infos','academic_infos.id','=','result_totals.academicinfo_id')
	                        ->where('academic_infos.classe_id','=',$classe_id)
	                        ->where('result_totals.exam_id','=',$exam_id)
	                        ->where('academic_infos.academic_year','=',$academic_year)
	                        ->selectRaw('*')
	                        ->orderBy('result_totals.gpa','DSC')
	                        ->orderBy('result_totals.total_mark','DSC')
	                        ->get();

			$result_exam_sub_particles = ConfigExamParticle::join('xmparticles','xmparticles.id','=','config_exam_particles.xmparticle_id')
																->join('subjects','subjects.id','=','config_exam_particles.subject_id')
																->whereClasse_id($classe_id)
																->whereDepartment_id($department_id)
																->select('xmparticles.name as xmparticles_name','xmparticles.short_name as xmparticles_short_name','config_exam_particles.*','subjects.*','subjects.id as subjectID','xmparticles.id as xmparticles_id')
																->get();

			$classe_subject_ids = ClasseSubject::whereClasse_id($classe_id)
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

			$xmparticles = Xmparticle::all();
			$school = School::whereId(Session::get('school_id'))->first();
			
			// Check School Database
			$template_transcript = "exam.transcript.transcript";
			if ($school->database == 'easysch2_rglhs') {
		    $template_transcript = "exam.transcript.labtranscript";
		  }
		   elseif ($school->database == 'easysch2_skhscl') {
		    $template_transcript = 'exam.transcript.ssctranscript';
		  }
  		/*  elseif ($school->database == 'easysch2_mainam') {
  		    	$template_transcript="exam.transcript.transcript";
  		  }
  		  elseif ($school->database == 'easysch2_pnschool2') {
  		   
  		  }*/ 
  		  // End Check School Database

		  $logo_path = ltrim($school->logo, '/');
		  $school_logo = "<img src='" . $logo_path . "' class='logo'/>";
		  $logo_path = explode('/', $logo_path);

		  include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
		 	$mpdf = new mPDF();
		 	$mpdf->allow_charset_conversion = true;
		  $mpdf->charset_in = 'UTF-8';
		  
		  if ($school->database == 'easysch2_skhscl') {
		   $mpdf->AddPage('p');
		  }
		  else
		  {
		      	$mpdf->AddPage('L');
		  }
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
		  $mpdf->WriteHTML(View::make($template_transcript)->withAcademic_infos($academic_infos)->withAcademic_year($academic_year)->withSubjects($subjects)->withSchool($school)->withLogo_path($logo_path)->withExam_id($exam_id)->withResult_merit_sections($result_merit_sections)->withResult_merit_class($result_merit_class)->withXmparticles($xmparticles)->withResult_exam_subs($result_exam_subs)->withClasse_id($classe_id)->withSection_id($section_id)->withParentsubjects($parentsubjects));
		 	$mpdf->Output('transcript.pdf', 'D');

		}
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

			$xmparticles = Xmparticle::all();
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

		$master_content = Input::get('master_content');
		$exam_id = Input::get('exam_id');
		$classe_id = Input::get('classe_id');

		$exams = Exam::join('classe_exam', 'exams.id', '=', 'classe_exam.exam_id')
						->whereClasse_id($classe_id)
						->select('exams.*')
						->orderBy('id')
						->get();		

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

		$html = $html_header . $master_content . $html_footer;	

		$customPaper = 'a3';

		if($exam_id == 0) :
			$customPaper = 'a3';		

			if(count($exams) > 2) :
				$customPaper = 'a3';	
			endif;	
		endif;

		return PDF::loadHTML($html)->setPaper($customPaper, 'landscape')->setWarnings(false)->download('transcripts.pdf');		

	}

}