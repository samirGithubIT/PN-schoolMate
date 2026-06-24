<!DOCTYPE html>
<html>
	<?php   
		
		$store_dtl=Store::where('id','=',$id)->get();
		$item_dtl=InvStorerDtl::whereStore_id($id)->get();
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
		   <td width="15%" style="border: 0px;"></td>			
			<td  style="border: 0px ;font-size: 32px;">School Name</td>	
			  <td width="15%" style="border: 0px;"></td>
		</tr>
		<tr>
			<td width="15%" style="border: 0px;"></td>
			<td style="border: 0px ;font-size: 20px; "></td>
			<td width="20%" style="border: 0px">
				<table width="100%" style="width:100%;border: 0px">
					<tr>
						<td style="border: 0px; text-align:left;color:black">
							Page No: 01
						</td>
					</tr>
					
				</table>				
			</td>
		</tr>
		<tr>
			<td style="border: 0px;"></td>
			<td style="border: 0px;font-size: 20px;">Rajshahi</td>
			<td style="border: 0px;"></td>
		</tr>
		<tr>
			<td style="border: 0px;"></td>
			<td style="border: 0px;font-size: 26px;">{{$store_dtl[0]->name}}</td>
			<td style="border: 0px;"></td>
		</tr>
		<tr>
			<td style="border: 0px; text-align:left">&nbsp;</td>
		</tr>
	</table>


              
	<table width="100%">
        <thead>
            <tr>                 
            	<td align="center" width="10%" >Si No</td>
            	<td align="center" width="25%" >Item</td> 	
            	<td align="center" width="30%" >Location</td>           			
            	<td align="center" width="15%">Quantity</td>
            	<td align="center" width="20%">Comment</td>             			
            	 
            	
            </tr>
        </thead>
        <tbody>
        	<?php $i=1; ?>
        	@foreach($item_dtl as $dtl)
        	<tr>
        		@if(($dtl->qty_in-$dtl->qty_out)==0)
        		<?php continue;?>
        		@endif
        		<td>{{$i}}</td>        		
        		<td style="font-size: 10px;">{{$dtl->item->name}}</td>
        		@if($dtl->level_1==0)
			      <td>-</td>
			      @elseif($dtl->level_2==0)
			      <td>{{$dtl->catlog1->name}}</td>
			      @elseif($dtl->level_3==0)
			      <td>{{$dtl->catlog1->name}}-{{$dtl->catlog2->name}}</td>
			      @elseif($dtl->level_3!=0)
			      <td>{{$dtl->catlog1->name}}-{{$dtl->catlog2->name}}-{{$dtl->catlog3->name}}</td>
			    @endif     	
        		<td style="font-size: 10px;">{{$dtl->qty_in-$dtl->qty_out}}</td>
        		<td style="font-size: 10px;">&nbsp;</td>

        	</tr>
        		<?php $i++;?>
        	@endforeach
            
            @for($j=$i;$j<45;$j++)
	            <tr>
	            	<td style="font-size: 10px;">&nbsp;</td>
	            	<td style="font-size: 10px;">&nbsp;</td>
	            	<td style="font-size: 10px;">&nbsp;</td>
	        		<td style="font-size: 10px;">&nbsp;</td>
	        		<td style="font-size: 10px;">&nbsp;</td>	
	        		
	        	</tr>	
            @endfor
        </tbody> 
	</table>
	<br><br>

	<table >		
		
	</table>
</body>
</html>