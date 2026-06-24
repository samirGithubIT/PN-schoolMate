@extends('student.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class='form-group'>
			<div class='col-sm-12'>

				<p class='para-type-b'>
					<span>Instructions:</span><br/>
					i) If image size above <span>50 kb</span>, it will not save <br/>
					ii) Ideal image dimension <span>200px X 200px</span> or <span>100px X 100px</span>
				</p>				

				<table class='table table-bordered null-odd-even input-mark'>

					<caption>
						Academic Year <span>{{ $academic_year }}</span> 
						Class <span>{{ Classe::whereId($classe_id)->pluck('name') }}</span> 
						Department <span>{{ Department::whereId($department_id)->pluck('name') }}</span> 
						Section <span>{{ Section::whereId($section_id)->pluck('name') }}</span> 
					</caption>

					<tr>
						<th style='width: 10%'>Roll</th>
						<th style='width: 30%'>Student Name</th>
						<th style='width: 100px'>Photo</th>
						<th>Action</th>
						<th style='width: 100px'>Preview</th>
					</tr>

					<?php $row = 0; ?>

					@foreach($academic_infos as $academic_info)

						<?php
							$student_id = $academic_info->student_id;
							$photo = Photo::whereStudent_id($student_id)->first();
							$row++;
							$preview_id = 'preview' . $row;
						?>

						@if(isset($photo))
							<tr>
								<td>{{ $academic_info->roll }}</td>
								<td style='text-align: left'>{{ $academic_info->student->name }}</td>	
								<td>
									@if(isset($photo->photo) && $photo->photo != '') 
										<img src="{{ $photo->photo }}" alt="{{ $academic_info->student->name }}" class='img-type-b' id="{{ $academic_info->id }}"/>
									@endif	
								</td>	
								<td>
									<?php
										$photoupload_id = 'photoupload' . $academic_info->id;
										$onclick = 'uploadPhoto(' . $academic_info->id . ')';
									?>
									{{ Form::open(['files' => true, 'id' => $photoupload_id, 'onclick' => $onclick]) }}
										{{ Form::file('photo', ['class' => 'photo']) }}
										{{ Form::hidden('academicinfo_id', $academic_info->id) }}
										<br/>
										<p style='text-align: right; margin-top: -10px'>
											{{ Form::submit('Upload', ['class' => 'btn btn-primary']) }}
										</p>
									{{ Form::close() }}
								</td>
								<td><img src='/img/preview.png' class='preview' id="{{ $preview_id }}"/></td>						
							</tr>
						@else
							<tr>
								<td>{{ $academic_info->roll }}</td>
								<td style='text-align: left'>{{ $academic_info->student->name }}</td>	
								<td><img src='/img/default-photo.png' alt="{{ $academic_info->student->name }}" class='img-type-b' id="{{ $academic_info->id }}"/>
								<td>
									<?php
										$photoupload_id = 'photoupload' . $academic_info->id;
										$onclick = 'uploadPhoto(' . $academic_info->id . ')';
									?>
									{{ Form::open(['files' => true, 'id' => $photoupload_id, 'onclick' => $onclick]) }}
										{{ Form::file('photo', ['class' => 'photo']) }}
										{{ Form::hidden('academicinfo_id', $academic_info->id) }}
										<br/>
										<p style='text-align: right; margin-top: -10px'>
											{{ Form::submit('Upload', ['class' => 'btn btn-primary']) }}
										</p>
									{{ Form::close() }}
								</td>
								<td><img src='/img/preview.png' class='preview' id="{{ $preview_id }}"/></td>
							</tr>
						@endif

					@endforeach

				</table>

			</div>
		</div> <!-- end form-group -->	

	</div> <!-- end panel -->

@stop