@extends('setting.layouts.default')

@section('content')

	@include('setting.assign_exam.particles.subMenu')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th>Class</th>
				<th style='width: 50%'>Exam</th>
				<th>Assign / Edit</th>
				<th>Unassign All</th>
			</tr>

			@foreach($classes as $class)

				<tr class="{{ Esm::updatedRow('id', $class->id) }}">
					<td>{{ ucfirst($class->name) }}</td>					
					<td>
						<?php
							$exams = ClasseExam::whereClasse_id($class->id)->orderBy('exam_id')->get();
						?>
						@if($exams->count() > 0)
							@foreach($exams as $exam)
								<span class='btn btn-type-e'>{{ $exam->exam->name }}</span>
							@endforeach
						@endif
					</td>
					<td><a href="{{ URL::route('setting.assign_exam.edit', $class->id) }}" class='edt'><i class='fa fa-plug'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['setting.assign_exam.destroy', $class->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $class->id) }}
							<button type='submit' class='del'><i class='fa fa-eraser'></i></button>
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