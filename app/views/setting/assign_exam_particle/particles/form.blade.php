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
	{{ Form::label('subject_id', 'Subject', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		<?php $subject_name = Subject::whereId($subject_id)->pluck('name'); ?>
		{{ Form::text('', $subject_name, ['class' => 'form-control', 'readonly' => true]) }}
		{{ Form::hidden('subject_id', $subject_id) }}

		{{ $errors->first('subject_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	

<div class='form-group'>
	{{ Form::label('xmparticle_id', 'Exam Particle', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		<table class='table table-bordered null-odd-even'>

			<tr>
				<th style='width: 10%'>ADD</th>
				<th>Name</th>
				<th>Total</th>
				<th>Pass</th>
				<th>Percentage</th>
			</tr>

			@foreach($xmparticles as $xmparticle)
				<?php
					$checked = '';

					if(isset($xmparticle->id)) :	

						// check having the exam particle in the class subject
						$has_exam_particle = ConfigExamParticle::whereClasse_id($class_id)->whereDepartment_id($department_id)->whereSubject_id($subject_id)->whereXmparticle_id($xmparticle->id)->count();									
						if($has_exam_particle > 0) :
							$checked = 'checked';
							$the_exam_particle = ConfigExamParticle::whereClasse_id($class_id)->whereDepartment_id($department_id)->whereSubject_id($subject_id)->whereXmparticle_id($xmparticle->id)->first();
						endif;
					endif;
				?>			

				@if($checked == '')
					<tr>
						<td>{{ Form::checkbox('examparticle-' . $xmparticle->id, $xmparticle->id, NULL, ['class' => 'action-type-a']) }}</td>
						<td class='align-left'>{{ $xmparticle->name }}</td>
						<td>{{ Form::text('total-' . $xmparticle->id, $xmparticle->total, ['class' => 'form-control', 'readonly' => true]) }}</td>
						<td>{{ Form::text('pass-' . $xmparticle->id, $xmparticle->pass, ['class' => 'form-control', 'readonly' => true]) }}</td>
						<td>{{ Form::text('per-' . $xmparticle->id, $xmparticle->per_centage, ['class' => 'form-control', 'readonly' => true]) }}</td>
					</tr>
				@endif	

				@if($checked == 'checked')
					<tr>
						<td>{{ Form::checkbox('examparticle-' . $xmparticle->id, $xmparticle->id, true, ['class' => 'action-type-a']) }}</td>
						<td class='align-left'>{{ $xmparticle->name }}</td>
						<td>{{ Form::text('total-' . $xmparticle->id, $the_exam_particle->total, ['class' => 'form-control']) }}</td>
						<td>{{ Form::text('pass-' . $xmparticle->id, $the_exam_particle->pass, ['class' => 'form-control']) }}</td>
						<td>{{ Form::text('per-' . $xmparticle->id, $the_exam_particle->per_centage, ['class' => 'form-control']) }}</td>
					</tr>
				@endif
			@endforeach
		</table>

		<table class='table table-bordered null-odd-even'>
			<tr>
				<th>Total</th>
				<th>Pass Mark</th>
				<th>Converted Mark</th>
			</tr>

			<tr>
				<td>{{ Form::text('total', $xmsubjects->total, ['class' => 'form-control', 'placeholder' => 'Enter total mark']) }}</td>
				<td>{{ Form::text('pass', $xmsubjects->pass, ['class' => 'form-control', 'placeholder' => 'Enter pass mark']) }}</td>
				<td>{{ Form::text('subject_convert', $xmsubjects->subject_convert, ['class' => 'form-control', 'placeholder' => 'Enter converted mark']) }}</td>
			</tr>
		</table>

	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group --> 