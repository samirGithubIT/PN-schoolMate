@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class='search-filter'>
			{{ Form::open(['route' => 'setting.publish_result.search','method' => 'post', 'class' => 'form-inline form-type-a']) }}

				{{ Form::select('academic_year', $year_lists, $current_year, ['class' => 'form-control']) }}

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div> <!-- end serach-filter -->		

		<table class='table table-bordered multiple'>

			<caption>
				Academic Year <span>{{ $current_year }}</span> 
			</caption>		

			<tr>
				<th>Class</th>
				<th>Exam</th>
				<th>Publish Date</th>
				<th>Close Date</th>
				<th>Publish</th>
				<th>Remove</th>													
			</tr>

			@foreach($classes as $class)

				<?php
					$class_exams = ClasseExam::whereClasse_id($class->id)->orderBy('exam_id')->get();
					$class_exams_count = $class_exams->count();
				?>

				@if($class_exams_count > 0)

					<?php 
						$row = 0; 
						if($class_exams_count == 1) :
							$rowspan = $class_exams_count;
						else :
							$rowspan = $class_exams_count + 1;						
						endif;						
					?>

					@foreach($class_exams as $class_exam)
						<?php 

							$row++; 
							$publish_result = PublishResult::whereAcademic_year($current_year)->whereClasse_id($class->id)->whereExam_id($class_exam->exam_id)->first();
							
							if(Session::has('exam_id')) :
								if(Session::get('exam_id') == $class_exam->exam_id) :
									$flash = true;
								else :
									$flash = false;							
								endif;
							else :
								$flash = false;
							endif;

						?>

						<tr @if($flash == true) class="{{ Esm::updatedRow('id', $class->id) }}" @endif>
							@if($row == 1)
								<td rowspan="{{ $rowspan }}">{{ $class->name }}</td>
							@endif
							<td>{{ $class_exam->exam->name }}</td>
							@if(isset($publish_result))
								<td>{{ Esm::dateBD($publish_result->publish_date) }}</td>
								<td>{{ Esm::dateBD($publish_result->close_date) }}</td>
							@else
								<td>-</td>
								<td>-</td>
							@endif
							<td><a href="{{ URL::route('setting.publish_result.edit', [$current_year, $class->id, $class_exam->exam_id]) }}" class='edt'><i class='fa fa-plug'></i></a></td>
							<td>
								{{ Form::open(['route' => ['setting.publish_result.destroy', $current_year, $class->id, $class_exam->exam_id], 'method' => 'delete', 'class' => 'delete']) }}
									{{ Form::hidden('academic_year', $current_year) }}
									{{ Form::hidden('classe_id', $class->id) }}
									{{ Form::hidden('exam_id', $class_exam->exam_id) }}
									<button type='submit' class='del'><i class='fa fa-eraser'></i></button>
								{{ Form::close() }}	
							</td>
						</tr>
					@endforeach

					@if($class_exams_count > 1)
						<?php 

							$row++; 
							$publish_result = PublishResult::whereAcademic_year($current_year)->whereClasse_id($class->id)->whereExam_id(0)->first();
							
							if(Session::has('exam_id')) :
								if(Session::get('exam_id') == 0) :
									$flash = true;
								else :
									$flash = false;							
								endif;
							else :
								$flash = false;
							endif;

						?>
						<tr @if($flash == true) class="{{ Esm::updatedRow('id', $class->id) }}" @endif>
							<td>All Exams</td>
							@if(isset($publish_result))
								<td>{{ Esm::dateBD($publish_result->publish_date) }}</td>
								<td>{{ Esm::dateBD($publish_result->close_date) }}</td>
							@else
								<td>-</td>
								<td>-</td>
							@endif
							<td><a href="{{ URL::route('setting.publish_result.edit', [$current_year, $class->id, 0]) }}" class='edt'><i class='fa fa-plug'></i></a></td>
							<td>
								{{ Form::open(['route' => ['setting.publish_result.destroy', $current_year, $class->id, 0], 'method' => 'delete', 'class' => 'delete']) }}
									{{ Form::hidden('academic_year', $current_year) }}
									{{ Form::hidden('classe_id', $class->id) }}
									{{ Form::hidden('exam_id', 0) }}
									<button type='submit' class='del'><i class='fa fa-eraser'></i></button>
								{{ Form::close() }}	
							</td>
						</tr>
					@endif

				@endif

				@if($class_exams_count == 0)
					<tr>
						<td>{{ $class->name }}</td>
						<td>-</td>
						<td>-</td>
						<td>-</td>
						<td>-</td>
						<td>-</td>
					</tr>
				@endif

			@endforeach

		</table>

	</div> <!-- end panel -->

@stop