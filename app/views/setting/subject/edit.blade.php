@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Subject</h4>
        </div>

	    {{ Form::model($subject, ['route' => ['setting.subject.update',$subject->id], 'method' => 'put']) }}

	    	@include('setting.subject.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop