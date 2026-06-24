<?php

class InvStoreController extends BaseController {


	public function __construct() {

		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.inventory.cost');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}

	public function index()
	{
		$title = 'Easy SchoolMate - Inventory Store Management';
		$breadcrumb = 'inventory.inventory_store.index:Store|Dashboard';
		$store_all = Store::orderBy('id')->paginate(Esm::paginate());

		return View::make('inventory.store.index')
					->withTitle($title)
					->withStore_all($store_all)					
					->withBreadcrumb($breadcrumb);					
	}


	public function create()
	{
		$title = 'Easy SchoolMate - Inventory Store Management';
		$breadcrumb = 'inventory.inventory_store.index:Store|Add Store';	    
	   
		return View::make('inventory.store.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);
					
					
	}


	public function store()
	{
		$data = Input::all();
		$validation = Store::validate($data,false,'');;

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$name = Esm::stripSlashes(Esm::filterInput('name', Input::get('name')));
        $currentuserid = Auth::user()->id;	

		$insert_new_row= new Store;
		$insert_new_row->name=$name;		
		$insert_new_row->created_by_user_id=$currentuserid;		
		$insert_new_row->save();

		$message = 'You have successfully inserted a new Store';
		return Redirect::route('inventory.inventory_store.index')
						->withMessage($message);						

	}


	public function show($id)
	{
		//
	}


	public function edit($id)
	{
		$title = 'Easy SchoolMate - Inventory Store Management';
		$breadcrumb = 'inventory.inventory_store.index:Store|Edit Store';
		
		$store_result = Store::find($id);
		return View::make('inventory.store.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withStore_result($store_result);				
	}



	public function update($id)
	{
		$data = Input::all();
		$validation = Store::validate($data,true,$id);
		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$name = Esm::stripSlashes(Esm::filterInput('name', Input::get('name')));		
		$currentuserid = Auth::user()->id;		

		$update_warehouse= Store::find($id);
		$update_warehouse->name=$name;		
		$update_warehouse->updated_by_user_id=$currentuserid;		
		$update_warehouse->save();

		$message = 'You have successfully updated Store';
		return Redirect::route('inventory.inventory_store.index')
						->withMessage($message)
						->withId($id);
	}


	public function destroy($id)
	{
		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;
		$store_del = Store::find($id);
		$store_del->delete();		
		
		$error_message = 'You have deleted one row';
		return Redirect::back()->withError_message($error_message);
	}


}
