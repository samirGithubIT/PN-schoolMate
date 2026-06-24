@extends('exam.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<table class='table table-bordered input-mark'>

			<caption>
				{{ link_to_route('exam.mark.index', '&larr;', ['page' => $page], ['class' => 'back']) }}
				Academic Year <span>{{ $configmark->academic_year }}</span> 
				Class <span>{{ $configmark->classe->name }}</span> 
				Department <span>{{ $configmark->department->name }}</span> 
				Section <span>{{ $configmark->section->name }}</span> 
				Exam <span>{{ $configmark->exam->name }}</span> 

				<?php
					$subject_name = $configmark->subject->name;
					if(strlen($configmark->subject->name) > 25) :
						$subject_name = $configmark->subject->short_name;
					endif;	
				?>

				Subject <span>{{ $subject_name }}</span>
			</caption>		

			<tr>
				<th>Roll</th>			
				<th>Name</th>
				<?php $all_together = 0; ?>

				@foreach($config_exam_particles as $config_exam_particle)
					
					<th>{{ $config_exam_particle->xmparticle->name . '<br/>' . $config_exam_particle->total }}</th>
					
					<?php $all_together += $config_exam_particle->total; ?>
				
				@endforeach

				@if($total_exam_particles > 1)
					<th>Total <br/> {{ $all_together }}</th>
				@endif
			</tr>

			@foreach($marks as $mark)
				<tr>
					<td>{{ $mark->academicinfo->roll }}</td>
					<td style='text-align: left'>{{ $mark->academicinfo->student->name }}</td>
					<?php $total = 0; ?>
					@foreach($config_exam_particles as $config_exam_particle)
						<?php 
							$this_particle_mark = Mark::whereAcademicinfo_id($mark->academicinfo_id)->whereConfigmark_id($configmark->id)->whereXmparticle_id($config_exam_particle->xmparticle_id)->pluck('mark'); 
							$total += $this_particle_mark;
						?>
						<td>{{ $this_particle_mark }}</td>
					@endforeach
					@if($total_exam_particles > 1)
						<td>{{ number_format($total, 2, '.', '') }}</td>
					@endif					
				</tr>
			@endforeach

		</table>

	</div> <!-- end panel -->

@stop