@extends('report_module.layouts.default')

@section('content')
@include('report_module.particles.subMenu')
	<div class='pnl pnl-white'>

		<h4 >
			Issue Report
		</h4>

		<table class='table table-bordered'>

			<tr>
				<th>Issue ID</th>						
				<th>By Department</th>
				<th>Issue Date</th>
				<th>Due Date</th>
				<th>Details</th>
				<th>Status</th>				
				<th>Download</th>				
				
				<!-- <th>Delete</th> -->

			</tr>

			@foreach($issue_all as $issue)

				<tr class="{{ Esm::updatedRow('id', $issue->id) }}">
					<td>{{ 'IS-'.$issue->issue_id }}</td>
				
					<td>{{ $issue->dep->name }}</td>	
									
					<td>{{ $issue->date }}</td>
					<td>{{ $issue->due_date }}</td>
					<td><a  style="cursor: pointer;" class='details' id="{{$issue->id}}"><i class='fa fa-plus-square-o'></i></a></td>	

					
					<td><?php if($issue->status==1) echo "Pending" ; else if($issue->status==2) echo "Approved"; ?></td>
				
					<td><a href="" class='edt'><i class='fa fa-download'></i></a></td>	
				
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