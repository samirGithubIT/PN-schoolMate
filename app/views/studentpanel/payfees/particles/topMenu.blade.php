<?php

	$current_route = Route::getCurrentRoute()->getName();

	$profile_active = '';
	if(strpos($current_route, 'student') !== false) {
		$profile_active = 'active';
	}

	$transcript_active = '';
	if(strpos($current_route, 'transcript') !== false) {
		$transcript_active = 'active';
	}	

	$payment_active = '';
	if(strpos($current_route, 'studentfees') !== false) {
		$payment_active = 'active';
	}

	$notice_active = '';
	if(strpos($current_route, 'notice') !== false) {
		$notice_active = 'active';
	}
	$syllabus_active = '';
	if(strpos($current_route, 'syllabus') !== false) {
		$syllabus_active = 'active';
	}
	$book_active = '';
	if(strpos($current_route, 'book') !== false) {
		$book_active = 'active';
	}


?>	

<ul class='nav nav-pills'>
	<li><a href="{{ URL::route('student.profile') }}" class="{{ $profile_active }}"><i class='fa fa-user'></i><br>Profile</a></li>
	<li><a href="{{ URL::route('transcript.create') }}" class="{{ $transcript_active }}"><i class='fa fa-list-alt'></i><br>Transcript</a></li>
	<li><a href="{{ URL::route('studentfees.paymentinfo') }}" class="{{ $payment_active }}"><i class='fa fa-money'></i><br>Pay Fees</a></li>
	<li><a href="{{ URL::route('student.notice.index') }}" class="{{ $notice_active }}"><i class='fa fa-calendar'></i><br>Notice Board</a></li>
	<li><a href="{{ URL::route('student.syllabus.index') }}" class="{{ $syllabus_active }}"><i class='fa fa-indent'></i><br>Syllabus</a></li>	
	<li><a href="{{ URL::route('student.book.index') }}" class="{{ $book_active }}"><i class='fa fa-book'></i><br>Bookstore</a></li>							
	{{--  <li><a href=""><i class='fa fa-road'></i><br>eLearning</a></li>	
	<li><a href=""><i class='fa fa-diamond'></i><br>Scholarships</a></li>	
	<li><a href=""><i class='fa fa-book'></i><br>Bookstore</a></li>							
	<li><a href=""><i class='fa fa-graduation-cap'></i><br>Alumni</a></li>
	<li><a href=""><i class='fa fa-support'></i><br>Help Desk</a></li>	  --}}
</ul>