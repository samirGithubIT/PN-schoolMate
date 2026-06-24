@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Passing Percentage Value</h4>
        </div>

	    {{ Form::model($pass_percentage, ['route' => ['setting.pass_percentage.update',$pass_percentage->id], 'method' => 'put']) }}

	    	@include('setting.pass_percentage.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop