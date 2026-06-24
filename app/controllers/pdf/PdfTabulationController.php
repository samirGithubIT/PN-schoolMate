<?php

class PdfTabulationController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
	}


	public function index() {

		$school_id = Auth::user()->school_id;
		$school_name = School::whereId($school_id)->pluck('name');

		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));

		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$class = Classe::whereId($classe_id)->first();

		$class_percentage_rule = 33;
		$percentage_pass_value = PassPercentageValue::whereClasse_id($classe_id)->pluck('percentage_pass_val');
		if(isset($percentage_pass_value)) :
			$class_percentage_rule = $percentage_pass_value;
		endif;

		$department_id = Esm::filterInput('department_id', Input::get('department_id'));
		$department = Department::whereId($department_id)->first();

		$section_id = Esm::filterInput('section_id', Input::get('section_id'));
		$section = Section::whereId($section_id)->first();

		$exam_id = Esm::filterInput('exam_id', Input::get('exam_id'));
		$exam = Exam::whereId($exam_id)->first();

		$result_type = Esm::filterInput('result_type', Input::get('result_type'));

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


		// Mark Based Calculation
		if(isset($section->name)) :
			$section_name =  $section->name;
			$section_tbl_th = '';
		else :
			$section_name = 'All';
			$section_tbl_th = "<th rowspan='3'>Section</th>";	
		endif;	

		$subject_tbl_th = '';
		foreach($subjects as $subject) :
			$this_particles_count = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->count();							
			$subject_tbl_th .= "<th colspan='" . $this_particles_count . "'>" . $subject->name . "</th>";	
		endforeach;		

		$subject_particle_th = '';
		foreach($subjects as $subject) :	
			$this_subject_particles = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->get();
			foreach($this_subject_particles as $this_subject_particle) :
					$short_name = Xmparticle::whereId($this_subject_particle->xmparticle_id)->pluck('short_name');
					$total = $this_subject_particle->total;
					$subject_particle_th .= "<th>" . $short_name . "<br>" . number_format($total, 2, '.', '') . "</th>";
			endforeach;
		endforeach;		

		$subject_particle_highest = '';
		foreach($subjects as $subject) :

			if($section_id == '') :
				$pick_config_marks = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereExam_id($exam_id)->whereSubject_id($subject->id)->get(); 
			else :	
				$pick_config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSection_id($section_id)->whereExam_id($exam_id)->whereSubject_id($subject->id)->first(); 
			endif;				
		
			$this_subject_parts = ConfigExamParticle::whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSubject_id($subject->id)->get(); 

			foreach($this_subject_parts as $this_subject_part) :

					if($section_id != '') :
						$highest_mark = Mark::whereConfigmark_id($pick_config_mark->id)->whereXmparticle_id($this_subject_part->xmparticle_id)->max('mark'); 				
				 	endif;

				 	if($section_id == '') :
				 		$highest_marks = [];
				 		foreach($pick_config_marks as $pick_config_mark) :
							$highest_marks[] = Mark::whereConfigmark_id($pick_config_mark->id)->whereXmparticle_id($this_subject_part->xmparticle_id)->max('mark');
				 		endforeach;
				 		$highest_mark = max($highest_marks);
				 	endif;	

				$subject_particle_highest .= "<th>$highest_mark</th>";
			endforeach;
		endforeach;		

		if($result_type == 1) :
			$academic_infos_td = '';
			$list_count = 0;
			foreach($academic_infos as $academic_info) :

				$list_count++;
				$this_student_total = 0; 
				$this_student_fails = [];
				$parent_paper_optionals = [];

				$uncount_sub = UncountSubject::whereClasse_id($class->id)->whereDepartment_id($department->id)->get();
				$uncount_sub_exit = UncountSubject::whereClasse_id($class->id)->whereDepartment_id($department->id)->count();

				$un_cat_total_mark = 0;
				$un_sub_gpa = 0;
				$uncount_sub_count = 0;
				if($uncount_sub_exit > 0) :	
					foreach ($uncount_sub as $key => $value) {
						$uncount_sub_count++;
						$unct = ConfigMark::whereAcademic_year($academic_info->academic_year)
		    									->whereClasse_id($class->id)
		    									->whereDepartment_id($department->id)
		    									->whereSection_id($academic_info->section_id)
		    									->whereExam_id($exam->id)
		    									->whereSubject_id($value->subject_id)
		    									->first();
						$unmark = Mark::whereAcademicinfo_id($academic_info->id)
			        							->whereConfigmark_id($unct->id)
			        							->sum('mark');	
			      $un_sub_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($value->subject_id)->get();
			        	//return $un_sub_total;
			      $this_tot=0;
	        	foreach ($un_sub_total as $key => $val) {
	        		$this_tot += $val->total;
	        	}
	        	//return $this_tot;
	        	$un_sub_gpa_list = Esm::gradePoint($unmark, $this_tot);
	        	
	        	$un_sub_gpa += $un_sub_gpa_list['point'];
	        	
	        	$un_cat_total_mark += $unmark;
				  }
			  endif;

				$this_section_td = '';
				if(!isset($section->name)) :
					$this_section_td = "<td>" . $academic_info->section->name . "</td>";
				endif;	

				$this_roll_td = "<td>" . $academic_info->roll . "</td>";
				$this_name_td = "<td style='text-align:left'>" . $academic_info->student->name . "</td>";	

				$this_particles_td = '';
				foreach($subjects as $subject) :

					$this_subject_has = 1;			
					$this_subject_total = 0;
					$this_subject_count_total = 0;
					$subject_total = 0;	

					$uncount_sub_is = UncountSubject::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->count();					
					$this_total_mark = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->sum('total');
					$this_subject_particles = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->get(); 
					$config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSection_id($academic_info->section_id)->whereExam_id($exam->id)->whereSubject_id($subject->id)->first(); 
					$is_it_paper = PaperSubject::whereSubject_id($subject->id)->count();						

					$fourth_subject_class = '';
					if($class->has_optional_subject == 1) :

						$this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($subject->id)->count();
						if($this_is_optional > 0) :
							$fourth_subject_class = 'fourth-subject';
						endif;

						if($this_is_optional == 0) :
							if($is_it_paper > 0) :
								$parent_id = PaperSubject::whereSubject_id($subject->id)->pluck('parentsubject_id');
								$rest_papers = PaperSubject::whereParentsubject_id($parent_id)->where('subject_id', '!=', $subject->id)->get();					
								foreach($rest_papers as $rest_paper) :
									$this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($rest_paper->subject_id)->count();
									if($this_is_optional > 0) :
										$fourth_subject_class = 'fourth-subject';
										break;
									endif;	
								endforeach;	
							endif;
						endif;	

					endif;	

					foreach($this_subject_particles as $this_subject_particle) :
 
						$this_particle_pass = 1;
						$pass_mark = $this_subject_particle->pass;
						$mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($config_mark->id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->first(); 
						$config_exam_particle = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->first();							
						
						if(isset($mark->mark) && $mark->mark != '') :

							if($mark->mark < $pass_mark) :

								$is_it_paper = PaperSubject::whereSubject_id($subject->id)->count();

								if($is_it_paper == 0) :
									if($uncount_sub_is != 1) :
									if($fourth_subject_class == '') :
										$this_student_fails[] = 'fail';
									endif;
									endif;
								endif;	
								
								$this_particle_pass = 0;

							endif;

							if($is_it_paper > 0) :

								$parent_subject_id = PaperSubject::whereSubject_id($subject->id)->pluck('parentsubject_id');
								
								$particle_total_mark = 0;
								$particle_total_pass = 0;
								$particle_total_total = 0;
								$particular_xmparticle = $this_subject_particle->xmparticle_id;

								foreach($subjects as $subject_find) :

									$is_this_calculative = PaperSubject::whereSubject_id($subject_find->id)->whereParentsubject_id($parent_subject_id)->count();

									if($is_this_calculative > 0) :

										$pick_config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSection_id($academic_info->section_id)->whereExam_id($exam->id)->whereSubject_id($subject_find->id)->first(); 					

										$pick_mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($pick_config_mark->id)->whereXmparticle_id($particular_xmparticle)->first();

										$pick_xmparticle = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject_find->id)->whereXmparticle_id($particular_xmparticle)->first(); 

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
								endif;	

							endif;									

						else :
							
							$this_subject_has = 0;

						endif;	

						if($this_subject_has == 1) :
							if($this_particle_pass == 1) :
								$this_particles_td .= "<td>" . $mark->mark . "</td>";
							endif;
							if($this_particle_pass == 0) :
								$this_particles_td .= "<td>" . $mark->mark . "</td>";
							endif;					
						else :
							$this_particles_td .= "<td></td>";
						endif;	

						if(isset($mark->mark) && $mark->mark != '') :
							if(is_numeric($mark->mark)) :
								$this_subject_total += $mark->mark;
								$this_subject_count_total += (($mark->mark * $config_exam_particle->percentage)/$this_subject_particle->total);
								$subject_total += $this_subject_particle->total;						
							endif;
						endif;

					endforeach;

					if($this_subject_has == 1) :

						// Calculate Optional
						if($class->has_optional_subject == 1) :
								
							if($this_is_optional > 0) :
								
								if($is_it_paper == 0) :

									$fourty_percent = $this_total_mark * (40/100);

									if($this_subject_total <= $fourty_percent) :
										$this_subject_total = 0;
									endif;	

									if($this_subject_total > $fourty_percent) :
										$this_subject_total = $this_subject_total - $fourty_percent;
									endif;	

								endif;

								if($is_it_paper > 0) :

									$parent_id = PaperSubject::whereSubject_id($subject->id)->pluck('parentsubject_id');

									$before_optionals = in_array($parent_id, $parent_paper_optionals);

									if($before_optionals == false) :

										$paper_subjects = PaperSubject::whereParentsubject_id($parent_id)->get();

										$get_total_paper = 0;
										$paper_total = 0;
										foreach($paper_subjects as $paper_subject) :
											$paper_config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSection_id($academic_info->section_id)->whereExam_id($exam->id)->whereSubject_id($paper_subject->subject_id)->first(); 
											$this_paper_mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($paper_config_mark->id)->sum('mark');
											$this_paper_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($paper_subject->subject_id)->sum('total'); 
											$get_total_paper += $this_paper_mark;
											$paper_total += $this_paper_total;
										endforeach;

										$fourty_percent = $paper_total * (40/100);

										if($get_total_paper <= $fourty_percent) :
											$get_total_paper = 0;
										endif;	

										if($get_total_paper > $fourty_percent) :
											$get_total_paper = $get_total_paper - $fourty_percent;
										endif;	

										$this_subject_total = $get_total_paper;

										$parent_paper_optionals[] = $parent_id;

									else :	

										$this_subject_total = 0;
									endif;
								endif;
							endif;
						endif;

						// Add Student total
						if($fourth_subject_class == '') :
							$this_student_total += $this_subject_total;
						else :					
							$this_student_total += $this_subject_total;
						endif;

						if($fourth_subject_class == '') :
							if($is_it_paper == 0) :
								$passing_limit = floor(($subject_total * $class_percentage_rule)/100);
								if($uncount_sub_is!=1):
								if($this_subject_total < $passing_limit) :
									$this_student_fails[] = 'fail';
								endif;
								endif;
							endif;	
						endif;							

					endif;	

				endforeach;

				$this_total_td = "<td>" . number_format($this_student_total-$un_cat_total_mark, 2, '.', '') . "</td>";

				if(count($this_student_fails) > 0) :
					$this_status_td = "<td>Fail</td>";
				else : 
					$this_status_td = "<td>Pass</td>";
				endif;

				$academic_infos_td .= "<tr>" . 
									$this_section_td .
									$this_roll_td . 
									$this_name_td . 
									$this_particles_td .
									$this_total_td .
									$this_status_td . "</tr>";

				if($list_count%15 == 0) :

					$academic_infos_td .= "</table><div class='page-break'></div>";
					$academic_infos_td .= "<table border='1' cellspacing='0' cellpadding='2' class='mark'>";
					$academic_infos_td .= "<tr>" . $section_tbl_th . "
												<th rowspan='3'>Roll</th>
												<th rowspan='3'>Name</th> " .
												$subject_tbl_th . "
												<th rowspan='3'>Total Marks</th>
												<th rowspan='3'>Status</th>	
											</tr>
											<tr>" . 
												$subject_particle_th . 
											"</tr>
											<tr>" . 
												$subject_particle_highest .
											"</tr>";
				endif;
			endforeach;
		endif;
	  // End Mark Based Calculation	

		// GPA Based Calculation
			$subject_gpa_th = '';

			$parent_subject_list = [];

			foreach($subjects as $subject) :	
				$is_it_paper = PaperSubject::whereSubject_id($subject->id)->count();
				$subject_sum_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->sum('total');
				if($is_it_paper > 0) :
					$paper_subject = PaperSubject::whereSubject_id($subject->id)->first();
					$parent_subject_id = $paper_subject->parentsubject_id;
					$rst_papers = PaperSubject::whereParentsubject_id($parent_subject_id)->where('subject_id', '!=', $subject->id)->get();	
					foreach($rst_papers as $rst_paper) :
						$paper_sum_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($rst_paper->subject_id)->sum('total');
						if(isset($paper_sum_total)) :					
							$subject_sum_total += $paper_sum_total;
						endif;
					endforeach;				
					$parent_subject = ParentSubject::find($parent_subject_id);
					$this_counted_before = in_array($parent_subject->name, $parent_subject_list);

					if($this_counted_before == false) :
						$subject_gpa_th .= "<th>" . $parent_subject->name . "<br>(" . $subject_sum_total . ")</th>";						
					endif;
					$parent_subject_list[] = $parent_subject->name;
				else :
					$subject_gpa_th .= "<th>" . $subject->name . "<br>(" . $subject_sum_total . ")</th>";			
				endif;			
			endforeach;				

			if($result_type == 3) :

				if(isset($section->name)) :
					$section_name =  $section->name;
					$section_tbl_th = '';
				else :
					$section_name = 'All';
					$section_tbl_th = "<th>Section</th>";	
				endif;	

				$academic_infos_td = '';	
				$list_count = 0;			
				foreach($academic_infos as $academic_info) :

					$list_count++;
					$this_student_fails = [];
					$this_student_points = 0;
					$subject_count = 0;

					$uncount_sub = UncountSubject::whereClasse_id($class->id)->whereDepartment_id($department->id)->get();

					$uncount_sub_exit = UncountSubject::whereClasse_id($class->id)->whereDepartment_id($department->id)->count();

					$un_cat_total_mark=0;
					$un_sub_gpa=0;
					$uncount_sub_count=0;
					if($uncount_sub_exit > 0) :	
						foreach ($uncount_sub as $key => $value) {
							$uncount_sub_count++;
							$unct = ConfigMark::whereAcademic_year($academic_info->academic_year)
			    									->whereClasse_id($class->id)
			    									->whereDepartment_id($department->id)
			    									->whereSection_id($academic_info->section_id)
			    									->whereExam_id($exam->id)
			    									->whereSubject_id($value->subject_id)
			    									->first();
							$unmark = Mark::whereAcademicinfo_id($academic_info->id)
				        							->whereConfigmark_id($unct->id)
				        							->sum('mark');	
				        	$un_sub_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($value->subject_id)->get();
				        	//return $un_sub_total;
				        	$this_tot=0;
				        	foreach ($un_sub_total as $key => $val) {
				        		$this_tot+=$val->total;
				        	}
				        	//return $this_tot;
				        	$un_sub_gpa_list=Esm::gradePoint($unmark, $this_tot);
				        	
				        	$un_sub_gpa+=$un_sub_gpa_list['point'];
				        	
				        	$un_cat_total_mark+=$unmark;      
			        															
					    }
				    endif;					

					$this_section_td = '';
					if(!isset($section->name)) :
						$this_section_td = "<td>" . $academic_info->section->name . "</td>";
					endif;	

					$this_roll_td = "<td>" . $academic_info->roll . "</td>";
					$this_name_td = "<td style='text-align:left'>" . $academic_info->student->name . "</td>";

					$this_subject_grade = '';
					$parent_subject_list = [];
					foreach($subjects as $subject) :

						$is_it_paper = PaperSubject::whereSubject_id($subject->id)->count();

						if($is_it_paper == 0) :

							$this_subject_fails = [];
							$this_subject_total = 0;
							$subject_total = 0;							
							$this_subject_has = 1;

							$uncount_sub_is = UncountSubject::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->count();

							$this_total_mark = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->sum('total');
							$this_subject_particles = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->get(); 
							$config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSection_id($academic_info->section_id)->whereExam_id($exam->id)->whereSubject_id($subject->id)->first(); 

							$fourth_subject_class = '';
							if($class->has_optional_subject == 1) :
								$this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($subject->id)->count();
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
										if($uncount_sub_is!=1) :
										$this_student_fails[] = 'fail';
										$this_subject_fails[] = 'fail';
										endif;
									endif;
								endif;								

								if(count($this_subject_fails) > 0) :
									$this_subject_total = 0;
								endif;	

								$grade_point = Esm::gradePoint(round($this_subject_total), round($this_total_mark));

								//Calculate Optional
								if($class->has_optional_subject == 1) :
									$this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($subject->id)->count();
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

							if($this_subject_has == 0) :
								$this_subject_grade .= "<td></td>";
							endif;	

							if($this_subject_has == 1) :
								$this_subject_grade .= "<td>" . $grade_point['grade'] . "</td>";
							endif;	

						//$is_it_paper == 0 end	
						else :
						//$is_it_paper > 0

							$fourth_subject_class = '';
							if($class->has_optional_subject == 1) :

								$this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($subject->id)->count();
								if($this_is_optional > 0) :
									$fourth_subject_class = 'fourth-subject';
								endif;

								if($this_is_optional == 0) :
									$parent_id = PaperSubject::whereSubject_id($subject->id)->pluck('parentsubject_id');
									
									$rest_papers = PaperSubject::whereParentsubject_id($parent_id)->where('subject_id', '!=', $subject->id)->get();					
									foreach($rest_papers as $rest_paper) :
										$this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($rest_paper->subject_id)->count();
										if($this_is_optional > 0) :
											$fourth_subject_class = 'fourth-subject';
											break;
										endif;	
									endforeach;	
								endif;	

							endif;								

							$paper_subject = PaperSubject::whereSubject_id($subject->id)->first();
							$parent_subject_id = $paper_subject->parentsubject_id;
							$parent_subject = ParentSubject::find($parent_subject_id);
							$this_counted_before = in_array($parent_subject->name, $parent_subject_list);
							
							if($this_counted_before == false) :

								$this_subject_fails = [];
								$this_subject_total = 0;
								$this_subject_total_mark = 0;
								$this_subject_has = 1;						

								$papers_no = 0;
								foreach($subjects as $call_subject) :

									$is_this_paper = PaperSubject::whereSubject_id($call_subject->id)
																->whereParentsubject_id($parent_subject_id)
																->count();

									if($is_this_paper > 0) :

										$this_total_mark = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($call_subject->id)->sum('total');
										$this_subject_total_mark += $this_total_mark;
										$this_subject_particles = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($call_subject->id)->get(); 
										$config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSection_id($academic_info->section_id)->whereExam_id($exam->id)->whereSubject_id($call_subject->id)->first(); 

										foreach($this_subject_particles as $this_subject_particle) :

											$pass_mark = $this_subject_particle->pass;
											$mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($config_mark->id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->first(); 

											if(isset($mark->mark) && $mark->mark != '') :

												$particle_total_mark = 0;
												$particle_total_pass = 0;
												$particle_total_total = 0;									
												$particular_xmparticle = $this_subject_particle->xmparticle_id;

												foreach($subjects as $subject_find) :

													$is_this_calculative = PaperSubject::whereSubject_id($subject_find->id)->whereParentsubject_id($parent_subject_id)->count();

													if($is_this_calculative > 0) :

														$pick_config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSection_id($academic_info->section_id)->whereExam_id($exam->id)->whereSubject_id($subject_find->id)->first(); 					

														$pick_mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($pick_config_mark->id)->whereXmparticle_id($particular_xmparticle)->first();

														$pick_xmparticle = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject_find->id)->whereXmparticle_id($particular_xmparticle)->first(); 

														if(isset($pick_mark) && isset($pick_xmparticle)) :

															$particle_total_mark += $pick_mark->mark;
															$particle_total_pass += $pick_xmparticle->pass;
															$particle_total_total += $pick_xmparticle->total;

														endif;	

													endif;	

												endforeach;	

												$paper_sumpass_particle = floor(($particle_total_total * $class_percentage_rule)/100);

												if($particle_total_mark < $paper_sumpass_particle) :
													if($uncount_sub_is!=1) :
													$this_student_fails[] = 'fail';
													$this_subject_fails[] = 'fail';
													endif;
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

									if($fourth_subject_class == '') :
										$subject_count++;
									endif;

									if(count($this_subject_fails) > 0) :
										$this_subject_total = 0;
									endif;	

									$grade_point = Esm::gradePoint(round($this_subject_total), round($this_subject_total_mark));

									//Calculate Optional

									if($class->has_optional_subject == 1) :

										if($this_is_optional > 0) :

											$parent_id = PaperSubject::whereSubject_id($subject->id)->pluck('parentsubject_id');

											$paper_subjects = PaperSubject::whereParentsubject_id($parent_id)->get();

											$paper_total = 0;
											foreach($paper_subjects as $paper_subject) :
												$paper_config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSection_id($academic_info->section_id)->whereExam_id($exam->id)->whereSubject_id($paper_subject->subject_id)->first(); 
												$this_paper_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($paper_subject->subject_id)->sum('total'); 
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
						
								if($this_subject_has == 0) :
									$this_subject_grade .= "<td></td>";
								endif;	

								if($this_subject_has == 1) :
									$this_subject_grade .= "<td>" . $grade_point['grade'] . "</td>";
								endif;									

							endif;

							$parent_subject_list[] = $parent_subject->name;

						endif;	
						//$is_it_paper						

					endforeach;

						if(count($this_student_fails) > 0) :
							$this_gpa_td = "<td>0.00</td>";
							$this_status_td = "<td>Fail</td>";
						else : 
							$this_gpa_td = "<td>" . Esm::gpa($this_student_points-$un_sub_gpa,$subject_count-$uncount_sub_count) . "</td>";
							$this_status_td = "<td>Pass</td>";
						endif;

					$academic_infos_td .= "<tr>" . 
										$this_section_td .
										$this_roll_td . 
										$this_name_td . 
										$this_subject_grade .
										$this_gpa_td .
										$this_status_td . "</tr>";

					if($list_count%18 == 0) :

						$academic_infos_td .= "</table><div class='page-break'></div>";
						$academic_infos_td .= "<table border='1' cellspacing='0' cellpadding='2'>";
						$academic_infos_td .= "<tr>" . $section_tbl_th . "
													<th>Roll</th>
													<th>Name</th> " .
													$subject_gpa_th . "
													<th>GPA</th>
													<th>Status</th>	
											   </tr>";
					endif;																
					
				endforeach;
			endif;	
		// End GPA Based Calculation		

		// Both Based Calculation
		if($result_type == 5) :

			if(isset($section->name)) :
				$section_name =  $section->name;
				$section_tbl_th = '';
			else :
				$section_name = 'All';
				$section_tbl_th = "<th>Section</th>";	
			endif;	

			$academic_infos_td = '';	
			$list_count = 0;			
			foreach($academic_infos as $academic_info) :

				$list_count++;
				$this_student_total = 0; 	
				$this_student_fails = [];
				$this_student_points = 0;
				$subject_count = 0;

				$school = School::whereId(Session::get('school_id'))->first();
				$uncount_sub = UncountSubject::whereClasse_id($class->id)->whereDepartment_id($department->id)->get();
				$uncount_sub_exit = UncountSubject::whereClasse_id($class->id)->whereDepartment_id($department->id)->count();

				$un_cat_total_mark = 0;
				$un_sub_gpa = 0;
				$uncount_sub_count = 0;
				if($uncount_sub_exit > 0) :	
					foreach ($uncount_sub as $key => $value) {
						$uncount_sub_count++;
						$unct = ConfigMark::whereAcademic_year($academic_info->academic_year)
									->whereClasse_id($class->id)
									->whereDepartment_id($department->id)
									->whereSection_id($academic_info->section_id)
									->whereExam_id($exam->id)
									->whereSubject_id($value->subject_id)
									->first();
						$unmark = Mark::whereAcademicinfo_id($academic_info->id)
      							->whereConfigmark_id($unct->id)
      							->sum('converted_mark');
			      $un_sub_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($value->subject_id)->get();
			        	//return $un_sub_total;
			      $this_tot = 0;
	        	foreach ($un_sub_total as $key => $val) {
	        		$this_tot += $val->total;
	        	}
	        	//return $this_tot;
	        	$un_sub_gpa_list = Esm::gradePoint($unmark, $this_tot);	        	
	        	$un_sub_gpa += $un_sub_gpa_list['point'];	        	
	        	$un_cat_total_mark += $unmark;														
			    }
		    endif;

				$this_section_td = '';
				if(!isset($section->name)) :
					$this_section_td = "<td>" . $academic_info->section->name . "</td>";
				endif;	

				$this_roll_td = "<td>" . $academic_info->roll . "</td>";
				$this_name_td = "<td style='text-align:left'>" . $academic_info->student->name . "</td>";

				$this_subject_details = '';
				$parent_subject_list = [];

				foreach($subjects as $subject) :

					$is_it_paper = PaperSubject::whereSubject_id($subject->id)->count();

					if($is_it_paper == 0) :

						$this_subject_fails = [];
						$this_subject_total = 0;
						$this_subject_count_total = 0;	
						$subject_total = 0;								
						$this_subject_has = 1;

						$uncount_sub_is = UncountSubject::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->count();

						$this_total_mark = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->sum('particle_convert');
						$this_subject_particles = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->get(); 
						$config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSection_id($academic_info->section_id)->whereExam_id($exam->id)->whereSubject_id($subject->id)->first(); 

						$fourth_subject_class = '';
						if($class->has_optional_subject == 1) :
							$this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($subject->id)->count();
							if($this_is_optional > 0) :
								$fourth_subject_class = 'fourth-subject';
							endif;
						endif;

						foreach($this_subject_particles as $this_subject_particle) :

							$pass_mark = $this_subject_particle->pass_particle_convert;
							$mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($config_mark->id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->first(); 
							$config_exam_particle = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->first();								

							if(isset($mark->converted_mark) && $mark->converted_mark != '') :

								if($mark->converted_mark < $pass_mark) :
									if($fourth_subject_class == '') :
										$this_student_fails[] = 'fail';
									endif;
									$this_subject_fails[] = 'fail';
								endif;	

								if(is_numeric($mark->converted_mark)) :
									$this_subject_total += $mark->converted_mark;
									$this_subject_count_total += (($mark->converted_mark * $config_exam_particle->percentage)/$this_subject_particle->particle_convert);						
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
								if($this_subject_total < $passing_limit) :
									if($uncount_sub_is!=1) :
									$this_student_fails[] = 'fail';
									$this_subject_fails[] = 'fail';
									endif;
								endif;
							endif;

							$before_sent_gp = number_format($this_subject_total, 2, '.', '');
							$this_subject_count_total = number_format($this_subject_count_total, 2, '.', '');							
							$single_subject_mark = $before_sent_gp;

							if(count($this_subject_fails) > 0) :
								$this_subject_total = 0;
							endif;
							
							$grade_point = Esm::gradePoint(round($this_subject_total), round($this_total_mark));
							
							// Calculate Optional
							if($class->has_optional_subject == 1) :
								$this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($subject->id)->count();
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

									if($before_sent_gp <= $fourty_percent) :
										$before_sent_gp = 0;
									endif;	

									if($before_sent_gp > $fourty_percent) :
										$before_sent_gp = $before_sent_gp - $fourty_percent;
									endif;								

								endif;
							endif;			

							$this_student_points += $grade_point['point'];
					
							if($fourth_subject_class == '') :
								$this_student_total += $before_sent_gp;
							else :					
								$this_student_total += $before_sent_gp;
							endif;
						endif;

						if($this_subject_has == 0) :
							$this_subject_details .= "<td></td>";
						endif;	

						if($this_subject_has == 1) :
							$this_subject_details .= "<td>" . $grade_point['grade'] . "<br>" . $single_subject_mark . "</td>";
						endif;	

					//$it_it_paper == 0
					else :
					//$is_it_paper > 0	

						$fourth_subject_class = '';
						if($class->has_optional_subject == 1) :

							$this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($subject->id)->count();
							if($this_is_optional > 0) :
								$fourth_subject_class = 'fourth-subject';
							endif;

							if($this_is_optional == 0) :
								$parent_id = PaperSubject::whereSubject_id($subject->id)->pluck('parentsubject_id');
								
								$rest_papers = PaperSubject::whereParentsubject_id($parent_id)->where('subject_id', '!=', $subject->id)->get();					
								foreach($rest_papers as $rest_paper) :
									$this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($rest_paper->subject_id)->count();
									if($this_is_optional > 0) :
										$fourth_subject_class = 'fourth-subject';
										break;
									endif;	
								endforeach;	
							endif;
						endif;							
					
						$paper_subject = PaperSubject::whereSubject_id($subject->id)->first();
						$parent_subject_id = $paper_subject->parentsubject_id;
						$parent_subject = ParentSubject::find($parent_subject_id);
						$this_counted_before = in_array($parent_subject->name, $parent_subject_list);
						
						if($this_counted_before == false) :

							$this_subject_fails = [];
							$this_subject_total = 0;
							$this_subject_count_total = 0;									
							$this_subject_total_mark = 0;
							$this_subject_has = 1;						

							$papers_no = 0;
							foreach($subjects as $call_subject) :

								$is_this_paper = PaperSubject::whereSubject_id($call_subject->id)->whereParentsubject_id($parent_subject_id)->count();

								if($is_this_paper > 0) :

									$this_total_mark = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($call_subject->id)->sum('particle_convert');
									$this_subject_total_mark += $this_total_mark;
									$this_subject_particles = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($call_subject->id)->get(); 
									$config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSection_id($academic_info->section_id)->whereExam_id($exam->id)->whereSubject_id($call_subject->id)->first(); 

									foreach($this_subject_particles as $this_subject_particle) :

										$pass_mark = $this_subject_particle->pass_particle_convert;
										$mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($config_mark->id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->first(); 
										$config_exam_particle = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->first();									

										if(isset($mark->converted_mark) && $mark->converted_mark != '') :

											$particle_total_mark = 0;
											$particle_total_pass = 0;
											$particle_total_total = 0;													
											$particular_xmparticle = $this_subject_particle->xmparticle_id;

											foreach($subjects as $subject_find) :

												$is_this_calculative = PaperSubject::whereSubject_id($subject_find->id)->whereParentsubject_id($parent_subject_id)->count();

												if($is_this_calculative > 0) :

													$pick_config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSection_id($academic_info->section_id)->whereExam_id($exam->id)->whereSubject_id($subject_find->id)->first(); 					

													$pick_mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($pick_config_mark->id)->whereXmparticle_id($particular_xmparticle)->first();

													$pick_xmparticle = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject_find->id)->whereXmparticle_id($particular_xmparticle)->first(); 

													if(isset($pick_mark) && isset($pick_xmparticle)) :

														$particle_total_mark += $pick_mark->converted_mark;
														$particle_total_pass += $pick_xmparticle->pass_particle_convert;
														$particle_total_total += $pick_xmparticle->particle_convert;
													endif;
												endif;
											endforeach;

											$paper_sumpass_particle = floor(($particle_total_total * $class_percentage_rule)/100);

											if($particle_total_mark < $paper_sumpass_particle) :
												if($uncount_sub_is != 1) :
												$this_student_fails[] = 'fail';
												$this_subject_fails[] = 'fail';
												endif;
											endif;		

											if(is_numeric($mark->converted_mark)) :
												$this_subject_total += $mark->converted_mark;
												$this_subject_count_total += (($mark->converted_mark * $config_exam_particle->percentage)/$this_subject_particle->particle_convert);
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

								$before_sent_gp = number_format($this_subject_total, 2, '.', '');
								$this_subject_count_total = number_format($this_subject_count_total, 2, '.', '');								

								if(count($this_subject_fails) > 0) :
									$this_subject_total = 0;
								endif;	

								$grade_point = Esm::gradePoint(round($this_subject_total), round($this_subject_total_mark));

								// Calculate Optional
								if($class->has_optional_subject == 1) :

									if($this_is_optional > 0) :

										$parent_id = PaperSubject::whereSubject_id($subject->id)->pluck('parentsubject_id');
										$paper_subjects = PaperSubject::whereParentsubject_id($parent_id)->get();

										$get_total_paper = 0;
										$paper_total = 0;
										foreach($paper_subjects as $paper_subject) :
											$paper_config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSection_id($academic_info->section_id)->whereExam_id($exam->id)->whereSubject_id($paper_subject->subject_id)->first(); 
											$this_paper_mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($paper_config_mark->id)->sum('converted_mark');
											$this_paper_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($paper_subject->subject_id)->sum('particle_convert'); 
											$get_total_paper += $this_paper_mark;
											$paper_total += $this_paper_total;
										endforeach;

										$fourty_percent = $paper_total * (40/100);

										if($get_total_paper <= $fourty_percent) :
											$get_total_paper = 0;
										endif;	

										if($get_total_paper > $fourty_percent) :
											$get_total_paper = $get_total_paper - $fourty_percent;
										endif;

										$this_subject_count_total = number_format($get_total_paper, 2, '.', '');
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
								$this_student_total += $before_sent_gp;								

							endif;

							if($this_subject_has == 0) :
								$this_subject_details .= "<td></td>";
							endif;	

							if($this_subject_has == 1) :
								$this_subject_details .= "<td>" . $grade_point['grade'] . "<br>" . $before_sent_gp . "</td>";
							endif;

						endif;

						$parent_subject_list[] = $parent_subject->name;							

					endif;
					// $is_it_paper						

				endforeach;
				// End subject

					if(count($this_student_fails) > 0) :
						$this_gpa_td = "<td>0.00</td>";
					else :
						$this_gpa_td = "<td>" . Esm::gpa($this_student_points-$un_sub_gpa,$subject_count-$uncount_sub_count) . "</td>";
					endif;

					$total_marks_td = "<td>" . round($this_student_total - $un_cat_total_mark) . "</td>";
					// $total_marks_td = "<td>" . number_format($this_student_total-$un_cat_total_mark, 2, '.', '') . "</td>";

					if(count($this_student_fails) > 0) :
						$this_status_td = "<td>Fail</td>";
					else : 
						$this_status_td = "<td>Pass</td>";
					endif;		

				$academic_infos_td .= "<tr>" . 
														$this_section_td .
														$this_roll_td . 
														$this_name_td . 
														$this_subject_details .
														$this_gpa_td .
														$total_marks_td .
														$this_status_td . "</tr>";

				if($list_count%16 == 0) :

					$academic_infos_td .= "</table><div class='page-break'></div>";
					$academic_infos_td .= "<table border='1' cellspacing='0' cellpadding='2'>";
					$academic_infos_td .= "<tr>" . $section_tbl_th . "
																	<th>Roll</th>
																	<th>Name</th> " .
																	$subject_gpa_th . "
																	<th>GPA</th>
																	<th>Total Marks</th>
																	<th>Status</th>	
															  </tr>";
				endif;

			endforeach;
		endif;	
		// End Both Based Calculation				 
		
		$guardian = "<p class='guardian'><strong>Guardian</strong></p>";
		$class_teacher = "<p class='class-teacher'><strong>Class Teacher</strong></p>";
		$headmaster = "<p class='headmaster'><strong>" . $school->highest_post . "</strong></p>";
		$powered_by = "<p class='power_by'>Powered by: raj IT Solutions Ltd. (An ISO 9001:2015 Certified Company).</p>";

		// PDF HTML Data
		$html_header = "<!DOCTYPE html>
							<html lang='en'>	
								<head>
									<meta http-equiv='Content-Type' content='text/html; charset=utf-8'/>
									<meta http-equiv='X-UA-Compatible' content='IE=edge'>		
									<meta name='viewport' content='width=device-width, initial-scale=1'>

									<title>Tabulation Sheet</title>

									<link rel='stylesheet' type='text/css' href='css/pdf.css'/>								
								</head>

								<body>
									<div id='main-container' class='container-fluid'>";

	            $html_footer = "	</div> <!-- end main-container -->	
								</body>
							</html>	";

		$logo_path = ltrim($school->logo, '/');
		$school_logo = "<img src='" . $logo_path . "' class='logo'/>";

		$content = "<h3>
							" . $school_logo . $school->name . "<br/>
							" . $exam->name . " Exam, " . $academic_year . "<br>
							Class: " . $class->name . ",
							Group: " . $department->name . ",
							Section: " . $section_name . "
						</h3>" .$guardian . $class_teacher . $headmaster . $powered_by;

		if($result_type == 1) :
			$content .= "<table border='1' cellspacing='0' cellpadding='2' class='mark'>";
		else :
			$content .= "<table border='1' cellspacing='0' cellpadding='2'>";
		endif;					

		if($result_type == 1) :

			$content .= "<tr>" . $section_tbl_th . "
									<th rowspan='3'>Roll</th>
									<th rowspan='3'>Name</th> " .
									$subject_tbl_th . "
									<th rowspan='3'>Total Marks</th>
									<th rowspan='3'>Status</th>	
								</tr>
								<tr>" . 
									$subject_particle_th . 
								"</tr><tr>" . $subject_particle_highest ."</tr>".
								$academic_infos_td;
		endif;	

		if($result_type == 3) :

			$content .= "<tr>" . $section_tbl_th . "
									<th>Roll</th>
									<th>Name</th> " .
									$subject_gpa_th . "
									<th>GPA</th>
									<th>Status</th>	
								</tr>" . $academic_infos_td;
		endif;		

		if($result_type == 5) :
			
			$content .= "<tr>" . $section_tbl_th . "
									<th>Roll</th>
									<th>Name</th> " .
									$subject_gpa_th . "
									<th>GPA</th>
									<th>Total Marks</th>
									<th>Status</th>	
								</tr>" . $academic_infos_td . $guardian . $class_teacher . $headmaster . $powered_by;
		endif;				

		$content .= "</table>";		

		$html = $html_header . $content . $html_footer;

		$pdf = App::make('dompdf');
		$pdf->loadHTML($html);
		$customPaper = array(0,0,850,1550);

		if($result_type == 1) :
			$customPaper = 'a2';
		endif;

		if($result_type == 3) :
			$customPaper = 'a3';
		endif;

		if($result_type == 5) :
			$customPaper = 'a3';
		endif;

		return PDF::loadHTML($html)->setPaper($customPaper, 'landscape')->setWarnings(false)->stream('tabulation.pdf');

	}
}