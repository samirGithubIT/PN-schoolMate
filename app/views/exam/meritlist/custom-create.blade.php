@extends('exam.layouts.default')

@section('content')

	@include('exam.meritlist.particles.subMenu')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Custom Merit List Form</h4>
        </div>

	    {{ Form::open(['route' => 'exam.custom.meritlist', 'method' => 'post']) }}

	    	@include('exam.meritlist.particles.form-custom')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop