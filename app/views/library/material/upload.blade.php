@extends('library.layouts.default')

@section('content')
	
	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Upload Material From CSV</h4>
    </div>

	    {{ Form::open(['route' => 'library.material.postupload', 'method' => 'post', 'files' => true]) }}

	    	<div class='form-group'>
    			{{ Form::label('material_csv', 'Material CSV Path', ['class' => 'col-sm-2 align-r']) }}
	    		<div class='col-sm-10'>
	    			{{ Form::file('material_csv', NULL, ['class' => 'form-control']) }}
	    			{{ $errors->first('material_csv', '<i>:message</i>') }}
	    		</div>
	    		<div class='col-sm-10 col-sm-offset-2'>
						<p class='para-type-a'>CSV File Format Example: <a href="{{ URL::route('library.material.csv') }}">Download CSV Format</a></p>
					</div>
	    	</div> <!-- end form-group -->

	    	<div class='col-sm-offset-2 col-sm-10'>
	    		{{ Form::submit('Upload', ['class' => 'btn btn-primary']) }}
	    	</div>

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop