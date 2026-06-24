<?php

	$current_route = Route::getCurrentRoute()->getName();

	$book_active = '';
	if(strpos($current_route, 'book') !== false) {
		$book_active = 'active';
	}	

?>

<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li><a href="{{ URL::route('book.index') }}" class="{{ $book_active }}"><i class='fa fa-file-text-o'></i>Book</a></li>
	</ul>
</div> <!-- end side-nav -->