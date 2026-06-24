@extends('elearning.layouts.default')

@section('content')

	<div class='pnl pnl-white'>		
		<p>
			<a href="{{ URL::route('video.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Create </a>
		</p>

		<table class='table table-bordered'>
			<tr>
				<th>ID</th>
				<th>Title</th>
				<th>Academic Year</th>
				<th>Class</th>
				<th>Department</th>
				<th>Section</th>
				<th style="width: 5%">Shift</th>
				<th>Download</th>
				<th>Play</th>
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($videos as $video)
			
				<tr class="{{ Esm::updatedRow('id', $video->id) }}">
					<td>{{ $video->id }}</td>
					<td style="text-align: left;">{{ $video->video_title }}</td>
					<td>{{ $video->academic_year }}</td>
					<td>{{ $video->classe->name }}</td>
					<td>{{ $video->department->name }}</td>
					<td>{{ $video->section->name }}</td>
					<td>{{ $video->shift->name }}</td>
					@if(isset($video->link))
						<td></td>
					@else 
						<td><a href="{{asset('/upload/videos/'.$video->attachments)}}" download><i class="fa fa-download"></i></a></td>
					@endif
					<td><a href="{{ URL::route('video.show', $video->id) }}" class='edt'><i class='fa fa-play-circle'></i></a></td>
					<td><a href="{{ URL::route('video.edit', $video->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>
					<td>
						{{ Form::open(['route' => ['video.destroy', $video->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $video->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>
			@endforeach
		</table>

		<div>
			<nav>
				{{ $videos->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop