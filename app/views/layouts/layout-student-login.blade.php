@include('particles.header')

<div id='main-wrapper' class='studentpanel'>


	<div id='content' class='row'>
		<div class='col-md-3 center'>
			<div class='login-box'>

				<h3 class='title-type-a'>Easy SchoolMate</h3>
				<p class='align-center margin-top-20'>Please select your school.</p>

				@if(Session::has('message'))
					<p class='msg'>{{ Session::get('message') }}</p>
				@endif

				@if(Session::has('error_message'))
					<p class='error_msg'>{{ Session::get('error_message') }}</p>
				@endif

				@yield('content')

				<p class='align-center margin-top-20 size-sm'>{{ date('Y') }} &copy; Easy SchoolMate by RajIT.</p>				
			</div>	
		</div>	
	</div> <!-- end content -->

</div> <!-- end main-content -->

@include('particles.footer')