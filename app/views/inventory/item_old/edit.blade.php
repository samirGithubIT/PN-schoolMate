@extends('inventory.layouts.default')

@section('content')
	
	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Inventory Item</h4>
        </div>

	    {{ Form::model($inventory, ['route' => ['inventory.inventory_item.update', $inventory->id], 'method' => 'put']) }}

	    	@include('inventory.item.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop