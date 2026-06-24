@extends('inventory.layouts.default')
@section('content')
@include('inventory.stock_in.subMenu')

	<div class='pnl pnl-white'>

		<div class='search-filter'>
			{{ Form::open(['route' => 'inventory.inventory_stock_in.create', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}					

				{{ Form::text('purchase_id', NULL, ['class' => 'form-control', 'placeholder' => 'Enter SI ID']) }}

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div>

		<table class='table table-bordered'>
			<tr>
			    <th>SI ID</th>				
				<th>Date</th>								
				<th>Details</th>
				<th>Status</th>
				<th>Download</th>
				<th>Store</th>
			</tr>

			@foreach($req_all as $qc)
				<tr class="{{ Esm::updatedRow('id', $qc->id) }}">
					<td>SI-{{$qc->req_id}}</td>
					<td>{{$qc->req_date}}</td>
					<td><a  style="cursor: pointer;" class='details' id="{{$qc->id}}"><i class='fa fa-plus-square-o'></i></a></td>	
					<td>Pending</td>			
				    <td><a href="" class='edt' target="_blank" ><i class='fa fa-download'></i></a></td>	
				    <td><a href="{{ URL::route('inventory.inventory_stock_store.edit', $qc->id) }}" class='edt'><i class='fa fa-hand-paper-o'></i></a></td>					
				</tr>
			@endforeach
		</table>	

		<div><nav>{{ $req_all->links() }}</nav></div>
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