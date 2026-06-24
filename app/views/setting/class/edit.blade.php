@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Class</h4>
        </div>

	    {{ Form::model($class, ['route' => ['setting.class.update',$class->id], 'method' => 'put']) }}

			@include('setting.class.particles.form-edit') 	    	

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop