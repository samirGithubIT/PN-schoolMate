@extends('inventory.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th>Purchase Id</th>			
				<th>Date</th>
				<th>Item Id</th>				
				<th>Item Name</th>					
				<th>Quantity</th>
				<th>Unit Price ( Tk )</th>				
				<th>Cost ( Tk )</th>		
			</tr>

			<tr class="{{ Esm::updatedRow('id', $icost->id) }}">
				<td>{{ '#' . $icost->id }}</td>				
				<td>{{ $icost->date }}</td>				
				<td>{{ $icost->inventory->id }}</td>
				<td>{{ $icost->inventory->name }}</td>	
				<td>{{ $icost->quantity }}</td>	
				<td class='l-space align-r'><span>Tk.</span> {{ $icost->per_unit_price }}</td>
				<td class='l-space align-r'><span>Tk.</span> {{ $icost->total_cost }}</td>		
			</tr>	

		</table>

	</div> <!-- end panel -->

@stop