@extends('student.layouts.default')

@section('content')

	@include('student.fourthsubject.particles.subMenu')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Fourth Subject Assign Form</h4>
        </div>

	    {{ Form::open(['route' => 'student.fourthsubject.store', 'method' => 'post']) }}

	    	@include('student.fourthsubject.particles.form-studentlist')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop