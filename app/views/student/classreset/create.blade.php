@extends('student.layouts.default')

@section('content')

	@include('student.classreset.particles.subMenu')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Class Reset Form</h4>
        </div>

	    {{ Form::open(['route' => 'student.classreset.studentlist', 'method' => 'post']) }}

	    	@include('student.classreset.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop