<div class='form-group'>
	{{ Form::label('libraryuser_id', 'Library User Type', ['class' => 'col-sm-4 align-r']) }}

	<div class='col-sm-8'>
		<?php $libraryuser_id = isset($libraryuser_id) ? $libraryuser_id : NULL; ?>
		{{ Form::select('libraryuser_id', $libraryuser_lists, $libraryuser_id, ['class' => 'form-control','disabled' => true]) }}
		{{ $errors->first('libraryuser_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('libmember_id', 'Member Id', ['class' => 'col-sm-4 align-r']) }}

	<div class='col-sm-8'>
		<?php $libmember_id = isset($libmember_id) ? $libmember_id : NULL; ?>			    		
		{{ Form::text('libmember_id', $libmember_id, ['class' => 'form-control', 'placeholder' => 'Enter library member id', 'readonly' => true]) }}
		{{ $errors->first('libmember_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('accession_no', 'Accession No', ['class' => 'col-sm-4 align-r']) }}

	<div class='col-sm-8'>
		{{ Form::text('accession_no', NULL, ['class' => 'form-control', 'placeholder' => 'Enter accession no']) }}
		{{ $errors->first('accession_no', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	    

<div class='form-group'>
	{{ Form::label('issued_days', 'Issued For (days)', ['class' => 'col-sm-4 align-r']) }}

	<div class='col-sm-8'>
		<?php $issued_days = isset($circulation->issued_days) ? $circulation->issued_days : NULL; ?>
		{{ Form::text('issued_days', $issued_days, ['class' => 'form-control', 'readonly' => true]) }}
		{{ $errors->first('issued_days', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	 

<div class='form-group'>
	{{ Form::label('overdue_amount', 'Fine/day(tk)', ['class' => 'col-sm-4 align-r']) }}

	<div class='col-sm-8'>
		<?php $overdue_amount = isset($circulation->overdue_amount) ? $circulation->overdue_amount : NULL; ?>			    		
		{{ Form::text('overdue_amount', $overdue_amount, ['class' => 'form-control', 'readonly' => true]) }}
		{{ $errors->first('overdue_amount', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->		    	


<div class='form-group'>
	<div class='col-sm-offset-4 col-sm-8'>
		{{ Form::submit('Issue Book', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group-->