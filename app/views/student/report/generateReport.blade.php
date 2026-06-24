@extends('student.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		<div class="panel-heading">
            <h4 class="panel-title">Select Desired Field of Students</h4>
        </div>

	    {{ Form::open(['route' => ['student.report.generateReport'], 'method' => 'post']) }}

		<div class='form-group'>
	
			{{ Form::label('select', 'Select Field', ['class' => 'col-sm-2 align-r']) }}
			<div class='col-sm-10 checkbox-group'>
				
				<p>{{ Form::checkbox('name','Students Name').' '.'Name' }}</p>
				<p>{{ Form::checkbox('roll', 'Roll'). ' ' .'Roll' }}</p>
				<p>{{ Form::checkbox('academic_year', 'Year').' '.'Academic Year' }}</p>		
				<p>{{ Form::checkbox('class', 'Class').' '.'Class' }}</p>
				<p>{{ Form::checkbox('dept', 'Department').' '.'Department' }}</p>
				<p>{{ Form::checkbox('section', 'Section').' '.'Section' }}</p>
				<p>{{ Form::checkbox('shifts', 'Shifts').' '.'Shift' }}</p>
				<p>{{ Form::checkbox('date_of_birth', 'Date of birth').' '.'Date of birth' }}</p>
				<p>{{ Form::checkbox('religion', 'Religion').' '.'Religion' }}</p>
				<p>{{ Form::checkbox('mobile', 'Student Mobile').' '.'Mobile' }}</p>
				<p>{{ Form::checkbox('father_name', 'Father Name').' '.'Father Name' }}</p>
				<p>{{ Form::checkbox('mother_name', 'Mother Name').' '.'Mother Name' }}</p>
				<p>{{ Form::checkbox('guardian_name', 'Guardian Name').' '.'Guardian Name' }}</p>
				<p>{{ Form::checkbox('father_occupation', 'Father Occupation').' '.'Father Occupation' }}</p>
				<p>{{ Form::checkbox('mother_occupation', 'Mother Occupation').' '.'Mother Occupation' }}</p>
				<p>{{ Form::checkbox('guardian_occupation', 'Guardian Occupation').' '.'Guardian Occupation' }}</p>
				<p>{{ Form::checkbox('father_mobile', 'Father Mobile').' '.'Father Mobile' }}</p>
				<p>{{ Form::checkbox('guardian_mobile', 'Guardian Mobile').' '.'Guardian Mobile' }}</p>
				<p>{{ Form::checkbox('guardian_email', 'Guardian Email').' '.'Guardian Email' }}</p>
				<p>{{ Form::checkbox('relation', 'Relation').' '.'Relation' }}</p>
				<p>{{ Form::checkbox('guardian_income', 'guardian_income').' '.'Guardian Income' }}</p>
				<p>{{ Form::checkbox('address', 'Address').' '.'Address' }}</p>
		
			</div>

		</div> {{-- end form-group --}}

		<div class='form-group'>
			<div class='col-sm-offset-2 col-sm-10'>
				{{ Form::submit('Generate Report(exl)', ['class' => 'btn btn-primary']) }}
			</div>
		</div> {{-- end form-group --}} 

	    {{ Form::close() }}        

	</div> {{-- end pnl --}}
	
@stop