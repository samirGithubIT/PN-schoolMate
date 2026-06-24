@include('attendance.particles.header')

<div class='loaderImage'><img src='/img/loading.gif' alt='loader'/></div>
<p class='success_msg'>Successfully uploaded</p>
<p class='error_msg_b'>Failed to upload</p>

<div id='main-content' class='row'>

	@include('attendance.particles.sideMenu')

	<div id='content' class='col-xs-8 col-sm-9 col-md-9 col-lg-10'>

		@include('attendance.particles.breadcrumb')

		<div class='row pdd-20'>

			@if(Session::has('message'))
				<p class='msg'>{{ Session::get('message') }}</p>
			@endif

			@if(Session::has('error_message'))
				<p class='error_msg'>{{ Session::get('error_message') }}</p>
			@endif

			@yield('content')

		</div> <!-- end row -->

	</div> <!-- end content -->

</div> <!-- end main-content -->

@include('attendance.particles.footer')