@extends('inventory.layouts.default')
@section('content')
@include('inventory.report.subMenu')
	<div class='pnl pnl-white'>

		<h4>Store Report</h4>		

		<div class='search-filter'>
			{{ Form::open(['route' => 'report.inventory.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}
				{{ Form::select('store_id', $store_all_list, NULL, ['class' => 'form-control','id'=>'store_id']) }}

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div>

		<table class='table table-bordered'>
			<tr>
				<th>Store</th>	
				<th>Available Quantity</th>	
				<th>Item</th>								
				<th>Download</th>
			</tr>
			@foreach($store_list as $store)			
				<?php 	
				$store_dtl=Store::where('id','=',$store->store_id)->get();
				
				$item=array();
		        $dist_item_id = Inventory::distinct()->get(['item_id']);
		   		foreach ($dist_item_id as  $create) :
		   			$item[$create->item_id]=0;
		   		endforeach;
		   		$store_qty=0;
		        foreach ($dist_item_id as $value) :
		        	$item_dtl=InvStorerDtl::whereItem_id($value->item_id)->whereStore_id($store->store_id)->get();
		        	$qty=0;
		        	foreach ($item_dtl as $dtls) :
		        		$qty+=$dtls->qty_in-$dtls->qty_out;
		        	endforeach;
		        	
		        	$item[$value->item_id]+=$qty;
		        		$store_qty+=$qty;

		        endforeach;?>
		      
		       <tr class="">
					<td>{{$store_dtl[0]->name}}</td>
					<td>{{$store_qty}}</td>
					<td>
					<?php $n=0; ?>
					@foreach($item as $key => $val)
						@if($val==0)
						<?php  continue;?>
						@endif
						<?php  $item_name=Item::find($key);	?>
						@if($n==0)
							{{$item_name->name}} <strong style="color:#4CAF50;">({{$val}})</strong>
						@else
							,{{$item_name->name}} <strong style="color:#4CAF50;">({{$val}})</strong>
						@endif
						<?php $n++;?>
					@endforeach
					</td>				
					<td><a href="{{ URL::route('report.store-pdf', $store_dtl[0]->id ) }}" target="_blank" class='edt'><i class='fa fa-download'></i></a></td>		
				</tr>	
			@endforeach 	

		</table>	

		<div>
			<nav>
				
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
				      url:'{{URL::to("report/item-details","")}}/'+$(this).attr('id'),
				      success:function(response)
				      {
				      	
				      
				        $("#tab").html(response);      		                
				        $('#detailsModal').modal('show');  
				 
				      }
				    });					    	
				});

				$(document.body).on('change','.category', function() {
									 
                    $('.loaderImage').show();
                     var row = $(this).attr('row');
                     var category = $(this).val();
                     var item = $('#item_id').empty();

                    if(category == '') 
                    {
			            $('.loaderImage').hide();
			            $('<option/>', {
			                value:'',
			                text:'Select Item'
			            }).appendTo(item);
			        }
                   
                    $.get('{{URL::to("requisition/purchase/filterload-item")}}/'+$(this).val(), function(response) {
		                if(response.success)
		                {
		                	
		                    $('.loaderImage').hide();
			                    $('<option/>', {
				                        value:'',
				                        text:'Select Item'
				                }).appendTo(item);

			                    $.each(response.item_arr, function(id, name){                  	 

			                        $('<option/>', {
			                            value:id,
			                            text:name
			                        }).appendTo(item);
		                        });      		           

		                             		                
		 
		                }
		            }, 'json'); 
		});
			
			});	
		</script>
		


@stop