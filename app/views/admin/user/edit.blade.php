@extends('admin.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit User</h4>
        </div>

	    {{ Form::model($user, ['route' => ['admin.user.update', $user->id], 'method' => 'put']) }}

			@include('admin.user.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop