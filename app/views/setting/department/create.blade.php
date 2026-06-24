@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Department</h4>
        </div>

	    {{ Form::open(['route' => 'setting.department.store', 'method' => 'post']) }}

	    	@include('setting.department.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop