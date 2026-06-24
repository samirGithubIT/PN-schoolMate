@extends('exam.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

	    {{ Form::open(['route' => ['exam.mark.update', $configmark->id], 'method' => 'put']) }}

	    	{{ Form::hidden('configmark_id', $configmark->id) }}

			<div class='form-group'>
				<div class='col-sm-12'>

					<p class='para-type-b'>
						<span>Instructions:</span><br/>
						i)  If a student was <span>absent</span>, then input mark zero.<br/>
						ii) If a student <span>does not have</span> the subject, then uncheck the left box.
					</p>
				
					<table class='table table-bordered null-odd-even input-mark'>

						<caption>
							Academic Year <span>{{ $configmark->academic_year }}</span> 
							Class <span>{{ $configmark->classe->name }}</span> 
							Department <span>{{ $configmark->department->name }}</span> 
							Section <span>{{ $configmark->section->name }}</span> 
							Exam <span>{{ $configmark->exam->name }}</span> 
							Subject <span>{{ $configmark->subject->name }}</span>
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

							<?php

								$checked = '';

								$this_has_mark = $this_mark_id = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($configmark->id)->count();

								if($this_has_mark > 0) :	
									$checked = 'checked';
								endif;

							?>		

							@if($checked == '')
								<tr>
									<td>{{ Form::checkbox('academicinfo-' . $academic_info->id, $academic_info->id, false, ['class' => 'action-type-a']) }}</td>
									<td>{{ $academic_info->roll }}</td>
									<td style='text-align: left'>{{ $academic_info->student->name }}</td>
									@foreach($config_exam_particles as $config_exam_particle)
										<td>{{ Form::text($config_exam_particle->xmparticle->short_name . '-' . $config_exam_particle->xmparticle->id . '-' . $academic_info->id, NULL, ['class' => 'form-control', 'readonly' => true, 'placeholder' => $config_exam_particle->xmparticle->name]) }}</td>
									@endforeach
								</tr>
							@endif

							@if($checked == 'checked')
								<tr>
									<td>{{ Form::checkbox('academicinfo-' . $academic_info->id, $academic_info->id, true, ['class' => 'action-type-a']) }}</td>
									<td>{{ $academic_info->roll }}</td>
									<td style='text-align: left'>{{ $academic_info->student->name }}</td>
									@foreach($config_exam_particles as $config_exam_particle)
										<?php 
											$this_particle_mark = Mark::whereAcademicinfo_id($academic_info->id)->whereConfigmark_id($configmark->id)->whereXmparticle_id($config_exam_particle->xmparticle_id)->pluck('mark'); 
										?>
										<td>{{ Form::text($config_exam_particle->xmparticle->short_name . '-' . $config_exam_particle->xmparticle->id . '-' . $academic_info->id, $this_particle_mark, ['class' => 'form-control', 'placeholder' => $config_exam_particle->xmparticle->name]) }}</td>
									@endforeach
								</tr>
							@endif							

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