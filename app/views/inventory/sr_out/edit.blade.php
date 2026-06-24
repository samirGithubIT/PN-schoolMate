@extends('inventory.layouts.default')
@section('stylesheet')
	<style type="text/css">
		.form-group {margin-left: 0px; }
		.title { margin-bottom: 20px;  }
		#b1 { transition: all .5s; -webkit-transition: all .5s; -moz-transition: all .5s; -o-transition: all .5s; }
		#b1:hover {
			border-radius: 50%;
			background: #7a6fbe;
			color: #fff;
		}
		.scroll { overflow: scroll; height: 315px; }
		.tik_mark .fa{color: #018001;}
		.tik_mark_ch .fa{color: #018001;}
		.th_new_bg th{background-color: #7E57C2}
	</style>
@endsection
@section('content')


	    {{ Form::open(['route' => 'inventory.inventory_out_store.store', 'method' => 'post', 'class' => 'form-inline']) }}

			@include('inventory.sr_out.form') 	    	

	    {{ Form::close() }}        


		{{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}	
		{{ HTML::script('js/alertify.js') }}

	<div class="modal fade" id="detailsModal" role="dialog">
        <div class="modal-dialog modal-lg"">              
            <div class="modal-content">
                <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                      <h4 class="modal-title">Store Select</h4>
                </div>
                <div class="modal-body" id="tab">        
 
					<!-- <div ></div>  --> 
                       
                     
                </div>
                <div class="modal-footer">                   
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>                  
        </div>            
    </div>		
		

<script type="text/javascript">
	
	$(document).ready(function() {	
		$('.tik_mark').hide();	
		$(document.body).on('click','.storeSel', function() {            
           
            var row = $(this).attr('row'); 
            var approve_qty = parseInt($('#approve_'+row).val());
            var avail_qty = parseInt($('#available_'+row).val());
            var issue_mst_id = parseInt($('#master_id').val());
            //alert(issue_mst_id);
            var item_id = parseInt($('#item_id_'+row).val());     

              //alert(item_id);              
            if(approve_qty==0 || isNaN(approve_qty))
            {
           		alertify.error('Approve Quantity Must be greater Than 0 or Not Empty');
           		exit();
            }
            else if(approve_qty>avail_qty)
            {
            	alertify.error('Approve Quantity is Greater Than Available Quantity');
            	exit();
            }
            $.ajax({
		        type:'GET',
		        url:'{{URL::to("inventory/store_out/srStoreSel","")}}/'+item_id,
		        data: {item_id:item_id,approve_qty:approve_qty,avail_qty:avail_qty,issue_mst_id:issue_mst_id,row:row
		               },
		        success:function(response)
		        {			       
				    $("#tab").html(response);      		                
				    $('#detailsModal').modal('show');
				    $('.loaderImage').hide();			        

		        }
		    });
		});	

		$(document.body).on('click','#store_sr_ass', function() {            
           
            var no_of_store = parseInt($('#no_store').val());           
            var avail_qty = parseInt($('#avail_qty').val());            
            var item_id = parseInt($('#item_id').val());
            var issue_mst_id = parseInt($('#issue_mst_id').val());
            var row = parseInt($('#row').val());
            var approve_qty = parseInt($('#approve_qty').val());
            var store_id=[];
            var str_qty=[];
            for (var i=1; i <= no_of_store; i++)
            {	
           		var avl_in_str = parseInt($('#avl_in_st_'+i).val());
           		var str_id = parseInt($('#st_id_'+i).val());
           		var str_sr_qty = parseInt($('#str_ch_qty_'+i).val());
           		
           		if(str_sr_qty>avl_in_str)
           		{
           			alertify.error('Your request from this store is greater than available in Store')
           			
           		}
           		else
           		{
           			store_id.push(str_id);
           			if(str_sr_qty==0 || isNaN(str_sr_qty))
           			{           				
           			str_qty.push(0);
           			}
           			else
           			str_qty.push(str_sr_qty);	

           		}	

            }
            var tmp=0;
            for (var i=0; i < str_qty.length; i++)
            {
            	tmp+=str_qty[i];
            }
            if(tmp>approve_qty )
            {
           		alertify.error('Total store quantity Greater than Approve Quantity');
           		exit();
            }
            if(tmp!=approve_qty )
            {
           		alertify.error('Total store quantity Less than Approve Quantity');
           		exit();
            }

            
            $.ajax({
		        type:'GET',
		        url:'{{URL::to("inventory/store_out/srStoreAss","")}}/'+item_id,
		        data: {item_id:item_id,str_qty:str_qty,store_id:store_id,issue_mst_id:issue_mst_id,approve_qty:approve_qty
		               },
		        success:function(response)
		        {		
		       // alert(response)	;       
				    $('#tik_mark_check_'+row).show();      
            alertify.success('Successfull');   		                
				    $('#detailsModal').modal('hide');
				    $('.loaderImage').hide();			        

		        }
		    });
		});	

		$(document.body).on('click','#store_sr_checkbox', function() {            
           
                       
            var avail_qty = parseInt($('#avail_qty').val());            
            var item_id = parseInt($('#item_id').val());
            var issue_mst_id = parseInt($('#issue_mst_id').val());
            var approve_qty = parseInt($('#approve_qty').val());
            var row = parseInt($('#row').val());


            var checkbox_value = "";
            var x=0;
		    $(":checkbox").each(function () {
		        var ischecked = $(this).is(":checked");
		        if (ischecked) {
		        		
		            checkbox_value +=  $(this).val() + ",";
		        }
		        x++;
		    });
		    var checkbox = checkbox_value.split(",");
		    checkbox.pop();
		   
		    if(checkbox=='')
           	{
           		alertify.error('Your Have Not Select any');
           		exit();
           	}
           	else if(checkbox.length<approve_qty)
           	{
           		alertify.error('Your Have Checked Less than Approve Quantity')
           		exit();
           	}
		    else if(checkbox.length>approve_qty)
           	{
           		alertify.error('Your Have Checked More than Approve Quantity')
           		exit();
           	}

           	else if(checkbox.length==approve_qty)
           	{
           		$.ajax({
    		        type:'GET',
    		        url:'{{URL::to("inventory/store_out/srStrCheckBox","")}}/'+item_id,
    		        data: {item_id:item_id,checkbox:checkbox,issue_mst_id:issue_mst_id,approve_qty:approve_qty
    		               },
    		        success:function(response)
    		        {		
    		        //alert(response)	; 
    		            $('#tik_mark_check_'+row).show();      
    				    alertify.success('Successfull'); 		                
    				    $('#detailsModal').modal('hide');
    				    $('.loaderImage').hide();   

    		        }
		        });		   	
		      }


       
		});	

    });
</script>
		

@stop
