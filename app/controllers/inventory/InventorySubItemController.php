<?php

class InventorySubItemController extends BaseController {



	public function __construct() {

		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.inventory.sub_item');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);		

	}



	public function index() {

		$title  = 'Easy SchoolMate - Inventory Sub Item Management';
		$breadcrumb = 'inventory.inventory_sub_item.index:Inventory Sub Item Management|Dashboard';
		
		$inventories = ['' => 'Select Parent Item'] + Inventory::lists('name', 'id');		
		$status_lists = ['' => 'Select Status', '1' => 'Usable', '2' => 'Repairable', 0 => 'Damage'];

		$invent_sub_items = InventSubItem::paginate(Esm::paginate());

		return View::make('inventory.subitem.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withInventories($inventories)
					->withStatus_lists($status_lists)
					->withInvent_sub_items($invent_sub_items);

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$invent_sub_item = InventSubItem::find($id);
		$invent_sub_item->status = Input::get('status');
		$invent_sub_item->update();

		$message = 'You have successfully updated the sub item';
		return Redirect::back()->withMessage($message)->withId($id);

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$invent_sub_item = InventSubItem::find($id);
		$invent_sub_item->delete();

		$error_message = 'You have deleted the sub item';
		return Redirect::back()->withError_message($error_message);				

	}



	public function search() {

		$title  = 'Easy SchoolMate - Inventory Sub Item Management';
		$breadcrumb = 'inventory.inventory_sub_item.index:Inventory Sub Item Management|Dashboard';

		//search inventory cost outcomes
		$icost_id = Esm::filterInput('icost_id', Input::get('icost_id'));
		$inventory_id = Esm::filterInput('inventory_id', Input::get('inventory_id'));
		$identifier_tag = Esm::filterInput('identifier_tag', Input::get('identifier_tag'));
		$status = Esm::filterInput('status', Input::get('status'));

		$invent_sub_items = Esm::searchSubItem($icost_id, $inventory_id, $identifier_tag, $status);

		$inventories = ['' => 'Select Parent Item'] + Inventory::lists('name', 'id');		
		$status_lists = ['' => 'Select Status', '1' => 'Usable', '2' => 'Repairable', 0 => 'Damage'];

		return View::make('inventory.subitem.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withInventories($inventories)
					->withStatus_lists($status_lists)
					->withInvent_sub_items($invent_sub_items)
					->withIcost_id($icost_id)
					->withInventory_id($inventory_id)
					->withIdentifier_tag($identifier_tag)
					->withStatus($status);		

	}



}