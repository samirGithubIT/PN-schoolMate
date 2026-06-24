@extends('attendance.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>
			<tr>
				<th>Id</th>
				<th>Type</th>
				<th>SMS Template</th>
				<th>Characters</th>
				<th>SMS Count</th>
				<th>Edit</th>
			</tr>

			@foreach($smstemplates as $smstemplate)

				<tr class="{{ Esm::updatedRow('id', $smstemplate->id) }}">
					<td style="width: 6%">{{ $smstemplate->id }}</td>
					<td style="width: 10%">{{ $smstemplate->type }}</td>
					<td style="text-align: left; width: 60%">{{ $smstemplate->content }}</td>
					<td style="width: 8%">{{ strlen($smstemplate->content) }}</td>
					<td style="width: 8%">{{ ceil(strlen($smstemplate->content)/160) }}</td>
					<td style="width: 8%"><a href="{{ URL::route('attendance.smscontent.edit', $smstemplate->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>
				</tr>
			@endforeach
		</table>

		<div>
			<nav>
				{{ $smstemplates->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop