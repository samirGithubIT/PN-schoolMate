@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Shift</h4>
        </div>

	    {{ Form::model($shift, ['route' => ['setting.shift.update',$shift->id], 'method' => 'put']) }}

	    	@include('setting.shift.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop