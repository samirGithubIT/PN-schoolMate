@extends('inventory.layouts.default')
@section('content')
@include('inventory.store.subMenu')
	<div class='pnl pnl-white'>
		<p>
			<a href="{{ URL::route('inventory.inventory_store.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Store</a>
		</p>
		<h5 style="text-align: right;color: green;">Showing {{$store_all->getFrom()}} to  {{$store_all->getTo()}} of {{$store_all->getTotal()}}</h5>
		<table class='table table-bordered'>
			<tr>
				<th>ID</th>			
				<th>Name</th>						
				<th>Edit</th>				
			</tr>
			@foreach($store_all as $store)
				<tr class="{{ Esm::updatedRow('id', $store->id) }}">
					<td>{{ $store->id }}</td>
					<td>{{ $store->name }}</td>	
					<td><a href="{{ URL::route('inventory.inventory_store.edit', $store->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>
				</tr>	
			@endforeach
		</table>
		<div><nav>{{ $store_all->links() }}</nav></div>	
	</div>
@stop