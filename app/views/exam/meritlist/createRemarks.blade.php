@extends('exam.layouts.default')

@section('content')

	@include('exam.meritlist.particles.subMenu')

	<div id='section-meritlist-div' class='pnl pnl-white'>
		{{ Form::open(['route' => 'exam.meritlistremarks.store', 'method' => 'post']) }}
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
				<th>Roll</th>
				<th>Name</th>
				<th>Total Mark</th>
				<th>GPA</th>
				<th>Status</th>
				<th>Total Class</th>
				<th>Present</th>
				<th>Remarks</th>
				<th>Status</th>
			</tr>
			<?php $row = 1; ?>
			@foreach($result_merit_sections as $result_merit_section)
			<tr>
				<td>{{ $result_merit_section->roll }}</td>
				<td style="text-align: left;">{{ $result_merit_section->name }}</td>
				<td>{{ round($result_merit_section->total_mark) }}</td>
				<td>{{ $result_merit_section->accumulate_gpa }}</td>
				<?php $pass_status = 'Pass'; 
					if ($result_merit_section->accumulate_gpa == 0)
					{
						$pass_status = 'Fail';
					}
				?>
				<td>{{ $pass_status }}</td>
				<td width="10%">{{ Form::text('total_class-'.$result_merit_section->result_total_id, $result_merit_section->total_class, ['class' => 'form-control']) }}</td>
				<td width="10%">{{ Form::text('total_present-'.$result_merit_section->result_total_id, $result_merit_section->total_present, ['class' => 'form-control']) }}</td>
				<td width="10%">{{ Form::select('remark_lists-'.$result_merit_section->result_total_id, $remark_lists, $result_merit_section->remark_lists, ['class' => 'form-control']) }}</td>
				<td width="10%">{{ Form::select('status-'.$result_merit_section->result_total_id, $status_lists, $result_merit_section->stutaslist, ['class' => 'form-control']) }}</td>
			</tr>
			<?php $row++; ?>
			@endforeach
			
				{{ Form::hidden('id', $id) }}
				{{ Form::submit('Submit', ['class' => 'btn btn-primary']) }}
			{{ Form::close() }}
		</table>
	</div> <!-- end panel -->

@stop