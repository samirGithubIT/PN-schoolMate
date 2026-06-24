@extends('report_module.layouts.default')

@section('content')
@include('report_module.particles.subMenu')
	<div class='pnl pnl-white'>

		<h4>Scrap Report</h4>
		<div class='search-filter'>
			{{ Form::open(['route' => 'report.scrap.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}		

				{{ Form::select('category_id', $category_list, NULL, ['class' => 'form-control category']) }}

				{{ Form::select('item_id', $item_lst, NULL, ['class' => 'form-control','id'=>'item_id']) }}

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div>

		<table class='table table-bordered'>

			<tr>
				<th>Item</th>	
				<th>Quantity</th>
				<th>Type</th>	
				<th>Store</th>
				<th>Location</th>			
				<th>Details</th>								
				<th>Download</th>
			</tr>

			@foreach($item_list as $item)
				<?php

					$item_dtl=Item::where('id','=',$item->item_id)->get();

					$store=array();
		            $dist_store_id = ScrapStorerDtl::select('store_id')->distinct()->whereItem_id($item->item_id)->get();
		       		foreach ($dist_store_id as  $create) :
		       			$store[$create->store_id]=0;
		       		endforeach;

		            foreach ($dist_store_id as $value) :
		            	$store_dtl=ScrapStorerDtl::whereItem_id($item->item_id)->whereStore_id($value->store_id)->get();
		            	$qty=0;
		            	foreach ($store_dtl as $dtls) :
		            		$qty+=$dtls->qty_in-$dtls->qty_out;
		            	endforeach;

		            	$store[$value->store_id]+=$qty;
		            endforeach;
					$total=Scrap::where('item_id','=',$item->item_id)->get();
					$in_qty=0;
					$out_qty=0;
					
					$total_qty=0;
					
					$store_arr= array();
					$type_arr_1= 0;
					$type_arr_2= 0;

					foreach ($total as  $value) {
						
							$in_qty+=$value->qty_in;
							$out_qty+=$value->qty_out;
							if($value->qty_in!=0):
								if($value->type==1):
									$type_arr_1+=$value->qty_in;
								else:
									$type_arr_2+=$value->qty_in;
								endif;	

							else:
								if($value->type==1):
									$type_arr_1-=$value->qty_out;
								else:
									$type_arr_2-=$value->qty_out;
								endif;

						    endif;						
					}
		           $total_qty=$in_qty-$out_qty;

				 ?>
				<tr class="">
					<td>{{$item_dtl[0]->code}}</td>
					<td>{{$total_qty}}</td>
					<td>			
					
				
						Damage <strong style="color:#4CAF50;">({{$type_arr_1}})</strong>
				
						, Reusable <strong style="color:#4CAF50;">({{$type_arr_2}})</strong>
				
					
				    </td>

					<td>
					<?php $n=0; ?>
					@foreach($store as $key => $val)
					<?php  $st_name=Store::find($key);?>
					@if($n==0)
						{{$st_name->name}} <strong style="color:#4CAF50;">({{$val}})</strong>
					@else
						,{{$st_name->name}} <strong style="color:#4CAF50;">({{$val}})</strong>
					@endif

					<?php $n++;?>
					@endforeach
					</td>
					<td><a  style="cursor: pointer;" class='location' id="{{$item_dtl[0]->id}}"><i class='fa fa-plus-square-o'></i></a></td>	
					<td><a  style="cursor: pointer;" class='details' id="{{$item_dtl[0]->id}}"><i class='fa fa-plus-square-o'></i></a></td>	
						
				
					<td><a href="{{ URL::route('report.scrap-item-pdf', $item_dtl[0]->id ) }}" target="_blank" class='edt'><i class='fa fa-download'></i></a></td>				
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

    <div class="modal fade" id="detailsModal2" role="dialog">
        <div class="modal-dialog modal-lg"">              
            <div class="modal-content">
                <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                  <h4 class="modal-title">Location Details</h4>
                    </div>
                <div class="modal-body">  
					<p id="tab2"></p>                    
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
			      url:'{{URL::to("report/scrap-details","")}}/'+$(this).attr('id'),
			      success:function(response)
			      {			      	
			      
			        $("#tab").html(response);      		                
			        $('#detailsModal').modal('show');  
			 
			      }
			    });					    	
			});

			$(".location").click(function(){	
				
			    $.ajax({
			      type:'GET',
			      url:'{{URL::to("report/scrap-location","")}}/'+$(this).attr('id'),
			      success:function(response)
			      {			      
			        $("#tab2").html(response);      		                
			        $('#detailsModal2').modal('show');  
			 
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