<tr>
	@if(!isset($section->name))
		<th rowspan='3'>Section</th>
	@endif		

	<th rowspan='3'>Roll</th>
	<th rowspan='3'>Name</th>	

 
	@foreach($subjects as $subject)	
		<?php $this_particles_count = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->count(); ?>							
		<th colspan="{{ $this_particles_count }}">{{ $subject->name }}</th>	
	@endforeach	

	<th rowspan='3'>Total Marks</th>
	<th rowspan='3'>Status</th>	
</tr>

<tr>
	@foreach($subjects as $subject)	
		<?php $this_subject_particles = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->get(); ?>
		@foreach($this_subject_particles as $this_subject_particle)
			<?php 
				$short_name = Xmparticle::whereId($this_subject_particle->xmparticle_id)->pluck('short_name');
				$total = number_format($this_subject_particle->total, 2, '.', '');
			 ?>
			<th>{{ $short_name . '<br>' . $total }}</th>
		@endforeach
	@endforeach
</tr>	

<tr>
	@foreach($subjects as $subject)	
		<?php 
			if($section_id == '') :
				$pick_config_marks = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department->id)->whereExam_id($exam->id)->whereSubject_id($subject->id)->get(); 
			else :	
				$pick_config_mark = ConfigMark::whereAcademic_year($academic_year)->whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSection_id($section_id)->whereExam_id($exam->id)->whereSubject_id($subject->id)->first(); 
			endif;				
		
			$this_subject_particles = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->get(); 
		?>
		@foreach($this_subject_particles as $this_subject_particle)
			<?php 
				if($section_id != '') :
					$highest_mark = Mark::whereConfigmark_id($pick_config_mark->id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->max('mark'); 				
			 	endif;

			 	if($section_id == '') :
			 		$highest_marks = [];
			 		foreach($pick_config_marks as $pick_config_mark) :
						$highest_marks[] = Mark::whereConfigmark_id($pick_config_mark->id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->max('mark');
			 		endforeach;
			 		$highest_mark = max($highest_marks);
			 	endif;	
			 ?>
			<th>{{ $highest_mark }}</th>
		@endforeach
	@endforeach
</tr>		

@foreach($academic_infos as $academic_info)

	<?php 

		$this_student_total = 0; 
		$this_student_fails = [];
		$parent_paper_optionals = [];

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
	        	//echo $unmark;
	        	$un_sub_gpa_list=Esm::gradePoint($unmark, $this_tot);
	        	
	        	$un_sub_gpa+=$un_sub_gpa_list['point'];
	        	
	        	$un_cat_total_mark+=$unmark;      
        															
		    }
	    endif;	
	    //echo $uncount_sub_exit	;			
	?>
	<tr>

		@if(!isset($section->name))
			<td>{{ $academic_info->section->name }}</td>
		@endif		
					
		<td>{{ $academic_info->roll }}</td>	
		<td style='text-align:left'>{{ $academic_info->student->name }}</td>

		@foreach($subjects as $subject)

			<?php 
				$this_subject_has = 1;			
				$this_subject_total = 0;
				$this_subject_count_total = 0;
				$subject_total = 0;	

				$uncount_sub_is = UncountSubject::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->count();	
					//echo 	$uncount_sub_is;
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

			?>

			@foreach($this_subject_particles as $this_subject_particle)
				<?php 
					$this_particle_pass = 1;
					$pass_mark = $this_subject_particle->pass;
					$mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($config_mark->id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->first(); 
					$config_exam_particle = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($department->id)->whereSubject_id($subject->id)->whereXmparticle_id($this_subject_particle->xmparticle_id)->first();

					if(isset($mark->mark) && $mark->mark != '') :

						if($mark->mark < $pass_mark) :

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

					$fail_class = '';
					if($this_particle_pass == 0) :
						$fail_class = 'red'; 
					endif;					
				?>

				<td class="{{ $fail_class . ' ' . $fourth_subject_class }}">
					@if($this_subject_has == 1)
						{{ $mark->mark }}
					@endif						
				</td>

				<?php 
					if(isset($mark->mark) && $mark->mark != '') :
						if(is_numeric($mark->mark)) :
							$this_subject_total += $mark->mark;
							$this_subject_count_total += (($mark->mark * $config_exam_particle->percentage)/$this_subject_particle->total);
							$subject_total += $this_subject_particle->total;
						endif;
					endif;
				?>
			@endforeach

			<?php

				if($this_subject_has == 1) :

					//Calculate Optional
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

					//Add Student total
					if($fourth_subject_class == '') :
						$this_subject_count_total = number_format($this_subject_count_total, 2, '.', '');
						$this_student_total += $this_subject_total;
					else :	
						$this_student_total += $this_subject_total;
					endif;

					if($fourth_subject_class == '') :
						if($is_it_paper == 0) :
							$passing_limit = floor(($subject_total * $class_percentage_rule)/100);
							if($this_subject_total < $passing_limit) :
							{
								if($uncount_sub_is != 1) :
								$this_student_fails[] = 'fail';
								endif;
							}
							endif;
						endif;	
					endif;	

				endif;	
			?>

		@endforeach

		<td>{{ number_format($this_student_total-$un_cat_total_mark, 2, '.', '') }}</td>

		@if(count($this_student_fails) > 0)
			<td class='red'>Fail</td>
		@else 
			<td class='green'>Pass</td>
		@endif

	</tr>
	

@endforeach