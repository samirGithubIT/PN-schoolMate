<?php

class InvStockStoreController extends BaseController {	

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
		$breadcrumb = 'inventory.inventory_stock_store.index:Final Store |Dashboard';	
		$req_all=ReqMaster::where('status','=',1)->orderBy('id')->paginate(Esm::paginate());
				
		return View::make('inventory.finalStore.index')
					->withTitle($title)
					->withReq_all($req_all)
					->withBreadcrumb($breadcrumb);				
	}

	public function search() {

		$title = 'Easy SchoolMate - Inventory Store Management';
		$breadcrumb = 'inventory.inventory_stock_store.index:Final Store|Dashboard';

		$purchase_id = Esm::filterInput('purchase_id', Input::get('purchase_id'));
		$requisition_all = Esm::searchFinalStore($purchase_id);		

		return View::make('inventory.finalStore.search')
					->withTitle($title)								
					->withBreadcrumb($breadcrumb)
					->withRequisition_all($requisition_all);

	}


	public function create()
	{
		$title = 'Easy SchoolMate - Inventory Store Management';
		$breadcrumb = 'inventory.inventory_stock_store.index::Final Store| Final Store';
		$qc_all=QcMaster::where('status','=',2)->orderBy('id')->paginate(Esm::paginate());				
		return View::make('store_module.finalStore.create')
					->withTitle($title)
					->withQc_all($qc_all)
					->withBreadcrumb($breadcrumb);
	}

	public function searchFn() {

		$title = 'Easy SchoolMate - Inventory Store Management';
		$breadcrumb = 'store.final_store.create:New Final Store|Dashboard';

		$purchase_id = Esm::filterInput('purchase_id', Input::get('purchase_id'));
		$requisition_all = Esm::searchFinalStoreFn($purchase_id);
		

		return View::make('store_module.finalStore.searchFn')
					->withTitle($title)								
					->withBreadcrumb($breadcrumb)
					->withRequisition_all($requisition_all);

	}


	public function store()
	{
		$data = Input::all();		
		$qc_master_id=Input::get('master_id');
				

		$qc_master=ReqMaster::find($qc_master_id);
		$qc_table=ReqDetail::where('req_master_id','=',$qc_master->id)->get();		
		
		$i=1;
		foreach ($qc_table as  $value) :
			$exist_serial=SerialStoreDraft::whereItem_id($value->item_id)->whereReq_master_id($qc_master->id)->get();
            $exist_serial_ctn=SerialStoreDraft::whereItem_id($value->item_id)->whereReq_master_id($qc_master->id)->count();
           
            $total=0;            
            if( $exist_serial_ctn==0):            	
            	$error_message = 'Please Select Store in Line No '.$i;
			    return Redirect::back()->withError_message($error_message);
			endif;
			foreach ($exist_serial as  $ext) :
				$total+=$ext->quantity;
			endforeach;
			
			if($total!=$value->quantity):
				$error_message = 'Please Select Store of all Quantity at Line No '.$i;
			    return Redirect::back()->withError_message($error_message);
			endif;	
			$i++;
		endforeach;

		$currentuserid = Auth::user()->id;
		$date=date("Y-m-d");

		$update_master=ReqMaster::find($qc_master_id);		
		$update_master->status=2;
		$update_master->save();
		$i=0;
		foreach ($qc_table as  $value) :
			$exist_serial=SerialStoreDraft::whereItem_id($value->item_id)->whereReq_master_id($qc_master->id)->get();
            $exist_serial_ctn=SerialStoreDraft::whereItem_id($value->item_id)->whereReq_master_id($qc_master->id)->count();
            if( $exist_serial_ctn==0):
            	$t=0;
            	$t=$i+1;
            	$error_message = 'Please Select Store in Line No '.$t;
			    return Redirect::back()->withError_message($error_message);
            else:			
				$inven_insert=new Inventory;
				$inven_insert->item_id=$value->item_id;
				$inven_insert->qty_in=$value->quantity;	
				$inven_insert->req_master_id=$qc_master->id;
				$inven_insert->req_details_id=$value->id;
				$inven_insert->unit_price=$value->unit_price;
				$inven_insert->total_price=$value->unit_price*$value->quantity;
				$inven_insert->date=$date;				
				$inven_insert->created_by_user_id=$currentuserid;
				$inven_insert->save();
				$ins_id=$inven_insert->id;

				$itm=Item::find($value->item_id);
				if($itm->have_serial==0):
					if( $exist_serial_ctn!=0):
						foreach ($exist_serial as $val) :
							$inv_dtl=InvStorerDtl::whereItem_id($value->item_id)->whereStore_id($val->store_id)->wherelevel_1($val->level_1)->wherelevel_2($val->level_2)->wherelevel_3($val->level_3)->get();
						    $inv_dtl_cnt=InvStorerDtl::whereItem_id($value->item_id)->whereStore_id($val->store_id)->wherelevel_1($val->level_1)->wherelevel_2($val->level_2)->wherelevel_3($val->level_3)->count();
						    if($inv_dtl_cnt==1):
						    	$update_inv=InvStorerDtl::find($inv_dtl[0]->id);
						    	$update_inv->qty_in=$update_inv->qty_in+$val->quantity;
						    	$update_inv->save();
						    else:	
							$inv_insert=new InvStorerDtl;
							$inv_insert->item_id=$value->item_id;
							$inv_insert->inventory_id=$ins_id;							
							$inv_insert->store_id=$val->store_id;
							$inv_insert->level_1=$val->level_1;
							$inv_insert->level_2=$val->level_2;
							$inv_insert->level_3=$val->level_3;
							$inv_insert->qty_in=$val->quantity;
							$inv_insert->created_by_user_id=$currentuserid;
							$inv_insert->save();
							endif;
						endforeach;
					endif;
				else:
					
					if( $exist_serial_ctn!=0):
						foreach ($exist_serial as $val) :
							$sl_list=$val->serial_no;
							$sl_list=explode(',', $sl_list);
							$final_list='';
						    $serial_list=AssignedSerialDraft::whereItem_id($value->item_id)->whereReq_master_id($val->req_master_id)->get();
						  
						    foreach ($sl_list as  $sl) :
								$inv_insert=new InvStorerDtl;
								$inv_insert->item_id=$value->item_id;
								$inv_insert->inventory_id=$ins_id;							
								$inv_insert->store_id=$val->store_id;
								$inv_insert->level_1=$val->level_1;
								$inv_insert->level_2=$val->level_2;
								$inv_insert->level_3=$val->level_3;
								$inv_insert->qty_in=1;
								$inv_insert->serial_no=$serial_list[$sl-1]->serial_no;		
								$inv_insert->created_by_user_id=$currentuserid;
								$inv_insert->save();
							endforeach;
						endforeach;
					endif;
				endif;
			endif;
			$i++;
		endforeach;		

		$message = 'You have successfully Stored';	
		$id=$qc_master_id;
		return Redirect::route('inventory.inventory_stock_in.index')
						->withMessage($message)
						->withId($id);

	
	}

	public function show($id)
	{
		//
	}


	public function edit($id)
	{		
		
		$title = 'Easy SchoolMate - Inventory Store Management';
		$breadcrumb = 'inventory.inventory_stock_store.index:Final Store|Final Store';		
		$qc_master=ReqMaster::find($id);
		$qc_table=ReqDetail::where('req_master_id','=',$qc_master->id)->get();	   
		 
	    return View::make('inventory.finalStore.edit')
				   ->withTitle($title)								
				   ->withBreadcrumb($breadcrumb)						
				   ->withQc_master($qc_master)			
				   ->withQc_table($qc_table);				  
	}


	public function update($id)
	{
		//
	}


	public function destroy($id)
	{
		//
	}

	public function deleteRow($id)
	{
		SerialStoreDraft::find($id)->delete();
		echo json_encode(1);
	}

	public function deleteRow2($id)
	{
		$qc_no=Input::get('qc_no');
		$item_id=Input::get('item_id');

		SerialStoreDraft::whereItem_id($item_id)->whereReq_master_id($qc_no)->delete();
		echo json_encode(1);
	}

	public function getDetails($id) {

	    $details=ReqDetail::whereReq_master_id($id)->get();
	    return View::make('purchase.purchase.table')->withDetails($details);	    

	}

	public function getStore($id) {

	   $store_list =AssignedStore::where('warehouse_id','=',$id)->get();
	   
	    $store_arr=[];
	    foreach ($store_list as  $value):
	    	$store_arr[$value->store_id]=$value->store->name;
	    endforeach;	

	    return Response::json(['success' => true, 'store_arr' => $store_arr]);

	}

	public function getLevel1($id) {

	   $log_list =AssignedCatelogL1::where('store_id','=',$id)->get();
	   $store_in_l1 =AssignedCatelogL1::where('store_id','=',$id)->count();
	   $level=0;
	   if($store_in_l1>0):
	   	    $level=1;
	   		$store_in_l2 =AssignedCatelogL2::where('store_id','=',$id)->count();
	   		if($store_in_l2>0):
	   			$level=2;
	   			$store_in_l3 =AssignedCatelogL3::where('store_id','=',$id)->count();
	   			if($store_in_l3>0):
	   				$level=3;
	   			endif;	
	   		endif;	
	   endif;
	    $log_arr=[];
	    foreach ($log_list as  $value):
	    	$log_arr[$value->catelog_id]=$value->catelog->name;
	    endforeach;	

	    return Response::json(['success' => true, 'log_arr' => $log_arr,'level'=>$level]);

	}

	public function getLevel2($id) {
		$str_lev1=explode('-', $id);

	    $log_list =AssignedCatelogL2::where('store_id','=',$str_lev1[0])->whereLevel_1_catelog_id($str_lev1[1])->get();

	    $level=1;
	  
	   	$store_in_l2 =AssignedCatelogL2::where('store_id','=',$id)->whereLevel_1_catelog_id($str_lev1[1])->count();
	   	if($store_in_l2>0):
	   		$level=2;
	   		$store_in_l3 =AssignedCatelogL3::where('store_id','=',$id)->whereLevel_1_catelog_id($str_lev1[1])->count();
	   		if($store_in_l3>0):
	   			$level=3;
	   		endif;	
	   	endif;	
	 
	   
	    $log_arr=[];
	    foreach ($log_list as  $value):
	    	$log_arr[$value->level_2_catelog_id]=$value->catelog2->name;
	    endforeach;	

	    return Response::json(['success' => true, 'log_arr' => $log_arr,'level'=>$level]);

	}

	public function getLevel3($id) {
		$str_lev1=explode('-', $id);

	    $log_list =AssignedCatelogL3::where('store_id','=',$str_lev1[0])->whereLevel_1_catelog_id($str_lev1[1])->whereLevel_2_catelog_id($str_lev1[2])->get();	    
	  
	   	$level=2;
	   	$store_in_l3 =AssignedCatelogL3::where('store_id','=',$id)->whereLevel_1_catelog_id($str_lev1[1])->whereLevel_2_catelog_id($str_lev1[2])->count();
	   	if($store_in_l3>0):
	   			$level=3;
	   	endif;	
	
	   
	    $log_arr=[];
	    foreach ($log_list as  $value):
	    	$log_arr[$value->level_3_catelog_id]=$value->catelog3->name;
	    endforeach;	

	    return Response::json(['success' => true, 'log_arr' => $log_arr,'level'=>$level]);

	}

	public function assignStoreSelect($id) {

	 
	   $item_id=Input::get('item_id');
	   $qc_no=Input::get('qc_no'); 
	   $qc_quantity=Input::get('qc_quantity');
	   $row=Input::get('row');

	   $check=Item::find($item_id);
	   if($check->have_serial!=0) :
	   $srl_check=AssignedSerialDraft::whereItem_id($item_id)->whereReq_master_id($qc_no)->count();
		if($srl_check==0):
		{
			echo json_encode(2);
			exit();
		}
		endif;	 
	   endif;	
	
	   return View::make('inventory.finalStore.storeAssign')->withItem_id($item_id)->withQc_quantity($qc_quantity)->withQc_no($qc_no)->withRow($row);	    

	}

	public function assignSerial($id) {

	   $item =Item::find($id);
	   $qc_quantity=Input::get('qc_quantity');
	   $qc_no=Input::get('qc_no');
	  
	   return View::make('inventory.finalStore.serialAssign')->withItem($item)->withQc_quantity($qc_quantity)->withQc_no($qc_no);	    

	}

	public function srStoreSel($id) {

	   $item =Item::find($id);
	   $mrr_quantity=Input::get('mrr_quantity');
	   $mrr_no=Input::get('mrr_no');   

	  
	   return View::make('store_module.finalStore.serialAssign')->withItem($item)->withMrr_quantity($mrr_quantity)->withMrr_no($mrr_no);	    

	}
	public function assignSerialStore() {

		$item_id=Input::get('item_id');
		$qc_qty=Input::get('qc_qty');
		$assign_arr=Input::get('assign_arr');
		$qc_no=Input::get('qc_no');

		$currentuserid = Auth::user()->id;
		AssignedSerialDraft::whereItem_id($item_id)->whereReq_master_id($qc_no)->delete();
		for($i=0;$i<count($assign_arr);$i++)
		{
			$ins_new=new AssignedSerialDraft;
			$ins_new->item_id=$item_id;
			$ins_new->req_master_id=$qc_no;			
			$ins_new->serial_no=$assign_arr[$i];
			$ins_new->created_by_user_id=$currentuserid;
			$ins_new->save();
	    }

		echo json_encode(1);

	}

	public function SlAssSt2() {

		$item_id=Input::get('item_id');
		$qc_no=Input::get('qc_no');
		$total_qtytotal_qty=Input::get('total_qtytotal_qty');		
		$store_id=Input::get('store_id');		
		$quantity=Input::get('quantity');
		$level=Input::get('level');
		$currentuserid = Auth::user()->id;

		if($level==0):
			$ins_new=new SerialStoreDraft;
			$ins_new->item_id=$item_id;
			$ins_new->req_master_id=$qc_no;
			$ins_new->store_id=$store_id;			
			$ins_new->quantity=$quantity;			
			$ins_new->created_by_user_id=$currentuserid;
			$ins_new->save();
			$ins_id=$ins_new->id;
		endif;

		if($level==1):
			$level_1=Input::get('level_1');
			$ins_new=new SerialStoreDraft;
			$ins_new->item_id=$item_id;
			$ins_new->req_master_id=$qc_no;
			$ins_new->store_id=$store_id;
			$ins_new->level_1=$level_1;
			$ins_new->quantity=$quantity;			
			$ins_new->created_by_user_id=$currentuserid;
			$ins_new->save();
			$ins_id=$ins_new->id;
		endif;	

		if($level==2):
			$level_1=Input::get('level_1');
			$level_2=Input::get('level_2');

			$ins_new=new SerialStoreDraft;
			$ins_new->item_id=$item_id;
			$ins_new->req_master_id=$qc_no;
			$ins_new->store_id=$store_id;
			$ins_new->level_1=$level_1;
			$ins_new->level_2=$level_2;
			$ins_new->quantity=$quantity;			
			$ins_new->created_by_user_id=$currentuserid;
			$ins_new->save();
			$ins_id=$ins_new->id;
		endif;
		if($level==3):
			$level_1=Input::get('level_1');
			$level_2=Input::get('level_2');
			$level_3=Input::get('level_3');

			$ins_new=new SerialStoreDraft;
			$ins_new->item_id=$item_id;
			$ins_new->req_master_id=$qc_no;
			$ins_new->store_id=$store_id;
			$ins_new->level_1=$level_1;
			$ins_new->level_2=$level_2;
			$ins_new->level_3=$level_3;			
			$ins_new->quantity=$quantity;			
			$ins_new->created_by_user_id=$currentuserid;
			$ins_new->save();
			$ins_id=$ins_new->id;
		endif;		

		return Response::json(['success' => true, 'ins_id' => $ins_id]);
	}

	public function SerialAssignStore() {

		$item_id=Input::get('item_id');
		$qc_no=Input::get('qc_no');
		$total_qtytotal_qty=Input::get('total_qtytotal_qty');		
		$store_id=Input::get('store_id');
		$list=Input::get('list');
		$quantity=Input::get('quantity');
		$level=Input::get('level');	

		$sr_list='';
		if(count($list)==1)
		{
			$sr_list=$list[0];			
		}
		else
		{
			$i=1;
			foreach ($list as  $value) :
				if($i==1):
				$sr_list=$value;
				
				else:
					$sr_list=$sr_list.','.$value;
					
				endif;	
			$i++;
			endforeach;
		}
		$currentuserid = Auth::user()->id;

		if($level==0):
			$ins_new=new SerialStoreDraft;
			$ins_new->item_id=$item_id;
			$ins_new->req_master_id=$qc_no;
			$ins_new->store_id=$store_id;	
			$ins_new->serial_no=$sr_list;		
			$ins_new->quantity=$quantity;			
			$ins_new->created_by_user_id=$currentuserid;
			$ins_new->save();
			$ins_id=$ins_new->id;
		endif;

		if($level==1):
			$level_1=Input::get('level_1');
			$ins_new=new SerialStoreDraft;
			$ins_new->item_id=$item_id;
			$ins_new->req_master_id=$qc_no;
			$ins_new->store_id=$store_id;
			$ins_new->serial_no=$sr_list;
			$ins_new->level_1=$level_1;
			$ins_new->quantity=$quantity;			
			$ins_new->created_by_user_id=$currentuserid;
			$ins_new->save();
			$ins_id=$ins_new->id;
		endif;	

		if($level==2):
			$level_1=Input::get('level_1');
			$level_2=Input::get('level_2');

			$ins_new=new SerialStoreDraft;
			$ins_new->item_id=$item_id;
			$ins_new->req_master_id=$qc_no;
			$ins_new->store_id=$store_id;
			$ins_new->serial_no=$sr_list;
			$ins_new->level_1=$level_1;
			$ins_new->level_2=$level_2;
			$ins_new->quantity=$quantity;			
			$ins_new->created_by_user_id=$currentuserid;
			$ins_new->save();
			$ins_id=$ins_new->id;
		endif;
		if($level==3):
			$level_1=Input::get('level_1');
			$level_2=Input::get('level_2');
			$level_3=Input::get('level_3');

			$ins_new=new SerialStoreDraft;
			$ins_new->item_id=$item_id;
			$ins_new->req_master_id=$qc_no;
			$ins_new->store_id=$store_id;
			$ins_new->serial_no=$sr_list;
			$ins_new->level_1=$level_1;
			$ins_new->level_2=$level_2;
			$ins_new->level_3=$level_3;			
			$ins_new->quantity=$quantity;			
			$ins_new->created_by_user_id=$currentuserid;
			$ins_new->save();
			$ins_id=$ins_new->id;
		endif;		

	 return Response::json(['success' => true, 'ins_id' => $item_id]);  

	}


	

}
