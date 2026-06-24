<div class='form-group'>
	{{ Form::label('inventory_id', 'Inventory Item', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('inventory_id', $inventory_lists, NULL, ['class' => 'form-control']) }}
		{{ $errors->first('inventory_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('date', 'Date', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('date', NULL, ['class' => 'form-control datepicker', 'placeholder' => 'Enter purchased date']) }}
		{{ $errors->first('date', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('quantity', 'Quantity', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('quantity', NULL, ['class' => 'form-control', 'id' => 'quantity','placeholder' => 'Enter the quantity', 'onkeyup' => 'calTotalCost()']) }}
		{{ $errors->first('quantity', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('per_unit_price', 'Unit Price ( Tk )', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('per_unit_price', NULL, ['class' => 'form-control', 'id' => 'unit-price','placeholder' => 'Enter per unit price', 'onkeyup' => 'calTotalCost()']) }}
		{{ $errors->first('per_unit_price', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('total_cost', 'Total Cost ( Tk )', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('total_cost', NULL, ['class' => 'form-control', 'id' => 'total-cost','readonly' => true]) }}
		{{ $errors->first('total_cost', '<i>:message</i>') }}
	</div>
</div> <!-- end from-group -->

@if(isset($icost->id))
	{{ Form::hidden('id', $icost->id) }}
@endif

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->