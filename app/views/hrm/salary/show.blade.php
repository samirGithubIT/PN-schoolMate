@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Salary Show</h4>
        </div>

        <div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				Month: <b>{{$salary_generate->month}}</b><br />
				Year: <b>{{$salary_generate->year}}</b><br/>
				Salary Generation Date: <b>{{$salary_generate->date}}</b>
			</div>
        </div>
		<br/>
		<table class="table" style="font-size:12px">
            <thead>
                <tr>
                    <th>SL.</th>
                    <th>Name</th>
                    <th>Designation</th>
                    @foreach ($all_sectors_additions as $all_sector_addition )
                    <th>{{$all_sector_addition->khat_name}}</th>
                    @endforeach
                    <th>Total</th>
                    @foreach ($all_sectors_deductions as $all_sector_deduction )
                    <th>{{$all_sector_deduction->khat_name}}</th>
                    @endforeach
                    <th>Total deserved</th>
                    <th>Deposit</th>
                    <th>Comments</th>
                </tr>
            </thead>
                <?php 
                $i=1;
                //$total=0;
                $total_deserved=0;
                ?>
            <tbody>
                @foreach ($salary_generate_details as $salary_generate_detail)
                <tr>
                    <td>{{$i++}}</td>
                    <td>{{$salary_generate_detail->empName->full_name}}</td>
                    <td>{{$salary_generate_detail->empName->designationName->name}}</td>
                    <?php
                        $salary_detail_additions=SalaryGenerateDetail::where('emp_id',$salary_generate_detail->emp_id)->where('salary_generate_id',$salary_generate->id)->where('type','addition')->get();
                        $total_addition=SalaryGenerateDetail::where('emp_id',$salary_generate_detail->emp_id)->where('salary_generate_id',$salary_generate->id)->where('type','addition')->sum('amount');
                        foreach($salary_detail_additions as $salary_detail_addition){
                           echo '<td>'.abs($salary_detail_addition->amount).'</td>';
                        }
                    ?>
                    <td>{{$total_addition}}</td>
                    <?php
                        $salary_detail_deductions=SalaryGenerateDetail::where('emp_id',$salary_generate_detail->emp_id)->where('salary_generate_id',$salary_generate->id)->where('type','deduction')->get();
                        $total_deduction=SalaryGenerateDetail::where('emp_id',$salary_generate_detail->emp_id)->where('salary_generate_id',$salary_generate->id)->where('type','deduction')->sum('amount');
                        foreach($salary_detail_deductions as $salary_detail_deduction){
                           echo '<td>'.abs($salary_detail_deduction->amount).'</td>';

                        }
                           $total_deserved+=$total_addition-abs($total_deduction);
                    ?>
                    <td>{{$total_addition-abs($total_deduction)}}</td>
                    <td>{{$total_addition-abs($total_deduction)}}</td>
                    <td></td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="13">Total</td>
                    <td>{{$total_deserved}}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
		
	</div> <!-- end pnl -->

@stop