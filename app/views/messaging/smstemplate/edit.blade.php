@extends('messaging.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit SMS Template</h4>
        </div>

	    {{ Form::model($smstemplate, ['route' => ['messaging.smstemplate.update', $smstemplate->id], 'method' => 'put']) }}

	    	@include('messaging.smstemplate.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop