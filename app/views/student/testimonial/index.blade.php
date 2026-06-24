@extends('student.testimonial.particles.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Create Testimonial</h4>
    </div>

	    {{ Form::open(['route' => 'student.testimonial.studentlist', 'method' => 'post']) }}

	    	@include('student.testimonial.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop