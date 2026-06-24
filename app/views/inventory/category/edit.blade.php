@extends('inventory.layouts.default')

@section('content')
@include('inventory.item.subMenu')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Category</h4>
        </div>
	    
	     {{ Form::model($edit_product->id, ['route' => ['inventory.inventory_category.update',$edit_product->id], 'method' => 'put']) }}

			@include('inventory.category.particles.form-edit') 	    	

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

	    {{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}	

			
@stop
