@section('stylesheet')
	<style type="text/css">
		.checkbox-inline { margin: 0px 10px 0px 0px !important; }
	</style>
@stop

<div class='form-group'>

	{{ Form::hidden('store_id', $ass_level_2->store_id) }}
	{{ Form::hidden('level_1_id', $ass_level_2->level_1_catelog_id) }}
	{{ Form::hidden('level_2_id', $ass_level_2->level_2_catelog_id) }}
	{{ Form::hidden('id', $ass_level_2->id) }}

	{{ Form::label('name', 'Store', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::text('name', $ass_level_2->store->name, ['class' => 'form-control','readonly'=>'true']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> 

<div class='form-group'>
	
	{{ Form::label('cat1_label', 'Level-1 Catelog', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::text('cat1', $ass_level_2->catelog1->name, ['class' => 'form-control','readonly'=>'true']) }}
		{{ $errors->first('cat1', '<i>:message</i>') }}
	</div>
</div>

<div class='form-group'>
	
	{{ Form::label('cat1_label2', 'Level-2 Catelog', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::text('cat2', $ass_level_2->catelog2->name, ['class' => 'form-control','readonly'=>'true']) }}
		{{ $errors->first('cat2', '<i>:message</i>') }}
	</div>
</div>

<div class='form-group'>
	{{ Form::label('catelog-3', 'Catalog Lavel 2', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>

		@foreach($catalog_all as $catlog)	

			<?php $assigned_list_count=AssignedCatelogL3::whereStore_id($ass_level_2->store_id)->whereLevel_1_catelog_id($ass_level_2->level_1_catelog_id)->whereLevel_2_catelog_id($ass_level_2->level_2_catelog_id)->whereLevel_3_catelog_id($catlog->id)->count();?>
			
			@if($assigned_list_count==0)
			<div class='col-sm-2'>
			{{ Form::checkbox('catelog-3-'.$catlog->id, $catlog->id, NULL, ['class' => 'checkbox-inline']) }}{{$catlog->name}}
			</div>
			@else
			<div class='col-sm-2'>
				{{ Form::checkbox('catelog-3-'.$catlog->id, $catlog->id, NULL, ['class' => 'checkbox-inline','checked'=>'true']) }}{{$catlog->name}}
			</div>
			@endif			
		@endforeach
	</div>
</div>



<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div>