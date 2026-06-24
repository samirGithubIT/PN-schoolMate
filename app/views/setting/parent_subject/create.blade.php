@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Parent Subject</h4>
        </div>

	    {{ Form::open(['route' => 'setting.parent_subject.store', 'method' => 'post']) }}

	    	@include('setting.parent_subject.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop