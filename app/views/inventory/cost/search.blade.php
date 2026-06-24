@extends('inventory.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<p>
			{{ link_to_route('inventory.icost.create', 'Add New Inventory Cost', NULL, ['class' => 'btn btn-primary']) }}
		</p>

		<div class='search-filter'>
			{{ Form::open(['route' => 'inventory.icost.search', 'method' => 'post', 'class' => 'form-inline']) }}

				{{ Form::text('start_date', $start_date, ['class' => 'form-control datepicker', 'placeholder' => 'Enter initial date']) }}
				
				{{ Form::text('end_date', $end_date, ['class' => 'form-control datepicker', 'placeholder' => 'Enter end date']) }}	

				{{ Form::select('inventory_id', $inventories, $inventory_id, ['class' => 'form-control']) }}

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div>		

		<table class='table table-bordered'>

			<tr>
				<th>Serial No.</th>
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

			<?php
				if(method_exists($icosts, 'links')) :
					$i = ($icosts->getCurrentPage() - 1) * $icosts->getPerPage();
				else :
					$i = 0;
				endif;	
			?>

			@foreach($icosts as $icost)

				<?php $i++; ?>

				<tr class="{{ Esm::updatedRow('id', $icost->id) }}">
					<td>{{ $i }}</td>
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

			@if(!method_exists($icosts,'links'))

				@if($icosts->count() > 0)

					<tr>
						<th colspan='7'>Total Costs</th>
						<th class='l-space align-r'><span>Tk.</span> {{ $total_icosts }}</th>
						<th colspan='2'></th>
					</tr>

				@endif	

			@endif

		</table>

		@if(method_exists($icosts, 'links'))
			<div>
				<nav>
					{{ $icosts->links() }}
				</nav>
			</div>
		@endif	

	</div> <!-- end panel -->

@stop