@extends('studentfee.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Create Payment Type</h4>
    </div>

    {{ Form::open(['route' => 'studentfee.paymentitle.store', 'method' => 'post']) }}

    	@include('studentfee.paymentType.particles.form')

    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop