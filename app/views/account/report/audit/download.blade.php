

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

            <h3 style="text-align: center">Audit Report</h3>
            <p style="text-align: center">Date of Audit: {{$from_date}} To {{$to_date}}</p>
            
            <table style="border:none; width:100%">
                <tr>
                    <td style="width: 50%; border:0; vertical-align:top">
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
                    </td>
                    <td style="width: 50%; border:0; vertical-align:top">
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
                    </td>
                </tr>
            </table>


            
    
    
            
    
        </div> <!-- end pnl -->


        


</body>
</html>