<?php
 
	$current_route = Route::getCurrentRoute()->getName();
	
	$item_active = '';
	if(strpos($current_route, 'inventory_item') !== false || strpos($current_route, 'inventory_unit') !== false || strpos($current_route, 'inventory_category') !== false) {
		$item_active = 'active';
	}

	$store_active = '';
	if(strpos($current_route, 'inventory_store') !== false || strpos($current_route, 'inventory_catalog') !== false || strpos($current_route, 'asgn-1') !== false  || strpos($current_route, 'asgn-2') !== false  || strpos($current_route, 'asgn-3') !== false) {
		$store_active = 'active';
	}	

	$icost_active = '';
	if(strpos($current_route, 'inv_report') !== false || strpos($current_route, 'inventory') !== false || strpos($current_route, 'store') !== false) {
		$icost_active = 'active';
	}	

	$sub_item_active = '';
	if(strpos($current_route, 'inventory_sub_item') !== false) {
		$sub_item_active = 'active';
	}	

	$stock_in_active = '';
	if(strpos($current_route, 'stock_in') !== false || strpos($current_route, 'inventory_stock_store') !== false) {
		$stock_in_active = 'active';
	}	

	$stock_out_active = '';
	if(strpos($current_route, 'stock_out') !== false || strpos($current_route, 'inventory_stock_store') !== false || strpos($current_route, 'inventory_out_store') !== false) {
		$stock_out_active = 'active';
	}		

?>

<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li><a href="{{ URL::route('inventory.inventory_item.index') }}" class="{{ $item_active }}"><i class='fa fa-cube'></i>Inventory Category Item</a></li>

		<li><a href="{{ URL::route('inventory.inventory_store.index') }}" class="{{ $store_active }}"><i class='fa fa-institution'></i>Inventory Store</a></li>	

		<li><a href="{{ URL::route('inventory.inventory_stock_in.index') }}" class="{{ $stock_in_active }}"><i class='fa fa-cloud-upload'></i>Store In</a></li>	

		<li><a href="{{ URL::route('inventory.inventory_stock_out.index') }}" class="{{ $stock_out_active }}"><i class='fa fa-cloud-download'></i>Store Out</a></li>	

		<li><a href="{{ URL::route('inventory.inv_report.index') }}" class="{{ $icost_active }}"><i class='fa fa-money'></i>Inventory Report</a></li>

		<!-- <li><a href="{{ URL::route('inventory.inventory_sub_item.index') }}" class="{{ $sub_item_active }}"><i class='fa fa-cubes'></i>Inventory Sub Item</a></li>	 -->
	</ul>
</div> 