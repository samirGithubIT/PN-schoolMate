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

			<?php
				$access_exist = PermissionRole::whereRole_id($role->id)->wherePermission_id($access->id)->count();
			?>

			@if($access_exist >0)
				<p>
					{{ Form::checkbox($access->id, $access->id, true) }}
					{{ $access->display_name }}
				</p>
			@else
				<p>
					{{ Form::checkbox($access->id, $access->id) }}
					{{ $access->display_name }}
				</p>
			@endif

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

					$module_exist = PermissionRole::whereRole_id($role->id)->wherePermission_id($module->id)->count();

					$pos = strpos($module->name, '.');
					$identifier = substr($module->name, $pos+1);
					$sub_modules = Permission::where('name', 'LIKE', $identifier . '%')
											->Where('name', 'NOT LIKE', '%module%')->get();

				?>


				<tr>
					@if($module_exist > 0)
						<td>{{ Form::checkbox($module->id, $module->id, true, ['class' => 'module']) }}</td>
					@else
						<td>{{ Form::checkbox($module->id, $module->id, NULL, ['class' => 'module']) }}</td>
					@endif
				
					<td class='align-left'>{{ $module->display_name }}</td>
					<td class='align-left checkbox-group'>
						@if($module_exist > 0)
							@foreach($sub_modules as $sub_module)
								<?php
									$submodule_exist = PermissionRole::whereRole_id($role->id)->wherePermission_id($sub_module->id)->count();
								?>

								@if($submodule_exist > 0)
									<p class='width-a'>
										{{ Form::checkbox($sub_module->id, $sub_module->id, true, ['class' => 'submodule']) }}
										{{ $sub_module->display_name }}
									</p>
								@else
									<p class='width-a'>
										{{ Form::checkbox($sub_module->id, $sub_module->id, NULL, ['class' => 'submodule']) }}
										{{ $sub_module->display_name }}
									</p>
								@endif
							@endforeach
						@else
							@foreach($sub_modules as $sub_module)
								<p class='width-a'>
									{{ Form::checkbox($sub_module->id, $sub_module->id, NULL, ['class' => 'submodule']) }}
									{{ $sub_module->display_name }}
								</p>
							@endforeach
						@endif
						
						@if($module_exist > 0)
							<div class='opacity-cover' style='display: none'></div> 
						@else
							<div class='opacity-cover'></div> 									
						@endif	
					</td>
				</tr>
			@endforeach	    				

		</table>
	</div>
</div> <!-- end form-group -->

@if(isset($role->id))
	{{ Form::hidden('id', $role->id) }}
@endif	

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->