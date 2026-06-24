<?php

class InvOutStoreController extends BaseController {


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
		$title = 'Easy SchoolMate - Inventory Stock Out Management';
		$breadcrumb = 'inventory.inventory_out_store.index:Final Store Out |Dashboard';	
		$issue_all=IssueMaster::where('status','>',0)->orderBy('id')->paginate(Esm::paginate());	

		return View::make('inventory.sr_out.index')
					->withTitle($title)
					->withIssue_all($issue_all)
					->withBreadcrumb($breadcrumb);				
	}

	public function search() {

		$title = 'Inventory Management - Store Requisition';
		$breadcrumb = 'store.sr.index:Store Requisition|Dashboard';

		$issue_id = Esm::filterInput('issue_id', Input::get('issue_id'));
		$issue_all = Esm::searchSr($issue_id);		

		return View::make('store_module.store_req.search')
					->withTitle($title)								
					->withBreadcrumb($breadcrumb)
					->withIssue_all($issue_all);
	}



	public function create()
	{
		$title = 'Inventory Management - New Store Requisition';
		$breadcrumb = 'store.sr.index:Store Requisition| New Store Requisition';
		$current_user = Auth::user()->id;
		$user=User::find($current_user);		
		$role_id=$user->assignedrole->role->id;
			
		
	}


	public function store()
	{
		$data = Input::all();
		$approve=Input::get('approve');
		$available=Input::get('available_qty');
		$issue_master_id=Input::get('master_id');
		
		$i=0;
		foreach ($approve as  $value) :
			if($value==0 || $value==''):
				$error_message = 'Enter Approve Quantity! Please try again';
			    return Redirect::back()->withError_message($error_message);
			endif;
			if($available[$i]<$value):
				$line=$i+1;
				$error_message = "Approve Quantity is Greater Than available Quantity at Line No $line";
			    return Redirect::back()->withError_message($error_message);
			endif;	

			$i++;
        endforeach;
        $issue_table=IssueDetail::where('issue_master_id','=',$issue_master_id)->get();
        $currentuserid = Auth::user()->id;
		$date=date("Y-m-d");

        $update_master=IssueMaster::find($issue_master_id);		
		$update_master->status=2;		
		$update_master->save();
		$i=0;
		foreach ($issue_table as  $value) :
		
			$invstore_id=0;
			$item=Item::find($value->item_id);
			if($item->have_serial==0):
				$sr_draft=StoreSrDraft::whereItem_id($value->item_id)->whereIssue_master_id($issue_master_id)->get();

				foreach ($sr_draft as $draft) :		
				  $invstore_id=$draft->inv_store_id;
					$update_row=InvStorerDtl::find($draft->inv_store_id);
					$update_row->qty_out=$update_row->qty_out+$draft->quantity;
					$update_row->save();
				endforeach;
			else:
				$sr_draft=StoreSrDraft::whereItem_id($value->item_id)->whereIssue_master_id($issue_master_id)->get();
				foreach ($sr_draft as $draft) :
					$inv_str_id=InvStorerDtl::whereItem_id($value->item_id)->whereSerial_no($draft->serial_no)->pluck('id');
					 $invstore_id=$inv_str_id;
					$update_row=InvStorerDtl::find($inv_str_id);
					$update_row->qty_out=$draft->quantity;
					$update_row->save();
				endforeach;	
			endif;

				//Find Stores Level
			$inv_ids=InvStorerDtl::whereId($invstore_id)->pluck('inventory_id');
			$inventorys= Inventory::whereId($inv_ids)->first();
			$unit_price= $inventorys->unit_price;
			$total_price=$unit_price*$approve[$i];


			$inven_insert=new Inventory;
			$inven_insert->item_id=$value->item_id;
			$inven_insert->qty_out=$approve[$i];	
			$inven_insert->total_price=$total_price;	
			$inven_insert->unit_price=$unit_price;	
			$inven_insert->issue_master_id=$issue_master_id;
			$inven_insert->issue_details_id=$value->id;
			$inven_insert->date=$date;			
			$inven_insert->created_by_user_id=$currentuserid;
			$inven_insert->save();
			$i++;
		endforeach;		
	    
		$message = 'You have successfully Approved SR Requisition';	
		$id=$issue_master_id;
		return Redirect::route('inventory.inventory_out_store.index')
						->withMessage($message)
						->withId($id);	
	}

	public function show($id)
	{
		//
	}


	public function edit($id)
	{	

		$title = 'Easy SchoolMate - Inventory Stock Out Management';
		$breadcrumb = 'inventory.inventory_out_store.index:Final Store Out|Approve';		
		
		$issue_master=IssueMaster::find($id);

		$issue_table=IssueDetail::where('issue_master_id','=',$issue_master->id)->get();		 
	    return View::make('inventory.sr_out.edit')
				   ->withTitle($title)								
				   ->withBreadcrumb($breadcrumb)						
				   ->withIssue_master($issue_master)				 							   
				   ->withIssue_table($issue_table);			   			   
	}


	public function update($id)
	{
		//
	}


	public function destroy($id)
	{
		//
	}

