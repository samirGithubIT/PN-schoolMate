@extends('account.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
        <h1 class="panel-title text-center">Monthly Fee Report</h1>
        <br>
      
        <p class="text-center">Date : {{$from_date}} To {{$to_date}}</p>

        <div style="width: 10%; margin: 0 auto">
            {{ Form::open(['route' => 'account.report.monthlyFee.download', 'class'=>'form-inline form-type-a', 'method' => 'post']) }}
			{{ Form::hidden('class',$class,['class' => 'form-control', 'required'=>'required']) }}
			{{ Form::hidden('from_date', $from_date, ['class' => 'form-control datepicker', 'placeholder' => 'Enter From Date', 'required'=>'required']) }}
            {{ Form::hidden('to_date', $to_date, ['class' => 'form-control datepicker', 'placeholder' => 'Enter To Date', 'required'=>'required']) }}
            {{ Form::submit('Download', ['class' => 'btn btn-default']) }}
            {{ Form::close() }}
        </div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <table class="table">
                        <tr>
                            <td>SL.</td>
                            <td>Date</td>
                            <td>Academic Year</td>
                            <td>Student Name</td>
                            <td>Class</td>
                            <td>Roll</td>
                            <td>Month</td>
                            <td>Payslip Name</td>
                            <td>Amount</td>
                        </tr>
                        <?php
                         $i=1;
                         $total=0;
                         ?>
                        @foreach ($monthly_fees as $monthly_fee)
                            <tr>
                                <td>{{$i++}}</td>
                                <td>{{$monthly_fee->date}}</td>
                                <td>{{$monthly_fee->academic_year}}</td>
                                <td>{{$monthly_fee->studentName->name}}</td>
                                <td>{{$monthly_fee->className->name}}</td>
                                <td>{{$monthly_fee->roll}}</td>
                                <td>{{$month[$monthly_fee->month]}}</td>
                                <td>{{$monthly_fee->payslip->name}}</td>
                                <td>{{$monthly_fee->receive_amount}}</td>
                                <?php
                                $total+=$monthly_fee->receive_amount;
                                ?>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="8">Total</td>
                            <td>{{$total}}</td>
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
