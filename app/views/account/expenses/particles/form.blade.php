<table class="table table-bordered">
	<tbody>
		<tr>
			<td>Chart of Account</td>
			<td>Date</td>
			<td>Vouchar No</td>
			<td>Particular Head</td>
		</tr>

		<tr>
			<td>
				{{ Form::select('sector_list',[''=>'-Please Select-','8'=>'Cash Hand','9'=>'BankSCB-122'],null, ['class' => 'form-control', 'placeholder' => 'Enter Chart of Account','required'=>'required']) }}
				{{ $errors->first('sector_list', '<i>:message</i>') }}
			</td>
			<td>
				{{-- {{ Form::date('date', NULL, ['class' => 'form-control datepicker', 'placeholder' => 'Enter Date']) }} --}}
				<input type="date" name="date" class="form-control" placeholder="Enter Date" required>

				{{ $errors->first('date', '<i>:message</i>') }}
			</td>
			<td>
				{{ Form::text('vouchar', $vouchar, ['class' => 'form-control', 'placeholder' => 'Enter Vouchar','required'=>'required','readonly'=>true]) }}
				{{ $errors->first('vouchar', '<i>:message</i>') }}
			</td>
			<td>
				{{ Form::text('particular_head', null, ['class' => 'form-control', 'placeholder' => 'Enter Particular Head','required'=>'required']) }}
				{{ $errors->first('particular_head', '<i>:message</i>') }}
			</td>
		</tr>
	</tbody>
</table>
<br>

<table class="table table-bordered">
	<thead>
		<tr>
			<td>
				{{-- {{ Form::label('name', 'Name', ['class' => 'col-sm-2 align-r']) }} --}}
				{{ Form::select('sector_id_show', $sector_lists,null, ['class' => 'form-control','id'=>'sector_id', 'placeholder' => 'Enter Chart of Account']) }}
			</td>
			<td>
				{{ Form::text('particular_des_show', null, ['class' => 'form-control','id'=>'particular_des', 'placeholder' => 'Particular Description']) }}
			</td>
			<td>
				{{ Form::text('amount_show', null, ['class' => 'form-control', 'id'=>'amount', 'placeholder' => 'Enter Amount']) }}
			</td>
			<td>
				{{ Form::button('Add', ['class' => 'btn btn-primary','id'=>'save']) }}
			</td>
		</tr>
	</thead>
	<tbody id="expenses_container">
	</tbody>
</table>
<br>
<div class='form-group'>
	<div class='col-sm-12'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary pull-right']) }}
	</div>
</div> <!-- end form-group -->  

@push('scripts')
<script>
	$(document).ready(function(){
		var count=1;
		$('#save').click(function(){
			var amount=$('#amount').val();
			var sector_id=$('#sector_id').val();
			var sector_text=$('#sector_id option:selected').text();
			var particular_des=$('#particular_des').val();
			if($.isNumeric(amount)==false || amount<1){
				alert('Please Enter Valid Amount.');
				return false;
			}
			if(sector_id==""){
				alert('Please select chart of acount');
				return false;
			}
			if(particular_des==""){
				alert('Please enter particular description.');
				return false;
			}
			count=count+1;
			var html_code="<tr id='row"+count+"'>";
			 	html_code+="<td><input type='hidden' class='form-control' name='sector_id_"+count+"' value='"+sector_id+"' readonly>  <input type='hidden' class='form-control' name='sector[]' value='"+count+"' readonly>  <input type='text' class='form-control' name='' value='"+sector_text+"' readonly></td>";
			 	html_code+="<td><input type='text' class='form-control' name='particular_des_"+count+"' value='"+particular_des+"' readonly></td>";
			 	html_code+="<td><input type='text' class='form-control amount' name='amount_"+count+"' value='"+amount+"' readonly></td>";
				html_code+="<td><button type='button' class='btn btn-danger remove' data-row='row"+count+"'><i class='fa fa-trash' style='color:#fff'></i></button></td>";
				html_code+="</tr>";

			$('#expenses_container').append(html_code);

			$('#sector_id').val('');
			$('#amount').val('');
			$('#particular_des').val('');

		});

		$(document).on('click','.remove',function(){
			var del_row=$(this).data("row");
			$('#'+del_row).remove();
		});
	});
</script>	
@endpush






