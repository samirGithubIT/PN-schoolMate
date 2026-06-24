@extends('layouts.layout-student-login')

@section('content')

	{{ Form::open(['route' => 'studentpanel.login.post', 'method' => 'post', 'class' => 'margin-top-20']) }}
		
		<div class='form-group'>
			{{ Form::select('id', $school_lists, NULL, ['class' => 'form-control']) }}
			{{ $errors->first('id', '<i>:message</i>') }}
		</div> {{-- end form-group --}}


		<div class='form-group'>			
				{{ Form::text('guardian_mobile', NULL, ['class' => 'form-control', 'placeholder' => 'Guardian Mobile'])}}
				{{ $errors->first('guardian_mobile', '<i>:message</i>') }}
		</div>


		<div class='form-group'>
			{{ Form::submit('Submit', ['class' => 'btn  btn-success btn-block']) }}
		</div> {{-- end form-group --}}

	{{ Form::close() }}

@stop