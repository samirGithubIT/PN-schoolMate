@extends('elearning.layouts.default')

@section('content')
	
		
	<div class='pnl pnl-white'>
		<div class="row">
			<div class="col-md-8">
				@if(isset($video->link))
					<iframe width="679" height="382" src="{{$video->link}}" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
				@else 
					<video width="100%" height=auto controls>
						<source src="{{asset('/upload/videos/'.$video->attachments)}}" type="video/mp4">
						<source src="{{asset('/upload/videos/'.$video->attachments)}}" type="video/ogg">
						Your browser does not support the video tag.
					</video> 
				@endif
			</div>
			<div class="col-md-4">
				<h4><b>Title: </b>{{$video->video_title}}</h4>
				<p><b>Description: </b> {{$video->video_description}}</p>
			</div>
		</div>
		
		
		
	</div> <!-- end panel -->

@stop