/*	public function getDetails($id) {

	    $details=ReqDetail::whereReq_master_id($id)->get();
	    return View::make('purchase.purchase.table')->withDetails($details);
	    	    

	}*/

	public function getStore($id) {

	   $store_list =AssignedStore::where('warehouse_id','=',$id)->get();
	   
	    $store_arr=[];
	    foreach ($store_list as  $value):
	    	$store_arr[$value->store_id]=$value->store->name;
	    endforeach;	

	    return Response::json(['success' => true, 'store_arr' => $store_arr]);

	}

	public function srStoreSel($id) {

	  
	   $approve_qty=Input::get('approve_qty');
	   $item_id=Input::get('item_id'); 
	   $avail_qty=Input::get('avail_qty');   
	   $issue_mst_id=Input::get('issue_mst_id'); 
	   $row=Input::get('row');  

	   return View::make('inventory.sr_out.srStoreSel')->withItem_id($item_id)->withApprove_qty($approve_qty)->withAvail_qty($avail_qty)->withIssue_mst_id($issue_mst_id)->withRow($row);	    

	}

	public function srStoreAss($id) {
	  
	   $str_qty=Input::get('str_qty');
	   $item_id=Input::get('item_id'); 
	   $store_ids=Input::get('store_id');   
	   $issue_mst_id=Input::get('issue_mst_id');
	   $approve_qty=Input::get('approve_qty');

	   $i=0;
	   foreach ($store_ids as  $id) :
	   	StoreSrDraft::whereItem_id($item_id)->whereIssue_master_id($issue_mst_id)->whereInv_store_id($id)->delete();
	   		$ins_new=new StoreSrDraft;
	   		$ins_new->issue_master_id= $issue_mst_id;
	   		$ins_new->store_id= $id;
	   		$ins_new->item_id= $item_id;	   		
	   		$ins_new->inv_store_id= $id;
	   		$ins_new->quantity= $str_qty[$i];
	   		$ins_new->save();
	   		$i++;
	   endforeach;
	   ApproveQty::whereItem_id($item_id)->whereIssue_mst_id($issue_mst_id)->delete();
	   $new_ins=new ApproveQty;
	   $new_ins->item_id=$item_id;
	   $new_ins->issue_mst_id=$issue_mst_id;
	   $new_ins->approve_qty=$approve_qty;
	   $new_ins->save();

	  echo json_encode(1);
	}

	public function srStrCheckBox($id) {
	  
	   $checkbox=Input::get('checkbox');
	   $item_id=Input::get('item_id'); 
	   $issue_mst_id=Input::get('issue_mst_id');
	   $approve_qty=Input::get('approve_qty'); 
	 
	   StoreSrDraft::whereItem_id($item_id)->whereIssue_master_id($issue_mst_id)->delete();
	   foreach ($checkbox as  $serial) :
	   		$ins_new=new StoreSrDraft;
	   		$ins_new->issue_master_id= $issue_mst_id;	   		
	   		$ins_new->item_id= $item_id;
	   		$ins_new->serial_no= $serial;	   		
	   		$ins_new->quantity= 1;
	   		$ins_new->save();
	   		
	   endforeach;
	   ApproveQty::whereItem_id($item_id)->whereIssue_mst_id($issue_mst_id)->delete();
	   $new_ins=new ApproveQty;
	   $new_ins->item_id=$item_id;
	   $new_ins->issue_mst_id=$issue_mst_id;
	   $new_ins->approve_qty=$approve_qty;
	   $new_ins->save();
	  echo json_encode(1); 	
	}

	

	public function srPdf($id)
	{	
		$issue_master=IssueMaster::find($id);
		if($issue_master->status==2):
	        $mpdf = new mPDF();		    
			$mpdf->WriteHTML(View::make('pdf.store-req')->withId($id));
			$mpdf->Output();
		else:
			return 'Not Approved';
		endif;		
	}

	public function srReqPdf($id)
	{
        $mpdf = new mPDF();		    
		$mpdf->WriteHTML(View::make('pdf.sr_e')->withId($id));
		$mpdf->Output();				
	}

	public function getDetails($id) {

	    $details=IssueDetail::whereIssue_master_id($id)->get();
	    return View::make('inventory.stock_out.table')->withDetails($details);
	    	    

	}

	

}
