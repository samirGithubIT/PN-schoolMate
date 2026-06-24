@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Passing Percentage Value</h4>
        </div>

	    {{ Form::open(['route' => 'setting.pass_percentage.store', 'method' => 'post']) }}

	    	@include('setting.pass_percentage.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop