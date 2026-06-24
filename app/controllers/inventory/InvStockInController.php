<?php

class InvStockInController extends BaseController {

	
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
		
		$title = 'Easy SchoolMate - Inventory Stock Management';
		$breadcrumb = 'inventory.inventory_stock_in.index:Store In|Dashboard';
		$requisition_all=ReqMaster::orderBy('id')->paginate(Esm::paginate());
				
		return View::make('inventory.stock_in.index')
					->withTitle($title)
					->withRequisition_all($requisition_all)
					->withBreadcrumb($breadcrumb);				
	}

	public function search() {

		$title = 'Easy SchoolMate - Inventory Stock Management';
		$breadcrumb = 'inventory.inventory_stock_in.index:Store In|Dashboard';

		$req_id = Esm::filterInput('req_id', Input::get('req_id'));
		$requisition_all = Esm::searchReq($req_id);
		
		return View::make('inventory.stock_in.search')
					->withTitle($title)								
					->withBreadcrumb($breadcrumb)
					->withRequisition_all($requisition_all);

	}


	
	public function create()
	{
		$title = 'Easy SchoolMate - Inventory Stock Management';
		$breadcrumb = 'inventory.inventory_stock_in.index:Store In|Add Store In';
	
	    $item_list =  ['' => '--Select--'] ; 
	    $category_list =  ['' => '--Select--'] + Category::orderBy('id')->lists('name', 'id'); 
	   
	   
	    $req_id=StockCounter::whereId(1)->pluck('current_use')+1;
	   	$req_id=$req_id;
	    $date=date("d-m-Y");
	   	$user_name = Auth::user()->name;	 	
		   
	    return View::make('inventory.stock_in.create')
						->withTitle($title)								
						->withBreadcrumb($breadcrumb)					
						->withItem_list($item_list)	
						->withCategory_list($category_list)
						->withDate($date)
						->withUser_name($user_name)
						->withReq_id($req_id);						
												
					
	}




	public function store()
	{
		$data = Input::all();
		$req_id=Input::get('req_id');		
	    $date=date("Y-m-d");
	    $req_master_id=ReqMaster::where('req_id','=',$req_id)->pluck('id');
	     if ($req_master_id==0 || $req_master_id=='') :
	    	$error_message = 'Add At Least One Item';
			return Redirect::back()->withError_message($error_message);
	    endif;
	    $id=$req_master_id;
	    $update_req_master=ReqMaster::find($req_master_id);
	    $update_req_master->status=1;
	    $update_req_master->req_date=$date;
	    $update_req_master->save();

	    $count = ReqMaster::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully Submittied a new Requisition';
		return Redirect::route('inventory.inventory_stock_in.index', ['page' => $page])
						->withMessage($message)
						->withId($id);


	}



	public function show($id)
	{
		//
	}

	public function deleteRow($id)
	{
		ReqDetail::find($id)->delete();
		echo json_encode(1);
	}



	public function edit($id)
	{
		$title = 'Easy SchoolMate - Inventory Stock Management';
		$breadcrumb = 'inventory.inventory_stock_in.index:Store|Edit Store';	
		
		$req_master=ReqMaster::where('req_id','=',$id)->get();		
		$req_table=ReqDetail::where('req_master_id','=',$req_master[0]->id)->get();
		//return $req_table;

		$item_list =  ['' => '--Select--'] ; 
	    $category_list =  ['' => '--Select--'] + Category::orderBy('id')->lists('name', 'id'); 
	   
	   
	    $req=$id;	   
	   	$req_id=$id;	   
	 	$date=$req_master[0]->req_date;
		
		$edt=1;		   
		   
	    return View::make('inventory.stock_in.edit')
						->withTitle($title)								
						->withBreadcrumb($breadcrumb)						
						->withItem_list($item_list)	
						->withCategory_list($category_list)					
						->withReq_table($req_table)	
						->withEdt($edt)
						->withDate($date)				
						->withReq_id($req_id);											
					
	}


	public function update($id)
	{
		
	}


	public function destroy($id)
	{
		//
	}

	public function getItem($id) {

	   $item_list =Item::where('category_id','=',$id)->get();
	   
	    $item_arr=[];
	    foreach ($item_list as  $value):
	    	$item_arr[$value->id]=$value->name;
	    endforeach;	

	    return Response::json(['success' => true, 'item_arr' => $item_arr]);

	}


	public function getFilterload($id) {

	    $item=Item::find($id);
		$unit_name=$item->unit->name;

	    return Response::json(['success' => true, 'unit_name' => $unit_name]);

	}

	public function getDetails($id) {

	    $details=ReqDetail::whereReq_master_id($id)->get();
	    return View::make('inventory.stock_in.table')->withDetails($details);
	    	    

	}


	public function add_row($count)
	{
		$data['count']=$count;
		$data['category_list']= ['' => 'Select Category'] + Product::where('id','>',3)->orderBy('id')->lists('name', 'id');
		$data['item']= ['' => 'Select Item'] ;
		return View::make('inventory.stock_in.add_row',$data);
	}

	public function saveDraft()
	{

		$category = Esm::filterInput('category', Input::get('category'));
		$item = Esm::filterInput('item', Input::get('item'));
		$quantity = Esm::filterInput('quantity', Input::get('quantity'));		
		$req_id = Esm::filterInput('req_id', Input::get('req_id'));
		$unit_price = Esm::filterInput('unit_price', Input::get('unit_price'));

		//$req=explode('-', $req_id );

	    $req_count=ReqMaster::whereReq_id($req_id)->count();
	    if($req_count==0):
	    	$date=date("Y-m-d"); 
	    	$currentuserid = Auth::user()->id;	        
			
			$insert_new_row= new ReqMaster;
			$insert_new_row->req_id=$req_id;
			$insert_new_row->created_by_user_id=$currentuserid;
			$insert_new_row->req_date=$date;					
			$insert_new_row->status=0;
			$insert_new_row->save();
			$insertedId = $insert_new_row->id;

			$insert_new_row2= new ReqDetail;
			$insert_new_row2->req_master_id=$insertedId;
			$insert_new_row2->item_id=$item;			
			$insert_new_row2->quantity=$quantity;		
			$insert_new_row2->unit_price=$unit_price;		
			$insert_new_row2->total_price=$unit_price*$quantity;		
			$insert_new_row2->save();
			$ins_id=$insert_new_row2->id;

			$update_counter=StockCounter::find(1);
			$update_counter->current_use=$req_id;
			$update_counter->save();

		    return Response::json(['success' => true, 'ins_id' => $ins_id]);
	    else :


	    	$req_master_id=ReqMaster::where('req_id','=',$req_id)->pluck('id');
   			$req_dtl_count=ReqDetail::where('req_master_id','=',$req_master_id)->where('item_id','=',$item)->count();
   			if($req_dtl_count>0):
   				echo json_encode(1);
   				exit;
   				
   			else:	
	    	$insert_new_row2= new ReqDetail;
			$insert_new_row2->req_master_id=$req_master_id;
			$insert_new_row2->item_id=$item;		
			$insert_new_row2->quantity=$quantity;		
			$insert_new_row2->unit_price=$unit_price;		
			$insert_new_row2->total_price=$unit_price*$quantity;	
			$insert_new_row2->save();
			$ins_id=$insert_new_row2->id;
			//echo json_encode(2);
			return Response::json(['success' => true, 'ins_id' => $ins_id]);
			endif;	    	

	    endif;	


	}


}
