@extends('inventory.layouts.default')
@section('content')
@include('inventory.store.subMenu')
	<div class='pnl pnl-white'>
	    <div class="panel-heading">
            <h4 class="panel-title">Assign Catelog to Level 3</h4>
        </div>
		{{ Form::open(['route' => 'inventory.l3.store', 'method' => 'post']) }}
			@include('inventory.log.particles.assign-L3')
		{{ Form::close() }}
	</div>
@stop