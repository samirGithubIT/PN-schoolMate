<div class='form-group'>
	{{ Form::label('phonebookcategory_id', 'Category', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('phonebookcategory_id', $phonebook_category_lists, NULL, ['class' => 'form-control']) }}
		{{ $errors->first('phonebookcategory_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('contact_name', 'Contact Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('contact_name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter contact name']) }}
		{{ $errors->first('contact_name', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('mobile_no', 'Mobile No', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('mobile_no', NULL, ['class' => 'form-control', 'placeholder' => 'Enter mobile no']) }}
		{{ $errors->first('mobile_no', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

@if(isset($phonebook->id))
	{{ Form::hidden('id', $phonebook->id) }}
@endif

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->