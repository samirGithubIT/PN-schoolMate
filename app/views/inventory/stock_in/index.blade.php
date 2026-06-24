@extends('inventory.layouts.default')
@section('content')
@include('inventory.stock_in.subMenu')
	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('inventory.inventory_stock_in.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Create New Stock In</a>
		</p>
		<div class='search-filter'>
			{{ Form::open(['route' => 'inventory.inventory_stock_in.create', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}					

				{{ Form::text('req_id', NULL, ['class' => 'form-control', 'placeholder' => 'Enter Requisition ID']) }}

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div>

		<table class='table table-bordered'>

			<tr>
				<th>SI ID</th>			
				<th>SI Date</th>			
				<th>Details</th>
				<th>Status</th>
				<th>Download</th>				
				<th>Edit</th>
			</tr>

			@foreach($requisition_all as $requisition)
				<tr class="{{ Esm::updatedRow('id', $requisition->id) }}">
					<td>{{ 'SI-'.$requisition->req_id }}</td>								
					<td>{{ $requisition->req_date }}</td>
					
					<td><a  style="cursor: pointer;" class='details' id="{{$requisition->id}}"><i class='fa fa-plus-square-o'></i></a></td>
					@if($requisition->status==0)
					<td>Draft</td>
					@elseif($requisition->status==1)
					<td>Pending</td>
					@elseif($requisition->status==2)
					<td>Complete</td>
					@endif
								
					<td><a href="" class='edt'><i class='fa fa-download'></i></a></td>	
					@if($requisition->status==0)
					<td><a href="{{ URL::route('inventory.inventory_stock_in.edit', $requisition->req_id ) }}" class='edt'><i class='fa fa-pencil'></i></a></td>		
					@endif
				</tr>
			@endforeach
		</table>	

		<div>
			<nav>{{ $requisition_all->links() }}</nav>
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
		      url:'{{URL::to("inventory/stock_in/filterload-details","")}}/'+$(this).attr('id'),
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