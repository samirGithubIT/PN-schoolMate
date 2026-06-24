@extends('layouts.layout-login')

@section('content')

	{{ Form::open(['route' => 'user.login.post', 'method' => 'post', 'class' => 'margin-top-20']) }}
		
		<div class='form-group'>
			{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Username', 'required' => 'required']) }}
			{{ $errors->first('name', '<i>:message</i>') }}
		</div> <!-- end form-group -->

		<div class='form-group'>
			{{ Form::password('password', ['class' => 'form-control', 'placeholder' => 'Password', 'required' => 'required']) }}
			{{ $errors->first('password', '<i>:message</i>') }}
		</div> <!-- end form-group -->

		<div class='form-group'>
			{{ Form::submit('Login', ['class' => 'btn  btn-success btn-block']) }}
		</div> <!-- end form-group -->

	{{ Form::close() }}

@stop