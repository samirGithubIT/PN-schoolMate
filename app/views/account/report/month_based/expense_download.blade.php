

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

        <table class="top_table" style="width: 60%; margin:0 auto">
            <tr>
                <td rowspan="2"><img src="{{$school->logo}}" width="100px"/></td>
                <td style="text-align: center">{{$school->name}}</td>
            </tr>
            <tr>
                <td style="text-align: center; font-size:20px">{{$school->address}}</td>
            </tr>
            
        </table>
        <hr>
        <h2 style="text-align:center">Month based expenditure details</h2>
       
        <p style="text-align:center">Date : {{$from_date}} To {{$to_date}}</p>

       
		<table class="main-table">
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


        

	

</body>
</html>