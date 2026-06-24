@extends('admin.layouts.default')

@section('content')

	@include('admin.role.particles.subMenu')	

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Role</h4>
        </div>

	    {{ Form::model($role, ['route' => ['admin.role.update', $role->id], 'method' => 'put']) }}

	    	@include('admin.role.particles.form-b')

	    {{ Form::close() }}    

	</div> <!-- end pnl -->

@stop