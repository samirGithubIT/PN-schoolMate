@extends('admin.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Reset User Passowrd</h4>
        </div>

	    {{ Form::model($user, ['route' => ['admin.user.reset.post', $user->id], 'method' => 'put']) }}

			@include('admin.user.particles.form-reset')	

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop