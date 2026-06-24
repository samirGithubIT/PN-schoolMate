@extends('elearning.layouts.default')

@section('content')
	
	<div class='pnl pnl-white'>
		<div class="panel-heading">
	    <h4 class="panel-title">Elearning Create Form</h4>
	  </div>

	  {{ Form::open(['route' => 'video.store', 'method' => 'post', 'files' => true]) }}

	  	@include('elearning.elearning.particles.form')

	  {{ Form::close() }}

	</div> <!-- end pnl -->

@stop