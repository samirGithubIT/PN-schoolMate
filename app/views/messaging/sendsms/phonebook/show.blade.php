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
		</div> <!-- end row -->

		<table class='table table-bordered position-relative'>

			<tr>
				<th>Category</th>
				<th>Name</th>
				<th>Mobile</th>
				<th>Status</th>
			</tr>

			@foreach($messages as $message)

				<?php $phonebooks = Phonebook::find($message->receiver_id); ?>

				<tr>
					<td>{{ $phonebooks->phonebookcategory->name }}</td>
					<td class='align-l'>{{ $phonebooks->contact_name }}</td>
					<td>{{ $phonebooks->mobile_no }}</td>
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