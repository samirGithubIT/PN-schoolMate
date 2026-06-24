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
		{{ HTML::style('css/alertify.css') }}
		{{ HTML::style('css/dataTables.bootstrap.min.css') }}

		{{-- @yield('stylesheet') --}}
	</head>

	<body>
		<div id='main-container' class='container-fluid'>