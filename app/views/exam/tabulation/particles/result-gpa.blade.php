<tr>
	@if(!isset($section->name))
		<th>Section</th>
	@endif		

	<th>Roll</th>
	<th>Name</th>	

	<?php $parent_subject_list = []; ?>

	@foreach($subjects as $subject)	
		<?php
			$is_it_paper = PaperSubject::whereSubject_id($subject->id)->count();
			$subject_sum_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->sum('total');
		?>
		@if($is_it_paper > 0)
			<?php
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
			?>	

			@if($this_counted_before == false)
				<th>{{ $parent_subject->name . '<br>(' . $subject_sum_total . ')' }}</th>
			@endif

			<?php
				$parent_subject_list[] = $parent_subject->name;
			?>
		@else 
			<th>{{ $subject->name . '<br>(' . $subject_sum_total . ')' }}</th>		
		@endif			
	@endforeach

	<th>GPA</th>
	<th>Status</th>	
</tr>

@foreach($academic_infos as $academic_info)

	<?php 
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
	?>

	<tr>

		@if(!isset($section->name))
			<td>{{ $academic_info->section->name }}</td>
		@endif		
					
		<td>{{ $academic_info->roll }}</td>	
		<td style='text-align:left'>{{ $academic_info->student->name }}</td>

		<?php $parent_subject_list = []; ?>		

		@foreach($subjects as $subject)

			<?php
				$is_it_paper = PaperSubject::whereSubject_id($subject->id)->count();
			?>

			@if($is_it_paper == 0)

				<?php 

					$this_subject_fails = [];
					$this_subject_total = 0;
					$subject_total = 0;					
					$this_subject_has = 1;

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

					$fail_class = '';
					if(count($this_subject_fails) > 0) :
						$fail_class = 'red';
					endif;

				?>

				<td class="{{ $fail_class . ' ' . $fourth_subject_class }}">
					@if($this_subject_has == 1)
						{{ $grade_point['grade'] }}
					@endif	
				</td>

			@else 
				
				<?php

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

							if($fourth_subject_class == '') :
								$subject_count++;
							endif;

							if(count($this_subject_fails) > 0) :
								$this_subject_total = 0;
							endif;	

							$grade_point = Esm::gradePoint($this_subject_total, $this_subject_total_mark);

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

						$fail_class = '';
						if(count($this_subject_fails) > 0) :
							$fail_class = 'red';
						endif;	

				?>			
						
						<td class="{{ $fail_class . ' ' . $fourth_subject_class }}">
							@if($this_subject_has == 1)
								{{ $grade_point['grade'] }}
							@endif	
						</td>		

				<?php											

					endif;

					$parent_subject_list[] = $parent_subject->name;	

				?>				

			@endif	

		@endforeach

		@if(count($this_student_fails) > 0)
			<td>0.00</td>
			<td class='red'>Fail</td>
		@else 
			<td>{{ Esm::gpa($this_student_points-$un_sub_gpa,$subject_count-$uncount_sub_count) }}</td>
			<td class='green'>Pass</td>
		@endif

	</tr>
	
@endforeach