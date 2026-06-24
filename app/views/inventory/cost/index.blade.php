@extends('inventory.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('inventory.icost.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Inventory Cost</a>
		</p>

		<div class='search-filter'>
			{{ Form::open(['route' => 'inventory.icost.search', 'method' => 'post', 'class' => 'form-inline']) }}

				{{ Form::text('start_date', NULL, ['class' => 'form-control datepicker', 'placeholder' => 'Enter initial date']) }}
				
				{{ Form::text('end_date', NULL, ['class' => 'form-control datepicker', 'placeholder' => 'Enter end date']) }}	

				{{ Form::select('inventory_id', $inventories, NULL, ['class' => 'form-control']) }}

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div>		

		<table class='table table-bordered'>

			<tr>
				<th>Purchase Id</th>
				<th>Date</th>
				<th>Item Id</th>				
				<th>Item Name</th>					
				<th>Quantity</th>
				<th>Unit Price (Taka)</th>				
				<th>Cost (Taka)</th>		
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($icosts as $icost)

				<tr class="{{ Esm::updatedRow('id', $icost->id) }}">
					<td>{{ '#' . $icost->id }}</td>
					<td>{{ $icost->date }}</td>				
					<td>{{ $icost->inventory->id }}</td>
					<td>{{ $icost->inventory->name }}</td>	
					<td>{{ $icost->quantity }}</td>	
					<td class='l-space align-r'><span>Tk.</span> {{ $icost->per_unit_price }}</td>
					<td class='l-space align-r'><span>Tk.</span> {{ $icost->total_cost }}</td>		
					<td><a href="{{ URL::route('inventory.icost.edit', $icost->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['inventory.icost.destroy', $icost->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $icost->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>	

			@endforeach

		</table>

		<div>
			<nav>
				{{ $icosts->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop