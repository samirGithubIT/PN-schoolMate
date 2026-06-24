@extends('account.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

        <h1 class="panel-title text-center">Sector based expenditure details</h1>
        <br>
        <p class="text-center">Date : {{$from_date}} To {{$to_date}}</p>
        <div style="width: 10%; margin: 0 auto">
            {{ Form::open(['route' => 'account.report.sector.expense.download', 'class'=>'form-inline form-type-a', 'method' => 'post']) }}
            {{ Form::hidden('coa',$coa, ['class' => 'form-control', 'required'=>'required']) }}
            {{ Form::hidden('from_date', $from_date, ['class' => 'form-control datepicker', 'placeholder' => 'Enter From Date', 'required'=>'required']) }}
            {{ Form::hidden('to_date', $to_date, ['class' => 'form-control datepicker', 'placeholder' => 'Enter To Date', 'required'=>'required']) }}
            {{ Form::submit('Download', ['class' => 'btn btn-default']) }}
            {{ Form::close() }}
        </div>
        <br>
		<div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <tr>
                            <th>COA</th>
                            <th>Date</th>
                            <th>Particulars</th>
                            <th>Amount</th>
                        </tr>
                        @foreach ($sector_ids as  $sector)
                            <?php
                                $transactions=AccountTransactionLedger::where('sector_id',$sector->id)
                                            ->where('date','>=',$from_date)
                                            ->where('date','<=',$to_date)
                                            ->get();
                                $coa=AccountSector::find($sector->id);
                                $counter=1;
                                $total=0;

                                static $gandTotal=0;

                                if(count($transactions)<1){
                                    continue;
                                }
                        
                            ?>
                        
                            

                                @foreach ($transactions as $transaction) 
                                    
                                     <tr>
                                        @if($counter==1)
                                        <td rowspan="{{count($transactions)+1}}">{{$coa->name}}</td>
                                        @endif
                                        <td>{{$transaction->date}}</td>
                                        <td>{{$transaction->particulars}} </td>
                                        <td>{{$transaction->debit}} </td>
                                     </tr>
                                     <?php
                                      $counter++;
                                      $total+=$transaction->debit;
                                      $gandTotal+=$transaction->debit;
                                     ?>
                                @endforeach
                                    <tr>
                                        <td colspan="2">Total</td>
                                        <td>{{$total}}</td>
                                    </tr>
                           
                            
                        @endforeach
                        <tr>
                            <td colspan="3">Grand Total</td>
                            <td>{{$gandTotal}}</td>
                        </tr>
                    </table>
                </div>


                
            </div>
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
