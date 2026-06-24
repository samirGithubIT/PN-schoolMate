@extends('studentfee.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		<h3 class="text-center">Anual Payment Report</h3>
		<table class='table table-bordered'>
			<tr>
				<th>Academic Year</th>
				<th>Class</th>
				<th>Total Amount</th>
				<th>Download</th>
			</tr>
	
			@foreach($academic_infos as $academic_info)
				<tr>
					<td>{{ $academic_year }}</td>
					<td>{{ $academic_info->name }}</td>
					<td>{{ $academic_info->sum }}</td>
					<td><i class='fa fa-hand-o-down'></i></td>
				</tr>
			@endforeach
			<tr>
				<td><b>Total Amount</b></td>
				<td>&nbsp;</td>
				<td><b>{{ $total }}</b></td>
				<td>
					<a href="{{ URL::route('studentfee.annualreport.download') }}" class='edt'><i class='fa fa-download'></i></a>
				</td>
			</tr>
		</table>
	</div> <!-- end panel -->

@stop