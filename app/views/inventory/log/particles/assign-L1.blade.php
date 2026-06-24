@section('stylesheet')
	<style type="text/css">
		.checkbox-inline { margin: 0px 10px 0px 0px !important; }
	</style>
@stop

<div class='form-group'>

	{{ Form::hidden('id', $store->id) }}
	{{ Form::label('name', 'Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', $store->name, ['class' => 'form-control','readonly'=>'true']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> 

<div class='form-group'>
	{{ Form::label('store', 'Catalog', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
	

		@foreach($catalog_all as $catlog)
			<?php $assigned_list_count=AssignedCatelogL1::whereStore_id($store->id )->whereCatelog_id($catlog->id)->count();?>
			@if($assigned_list_count==0)
			<div class='col-sm-2'>
			{{ Form::checkbox('catelog-'.$catlog->id, $catlog->id, NULL, ['class' => 'checkbox-inline']) }}{{$catlog->name}}
			</div>
			@else
			<div class='col-sm-2'>
				{{ Form::checkbox('catelog-'.$catlog->id, $catlog->id, NULL, ['class' => 'checkbox-inline','checked'=>'true']) }}{{$catlog->name}}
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