@extends('exam.layouts.default')

@section('content')

	@include('exam.meritlist.particles.subMenu')

	<div id='section-meritlist-div' class='pnl pnl-white'>

		<table id='section-meritlist' class='table table-bordered input-mark'>

			<caption>
				{{ link_to_route('exam.meritlist.index', '&larr;', ['page' => $page], ['class' => 'back']) }}
				Class <span>{{ $result_meritlist->classe->name }}</span> 
				Group <span>{{ $result_meritlist->department->name }}</span> 
				Section <span>{{ $result_meritlist->section->name }}</span> 
				Exam 
				<span>{{ $exam_name . ' Merit List (' . $based . ') - ' . $result_meritlist->academic_year }}</span> 
			</caption>

			<tr>
				<th>Merit</th>
				<th>Name</th>
				<th>Roll</th>
				<th>Total Mark</th>
				<th>GPA</th>
				<th>Status</th>
			</tr>
			<?php $row = 1; ?>
			@foreach($result_merit_sections as $result_merit_section)
			<tr>
			<td>{{ $row }}</td>
			<td style="text-align: left;">{{ $result_merit_section->name }}</td>
			<td>{{ $result_merit_section->roll }}</td>
			<td>{{ $result_merit_section->total_mark }}</td>
			<td>{{ $result_merit_section->accumulate_gpa }}</td>
			<?php $pass_status = 'Pass'; 
				if ($result_merit_section->accumulate_gpa == 0)
				{
					$pass_status='Fail';
				} 

				?>
				<td>{{ $pass_status }}</td>
			</tr>
			<?php $row++; ?>
			@endforeach
		</table>
		
		{{ Form::open(['route' => 'exam.newmeritlist.download', 'method' => 'post','id' => 'download-merit']) }}
			{{ Form::hidden('id', $id) }}
			{{ Form::submit('Download', ['class' => 'btn btn-primary']) }}
		{{ Form::close() }}

	</div> <!-- end panel -->

@stop