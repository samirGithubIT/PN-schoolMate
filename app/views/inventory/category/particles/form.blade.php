<div class='form-group'>
	{{ Form::label('name', 'Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter Category name']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> 

<div class='form-group'>
	{{ Form::label('base_lebel', 'Base Type', ['class' => 'col-sm-2 align-r','id' => 'base_lebel']) }}

	<div class='col-sm-10'>
		{{ Form::select('parent_id', $category_lists, NULL, ['class' => 'form-control', 'id' => 'parent_id']) }}
		{{ $errors->first('parent_id', '<i id="parent_msg1">:message</i>') }}
	</div>
</div>


<div class='form-group'>
	{{ Form::label('code_label', 'Code', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('code', NULL, ['class' => 'form-control', 'placeholder' => 'Enter Code']) }}
		{{ $errors->first('code', '<i>:message</i>') }}
	</div>
</div> 



<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->   