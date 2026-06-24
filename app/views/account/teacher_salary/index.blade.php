@extends('account.layouts.default')
@section('content')
	<div class='pnl pnl-white'>
		<p>
			<a href="{{ URL::route('account.account_teacher_salary.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> New</a>
		</p>
		{{-- <h5 style="text-align: right;color: green;">Showing {{$category_all->getFrom()}} to  {{$category_all->getTo()}} of {{$category_all->getTotal()}}</h5> --}}
		<table id="datatable" class='table table-bordered'>
			<thead>
				<tr>
					<th>SL</th>
					<th>Particular</th>
					<th>Year</th>
					<th>Month</th></th>
					<th>Date</th>
					<th>Total</th>
					<th colspan="3">Download</th>
					<th>Delete</th>			
				</tr>
			</thead>
			<?php
			$i=1;	
			?>
			<tbody>
				@foreach($teacher_salary_all as $teacher_salary)
					<tr class="{{ Esm::updatedRow('id', $teacher_salary->id) }}">
						<td>{{$i++}}</td>
						<td>{{ $teacher_salary->particulars}}</td>
						<td>{{ $teacher_salary->year}}</td>
						<td>{{ $teacher_salary->month}}</td>
						<td>{{ $teacher_salary->date}}</td>
						<td>{{ $teacher_salary->total}}</td>
						<td><a href="{{ URL::route('account.account_teacher_salary.vouchar',$teacher_salary->id) }}" class='etd' title='vouchar'><i class='fa fa-download'></i></a></td>			
						<td><a href="{{ URL::route('account.account_teacher_salary.tax.vouchar',$teacher_salary->id) }}" class='etd' title='tax vouchar'><i class='fa fa-download'></i></a></td>			
						<td><a href="{{ URL::route('account.account_teacher_salary.edit',$teacher_salary->id) }}" class='etd' title="Salary Sheet"><i class='fa fa-download'></i></a></td>			
						<td>
							{{ Form::open(['route' => ['account.account_teacher_salary.destroy', $teacher_salary->id], 'method' => 'delete', 'class' => 'delete']) }}
								{{ Form::hidden('id',$teacher_salary->id) }}
								<button type='submit' class='del'><i class='fa fa-trash'></i></button>
							{{ Form::close() }}
						</td>
					</tr>
				@endforeach
			</tbody>
		</table>	

		{{-- <div>
			<nav>{{$teacher_salary_all->links() }}</nav>
		</div> --}}
    </div>

@stop