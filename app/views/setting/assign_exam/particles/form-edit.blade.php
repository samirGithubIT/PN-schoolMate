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
	{{ Form::label('exam', 'Exam', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10 checkbox-group'>
		@foreach($exams as $exam)
			<?php

				$checked = '';

				if(isset($exam->id)) :	

					//check having the exam in the class
					$has_exam = ClasseExam::whereClasse_id($class_id)->whereExam_id($exam->id)->count();									
					if($has_exam > 0) :
						$checked = 'checked';
					endif;	

				endif;

			?>

			@if($checked == '')
				<p>
					{{ Form::checkbox('exam-' . $exam->id, $exam->id) . ' ' . $exam->name }}
				</p>
			@endif

			@if($checked == 'checked')
				<p>
					{{ Form::checkbox('exam-' . $exam->id, $exam->id, true) . ' ' . $exam->name }}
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