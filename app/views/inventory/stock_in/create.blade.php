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


    {{Form::open(['route'=>'inventory.inventory_stock_in.store','method'=>'post','class'=>'form-inline'])}}
		@include('inventory.stock_in.particles.form')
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
                   
            $.get('filterload-item/'+$(this).val(), function(response) {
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
                   
            $.get('filterload-b/'+$(this).val(), function(response) {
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
            	url:'{{URL::to("inventory/stock_in/delrow","")}}/'+id,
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
        var price = $('#price_1').val();
	    	var req_id = $('#req_id').val();	    	
	    	var total_price=price*quantity;
	    	var category_text = $('#category_1 :selected').text();
	    	var item_text = $('#item_1 :selected').text();
	    	if(category=='')
	    	{
	    		//alert('Please Select Category');	    		
	    		alertify.error('Please Select Category');
	    		exit();
	    		
	    	}
	    	else if(item=='')
	    	{
	    		//alert('Please Select Item');
	    		alertify.error('Please Select Item');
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
        else if(price=='' )
        {
          //alert('Please Select Item');
          alertify.error('Please Enter Unit Price');
          exit();
        }
	    	else if(category && item && quantity && unit && price)
	    	{	
          
		    	$.ajax({
	            	type:'GET',
	            	url:'{{URL::to("inventory/stock_in/save_to_draft")}}',
	            	data:{category:category,item:item,quantity:quantity,unit:unit,req_id:req_id,unit_price:price},
	            	dataType: 'json',
	            	success:function(response)
	            	{
	            		if(response==1)
	            		{
	            			alertify.error('Same Item');
	            		}
	            		else if(response.success)
	            		{
	            		$("#category_1").val("");
	            		$("#item_1").val("");
	            		$("#qty_1").val("");
	            		$("#unit_1").val("");
                  $("#price_1").val("");
	            		var ins_id=response.ins_id;
	            		ins_id='del_'+ins_id;
	            		
	            		$("#add_row").append('<tr id="'+ins_id+'"><td>'+category_text+'</td>'+'<td>'+item_text+'</td>'+'<td>'+quantity+'</td>'+'<td>'+total_price+'</td>'+'<td><a  id="'+response.ins_id+'"  class="del"><i class="fa fa-trash"></i></td></tr>');
	            	    }
	            	}
	            }); 
	        }    

	    	
	    });

    });
</script>
		

@stop
