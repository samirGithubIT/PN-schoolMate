<div class='form-group'>
	{{ Form::label('name', 'Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter Sector name']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> 
 
<div class='form-group'>
	{{ Form::label('category_id', 'Category', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('category_id',$category_all, NULL, ['class' => 'form-control', 'placeholder' => 'Enter Category name']) }}
		{{ $errors->first('category_id', '<i>:message</i>') }}
	</div>
</div> 

<div class='form-group'>
	{{ Form::label('type', 'Type', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('type_id',$account_sector_type_all, $sector->type_id, ['class' => 'form-control', 'placeholder' => 'Enter Type name']) }}
		{{ $errors->first('type_id', '<i>:message</i>') }}
	</div>
</div>

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Update', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->   