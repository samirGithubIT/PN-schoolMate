@extends('exam.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Create Tabulation Form</h4>
    </div>

    {{ Form::open(['route' => 'exam.tabulation.result', 'method' => 'post']) }}

	  	@include('exam.tabulation.particles.form')

    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop