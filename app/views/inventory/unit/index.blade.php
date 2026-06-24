@extends('inventory.layouts.default')
@section('content')
@include('inventory.item.subMenu')
	<div class='pnl pnl-white'>
		<p>
			<a href="{{ URL::route('inventory.inventory_unit.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Unit</a>
		</p>
		<h5 style="text-align: right;color: green;">Showing {{$unit_all->getFrom()}} to  {{$unit_all->getTo()}} of {{$unit_all->getTotal()}}</h5>
		<table class='table table-bordered'>
			<tr>
				<th>ID</th>			
				<th>Name</th>								
				<th>Edit</th>				
			</tr>
			@foreach($unit_all as $unit)
				<tr class="{{ Esm::updatedRow('id', $unit->id) }}">
					<td>{{ $unit->id }}</td>
					<td>{{ $unit->name }}</td>
					<td><a href="{{ URL::route('inventory.inventory_unit.edit', $unit->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>					
				</tr>
			@endforeach
		</table>
		<div><nav>{{ $unit_all->links() }}</nav></div>
    </div>

    {{ HTML::script('js/jquery.min.js') }}
	{{ HTML::script('js/bootstrap.min.js') }}
	{{ HTML::script('js/bootstrap-datepicker.min.js') }}
	{{ HTML::script('js/app.js') }}
@stop