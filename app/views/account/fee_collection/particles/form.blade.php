		{{ Form::select('academic_year', $academic_years_list, NULL, ['class' => 'form-control','id'=>'academic_year','required'=>'required']) }}

		{{ Form::select('classe_id', $class_lists, NULL, ['class' => 'form-control','id'=>'payslip_class_id','required'=>'required']) }}

		{{ Form::select('department_id', $department_lists, NULL, ['class' => 'form-control','required'=>'required']) }}

		{{ Form::select('payslip_id', $payslip_lists, NULL, ['class' => 'form-control','id'=>'payslip_content','required'=>'required']) }}		

		{{ Form::text('roll', NULL, ['class' => 'form-control', 'placeholder' => 'Enter roll no','required'=>'required']) }}

		{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

