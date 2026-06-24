@extends('student.admitcard.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Seat Plan</h4>
        </div>

	    {{ Form::open(['route' => 'seatplan.student.list', 'method' => 'post']) }}

	    	@include('student.admitcard.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop