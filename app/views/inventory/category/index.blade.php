@extends('inventory.layouts.default')
@section('content')
@include('inventory.item.subMenu')
	<div class='pnl pnl-white'>
		<p>
			<a href="{{ URL::route('inventory.inventory_category.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Category</a>
		</p>
		<h5 style="text-align: right;color: green;">Showing {{$category_all->getFrom()}} to  {{$category_all->getTo()}} of {{$category_all->getTotal()}}</h5>
		<table class='table table-bordered'>
			<tr>
				<th>ID</th>
				<th>Name</th>
				<th>Code</th>			
				<th>Parent</th>											
				<th>Edit</th>			
			</tr>			
			@foreach($category_all as $category)
				<tr class="{{ Esm::updatedRow('id', $category->id) }}">
					<td>{{ $category->id }}</td>
					<td>{{ $category->name }}</td>
					<td>{{ $category->code }}</td>	
					<td>
						<?php if($category->parent_id==0) echo "None" ;else echo Category::whereId($category->parent_id)->pluck('name');?>
				    </td>		
																				
					<td><a href="{{ URL::route('inventory.inventory_category.edit', $category->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>			
				</tr>
			@endforeach
		</table>	

		<div>
			<nav>{{ $category_all->links() }}</nav>
		</div>
    </div>

        {{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}
@stop