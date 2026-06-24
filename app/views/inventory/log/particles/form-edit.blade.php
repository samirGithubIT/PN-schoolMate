<div class='form-group'>
	{{ Form::label('name', 'Name', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::text('name', $edt_rslt->name, ['class' => 'form-control']) }}	
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div>

<div class='form-group'>
	{{ Form::label('last_log_label', 'Last Log', ['class' => 'col-sm-2 align-r','id'=>'last_log_label']) }}

	<div class='col-sm-10'>
		@if($edt_rslt->last_log==0)
			{{ Form::radio('last_log', '1') }}Yes
	        {{ Form::radio('last_log', '0', true) }} No
        @else
        	{{ Form::radio('last_log', '1',true) }}Yes
            {{ Form::radio('last_log', '0') }} No
        @endif    
	</div>
</div> 


<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> 