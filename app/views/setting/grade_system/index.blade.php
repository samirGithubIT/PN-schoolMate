@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('setting.grade_system.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Grade System</a>
		</p>

		<table class='table table-bordered multiple'>

			<tr>
				<th>Grade System</th>			
				<th>Letter Grade</th>
				<th>Grade Number</th>
				<th>Point</th>
				<th>Range Low</th>			
				<th>Range High</th>
				<th>GPA Low</th>
				<th>GPA High</th>
				<th>Unassign</th>
				<th>Assign Scale</th>
				<th>Action</th>
				<th>Edit</th>
				<th>Delete</th>				
			</tr>

			@foreach($grade_systems as $grade_system)

				<?php
					$grade_scales = GradeScale::whereGradesystem_id($grade_system->id)->orderBy('grade_number', 'desc')->get();
					$total_grade_scales = $grade_scales->count();
					$i = 0;
				?>

				@if($total_grade_scales == 0)

					<tr class="{{ Esm::updatedRow('id', $grade_system->id) }}">
						<td>{{ $grade_system->name }}</td>
						<td></td>	
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td><a href="{{ URL::route('setting.grade_system.assign_scale', $grade_system->id) }}" class='edt'><i class='fa fa-plug'></i></a></td>				
						<td>
							@if($grade_system->status == 0)
								{{ Form::open(['route' => ['setting.grade_system.status', $grade_system->id], 'method' => 'put', 'class' => 'inline']) }}
									{{ Form::hidden('status', 1) }}
									{{ Form::hidden('id', $grade_system->id) }}
									{{ Form::submit('Active', ['class' => 'btn btn-success type-b']) }}
								{{ Form::close() }}
							@endif

							@if($grade_system->status == 1)
								{{ Form::open(['route' => ['setting.grade_system.status', $grade_system->id], 'method' => 'put', 'class' => 'inline']) }}
									{{ Form::hidden('status', 0) }}
									{{ Form::hidden('id', $grade_system->id) }}
									{{ Form::submit('Inactive', ['class' => 'btn btn-danger type-b']) }}
								{{ Form::close() }}
							@endif
						</td>
						<td><a href="{{ URL::route('setting.grade_system.edit', $grade_system->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
						<td>
							{{ Form::open(['route' => ['setting.grade_system.destroy', $grade_system->id], 'method' => 'delete', 'class' => 'delete']) }}
								{{ Form::hidden('id', $grade_system->id) }}
								<button type='submit' class='del'><i class='fa fa-trash'></i></button>
							{{ Form::close() }}
						</td>
					</tr>

				@endif

				@if($total_grade_scales > 0)
					@foreach($grade_scales as $grade_scale)

						<tr class="{{ Esm::updatedRow('id', $grade_system->id) }}">
							<?php $i++; ?>
							@if($i == 1)
								<td rowspan="{{ $total_grade_scales }}">{{ $grade_system->name }}</td>
							@endif
							<td>{{ $grade_scale->letter_grade }}</td>	
							<td>{{ $grade_scale->grade_number }}</td>
							<td>{{ $grade_scale->point }}</td>
							<td>{{ $grade_scale->range_low }}</td>
							<td>{{ $grade_scale->range_high }}</td>
							<td>{{ $grade_scale->gpa_low }}</td>
							<td>{{ $grade_scale->gpa_high }}</td>
							<td>
								{{ Form::open(['route' => ['setting.grade_system.destroy_scale', $grade_scale->id], 'method' => 'delete', 'class' => 'delete']) }}
									{{ Form::hidden('id', $grade_scale->id) }}
									<button type='submit' class='del'><i class='fa fa-eraser'></i></button>
								{{ Form::close() }}								
							</td>
							@if($i == 1)
								<td rowspan="{{ $total_grade_scales }}"><a href="{{ URL::route('setting.grade_system.assign_scale', $grade_system->id) }}" class='edt'><i class='fa fa-plug'></i></a></td>				
								<td rowspan="{{ $total_grade_scales }}">
									@if($grade_system->status == 0)
										{{ Form::open(['route' => ['setting.grade_system.status', $grade_system->id], 'method' => 'put', 'class' => 'inline']) }}
											{{ Form::hidden('status', 1) }}
											{{ Form::hidden('id', $grade_system->id) }}
											{{ Form::submit('Active', ['class' => 'btn btn-success type-b']) }}
										{{ Form::close() }}
									@endif

									@if($grade_system->status == 1)
										{{ Form::open(['route' => ['setting.grade_system.status', $grade_system->id], 'method' => 'put', 'class' => 'inline']) }}
											{{ Form::hidden('status', 0) }}
											{{ Form::hidden('id', $grade_system->id) }}
											{{ Form::submit('Inactive', ['class' => 'btn btn-danger type-b']) }}
										{{ Form::close() }}
									@endif									
								</td>
								<td rowspan="{{ $total_grade_scales }}"><a href="{{ URL::route('setting.grade_system.edit', $grade_system->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
								<td rowspan="{{ $total_grade_scales }}">
									{{ Form::open(['route' => ['setting.grade_system.destroy', $grade_system->id], 'method' => 'delete', 'class' => 'delete']) }}
										{{ Form::hidden('id', $grade_system->id) }}
										<button type='submit' class='del'><i class='fa fa-trash'></i></button>
									{{ Form::close() }}
								</td>
							@endif
						</tr>						

					@endforeach
				@endif				

			@endforeach

		</table>

	</div> <!-- end panel -->

@stop