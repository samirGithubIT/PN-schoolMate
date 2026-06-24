@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Publish Result Form</h4>
        </div>

	    {{ Form::open(['route' => ['setting.publish_result.update', $academic_year, $classe_id, $exam_id], 'method' => 'put']) }}

	    	@include('setting.publish_result.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop