@extends('student.admitcard.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Admit Card</h4>
        </div>

	    {{ Form::open(['route' => 'exam.transcript.admitcard', 'method' => 'post']) }}

	    	@include('student.admitcard.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop