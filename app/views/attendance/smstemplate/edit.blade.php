@extends('attendance.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Edit SMS Template</h4>
    </div>

    {{ Form::model($smstemplate, ['route' => ['attendance.smscontent.update', $smstemplate->id], 'method' => 'put']) }}

    	@include('attendance.smstemplate.particles.form')

    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop