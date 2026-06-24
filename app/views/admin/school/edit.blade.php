@extends('admin.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit School</h4>
        </div>

	    {{ Form::model($school, ['route' => ['admin.school.update', $school->id], 'method' => 'put', 'files' => true]) }}

			@include('admin.school.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop