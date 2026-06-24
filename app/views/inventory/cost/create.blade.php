@extends('inventory.layouts.default')

@section('content')
	
	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Inventory Item Cost</h4>
        </div>

	    {{ Form::open(['route' => 'inventory.icost.store', 'method' => 'post',  'onmouseover' => 'calTotalCost()']) }}

	    	@include('inventory.cost.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop