@extends('inventory.layouts.default')
@section('content')
@include('inventory.store.subMenu')
	<div class='pnl pnl-white'>
	    <div class="panel-heading">
            <h4 class="panel-title">Assign Catelog to Level 1</h4>
        </div>
		{{ Form::open(['route' => 'inventory.l1.store', 'method' => 'post']) }}
			@include('inventory.log.particles.assign-L1')
		{{ Form::close() }}
	</div>
@stop