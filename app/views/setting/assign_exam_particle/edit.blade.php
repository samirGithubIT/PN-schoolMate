@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Assign Subject Exam Particle</h4>
    </div>

	  {{ Form::open(['route' => ['setting.assign_exam_particle.update',$class_id, $department_id, $subject_id], 'method' => 'put']) }}

	    @include('setting.assign_exam_particle.particles.form')

	  {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop