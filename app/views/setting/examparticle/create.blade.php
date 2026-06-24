@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Exam Particle</h4>
        </div>

	    {{ Form::open(['route' => 'setting.examparticle.store', 'method' => 'post']) }}

	    	@include('setting.examparticle.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop