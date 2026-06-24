@extends('student.layouts.default')

@section('content')

	@include('student.classreset.particles.subMenu')

	<div class='pnl pnl-white'>

		<table class='table table-bordered input-mark'>
			<caption>
				Academic Year <span>{{ $academic_year }}</span> 
				Class <span>{{ $class->name }}</span> 
				Department <span>{{ Department::whereId($department_id)->pluck('name') }}</span> 
				Section <span>{{ Section::whereId($section_id)->pluck('name') }}</span> 
			</caption>	

			<tr>
				<th>Academic Year</th>
				<th>Class</th>
				<th>Department</th>
				<th>Section</th>
				<th>Roll</th>
				<th>Name</th>
			</tr>	

			@foreach($academic_infos as $academic_info)
				<tr>
					<td>{{ $academic_info->academic_year }}</td>
					<td>{{ $academic_info->classe->name }}</td>
					<td>{{ $academic_info->department->name }}</td>	
					<td>{{ $academic_info->section->name }}</td>															
					<td style='width: 10%'>{{ $academic_info->roll }}</td>
					<td style='text-align: left'>{{ $academic_info->student->name }}</td>
				</tr>
			@endforeach
		</table>

	</div> <!-- end panel -->

@stop