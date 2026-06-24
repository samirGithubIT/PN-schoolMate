@extends('library.layouts.default')

@section('content')
	
	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Member</h4>
        </div>

	    {{ Form::open(['route' => 'library.member.store', 'method' => 'post']) }}

	    	@include('library.member.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop