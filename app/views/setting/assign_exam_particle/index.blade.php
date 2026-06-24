@extends('setting.layouts.default')

@section('content')

	@include('setting.assign_exam_particle.particles.subMenu')

	<div class='pnl pnl-white'>

		@foreach($classes as $class)	

			<?php 
				$class_departments = ClasseDepartment::whereClasse_id($class->id)->orderBy('department_id')->get();
				$departments_count = $class->classedepartments->count();
			?>	
			
			@if($departments_count > 0)	

				@foreach($class_departments as $class_department)	

					<table class='table table-bordered multiple'>

						<caption>Class: {{ $class->name }} ({{ $class_department->department->name }})</caption>

						<tr>
							<th>Subject</th>
							<th>Exam Particle</th>
							<th>Total</th>
							<th>Pass</th>
							<th>Percentages</th>
							<th>Subject Total</th>
							<th>Subject Converted</th>
							<th>Assign / Edit</th>
							<th>Unassign All</th>
						</tr>

						<?php
							$subjects = ClasseSubject::whereClasse_id($class->id)->whereDepartment_id($class_department->department_id)->get();
						?>

						@foreach($subjects as $subject)
							<?php
								$exam_particles = ConfigExamParticle::whereClasse_id($class->id)->whereDepartment_id($class_department->department_id)->whereSubject_id($subject->subject_id)->get();
								$total_exam_particles = $exam_particles->count();

								$exam_subject = ConfigExamSubject::whereClasse_id($class->id)->whereDepartment_id($class_department->department_id)->whereSubject_id($subject->subject_id)->first();
								if(empty($exam_subject)) {
									$exam_subject = new ConfigExamSubject();
									$exam_subject->total = null;
									$exam_subject->pass = null;
									$exam_subject->subject_convert = null;
								}
								
								$i = 0;
							?>

							@if(Session::has('department_id') && Session::has('subject_id'))
								@if(Session::get('department_id') == $class_department->department_id && Session::get('subject_id') == $subject->subject_id)
									<?php $flash = true; ?>
								@else
									<?php $flash = false; ?>
								@endif
							@else
								<?php $flash = false; ?>
							@endif
							
							@if($total_exam_particles == 0)
								<tr @if($flash == true) class="{{ Esm::updatedRow('id', $class->id) }}" @endif>
									<td>{{ $subject->subject->name }}</td>
									<td></td>
									<td></td>
									<td></td>
									<td><a href="{{ URL::route('setting.assign_exam_particle.edit', [$class->id, $class_department->department_id, $subject->subject_id]) }}" class='edt'><i class='fa fa-plug'></i></a></td>
									<td>
										{{ Form::open(['route' => ['setting.assign_exam_particle.destroy', $class->id, $class_department->department_id, $subject->subject_id], 'method' => 'delete', 'class' => 'delete']) }}
											{{ Form::hidden('class_id', $class->id) }}
											{{ Form::hidden('department_id', $class_department->department_id) }}
											{{ Form::hidden('subject_id', $subject->subject_id) }}
											<button type='submit' class='del'><i class='fa fa-eraser'></i></button>
										{{ Form::close() }}
									</td>
								</tr>
							@endif

							@if($total_exam_particles > 0)
								@foreach($exam_particles as $exam_particle)

									<tr @if($flash == true) class="{{ Esm::updatedRow('id', $class->id) }}" @endif>
										<?php $i++; ?>
										@if($i == 1)
											<td rowspan="{{ $total_exam_particles }}">{{ $subject->subject->name }}</td>
										@endif	
										<td>{{ $exam_particle->xmparticle->name }}</td>
										<td>{{ $exam_particle->total }}</td>
										<td>{{ $exam_particle->pass }}</td>
										<td>{{ $exam_particle->per_centage }}</td>
										@if($i == 1)
											<td rowspan="{{ $total_exam_particles }}">{{ $exam_subject->total }}</td>
										@endif
										@if($i == 1)
											<td rowspan="{{ $total_exam_particles }}">{{ $exam_subject->subject_convert }}</td>
										@endif
										@if($i == 1)
											<td rowspan="{{ $total_exam_particles }}"><a href="{{ URL::route('setting.assign_exam_particle.edit', [$class->id, $class_department->department_id, $subject->subject_id]) }}" class='edt'><i class='fa fa-plug'></i></a></td>
											<td rowspan="{{ $total_exam_particles }}">
												{{ Form::open(['route' => ['setting.assign_exam_particle.destroy', $class->id, $class_department->department_id, $subject->subject_id], 'method' => 'delete', 'class' => 'delete']) }}
													{{ Form::hidden('class_id', $class->id) }}
													{{ Form::hidden('department_id', $class_department->department_id) }}
													{{ Form::hidden('subject_id', $subject->subject_id) }}
													<button type='submit' class='del'><i class='fa fa-eraser'></i></button>
												{{ Form::close() }}
											</td>
										@endif
									</tr>
								@endforeach	
							@endif	

						@endforeach

					</table>

				@endforeach
			@endif
		@endforeach		

	</div> <!-- end panel -->

@stop