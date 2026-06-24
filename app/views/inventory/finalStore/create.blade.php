@extends('store_module.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		<div class='search-filter'>
			{{ Form::open(['route' => 'store.final_store.searchFn', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}
				{{ Form::text('purchase_id', NULL, ['class' => 'form-control', 'placeholder' => 'Enter Purchase ID']) }}
				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}
			{{ Form::close() }}
		</div>

		<table class='table table-bordered'>
			<tr>
			    <th>PO ID</th>	
				<th>Requisition ID</th>			
				<th>By Name</th>
				<th>Purchase Date</th>
				<th>Department</th>				
				<th>Details</th>
				<th>Status</th>
				<th>Download</th>			
				<th>Receive</th>
			</tr>

			@foreach($qc_all as $qc)
				<tr class="{{ Esm::updatedRow('id', $qc->id) }}">
					@if($qc->reqMaster->purchase_id ==0)
				    <td>--</td>
				    @else
				    <td>{{ 'PO-'.$qc->reqMaster->purchase_id }}</td>
				    @endif
				    @if($qc->reqMaster->req_id ==0)
				    <td>--</td>
				    @else
				    <td>{{ 'PO-'.$qc->reqMaster->req_id }}</td>
				    @endif				
					<td>{{ $qc->reqMaster->user->name }}</td>									
					<td>{{ $qc->reqMaster->puchase_order_date }}</td>
					<td>{{ $qc->reqMaster->dep->name }}</td>			
					<td><a  style="cursor: pointer;" class='details' id="{{$qc->id}}"><i class='fa fa-plus-square-o'></i></a></td>
					<td>{{ Esm::qcStatus( $qc->status) }}</td>				
					<td><a href="" class='edt'><i class='fa fa-download'></i></a></td>
					<td><a href="{{ URL::route('store.final_store.edit', $qc->id) }}" class='edt'><i class='fa fa-hand-paper-o'></i></a></td>					
				</tr>
			@endforeach
		</table>	

		<div>
			<nav>
				{{ $qc_all->links() }}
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