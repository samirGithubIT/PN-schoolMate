<div class='form-group'>
	{{ Form::label('name', 'Role Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter role name']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('access', 'Access Permission', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10 checkbox-group'>
		@foreach($accesses as $access)
			<p>
				{{ Form::checkbox($access->id, $access->id) }}
				{{ $access->display_name }}
			</p>	
		@endforeach
	</div>
</div> <!-- end form-group -->	    	

<div class='form-group'>
	{{ Form::label('module', 'Module Permission', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		<table class='table table-bordered'>
			<tr>
				<th style='width: 10%'>Add</th>
				<th style='width: 20%'>Module</th>
				<th>Sub-Module</th>
			</tr>

			@foreach($modules as $module)

				<?php

					$pos = strpos($module->name, '.');
					$identifier = substr($module->name, $pos+1);
					$sub_modules = Permission::where('name', 'LIKE', $identifier . '%')->where('name', 'NOT LIKE', '%module%')->get();

				?>


				<tr>
					<td>{{ Form::checkbox($module->id, $module->id, NULL, ['class' => 'module']) }}</td>
					<td class='align-left'>{{ $module->display_name }}</td>
					<td class='align-left checkbox-group'>
						@foreach($sub_modules as $sub_module)
							@if($lastPos = strpos($sub_module->name, '.'))
								@if(substr($sub_module->name, 0, $lastPos) == $identifier)
									<p class='width-a'>
										{{ Form::checkbox($sub_module->id, $sub_module->id, NULL, ['class' => 'submodule']) }}
										{{ $sub_module->display_name }}
									</p>
								@endif
							@endif
						@endforeach
						<div class='opacity-cover'></div> 
					</td>
				</tr>
			@endforeach	    				

		</table>
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->