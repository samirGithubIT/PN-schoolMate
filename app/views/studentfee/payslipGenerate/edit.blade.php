@extends('studentfee.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Edit Payslip Generate Form</h4>
    </div>

    {{ Form::model($psamount, ['route' => ['studentfee.payslipgenerate.update', $psamount->id], 'method' => 'put']) }}

    	@include('studentfee.payslipGenerate.formEdit')

    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop