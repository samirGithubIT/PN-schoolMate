@extends('messaging.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Contact</h4>
        </div>

	    {{ Form::model($phonebook, ['route' => ['messaging.phonebook.update', $phonebook->id], 'method' => 'put']) }}

	    	@include('messaging.phonebook.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop