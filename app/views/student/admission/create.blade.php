@extends('student.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Admission Form</h4>
        </div>

	    {{ Form::open(['route' => 'student.admission.store', 'method' => 'post']) }}

	    	@include('student.admission.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop