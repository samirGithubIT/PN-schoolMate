@extends('student.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Admission Form - CSV</h4>
        </div>

	    {{ Form::open(['route' => 'student.admission.csv_store', 'method' => 'post', 'files' => true]) }}

		    	@include('student.admission.particles.form-csv')	    	

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop