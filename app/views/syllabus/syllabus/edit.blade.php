@extends('syllabus.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		<div class="panel-heading">
      <h4 class="panel-title">Syllabus Edit Form</h4>
    </div>

    {{ Form::model($syllabus, ['route' => ['syllabus.update', $syllabus->id], 'method' => 'put', 'files' => true]) }}

    	@include('syllabus.syllabus.particles.formEdit')

    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop