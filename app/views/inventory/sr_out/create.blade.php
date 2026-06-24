@extends('store_module.layouts.default')
@section('content')
	<div class='pnl pnl-white'>
		<table class='table table-bordered'>
			<tr>			   	
				<th>SR ID</th>			
				<th>By Name</th>
				<th>Date</th>
				<th>From Department</th>			
				<th>Details</th>
				<th>Status</th>
				<th>Download</th>
				<th>Approve</th>
			</tr>
			
			@foreach($issue_all as $issue)
				<?php
				$current_user = Auth::user()->id;
				$user=User::find($current_user);		
				$role_id=$user->assignedrole->role->id;
				if($role_id!=6 || $role_id!=7):
					$user_wk_id=UserWorkFlow::whereRole_id($role_id)->pluck('id');
					$user_work_flow=UserWorkFlow::find($user_wk_id);
				endif;

			    if($role_id==6 || $role_id==7):
				    $issue_dtl=IssueDetail::whereIssue_master_id($issue->id)->get();		    
				    $parent_id=$issue_dtl[0]->item->category->parent_id;
						if($issue_dtl[0]->item->category->parent_id==0):
							$category_mst_id=$issue_dtl[0]->item->category->id;
						else:
							while($parent_id>0):						                   
					            $id = Product::where('id',$parent_id)->pluck('parent_id');     
					            if($id==0):               
					            	$category_mst_id=$parent_id;
					                break;
					            endif;          
					            $parent_id=$id;
					            $category_mst_id=$id;            
					        endwhile;
						endif;
						if($role_id==6 && $category_mst_id!=1):								
							continue;
						elseif($role_id==7 && $category_mst_id!=2):
						    continue;
						endif;	
				endif;	

				?>
			
				<tr class="{{ Esm::updatedRow('id', $issue->id) }}">				   
				    <td>{{ 'SR-'.$issue->issue_id }}</td>
					<td>{{ $issue->user->name }}</td>									
					<td>{{ $issue->date }}</td>
					<td>{{ $issue->dep->name }}</td>					
					<td><a  style="cursor: pointer;" class='details' id="{{$issue->id}}"><i class='fa fa-plus-square-o'></i></a></td>
					@if($issue->category_id==1)
					<td>{{ Esm::srStatus( $issue->status)}}</td>
					@else
					<td>{{ Esm::srStatus2( $issue->status)}}</td>
					@endif	
					<td><a href="" class='edt'><i class='fa fa-download'></i></a></td>
					@if($issue->status!=5 && $issue->category_id==1 || $issue->category_id==2)
						<td><a href="{{ URL::route('store.sr.edit', $issue->id ) }}" class='del'><i class='fa fa-unlock-alt'></i></a></td>	
					@else
					
					@if($issue->status>2)
							@if($user_work_flow->work->opening_status==$issue->status && $user_work_flow->work->category_id==$issue->category_id)
							<td><a href="{{ URL::route('store.sr.edit', $issue->id ) }}" class='del'><i class='fa fa-unlock-alt'></i></a></td>
							@else
							<td>-</td>	
							@endif
						@endif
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
		      url:'{{URL::to("store/sr/details","")}}/'+$(this).attr('id'),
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