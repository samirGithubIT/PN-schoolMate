@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Grade Scale</h4>
        </div>

	    {{ Form::open(['route' => ['setting.grade_system.assign_scale_store', $grade_system->id], 'method' => 'post']) }}

			@include('setting.grade_system.particles.form-scale')  		    		

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop