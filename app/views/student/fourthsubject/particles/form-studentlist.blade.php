{{ Form::hidden('academic_year', $academic_year) }}
{{ Form::hidden('classe_id', $class->id) }}
{{ Form::hidden('department_id', $department->id) }}
{{ Form::hidden('section_id', $section->id) }}

<div class='form-group'>
	{{ Form::label('studentlist', 'Student List', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		<table class='table table-bordered input-mark'>
			<caption>
				Academic Year <span>{{ $academic_year }}</span> 
				Class <span>{{ $class->name }}</span> 
				Department <span>{{ $department->name }}</span> 
				Section <span>{{ $section->name }}</span> 
			</caption>	

			<tr>
				<th>Roll</th>
				<th>Name</th>
				<th>Fourth Subject</th>
			</tr>	

			@foreach($academic_infos as $academic_info)
				<?php
					$fourth_subject_id = FourthSubject::whereAcademicinfo_id($academic_info->id)->pluck('subject_id');
					if(!isset($fourth_subject_id)) :
						$fourth_subject_id = NULL;
					endif;	
				?>
				<tr>
					<td style='width: 10%'>{{ $academic_info->roll }}</td>
					<td style='text-align: left; width: 40%'>{{ $academic_info->student->name }}</td>
					<td>{{ Form::select($academic_info->id, $optional_subject_lists, $fourth_subject_id, ['class' => 'form-control']) }}</td>
				</tr>
			@endforeach
		</table>
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->