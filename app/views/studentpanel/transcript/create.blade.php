@extends('studentpanel.layouts.default')

@section('sidemenu')
	@include('studentpanel.transcript.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Transcript Form</h4>
        </div>

	    {{ Form::open(['route' => 'pdf.transcript.b', 'method' => 'post']) }}
			
	    	@include('studentpanel.transcript.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop