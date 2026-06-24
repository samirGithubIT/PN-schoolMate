@extends('inventory.layouts.default')
@section('content')
@include('inventory.report.subMenu')	


	{{ HTML::script('js/jquery.min.js') }}
	{{ HTML::script('js/bootstrap.min.js') }}
	{{ HTML::script('js/bootstrap-datepicker.min.js') }}
	{{ HTML::script('js/app.js') }}
@stop