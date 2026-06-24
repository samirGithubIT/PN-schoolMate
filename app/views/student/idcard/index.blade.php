@extends('student.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
	<p>
			<a href="{{ URL::route('student.rfidcard.index') }}" class='btn btn-primary custom'><i class='fa fa-plus'></i> RF ID Card</a>
		</p>

		<div class='search-filter'>
			{{ Form::open(['route' => 'student.idcard.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}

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
				<th>Download</th>
				<!--<th>Front</th>-->
				<!--<th>Back</th>-->
				<th>Student List</th>												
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
								?>

								<tr class="{{ Esm::updatedRow('id', $class->id) }}">
									<td>{{ $current_year }}</td>
									<td>{{ ucfirst($class->name) }}</td>					
									<td>{{ $class_department->department->name }}</td>							
									<td>{{ $class_section->section->name }}</td>					
									<td>{{ $total_students }}</td>
									{{-- <td>
										{{ Form::open(['route' => 'pdf.idcard', 'method' => 'post']) }}
											{{ Form::hidden('academic_year', $current_year) }}
											{{ Form::hidden('classe_id', $class->id) }}
											{{ Form::hidden('department_id', $class_department->department_id) }}
											{{ Form::hidden('section_id', $class_section->section_id) }}
											<button class='plug' type='submit'><i class='fa fa-download'></i></button>
										{{ Form::close() }}
									</td>	 --}}
									<td>
										{{ Form::open(['route' => 'pdf.idcard.front', 'method' => 'post']) }}
											{{ Form::hidden('academic_year', $current_year) }}
											{{ Form::hidden('classe_id', $class->id) }}
											{{ Form::hidden('department_id', $class_department->department_id) }}
											{{ Form::hidden('section_id', $class_section->section_id) }}
											<button class='plug' type='submit'><i class='fa fa-download'></i></button>
										{{ Form::close() }}
									</td>	
									<!--<td>-->
									<!--	{{ Form::open(['route' => 'pdf.idcard', 'method' => 'post']) }}-->
									<!--		{{ Form::hidden('academic_year', $current_year) }}-->
									<!--		{{ Form::hidden('classe_id', $class->id) }}-->
									<!--		{{ Form::hidden('department_id', $class_department->department_id) }}-->
									<!--		{{ Form::hidden('section_id', $class_section->section_id) }}-->
									<!--		<button class='plug' type='submit'><i class='fa fa-download'></i></button>-->
									<!--	{{ Form::close() }}-->
									<!--</td>	-->
									<td>
										@if($total_students > 0)
											{{ Form::open(['route' => 'student.idcard.studentlist', 'method' => 'post', 'target' => '_blank']) }}
												{{ Form::hidden('academic_year', $current_year) }}
												{{ Form::hidden('classe_id', $class->id) }}
												{{ Form::hidden('department_id', $class_department->department_id) }}
												{{ Form::hidden('section_id', $class_section->section_id) }}
												<button class='plug' type='submit'><i class='fa fa-send-o'></i></button>
											{{ Form::close() }}
										@endif	

										@if($total_students == 0)
											{{ Form::open(['route' => 'student.idcard.studentlist', 'method' => 'post']) }}
												{{ Form::hidden('academic_year', $current_year) }}
												{{ Form::hidden('classe_id', $class->id) }}
												{{ Form::hidden('department_id', $class_department->department_id) }}
												{{ Form::hidden('section_id', $class_section->section_id) }}
												<button class='plug' type='submit'><i class='fa fa-send-o'></i></button>
											{{ Form::close() }}
										@endif											
									</td>																						
								</tr>

							@endforeach
						@endif

					@endforeach
				@endif
					
			@endforeach

		</table>

	</div> <!-- end panel -->

@stop