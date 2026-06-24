@extends('admin.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create User</h4>
        </div>

	    {{ Form::open(['route' => 'admin.user.store', 'method' => 'post']) }}

	    	@include('admin.user.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop