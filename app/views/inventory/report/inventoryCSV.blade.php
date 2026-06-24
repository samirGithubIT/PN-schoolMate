@extends('report_module.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Inventory Item Upload - CSV</h4>
        </div>

	    {{ Form::open(['route' => 'report.inventory.csv_store', 'method' => 'post', 'files' => true]) }}

		    	@include('report_module.form-csv')	    	

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

	  	{{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}

@stop