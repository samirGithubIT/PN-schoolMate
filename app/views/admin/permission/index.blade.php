@extends('admin.layouts.default')

@section('content')

	@include('admin.role.particles.subMenu')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Set & Remove Permission</h4>
        </div>

	    {{ Form::open(['route' => 'admin.permission.store', 'method' => 'post']) }}

	    	<div class='form-group'>
	    		{{ Form::label('agree', 'To set all permissions click \'Set Permission\'', ['class' => 'col-sm-4 align-r']) }}
	    	
	    		<div class='col-sm-8'>
	    			{{ Form::hidden('agree', 1) }}
	    			{{ Form::submit('Set Permission', ['class' => 'btn btn-primary', 'style' => 'margin-top: -8px']) }}
	    		</div>
	    	</div> <!-- end form-group -->

	    {{ Form::close() }} 

	    <br><br>     

	    {{ Form::open(['route' => 'admin.permission.store', 'method' => 'post']) }}

	    	<div class='form-group'>
	    		{{ Form::label('agree', 'To remove all permissions click \'Remove Permission\'', ['class' => 'col-sm-4 align-r']) }}
	    	
	    		<div class='col-sm-8'>
	    			{{ Form::hidden('agree', 0) }}
	    			{{ Form::submit('Remove Permission', ['class' => 'btn btn-warning', 'style' => 'margin-top: -8px']) }}
	    		</div>
	    	</div> <!-- end form-group -->

	    {{ Form::close() }}   	      

	</div> <!-- end pnl -->

@stop