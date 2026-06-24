@extends('store_module.layouts.default')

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

			@include('store_module.store_req.form_approve')    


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
                     
                </div>
                <div class="modal-footer">                   
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>                  
        </div>            
    </div>	

    <div class="modal fade" id="passModal" role="dialog">
        <div class="modal-dialog modal-md"">              
            <div class="modal-content">
                <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                      <h4 class="modal-title">Enter Password</h4>
                </div>
                <div class="modal-body" id="tab">                      
                    Password: <input type="password" name="" id="pass">
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-primary" id="submit_pass" data-dismiss="modal">Submit</button>                   
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>                  
        </div>            
    </div>  

    <div class="modal fade" id="passModal2" role="dialog">
        <div class="modal-dialog modal-md"">              
            <div class="modal-content">
                <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                      <h4 class="modal-title">Enter Password</h4>
                </div>
                <div class="modal-body" id="tab">                      
                    Password: <input type="password" name="" id="pass_forward" class="form-group">
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-primary" id="submit_pass_forward" data-dismiss="modal">Submit</button>                   
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>                  
        </div>            
    </div> 	
		

<script type="text/javascript">
	
	$(document).ready(function() {	

    $(document.body).on('click','#backward', function() {         
      $('#passModal').modal('show'); 
       $("#pass").val("");        
    });

    $(document.body).on('click','#submit_pass', function() {
      
      var master_id = $('#master_id').val();
      var pass = $('#pass').val();        
      var comment = $('#comment').val();
      if(comment=='')
      {
        alertify.error('Your Have to Enter a Comment');
        exit();
      }
      else if(pass==''){
        alertify.error('Enter Password');
        exit();
      }
      $('#passModal').modal('hide');          
      
      if(pass && comment)
            {
              $.ajax({
                type:'GET',
                url:'{{URL::to("store/sr_backward","")}}/'+master_id,
                data: {pass:pass,comment:comment,master_id:master_id
                       },
                success:function(response)
                {   
                  if(response==1)
                  {
                    alertify.success('Password Not Match');     
                  }
                  else if(response==2)
                  {
                    alertify.success('Successfull'); 
                    $('#passModal').modal('hide');
                    window.location="{{URL::to('store/sr')}}";  
                  }
              

                }
            });       
          }     
    });

    $(document.body).on('click','#forward', function() {         
      $('#passModal2').modal('show');          
          $("#pass_forward").val("");     
    });

    $(document.body).on('click','#submit_pass_forward', function() {
      
      var master_id = $('#master_id').val();
      var pass = $('#pass_forward').val();        
      var comment = $('#comment').val();

      if(comment=='')
      {
        alertify.error('Your Have to Enter a Comment');
        exit();
      }
      else if(pass==''){
        alertify.error('Enter Password');
        exit();
      }
      $('#passModal').modal('hide');          
      
      if(pass && comment)
            {
              $.ajax({
                type:'GET',
                url:'{{URL::to("store/sr_forward","")}}/'+master_id,
                data: {pass:pass,comment:comment,master_id:master_id
                       },
                success:function(response)
                {   
                  if(response==1)
                  {
                    alertify.error('Password Not Match');     
                  }
                  else if(response==2)
                  {
                    alertify.success('Successfull'); 
                    $('#passModal').modal('hide');
                    window.location="{{URL::to('store/sr')}}"; 
                  }
              

                }
            });       
          }     
    });

		

    });
</script>
		

@stop
