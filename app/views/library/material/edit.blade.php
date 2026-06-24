@extends('library.layouts.default')

@section('content')
	
	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Material</h4>
        </div>

	    {{ Form::model($material, ['route' => ['library.material.update', $maccession->id], 'method' => 'put']) }}

	    	@include('library.material.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop