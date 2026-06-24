@extends('account.layouts.default')
@section('content')
	<div class='pnl pnl-white'>
		<p>
			<a href="{{ URL::route('account.account_category.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Category</a>
		</p>
		{{-- <h5 style="text-align: right;color: green;">Showing {{$category_all->getFrom()}} to  {{$category_all->getTo()}} of {{$category_all->getTotal()}}</h5> --}}
		<table class='table table-bordered'>
			<tr>
				<th>SL</th>
				<th>ID</th>
				<th>Parent ID</th>
				<th>Name</th>
				<th>COA</th>
				<th>Edit</th>			
			</tr>
			<?php
			$i=1;	
			?>
			@foreach($category_all as $category)
				<?php
					$no_of_coa=AccountSector::where('category_id',$category->id)->count();
				?>
				<tr class="{{ Esm::updatedRow('id', $category->id) }}">
					<td>{{$i++}}</td>
					<td>{{ $category->id }}</td>
					<td>{{ $category->parent_id }}</td>
					<td>{{ $category->name }}</td>
					<td>{{ $no_of_coa }}</td>
						
																				
					<td><a href="{{ URL::route('account.account_category.edit', $category->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>			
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