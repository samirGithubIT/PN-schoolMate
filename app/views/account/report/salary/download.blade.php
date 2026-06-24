

<html>
<head>
<title>Meritlist</title>

<style>

body {font-size-adjust:none;}
table{
border-collapse:collapse;
width:100%;


}
table,td{
    border:1px solid;
    text-align:center;
    
}
.main-table tr td{
    font-size: 30px !important;
}
td{
    padding:5px;
}

.top_table{
    border: none;
}
.top_table tr td{
    border: none;
    text-align: left;
    padding: 2px;
    font-size: 30px !important;
}


</style>
</head>

<body>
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
        <table class="top_table" style="width: 90%; margin:0 auto">
            <tr>
                <td rowspan="2"><img src="{{$school->logo}}" width="80px"/></td>
                <td style="text-align: center">{{$school->name}}</td>
            </tr>
            <tr>
                <td style="text-align: center; font-size:20px">{{$school->address}}</td>
            </tr>
            
        </table>
        <hr>
        
        <h3 style="text-align: center">Salary Details</h3>
        <p style="text-align: center">Date : {{$from_date}} To {{$to_date}}</p>

        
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
                            <tr>
                                <td>{{$i++}}</td>
                                <td>{{$festival->festivalName->khat_name}} | {{$festival->year}}</td>
                                <td></td>
                                <td>{{$festival->total_amount}}</td>
                                <td>{{$festival->total_amount}}</td>
                            </tr>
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


        


</body>
</html>