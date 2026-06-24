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

            <?php
                $student_total_subject = count($student_subjects);
            ?>

            <tr>
                <th colspan="{{ ($xmparticle_count*2)+5 }}">{{ Exam::whereId($exam_id)->pluck('name') . ' Marks' }}</th>
            </tr>

        	<tr>
        		<th rowspan='3'>Subject</th>
        		<th rowspan='3'>Exam Mark</th>
        		<th colspan="{{ $xmparticle_count * 2 }}">Marks Distribution</th>
        		<th rowspan='3'>Subject Mark</th>
        		<th rowspan='3'>Top Mark</th>
                <th rowspan='3'>Total Mark</th>
        	</tr>	

        	<tr>
        		@foreach($xmparticles as $xmparticle)
        			<th colspan='2'>{{ $xmparticle->name }}</th>
        		@endforeach
        	</tr>

            <tr>
                @foreach($xmparticles as $xmparticle)
                    <th>Obtained</th>
                    <th>Highest<br>Total</th>
                @endforeach
            </tr>            

            <?php
                $row = 0;
            ?>

        	@foreach($student_subjects as $student_subject)

        		<?php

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
        		?>

        		<tr>
        			<td style='text-align: left'>{{ Subject::whereId($student_subject)->pluck('name') }}</td>
        			<td>
        				<?php 

        					$subject_total = ConfigExamParticle::whereClasse_id($academic_info->classe_id)
        														->whereDepartment_id($academic_info->department_id)
        														->whereSubject_id($student_subject)
        														->sum('total');

        				?>

        				{{ $subject_total }}
        			</td>	
	        		@foreach($xmparticles as $xmparticle)
                        <?php

                            $this_particle_mark = Mark::whereAcademicinfo_id($academic_info->id)
                                                        ->whereConfigmark_id($config_mark->id)
                                                        ->whereXmparticle_id($xmparticle->id)
                                                        ->pluck('mark');

                            $this_particle_highest = Mark::whereConfigmark_id($config_mark->id)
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
	        		<td>
	        			<?php 

	        				$sum_mark = Mark::whereAcademicinfo_id($academic_info->id)
		        							->whereConfigmark_id($config_mark->id)
		        							->sum('mark');

		        		?>					
		        		
		        		{{ $sum_mark }}	        			
	        		</td>
	        		<td>
	        			<?php

	        				$highest_subject_marks = [];
							
                            foreach($pick_config_marks as $pick_config_mark) :
    	        				$student_wise_marks = Mark::whereConfigmark_id($pick_config_mark->id)->groupBy('academicinfo_id')->get();

    	        				foreach($student_wise_marks as $student_wise_mark) :
    	        					$highest_subject_marks[] = $student_wise_mark->whereConfigmark_id($student_wise_mark->configmark_id)->whereAcademicinfo_id($student_wise_mark->academicinfo_id)->sum('mark');
    	        				endforeach;	
                            endforeach;    

	        				$highest_subject_mark = max($highest_subject_marks);

	        			?>
	        			
						{{ $highest_subject_mark }}	        			
	        		</td>

                    @if($row == 1)                        
                        <td rowspan="{{ $student_total_subject }}">
                            {{ number_format($student_total_mark, 2, '.', '') }}
                        </td>
                    @endif
        		</tr>
        	@endforeach        	

        </table>

        <br/><br/>

        <table class='table table-bordered sheet'> 

            <tr>
                <th colspan="{{ $student_total_subject+1 }}">{{ Exam::whereId($exam_id)->pluck('name') . ' GPA' }}</th>
            </tr>  

            <tr>

                <?php 
                    $parent_subject_list = []; 
                    $this_student_fails = [];
                    $this_student_points = 0;
                    $subject_count = 0;                    
                ?>      
                      
                @foreach($student_subjects as $student_subject) 
                    <?php
                        $is_it_paper = PaperSubject::whereSubject_id($student_subject)->count();
                    ?>
                    @if($is_it_paper > 0)
                        <?php
                            $paper_subject = PaperSubject::whereSubject_id($student_subject)->first();
                            $parent_subject_id = $paper_subject->parentsubject_id;
                            $parent_subject = ParentSubject::find($parent_subject_id);
                            $this_counted_before = in_array($parent_subject->name, $parent_subject_list);
                        ?>  

                        @if($this_counted_before == false)
                            <th>{{ $parent_subject->name }}</th>
                        @endif

                        <?php
                            $parent_subject_list[] = $parent_subject->name;
                        ?>
                    @else 
                        <th>{{ Subject::whereId($student_subject)->pluck('name') }}</th>      
                    @endif          
                @endforeach

                <th>GPA</th>
            </tr>

            <tr>

                <?php $parent_subject_list = []; ?>     

                @foreach($student_subjects as $student_subject)

                    <?php
                        $is_it_paper = PaperSubject::whereSubject_id($student_subject)->count();
                    ?>

                    @if($is_it_paper == 0)

                        <?php 

                            $this_subject_fails = [];
                            $this_subject_total = 0;
                            $subject_total = 0;                 
                            $this_subject_has = 1;

                            $this_total_mark = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($student_subject)->sum('total');
                            $this_subject_particles = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($student_subject)->get(); 
                            $config_mark = ConfigMark::whereAcademic_year($academic_info->academic_year)->whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSection_id($academic_info->section_id)->whereExam_id($exam_id)->whereSubject_id($student_subject)->first(); 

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

                            endif;

                            $fail_class = '';
                            if(count($this_subject_fails) > 0) :
                                $fail_class = 'red';
                            endif;

                        ?>

                        <td class="{{ $fail_class . ' ' . $fourth_subject_class }}">
                            @if($this_subject_has == 1)
                                {{ $grade_point['grade'] . '<br/>(' . $show_single_point . ')' }}
                            @endif  
                        </td> 

                    @else 
                        
                        <?php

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
                                foreach($subjects as $call_subject) :

                                    $is_this_paper = PaperSubject::whereSubject_id($call_subject->id)
                                                                ->whereParentsubject_id($parent_subject_id)
                                                                ->count();

                                    if($is_this_paper > 0) :

                                        $this_total_mark = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($call_subject->id)->sum('total');
                                        $this_subject_total_mark += $this_total_mark;
                                        $this_subject_particles = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($call_subject->id)->get(); 
                                        $config_mark = ConfigMark::whereAcademic_year($academic_info->academic_year)->whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSection_id($academic_info->section_id)->whereExam_id($exam_id)->whereSubject_id($call_subject->id)->first(); 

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

                                                        $pick_config_mark = ConfigMark::whereAcademic_year($academic_info->academic_year)->whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSection_id($academic_info->section_id)->whereExam_id($exam_id)->whereSubject_id($subject_find->id)->first();                     

                                                        $pick_mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($pick_config_mark->id)->whereXmparticle_id($particular_xmparticle)->first();

                                                        $pick_xmparticle = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($subject_find->id)->whereXmparticle_id($particular_xmparticle)->first(); 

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
                                    $show_single_point = $grade_point['point'];

                                    //Calculate Optional
                                    if($class->has_optional_subject == 1) :

                                        if($this_is_optional > 0) :

                                            $parent_id = PaperSubject::whereSubject_id($student_subject)->pluck('parentsubject_id');

                                            $paper_subjects = PaperSubject::whereParentsubject_id($parent_id)->get();

                                            $paper_total = 0;
                                            foreach($paper_subjects as $paper_subject) :
                                                $paper_config_mark = ConfigMark::whereAcademic_year($academic_info->academic_year)->whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSection_id($academic_info->section_id)->whereExam_id($exam_id)->whereSubject_id($paper_subject->subject_id)->first(); 
                                                $this_paper_total = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($academic_info->department_id)->whereSubject_id($paper_subject->subject_id)->sum('total'); 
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
                                        {{ $grade_point['grade'] . '<br/>(' . $show_single_point . ')' }}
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
                @else 
                    <td>{{ Esm::gpa($this_student_points,$subject_count) }}</td>
                @endif

            </tr>

        </table>    

	</div> <!-- end pnl -->

@stop        