@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Grade System</h4>
        </div>

	    {{ Form::model($grade_system, ['route' => ['setting.grade_system.update', $grade_system->id], 'method' => 'put']) }}

	    	@include('setting.grade_system.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop