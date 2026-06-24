@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Section</h4>
        </div>

	    {{ Form::model($section, ['route' => ['setting.section.update',$section->id], 'method' => 'put']) }}

	    	@include('setting.section.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop