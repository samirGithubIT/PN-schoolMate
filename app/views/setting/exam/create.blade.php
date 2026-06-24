@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Exam</h4>
        </div>

	    {{ Form::open(['route' => 'setting.exam.store', 'method' => 'post']) }}

	    	@include('setting.exam.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop