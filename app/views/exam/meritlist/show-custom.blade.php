@extends('exam.layouts.default')

@section('content')

	@include('exam.meritlist.particles.subMenu')

	<div id='section-meritlist-div' class='pnl pnl-white'>

		@if($case == 1 || $case == 2)

			@include('exam.meritlist.particles.single-exam')

		@endif

		@if($case == 3 || $case == 4)

			@include('exam.meritlist.particles.all-exams')

		@endif		

	</div> <!-- end panel -->

@stop