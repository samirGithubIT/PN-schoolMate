@extends('warehouse_module.layouts.default')

@section('content')
@include('warehouse_module.warehouse.particles.subMenu')

	<div class='pnl pnl-white'>

	    <div class="panel-heading">
            <h4 class="panel-title">Assign Store</h4>
        </div>


		{{ Form::open(['route' => 'warehouse.assign.store', 'method' => 'post']) }}

			@include('warehouse_module.warehouse.particles.assignStoreForm') 	    	

	    {{ Form::close() }}

	</div> <!-- end panel -->



@stop