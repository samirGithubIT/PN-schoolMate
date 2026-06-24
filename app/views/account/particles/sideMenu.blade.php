<?php
 
	$current_route = Route::getCurrentRoute()->getName();
	
	$category_active = '';
	if(strpos($current_route, 'account_category') !== false ) {
		$category_active = 'active';
	}
	$sector_active = '';
	if(strpos($current_route, 'account_sector') !== false ) {
		$sector_active = 'active';
	}
	$payslip_active = '';
	if(strpos($current_route, 'account_payslip') !== false ) {
		$payslip_active = 'active';
	}
	$fee_collection_active = '';
	if(strpos($current_route, 'account_fee_collection') !== false ) {
		$fee_collection_active = 'active';
	}

	$stock_out_active = '';
	if(strpos($current_route, 'stock_out') !== false || strpos($current_route, 'inventory_stock_store') !== false || strpos($current_route, 'inventory_out_store') !== false) {
		$stock_out_active = 'active';
	}	

	$teacher_salary_active = '';
	if(strpos($current_route, 'account_teacher_salary') !== false ) {
		$teacher_salary_active = 'active';
	}	
	$expenses_active = '';
	if(strpos($current_route, 'account_expenses') !== false ) {
		$expenses_active = 'active';
	}	
	$income_active = '';
	if(strpos($current_route, 'account_income') !== false ) {
		$income_active = 'active';
	}	
	$report_active = '';
	if(strpos($current_route, 'account_report') !== false ) {
		$report_active = 'active';
	}	

?>

<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li><a href="{{ URL::route('account.account_category.index') }}" class="{{ $category_active }}"><i class='fa fa-cube'></i>Category</a></li>
		<li><a href="{{ URL::route('account.account_sector.index') }}" class="{{ $sector_active }}"><i class='fa fa-cube'></i>Sector (খাত)</a></li>
		<li><a href="{{ URL::route('account.account_payslip.index') }}" class="{{ $payslip_active }}"><i class='fa fa-cube'></i>Payslip</a></li>
		<li><a href="{{ URL::route('account.account_fee_collection.index') }}" class="{{ $fee_collection_active }}"><i class='fa fa-cube'></i>Fee Collection</a></li>
		<li><a href="{{ URL::route('account.account_teacher_salary.index') }}" class="{{ $teacher_salary_active }}"><i class='fa fa-cube'></i>Teacher Salary</a></li>
		<li><a href="{{ URL::route('account.account_expenses.index') }}" class="{{ $expenses_active }}"><i class='fa fa-cube'></i>Expenses</a></li>
		<li><a href="{{ URL::route('account.account_income.index') }}" class="{{ $income_active }}"><i class='fa fa-cube'></i>Income</a></li>
		<li><a href="{{ URL::route('account.account_report.index') }}" class="{{ $report_active }}"><i class='fa fa-cube'></i>Report</a></li>

		<li>{{$current_route}}</li>
	</ul>
</div> 