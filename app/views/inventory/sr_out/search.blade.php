@extends('store_module.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('store.sr.create') }}" class='btn btn-primary'><i class='fa fa-hand-rock-o'></i> New Store Requisition</a>
		</p>

		<div class='search-filter'>
			{{ Form::open(['route' => 'store.sr.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}

					

				{{ Form::text('sr_id', NULL, ['class' => 'form-control', 'placeholder' => 'Enter SR ID']) }}

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div>

		<table class='table table-bordered'>

			<tr>
			   	
				<th>SR ID</th>			
				<th>By Name</th>
				<th>Date</th>
				<th>Department</th>			
				<th>Details</th>
				<th>Status</th>
				<th>Download</th>	
				

			</tr>

			@foreach($issue_all as $issue)

				<tr class="{{ Esm::updatedRow('id', $issue->id) }}">
				
				   
				    <td>{{ 'SR-'.$issue->issue_id }}</td>

					<td>{{ $issue->user->name }}</td>	
									
					<td>{{ $issue->date }}</td>
					<td>{{ $issue->dep->name }}</td>
					
					<td><a  style="cursor: pointer;" class='details' id="{{$issue->id}}"><i class='fa fa-plus-square-o'></i></a></td>	

					<td><?php if($issue->status==1) echo "Pending" ; else if($issue->status==2) echo "Approved"; ?></td>

					<td><a href="{{ URL::route('sr.req.pdf', $issue->id ) }}" target="_blank" class='edt'><i class='fa fa-download'></i></a></td>	
					
				</tr>	

			@endforeach
			
		

			

		</table>	

		<div>
			<nav>
					{{ $issue_all->links() }}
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
		      url:'{{URL::to("requisition/sr/details","")}}/'+$(this).attr('id'),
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