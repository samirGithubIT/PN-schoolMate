@section('stylesheet')
	<style type="text/css">
		.checkbox-inline { margin: 0px 10px 0px 0px !important; }
	</style>
@stop

<div class='form-group'>

	{{ Form::hidden('id', $warehouse->id) }}
	{{ Form::label('name', 'Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', $warehouse->name, ['class' => 'form-control','readonly'=>'true']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> 

<div class='form-group'>
	{{ Form::label('store', 'Store', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
	

		@foreach($store_all as $store)
			<?php $assigned_list_count=AssignedStore::whereWarehouse_id($warehouse->id )->whereStore_id($store->id)->count();?>
			@if($assigned_list_count==0)
			<div class='col-sm-2'>
			{{ Form::checkbox('store-'.$store->id, $store->id, NULL, ['class' => 'checkbox-inline']) }}{{$store->name}}
			</div>
			@else
			<div class='col-sm-2'>
				{{ Form::checkbox('store-'.$store->id, $store->id, NULL, ['class' => 'checkbox-inline','checked'=>'true']) }}{{$store->name}}
			</div>
			@endif
		@endforeach	 


	</div>
</div>	





<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->   