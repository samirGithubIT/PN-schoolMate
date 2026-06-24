@extends('admin.layouts.default')

@section('content')

	@include('admin.role.particles.subMenu')	

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Role</h4>
        </div>

	    {{ Form::open(['route' => 'admin.role.store', 'method' => 'post']) }}

	    	@include('admin.role.particles.form')

	    {{ Form::close() }}    

	</div> <!-- end pnl -->

@stop