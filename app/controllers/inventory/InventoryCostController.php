<?php

class InventoryCostController extends BaseController {



	public function __construct() {

		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.inventory.cost');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);		

	}



	public function index() {

		$title = 'Easy SchoolMate - Inventory Cost Management';
		$breadcrumb = 'inventory.icost.index:Inventory Cost Management|Dashboard';
		$icosts = Icost::orderBy('date', 'desc')->paginate(Esm::paginate());
		$inventories = ['' => 'Select Item'] + Inventory::lists('name', 'id');

		return View::make('inventory.cost.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withIcosts($icosts)
					->withInventories($inventories);

	}



	public function create() {

		$title = 'Easy SchoolMate - Add Inventory Cost';
		$breadcrumb = 'inventory.icost.index:Inventory Cost Management|Add Cost';
		$inventory_lists = ['' => 'Select inventory item'] + Inventory::lists('name', 'id');

		return View::make('inventory.cost.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withInventory_lists($inventory_lists);

	}



	public function store() {

		$data = Input::all();
		$validation = Icost::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$icost = new Icost;
		$icost->inventory_id = Input::get('inventory_id');
		$icost->date = Input::get('date');
		$icost->quantity = Input::get('quantity');
		$icost->per_unit_price = Input::get('per_unit_price');
		$icost->total_cost = Input::get('total_cost');	
		$icost->save();

		$id = $icost->id;

		//Insert Inventory Sub Item
		$inventory_id = Input::get('inventory_id');
		$inventory = Inventory::whereId($inventory_id)->first();
		$shortname = $inventory->shortname;

		$min = 1;
		$max = Input::get('quantity');

		foreach(range($min, $max) as $index) :

			$sub_item = new InventSubItem;
			$sub_item->inventory_id = $inventory_id;
			$sub_item->icost_id = $id;
			$sub_item->identifier_tag = $shortname . '-' . $id . '-' . $index;
			$sub_item->save();

		endforeach;	

		//Pagination Page
		$date = Input::get('date');
		$count = Icost::where('date', '>=', $date)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully created a new inventory item cost';
		return Redirect::route('inventory.icost.index', ['page' => $page])
						->withMessage($message)
						->withId($id);	

	}



	public function show($id) {

		$icost = Icost::find($id);
		$title = 'Easy SchoolMate - Inventory Cost Id - #' . $icost->id;
		$breadcrumb = 'inventory.icost.index:Inventory Cost Management|Cost Id #' . $icost->id;

		return View::make('inventory.cost.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withIcost($icost);

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Inventory Cost';
		$breadcrumb = 'inventory.icost.index:Inventory Cost Management|Edit Inventory Cost';
		$icost = Icost::find($id);
		$inventory_lists = ['' => 'Select inventory item'] + Inventory::lists('name', 'id');

		return View::make('inventory.cost.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withIcost($icost)
					->withInventory_lists($inventory_lists);

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;			

		$data = Input::all();
		$validation = Icost::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$icost = Icost::find($id);
		$icost->inventory_id = Input::get('inventory_id');
		$icost->date = Input::get('date');
		$icost->quantity = Input::get('quantity');
		$icost->per_unit_price = Input::get('per_unit_price');
		$icost->total_cost = Input::get('total_cost');
		$icost->update();

		//Delete Old Sub Item & Insert updated Sub Item
		InventSubItem::whereIcost_id($id)->delete();

		$inventory_id = Input::get('inventory_id');
		$inventory = Inventory::whereId($inventory_id)->first();
		$shortname = $inventory->shortname;

		$min = 1;
		$max = Input::get('quantity');

		foreach(range($min,$max) as $index) :

			$sub_item = new InventSubItem;
			$sub_item->inventory_id = $inventory_id;
			$sub_item->icost_id = $id;
			$sub_item->identifier_tag = $shortname . '-' . $id . '-' . $index;
			$sub_item->save();

		endforeach;	

		//Pagination Page
		$date = Input::get('date');
		$count = Icost::where('date', '>=', $date)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the inventory cost';		
		return Redirect::route('inventory.icost.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$icost = Icost::find($id);
		$icost->delete();

		InventSubItem::whereIcost_id($id)->delete();

		$error_message = 'You have deleted the inventory cost';
		return Redirect::back()->withError_message($error_message);	

	}



	public function search() {

		$title = 'Easy SchoolMate - Inventory Cost Management';
		$breadcrumb = 'inventory.icost.index:Inventory Cost Management|Dashboard';

		//search inventory cost outcomes
		$start_date = Esm::filterInput('start_date', Input::get('start_date'));
		$end_date = Esm::filterInput('end_date', Input::get('end_date'));
		$inventory_id = Esm::filterInput('inventory_id', Input::get('inventory_id'));

		$icosts = Esm::searchInventoryCost($start_date, $end_date, $inventory_id);
		$total_icosts = Esm::totalIcosts($start_date, $end_date, $inventory_id);

		//search filter form data
		$inventories = ['' => 'Select Item'] + Inventory::lists('name', 'id');

		return View::make('inventory.cost.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withIcosts($icosts)
					->withInventories($inventories)
					->withStart_date($start_date)
					->withEnd_date($end_date)
					->withInventory_id($inventory_id)
					->withTotal_icosts($total_icosts);		

	}



}