@extends('account.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
        <?php
            $start    = new DateTime($from_date);
            $start->modify('first day of this month');
            $end      = new DateTime($to_date);
            $end->modify('first day of next month');
            $interval = DateInterval::createFromDateString('1 month');
            $period   = new DatePeriod($start, $interval, $end);

            $cspan = 0;
            foreach($period as $dt) {
                $cspan++;
            }
                
        ?>

        
        <h1 class="panel-title text-center">Month based expenditure details</h1>
        <br>
        <p class="text-center">Date : {{$from_date}} To {{$to_date}}</p>

        <div style="width: 10%; margin: 0 auto">
            {{ Form::open(['route' => 'account.report.month.expense.download', 'class'=>'form-inline form-type-a', 'method' => 'post']) }}
			{{ Form::hidden('coa',$coa, ['class' => 'form-control', 'required'=>'required']) }}
			{{ Form::hidden('from_date', $from_date, ['class' => 'form-control datepicker', 'placeholder' => 'Enter From Date', 'required'=>'required']) }}
            {{ Form::hidden('to_date', $to_date, ['class' => 'form-control datepicker', 'placeholder' => 'Enter To Date', 'required'=>'required']) }}
            {{ Form::submit('Download', ['class' => 'btn btn-default']) }}
            {{ Form::close() }}
        </div>
		<div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <tr>
                            <td rowspan="2">SL</td>
                            <td rowspan="2">COA</td>
                            <td colspan="{{$cspan}}">Month</td>
                            <td rowspan="2">Total</td>
                        </tr>

                        <tr>
                            
                            @foreach($period as $dt)
                                <?php 
                                $m=$dt->format("n"); 
                                
                                ?>
                                <td>{{$dt->format("Y")}}-{{$months[$m]}}</td>
                            @endforeach
                        </tr>
                        <?php $sl=1; ?>
                        @foreach ($sector_ids as  $sector)
                            <?php
                                $sectorTotal=0;
                                

                                
                                $coa=AccountSector::find($sector->id);

                                $start    = new DateTime($from_date);
                                $start->modify('first day of this month');
                                $end      = new DateTime($to_date);
                                $end->modify('first day of next month');
                                $interval = DateInterval::createFromDateString('1 month');
                                $period   = new DatePeriod($start, $interval, $end);                                
                            ?>

                            <tr>
                            <td>{{$sl++}}</td>
                            <td rowspan="">{{$coa->name}}</td>
                            @foreach($period as $dt)
                                <?php
                                    $firstDate=$dt->format("Y-m-d");
                                    $lastDate=$dt->format("Y-m-t");
                                    $transactions_total=AccountTransactionLedger::where('sector_id',$sector->id)
                                    ->where('date','>=',$firstDate)
                                    ->where('date','<=',$lastDate)
                                    ->sum('debit');

                                    $sectorTotal+=$transactions_total;
                                
                                ?>

                                <td>{{$transactions_total}}</td>
                            @endforeach
                                <td>{{$sectorTotal}}</td>
                            
                            
                            
                            </tr>
                        @endforeach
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
