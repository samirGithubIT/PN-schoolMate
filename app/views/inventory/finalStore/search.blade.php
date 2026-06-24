@extends('store_module.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('store.final_store.create') }}" class='btn btn-primary'><i class='fa fa-hand-rock-o'></i> New  Final Receive</a>
		</p>

		<div class='search-filter'>
			{{ Form::open(['route' => 'store.final_store.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}

					

				{{ Form::text('purchase_id', NULL, ['class' => 'form-control', 'placeholder' => 'Enter Purchase ID']) }}

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div>

		<table class='table table-bordered'>

			<tr>
			    <th>PO ID</th>	
				<th>Requisition ID</th>			
				<th>By Name</th>
				<th>Requisition Date</th>
				<th>Department</th>
				<th>Approve Date</th>
				<th>Details</th>
				<th>Status</th>
				<th>Download</th>				
			
				<!-- <th>Delete</th> -->

			</tr>

			@foreach($requisition_all as $requisition)

				<tr class="{{ Esm::updatedRow('id', $requisition->id) }}">
					@if($requisition->purchase_id ==0)
				    <td></td>
				    @else
				    <td>{{ 'PO-'.$requisition->purchase_id }}</td>

				    @endif
					<td>{{ 'PUR-REQ-'.$requisition->req_id }}</td>
					<td>{{ $requisition->user->name }}</td>	
									
					<td>{{ $requisition->req_date }}</td>
					<td>{{ $requisition->dep->name }}</td>
					<td>{{ $requisition->req_app_date }}</td>
					<td><a  style="cursor: pointer;" class='details' id="{{$requisition->id}}"><i class='fa fa-plus-square-o'></i></a></td>	

					<td><?php if($requisition->status==1) echo "Pending" ; else if($requisition->status==2) echo "Approved"; else if($requisition->status==3) echo "Order" ; else if($requisition->status==4) echo "Receive";else if($requisition->status==5) echo "MRR";else if($requisition->status==6) echo "Final Store";else if($requisition->status==10) echo "Reject" ;else if($requisition->status==0) echo "Draft" ;?></td>
					
				
					<td><a href="" class='edt'><i class='fa fa-download'></i></a></td>	
					
				</tr>	

			@endforeach
			
		

			

		</table>	

		<div>
			<nav>
					{{ $requisition_all->links() }}
			</nav>
		</div>
    </div>			

  
    {{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}	

	<div class="modal fade" id="detailsModal" role="dialog">
        <div class="modal-dialog modal-lg"">              
            <div class="modal-content">
                <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                      <h4 class="modal-title">Details</h4>
                    </div>
                <div class="modal-body">        
 
					<div id="tab"></div>  
                       
                     
                </div>
                <div class="modal-footer">                   
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>                  
        </div>            
    </div>

<script type="text/javascript">
			
	$(document).ready(function() {

		$(".details").click(function(){	
					
		    $.ajax({
		      type:'GET',
		      url:'{{URL::to("qc/details","")}}/'+$(this).attr('id'),
		      success:function(response)
		      {
		        $("#new_rows").append(response);
		        $("#tab").html(response);      		                
		        $('#detailsModal').modal('show');  
		 
		      }
		    });   
			    	
		});
				
	});	
</script>
		


@stop