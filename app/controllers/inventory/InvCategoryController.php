<?php

class InvCategoryController extends BaseController {

	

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
		
		$title = 'Easy SchoolMate - Inventory Category Management';
		$breadcrumb = 'inventory.inventory_category.index:Category|Dashboard';
		$category_all=Category::orderBy('id')->paginate(Esm::paginate());	

		return View::make('inventory.category.index')
					->withTitle($title)
					->withCategory_all($category_all)
					->withBreadcrumb($breadcrumb);
					
	}


	public function create()
	{
		$title = 'Easy SchoolMate - Inventory Category Management';
		$breadcrumb = 'inventory.inventory_category.index:Category|Add Category';
		$category_lists = ['' => 'Select Base','0'=>'None'] + Category::orderBy('id')->lists('name', 'id');		
		$unit_lists =['' => 'Select Unit']+ Unit::orderBy('id')->lists('name', 'id');   
		   
	    return View::make('inventory.category.create')
						->withTitle($title)								
						->withBreadcrumb($breadcrumb)
						->withCategory_lists($category_lists)
						->withUnit_lists($unit_lists);			
						
	}



	public function store()
	{
	    $data = Input::all();
	    $validation = Category::validate($data,false,'');
		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;
				
		$name = Esm::stripSlashes(Esm::filterInput('name', Input::get('name')));
		$parent_id = Esm::filterInput('parent_id', Input::get('parent_id'));	
	    $code =Esm::filterInput('code',Input::get('code'));	   
	
	    $code_count=Category::whereCode($code)->count();
	    if($code_count>0) :
			$error_message = 'This Category Code Already Taken';
			return Redirect::back()->withError_message($error_message);
		endif;
	    $currentuserid = Auth::user()->id;	
		
		$insert_new_row= new Category;
		$insert_new_row->name=$name;
		$insert_new_row->parent_id=$parent_id;
		$insert_new_row->code=$code;		
		$insert_new_row->created_by_user_id=$currentuserid;		
		$insert_new_row->save();
		$insertedId = $insert_new_row->id;

		$id=$insertedId;	
		$count = Category::where('id', '<=', $insertedId)->count();
		$page = ceil($count/Esm::paginate());		
		
		$message = 'You have successfully inserted a new Category';
		return Redirect::route('inventory.inventory_category.index',['page' => $page])
						->withMessage($message)
						->withId($id);

	}

	public function show($id)
	{
		//
	}


	public function edit($id)
	{
		$title = 'Easy SchoolMate - Inventory Category Management';
		$breadcrumb = 'inventory.inventory_category.index:Product|Edit Product';
		$product_lists = ['' => 'Select Base','0'=>'None'] + Category::orderBy('id')->lists('name', 'id');		
		$status_lists = ['1' => 'Active'] + ['0' => 'Inactive'] ; 
		$unit_lists =['' => 'Select Unit']+ Unit::orderBy('id')->lists('name', 'id');
		$type_lists = ['1' => 'General'] + ['2' => 'Maintenance'] ; 

		$edit_product=Category::find($id);
	   
	   
    return View::make('inventory.category.edit')
					->withTitle($title)								
					->withBreadcrumb($breadcrumb)
					->withStatus_lists($status_lists)
					->withUnit_lists($unit_lists)
					->withEdit_product($edit_product)	
					->withType_lists($type_lists)
					->withProduct_lists($product_lists);
	}


	
	public function update($id)
	{
		$data = Input::all();
		$validation = Category::validate($data,true,$id);		
		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$name = Esm::stripSlashes(Input::get('name'));
		$parent_id = Esm::stripSlashes(Input::get('parent_id'));
		$code = Esm::stripSlashes(Input::get('code'));
		$status = Esm::stripSlashes(Input::get('status'));
		$approve_type = Esm::stripSlashes(Input::get('approve_type'));

		/*$code_count=Category::whereCode($code)->whereNotIn('id',[$id])->count();
	    if($code_count>0) :
			$error_message = 'This Category Code Already Taken';
			return Redirect::back()->withError_message($error_message);
		endif;*/
 
        $currentuserid = Auth::user()->id;		
		
		$update_new_row=Category::find($id);
		$update_new_row->name=$name;
		$update_new_row->parent_id=$parent_id;
		$update_new_row->code=$code;	
		$update_new_row->updated_by_user_id=$currentuserid;		
		$update_new_row->save();


		$count = Category::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());	


		$message = 'You have successfully updated Category';
	    return Redirect::route('inventory.inventory_category.index',['page' => $page])
					->withMessage($message)
					->withId($id);
	}


	public function destroy($id)
	{
		//
	}

	public function getFilterload($parent_id)
	{

		$product=Product::find($parent_id);
		$product_code=$product->code;

	    $current_use = Counter::where('product_id','=',$parent_id)->pluck('current_use');
	    if($product_code>10)
	    {
		    $current_use=str_pad($current_use+1,'3','0',STR_PAD_LEFT);
		    $code_generated=$product_code.$current_use;
	    }
	    
	    else
	    {

		    $current_use=str_pad($current_use+1,'5','0',STR_PAD_LEFT);
		    $code_generated=$product_code.$current_use;
	    }

	    return Response::json(['success' => true, 'code_generated' => $code_generated]);

	}




}
