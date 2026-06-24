@extends('syllabus.layouts.default')

@section('content')
	
	<div class='pnl pnl-white'>
		<div class="panel-heading">
	    <h4 class="panel-title">Syllabus Create Form</h4>
	  </div>

	  {{ Form::open(['route' => 'syllabus.store', 'method' => 'post', 'files' => true]) }}

	  	@include('syllabus.syllabus.particles.form')

	  {{ Form::close() }}

	</div> <!-- end pnl -->

@stop