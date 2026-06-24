@extends('account.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

        <h1 class="panel-title text-center">Audit Report</h1>
        <br>
        <p class="text-center">Date of Audit: {{$from_date}} To {{$to_date}}</p>
        <div style="width: 10%; margin: 0 auto">
            {{ Form::open(['route' => 'account.report.audit.download', 'class'=>'form-inline form-type-a', 'method' => 'post']) }}
			{{ Form::hidden('from_date', $from_date, ['class' => 'form-control datepicker', 'placeholder' => 'Enter From Date', 'required'=>'required']) }}
            {{ Form::hidden('to_date', $to_date, ['class' => 'form-control datepicker', 'placeholder' => 'Enter To Date', 'required'=>'required']) }}
            {{ Form::submit('Download', ['class' => 'btn btn-default']) }}
            {{ Form::close() }}
        </div>
        <br>
		<div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <td colspan="3">Income</td>
                        </tr>
                        @foreach ($category_ids as  $key=>$value)
                            <?php
                                $category_childs=AccountCategory::where('parent_id',$value)->get();
                        
                            ?>
                            @if(count($category_childs)>0)
                            

                                @foreach ($category_childs as $category_child) 
                                    <?php
                                    $cat_name=AccountCategory::find($category_child->id)->name;
                                    $coas=AccountSector::where('category_id',$category_child->id)->where('type_id',4)->get();
                                    $counter=0;
                                    $total=0;
                                    ?>
                                     @if(count($coas)>0)

                                        @foreach ($coas as $coa)                            
                                            <?php
                                            $coa_total=AccountTransactionLedger::where('sector_id',$coa->id)
                                            ->whereBetween('date',[$from_date,$to_date])
                                            ->sum('credit');
                                            $counter++;
                                            $total+=$coa_total;
                                            ?>
                                            <tr>
                                                @if ($counter==1)
                                                    
                                                <td rowspan="{{count($coas)+1}}">{{$cat_name}}</td>
                                                @endif
                                                <td>{{$coa->name}}</td>
                                                <td>{{$coa_total}}</td>
                                            </tr>
                                        @endforeach
                                            <tr>
                                                <td>Total</td>
                                                <td>{{$total}}</td>
                                            </tr>
                                     @endif
                                @endforeach
                           
                            @endif
                        @endforeach
                    </table>
                </div>


                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <td colspan="3">Expense</td>
                        </tr>
                        @foreach ($category_ids as  $key=>$value)
                            <?php
                                $category_childs=AccountCategory::where('parent_id',$value)->get();
                        
                            ?>
                            @if(count($category_childs)>0)
                            

                                @foreach ($category_childs as $category_child) 
                                    <?php
                                    $cat_name=AccountCategory::find($category_child->id)->name;
                                    $coas=AccountSector::where('category_id',$category_child->id)->where('type_id',3)->get();
                                    $counter=0;
                                    $total=0;
                                    ?>
                                    @if(count($coas)>0)
                                        @foreach ($coas as $coa)                            
                                            <?php
                                            $coa_total=AccountTransactionLedger::where('sector_id',$coa->id)
                                            ->whereBetween('date',[$from_date,$to_date])
                                            ->sum('debit');
                                            $counter++;
                                            $total+=$coa_total;

                                            
                                            ?>
                                            <tr>
                                                @if ($counter==1)
                                                    
                                                <td rowspan="{{count($coas)+1}}">{{$cat_name}}</td>
                                                @endif
                                                <td>{{$coa->name}}</td>
                                                <td>{{$coa_total}}</td>
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <td>Total</td>
                                            <td>{{$total}}</td>
                                        </tr>
                                    @endif


                                @endforeach
                           
                            @endif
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
