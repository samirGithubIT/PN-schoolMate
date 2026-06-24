@extends('inventory.layouts.default')

@section('content')
@include('inventory.item.subMenu')
	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('inventory.inventory_item.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Inventory Item</a>
		</p>

		<table class='table table-bordered'>

			<tr>
				<th>Item Id</th>
				<th>Item Name</th>	
				<th>Short Name</th>									
				<th>Usable</th>
				<th>Repairable</th>				
				<th>Damage</th>		
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($inventories as $inventory)

				<tr class="{{ Esm::updatedRow('id', $inventory->id) }}">
					<td>{{ $inventory->id }}</td>
					<td>{{ $inventory->name }}</td>	
					<td>{{ $inventory->shortname }}</td>						
					<td>
						{{ Form::open(['route' => 'inventory.inventory_sub_item.search', 'method' => 'post', 'class' => 'form-inline']) }}

							{{ Form::hidden('icost_id', '') }}
							
							{{ Form::hidden('inventory_id', $inventory->id) }}

							{{ Form::hidden('identifier_tag', '') }}				

							{{ Form::hidden('status', 1) }}				

							{{ Form::submit($inventory->usable, ['class' => 'btn btn-type-c']) }}

						{{ Form::close() }}	
					</td>	
					<td>
						{{ Form::open(['route' => 'inventory.inventory_sub_item.search', 'method' => 'post', 'class' => 'form-inline']) }}

							{{ Form::hidden('icost_id', '') }}
							
							{{ Form::hidden('inventory_id', $inventory->id) }}

							{{ Form::hidden('identifier_tag', '') }}				

							{{ Form::hidden('status', 2) }}				

							{{ Form::submit($inventory->repairable, ['class' => 'btn btn-type-c']) }}

						{{ Form::close() }}						
					</td>
					<td>
						{{ Form::open(['route' => 'inventory.inventory_sub_item.search', 'method' => 'post', 'class' => 'form-inline']) }}

							{{ Form::hidden('icost_id', '') }}
							
							{{ Form::hidden('inventory_id', $inventory->id) }}

							{{ Form::hidden('identifier_tag', '') }}				

							{{ Form::hidden('status', 0) }}				

							{{ Form::submit($inventory->damages, ['class' => 'btn btn-type-c']) }}

						{{ Form::close() }}						
					</td>		
					<td><a href="{{ URL::route('inventory.inventory_item.edit', $inventory->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['inventory.inventory_item.destroy', $inventory->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $inventory->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>	

			@endforeach

		</table>

		<div>
			<nav>
				{{ $inventories->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop