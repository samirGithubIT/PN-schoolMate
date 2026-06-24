<div class='form-group'>
	{{ Form::label('academic_year', 'Academic Year', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('', $academic_year, ['class' => 'form-control', 'readonly' => true]) }}
		{{ Form::hidden('academic_year', $academic_year) }}

		{{ $errors->first('academic_year', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('classe_id', 'Class', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		<?php $class_name = Classe::whereId($classe_id)->pluck('name'); ?>
		{{ Form::text('', $class_name, ['class' => 'form-control', 'readonly' => true]) }}
		{{ Form::hidden('classe_id', $classe_id) }}

		{{ $errors->first('classe_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('exam_id', 'Exam', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		<?php 
			if($exam_id == 0) :
				$exam_name = 'All Exams';
			else :	
				$exam_name = Exam::whereId($exam_id)->pluck('name'); 
			endif;
		?>
		{{ Form::text('', $exam_name, ['class' => 'form-control', 'readonly' => true]) }}
		{{ Form::hidden('exam_id', $exam_id) }}

		{{ $errors->first('exam_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	

<div class='form-group'>
	{{ Form::label('publish_date', 'Publish Date', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('publish_date', $publish_date, ['class' => 'form-control datepicker']) }}
		{{ $errors->first('publish_date', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('close_date', 'Close Date', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('close_date', $close_date, ['class' => 'form-control datepicker']) }}
		{{ $errors->first('close_date', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->			

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Publish', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group --> 