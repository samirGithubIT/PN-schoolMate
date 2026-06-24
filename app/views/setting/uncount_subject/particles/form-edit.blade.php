<div class='form-group'>
	{{ Form::label('class_id', 'Class', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		<?php $class_name = Classe::whereId($class_id)->pluck('name'); ?>
		{{ Form::text('', $class_name, ['class' => 'form-control', 'readonly' => true]) }}
		{{ Form::hidden('class_id', $class_id) }}

		{{ $errors->first('class_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('department_id', 'Department', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		<?php $department_name = Department::whereId($department_id)->pluck('name'); ?>
		{{ Form::text('', $department_name, ['class' => 'form-control', 'readonly' => true]) }}
		{{ Form::hidden('department_id', $department_id) }}

		{{ $errors->first('department_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	    

<div class='form-group'>
	{{ Form::label('subject', 'Subject', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10 checkbox-group'>
		@foreach($subjects as $subject)
			<?php

				$checked = '';

				if(isset($subject->id)) :	

					//check having the subject in the class, department
					$has_subject = UncountSubject::whereClasse_id($class_id)->whereDepartment_id($department_id)->whereSubject_id($subject->id)->count();									
					if($has_subject > 0) :
						$checked = 'checked';
					endif;	

				endif;

			?>

			@if($checked == '')
				<p>
					{{ Form::checkbox('subject-' . $subject->id, $subject->id) . ' ' . $subject->name }}
				</p>
			@endif

			@if($checked == 'checked')
				<p>
					{{ Form::checkbox('subject-' . $subject->id, $subject->id, true) . ' ' . $subject->name }}
				</p>				
			@endif
		@endforeach
	</div>
</div> <!-- end form-group -->	  

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group --> 