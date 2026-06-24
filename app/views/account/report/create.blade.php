@extends('account.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Create Account Report</h4>
        </div>

        <div class="search-filter">
            {{ Form::open(['route' => 'account.account_report.store', 'class'=>'form-inline form-type-a', 'method' => 'post']) }}
            {{ Form::select('coa', $sector_lists, NULL, ['class' => 'form-control']) }}
            {{ Form::text('from_date', NULL, ['class' => 'form-control datepicker', 'placeholder' => 'Enter From Date']) }}
            {{ Form::text('to_date', NULL, ['class' => 'form-control datepicker', 'placeholder' => 'Enter To Date']) }}
            {{ Form::submit('Search', ['class' => 'btn btn-default']) }}
            {{ Form::close() }}        
        </div>
        <hr>

        <div class="download">
            {{ Form::open(['route' => 'account.account_report.store', 'class'=>'form-inline form-type-a', 'method' => 'post']) }}
            
            {{ Form::hidden('coa', $coa, ['class' => 'form-control']) }}
    
            {{ Form::hidden('from_date', $from_date, ['class' => 'form-control datepicker', 'placeholder' => 'Enter From Date']) }}
            
            {{ Form::hidden('to_date', $to_date, ['class' => 'form-control datepicker', 'placeholder' => 'Enter To Date']) }}
    
            {{ Form::submit('Download', ['class' => 'btn btn-default pull-right']) }}
    
            {{ Form::close() }}  
        </div>  

        <div class="search-result">
            <table class='table table-bordered'>
                <tr>
                    <th>SL</th>
                    <th>Date</th>
                    <th>COA</th>
                    <th>Particulars</th>
                    <th>debit(withdrawal )</th>
                    <th>credit(deposite)</th></th>
                </tr>
                <?php
                $i=1;
                $debit=0;	
                $credit=0;	
                ?>
                @foreach($results as $result)
                    <tr>
                        <td>{{$i++}}</td>
                        <td>{{$result->date}}</td>
                        <td>{{ isset($result->coa->name)?$result->coa->name:''}}</td>
                        {{-- <td></td> --}}
                        <td>{{ $result->particulars}}</td>
                        <td>{{ $result->debit}}</td>
                        <td>{{ $result->credit}}</td>
                        <?php
                        $debit+=$result->debit;
                        $credit+=$result->credit;
                        ?>
                    </tr>
                @endforeach

                <tr>

                    <td colspan="4">Total</td>
                    <td>{{$debit}}</td>
                    <td>{{$credit}}</td>
                </tr>
            </table>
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
