<div class='form-group'>
	{{ Form::label('name', 'Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter Item name']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div>  


<div class='form-group'>
	{{ Form::label('base_lebel', 'Base Group', ['class' => 'col-sm-2 align-r','id' => 'base_lebel2']) }}

	<div class='col-sm-10'>
		{{ Form::select('category_id', $category_lists, NULL, ['class' => 'form-control', 'id' => 'category_id']) }}
		{{ $errors->first('category_id', '<i >:message</i>') }}
	</div>
</div>

<div class='form-group'>
	{{ Form::label('code_label', 'Code', ['class' => 'col-sm-2 align-r','id' => 'code_label']) }}

	<div class='col-sm-10'>
		{{ Form::text('code', NULL, ['class' => 'form-control','id' => 'code', 'placeholder' => 'Enter Code if any']) }}
		{{ $errors->first('code', '<i>:message</i>') }}
	</div>
</div> 


<div class='form-group'>
	{{ Form::label('tolerence_label', 'Reorder Level', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('reorder_level', NULL, ['class' => 'form-control', 'placeholder' => 'Enter Reorder Level']) }}
		{{ $errors->first('reorder_level', '<i>:message</i>') }}
	</div>
</div> 

<div class='form-group'>
	{{ Form::label('des_label', 'Description', ['class' => 'col-sm-2 align-r','id' => 'des_label']) }}

	<div class='col-sm-10'>
		{{ Form::textarea('description', NULL, ['class' => 'form-control','rows' => '2','id'=> 'description','placeholder' => 'Enter Description']) }}
		{{ $errors->first('description', '<i>:message</i>') }}
	</div>
</div> 

<div class='form-group'>
	{{ Form::label('unit_lebel', 'Unit', ['class' => 'col-sm-2 align-r','id' => 'unit_lebel']) }}

	<div class='col-sm-10'>
		{{ Form::select('unit', $unit_lists, NULL, ['class' => 'form-control', 'id' => 'unit']) }}
		{{ $errors->first('unit', '<i>:message</i>') }}
	</div>
</div>


<div class='form-group'>
	{{ Form::label('serial_label', 'Have Serial No', ['class' => 'col-sm-2 align-r','id'=>'serial_label']) }}

	<div class='col-sm-10'>
		{{ Form::radio('serial', '1') }}Yes
        {{ Form::radio('serial', '0', true) }} No
	</div>
</div>


<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->   