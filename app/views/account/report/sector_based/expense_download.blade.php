

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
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

    body{
        font-family: 'FreeSerif',sans-serif; font-size:18px;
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
                <h3 style="text-align: center">Sector based expenditure details</h3>
                <p style="text-align: center">Date : {{$from_date}} To {{$to_date}}</p>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered" style="width:100%">
                                <tr>
                                    <td style="width: 30%">COA</td>
                                    <td>Date</td>
                                    <td>Particulars</td>
                                    <td>Amount</td>
                                </tr>
                                @foreach ($sector_ids as  $sector)
                                    <?php
                                        $transactions=AccountTransactionLedger::where('sector_id',$sector->id)
                                                    ->where('date','>=',$from_date)
                                                    ->where('date','<=',$to_date)
                                                    ->get();
                                        $coa=AccountSector::find($sector->id);
                                        $counter=1;
                                        $total=0;
        
                                        static $gandTotal=0;
        
                                        if(count($transactions)<1){
                                            continue;
                                        }
                                
                                    ?>
                                
                                    
        
                                        @foreach ($transactions as $transaction) 
                                            
                                             <tr>
                                                @if($counter==1)
                                                <td rowspan="{{count($transactions)+1}}">{{$coa->name}}</td>
                                                @endif
                                                <td>{{$transaction->date}}</td>
                                                <td>{{$transaction->particulars}} </td>
                                                <td>{{$transaction->debit}} </td>
                                             </tr>
                                             <?php
                                              $counter++;
                                              $total+=$transaction->debit;
                                              $gandTotal+=$transaction->debit;
                                             ?>
                                        @endforeach
                                            <tr>
                                                <td colspan="2">Total</td>
                                                <td>{{$total}}</td>
                                            </tr>
                                   
                                    
                                @endforeach
                                <tr>
                                    <td colspan="3">Grand Total</td>
                                    <td>{{$gandTotal}}</td>
                                </tr>
                            </table>
                        </div>
        
        
                        
                    </div>
                </div>
        
        
                
        
            </div> <!-- end pnl -->
    
    
            
    
    
    </body>
    </html>