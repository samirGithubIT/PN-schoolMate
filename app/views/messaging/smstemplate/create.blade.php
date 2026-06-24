@extends('messaging.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create SMS Template</h4>
        </div>

	    {{ Form::open(['route' => 'messaging.smstemplate.store', 'method' => 'post']) }}

	    	@include('messaging.smstemplate.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop