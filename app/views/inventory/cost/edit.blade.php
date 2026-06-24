@extends('inventory.layouts.default')

@section('content')
	
	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Inventory Item Cost</h4>
        </div>

	    {{ Form::model($icost, ['route' => ['inventory.icost.update', $icost->id], 'method' => 'put',  'onmouseover' => 'calTotalCost()']) }}

	    	@include('inventory.cost.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop