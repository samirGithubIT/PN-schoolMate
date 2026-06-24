<div class='form-group'>
	{{ Form::label('name', 'Class Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter class name']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('department', 'Department', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10 checkbox-group'>
		@foreach($departments as $department)
			<?php

				$checked = '';

				if(isset($department->id)) :	

					//check having the department in the class
					$has_department = ClasseDepartment::whereClasse_id($class->id)->whereDepartment_id($department->id)->count();									
					if($has_department > 0) :
						$checked = 'checked';
					endif;	

				endif;

			?>

			@if($checked == '')
				<p>
					{{ Form::checkbox('department-' . $department->id, $department->id) . ' ' . $department->name }}
				</p>
			@endif

			@if($checked == 'checked')
				<p>
					{{ Form::checkbox('department-' . $department->id, $department->id, true) . ' ' . $department->name }}
				</p>				
			@endif
		@endforeach
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('has_optional_subject', 'Has fourth subject in the class?', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10 checkbox-group'>
		<p>
			{{ Form::radio('has_optional_subject', 1) }} Yes
		</p>

		<p>
			{{ Form::radio('has_optional_subject', 0) }} No
		</p>
	</div>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ $errors->first('has_optional_subject', '<i>:message</i>') }}
	</div>
</div>

<div class='form-group'>
	{{ Form::label('meritlist', 'Merit List', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10 checkbox-group'>
		<p>
			{{ Form::radio('meritlist', 1) }} Mark Based
		</p>

		<p>
			{{ Form::radio('meritlist', 2) }} GPA Based
		</p>
	</div>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ $errors->first('meritlist', '<i>:message</i>') }}
	</div>
</div>

@if(isset($class->id))
	{{ Form::hidden('id', $class->id) }}
@endif

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->   