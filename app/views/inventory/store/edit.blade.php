@extends('inventory.layouts.default')
@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Store</h4>
        </div>

	    {{ Form::model($store_result->id, ['route' => ['inventory.inventory_store.update',$store_result->id], 'method' => 'put']) }}

			@include('inventory.store.particles.form-edit') 	    	

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop