<!DOCTYPE html>
<html>
<?php   
	$details=Inventory::whereItem_id($id)->get();
	$item=Item::find($id);
?>
<head>

	<title></title>		
	<style type="text/css">
		body {
			font-family: 'FreeSerif',sans-serif;
		}
		table, th, td {
		    border: 1px solid black;
		    border-collapse: collapse;
		    text-align: center;

		}		
	</style>		
		
</head>
<body>
	<table width="100%" border="0" style="border: 0px">
		<tr>
			<td width="15%" style="border: 0px;color:black">Form S-2</td>
			<td width="50%" style="border: 0px ;font-size: 32px;color:black">School Name</td>
			<td width="15%" style="border: 0px;"></td>
			
		</tr>
		<tr>
			<td width="15%" style="border: 0px;"></td>
			<td style="border: 0px ;font-size: 20px; color:black"></td>
			<td width="15%" style="border: 0px">
				<table width="100%" style="width:100%;border: 0px">
					<tr>
						<td style="border: 0px; text-align:left;color:black">
							Page No:
						</td>
					</tr>
					<tr>
						<td style="border: 0px;">&nbsp;</td>
					</tr>
					<tr>
						<td style="border: 0px;text-align:left;color:black">
							Location:
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td style="border: 0px;"></td>
			<td style="border: 0px;color:black">Rajshahi</td>
			<td style="border: 0px;"></td>
		</tr>
		<tr>
			<td style="border: 0px;"></td>
			<td style="border: 0px;font-size: 20px;color:black">Receive and Distribution Cardex</td>
			<td style="border: 0px;"></td>
		</tr>
		<tr>
			<td style="border: 0px; text-align:left">&nbsp;</td>
		</tr>
	</table>
              
	<table width="100%">
        <thead>
            <tr>                 
            	<td align="center" width="20%" style="color:black;">Date</td> 
            	<td align="center" width="30%" style="color:black;">SI/SO No</td>            	
            	<td align="center" width="15%" style="color:black;">Receive</td>           	
            	<td align="center" width="15%" style="color:black;">Deliver</td>
            	<td align="center" width="20%" style="color:black;">Reamining</td>
            </tr>
        </thead>
        <tbody>
            <?php $i=1; $total=0; ?>
	        @foreach($details as $value) 

	        <tr>
		        <?php $date=$value->date; 
		        $date=explode('-',$date);?>
		        @if($value->req_master_id!=0)
		        <td  style="color:red;">{{$date[2]}}-{{$date[1]}}-{{$date[0]}}</td>
		        <td  style="color:red;">{{$value->ReqMaster->req_id}}</td>
		        <td  style="color:red;">{{$value->qty_in}}</td>
		        <td >-</td>
		          @if($i==1)
		          <?php $total+=$value->qty_in ?>
		          <td  style="color:red;">{{$total}}</td>
		          @else
		          <?php $total+=$value->qty_in-$value->qty_out?>
		          <td  style="color:red;">{{$total}}</td>
		          @endif
		        @else
		        	<td >{{$date[2]}}-{{$date[1]}}-{{$date[0]}}</td>
		        	<td >SO-{{$value->IssueMaster->issue_id}}</td>  
		        	<td >-</td>
		        	<td >{{$value->qty_out}}</td>
		        	 <?php $total+=$value->qty_in-$value->qty_out?>
		          <td >{{$total}}</td>
		        @endif
	        </tr>
                <?php $i++;?>
                @endforeach
                @for($j=$i;$j<12;$j++)
                <tr>
                	<td>&nbsp;</td>
                	<td>&nbsp;</td>
                	<td>&nbsp;</td>
                	<td>&nbsp;</td>
                	<td>&nbsp;</td>                  	
                </tr>
                @endfor
            <tr>
            	<td colspan="2">Item Name:&nbsp;&nbsp;&nbsp;&nbsp; {{$item->name}}</td>        	
            	<td colspan="3">Unit:&nbsp;&nbsp;&nbsp;&nbsp;{{$item->unit->name}}</td>
            </tr>
            <tr>
            	<td colspan="2">Code No:&nbsp;&nbsp;&nbsp;&nbsp; {{$item->code}}</td>         	
            	<td colspan="3">&nbsp;</td>
            </tr>
                 
        </tbody> 
</table>
</body>
</html>