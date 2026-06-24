@extends('notice.layouts.default')

@section('content')
	
	<div class='pnl pnl-white'>
		<div class="panel-heading">
	    <h4 class="panel-title">Notice Create Form</h4>
	  </div>

	  {{ Form::open(['route' => 'notice.store', 'method' => 'post', 'files' => true]) }}

	  	@include('notice.noticeBoard.particles.form')

	  {{ Form::close() }}

	</div> <!-- end pnl -->

@stop