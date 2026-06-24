@extends('inventory.layouts.default')
@section('content')
@include('inventory.item.subMenu')
	<div class='pnl pnl-white'>
		<div class="panel-heading">
            <h4 class="panel-title">Create Unit</h4>
        </div>
	    {{ Form::open(['route' => 'inventory.inventory_unit.store', 'method' => 'post']) }}
			@include('inventory.unit.particles.form')
	    {{ Form::close() }}        

	</div>
	{{ HTML::script('js/jquery.min.js') }}
	{{ HTML::script('js/bootstrap.min.js') }}
	{{ HTML::script('js/bootstrap-datepicker.min.js') }}
	{{ HTML::script('js/app.js') }}	
	{{ HTML::script('js/base.js') }}
@stop
