@extends('inventory.layouts.default')
@section('content')

	<div class='pnl pnl-white'>
		<div class="panel-heading">
            <h4 class="panel-title">Create Store</h4>
        </div>

	    {{ Form::open(['route' => 'inventory.inventory_store.store', 'method' => 'post']) }}
			@include('inventory.store.particles.form')
	    {{ Form::close() }}        

	</div>
@stop