<!DOCTYPE html>
<html lang='en'>	
	<head>
		<meta http-equiv='Content-Type' content='text/html; charset=utf-8'/>
		<meta http-equiv='X-UA-Compatible' content='IE=edge'>		
		<meta name='viewport' content='width=device-width, initial-scale=1'>
		<meta name="csrf-token" content="{{ csrf_token() }}" />	

		<title>
			@if(isset($title))
				{{ $title }}
			@else
				Easy SchoolMate
			@endif
		</title>

		<link rel="icon" href="{{ asset('img/favicon.ico') }}"/>

		{{ HTML::style('css/bootstrap.min.css') }}
		{{ HTML::style('css/font-awesome.min.css') }}
		{{ HTML::style('css/bootstrap-datepicker3.min.css') }}
		{{ HTML::style('css/style.css') }}
		{{ HTML::style('css/responsive.css') }}

		<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
		<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
		<!--[if lt IE 9]>
		  <script src='https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js'></script>
		  <script src='https://oss.maxcdn.com/respond/1.4.2/respond.min.js'></script>
		<![endif]-->
	</head>

	<body>
		<div id='main-container' class='container-fluid'>