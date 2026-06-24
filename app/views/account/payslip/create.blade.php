@extends('account.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Payslip</h4>
        </div>

	    {{ Form::open(['route' => 'account.account_payslip.store', 'method' => 'post']) }}

			@include('account.payslip.particles.form') 	    	

	    {{ Form::close() }}        

	</div> <!-- end pnl -->


	<script type="text/javascript">
	 $(document).ready(function() {
	         
            
		$('#parent_id').on('change', function() {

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
		});
		  
	
		          
		});
	</script>
		
@stop
