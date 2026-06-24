<div class='form-group'>
	{{ Form::label('name', 'Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter Category name']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>

</div> 
<div class='form-group'>
	{{ Form::label('parent_id', 'Parent Category', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('parent_id', $category_all,null, ['class' => 'form-control', 'placeholder' => 'Enter Category name']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>

</div> 





<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->   