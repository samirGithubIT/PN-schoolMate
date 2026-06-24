@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Exam</h4>
        </div>

	    {{ Form::model($exam, ['route' => ['setting.exam.update',$exam->id], 'method' => 'put']) }}

	    	@include('setting.exam.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop