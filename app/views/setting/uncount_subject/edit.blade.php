@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Assign Class Subject</h4>
        </div>

	    {{ Form::open(['route' => ['setting.uncount_subject.update',$class_id, $department_id], 'method' => 'put']) }}

			@include('setting.uncount_subject.particles.form-edit') 		

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop