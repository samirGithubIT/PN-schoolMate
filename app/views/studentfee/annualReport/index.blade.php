@extends('studentfee.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class='form-group'>
  		<div class='col-sm-12'>
			<p class='para-type-b'>
				<span>Instructions:</span><br/>
				i) If you want <span>all class</span> payment report then select only year and click search button.<br/>
				ii) If you want <span>single class</span> payment report then select year and class click search button.
			</p>
  		</div>
  	</div>

		<div class='search-filter'>
			{{ Form::open(['route' => 'studentfee.annualreport.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}

				{{ Form::select('academic_year', $year_lists, NULL, ['class' => 'form-control', 'required']) }}
				{{ Form::select('classe_id', $class_lists, NULL, ['class' => 'form-control']) }}

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div> <!-- end serach-filter -->
	</div> <!-- end panel -->

@stop