@extends('inventory.layouts.default')
@section('content')
	<div class='pnl pnl-white'>
		<div class="panel-heading">
            <h4 class="panel-title">Create Store Catalog</h4>
        </div>

	    {{ Form::open(['route' => 'inventory.inventory_catalog.store', 'method' => 'post']) }}

			@include('inventory.log.particles.form')
	    {{ Form::close() }}
	</div>
@stop