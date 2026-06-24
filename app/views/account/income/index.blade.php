@extends('account.layouts.default')
@section('content')
	<div class='pnl pnl-white'>
		<p>
			<a href="{{ URL::route('account.account_income.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New income</a>
		</p>
		{{-- <h5 style="text-align: right;color: green;">Showing {{$category_all->getFrom()}} to  {{$category_all->getTo()}} of {{$category_all->getTotal()}}</h5> --}}
		<table id="datatable" class='table table-bordered'>
			<thead>
				<tr>
					<th>SL</th>
					<th>Sector ID</th>
					<th>Date</th>
					<th>Vouchar</th>
					<th>Particular</th>
					<th>Show</th>
					<th>Delete</th>			
				</tr>
			</thead>
			<?php
			$i=1;	
			?>
			<tbody>
				@foreach($income_all as $income)
					<tr class="{{ Esm::updatedRow('id', $income->id) }}">
						<td>{{$i++}}</td>
						<td>{{ $income->coa->name }}</td>
						<td>{{ $income->date }}</td>
						<td>{{ $income->vouchar }}</td>
						<td>{{ $income->particulars_des }}</td>
							
																					
						<td><a href="{{ URL::route('account.account_income.show', $income->id) }}" class='edt'><i class='fa fa-eye'></i></a></td>
						<td>
							{{ Form::open(['route' => ['account.account_income.destroy', $income->id], 'method' => 'delete', 'class' => 'delete']) }}
								<button type='submit' class='del'><i class='fa fa-trash'></i></button>
							{{ Form::close() }}
						</td>			
					</tr>
				@endforeach
			</tbody>
		</table>	

		{{-- <div>
			<nav>{{ $income_all->links() }}</nav>
		</div> --}}
    </div>

        {{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}
@stop