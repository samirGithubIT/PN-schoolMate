@extends('studentpanel.layouts.default')

@section('sidemenu')
	@include('studentpanel.transcript.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Student Transcript</h4>
        </div>

        <table class='table table-bordered sheet'>
        	
        	<caption>
        		Name
        		<span>{{ $academic_info->student->name }}</span>
        		Academic Year
        		<span>{{ $academic_info->academic_year }}</span>
        		Class
        		<span>{{ $academic_info->classe->name }}</span>
        		Department
        		<span>{{ $academic_info->department->name }}</span>
        		Section
        		<span>{{ $academic_info->section->name }}</span>
        		Roll
        		<span>{{ $academic_info->roll }}</span>
        	</caption>

        	<tr>
        		<th colspan='2'></th>
	        	@foreach($student_subjects as $student_subject)
	        		<th colspan='2'>{{ Subject::whereId($student_subject)->pluck('name') }}</th>
	        	@endforeach
	        	<th>Total Marks</th>
	        </tr>	

	        <tr>
	        	<td rowspan="{{ $xmparticle_count+4 }}">{{ Exam::whereId($exam_id)->pluck('name') }}</td>
	        	<td></td>
	        	@foreach($student_subjects as $student_subject)
	        		<td>Obtained</td>
	        		<td>Highest <br/> Total</td>
	        	@endforeach
	        	<td rowspan="{{ $xmparticle_count+4 }}">{{ number_format($student_total, 2, '.', '') }}</td>
	        </tr>


	        @foreach($xmparticles as $xmparticle)
	        	<tr>	        	
	        		<td>{{ $xmparticle->name }}</td>
	        		@foreach($student_subjects as $student_subject)

	        			<?php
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
	        			?>		

	        			@if(isset($this_particle_mark))
	        				<td>{{ $this_particle_mark }}</td>
	        			@else 
	        				<td>0.00</td>
	        			@endif

	        			@if(isset($this_particle_total))
	        				@if(isset($this_particle_highest))
	        					<td>{{ $this_particle_highest . ' <br/> ' . number_format($this_particle_total, 2, '.', '') }}</td>
	        				@else
	        					<td>{{ '0.00 <br/> ' . number_format($this_particle_total, 2, '.', '') }}</td>
	        				@endif
	        			@else 
	        				<td>0.00</td>
	        			@endif

	        		@endforeach
	        	</tr>	        		
	        @endforeach

	        <tr>
	        	<td>Total</td>
	        	<?php $grade_points = []; ?>
	        	@foreach($student_subjects as $student_subject)
        			<?php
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

						//Check
							$this_subject_fails = [];
							$this_subject_has = 1;

							$this_subject_particles = ConfigExamParticle::whereClasse_id($academic_info->classe_id)->whereDepartment_id($academic_info->department->id)->whereSubject_id($student_subject)->get(); 

							$fourth_subject_class = '';
							if($class->has_optional_subject == 1) :
								$this_is_optional = FourthSubject::whereAcademicinfo_id($academic_info->id)->whereSubject_id($student_subject)->count();
								if($this_is_optional > 0) :
									$fourth_subject_class = 'fourth-subject';
								endif;
							endif;

							foreach($this_subject_particles as $this_subject_particle) :

								$pass_mark = $this_subject_particle->pass;
								$mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($configmark_id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->first(); 

								if(isset($mark->mark) && $mark->mark != '') :

									if($mark->mark < $pass_mark) :
										$this_subject_fails[] = 'fail';
									endif;	

								else :	

									$this_subject_has = 0;

								endif;

							endforeach;

							if($this_subject_has == 1) :

								if($fourth_subject_class == '') :
									$passing_limit = floor(($this_subject_total * $class_percentage_rule)/100);
									if($this_subject_obtained < $passing_limit) :
										$this_subject_fails[] = 'fail';
									endif;
								endif;											

								$gpa_sent_data = $this_subject_obtained;

								if(count($this_subject_fails) > 0) :
									$gpa_sent_data = 0;
								endif;	

							endif;
						//Check												
					
						$grade_points[] = Esm::gradePoint($gpa_sent_data, $this_subject_total);										
					?>
					
					<td colspan='2'>{{ $this_subject_obtained . ' (' . $this_subject_total . ')' }}</td>
				@endforeach									
	        </tr>

	        <tr>
	        	<td>Grade</td>
	        	@foreach($grade_points as $grade_point)
					<td colspan='2'>{{ $grade_point['grade'] }}</td>
				@endforeach	
	        </tr>

	        <tr>
	        	<td>Point</td>
	        	@foreach($grade_points as $grade_point)
					<td colspan='2'>{{ $grade_point['point'] }}</td>
				@endforeach	
	        </tr>	        

        </table>

	</div> <!-- end pnl -->

@stop        