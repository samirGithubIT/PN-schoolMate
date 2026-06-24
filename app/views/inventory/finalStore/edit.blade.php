@extends('inventory.layouts.default')
@section('content')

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
		.scroll { overflow: scroll; height: 400px; }
		#side-nav { min-height: 800px !important; }
		tr.selected_serial {
		    background-color: #00BCD4 !important;

		}
		.th_new_bg th{background-color: #7E57C2}

		.tik_mark .fa{color: #018001;}
		.tik_mark_ch .fa{color: #018001;}
	</style>
@endsection
@section('content')


	    {{ Form::open(['route' => 'inventory.inventory_stock_store.store', 'method' => 'post', 'class' => 'form-inline']) }}
			@include('inventory.finalStore.form')
	    {{ Form::close() }}        


		{{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}	
		{{ HTML::script('js/alertify.js') }}

	<div class="modal fade" id="detailsModal" role="dialog">
        <div class="modal-dialog modal-md"">              
            <div class="modal-content">
                <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                      <h4 class="modal-title">Serial Assign</h4>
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

    <div class="modal fade" id="detailsModal2" role="dialog">
        <div class="modal-dialog modal-lg">              
            <div class="modal-content">
                <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                      <h4 class="modal-title">Store Select</h4>
                    </div>
                <div class="modal-body">
                	<div id="store_selt"></div>                     
                </div>
                <div class="modal-footer">                   
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>                  
        </div>            
    </div>

    

<script type="text/javascript">
	
	$(document).ready(function() {    

		$('#hide_div').hide();
		$('.tik_mark_ch').hide();

		$(document.body).on('click','.del',function(){
	    	var id=$(this).attr('id');
	    	var quantity=parseInt($(this).attr('qty'));	        
	    	var enterd_qty = parseInt($('#enterd_qty').val());
	    	var row = parseInt($('#row').val());	
	        	
	    	 $.ajax({
            	type:'GET',
            	url:'{{URL::to("inventory/inventory_stock_store/delrow","")}}/'+id,
            	success:function(response)
            	{
            		
            		var new_no=(enterd_qty-quantity);
            		$("#del_"+id).remove();            	
	            	$("#store").prop("disabled", false);
	            	$("#store_qty").prop("disabled", false);
	            	$("#store_qty").val(0);	            	
	               	$("#assign_to_store2").prop("disabled", false);
	               	$('#enterd_qty').val(new_no);
	               	$('#tik_mark_check_'+row).hide(); 
            	}
            });
	    });

	    $(document.body).on('click','.del2',function(){
	    	var id=$(this).attr('id');
	    	var item_id = $('#item_id').val();
	    	var qc_no = $('#qc_no').val();
	    	var row = $('#row').val();
	    	var qc_quantity = $('#qc_'+row).val();
	    	//alert();	    	
	    	 $.ajax({
            	type:'GET',
            	url:'{{URL::to("inventory/inventory_stock_store/delrow2","")}}/'+item_id,
            	 data: {item_id:item_id,qc_no:qc_no
		               },
            	success:function(response)
            	{
            		$("#store").prop("disabled", false);
	            	$("#store_qty").prop("disabled", false);
	            	$("#store_qty").val(0);	            	
	               	$("#assign_to_store2").prop("disabled", false);
	               //	$('#enterd_qty').val(new_no);
	               	$('#tik_mark_check_'+row).hide(); 
	               	
	               	  $.ajax({
				        type:'GET',
				        url:'{{URL::to("inventory/inventory_stock_store/store_assign","")}}/'+$(this).attr('id'),
				        data: {item_id:item_id,qc_no:qc_no,qc_quantity:qc_quantity,row:row
				               },
				        success:function(response)
				        {
					        	
				        	if(response==2)
				        	{
				        		alertify.error('First Insert Serial No');
				        		$('#hide_div').hide();
				        		exit();
				        	}
				        	else
				        	{		        	
					        	$("#store_selt").html(response); 
					        	$('#hide_div').show();
					        	$('#level-1-log').hide();
						        $('#level-2-log').hide();
						        $('#level-3-log').hide();
				        	}		        	
				        }
				    }); 
	            
            	}
            });
	    });

		$(document.body).on('click','.serial', function() {									 
            $('.loaderImage').show();
            var row = $(this).attr('row');                   
            var item_id = $(this).attr('id');                  
            var qc_quantity = $('#qc_'+row).val();
            var qc_no = $('#qc_no').val();
          
            $.ajax({
		        type:'GET',
		        url:'{{URL::to("inventory/stock_in/serial_assign","")}}/'+$(this).attr('id'),
		        data: {item_id:item_id,qc_quantity:qc_quantity,qc_no:qc_no
		               },
		        success:function(response)
		        {
		        	
			        $("#tab").html(response);      		                
			        $('#detailsModal').modal('show');
			        $('.loaderImage').hide();	 
		        }
		    });
		});	

		$(document.body).on('click','#assign', function() {									 
            
            var assign_arr=[];
            var qc_qty = $('#qc_qty').val();
            var item_id = $('#item_ids').val();
            var qc_no = $('#qc_no').val();

           
            for (var i=0; i < qc_qty; i++)
            {				
            	var x=0;
            	x=i+1;	       			        
			    assign_arr[i] = $('#serial_assign_'+x ).val();
			    if(assign_arr[i]==''|| assign_arr[i]==0 )
			    {
				    alertify.error('Enter Serial No at Line No '+x); 
				    exit();
			    }
			   
			    for(var j=0; j<assign_arr.length; j++)
			    {
			    	if(i==j)
			    		continue;
			    	if(assign_arr[i]==assign_arr[j])
			    	{
			    		var t=0;
			    		t=j+1
			    		alertify.error('Duplicate value at Line '+x +' and '+t); 
				        exit();
			    	}	
			    }
			}                            
            
            $.ajax({
		        type:'GET',
		        url:'{{URL::to("inventory/stock_in/serial_store","")}}/'+item_id,
		        data: {item_id:item_id,qc_qty:qc_qty,assign_arr:assign_arr,qc_no:qc_no
		               },
		        success:function(response)
		        {			        
			        if(response==1)
			        {
			        alertify.success('Successfully Assigned Serial No')	
			        $('#detailsModal').modal('hide');
			        }
		        }
		    });
		});

		$(document.body).on('change','.store', function() {
								 
            $('.loaderImage').show();                                       
            var store = $(this).val();                  
            var level_1 = $('#level_1').empty();
            var level_2 = $('#level_2').empty();
            var level_3 = $('#level_3').empty();

            if(store == '') 
            {
			    $('.loaderImage').hide();
			    $('<option/>', {
			        value:'',
			        text:'--Select--'
			    }).appendTo(level_1);
			   
				$('#level-2-log').hide();
				$('#level-3-log').hide();
			}
                   
            $.get('{{URL::to("inventory/stock_in/find_level_1")}}/'+$(this).val(), function(response) {
		        if(response.success)
		        {	
		        	$('#cat_log_level').val(response.level);	                	
		            $('.loaderImage').hide();
			        $('<option/>', {
				        value:'',
				        text:'--Select--'
				    }).appendTo(level_1);
			        $('#level-2-log').hide();
				    $('#level-3-log').hide();
				    if(response.log_arr.length==0)
				    {
				        $('#level-1-log').hide();
				        $('#level-2-log').hide();
				        $('#level-3-log').hide();
				        exit();
				    }

			        $.each(response.log_arr, function(id, name){
			            $('<option/>', {
			                value:id,
			                text:name
			            }).appendTo(level_1);
		            });
		 			$('#level-1-log').show();
		                }
		    }, 'json'); 
		});	

		$(document.body).on('change','.level_1', function() {
					//alert();				 
                    $('.loaderImage').show();
                                       
                     var level_1 = $(this).val();
                  
                     var level_2 = $('#level_2').empty();
                     var store = $('#store').val();

                    if(level_1 == '') 
                    {
			            $('.loaderImage').hide();
			            $('<option/>', {
			                value:'',
			                text:'--Select--'
			            }).appendTo(level_2);
			        }
                   var token=store+'-'+$(this).val();
                    $.get('{{URL::to("inventory/stock_in/find_level_2")}}/'+token,               		
                    function(response) {
		                if(response.success)
		                {
		                	$('#cat_log_level').val(response.level);
		                    $('.loaderImage').hide();
			                    $('<option/>', {
				                        value:'',
				                        text:'--Select--'
				                }).appendTo(level_2);

				                if(response.log_arr.length==0)
				                {
				                	$('#level-2-log').hide();
				                	$('#level-3-log').hide();
				                	exit();
				                }

			                    $.each(response.log_arr, function(id, name){                  	 

			                        $('<option/>', {
			                            value:id,
			                            text:name
			                        }).appendTo(level_2);
		                        });
		 					$('#level-2-log').show();
		                }
		            }, 'json'); 
		});	

		$(document.body).on('change','.level_2', function() {
					//alert();				 
                    $('.loaderImage').show();
                                       
                     var level_2 = $(this).val();                  
                     var level_3 = $('#level_3').empty();
                     var level_1 = $('#level_1').val();
                     var store = $('#store').val();

                    if(level_2 == '') 
                    {
			            $('.loaderImage').hide();
			            $('<option/>', {
			                value:'',
			                text:'--Select--'
			            }).appendTo(level_3);
			        }
                   var token=store+'-'+level_1+'-'+$(this).val();
                    $.get('{{URL::to("inventory/stock_in/find_level_3")}}/'+token,               		
                    function(response) {
		                if(response.success)
		                {
		                	$('#cat_log_level').val(response.level);
		                    $('.loaderImage').hide();
			                    $('<option/>', {
				                        value:'',
				                        text:'--Select--'
				                }).appendTo(level_3);

				                if(response.log_arr.length==0)
				                {				                	
				                	$('#level-3-log').hide();
				                	exit();
				                }

			                    $.each(response.log_arr, function(id, name){                  	 

			                        $('<option/>', {
			                            value:id,
			                            text:name
			                        }).appendTo(level_3);
		                        });
		 					$('#level-3-log').show();
		                }
		            }, 'json'); 
		});		 

		$(document.body).on('change','.warehouse2', function() {
									 
                    $('.loaderImage').show();
                     var row = $(this).attr('row');                   
                     var warehouse = $(this).val();
                     
                     var store = $('#store2_'+row).empty();

                    if(warehouse == '') 
                    {
			            $('.loaderImage').hide();
			            $('<option/>', {
			                value:'',
			                text:'--Select--'
			            }).appendTo(store);
			        }
                   
                    $.get('{{URL::to("store/find_store")}}/'+$(this).val(), function(response) {
		                if(response.success)
		                {
		                	
		                    $('.loaderImage').hide();
			                    $('<option/>', {
				                        value:'',
				                        text:'--Select--'
				                }).appendTo(store);

			                    $.each(response.store_arr, function(id, name){                  	 

			                        $('<option/>', {
			                            value:id,
			                            text:name
			                        }).appendTo(store);
		                        });      		           

		                             		                
		 
		                }
		            }, 'json'); 
		});	

		$(document.body).on('click','.storeSel', function() {

			var item_id = $(this).attr('id');
			var row = $(this).attr('row'); 
            var qc_no = $('#qc_no').val();
            var qc_quantity = $('#qc_'+row).val();
            $.ajax({
		        type:'GET',
		        url:'{{URL::to("inventory/stock_in/store_assign","")}}/'+$(this).attr('id'),
		        data: {item_id:item_id,qc_no:qc_no,qc_quantity:qc_quantity,row:row
		               },
		        success:function(response)
		        {		        	
		        	if(response==2)
		        	{
		        		alertify.error('First Insert Serial No');
		        		$('#hide_div').hide();
		        		exit();
		        	}
		        	else
		        	{			        	
			        	$("#store_selt").html(response); 
			        	$('#detailsModal2').modal('show');
			        	$('#hide_div').show();
			        	$('#level-1-log').hide();
			        	$('#level-2-log').hide();
			        	$('#level-3-log').hide();
		        	}		        	
		        }
		    });        
		});	

		$(document.body).on('click','#assign_to_store', function() {		
	    	
	    	
	    	var serial_list = $('#serial_1').val();	    	
	    	var sel_si_list = $('#sel_si_list').val();
	    	var sel_si_list = sel_si_list.split(",");
	    	var store_id = $('#store').val();
	    	var quantity = parseInt($('#store_qty').val());	    	
	    	var qc_no = $('#qc').val();
	    	var item_id = $('#item_id').val();
	    	var total_qty = parseInt($('#item_total_qty').val());	    	
	    	var store_text = $('#store :selected').text();
	    	var enterd_qty = parseInt($('#enterd_qty').val());
	    	var row = parseInt($('#row').val());
	    	var level = parseInt($('#cat_log_level').val());

	    	if(level==1)
	    	{
	    		var level_1 = $('#level_1').val();
	    		var level_1_text = $('#level_1 :selected').text();
	    		if(level_1=='')
		    	{
		    		alertify.error('Please Select Level 1');
		    		exit();
		    	}
	    		var level_2 = '';
	    		var level_2_text ='';
	    		var level_3 ='';
	    		var level_3_text = '';

	    	}

	    	if(level==2)
	    	{
	    		var level_1 = $('#level_1').val();
	    		var level_1_text = $('#level_1 :selected').text();
	    		var level_2 = $('#level_2').val();
	    		var level_2_text = $('#level_2 :selected').text();
	    		if(level_1=='')
		    	{
		    		alertify.error('Please Select Level 1');
		    		exit();
		    	}
		    	else if(level_2=='')
		    	{
		    		alertify.error('Please Select Level 2');
		    		exit();
		    	}

	    		var level_3 ='';
	    		var level_3_text = '';
	    	}

	    	if(level==3)
	    	{
	    		var level_1 = $('#level_1').val();
	    		var level_1_text = $('#level_1 :selected').text();
	    		var level_2 = $('#level_2').val();
	    		var level_2_text = $('#level_2 :selected').text();
	    		var level_3 = $('#level_3').val();
	    		var level_3_text = $('#level_3 :selected').text();
	    		if(level_1=='')
		    	{
		    		alertify.error('Please Select Level 1');
		    		exit();
		    	}
		    	else if(level_2=='')
		    	{
		    		alertify.error('Please Select Level 2');
		    		exit();
		    	}
		    	else if(level_2=='')
		    	{
		    		alertify.error('Please Select Level 2');
		    		exit();
		    	}
	    	}

		
	    	if(store_id=='')
	    	 {
	    		alertify.error('Please Select Store');
	    		exit();
	    	}
	    	else if(quantity=='' || quantity==0 )
	    	 {
	    		alertify.error('Please Enter Quantity');
	    		exit();
	    	}
	    	else if(serial_list=='' )
	    	{
	    		alertify.error('Please Enter Serial no');
	    		exit();
	    	}
			else if(total_qty<quantity)
			 {
				alertify.error('Quntity is greater Than QC quantity');
				exit();				
			}		 

			var specialChars = "<>@!#$%^&*()_+[]{}?:;|'\"\\,./~`=";
			var check = function(string)
			{
			    for(i = 0; i < specialChars.length;i++){
			        if(string.indexOf(specialChars[i]) > -1){
			            return true
			        }
			    }
			    return false;
			}
			var specialChars2 = "<>@!#$%^&*()_+[]{}?:;|'\"\\-./~`=";
			var check2 = function(string){
			    for(i = 0; i < specialChars2.length;i++){
			        if(string.indexOf(specialChars2[i]) > -1){
			            return true
			        }
			    }
			    return false;
			}
			function isInArray(value, array) {
			  return array.indexOf(value) > -1;
			}

			if(check(serial_list) == false)
			{
			    var list= serial_list.split('-');
				if(list!=serial_list)
				{
					if(list.length!=2)
					{
						alertify.error('Please Enter in Format (1-5)');
						exit();
					}
					else if(parseInt(list[1])<parseInt(list[0]))
					{
						alertify.error('Please Enter in Format (1-5)');
						exit();
					}
					else if((parseInt(list[1])-parseInt(list[0])+1)>quantity)
					{
						alertify.error('You Serial No list is Greater Than Quantity');
						exit();
					}
					else if((parseInt(list[1])-parseInt(list[0])+1)!=quantity)
					{
						alertify.error('You Serial No list is Not Equal to Given Quantity');
						exit();
					}
					else
					{
						
						var new_list=[];
						
						for (var k =0; k <= parseInt(list[1])-parseInt(list[0]); k++) {
							if(k==0)
							{
								if(isInArray(list[0],sel_si_list))
								{
									
									alertify.error('This Serial No '+list[0]+' is Previously Selected');
									exit();
								}
								
								new_list.push(parseInt(list[0]));
							}
							else
							{	
								var t=list[0]+k;
								if(isInArray(t,sel_si_list))
								{
									alertify.error('This Serial No '+t+' is Previously Selected');
									exit();
								}
																				
								new_list.push(parseInt(list[0])+k);						
							}
						}

						var list = new_list.slice();
					}	
			 		
				}
				else if(isInArray(serial_list,sel_si_list))
				{
					alertify.error('This Serial No is Peviously Selected');
					exit();
				}	
				
				else if(quantity!=1)
				{
					alertify.error('Enter Serial No Properly,Quantity does not Match with serial no');
				    exit();
				}
				else if(list>total_qty)
				{
					alertify.error('Serial No is not in List');
				    exit();
				}


			}
			else if(check2(serial_list) == false)
			{
			   var list= serial_list.split(',');
			   if(list.length>quantity){
				   alertify.error('You Serial No list is Greater Than Quantity');
				   exit();
			   }
			   for(var i=0;i<list.length;i++)
			   {
			   	if(list[i]>total_qty)
			   	{
			   		alertify.error('Serial No '+list[i]+' is not in List');
				    exit();
			   	}
			   	else if(isInArray(list[i],sel_si_list))
			   	{
			   		alertify.error('This Serial No is Peviously Selected');
					exit();
			   	}	
			   	for(var j=0;j<list.length;j++)
			   	{
			   		if(i==j)
			    		continue;
			   		if(list[j]==list[i])
			   		{
			   			alertify.error('Duplicate Serial Select');
				        exit();
			   		}	
			   	}
			   }
			}		
			else
			{				
				alertify.error('Your string contains illegal characters.'); 
				exit();
			}
		

			if( store_id && quantity  && item_id)
	    	{            
	            $.ajax({
			        type:'GET',
			        url:'{{URL::to("inventory/stock_in/serial_store_assign","")}}/'+$(this).attr('id'),
			        data: {item_id:item_id,qc_no:qc_no,store_id:store_id,list:list,total_qty:total_qty,quantity:quantity,level:level,level_1:level_1,level_2:level_2,level_3:level_3
			               },
			        success:function(response)
			        {
			        	
			        	if(response.success)
	            		{
	            		
	            		$("#store").val("");
	            		$("#store_qty").val("");
	            		$("#serial_1").val("");
	            		$('#level-1-log').hide();
			        	$('#level-2-log').hide();
			        	$('#level-3-log').hide();
	            		if(sel_si_list[0]=='')
	            			           			
	            		    var new_sl_list = list.slice();
	            		else		
	            			var new_sl_list = sel_si_list.concat(list);
	            	
	            		if(total_qty==new_sl_list.length)
	            		{
	            			
	            			$("#store").prop("disabled", true);
	            			$("#store_qty").prop("disabled", true);
	            			$("#serial_1").prop("disabled", true);
	            			$("#assign_to_store").prop("disabled", true);
	            			$('#tik_mark_check_'+row).show();
	            			$('#level-1-log').hide();
				        	$('#level-2-log').hide();
				        	$('#level-3-log').hide();

	            		}

	            		if(level==0)
	            		{	            			
	            			var location='-';
	            		}
	            		if(level==1)
	            		{	            			
	            			var location=level_1_text;
	            		}
	            		if(level==2)
	            		{	            			
	            			var location=level_1_text+'-'+level_2_text;
	            		}
	            		if(level==3)
	            		{	            			
	            			var location=level_1_text+'-'+level_2_text+'-'+level_3_text;
	            		}	
	            		new_sl_list.toString();
	            		$('#sel_si_list').val(new_sl_list);
	            		/*var ins_id=response.ins_id;
	            		ins_id='del_'+ins_id;*/

	            		$("#add_row").append('<tr><td>'+store_text+'</td>'+'<td>'+location+'</td>'+'<td>'+quantity+'</td>'+'<td>'+serial_list+'</td>'+'<td><a  id="'+response.ins_id+'"  class="del2"><i class="fa fa-trash"></i></td></tr>');
	            		for (var i = 0; i <list.length ; i++) 
	            		{	            			
	            			$("#si_"+list[i]).addClass("selected_serial");
	            		}
	            	}	        	
			        }
			    });  
		    }      
		});	

	    $(document.body).on('click','#assign_to_store2', function() {
		   
	    	var store_id = $('#store').val();
	    	var quantity = parseInt($('#store_qty').val());	    	
	    	var qc_no = $('#qc').val();
	    	var item_id = $('#item_id').val();
	    	var total_qty = parseInt($('#item_total_qty').val());	    	
	    	var store_text = $('#store :selected').text();
	    	var enterd_qty = parseInt($('#enterd_qty').val());
	    	var row = parseInt($('#row').val());
	    	var level = parseInt($('#cat_log_level').val());	    	
	    	
	    	if(level==1)
	    	{
	    		var level_1 = $('#level_1').val();
	    		var level_1_text = $('#level_1 :selected').text();
	    		var level_2 = '';
	    		var level_2_text ='';
	    		var level_3 ='';
	    		var level_3_text = '';
	    		if(level_1=='')
		    	{
		    		alertify.error('Please Select Level 1');
		    		exit();
		    	}	    	

	    	}

	    	if(level==2)
	    	{
	    		var level_1 = $('#level_1').val();
	    		var level_1_text = $('#level_1 :selected').text();
	    		var level_2 = $('#level_2').val();
	    		var level_2_text = $('#level_2 :selected').text();
	    		var level_3 ='';
	    		var level_3_text = '';
	    		if(level_1=='')
		    	{
		    		alertify.error('Please Select Level 1');
		    		exit();
		    	}
		    	else if(level_2=='')
		    	{
		    		alertify.error('Please Select Level 2');
		    		exit();
		    	}		    	
	    	}

	    	if(level==3)
	    	{
	    		var level_1 = $('#level_1').val();
	    		var level_1_text = $('#level_1 :selected').text();
	    		var level_2 = $('#level_2').val();
	    		var level_2_text = $('#level_2 :selected').text();
	    		var level_3 = $('#level_3').val();
	    		var level_3_text = $('#level_3 :selected').text();
	    		if(level_1=='')
		    	{
		    		alertify.error('Please Select Level 1');
		    		exit();
		    	}
		    	else if(level_2=='')
		    	{
		    		alertify.error('Please Select Level 2');
		    		exit();
		    	}
		    	else if(level_2=='')
		    	{
		    		alertify.error('Please Select Level 2');
		    		exit();
		    	}
	    	}
			
	    	if(store_id=='')
	    	{
	    		alertify.error('Please Select Store');
	    		exit();
	    	}
	    	else if(quantity=='' || quantity==0 )
	    	 {
	    		alertify.error('Please Enter Quantity');
	    		exit();
	    	}
	    
			else if(total_qty<quantity)
			 {
				alertify.error('Quntity is greater Than MRR quantity');
				exit();				
			}
			else if(total_qty<quantity+enterd_qty)
			 {
				alertify.error('This Quntity  and Previously added together greater Than MRR quantity');
				exit();				
			}

			if(store_id && quantity && qc_no && item_id)
	    	{            
	            $.ajax({
			        type:'GET',
			        url:'{{URL::to("inventory/stock_in/serial_store2_assign","")}}/'+$(this).attr('id'),
			        data: {item_id:item_id,qc_no:qc_no,store_id:store_id,total_qty:total_qty,quantity:quantity,level:level,level_1:level_1,level_2:level_2,level_3:level_3
			               },
			        success:function(response)
			        {
			        	
			        	if(response.success)
	            		{
	            		
	            		$("#store").val("");
	            		$("#store_qty").val("");
	            		$('#level-1-log').hide();
			        	$('#level-2-log').hide();
			        	$('#level-3-log').hide();
	            
	            		var new_no=(enterd_qty+quantity);
	            		
	            		if(total_qty==new_no)
	            		{
	            			
	            			$("#store").prop("disabled", true);
	            			$("#store_qty").val("");
	            			$("#store_qty").prop("disabled", true);	            			
	            			$('#level-1-log').hide();
				        	$('#level-2-log').hide();
				        	$('#level-3-log').hide();
	               			$("#assign_to_store2").prop("disabled", true);
	               			$('#tik_mark_check_'+row).show(); 
	            		}	
	            		
	            		var ins_id=response.ins_id;
	            		ins_id='del_'+ins_id;
	            		if(level==0)
	            		{	            			
	            			var location='-';
	            		}
	            		if(level==1)
	            		{	            			
	            			var location=level_1_text;
	            		}
	            		if(level==2)
	            		{	            			
	            			var location=level_1_text+'-'+level_2_text;
	            		}
	            		if(level==3)
	            		{	            			
	            			var location=level_1_text+'-'+level_2_text+'-'+level_3_text;
	            		}
	            		

	            		$("#add_row2").append('<tr id="'+ins_id+'"><td>'+store_text+'</td>'+'<td>'+location+'</td>'+'<td>'+quantity+'</td>'+'<td><a  id="'+response.ins_id+'"  class="del" qty="'+quantity+'"><i class="fa fa-trash"></i></td></tr>');
	            		$('#enterd_qty').val(new_no);
	            		
	            	    }	        	
			        }
			    });  
		    } 
		    else
		    alert('hi');     		 


	});
	

    });
</script>
		

@stop
