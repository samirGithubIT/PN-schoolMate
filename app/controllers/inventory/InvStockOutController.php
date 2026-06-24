<?php

class InvStockOutController extends BaseController {

	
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
		$breadcrumb = 'inventory.inventory_stock_out.index:Store Out|Dashboard';
		$issue_all=IssueMaster::orderBy('id')->paginate(Esm::paginate());
				
		return View::make('inventory.stock_out.index')
					->withTitle($title)
					->withIssue_all($issue_all)
					->withBreadcrumb($breadcrumb);				
	}

	public function search() {

		$title = 'Easy SchoolMate - Inventory Store Management';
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
		$title = 'Easy SchoolMate - Inventory Store Management';
		$breadcrumb = 'inventory.inventory_stock_out.index:Store Out|Add Store Out';
	
	    $item_list =  ['' => '--Select--'] ; 
	    $category_list =  ['' => '--Select--'] + Category::orderBy('id')->lists('name', 'id'); 	   
	   
	    $issue_id=StockCounter::whereId(2)->pluck('current_use')+1;	 
	    $date=date("d-m-Y");
	    $ins='';	   		 	
		   
	    return View::make('inventory.stock_out.create')
						->withTitle($title)								
						->withBreadcrumb($breadcrumb)					
						->withItem_list($item_list)	
						->withCategory_list($category_list)
						->withDate($date)
						->withIns($ins)							
						->withIssue_id($issue_id);					
	}

	public function store()
	{
		$data = Input::all();
		$issue_id=Input::get('issue_id');	
		$to_whom=Input::get('ins');		

	    $date=date("Y-m-d");
	    $req_master_id=IssueMaster::where('issue_id','=',$issue_id)->pluck('id');
	     if ($req_master_id==0 || $req_master_id=='') :
	    	$error_message = 'Add At Least One Item';
			return Redirect::back()->withError_message($error_message);
	    endif;
	    $id=$req_master_id;
	    $update_req_master=IssueMaster::find($req_master_id);
	    $update_req_master->status=1;
	    $update_req_master->date=$date;
	    $update_req_master->to_whom=$to_whom;	    
	    $update_req_master->save();

	    $count = IssueMaster::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully Submittied';
		return Redirect::route('inventory.inventory_stock_out.index', ['page' => $page])
						->withMessage($message)
						->withId($id);


	}



	public function show($id)
	{
		//
	}

	public function deleteRow($id)
	{
		IssueDetail::find($id)->delete();
		echo json_encode(1);
	}



	public function edit($id)
	{
		$title = 'Easy SchoolMate - Inventory Store Management';
		$breadcrumb = 'inventory.inventory_stock_out.index:Store Out|Edit Store Out';	
		
		$req_master=IssueMaster::where('issue_id','=',$id)->get();		
		$req_table=IssueDetail::where('issue_master_id','=',$req_master[0]->id)->get();		

		$item_list =  ['' => '--Select--'] ; 
	    $category_list =  ['' => '--Select--'] + Category::orderBy('id')->lists('name', 'id'); 
	   
	   
	    $req=$id;	   
	   	$issue_id=$id;	   
	 	$date=$req_master[0]->date;
		$ins=$req_master[0]->to_whom;	
		$edt=1;		   
		   
	    return View::make('inventory.stock_out.edit')
						->withTitle($title)								
						->withBreadcrumb($breadcrumb)						
						->withItem_list($item_list)	
						->withCategory_list($category_list)					
						->withReq_table($req_table)	
						->withEdt($edt)
						->withIns($ins)
						->withDate($date)				
						->withIssue_id($issue_id);											
					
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

	    $details=IssueDetail::whereIssue_master_id($id)->get();
	    return View::make('inventory.stock_out.table')->withDetails($details);
	    	    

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
		$issue_id = Esm::filterInput('issue_id', Input::get('issue_id'));
		$ins = Esm::filterInput('ins', Input::get('ins'));

		//$req=explode('-', $req_id );

	    $req_count=IssueMaster::whereIssue_id($issue_id)->count();
	    if($req_count==0):
	    	$date=date("Y-m-d"); 
	    	$currentuserid = Auth::user()->id;	        
			
			$insert_new_row= new IssueMaster;
			$insert_new_row->issue_id=$issue_id;
			$insert_new_row->to_whom=$ins;
			$insert_new_row->created_by_user_id=$currentuserid;
			$insert_new_row->date=$date;					
			$insert_new_row->status=0;
			$insert_new_row->save();
			$insertedId = $insert_new_row->id;

			$insert_new_row2= new IssueDetail;
			$insert_new_row2->issue_master_id=$insertedId;
			$insert_new_row2->item_id=$item;			
			$insert_new_row2->quantity=$quantity;		
			$insert_new_row2->save();
			$ins_id=$insert_new_row2->id;

			$update_counter=StockCounter::find(2);
			$update_counter->current_use=$issue_id;
			$update_counter->save();

		    return Response::json(['success' => true, 'ins_id' => $ins_id]);
	    else :


	    	$req_master_id=IssueMaster::where('issue_id','=',$issue_id)->pluck('id');
   			$req_dtl_count=IssueDetail::where('issue_master_id','=',$req_master_id)->where('item_id','=',$item)->count();
   			if($req_dtl_count>0):
   				echo json_encode(1);
   				exit;
   				
   			else:

   				$update_master=IssueMaster::find($req_master_id);
				$update_master->to_whom=$ins;
				$update_master->save();

		    	$insert_new_row2= new IssueDetail;
				$insert_new_row2->issue_master_id=$req_master_id;
				$insert_new_row2->item_id=$item;		
				$insert_new_row2->quantity=$quantity;		
				$insert_new_row2->save();
				$ins_id=$insert_new_row2->id;
			
				return Response::json(['success' => true, 'ins_id' => $ins_id]);
			endif;	    	

	    endif;
	}
	
	
	public function voucherDownload($id)
	{
		$issue_master = IssueMaster::whereId($id)->first();
		$inventorys = Inventory::whereIssue_master_id($id)->get();

		$school = School::whereId(Session::get('school_id'))->first();
    $logo_path = ltrim($school->logo, '/');
    $school_logo = "<img src='" . $logo_path . "' class='logo'/>";
    $logo_path = explode('/', $logo_path);

    include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
   	$mpdf = new mPDF();
   	$mpdf->allow_charset_conversion = true;
    $mpdf->charset_in = 'UTF-8';
    $mpdf->AddPage('L');
    $mpdf->WriteHTML(View::make('inventory.stock_out.voucher')->withSchool($school)->withLogo_path($logo_path)->withIssue_master($issue_master)->withInventorys($inventorys));
   	$mpdf->Output('voucher.pdf', 'I');
	}


}
