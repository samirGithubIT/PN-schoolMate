@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Shift</h4>
        </div>

	    {{ Form::open(['route' => 'setting.shift.store', 'method' => 'post']) }}

	    	@include('setting.shift.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop