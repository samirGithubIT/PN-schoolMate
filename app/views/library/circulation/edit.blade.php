@extends('library.layouts.default')

@section('content')
	
	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Edit Circulation</h4>
    </div>

	    {{ Form::open(['route' => ['library.circulation.update', $libcirculation->id], 'method' => 'put']) }}

	    	<div class='form-group'>
	    		{{ Form::label('libmember_id', 'Library Member Id', ['class' => 'col-sm-2 align-r']) }}

	    		<div class='col-sm-10'>
	    			{{ Form::text('libmember_id', $libcirculation->libmember_id, ['class' => 'form-control', 'readonly' => true]) }}
	    			{{ $errors->first('libmember_id', '<i>:message</i>') }}
	    		</div>
	    	</div> <!-- end form-group -->

	    	<div class='form-group'>
	    		{{ Form::label('accession_no', 'Accession No', ['class' => 'col-sm-2 align-r']) }}

	    		<div class='col-sm-10'>
	    			{{ Form::text('accession_no', $libcirculation->maccession->accession_no, ['class' => 'form-control']) }}
	    			{{ $errors->first('accession_no', '<i>:message</i>') }}
	    		</div>
	    	</div> <!-- end form-group -->

	    	<div class='form-group'>
	    		{{ Form::label('issue_date', 'Issue Date', ['class' => 'col-sm-2 align-r']) }}

	    		<div class='col-sm-10'>
	    			{{ Form::text('issue_date', $libcirculation->issue_date, ['class' => 'datepicker form-control', 'id' => 'issuedate']) }}
	    			{{ $errors->first('issue_date', '<i>:message</i>') }}
	    		</div>
	    	</div> <!-- end form-group -->

	    	{{ Form::hidden('issued_days', $issued_days, ['id' => 'issued_days']) }}

	    	<div class='form-group'>
	    		{{ Form::label('return_date', 'Return Date', ['class' => 'col-sm-2 align-r']) }}

	    		<div class='col-sm-10'>
	    			{{ Form::text('return_date', $libcirculation->return_date, ['class' => 'form-control', 'readonly' => true, 'id' => 'returndate']) }}
	    			{{ $errors->first('return_date', '<i>:message</i>') }}
	    		</div>
	    	</div> <!-- end form-group -->

	    	<div class='form-group'>
	    		{{ Form::label('status', 'Status', ['class' => 'col-sm-2 align-r']) }}

	    		<div class='col-sm-10'>
	    			{{ Form::select('status', $status_lists, $libcirculation->status, ['class' => 'form-control']) }}
	    			{{ $errors->first('status', '<i>:message</i>') }}
	    		</div>
	    	</div> <!-- end form-group -->

	    	{{ Form::hidden('id', $libcirculation->id) }}

	    	<div class='form-group'>
	    		<div class='col-sm-offset-2 col-sm-10'>
	    			{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	    		</div>
	    	</div>

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop