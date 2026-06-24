@extends('elearning.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		<div class="panel-heading">
      <h4 class="panel-title">Video Edit Form</h4>
    </div>

    {{ Form::model($video, ['route' => ['video.update', $video->id], 'method' => 'put', 'files' => true]) }}

    	@include('elearning.elearning.particles.formEdit')

    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop