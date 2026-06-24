@extends('account.layouts.default')
@section('content')
	<div class='pnl pnl-white'>
		<p>
			<a href="{{ URL::route('account.account_sector.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Sector</a>
		</p>
		{{-- <h5 style="text-align: right;color: green;">Showing {{$category_all->getFrom()}} to  {{$category_all->getTo()}} of {{$category_all->getTotal()}}</h5> --}}
		<table id="datatable" class='table table-bordered'>
			<thead>
				<tr>
					<th>SL</th>
					<th>ID</th>
					<th>Name</th>
					<th>Category</th>
					<th>Type</th>
					<th>Edit</th>			
				</tr>
			</thead>
			<?php
			$i=1;	
			?>
			<tbody>
				@foreach($sector_all as $sector)
					<tr class="{{ Esm::updatedRow('id', $sector->id) }}">
						<td>{{$i++}}</td>
						<td>{{ $sector->id }}</td>
						<td>{{ $sector->name }}</td>
						<td>{{ $sector->category->name }}</td>
						<td>{{ $sector->type->name }}</td>
							
																					
						<td><a href="{{ URL::route('account.account_sector.edit', $sector->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>			
					</tr>
				@endforeach
			</tbody>
		</table>	

		
    </div>

        {{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}
@stop