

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
   
        <div class='pnl pnl-white'>
            <h3 style="text-align: center">Monthly Fee Report</h3>
          
            <p style="text-align: center">Date : {{$from_date}} To {{$to_date}}</p>
    
            
    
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


        


</body>
</html>