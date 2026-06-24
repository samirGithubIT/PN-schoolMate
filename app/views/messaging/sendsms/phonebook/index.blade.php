@extends('messaging.layouts.default')

@section('content')
	@include('messaging.sendsms.particles.subMenu')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('messaging.sendsms_guardian.sendsmsteacher') }}" class='btn btn-primary'><i class='fa fa-envelope-o'></i> Send SMS To Teachers</a>
		</p>

		<table class='table table-bordered'>

			<tr>
				<th rowspan='2'>Date</th>
				<th rowspan='2'>Time</th>
				<th rowspan='2'>Type</th>
				<th rowspan='2'>Characters</th>
				<th rowspan='2'>SMS/Sent</th>
				<th colspan='2'>Sent</th>
				<th colspan='2'>Failed</th>
				<th rowspan='2'>View</th>
			</tr>

			<tr>
				<th>Contacts</th>
				<th>SMS</th>
				<th>Contacts</th>
				<th>SMS</th>				
			</tr>

			@foreach($config_messages as $config_message)

				<?php
					$sent_contacts = TeachersMessage::whereConfig_teachermsg_id($config_message->id)->whereStatus(1)->count();
					$sent_sms_count = $sent_contacts*$config_message->sms_count;
					$failed_contacts = TeachersMessage::whereConfig_teachermsg_id($config_message->id)->whereStatus(0)->count();
					$failed_sms_count = $failed_contacts*$config_message->sms_count;
				?>

				<tr class="{{ Esm::updatedRow('id', $config_message->id) }}">
					<td>{{ Esm::dateBD($config_message->created_at->format('Y-m-d')) . ' [ ' . date('l', strtotime($config_message->created_at->format('Y-m-d'))) . ' ]' }}</td>
					<td>{{ $config_message->created_at->format('H:i:s') }}</td>
					<td>{{ Esm::smsType($config_message->type) }}</td>
					<td title="{{ $config_message->sms_content }}">{{ strlen($config_message->sms_content) }}</td>
					<td>{{ $config_message->sms_count }}</td>
					<td>{{ $sent_contacts }}</td>
					<td>{{ $sent_sms_count }}</td>
					<td class='red'>{{ $failed_contacts }}</td>
					<td class='red'>{{ $failed_sms_count }}</td>
					<td><a href="{{ URL::route('messaging.sendsms_guardian.teachersms', $config_message->id) }}" class='edt'><i class='fa fa-external-link'></i></a></td>
				</tr>	

			@endforeach
		</table>

		<div>
			<nav>
				{{ $config_messages->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop