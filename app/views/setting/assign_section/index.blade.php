@extends('setting.layouts.default')

@section('content')

	@include('setting.assign_section.particles.subMenu')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th>Class</th>
				<th>Department</th>
				<th>Section</th>
				<th>Assign / Edit</th>
				<th>Unassign All</th>
			</tr>

			@foreach($classes as $class)

				<?php 
					$departments_count = $class->classedepartments->count();
					$classedepartments = ClasseDepartment::whereClasse_id($class->id)->orderBy('department_id')->get();
				?>

				@if($departments_count > 0)			
					@foreach($classedepartments as $class_department)

						@if(Session::has('department_id'))
							@if(Session::get('department_id') == $class_department->department_id)
								<?php $flash = true; ?>
							@else
								<?php $flash = false; ?>								
							@endif
						@else
							<?php $flash = false; ?>
						@endif						

						<tr @if($flash == true) class="{{ Esm::updatedRow('id', $class->id) }}" @endif>
							<td>{{ ucfirst($class->name) }}</td>					
							<td>{{ $class_department->department->name }}</td>
							<td>
								<?php
									$sections = ClasseSection::whereClasse_id($class->id)->whereDepartment_id($class_department->department_id)->orderBy('section_id')->get();
								?>
								@if($sections->count() > 0)
									@foreach($sections as $section)
										<span class='btn btn-type-e'>{{ $section->section->name }}</span>
									@endforeach
								@endif
							</td>
							<td><a href="{{ URL::route('setting.assign_section.edit', [$class->id, $class_department->department_id]) }}" class='edt'><i class='fa fa-plug'></i></a></td>	
							<td>
								{{ Form::open(['route' => ['setting.assign_section.destroy', $class->id, $class_department->department_id], 'method' => 'delete', 'class' => 'delete']) }}
									{{ Form::hidden('class_id', $class->id) }}
									{{ Form::hidden('department_id', $class_department->department_id) }}
									<button type='submit' class='del'><i class='fa fa-eraser'></i></button>
								{{ Form::close() }}
							</td>
						</tr>	
							
					@endforeach		
				@endif			

			@endforeach

		</table>

		<div>
			<nav>
				{{ $classes->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop