@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Parent Subject</h4>
        </div>

	    {{ Form::model($parent_subject, ['route' => ['setting.parent_subject.update',$parent_subject->id], 'method' => 'put']) }}

	    	@include('setting.parent_subject.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop