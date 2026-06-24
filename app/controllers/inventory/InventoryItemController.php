<?php

class InventoryItemController extends BaseController {

	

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
	$breadcrumb = 'inventory.inventory_item.index:Products|Dashboard';
	$item_all=Item::orderBy('id')->paginate(Esm::paginate());		

	return View::make('inventory.item.index')
		->withTitle($title)
		->withItem_all($item_all)
		->withBreadcrumb($breadcrumb);
				
}

public function csvForm()
{
		
	$title = 'Easy SchoolMate - Inventory Category Management';
	$breadcrumb = 'inventory.inventory_item.index:Products|Dashboard';	
		
	return View::make('inventory.item.csv')
		->withTitle($title)		
		->withBreadcrumb($breadcrumb);
				
}

public function csvStore()
{
		
	$title = 'Easy SchoolMate - Inventory Category Management';
	$breadcrumb = 'inventory.inventory_item.index:Products|Dashboard';

	$data = Input::all();
	$validation = Item::csvValidate($data);

	$last_id = Item::whereRaw('id = (select max(`id`) from items)')->get();	
	if($validation->fails()) :
		return Redirect::back()->withErrors($validation);
	endif;

	if(Input::hasFile('csv_file')) :

		$file = Input::file('csv_file');
		$extension = $file->getClientOriginalExtension();

		if(strtolower($extension) == 'csv') :
			ini_set("auto_detect_line_endings", true);
			$tmp_file = $file->getRealPath();
			$handle = fopen($tmp_file, 'r');
			$handle2 = fopen($tmp_file, 'r');
			$csv_rolls = [];
			$row = 1;
			$csv_format=9;
			

			while(($fileop = fgetcsv($handle, 1000,",")) !== FALSE ) :
				if($row != 1) :
					if(count($fileop) == $csv_format) :						

						$item_name = $fileop[0];
						$category = $fileop[1];
						$code = $fileop[2];
						$status = $fileop[3];
						$reorder_level = $fileop[4];
						$description = $fileop[5];
						$unit = $fileop[6];
						$item_type = $fileop[7];
						$have_serial = $fileop[8];
							
						if($item_name=='' || empty($item_name) ) :
							$error_message = 'Item Name Can Not be Empty at Line '.$row;
							return Redirect::back()->withError_message($error_message);
						endif;
						if($category=='' || empty($category) ) :
							$error_message = 'Category Can Not be Empty at Line '.$row;
							return Redirect::back()->withError_message($error_message);
						endif;
						if($code=='' || empty($code) ) :
							$error_message = 'Code Can Not be Empty at Line '.$row;
							return Redirect::back()->withError_message($error_message);
						endif;
						if($status=='' || empty($status) ) :
							$error_message = 'Status Can Not be Empty at Line '.$row;
							return Redirect::back()->withError_message($error_message);
						endif;
						if($reorder_level=='' || empty($reorder_level) ) :
							$error_message = 'Reorder Lavel Can Not be Empty at Line '.$row;
							return Redirect::back()->withError_message($error_message);
						endif;
						if($unit=='' || empty($unit) ) :
							$error_message = 'Unit Can Not be Empty at Line '.$row;
							return Redirect::back()->withError_message($error_message);
						endif;
						if($item_type=='' || $item_type==0 ) :
						$error_message = 'Item Type Can Not be Empty at Line '.$row;
						return Redirect::back()->withError_message($error_message);
						endif;
						if($have_serial=='' ) :
							$error_message = ' Give This Item Have Serial or Not at Line '.$row;
							return Redirect::back()->withError_message($error_message);
						endif;
						//return $have_serial+6;
						if($have_serial!=0 && $have_serial!=1):
							$error_message = 'Have Serial Must be 0 or 1 at Line '.$row;
							return Redirect::back()->withError_message($error_message);
						endif;
						$name_count=Item::whereName($item_name)->count();
						$code_count=Item::whereCode($code)->count();
						$category_count=Product::whereId($category)->count();

						if($name_count>0):
							$error_message = 'This Item is already Exist at Line '.$row;
							return Redirect::back()->withError_message($error_message);
						endif;
						if($code_count>0):
							$error_message = 'This Item Code is already Exist or Duplicate at Line '.$row;
							return Redirect::back()->withError_message($error_message);
						endif;	
						if($category_count!=1):
							$error_message = 'This Categorye Not Found at Line '.$row;
							return Redirect::back()->withError_message($error_message);
						endif;			
						
					endif;
				endif;
				$row++;	
			endwhile;
			//return "hello";
			$row = 1;
			$f_id=0;
			//return count($fileop2 = fgetcsv($handle2, 1000,","));		
			while(($fileop2 = fgetcsv($handle2, 1000,",")) !== FALSE ) :
				if($row != 1) :
					if(count($fileop2) == $csv_format) :						
						//return 1;
						$item_name = $fileop2[0];
						$category = $fileop2[1];
						$code = $fileop2[2];
						$status = $fileop2[3];
						$reorder_level = $fileop2[4];
						$description = $fileop2[5];
						$unit = $fileop2[6];
						$item_type = $fileop2[7];
						$have_serial = $fileop2[8];
							
						$new_item_ins=new Item;
						$new_item_ins->name=$item_name;
						$new_item_ins->code=$code;
						$new_item_ins->group_id=$category;
						$new_item_ins->item_type=$item_type;
						$new_item_ins->description=$description;
						$new_item_ins->unit_id=$unit;
						$new_item_ins->reorder_level=$reorder_level;
						$new_item_ins->status=$status;
						$new_item_ins->have_serial=$have_serial;
						$new_item_ins->save();
						if($row==2):
						$f_id=$new_item_ins->id;
						endif;
						
					endif;
				endif;
				$row++;	
				
			endwhile;

			fclose($handle);
			fclose($handle2);				

		else :

			$error_message = 'Only CSV file type is acceptable';
			return Redirect::back()->withError_message($error_message);

		endif;
		
	else :

		$error_message = 'You have not selected any file';
		return Redirect::back()->withError_message($error_message);	

	endif;		

	$id=$f_id;
	//return $f_id;
	$count = Item::where('id', '<=', $id)->count();
	$page = ceil($count/Esm::paginate());		
		
	$message = 'You have successfully Uploaded CSV File';
	return Redirect::route('inventory.inventory_item.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

				
}

public function csvFormat()
{
		
	$file_path = public_path() . '/csv/item.csv';
	return Response::download($file_path);
				
}


public function create()
{
	$title = 'Easy SchoolMate - Inventory Category Management';
	$breadcrumb = 'inventory.inventory_item.index:Item|Add Item';
	$category_lists = ['' => 'Select Category'] + Category::orderBy('id')->lists('name', 'id');	
	$unit_lists =['' => 'Select Unit']+ Unit::orderBy('id')->lists('name', 'id');	
	   
    return View::make('inventory.item.create')
					->withTitle($title)								
					->withBreadcrumb($breadcrumb)
					->withCategory_lists($category_lists)
					->withUnit_lists($unit_lists);
					
}


public function store()
{
		$data = Input::all();
		
		$validation = Item::validate($data,false,'');		 	
      
		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$name = Esm::stripSlashes(Esm::filterInput('name', Input::get('name')));
		$category_id = Esm::filterInput('category_id', Input::get('category_id'));
		$code = Esm::stripSlashes(Esm::filterInput('code', Input::get('code')));		
	    $reorder_level =Esm::stripSlashes(Esm::filterInput('reorder_level',Input::get('reorder_level')));
	    $description =Esm::filterInput('description',Input::get('description'));
	    $unit =Esm::filterInput('unit',Input::get('unit'));	   
	    $serial =Esm::filterInput('serial',Input::get('serial'));	
	    

	    $currentuserid = Auth::user()->id;		
			
		$insert_new_row= new Item;
		$insert_new_row->name=$name;
		$insert_new_row->category_id=$category_id;
		$insert_new_row->code=$code;	
		$insert_new_row->reorder_level=$reorder_level;
		$insert_new_row->description=$description;
		$insert_new_row->unit_id=$unit;			
		$insert_new_row->have_serial=$serial;				
		$insert_new_row->created_by_user_id=$currentuserid;		
		$insert_new_row->save();
		$id = $insert_new_row->id;

		$count = Item::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());		
		
		$message = 'You have successfully inserted a new Item';
		return Redirect::route('inventory.inventory_item.index', ['page' => $page])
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
		$breadcrumb = 'inventory.inventory_item.index:Item|Edit Item';
		$category_lists = ['' => 'Select Category'] + Category::orderBy('id')->lists('name', 'id');		
		
		$unit_lists =['' => 'Select Unit']+ Unit::orderBy('id')->lists('name', 'id');	   	
		$edit_item=Item::find($id);		   
		   
	    return View::make('inventory.item.edit')
						->withTitle($title)								
						->withBreadcrumb($breadcrumb)					
						->withUnit_lists($unit_lists)				
						->withEdit_item($edit_item)							
						->withCategory_lists($category_lists);
	}



	public function update($id)
	{
		
		$data = Input::all();
		
		$validation = Item::validate($data,true,$id);		 	
   
		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$name = Esm::stripSlashes(Esm::filterInput('name', Input::get('name')));
		$category_id = Esm::filterInput('category_id', Input::get('category_id'));
		$code = Esm::stripSlashes(Esm::filterInput('code', Input::get('code')));	
	    $reorder_level=Esm::stripSlashes(Esm::filterInput('reorder_level', Input::get('reorder_level')));
	    $description =Esm::filterInput('description', Input::get('description'));
	    $unit =Esm::filterInput('unit', Input::get('unit'));    
	    $serial =Esm::filterInput('serial', Input::get('serial'));
	    

	    $currentuserid = Auth::user()->id;
	    $item_update=Item::find($id);
	    $item_update->name=$name;
		$item_update->category_id=$category_id;
		$item_update->code=$code;		
		$item_update->reorder_level=$reorder_level;
		$item_update->description=$description;
		$item_update->unit_id=$unit;
		$item_update->have_serial=$serial;		
		$item_update->updated_by_user_id=$currentuserid;		
		$item_update->save();

		$count = Item::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated Item';
		return Redirect::route('inventory.inventory_item.index', ['page' => $page])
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

	    $current_use_item = Counter::where('product_id','=',$parent_id)->pluck('current_use_item');
	    if($product_code>1000)
	    {
		    $current_use=str_pad($current_use_item+1,'4','0',STR_PAD_LEFT);
		    $code_generated=$product_code.$current_use;
	    }
	    
	    else
	    {

		    $current_use=str_pad($current_use_item+1,'5','0',STR_PAD_LEFT);
		    $code_generated=$product_code.$current_use;
	    }

	    return Response::json(['success' => true, 'code_generated' => $code_generated]);

	}

	public function getFilterloadB($warehouse_id) {

	    $store_list = Warehouse::join('stores', 'stores.warehouse_id', '=', 'warehouses.id')
						->where(function($query) use ($warehouse_id) {

						if(isset($warehouse_id) && $warehouse_id != '') :
							$query->whereWarehouse_id($warehouse_id);
								endif;	

						})->select('stores.*')->orderBy('id')->lists('name', 'id');    


	    return Response::json(['success' => true, 'store_list' => $store_list]);

	}


}
