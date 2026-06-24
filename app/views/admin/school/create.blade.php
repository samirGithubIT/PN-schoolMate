@extends('admin.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create School</h4>
        </div>

	    {{ Form::open(['route' => 'admin.school.store', 'method' => 'post', 'files' => true]) }}

	    	@include('admin.school.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop