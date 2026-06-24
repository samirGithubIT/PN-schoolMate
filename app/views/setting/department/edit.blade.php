@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Department</h4>
        </div>

	    {{ Form::model($department, ['route' => ['setting.department.update',$department->id], 'method' => 'put']) }}

	    	@include('setting.department.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop