@extends('library.layouts.default')

@section('content')
	
	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Material</h4>
        </div>

	    {{ Form::open(['route' => 'library.material.store', 'method' => 'post']) }}

	    	@include('library.material.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop