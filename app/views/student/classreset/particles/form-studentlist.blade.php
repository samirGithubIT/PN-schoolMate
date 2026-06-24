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
				<th style='width: 15%'>
					 <i class='i-type-a'>ALL</i> <br/><input type='checkbox' onchange='checkAll(this)' name='toggleCheck' id='toggle-check'/>
				</th>
				<th style='width: 15%'>Roll</th>
				<th>Name</th>
			</tr>	

			@foreach($academic_infos as $academic_info)
				<tr>
					<td>{{ Form::checkbox($academic_info->id, $academic_info->id) }}</td>				
					<td>{{ $academic_info->roll }}</td>
					<td style='text-align: left'>{{ $academic_info->student->name }}</td>
				</tr>
			@endforeach
		</table>
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Delete', ['class' => 'btn btn-danger']) }}
	</div>
</div> <!-- end form-group -->