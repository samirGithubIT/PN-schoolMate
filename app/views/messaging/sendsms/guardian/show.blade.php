@extends('messaging.layouts.default')

@section('content')

	@include('messaging.sendsms.particles.subMenu')

	<div class='pnl pnl-white'>

		<div id='sms-view' class='row'>
			<div class='col-sm-12'>
				<p class='para-type-b'>
					<span class='custom'><i class='fa fa-envelope'></i></span>
					{{ $config_message->sms_content }}
				</p>
			</div>	

			<div id='sms-resend'>
				{{ Form::open(['route' => ['messaging.sendsms_guardian.resend', $config_message->id], 'method' => 'post']) }}
					{{ Form::hidden('id', $config_message->id) }}
					{{ Form::submit('Resend To Failed', ['class' => 'btn btn-primary']) }}
				{{ Form::close() }}	
			</div>
		</div> <!-- end row -->			

		<table class='table table-bordered position-relative'>		

			<tr>
				<th>Year</th>
				<th>Class</th>
				<th>Department</th>
				<th>Section</th>	
				<th>Roll</th>
				<th>Name</th>				
				<th>Guardian Mobile</th>	
				<th>Status</th>		
			</tr>

			@foreach($messages as $message)

				<?php $academic_info = AcademicInfo::find($message->receiver_id); ?>

				<tr>
					<td>{{ $academic_info->academic_year }}</td>
					<td>{{ $academic_info->classe->name }}</td>
					<td>{{ $academic_info->department->name }}</td>
					<td>{{ $academic_info->section->name }}</td>
					<td>{{ $academic_info->roll }}</td>
					<td class='align-l'>{{ $academic_info->student->name }}</td>
					<td>{{ $academic_info->student->guardian->guardian_mobile }}</td>
					@if($message->status == 1)
						<td>Sent</td>
					@elseif($message->status == 0)
						<td class='red'>Failed</td>
					@else
						<td>Unknown Error</td>
					@endif
				</tr>

			@endforeach		

		</table>

	</div> <!-- end panel -->

@stop