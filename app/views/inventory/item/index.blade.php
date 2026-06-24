@extends('inventory.layouts.default')
@section('content')
@include('inventory.item.subMenu')

	<div class='pnl pnl-white'>
		<p>
			<a href="{{ URL::route('inventory.inventory_item.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Item</a>			
		</p>
		<h5 style="text-align: right;color: green;">Showing {{$item_all->getFrom()}} to  {{$item_all->getTo()}} of {{$item_all->getTotal()}}</h5>
		<table class='table table-bordered'>
			<tr>
				<th>ID</th>			
				<th>Name</th>
				<th>Code</th>
				<th>Category</th>							
				<th>Unit</th>							
				<th>ReorderLevel</th>				
				<th>Have Serial</th>				
				<th>Edit</th>			
			</tr>
			
			@foreach($item_all as $item)
				<tr class="{{ Esm::updatedRow('id', $item->id) }}">
					<td>{{ $item->id }}</td>
					<td>{{ $item->name }}</td>	
					<td>{{ $item->code }}</td>	
					<td>{{ $item->category->name }}</td>									
					<td>{{$item->unit->name }}</td>							
					<td>{{ $item->reorder_level }}</td>					
					@if($item->have_serial==0 )
						<td>No</td>	
					@else
						<td>Yes</td>
					@endif																		
					<td><a href="{{ URL::route('inventory.inventory_item.edit', $item->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>					
				</tr>
			@endforeach
		</table>	

		<div>
			<nav>{{ $item_all->links() }}</nav>
		</div>
    </div>

    {{ HTML::script('js/jquery.min.js') }}
	{{ HTML::script('js/bootstrap.min.js') }}
	{{ HTML::script('js/bootstrap-datepicker.min.js') }}
	{{ HTML::script('js/app.js') }}
@stop