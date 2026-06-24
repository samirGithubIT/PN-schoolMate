@extends('student.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class='search-filter'>
			{{ Form::open(['route' => 'student.updatebasic.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}

				{{ Form::select('academic_year', $year_lists, NULL, ['class' => 'form-control']) }}

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div> <!-- end serach-filter -->		

		<table class='table table-bordered'>

			<tr>
				<th>Academic Year</th>	
				<th>Class</th>	
				<th>Department</th>			
				<th>Section</th>	
				<th>Total Students</th>												
				<th colspan='2'>Basic Info</th>
				<th colspan='2'>Guardian Info</th>	
				<th colspan='2'>Address Info</th>	
				<th colspan='2'>Medical Info</th>	
				<th colspan='2'>ID Card Info</th>
				<th>Photo</th>													
			</tr>

			@foreach($classes as $class)

				<?php 
					$class_departments = ClasseDepartment::whereClasse_id($class->id)->orderBy('department_id')->get();				
					$departments_count = $class->classedepartments->count();
				?>

				@if($departments_count > 0)	
					@foreach($class_departments as $class_department)				

						<?php 
							$class_sections = ClasseSection::whereClasse_id($class->id)->whereDepartment_id($class_department->department_id)->orderBy('section_id')->get();				
							$sections_count = ClasseSection::whereClasse_id($class->id)->whereDepartment_id($class_department->department_id)->count();
						?>				

						@if($sections_count > 0)	
							@foreach($class_sections as $class_section)

								<?php
									$total_students = AcademicInfo::whereAcademic_year($current_year)->whereClasse_id($class->id)->whereDepartment_id($class_department->department_id)->whereSection_id($class_section->section_id)->count();
								
									if(Session::has('department_id')) :
										if(Session::get('department_id') == $class_department->department_id) :
											if(Session::has('section_id')) :
												if(Session::get('section_id') == $class_section->section_id) :
													$flash = true;
												else :
													$flash = false;
												endif;											
											else :
												$flash = false;
											endif;										
										else :
											$flash = false;								
										endif;
									else :
										$flash = false;
									endif;
								?>

								<tr @if($flash == true) class="{{ Esm::updatedRow('id', $class->id) }}"  @endif>
									<td>{{ $current_year }}</td>
									<td>{{ ucfirst($class->name) }}</td>					
									<td>{{ $class_department->department->name }}</td>							
									<td>{{ $class_section->section->name }}</td>					
									<td>{{ $total_students }}</td>
									<td><a href="{{ URL::route('student.updatebasic.edit', [$current_year, $class->id, $class_department->department_id, $class_section->section_id]) }}" class='edt'><i class='fa fa-pencil-square-o'></i></a></td>	
									<td><a href="{{ URL::route('student.updatebasic.exceledit', [$current_year, $class->id, $class_department->department_id, $class_section->section_id]) }}" class='xcel'><i class='fa fa-file-excel-o'></i></a></td>
									<td><a href="{{ URL::route('student.updateguardian.edit', [$current_year, $class->id, $class_department->department_id, $class_section->section_id]) }}" class='edt'><i class='fa fa-pencil-square-o'></i></a></td>	
									<td><a href="{{ URL::route('student.updateguardian.exceledit', [$current_year, $class->id, $class_department->department_id, $class_section->section_id]) }}" class='xcel'><i class='fa fa-file-excel-o'></i></a></td>
									<td><a href="{{ URL::route('student.updateaddress.edit', [$current_year, $class->id, $class_department->department_id, $class_section->section_id]) }}" class='edt'><i class='fa fa-pencil-square-o'></i></a></td>	
									<td><a href="{{ URL::route('student.updateaddress.exceledit', [$current_year, $class->id, $class_department->department_id, $class_section->section_id]) }}" class='xcel'><i class='fa fa-file-excel-o'></i></a></td>
									<td><a href="{{ URL::route('student.updatemedical.edit', [$current_year, $class->id, $class_department->department_id, $class_section->section_id]) }}" class='edt'><i class='fa fa-pencil-square-o'></i></a></td>	
									<td><a href="{{ URL::route('student.updatemedical.exceledit', [$current_year, $class->id, $class_department->department_id, $class_section->section_id]) }}" class='xcel'><i class='fa fa-file-excel-o'></i></a></td>	
									<td><a href="{{ URL::route('student.updatemedical.edit', [$current_year, $class->id, $class_department->department_id, $class_section->section_id]) }}" class='edt'><i class='fa fa-pencil-square-o'></i></a></td>	
									<td><a href="{{ URL::route('student.updatemedical.exceledit', [$current_year, $class->id, $class_department->department_id, $class_section->section_id]) }}" class='xcel'><i class='fa fa-file-excel-o'></i></a></td>									
									<td><a href="{{ URL::route('student.updatephoto.edit', [$current_year, $class->id, $class_department->department_id, $class_section->section_id]) }}" class='photo' target='_blank'><i class='fa fa-image'></i></a></td>																						
								</tr>

							@endforeach
						@endif

					@endforeach
				@endif
					
			@endforeach

		</table>

	</div> <!-- end panel -->

@stop