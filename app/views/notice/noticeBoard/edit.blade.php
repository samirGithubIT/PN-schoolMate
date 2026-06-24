@extends('notice.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		<div class="panel-heading">
      <h4 class="panel-title">Notice Edit Form</h4>
    </div>

    {{ Form::model($notice, ['route' => ['notice.update', $notice->id], 'method' => 'put', 'files' => true]) }}

    	@include('notice.noticeBoard.particles.formEdit')

    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop