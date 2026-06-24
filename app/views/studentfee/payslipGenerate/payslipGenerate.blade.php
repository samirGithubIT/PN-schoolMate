@extends('studentfee.payslipGenerate.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Payslip Generate Form</h4>
    </div>

	    {{ Form::open(['route' => 'studentfee.payslipgenerate.amount', 'method' => 'post']) }}

	    	@include('studentfee.payslipGenerate.payslipgenerateform')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop