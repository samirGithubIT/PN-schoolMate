<?php

	if($class->meritlist == 1) :
		$based = 'Mark Based';
	elseif($class->meritlist == 2) :
		$based = 'GPA Based';
	else :
		$based = 'Mark Based';
	endif;

	$merit_content = "<table border='1' cellspacing='0' cellpadding='5'>";

	if(isset($section->name)) :
		$section_name = $section->name; 
	else :
		$section_name = 'All'; 
	endif;

	if(isset($exam->name)) :
		$exam_name = $exam->name . ' Exam'; 
	else :
		$exam_name = 'All Exams'; 
	endif;	

	$merit_content .= "<caption>Class: " . $class->name .
					  ", Department: " . $department->name .
					  ", Section: " . $section_name . "<br/>" .
					  $exam_name . " Merit List (" . $based . ") - " . 
					  $academic_year . "</caption>";

	$merit_content .= "<tr>
						<th>Merit</th>			
						<th>Name</th>";

	if(!isset($section->name)) :
		$merit_content .= "<th>Section</th>";
	endif;	

	$merit_content .=  "<th>Roll</th>
						<th>Total Mark</th>				
						<th>GPA</th>				
						<th>Status</th>
					   </tr>";				  

?>

<table  id='section-meritlist' class='table table-bordered input-mark'>

	<caption>
		Class <span>{{ $class->name }}</span> 
		Department <span>{{ $department->name }}</span> 
		Section <span>@if(isset($section->name)) {{ $section->name }} @else All @endif</span> 
		Exam <span>{{ $exam_name . ' Merit List (' . $based . ') - ' . $academic_year }}</span> 
	</caption>		

	<tr>
		<th>Merit</th>		
		<th>Name</th>
		@if(!isset($section->name))
			<th>Section</th>
		@endif		
		<th>Roll</th>
		<th>Total Mark</th>				
		<th>GPA</th>				
		<th>Status</th>
	</tr>

	<?php $position = 0; ?>
	@foreach($merits as $merit)
		<tr>
			<td>{{ ++$position }}</td>		
			<td style='text-align: left'>{{ $merit->academicinfo->student->name }}</td>
			@if(!isset($section->name))
				<td>{{ $merit->academicinfo->section->name }}</td>
			@endif				
			<td>{{ $merit->academicinfo->roll }}</td>
			<td>{{ $merit->total_mark }}</td>
			<td>{{ $merit->gpa }}</td>
			<td>
				@if($merit->pass == 1)
					Pass
				@elseif($merit->pass == 0)
					Fail
				@else		
					-
				@endif
			</td>				
		</tr>

		<?php

			$merit_content .= "<tr><td>" . $position . "</td>" .				
							  "<td style='text-align: left'>" . $merit->academicinfo->student->name . "</td>";

			if(!isset($section->name)) :
				$merit_content .= "<td>" . $merit->academicinfo->section->name . "</td>";
			endif;

			$merit_content .= "<td>" . $merit->academicinfo->roll . "</td>" .
							  "<td>" . $merit->total_mark . "</td>" .
							  "<td>" . $merit->gpa . "</td><td>";

			if($merit->pass == 1) :
				$merit_content .= "Pass";
			elseif($merit->pass == 0) :
				$merit_content .= "Fail";
			else :		
				$merit_content .= "-";
			endif;

			$merit_content .= "</td></tr>";

			if($position%33 == 0) :
				$merit_content .= "</table><div class='page-break'></div>";
				$merit_content .= "<table border='1' cellspacing='0' cellpadding='5'>
								   <tr>
										<th>Merit</th>		
										<th>Name</th>";
				if(!isset($section->name)) :
					$merit_content .= "<th>Section</th>";
				endif;		
				$merit_content .= "<th>Roll</th>
								   <th>Total Mark</th>				
								   <th>GPA</th>				
								   <th>Status</th>
								 </tr>";		
			endif;				

		?>		
	@endforeach

</table>

<?php $merit_content .= "</table>"; ?>

{{ Form::open(['route' => 'pdf.meritlist', 'method' => 'post','id' => 'download-merit']) }}
	{{ Form::hidden('merit_content', $merit_content) }}
	{{ Form::submit('Download', ['class' => 'btn btn-primary']) }}
{{ Form::close() }}