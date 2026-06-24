@extends('exam.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Input Exam Mark</h4>
        </div>

	    {{ Form::open(['route' => 'exam.mark.input_mark', 'method' => 'post']) }}

	    	@include('exam.mark.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop