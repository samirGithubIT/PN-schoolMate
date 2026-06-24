<!DOCTYPE html>
<html lang='en'>	
	<head>
		<meta http-equiv='Content-Type' content='text/html; charset=utf-8'/>
		<meta http-equiv='X-UA-Compatible' content='IE=edge'>		
		<meta name='viewport' content='width=device-width, initial-scale=1'>

		<title>
			@if(isset($title))
				{{ $title }}
			@else
				Easy SchoolMate	
			@endif
		</title>

		{{ HTML::style('css/bootstrap.min.css') }}
		{{ HTML::style('css/font-awesome.min.css') }}
		{{ HTML::style('css/bootstrap-datepicker3.min.css') }}
		{{ HTML::style('css/style-c.css') }}
		{{ HTML::style('css/responsive-c.css') }}		

		<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
		<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
		<!--[if lt IE 9]>
		  <script src='https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js'></script>
		  <script src='https://oss.maxcdn.com/respond/1.4.2/respond.min.js'></script>
		<![endif]-->
	</head>

	<body>

		<a href="{{ URL::route('studentpanel.exit') }}" class='sign-out'><i class='fa fa-power-off'></i>Log Out</a>	

		<div id='main-container' class='container-fluid'>

			<div id='box-menu-board'>

				<h2 class='title-type-a'>E<span>a</span>s<span>y</span> Sc<span>h</span>o<span>o</span>l Ma<span>t</span>e</h2>

				@if(Session::has('message'))
					<p class='msg'>{{ Session::get('message') }}</p>
				@endif

				@if(Session::has('error_message'))
					<p class='error_msg'>{{ Session::get('error_message') }}</p>
				@endif

				<ul id='box-menu'>
					<li>
						<a href="{{ URL::route('student.profile') }}">
							<i class='fa fa-user'></i>
							<br>
							<span>Profile</span>							
						</a>
					</li>

					<li>
						<a href="{{ URL::route('transcript.create') }}">
							<i class='fa fa-list-alt'></i>
							<br>
							<span>Transcript</span>							
						</a>
					</li>

					<li>
						<a href="{{-- {{ URL::route('studentfees.paymentinfo') }} --}}">
							<i class='fa fa-money'></i>
							<br>
							<span>Pay Fees</span>							
						</a>
					</li>

					<li>
						<a href="{{ URL::route('student.notice.index') }}">
							<i class='fa fa-calendar'></i>
							<br>
							<span>Notice Board</span>							
						</a>
					</li>

					<li>
						<a href="{{ URL::route('student.syllabus.index') }}">
							<i class='fa fa-indent'></i>
							<br>
							<span>Syllabus</span>							
						</a>
					</li>

					<li>
						<a href="{{ URL::route('student.elearning.index') }}">
							<i class='fa fa-road'></i>
							<br>
							<span>eLearning</span>							
						</a>
					</li>

					{{--  <li>
						<a href=''>
							<i class='fa fa-diamond'></i>
							<br>
							<span>Scholarships</span>							
						</a>
					</li>  --}}

					<li>
						<a href="{{ URL::route('student.book.index') }}">
							<i class='fa fa-book'></i>
							<br>
							<span>Bookstore</span>					
						</a>
					</li>						

					{{--  <li>
						<a href=''>
							<i class='fa fa-graduation-cap'></i>
							<br>
							<span>Alumni</span>							
						</a>
					</li>  --}}

					{{--  <li>
						<a href=''>
							<i class='fa fa-support'></i>
							<br>
							<span>Help Desk</span>							
						</a>
					</li>  --}}

				</ul>

			</div>	

		</div> <!-- end main-container -->	

		{{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}		

	</body>
</html>		