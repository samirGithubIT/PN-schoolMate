<div class='form-group'>
	
	{{ Form::label('select', 'Select Field', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10 checkbox-group'>
	
		<p>{{ Form::checkbox('name','name').' '. 'Name' }}</p>
		<p>{{ Form::checkbox('roll', 'roll') . ' ' . 'Roll'}}</p>
		<p>{{ Form::checkbox('academic_year', 'academic_year').' '.'Academic Year' }}</p>		
		<p>{{ Form::checkbox('classe_id', 'classe_id').' '.'Class' }}</p>
		<p>{{ Form::checkbox('department_id', 'department_id').' '.'Department' }}</p>
		<p>{{ Form::checkbox('section_id', 'section_id').' '.'Section' }}</p>
		<p>{{ Form::checkbox('shift_id', 'shift_id').' '.'Shift' }}</p>
		<p>{{ Form::checkbox('date_of_birth', 'date_of_birth').' '.'Date of birth' }}</p>
		<p>{{ Form::checkbox('religion', 'religion').' '.'Religion' }}</p>
		<p>{{ Form::checkbox('mobile', 'mobile').' '.'Mobile' }}</p>
		<p>{{ Form::checkbox('father_name', 'father_name').' '.'Father Name' }}</p>
		<p>{{ Form::checkbox('mother_name', 'mother_name').' '.'Mother Name' }}</p>
		<p>{{ Form::checkbox('guardian_name', 'guardian_name').' '.'Guardian Name' }}</p>
		<p>{{ Form::checkbox('father_occupation', 'father_occupation').' '.'Father Occupation' }}</p>
		<p>{{ Form::checkbox('mother_occupation', 'mother_occupation').' '.'Mother Occupation' }}</p>
		<p>{{ Form::checkbox('guardian_occupation', 'guardian_occupation').' '.'Guardian Occupation' }}</p>
		<p>{{ Form::checkbox('father_mobile', 'father_mobile').' '.'Father Mobile' }}</p>
		<p>{{ Form::checkbox('guardian_mobile', 'guardian_mobile').' '.'Guardian Mobile' }}</p>
		<p>{{ Form::checkbox('guardian_email', 'guardian_email').' '.'Guardian Email' }}</p>
		<p>{{ Form::checkbox('relation', 'relation').' '.'Relation' }}</p>
		
	</div>
</div> <!-- end form-group -->	  

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{-- <p><a href="{{ URL::route('student.report.generateReport') }}" class='btn btn-primary'><i class='fa fa-download'></i>Generate Report(exl)</a></p> --}}
		{{ Form::submit('Generate Report(exl)', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group --> 

