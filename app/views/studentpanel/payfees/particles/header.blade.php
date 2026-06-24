@include('studentpanel.payfees.particles.headerUp')

<header class='row'>

	<a id='minav' class='btn-type-a'><i class='fa fa-bars'></i></a>

	<a id='maxnav' class='btn-type-b'><i class='fa fa-bars'></i></a>	

	<div class='hd-cont'>
		<div id='logo' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
			{{ link_to_route('studentpanel.home', 'Easy SchoolMate', NULL, ['id' => 'l-link']) }}
		</div>

		<div id='top-nav' class='col-xs-8 col-sm-9 col-md-9 col-lg-10'>

			@include('studentpanel.payfees.particles.topMenu')

		</div>
	</div> <!-- hd-cont -->

</header> <!-- end header -->