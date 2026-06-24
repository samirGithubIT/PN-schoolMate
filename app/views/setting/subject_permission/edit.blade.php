@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Assign Subject</h4>
        </div>

	    {{ Form::model($user, ['route' => ['setting.subPermission.update',$user->id], 'method' => 'put']) }}

		{{ Form::hidden('id', $user->id) }}
	    	<table class='table table-bordered'>

			<tr>
				<th>Class</th>
				<th>Department</th>
				<th>Section</th>
				<th>Subject</th>
			</tr>

			@foreach($classes as $class)

				<?php 
					$departments_count = $class->classedepartments->count();
					$classedepartments = ClasseDepartment::whereClasse_id($class->id)->orderBy('department_id')->get();
				?>

				@if($departments_count > 0)			
					@foreach($classedepartments as $class_department)						
						<?php
							$sections = ClasseSection::whereClasse_id($class->id)->whereDepartment_id($class_department->department_id)->orderBy('section_id')->get();
						?>
						@if ($sections->count() > 0)
							@foreach ($sections as $section)
							<?php
								$subjects = ClasseSubject::join('subjects', 'subjects.id', '=', 'classe_subject.subject_id')
								->where('classe_id', $class->id)
								->where('department_id', $class_department->department_id)
								->get();
							?>
							<tr>
								<td>{{ ucfirst($class->name) }}</td>					
								<td>{{ $class_department->department->name }}</td>
								<td>
									<span class='btn btn-type-e'>{{ $section->section->name }}</span>
								</td>
								<td align="left">
									@if ($subjects->count() > 0)
										@foreach($subjects as $subject)
										<?php

											$checked = '';

											if(isset($subject->id)) :	

												//check having the subject in the class, department
												$has_subject = UserSubjectPermission::whereClasse_id($class->id)
												->whereUser_id($user->id)
												->whereDepartment_id($class_department->department_id)
												->whereSection_id($section->section_id)
												->whereSubject_id($subject->id)
												->count();									
												if($has_subject > 0) :
													$checked = 'checked';
												endif;	

											endif;

										?>

										@if($checked == '')
										<span style="margin-right: 8px">{{ Form::checkbox('subject[]', $class->id.'-'.$class_department->department_id.'-'.$section->section_id.'-'.$subject->id) . ' ' . $subject->name }}</span>
										@endif

										@if($checked == 'checked')
										<span style="margin-right: 8px">
											{{ Form::checkbox('subject[]', $class->id.'-'.$class_department->department_id.'-'.$section->section_id.'-'.$subject->id, true) . ' ' . $subject->name }}
										</span>
										@endif
									@endforeach
									@endif
								</td>
							</tr>	
							@endforeach
						@endif
					@endforeach		
				@endif			
			@endforeach
		</table>
		<br>
		<div class='form-group'>
			<div>
				{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
			</div>
		</div>
	    {{ Form::close() }}        
	</div> <!-- end pnl -->
@stop