@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Class</h4>
        </div>

	    {{ Form::open(['route' => 'setting.class.store', 'method' => 'post']) }}

			@include('setting.class.particles.form') 	    	

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop