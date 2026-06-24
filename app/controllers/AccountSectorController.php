<?php

class AccountSectorController extends \BaseController {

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
		
		$title = 'Easy SchoolMate - Account Sector Management';
		$breadcrumb = 'account.account_sector.index:Account|Dashboard';
		$sector_all=AccountSector::orderBy('id','desc')->get();		
	
		return View::make('account.sector.index')
			->withTitle($title)
			->withSector_all($sector_all)
			->withBreadcrumb($breadcrumb);
					
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{
		$title = 'Easy SchoolMate - Account Sector Management';
		$breadcrumb = 'account.account_sector.create:Account|Sector|Create';

		$category_all=AccountCategory::all_category();
		$account_sector_type_all=AccountSectorType::all_account_sector_type();

		return View::make('account.sector.create')
			->withTitle($title)
			->withCategory_all($category_all)
			->withAccount_sector_type_all($account_sector_type_all)
			->withBreadcrumb($breadcrumb);
	}


	/**
	 * Store a newly created resource in storage.
	 *
	 * @return Response
	 */
	public function store()
	{
		$data = Input::all();
		$validation = AccountSector::Validate($data);

		if($validation->fails()) :
			return Redirect::back()->withErrors($validation);
		endif;
		$name=Input::get('name');
		$category_id=Input::get('category_id');
		$type_id=Input::get('type_id');

		$category=new AccountSector;
		$category->name=$name;
		$category->category_id=$category_id;
		$category->type_id=$type_id;
		$category->save();

		$message = 'You have successfully create a new sector';
		return Redirect::route('account.account_sector.index')
						->withMessage($message);
	}


	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function show($id)
	{
		//
	}


	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function edit($id)
	{
		$title = 'Easy SchoolMate - Account Sector Management';
		$breadcrumb = 'account.account_sector.edit:Account|Sector|Edit';

		$sector=AccountSector::find($id);
		$category_all=AccountCategory::all_category();
		$account_sector_type_all=AccountSectorType::all_account_sector_type();

		return View::make('account.sector.edit')
			->withTitle($title)
			->withSector($sector)
			->withCategory_all($category_all)
			->withAccount_sector_type_all($account_sector_type_all)
			->withBreadcrumb($breadcrumb);
	}


	/**
	 * Update the specified resource in storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function update($id)
	{
		$data = Input::all();
		$validation = AccountSector::Validate($data);

		if($validation->fails()) :
			return Redirect::back()->withErrors($validation);
		endif;
		$name=Input::get('name');
		$category_id=Input::get('category_id');
		$type_id=Input::get('type_id');

		$category=AccountSector::find($id);
		$category->name=$name;
		$category->category_id=$category_id;
		$category->type_id=$type_id;
		$category->update();

		$message = 'You have successfully update a sector';
		return Redirect::route('account.account_sector.index')
						->withMessage($message);
	}


	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function destroy($id)
	{
		//
	}


}
