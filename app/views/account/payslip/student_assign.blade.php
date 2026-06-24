@extends('account.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Assign Student to Payslip</h4>
        </div>

	    {{ Form::open(['route' => 'account.payslip.student.generate', 'method' => 'post']) }}
        
        {{ Form::hidden('payslip_id', $payslip->id) }}

        <table class='table table-bordered null-odd-even'>

            <tr>
                <th style='width: 13%'>
                    <i class='i-type-a'>ALL</i> <br/> <input type='checkbox' onchange='checkAll(this)' name='toggleCheck' id='toggle-check'/>
                </th>
                <th>Year</th>
                <th>Roll</th>
                <th>Name</th>		
                <th>Section</th>	
                <th>Department</th>																		
                <th>Class</th>
            </tr>

            @foreach($academic_students as $academic_student)
                <tr>
                    <td>{{ Form::checkbox('academicinfo[]', $academic_student->student_id, true, ['class' => 'action-type-a']) }}</td>							
                    <td>{{ $academic_student->academic_year }}</td>
                    <td>{{ $academic_student->roll }}</td>
                    <td style='text-align: left'>{{ $academic_student->student->name }}</td>								
                    <td>{{ Section::whereId($academic_student->section_id)->pluck('name') }}</td>								
                    <td>{{ Department::whereId($academic_student->department_id)->pluck('name') }}</td>
                    <td>{{ Classe::whereId($academic_student->classe_id)->pluck('name') }}</td>
                </tr>
            @endforeach

        </table>
        <div style="display: flex; justify-content: center; padding:10px 0px">
            <div>
                {{ Form::submit('Generate', ['class' => 'btn btn-primary']) }}
            </div>
        </div> <!-- end form-group -->

	    {{ Form::close() }}        

	</div> <!-- end pnl -->


	<script type="text/javascript">
	 $(document).ready(function() {
	         
            
		/*$('#parent_id').on('change', function() {

                    $('.loaderImage').show();
                    var parent_id = $(this).val();
                   
                      $.get('filterload/'+$(this).val(), function(response) {
		                if(response.success)
		                {
		                	
		                    $('.loaderImage').hide(); 
		                    $('#code_label').show();
                            $('#code').show(); 
                            $('#code').val(response.code_generated);
                            $("#code").prop("readonly", true);            		                
		 
		                }
		            }, 'json'); 
		});*/
		  
	
		          
		});
	</script>
		
@stop
