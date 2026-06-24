@extends('account.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title text-center">Create Sector Based Expense Report</h4>
        </div>

        <div class="search-filter">
            {{ Form::open(['route' => 'account.report.sector.expense.search', 'class'=>'form-inline form-type-a', 'method' => 'post']) }}
            
			{{ Form::select('coa',$coas, NULL, ['class' => 'form-control', 'required'=>'required']) }}
			{{ Form::text('from_date', NULL, ['class' => 'form-control datepicker', 'placeholder' => 'Enter From Date', 'required'=>'required']) }}
            {{ Form::text('to_date', NULL, ['class' => 'form-control datepicker', 'placeholder' => 'Enter To Date', 'required'=>'required']) }}
            {{ Form::submit('Search', ['class' => 'btn btn-default']) }}
            {{ Form::close() }}     
        </div>

	</div> <!-- end pnl -->

	    {{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{-- {{ HTML::script('js/bootstrap-datepicker.min.js') }} --}}
		{{ HTML::script('js/app.js') }}	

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
