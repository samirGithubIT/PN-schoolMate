@extends('messaging.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<thead>
				<tr>
					<th colspan='2'>SMS Status</th> 
				</tr>
			</thead>

			<tbody>
				<tr>
					<td style='width: 50%'><h3 class='title-type-b'>Remaining SMS</h3></td>
					<td><h3 class='title-type-b'>{{ $remaining_sms }}</h3></td>
				</tr>
				
				<tr>
					<td><h3 class='title-type-b'>Status</h3></td>
					@if($sms_status == 1)
						<td><h3 class='title-type-b'><span class='green'>Active</span></h3></td>
					@elseif($sms_status == 0)
						<td class='red'><h3 class='title-type-b'><span class='red'>Inactive</span></h3></td>
					@else
						<td><h3 class='title-type-b'>Unknown</h3></td>
					@endif
				</tr>	
			</tbody>

		</table> 

	</div> <!-- end panel -->

@stop