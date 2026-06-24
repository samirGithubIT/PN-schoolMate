<?php

class AccountCategoryController extends \BaseController {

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
		
		$title = 'Easy SchoolMate - Account Category Management';
		$breadcrumb = 'account.account_category.index:Account|Dashboard';
		$category_all=AccountCategory::orderBy('id','desc')->paginate(Esm::paginate());		
	
		return View::make('account.category.index')
			->withTitle($title)
			->withCategory_all($category_all)
			->withBreadcrumb($breadcrumb);
					
	}


	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{
		$category_all=[''=>'-Please Select-','0'=>'root']+AccountCategory::orderBy('id')->lists('name','id');		

		return View::make('account.category.create')
		->withCategory_all($category_all);
	}


	/**
	 * Store a newly created resource in storage.
	 *
	 * @return Response
	 */
	public function store()
	{
		$data = Input::all();
		$validation = AccountCategory::Validate($data);

		if($validation->fails()) :
			return Redirect::back()->withErrors($validation);
		endif;
		$name=Input::get('name');
		$parent_id=Input::get('parent_id');

		$category=new AccountCategory;
		$category->name=$name;
		$category->parent_id=$parent_id;
		$category->save();

		$message = 'You have successfully create a new category';
		return Redirect::route('account.account_category.index')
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
		$category = AccountCategory::find($id);
		$category_all=[''=>'-Please Select-','0'=>'root']+AccountCategory::orderBy('id')->lists('name','id');		


		$title = 'Easy SchoolMate - Edit Account Category';
		$breadcrumb = 'account.account_category.edit:Edit| Account Category';
		return View::make('account.category.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withCategory($category)
					->withCategory_all($category_all);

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
		$validation = AccountCategory::Validate($data);

		if($validation->fails()) :
			return Redirect::back()->withErrors($validation);
		endif;
		$name=Input::get('name');
		$parent_id=Input::get('parent_id');

		$category=AccountCategory::find($id);
		$category->name=$name;
		$category->parent_id=$parent_id;
		$category->update();

		$message = 'You have successfully update a new category';
		return Redirect::route('account.account_category.index')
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
