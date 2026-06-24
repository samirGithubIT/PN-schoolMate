@extends('studentfee.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Edit Payment Head and Description</h4>
    </div>

    {{ Form::model($paymenthead, ['route' => ['studentfee.paymenthead.update', $paymenthead->id], 'method' => 'put']) }}

    	@include('studentfee.paymentHead.particles.form')

    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop