@extends('exam.layouts.default')

@section('content')

	<?php
		if(isset($section->id)) :
			$section_id = $section->id;
		else :
			$section_id = '';
		endif;

		$class_percentage_rule = 33;
		$percentage_pass_value = PassPercentageValue::whereClasse_id($class->id)->pluck('percentage_pass_val');
		if(isset($percentage_pass_value)) :
			$class_percentage_rule = $percentage_pass_value;
		endif;
	?>

	{{ Form::open(['route' => 'pdf.tabulation', 'method' => 'post', 'target' => '_blank']) }}

		{{ Form::hidden('academic_year', $academic_year) }}
		{{ Form::hidden('exam_id', $exam->id) }}
		{{ Form::hidden('classe_id', $class->id) }}
		{{ Form::hidden('department_id', $department->id) }}
		{{ Form::hidden('section_id', $section_id) }}
		{{ Form::hidden('result_type', $result_type)}}

		{{ Form::submit('Download PDF', ['class' => 'btn btn-info']) }}

	{{ Form::close() }}

	<div class='pnl pnl-white'>

		<table class='table table-bordered sheet'>

			<caption>
				Academic Year <span>{{ $academic_year }}</span> 
				Exam <span>{{ $exam->name }}</span>
				Class <span>{{ $class->name }}</span> 
				Group <span>{{ $department->name }}</span>
				Section 
				<span>
					@if(isset($section->name))
						{{ $section->name }}
					@else
						All
					@endif
				</span>
			</caption>

			@if($result_type == 1)
				@include('exam.tabulation.particles.result-mark')
			@endif

			@if($result_type == 3)
				@include('exam.tabulation.particles.result-gpa')
			@endif

			@if($result_type == 5)
				@include('exam.tabulation.particles.result-bothNew')
				{{-- @include('exam.tabulation.particles.result-both') --}}
			@endif	

		</table>

	</div> <!-- end panel -->

@stop