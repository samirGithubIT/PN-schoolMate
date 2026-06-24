@extends('setting.layouts.default')

@section('content')

	@include('setting.class.particles.subMenu')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('setting.class.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Class</a>
		</p>

		<table class='table table-bordered'>

			<tr>
				<th>Class Id</th>			
				<th>Class</th>
				<th>Department</th>
				<th>Fourth Subject</th>
				<th>Merit List</th>
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($classes as $class)

				<tr class="{{ Esm::updatedRow('id', $class->id) }}">
					<td>{{ $class->id }}</td>
					<td>{{ ucfirst($class->name) }}</td>					
					<td>
						<?php 
							$departments_count = $class->classedepartments->count();
							$classedepartments = ClasseDepartment::whereClasse_id($class->id)->orderBy('department_id')->get();
							$i = 0;
						?>
						@if($departments_count > 0)						
							@foreach($classedepartments as $class_department)
								<?php $i++; ?>
								@if($i == $departments_count)
									{{ $class_department->department->name }}
								@else
									{{ $class_department->department->name . ' , ' }}
								@endif
							@endforeach		
						@endif									
					</td>
					<td>
						@if($class->has_optional_subject == 1)
							Yes
						@endif

						@if($class->has_optional_subject == 0)
							No
						@endif						
					</td>	
					<td>
						@if($class->meritlist == 1)
							Mark Based
						@endif

						@if($class->meritlist == 2)
							GPA Based
						@endif						
					</td>																						
					<td><a href="{{ URL::route('setting.class.edit', $class->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['setting.class.destroy', $class->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $class->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>	

			@endforeach

		</table>

		<div>
			<nav>
				{{ $classes->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop