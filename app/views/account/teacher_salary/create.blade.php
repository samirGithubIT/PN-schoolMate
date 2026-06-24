@extends('account.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Teacher Salary Search Form</h4>
        </div>

		<div class='search-filter'>
			{{ Form::open(['route' => 'account.account_teacher_salary.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}

				@include('account.teacher_salary.particles.form') 	    	

			{{ Form::close() }}
		</div>        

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
