@extends('messaging.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Phonebook Category</h4>
        </div>

	    {{ Form::open(['route' => 'messaging.phonebook_category.store', 'method' => 'post']) }}

	    	@include('messaging.phonebook_category.particles.form')

	    {{ Form::close() }}

	</div> <!-- end pnl -->

@stop