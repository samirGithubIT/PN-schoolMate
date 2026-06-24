<footer class='row'>
	<div id='left-footer' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>

	</div>

	<div id='right-footer' class='col-xs-8 col-sm-9 col-md-9 col-lg-10'>
		{{ School::whereId(Session::get('school_id'))->pluck('name') }}<br/>
		Copyright &copy;{{ date('Y') }} @rajIT, All Rights Reserved. 
		Developed & Maintained by rajIT.
	</div>	
</footer>

@include('student.testimonial.particles.footerDown')