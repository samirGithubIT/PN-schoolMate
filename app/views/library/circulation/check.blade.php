@extends('library.layouts.default')

@section('content')
	
	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Issue-Return Book</h4>
        </div>

	    {{ Form::open(['route' => 'library.circulation.checkpost', 'method' => 'post']) }}

	    	<div class='form-group'>
	    		{{ Form::label('libraryuser_id', 'Library User Type', ['class' => 'col-sm-2 align-r']) }}

	    		<div class='col-sm-10'>
	    			{{ Form::select('libraryuser_id', $libraryuser_lists, NULL, ['class' => 'form-control']) }}
	    			{{ $errors->first('libraryuser_id', '<i>:message</i>') }}
	    		</div>
	    	</div> <!-- end form-group -->

	    	<div class='form-group'>
	    		{{ Form::label('libmember_id', 'Member Id', ['class' => 'col-sm-2 align-r']) }}

	    		<div class='col-sm-10'>
		    		{{ Form::text('libmember_id', NULL, ['class' => 'form-control', 'placeholder' => 'Enter library member id']) }}
		    		{{ $errors->first('libmember_id', '<i>:message</i>') }}
	    		</div>
	    	</div> <!-- end form-group -->

	    	<div class='form-group'>
	    		<div class='col-sm-offset-2 col-sm-10'>
	    			{{ Form::submit('Next', ['class' => 'btn btn-primary']) }}
	    		</div>
	    	</div> <!-- end form-group-->
	    {{ Form::close() }}
	</div> <!-- end pnl -->

@stop