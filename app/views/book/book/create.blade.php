@extends('book.layouts.default')

@section('content')
	
	<div class='pnl pnl-white'>
		<div class="panel-heading">
	    <h4 class="panel-title">Book Create Form</h4>
	  </div>

	  {{ Form::open(['route' => 'book.store', 'method' => 'post', 'files' => true]) }}

	  	@include('book.book.particles.form')

	  {{ Form::close() }}

	</div> <!-- end pnl -->

@stop