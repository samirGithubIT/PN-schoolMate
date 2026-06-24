@extends('exam.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Generate Merit List Form</h4>
    </div>

    {{ Form::open(['route' => 'exam.meritlist.store', 'method' => 'post']) }}

    	@include('exam.meritlist.particles.form')

    {{ Form::close() }}

	</div> <!-- end pnl -->

@stop