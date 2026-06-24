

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
   
        <h2 style="text-align:center">Category Based Report</h2>
        <p style="text-align:center">Category Name: {{$category->name}}</p>
        <p style="text-align:center">Date : {{$from_date}} To {{$to_date}}</p>

        
        <table style="border: none; width:100%">
            <tr>
                <td style="width:50%; border: none; vertical-align: top;">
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
                </td>
                <td style="width:50%; border: none;vertical-align: top;">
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
                </td>
            </tr>
        </table>

		
            <br>
            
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


        


</body>
</html>