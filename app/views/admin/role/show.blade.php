@extends('admin.layouts.default')

@section('content')

	@include('admin.role.particles.subMenu')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th style='width: 10%'>Role Name</th>			
				<th style='width: 50%'>Module & Sub-Module</th>
				<th style='width: 25%'>Access</th>				
			</tr>

			<?php

				//Pick Selected Accesses
				$selected_accesses = [];
				$accesses = Permission::where('name', 'NOT LIKE', '%.%')->get();
				foreach($accesses as $access) :
					$this_access = PermissionRole::whereRole_id($role->id)->wherePermission_id($access->id)->count();
					if($this_access > 0) :
						$selected_accesses[] = $access->id;
					endif;	
				endforeach;	

				//Pick Selected Module
				
				$modules = Permission::where('name', 'LIKE', '%module%')->get();					

			?>

			<tr class="{{ Esm::updatedRow('id', $role->id) }}">
				<td>{{ link_to_route('admin.role.show', $role->name, $role->id, ['class' => 'link-type-c']) }}</td>						
				<td class='align-left'>
					<ul class='list-type-a'>
						@foreach($modules as $module)

							<?php
								$module_id = $module->id;
								$module_exist = PermissionRole::whereRole_id($role->id)->wherePermission_id($module_id)->count();
							?>

								@if($module_exist > 0)	

									<?php
										$pos = strpos($module->name, '.');
										$identifier = substr($module->name, $pos+1);
										$sub_modules = Permission::where('name', 'LIKE', $identifier . '%')
													->Where('name', 'NOT LIKE', '%module%')->get();
									?>							

									<li>
										<span class='btn btn-type-e'>
											{{ $module->display_name }}
										</span>

										@foreach($sub_modules as $sub_module)

											<?php
												$sub_module_id = $sub_module->id;
												$sub_module_exist = PermissionRole::whereRole_id($role->id)->wherePermission_id($sub_module_id)->count();
											?>

											@if($sub_module_exist > 0)
												<span class='btn btn-type-f'>
													{{ $sub_module->display_name }}
												</span>
											@endif

										@endforeach
									</li>

								@endif

						@endforeach
					</ul>
				</td>
				<td>
					@if(count($selected_accesses) > 0)
						@foreach($selected_accesses as $selected_access)
							<span class='btn type-a' style='cursor:default'>
								{{ Permission::whereId($selected_access)->pluck('display_name') }}
							</span>	
						@endforeach
					@endif
				</td>	
			</tr>					

		</table>

	</div> <!-- end panel -->

@stop