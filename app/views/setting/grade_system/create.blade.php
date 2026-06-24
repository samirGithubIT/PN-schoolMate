@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Grade System</h4>
        </div>

	    {{ Form::open(['route' => 'setting.grade_system.store', 'method' => 'post']) }}

	    	@include('setting.grade_system.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop