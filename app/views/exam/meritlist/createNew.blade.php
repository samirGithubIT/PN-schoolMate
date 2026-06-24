@extends('exam.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Generate Merit List Form New</h4>
    </div>

    {{ Form::open(['route' => 'exam.newmeritlist.store', 'method' => 'post']) }}

    	@include('exam.meritlist.particles.formNew')

    {{ Form::close() }}

	</div> <!-- end pnl -->

@stop