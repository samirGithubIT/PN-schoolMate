@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Assign Class Section</h4>
        </div>

	    {{ Form::open(['route' => ['setting.assign_section.update',$class_id, $department_id], 'method' => 'put']) }}

			@include('setting.assign_section.particles.form-edit') 		

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop