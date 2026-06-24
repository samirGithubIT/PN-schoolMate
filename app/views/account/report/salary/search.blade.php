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

        
        <h1 class="panel-title text-center">Salary Details</h1>
        <br>
        <p class="text-center">Date : {{$from_date}} To {{$to_date}}</p>

        <div style="width: 10%; margin: 0 auto">
            {{ Form::open(['route' => 'account.report.salary.download', 'class'=>'form-inline form-type-a', 'method' => 'post']) }}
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
                            <td colspan="6">Monthly salary allowance</td>
                        </tr>
                        <tr>
                            <td>Sl.</td>
                            <td>Month</td>
                            <td>Voucher no.</td>
                            <td>Net Salary</td>
                            <td>Income tax</td>
                            <td>Total</td>
                        </tr>

                        <?php 
                            $sl=1;
                            $grandTotal=0;
                        
                        ?>
                        @foreach($period as $dt)
                        <?php 
                                $m=$dt->format("n");
                                
                                $firstDate=$dt->format("Y-m-d");
                                $lastDate=$dt->format("Y-m-t");
                                

                                $transactions=AccountTeacherSalaryMaster::select(DB::raw('SUM(total) as total, SUM(tax_amount) as tax'))                          
                                ->where('date','>=',$firstDate)
                                ->where('date','<=',$lastDate)
                                ->get();
                                ?>
                            <tr>
                                <td>{{$sl++}}</td>
                                <td>{{$dt->format("Y")}}-{{$months[$m]}}</td>
                                <td></td>
                                <td>{{$transactions[0]->total}}</td>
                                <td>{{abs($transactions[0]->tax)}}</td>
                                <td>{{$transactions[0]->total+abs($transactions[0]->tax)}}</td>
                            </tr>
                                <?php $grandTotal+=$transactions[0]->total+abs($transactions[0]->tax); ?>
                            @endforeach
                            <tr>
                                <td colspan="5">Total</td>
                                <td>{{$grandTotal}}</td>
                            </tr>
                        
                        
                    </table>
                    <br>


                    <?php
                        $festivals=FestivalGenerate::where('date','>=',$from_date)
                                ->where('date','<=',$to_date)
                                ->get(); 
                        $festival_total=0;
                        $i=1;
                    
                    ?>
                    <table class="table">
                        <tr>
                            <td colspan="5">Festival Allowance</td>
                        </tr>
                        <tr>
                            <td>Sl.</td>
                            <td>Festival Name</td>
                            <td>Vouchar No.</td>
                            <td>Bonus</td>
                            <td>Total</td>
                        </tr>

                        @foreach ($festivals as $festival)
                            <td>{{$i++}}</td>
                            <td>{{$festival->festivalName->khat_name}} | {{$festival->year}}</td>
                            <td></td>
                            <td>{{$festival->total_amount}}</td>
                            <td>{{$festival->total_amount}}</td>
                            <?php
                            $festival_total+=$festival->total_amount;
                            ?>
                        @endforeach


                    </table>
                    <br>
                    <p style="text-align:center">Total expenditure on monthly salary-allowance and festival allowance: {{$grandTotal}} + {{$festival_total}} = {{$festival_total+$grandTotal}}</p>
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
