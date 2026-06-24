@extends('exam.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Create Transcript Form</h4>
    </div>

	    {{ Form::open(['route' => 'exam.transcript.studentlist', 'method' => 'post']) }}

	    	@include('exam.transcript.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop