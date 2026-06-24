@extends('studentfee.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Edit Payment Type and Description</h4>
    </div>

    {{ Form::model($studentfee, ['route' => ['studentfee.paymentitle.update', $studentfee->id], 'method' => 'put']) }}

    	@include('studentfee.paymentType.particles.form')

    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop