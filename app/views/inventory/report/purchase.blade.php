@extends('report_module.layouts.default')

@section('content')
@include('report_module.particles.subMenu')
	<div class='pnl pnl-white'>

		<h4>
			 Purchase Report
		</h4>

		<table class='table table-bordered'>

			<tr>
				<th>Puchase ID</th>	
				<th>Requisition ID</th>			
				<th>By Name</th>
				<th>Requisition Date</th>
				<th>Delivery Date</th>
				<th>Details</th>
				<th>Status</th>	
				<th>Download</th>				
				
				<!-- <th>Delete</th> -->

			</tr>

			@foreach($purchase_all as $purchase)

				<tr class="{{ Esm::updatedRow('id', $purchase->id) }}">
					<td>{{ 'PO-'.$purchase->purchase_id }}</td>
					<td>{{ 'PUR-REQ-'.$purchase->req_id }}</td>
					<td>{{ $purchase->user->name }}</td>	
									
					<td>{{ $purchase->req_date }}</td>
					<td>{{ $purchase->delivery_date }}</td>
					<td><a  style="cursor: pointer;" class='details' id="{{$purchase->id}}"><i class='fa fa-plus-square-o'></i></a></td>	

					<td><?php if($purchase->status==0) echo "Draft" ; else if($purchase->status==1) echo "Pending"; else if($purchase->status==2) echo "Approve"; else if($purchase->status==3) echo "Order"; else if($purchase->status==4) echo "Receive" ; else if($purchase->status==5) echo "MRR" ; else if($purchase->status==6) echo "Final Store" ; else if($purchase->status==10) echo "Reject" ;?></td>
					
				
					<td><a href="" class='edt'><i class='fa fa-download'></i></a></td>	
				
				</tr>	

			@endforeach
		

			

		</table>	

		<div>
			<nav>
				{{ $purchase_all->links() }}	
			</nav>
		</div>
    </div>			

  
        {{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}	

	<div class="modal fade" id="detailsModal" role="dialog">
        <div class="modal-dialog modal-md"">              
            <div class="modal-content">
                <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                      <h4 class="modal-title">Details</h4>
                    </div>
                <div class="modal-body">        
 
					<p id="tab"></p>  
                       
                     
                </div>
                <div class="modal-footer">                   
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>                  
        </div>            
    </div>

		<script type="text/javascript">
			
			$(document).ready(function() {

				$('.details').on('click', function() {
					var req_id=$(this).attr('id');
					$.get('{{url("transaction/purchase/filterload-details")}}/'+$(this).attr('id'), function(response) {
		                if(response.success)
		                {
		                	
		                     $("#tab").html(response.test)  ;      		                
		                    $('#detailsModal').modal('show');  
		 
		                }
		            }, 'json'); 
				});
			});	
		</script>
		


@stop