<html>
    <head>
    <meta http-equiv="Content-Type" content="text/html;"/>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <title>Salary details PDF</title>
        <?php $url = asset('fonts/SolaimanLipi.ttf') ?>
        <style>

           /* @font-face {
                font-family: 'myfonts';
                src: url('/fonts/SolaimanLipi.ttf') format('truetype');
            

            }*/
      
            table{
                border-collapse: collapse;
                font-size:12px;
            }
            table th,td{
                padding:5px;
            }
            table, th, td
            {
                border: 1px solid;
            }

            
            /* @font-face {
                font-family: "kalpurush";
                font-style: normal;
                font-weight: normal;
                src: url('/fonts/SolaimanLipi.ttf') format('truetype');
            }*/
        
        </style>
    </head>
    <body>
        <?php
            $school = School::find(Session::get('school_id'));
        ?>
        <table style="border:0px; width:50%; margin:0 auto">
            <tbody>
                <tr>
                    <td rowspan="2" style="border:0;">
                        <img src="{{$school->logo}}" width="100px"  height="auto" />
                    </td>
                    <td style="border:0; font-size:24px;text-align:center">{{$school->name}}</td>
                </tr>
                
                <tr>
                    <td style="border:0; font-size:20px;text-align:center">{{$school->address}}</td>
                </tr>
            </tbody>
        </table>
        <hr>
       <h3 style="text-align:center">Details of {{$salary_generate->month}}, {{$salary_generate->year}} Salaries and allowances of regular teachers and ‍employees</h3>
        <table>
            <thead>
                <tr>
                    <th>SL.</th>
                    <th>Name</th>
                    <th>Designation</th>
                    @foreach ($all_sectors_additions as $all_sector_addition )
                        {{--  @if($all_sector_addition->id==2)
                            <th colspan="2">{{$all_sector_addition->khat_name}}</th>
                        @else 
                            <th>{{$all_sector_addition->khat_name}}</th>
                        @endif  --}}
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
                $addition_total=0;
                ?>
            <tbody>
                @foreach ($salary_generate_details as $salary_generate_detail)
                <tr>
                    <td>{{$i++}}</td>
                    <td>{{$salary_generate_detail->empName->full_name}}</td>
                    <td>{{$salary_generate_detail->empName->designationName->name}}</td>
                    <?php
                        //total amount khat wise
                        /*$result = DB::table('salary_generate_details')
                        ->select([
                                DB::raw("SUM(times_loaded) as total_times_loaded"),
                                DB::raw("SUM(litres) as total_liters"),
                            ])
                        ->groupBy('hrm_payroll_khat_id')
                        ->where('salary_generate_id', $salary_generate->id)
                        ->get();*/
                        //total amount khat wise end
                        $salary_detail_additions=SalaryGenerateDetail::where('emp_id',$salary_generate_detail->emp_id)->where('salary_generate_id',$salary_generate->id)->where('type','addition')->get();
                        $total_addition=SalaryGenerateDetail::where('emp_id',$salary_generate_detail->emp_id)->where('salary_generate_id',$salary_generate->id)->where('type','addition')->sum('amount');
                        foreach($salary_detail_additions as $salary_detail_addition){
                            /*if($salary_detail_addition->hrm_payroll_khat_id==2){

                           echo '<td>'.HRMHouseRent::where('emp_id',$salary_generate_detail->emp_id)->first()->house_rent_percent.'%'.'</td>';
                           echo '<td>'.abs($salary_detail_addition->amount).'</td>';
                            }
                            else{

                           echo '<td>'.abs($salary_detail_addition->amount).'</td>';
                            }*/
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
                           $addition_total+=$total_addition;
                    ?>
                    <td>{{$total_addition-abs($total_deduction)}}</td>
                    <td>{{$total_addition-abs($total_deduction)}}</td>
                    <td></td>
                </tr>
                
                @endforeach
                <tr>
                    <td colspan="3" style="text-align:center">Total</td>
                    <?php
                        $all_khats=SalaryGenerateDetail::groupBy('hrm_payroll_khat_id')->where('salary_generate_id',$salary_generate->id)->where('type','addition')->get();
                       // var_dump($all_khats);
                        foreach($all_khats as $all_khat){
                        $khat_total=SalaryGenerateDetail::where('salary_generate_id',$salary_generate->id)->where('hrm_payroll_khat_id',$all_khat->hrm_payroll_khat_id)->sum('amount');    
                            echo "<td>".$khat_total."</td>";
                        }
                    ?>
                    
                    <td>{{$addition_total}}</td>
                    <?php
                        $all_deduction_khats=SalaryGenerateDetail::groupBy('hrm_payroll_khat_id')->where('salary_generate_id',$salary_generate->id)->where('type','deduction')->get();
                       // var_dump($all_khats);
                        foreach($all_deduction_khats as $all_deduction_khat){
                        $deduction_khat_total=SalaryGenerateDetail::where('salary_generate_id',$salary_generate->id)->where('hrm_payroll_khat_id',$all_deduction_khat->hrm_payroll_khat_id)->sum('amount');    
                            echo "<td>".abs($deduction_khat_total)."</td>";
                        }
                    ?>
                    <td>{{$total_deserved}}</td>
                    <td>{{$total_deserved}}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
        <br><br><br>
        <table style="border:0px; width:30%; float:right;margin-left:auto">
            <tbody>
                
                <tr>
                    <td style="border:0; font-size:16px;text-align:center">Headmaster</td>
                </tr>
                <tr>
                    <td style="border:0; font-size:16px;text-align:center">{{$school->name}}</td>
                </tr>
            </tbody>
        </table>


    </body>
</html>