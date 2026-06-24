@extends('inventory.layouts.default')
@section('content')

	<div class='pnl pnl-white'>
		<div class="panel-heading">
            <h4 class="panel-title">Edit Unit</h4>
        </div>

	    {{ Form::model($unit_result->id, ['route' => ['inventory.inventory_unit.update',$unit_result->id], 'method' => 'put']) }}

			@include('inventory.unit.particles.form-edit')
	    {{ Form::close() }}
	</div> 

    {{ HTML::script('js/jquery.min.js') }}
	{{ HTML::script('js/bootstrap.min.js') }}
	{{ HTML::script('js/bootstrap-datepicker.min.js') }}
	{{ HTML::script('js/app.js') }}
@stop