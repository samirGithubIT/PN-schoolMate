@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Assign Class Exam</h4>
        </div>

	    {{ Form::open(['route' => ['setting.assign_exam.update',$class_id], 'method' => 'put']) }}

			@include('setting.assign_exam.particles.form-edit') 		

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop