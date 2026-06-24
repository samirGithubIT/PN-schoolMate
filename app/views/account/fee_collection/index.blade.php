@extends('account.layouts.default')
@section('content')
	<div class='pnl pnl-white'>
		<p>
			<a href="{{ URL::route('account.account_fee_collection.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i>New Fee Collection</a>
		</p>
		{{-- <h5 style="text-align: right;color: green;">Showing {{$category_all->getFrom()}} to  {{$category_all->getTo()}} of {{$category_all->getTotal()}}</h5> --}}
		<table id="datatable" class='table table-bordered'>
			<thead>
				<tr>
					<th>SL</th>
					<th>Date</th>
					<th>Student ID</th>
					{{-- <th>Ledger</th> --}}
					<th>Class Name</th>
					<th>Roll</th>
					<th>Name</th>
					<th>Department</th>
					<th>Academic Year</th>
					<th>Payslip Name</th>
					<th>Total Amount</th>
					<th>Comments</th>
					<th>Download</th>
					<th>Delete</th>			
				</tr>
			</thead>
			<?php
			$i=1;	
			?>
			<tbody>

				@foreach($all_student_fee as $student_fee)
					<tr class="{{ Esm::updatedRow('id', $student_fee->id) }}">
						<td>{{$i++}}</td>
						<td>{{ $student_fee->date }}</td>
						<td>{{ $student_fee->studentName->student_no}}</td>
						{{-- <td>{{ $student_fee->studentName->ledgerno}}</td> --}}
						<td>{{ $student_fee->className->name }}</td>
						<td>{{ $student_fee->roll }}</td>
						<td>{{ $student_fee->studentName->name }}</td>
						<td>{{ isset($student_fee->deptName->name)?$student_fee->deptName->name:'' }}</td>
						<td>{{ $student_fee->academic_year }}</td>
						<td>{{ $student_fee->payslip->name }}</td>
						<td>{{ $student_fee->amount}}</td>
						<td>{{ $student_fee->comment}}</td>
						<td>
							<a class="" href="{{ URL::route('account.fee_collection.download',$student_fee->id) }}"><i class="fa fa-download"></i></a>
						</td>
						<td>
							{{ Form::open(['route' => ['account.account_fee_collection.destroy', $student_fee->id], 'method' => 'delete', 'class' => 'delete']) }}
								{{ Form::hidden('id', $student_fee->id) }}
								<button type='submit' class='del'><i class='fa fa-trash'></i></button>
							{{ Form::close() }}
						</td>
						{{-- <td><a href="{{ URL::route('account.account_payslip.edit', $student_fee->id) }}" class='delete'><i class='fa fa-trash'></i></a></td>			 --}}
					</tr>
				@endforeach
			</tbody>
		</table>	

		{{-- <div>
			<nav>{{ $all_student_fee->links() }}</nav>
		</div> --}}
    </div>

@stop