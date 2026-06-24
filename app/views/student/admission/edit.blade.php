@extends('student.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Admission - {{ $academic_info->student->name }}</h4>
        </div>

	    {{ Form::model($academic_info, ['route' => ['student.admission.update', $academic_info->id], 'method' => 'put']) }}

	    	@include('student.admission.particles.form-edit')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop