@extends('inventory.layouts.default')
@section('content')
@include('inventory.store.subMenu')

	<div class='pnl pnl-white'>
		<p>
			<a href="{{ URL::route('inventory.inventory_catalog.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Store Catalog</a>
			<a href="{{ URL::route('inventory.asgn-1') }}" class='btn btn-primary'><i class='fa fa-plug'></i> Assign Level-1</a>
			<a href="{{ URL::route('inventory.asgn-2') }}" class='btn btn-primary'><i class='fa fa-plug'></i> Assign Level-2</a>
			<a href="{{ URL::route('inventory.asgn-3') }}" class='btn btn-primary'><i class='fa fa-plug'></i> Assign Level-3</a>
		</p>

		<table class='table table-bordered'>
			<tr>
				<th>ID</th>			
				<th>Name</th>
				<th >Level-1 Catalog</th>
				<th>Assign</th>				
			</tr>

			@foreach($store_list as $store)
				<tr class="{{ Esm::updatedRow('id', $store->id) }}">
					<td>{{ $store->id }}</td>
					<td>{{ ucfirst($store->name) }}</td>
					<?php  $catelog_list=AssignedCatelogL1::whereStore_id($store->id )->get(); $i=1;?>
					<td style='text-align: left'>@foreach($catelog_list as $ctg)
						<span class='subject'>{{ '<i>'.$i.'</i>'.'.'.$ctg->catelog->name}}</span>
						<?php $i++;?>
						@endforeach	
					</td>						
					<td><a href="{{ URL::route('inventory.asgn-1-store', $store->id) }}" class='edt'><i class='fa fa-plug'></i></a></td>				
				</tr>
			@endforeach
		</table>		

		<div><nav>{{ $store_list->links() }}</nav></div>
	</div> 
@stop