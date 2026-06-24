
<div class='form-group'>
	{{ Form::label('csv_file', 'CSV File', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::file('csv_file', NULL, ['class' => 'form-control']) }}
		{{ $errors->first('csv_file', '<i>:message</i>') }}
	</div>
	<div class='col-sm-offset-2 col-sm-10'>
		<p class='para-type-a'>
			CSV File Format Example: 
			<a href="{{ URL::route('inventory.csv.default') }}">Default Format</a>
		
		</p>
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->