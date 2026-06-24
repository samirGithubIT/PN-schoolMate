<?php
 
	$current_route = Route::getCurrentRoute()->getName();

	$title_active = '';
	if(strpos($current_route, 'paymentitle') !== false) {
		$title_active = 'active';
	}	

	$head_active = '';
	if(strpos($current_route, 'paymenthead') !== false) {
		$head_active = 'active';
	}

	$payslip_active = '';
	if(strpos($current_route, 'payslipgenerate') !== false) {
		$payslip_active = 'active';
	}

	$direct_active = '';
	if(strpos($current_route, 'directpayment') !== false) {
		$direct_active = 'active';
	}
	
	$daily_active = '';
	if(strpos($current_route, 'dailyreport') !== false) {
		$daily_active = 'active';
	}

	$report_active = '';
	if(strpos($current_route, 'paymentreport') !== false) {
		$report_active = 'active';
	}

	$annual_active = '';
	if(strpos($current_route, 'annualreport') !== false) {
		$annual_active = 'active';
	}
			

?>

<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li>
			<a href="{{ URL::route('studentfee.paymentitle.index') }}" class="{{ $title_active }}"><i class='fa fa-cc-mastercard'></i>Payment Type</a>
		</li>	
		<li>
			<a href="{{ URL::route('studentfee.paymenthead.index') }}" class="{{ $head_active }}"><i class='fa fa-google-wallet'></i>Payment Head</a>
		</li>
		<li>
			<a href="{{ URL::route('studentfee.payslipgenerate.index') }}" class="{{ $payslip_active }}"><i class='fa fa-repeat'></i>Payslip Generate</a>
		</li>
		<li>
			<a href="{{ URL::route('studentfee.directpayment.index') }}" class="{{ $direct_active }}"><i class='fa fa-credit-card'></i>Direct Payment</a>
		</li>
		<li>
			<a href="{{ URL::route('studentfee.dailyreport.index') }}" class="{{ $daily_active }}"><i class='fa fa-credit-card'></i>Daily Report</a>
		</li>
		<li>
			<a href="{{ URL::route('studentfee.paymentreport.index') }}" class="{{ $report_active }}"><i class='fa fa-pie-chart'></i>Payment Report</a>
		</li>
		<li>
			<a href="{{ URL::route('studentfee.annualreport.index') }}" class="{{ $annual_active }}"><i class='fa fa-line-chart'></i>Annual Payment Report</a>
		</li>
	</ul>
</div> <!-- end side-nav -->