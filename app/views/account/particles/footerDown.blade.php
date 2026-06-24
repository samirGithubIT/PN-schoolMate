		</div> 

		{{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}
		{{ HTML::script('js/alertify.js') }}
		{{ HTML::script('js/jquery.dataTables.min.js') }}
		{{ HTML::script('js/dataTables.bootstrap.min.js') }}
		

	</body>
	@stack('scripts')
	<script>
		$(document).ready(function(){
			$('#datatable').DataTable();
			
			$('#lateFee').keyup(function(){

				var lateFee=$(this).val();
				if($(this).val()<0 || isNaN(lateFee) || lateFee==''){
					$(this).val(0);
				}
				var lateFee=parseInt($(this).val());
				var totalHidden=parseInt($('#total-hidden').val());
				$('#total').val(lateFee+totalHidden);
			});

			$('.check-box').click(function(){
				if($(this).prop("checked") == true){
					var checkValue=$(this).val();
					var amount_id_name='amount_'+checkValue;
					var amountValue=$("#"+amount_id_name+"").val();
					amountValue=parseInt(amountValue);
					var total=parseInt($('#total').val());
					$('#total').val(amountValue+total);
					
				}
				else{
					var checkValue=$(this).val();
					var amount_id_name='amount_'+checkValue;
					var amountValue=$("#"+amount_id_name+"").val();
					amountValue=parseInt(amountValue);
					var total=parseInt($('#total').val());
					$('#total').val(total-amountValue);
				}
			});

			$('.coa-amount').keyup(function(){
				var current_amount=parseFloat($(this).val());
				if(isNaN(current_amount)){
					$(this).val(0);
				}
				var net_total=0;
                    $( ".coa-amount" ).each(function(index,value) {
                        net_total+=parseFloat($(this).val());
                    });

                    $('#total').val(net_total);
			});





		$('#payslip_class_id').on('change', function() {
		var class_id=$(this).val();
	
		var year=$('#academic_year').val();
		$('.loaderImage').show(); 
		
		$.get('{{url("/account/payslipfilter")}}/'+class_id+'/'+year, function(response) {
				

				if(response.success)
                {
                    var payslip_content = $('#payslip_content').empty();
                    
					$('<option/>', {
                        value:'',
                        text:'Select Payslip'
                    }).appendTo(payslip_content);  
                    
					$.each(response.payslips, function(id, name){
                        $('<option/>', {
                            value:id,
                            text:name
                        }).appendTo(payslip_content);
                    });

					$('.loaderImage').hide();
                }
				
			}, 'json'); 
		
		});

			
		});
	
	</script>
</html>