@extends('exam.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<?php 
			$class_name = Classe::whereId($classe_id)->pluck('name'); 
			$department_name = Department::whereId($department_id)->pluck('name');
			$section_name = Section::whereId($section_id)->pluck('name');
			$exam_name = Exam::whereId($exam_id)->pluck('name');	
			$subject_name = Subject::whereId($subject_id)->pluck('name');			
		?>	

	    {{ Form::open(['route' => 'exam.mark.store', 'method' => 'post']) }}

	    	{{ Form::hidden('academic_year', $academic_year) }}
			{{ Form::hidden('classe_id', $classe_id) }}
			{{ Form::hidden('department_id', $department_id) }}
			{{ Form::hidden('section_id', $section_id) }}
			{{ Form::hidden('exam_id', $exam_id) }}
			{{ Form::hidden('subject_id', $subject_id) }}

			<div class='form-group'>
				<div class='col-sm-12'>

					<p class='para-type-b'>
						<span>Instructions:</span><br/>
						i)  If a student was <span>absent</span>, then input mark zero.<br/>
						ii) If a student <span>does not have</span> the subject, then uncheck the left box.
					</p>

					<table class='table table-bordered null-odd-even input-mark'>

						<caption>
							Academic Year <span>{{ $academic_year }}</span> 
							Class <span>{{ $class_name }}</span> 
							Department <span>{{ $department_name }}</span> 
							Section <span>{{ $section_name }}</span> 
							Exam <span>{{ $exam_name }}</span> 
							Subject <span>{{ $subject_name }}</span>
						</caption>

						<tr> 
							<th style='width: 10%'>								
								<i class='i-type-a'>ALL</i> <br/> <input type='checkbox' onchange='checkAll(this)' name='toggleCheck' id='toggle-check' checked/>
							</th>
							<th style='width: 10%'>Roll</th>
							<th>Name</th>
							@foreach($config_exam_particles as $config_exam_particle)
								<th>{{ $config_exam_particle->xmparticle->name . '<br/>' . $config_exam_particle->total }}</th>
							@endforeach
						</tr>

						@foreach($academic_infos as $academic_info)

							<tr>
								<td>{{ Form::checkbox('academicinfo-' . $academic_info->id, $academic_info->id, true, ['class' => 'action-type-a']) }}</td>
								<td>{{ $academic_info->roll }}</td>
								<td style='text-align: left'>{{ $academic_info->student->name }}</td>
								@foreach($config_exam_particles as $config_exam_particle)
									<td>{{ Form::text($config_exam_particle->xmparticle->short_name . '-' . $config_exam_particle->xmparticle->id . '-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => $config_exam_particle->xmparticle->name]) }}</td>
								@endforeach
							</tr>		

						@endforeach

					</table>
				</div>
			</div> <!-- end form-group -->	

			<div class='form-group'>
				<div class='col-sm-12' style='text-align: center'>
					{{ Form::submit('Save', ['class' => 'btn custom btn-primary']) }}
				</div>	
			</div> <!-- end form-group -->								 			

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop