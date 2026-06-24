@extends('inventory.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class='search-filter'>
			{{ Form::open(['route' => 'inventory.inventory_sub_item.search', 'method' => 'post', 'class' => 'form-inline']) }}

				<span class='hash'>#</span>
				{{ Form::text('icost_id', $icost_id, ['class' => 'form-control', 'placeholder' => 'Enter purchase id']) }}
				
				{{ Form::select('inventory_id', $inventories, $inventory_id, ['class' => 'form-control']) }}

				{{ Form::text('identifier_tag', $identifier_tag, ['class' => 'form-control', 'placeholder' => 'Enter Identifier Tag']) }}				

				{{ Form::select('status', $status_lists, $status, ['class' => 'form-control']) }}				

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div>		

		<table class='table table-bordered'>

			<tr>
				<th>Serial No.</th>
				<th>Purchase Id</th>			
				<th>Parent Item</th>					
				<th>Identifier Tag</th>
				<th>Current Status</th>				
				<th>Action</th>
				<th>Delete</th>
			</tr>

			<?php

				$i = ($invent_sub_items->getCurrentPage() - 1) * $invent_sub_items->getPerPage();
			
			?>			

			@foreach($invent_sub_items as $invent_sub_item)

				<?php $i++; ?>

				<tr class="{{ Esm::updatedRow('id', $invent_sub_item->id) }}">
					<td>{{ $i }}</td>
					<td>{{ '#' . $invent_sub_item->icost_id }}</td>
					<td>{{ $invent_sub_item->inventory->name }}</td>	
					<td>{{ $invent_sub_item->identifier_tag }}</td>	
					<td>
						@if($invent_sub_item->status == 0)
							Damage
						@endif

						@if($invent_sub_item->status == 1)
							Usable
						@endif

						@if($invent_sub_item->status == 2)
							Repairable
						@endif												
					</td>

					<td>
						@if($invent_sub_item->status != 1)
								{{ Form::open(['route' => ['inventory.inventory_sub_item.update', $invent_sub_item->id], 'method' => 'put', 'class' => 'inline']) }}
									{{ Form::hidden('id', $invent_sub_item->id) }}
									{{ Form::hidden('status', 1) }}
									{{ Form::submit('Usable', ['class' => 'btn btn-success type-b']) }}
								{{ Form::close() }}
						@endif

						@if($invent_sub_item->status != 2)
								{{ Form::open(['route' => ['inventory.inventory_sub_item.update', $invent_sub_item->id], 'method' => 'put', 'class' => 'inline']) }}
									{{ Form::hidden('id', $invent_sub_item->id) }}
									{{ Form::hidden('status', 2) }}
									{{ Form::submit('Repairable', ['class' => 'btn btn-warning type-b']) }}
								{{ Form::close() }}
						@endif
																	
						@if($invent_sub_item->status != 0)
								{{ Form::open(['route' => ['inventory.inventory_sub_item.update', $invent_sub_item->id], 'method' => 'put', 'class' => 'inline']) }}
									{{ Form::hidden('id', $invent_sub_item->id) }}
									{{ Form::hidden('status', 0) }}
									{{ Form::submit('Damage', ['class' => 'btn btn-danger type-b']) }}
								{{ Form::close() }}
						@endif
					</td>					
												
					<td>
						{{ Form::open(['route' => ['inventory.inventory_sub_item.destroy', $invent_sub_item->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $invent_sub_item->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>	

			@endforeach

		</table>

		<div>
			<nav>
				{{ $invent_sub_items->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop