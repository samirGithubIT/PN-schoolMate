@extends('library.layouts.default')

@section('content')
	
	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Member</h4>
        </div>

	    {{ Form::model($libmember, ['route' => ['library.member.update', $libmember->id], 'method' => 'put']) }}

	    	@include('library.member.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop