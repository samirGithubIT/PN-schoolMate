@extends('studentpanel.layouts.default')

@section('sidemenu')
	@include('studentpanel.notice.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>
		<h3>Notice Details</h3>
		<table class='table table-bordered'>
			<tr>
				<td width="20%"><b>Notice ID:</b></td>
				<td style="text-align: left;">{{ $notice->id }}</td>
			</tr>
			<tr>
				<td width="20%"><b>Notice Title:</b></td>
				<td style="text-align: left;">{{ $notice->notice_title }}</td>
			</tr>
			<tr>
				<td width="20%"><b>Notice Description:</b></td>
				<td style="text-align: left;">{{ $notice->notice_description }}</td>
			</tr>
			@if ($notice->attachments != '')
				<tr>
					<td colspan="2" style="text-align: right;">
		        {{ Form::open(['method' => 'post', 'route' => ['student.notice.download', $notice->id]]) }}
							{{ Form::submit('Download', ['class' => 'btn btn-primary']) }}
						{{ Form::close() }}
	        </td>
				</tr>
			@else
			
			@endif
		</table>
	</div>

@stop