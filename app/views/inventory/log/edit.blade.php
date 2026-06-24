@extends('inventory.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Store Catalog</h4>
        </div>

	    {{ Form::model($edt_rslt->id, ['route' => ['inventory.inventory_catalog.update', $edt_rslt->id], 'method' => 'put']) }}

			@include('inventory.log.particles.form-edit') 	    	

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop