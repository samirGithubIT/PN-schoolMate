@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
			<h4 class="panel-title">Template Assign Form</h4>
		</div>

	    {{ Form::open(['route' => 'setting.idtemplate.store', 'method' => 'post']) }}

	    	<div class='form-group'>
	    		{{ Form::label('students_list', 'Template List', ['class' => 'col-sm-2 align-r']) }}

	    		<div class='col-sm-10'>
	    			<table class='table table-bordered null-odd-even'>

						<tr>
							<th>#</th>
							<th>Template Name</th>
							<th style="width: 50px">View</th>
							<th>Status</th>
						</tr>

						@foreach($templates as $template)
						<?php 
						$checked = false; 
						if ($template->status == 1) {
							$checked = true; 
						}
						?>
							<tr>
								<td>{{ Form::checkbox('academicinfo[]', $template->id, $checked, ['class' => 'action-type-a chkTrt']) }}</td>
								<td>{{ $template->template_name }}</td>
								<td>
									<?php
										if(isset($template->template_icon)) :
											$photo_path = $template->template_icon;	
										endif;
									?>	
									<img src="{{ $photo_path }}" class='img-type-c'/>
								</td>
								<td>
								@if($template->status == 1)
					    		<h3 class='title-type-b'><span class='green'>Active</span></h3>
					    	@else
					    		<h3 class='title-type-b'><span class='red'>Inactive</span></h3>
					    	@endif
								</td>
							</tr>
						@endforeach

	    			</table>
	    		</div>
	    	</div> <!-- end form-group -->

	    	<div class='form-group'>
	    		<div class='col-sm-offset-2 col-sm-10'>
	    			{{ Form::submit('Submit', ['class' => 'btn btn-primary']) }}
	    		</div>
	    	</div> <!-- end form-group -->

	    {{ Form::close() }}

	</div> <!-- end pnl -->

@stop
@section('javascript')
<script  type="text/javascript" >
	$(function(){
       $('.chkTrt').on('click',function(){
          $('.chkTrt').not(this).prop('checked',false);
       });
    });

</script>
@stop