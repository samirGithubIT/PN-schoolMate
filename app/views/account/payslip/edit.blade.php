@extends('account.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Account Payslip</h4>
        </div>
	    
	     {{ Form::model($payslip, ['route' => ['account.account_payslip.update',$payslip->id], 'method' => 'put']) }}

			@include('account.payslip.particles.form-edit') 	    	

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

	    {{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}	

			
@stop
