@extends('student.layouts.default')

@section('content')

	@include('student.fourthsubject.particles.subMenu')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th>Academic Year</th>	
				<th>Class</th>		
				<th>Department</th>
				<th>Section</th>	
				<th>Total Student</th>
				<th>View</th>
				<th>4th Sub. Assign</th>
			</tr>

			@foreach($classes as $class)

				<?php
					$class_departments = ClasseDepartment::whereClasse_id($class->id)->orderBy('department_id')->get();
				?>

				@foreach($class_departments as $class_department)

					<?php
						$class_sections = ClasseSection::whereClasse_id($class->id)->whereDepartment_id($class_department->department_id)->orderBy('section_id')->get();
					?>

					@foreach($class_sections as $class_section)

						<tr>	
							<td>{{ $current_year }}</td>
							<td>{{ $class->name }}</td>
							<td>{{ $class_department->department->name }}</td>
							<td>{{ $class_section->section->name }}</td>
							<td>{{ 
									AcademicInfo::whereAcademic_year($current_year)
												->whereClasse_id($class->id)
												->whereDepartment_id($class_department->department_id)
												->whereSection_id($class_section->section_id)
												->count()
								}}
							</td>
							<td><a href="{{ URL::route('student.fourthsubject.show', [$current_year, $class->id, $class_department->department_id, $class_section->section_id]) }}" class='edt'><i class='fa fa-external-link'></i></a></td>	
							<td>
								{{ Form::open(['route' => 'student.fourthsubject.studentlist', 'method' => 'post']) }}
									{{ Form::hidden('academic_year', $current_year) }}
									{{ Form::hidden('classe_id', $class->id)}}
									{{ Form::hidden('department_id', $class_department->department_id) }}
									{{ Form::hidden('section_id', $class_section->section_id) }}
									<button type='submit' class='plug'><i class='fa fa-plug'></i></button>
								{{ Form::close() }}
							</td>
						</tr>

					@endforeach

				@endforeach

			@endforeach

		</table>

	</div> <!-- end panel -->

@stop