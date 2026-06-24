@extends('inventory.layouts.default')
@section('content')
@include('inventory.stock_out.subMenu')

	<div class='pnl pnl-white'>

	
		<div class='search-filter'>
			{{ Form::open(['route' => 'inventory.inventory_out_store.create', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}

			{{ Form::text('issue_id', NULL, ['class' => 'form-control', 'placeholder' => 'Enter SO ID']) }}

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div>

		<table class='table table-bordered'>

			<tr>			   	
				<th>SR ID</th>			
				<th>Date</th>							
				<th>Details</th>
				<th>Status</th>
				<th>Download</th>
				<th>Approve</th>
			</tr>
			@foreach($issue_all as $issue)

				<tr class="{{ Esm::updatedRow('id', $issue->id) }}">				
				   
				    <td>{{ 'SO-'.$issue->issue_id }}</td>											
					<td>{{ $issue->date }}</td>									
					<td><a  style="cursor: pointer;" class='details' id="{{$issue->id}}"><i class='fa fa-plus-square-o'></i></a></td>
					@if($issue->status==1)
					<td>Pending</td>
					@elseif($issue->status==2)
					<td>Complete</td>
					@endif
					<td><a href="{{ URL::route('inventory.inventory_out_store.edit', $issue->id ) }}" target="_blank" class='edt'><i class='fa fa-download'></i></a></td>
					@if($issue->status==1)
					<td><a href="{{ URL::route('inventory.inventory_out_store.edit', $issue->id ) }}" class='edt'><i class='fa fa-pencil'></i></a></td>		
					@endif					
				</tr>
			@endforeach
		</table>	

		<div>
			<nav>{{ $issue_all->links() }}</nav>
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
		      url:'{{URL::to("inventory/store_out/details","")}}/'+$(this).attr('id'),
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