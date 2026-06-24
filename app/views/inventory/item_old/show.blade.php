@extends('inventory.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th>Item Id</th>
				<th>Item Name</th>					
				<th>Usable</th>
				<th>Repairable</th>				
				<th>Damages</th>		
			</tr>

			<tr>
				<td>{{ $inventory->id }}</td>
				<td>{{ $inventory->name }}</td>	
				<td>{{ $inventory->usable }}</td>	
				<td>{{ $inventory->repairable }}</td>
				<td>{{ $inventory->damages }}</td>		
			</tr>	

		</table>

	</div> <!-- end panel -->

@stop