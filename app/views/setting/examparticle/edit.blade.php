@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Exam Particle</h4>
        </div>

	    {{ Form::model($xmparticle, ['route' => ['setting.examparticle.update', $xmparticle->id], 'method' => 'put']) }}

	    	@include('setting.examparticle.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop