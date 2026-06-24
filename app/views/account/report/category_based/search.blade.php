@extends('account.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
        <h1 class="panel-title text-center">Category Based Report</h1>
        <br>
        <p class="text-center">{{$category->name}}</p>
      
        <p class="text-center">Date : {{$from_date}} To {{$to_date}}</p>

        <div style="width: 10%; margin: 0 auto">
            {{ Form::open(['route' => 'account.report.category.download', 'class'=>'form-inline form-type-a', 'method' => 'post']) }}
			{{ Form::hidden('category',$category_id, ['class' => 'form-control', 'required'=>'required']) }}
			{{ Form::hidden('from_date', $from_date, ['class' => 'form-control datepicker', 'placeholder' => 'Enter From Date', 'required'=>'required']) }}
            {{ Form::hidden('to_date', $to_date, ['class' => 'form-control datepicker', 'placeholder' => 'Enter To Date', 'required'=>'required']) }}
            {{ Form::submit('Download', ['class' => 'btn btn-default']) }}
            {{ Form::close() }}
        </div>
		<div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <p style="text-align:center">Income</p>
                    <table class="table table-bordered">
                        <tr>
                            <th>Sl.</th>
                            <th>COA</th>
                            <th>Amount</th>
                        </tr>
                        <?php
                            $counter=1;
                            $totalIncome=0;
                        ?>
                        @foreach ($income_sector_ids as  $sector)
                            <?php
                                $transaction=AccountTransactionLedger::where('sector_id',$sector->id)
                                            ->where('date','>=',$from_date)
                                            ->where('date','<=',$to_date)
                                            ->sum('credit');

                                $coa=AccountSector::find($sector->id);
                            ?>
                                     <tr>
                                        <td>{{ $counter++}}</td>
                                        <td rowspan="">{{$coa->name}}</td>
                                        <td>{{$transaction}} </td>
                                     </tr>

                                     <?php
                                      $totalIncome+=$transaction;
                                     ?>
                        @endforeach
                        <tr>
                            <td colspan="2">Total</td>
                            <td>{{$totalIncome}}</td>
                        </tr>
                    </table>
                </div>


                <div class="col-md-6">
                    <p style="text-align:center">Expense</p>
                    <table class="table table-bordered">
                        <tr>
                            <th>Sl.</th>
                            <th>COA</th>
                            <th>Amount</th>
                        </tr>
                        <?php
                            $counter=1;
                            $totalExpense=0;
                        ?>
                        @foreach ($expense_sector_ids as  $sector)
                            <?php
                                $transaction=AccountTransactionLedger::where('sector_id',$sector->id)
                                            ->where('date','>=',$from_date)
                                            ->where('date','<=',$to_date)
                                            ->sum('debit');

                                $coa=AccountSector::find($sector->id);
                            ?>
                                     <tr>
                                        <td>{{ $counter++}}</td>
                                        <td rowspan="">{{$coa->name}}</td>
                                        <td>{{$transaction}} </td>
                                     </tr>

                                     <?php
                                      $totalExpense+=$transaction;
                                     ?>
                        @endforeach
                        <tr>
                            <td colspan="2">Total</td>
                            <td>{{$totalExpense}}</td>
                        </tr>
                    </table>
                </div>


                


                
            </div>
            <br>
            <div class="row">
                <div class="col-md-12">
                    <table class="table">
                        <tr>
                            <td>Income</td>
                            <td align="right">{{$totalIncome}}</td>
                        </tr>
                        <tr>
                            <td>Previous deposit (+)</td>
                            <td align="right">0</td>
                        </tr>
                        <tr>
                            <td>Total</td>
                            <td align="right">{{$totalIncome+0}}</td>
                        </tr>
                        <tr>
                            <td>Expense (-)</td>
                            <td align="right">{{$totalExpense}}</td>
                        </tr>
                        <tr>
                            <td>Deposite</td>
                            <td align="right">{{($totalIncome+0)-$totalExpense}}</td>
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
