@extends('account.layouts.default')
@section('content')
	<div class='pnl pnl-white'>
		<p>
			<a href="{{ URL::route('account.account_payslip.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Payslip</a>
		</p>
		{{-- <h5 style="text-align: right;color: green;">Showing {{$category_all->getFrom()}} to  {{$category_all->getTo()}} of {{$category_all->getTotal()}}</h5> --}}
		<?php
			$i=1;	
		?>
		
		<table id="datatable" class='table table-bordered'>
			<thead>
				<tr>
					<th>SL</th>
					<th>ID</th>
					<th>Name</th>
					<th>Type</th>
					<th>Class</th>
					<th>Dept.</th>
					<th>Year</th>
					<th>Amount</th>
					<th>Sector Assign</th>
					<th>Generate</th>
					<th>View</th>
					<th>Edit</th>			
				</tr>
			</thead>
			
			<tbody>
				@foreach($payslip_all as $payslip)
					<tr class="{{ Esm::updatedRow('id', $payslip->id) }}">
						<td>{{$i++}}</td>
						<td>{{ $payslip->id }}</td>
						<td>{{ $payslip->name }}</td>
						<td>{{ isset($payslip->payslipType->name)?$payslip->payslipType->name:'not define' }}</td>
						<td>{{ isset($payslip->classe->name)?$payslip->classe->name:'not define' }}</td>
						<td>{{ isset($payslip->department->name)?$payslip->department->name:'not define' }}</td>
						<td>{{ $payslip->academic_year }}</td>
						<td>
						    <?php
						    $payslip_total_amount=AccountPayslipAccountSector::where('account_payslip_id',$payslip->id)->sum('amount');
						    
						    ?>
						    {{$payslip_total_amount}}
						</td>
						<td><a href="{{ URL::route('account.account_payslip.show', $payslip->id) }}" style="{{$payslip->status==0?'color:red':''}}"><i class="fa fa-plug"></i></a></td>
						<td><a href="{{ URL::route('account.payslip.students', $payslip->id) }}" style="{{$payslip->status==0?'color:blue':''}}"><i class="fa fa-plug"></i></a></td>
						<td><a href="{{ URL::route('account.payslip.student.show', $payslip->id) }}"><i class="fa fa-eye"></i></a></td>
							
																					
						<td><a href="{{ URL::route('account.account_payslip.edit', $payslip->id) }}" class='edt' style="{{$payslip->status==0?'color:red':''}}"><i class='fa fa-pencil'></i></a></td>			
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