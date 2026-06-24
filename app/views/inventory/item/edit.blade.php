@extends('inventory.layouts.default')
@section('content')

	<div class='pnl pnl-white'>
		<div class="panel-heading">
            <h4 class="panel-title">Edit Item</h4>
        </div>

	    {{ Form::model($edit_item->id, ['route' => ['inventory.inventory_item.update',$edit_item->id], 'method' => 'put']) }}
			@include('inventory.item.particles.form-edit')
	    {{ Form::close() }}        

	</div> 

	{{ HTML::script('js/jquery.min.js') }}
	{{ HTML::script('js/bootstrap.min.js') }}
	{{ HTML::script('js/bootstrap-datepicker.min.js') }}
	{{ HTML::script('js/app.js') }}

@stop