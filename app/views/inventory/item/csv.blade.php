@extends('product_module.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Item Upload - CSV</h4>
        </div>

	    {{ Form::open(['route' => 'product.item.csv_store', 'method' => 'post', 'files' => true]) }}

		    	@include('product_module.item.particles.form-csv')	    	

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

	  	{{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}

@stop