@extends('student.layouts.default')

@section('content')

	@include('student.fourthsubject.particles.subMenu')

	<div class='pnl pnl-white'>

		<table class='table table-bordered input-mark'>
			<caption>
				Academic Year <span>{{ $academic_year }}</span> 
				Class <span>{{ $class->name }}</span> 
				Department <span>{{ Department::whereId($department_id)->pluck('name') }}</span> 
				Section <span>{{ Section::whereId($section_id)->pluck('name') }}</span> 
			</caption>	

			<tr>
				<th>Roll</th>
				<th>Name</th>
				<th>Fourth Subject</th>
			</tr>	

			@foreach($academic_infos as $academic_info)
				<?php
					$fourth_subject_id = FourthSubject::whereAcademicinfo_id($academic_info->id)->pluck('subject_id');
					$fourth_subject_name = Subject::whereId($fourth_subject_id)->pluck('name');

					if(!isset($fourth_subject_name)) :
						$fourth_subject_name = 'None';
					endif;	
				?>
				<tr>
					<td style='width: 10%'>{{ $academic_info->roll }}</td>
					<td style='text-align: left; width: 50%'>{{ $academic_info->student->name }}</td>
					<td>{{ $fourth_subject_name }}</td>
				</tr>
			@endforeach
		</table>

	</div> <!-- end panel -->

@stop