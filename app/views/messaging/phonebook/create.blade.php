@extends('messaging.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Contact</h4>
        </div>

	    {{ Form::open(['route' => 'messaging.phonebook.store', 'method' => 'post']) }}

	    	@include('messaging.phonebook.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop