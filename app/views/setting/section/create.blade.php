@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Section</h4>
        </div>

	    {{ Form::open(['route' => 'setting.section.store', 'method' => 'post']) }}

	    	@include('setting.section.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop