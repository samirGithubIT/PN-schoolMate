<?php

class InvUnitController extends BaseController {

	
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

		$title = 'Easy SchoolMate - Inventory Unit Management';
		$breadcrumb = 'inventory.inventory_unit.index:Unit|Dashboard';
		$unit_all = Unit::orderBy('id')->paginate(Esm::paginate());	
		
		return View::make('inventory.unit.index')
					->withTitle($title)
					->withUnit_all($unit_all)					
					->withBreadcrumb($breadcrumb);					
	}

	
	public function create()
	{
		$title = 'Easy SchoolMate - Inventory Unit Management';
		$breadcrumb = 'inventory.inventory_unit.index:Unit|Add Unit';	   
	   
		return View::make('inventory.unit.create')
					->withTitle($title)									
					->withBreadcrumb($breadcrumb);					
	}


	
	public function store()
	{
		$data = Input::all();
		$validation = Unit::validate($data,false,'');

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$name = Esm::filterInput('name', Input::get('name'));		

		$insert_new_row = new Unit;
		$insert_new_row->name = $name;
		$insert_new_row->save();

		$message = 'You have successfully inserted a new Unit';
		return Redirect::route('inventory.inventory_unit.index')
						->withMessage($message);					

	}


	public function show($id)
	{
		//
	}


	public function edit($id)
	{
		$title = 'Easy SchoolMate - Inventory Unit Management';
		$breadcrumb = 'inventory.inventory_unit.index:Unit|Edit Unit';
		
		$unit_result = Unit::find($id);	   
	  
		return View::make('inventory.unit.edit')
					->withTitle($title)					
					->withBreadcrumb($breadcrumb)
					->withUnit_result($unit_result);					
					
	}


	public function update($id)
	{
		$data = Input::all();

		$validation = Unit::updateValidate($data,$id);
		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$name = Esm::filterInput('name', Input::get('name'));		

		$update_unit= Unit::find($id);
		$update_unit->name = $name;
		$update_unit->save();

		$message = 'You have successfully updated Unit';
		return Redirect::route('inventory.inventory_unit.index')
						->withMessage($message)
						->withId($id);
	}

	
	public function destroy($id)
	{
		
	}


}
