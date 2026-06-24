@extends('inventory.layouts.default')
@section('content')

@section('stylesheet')
	<style type="text/css">
		.form-group { width: auto !important; margin-left: 20px; }
		#b1 { transition: all .5s; -webkit-transition: all .5s; -moz-transition: all .5s; -o-transition: all .5s; }
		#b1:hover {
			border-radius: 50%;
			background: #7a6fbe;
			color: #fff;
		}
		.scroll { overflow: scroll; height: 415px; }
		.th_new_bg th{background-color: #7E57C2}
	</style>
@endsection
@section('content')

	    {{ Form::open(['route' => 'inventory.inventory_stock_out.store', 'method' => 'post', 'class' => 'form-inline']) }}

			@include('inventory.stock_out.particles.form') 	    	

	    {{ Form::close() }}        


		{{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}	
		{{ HTML::script('js/alertify.js') }}
		

<script type="text/javascript">
	
	$(document).ready(function() {	    


		$('.date').datepicker( {
			format: 'yyyy-mm-dd',
		});

		$(document.body).on('change','.category', function() {
									 
            $('.loaderImage').show();
             var row = $(this).attr('row');
             var category = $(this).val();
             var item = $('#item_'+row).empty();

            if(category == '') 
            {
	            $('.loaderImage').hide();
	            $('<option/>', {
	                value:'',
	                text:'Select Item'
	            }).appendTo(item);
	        }
                   
            $.get('{{url("inventory/inventory_stock_out/filterload-item")}}/'+$(this).val(), function(response) {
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

	    $(document.body).on('change','.item', function() {
									 
            $('.loaderImage').show();
            var item = $(this).val();
            var row = $(this).attr('row');
            
            if(item == '') 
            {
            	$('#unit').val('');
            	$('.loaderImage').hide(); 
            }
                   
            $.get('{{url("inventory/inventory_stock_out/filterload-b")}}/'+$(this).val(), function(response) {
                if(response.success)
                {		                	
                    $('.loaderImage').hide(); 		                    
                    $('#unit_'+row).val(response.unit_name);
                    $('#unit_'+row).prop("readonly", true);            		                
 
                }
            }, 'json'); 
		});

	   
	    $(document.body).on('click','.del',function(){
	    	var id=$(this).attr('id');	    	
	    	 $.ajax({
            	type:'GET',
            	url:'{{URL::to("inventory/stock_out/delrow","")}}/'+id,
            	success:function(response)
            	{
            		$("#del_"+id).remove();
            	}
            });
	    });

	    $('#save_to_draft').on('click', function() {
	    	var category = $('#category_1').val();
	    	var item = $('#item_1').val();
	    	var quantity = $('#qty_1').val();
	    	var unit = $('#unit_1').val();
	    	var issue_id = $('#issue_id').val();
	    	var ins = $('#ins').val();	

	    	var category_text = $('#category_1 :selected').text();
	    	var item_text = $('#item_1 :selected').text();	
	    	if(category=='')
	    	{	    			    		
	    		alertify.error('Please Select Category');
	    		exit();
	    		
	    	}
	    	else if(item=='')
	    	{	    		
	    		alertify.error('Please Select Item');
	    		exit();
	    	}
	    	else if(ins=='')
	    	{	    		
	    		alertify.error('Please Enter To whom it Goes');
	    		exit();
	    	}
	    	else if(quantity=='' || quantity==0)
	    	{
	    		//alert('Please Enter Quantity');
	    		alertify.error('Please Enter Quantity');
	    		exit();
	    	}
	    	else if(unit=='' )
	    	{
	    		//alert('Please Select Item');
	    		alertify.error('Please Select Item');
	    		exit();
	    	}
	    	else if(category && item && quantity && unit)
	    	{	

		    	$.ajax({
	            	type:'GET',
	            	url:'{{URL::to("inventory/stock_out/save_to_draft")}}',
	            	data:{category:category,ins:ins,item:item,quantity:quantity,unit:unit,issue_id:issue_id},
	            	dataType: 'json',
	            	success:function(response)
	            	{
	            		
	            		if(response==1)
	            		{	            			
	            			alertify.error('Same Item');
	            			exit();
	            		}
	            		else if(response.success)
	            		{
	            		$("#category_1").val("");
	            		$("#item_1").val("");
	            		$("#qty_1").val("");
	            		$("#unit_1").val("");
	            		var ins_id=response.ins_id;
	            		ins_id='del_'+ins_id;
	            		
	            		$("#add_row").append('<tr id="'+ins_id+'"><td>'+category_text+'</td>'+'<td>'+item_text+'</td>'+'<td>'+quantity+'</td>'+'<td><a  id="'+response.ins_id+'"  class="del"><i class="fa fa-trash"></i></td></tr>');
	            	    }
	            	}
	            }); 
	        }    

	    	
	    });

	

    });
</script>
		

@stop
