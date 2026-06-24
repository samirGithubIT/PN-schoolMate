@extends('student.layouts.default')

@section('content')

	@include('student.classreset.particles.subMenu')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Class Reset Form</h4>
        </div>

	    {{ Form::open(['route' => 'student.classreset.destroy', 'method' => 'delete']) }}

	    	@include('student.classreset.particles.form-studentlist')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop