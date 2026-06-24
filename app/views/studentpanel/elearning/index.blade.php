@extends('studentpanel.layouts.default')

@section('sidemenu')
	@include('studentpanel.elearning.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white container-fluid' style="padding: 10px">
		<div class="row">
			@foreach ($videos as $video)
				<div class="col-md-4" >
					<div class="video-container" style="box-shadow: 0px 0px 2px 2px #ddd; padding:15px ">
						
						@if(isset($video->link))
							<iframe width="100%" height="auto" src="{{$video->link}}" frameborder="0" allow="accelerometer;encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						@else 
							<video width="100%" height=auto controls>
								<source src="{{asset('/upload/videos/'.$video->attachments)}}" type="video/mp4">
								<source src="{{asset('/upload/videos/'.$video->attachments)}}" type="video/ogg">
								Your browser does not support the video tag.
							</video> 
						@endif 

						<div class="video-desc">
							<h4>{{$video->video_title}}</h4>
						</div>
					</div>
				</div>
			@endforeach
		</div>

		<div>
			<nav>
				{{ $videos->links() }}
			</nav>
		</div>

	</div> <!-- end panel -->

@stop