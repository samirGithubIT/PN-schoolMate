@extends('inventory.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Inventory Item</h4>
        </div>

	    {{ Form::open(['route' => 'inventory.inventory_item.store', 'method' => 'post']) }}

	    	@include('inventory.item.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop