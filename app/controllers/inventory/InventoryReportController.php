<?php

class InventoryReportController extends BaseController {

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
		$title = 'Easy SchoolMate - Inventory Store-Report';
		$breadcrumb = 'inventory.inv_report.index:Report|Dashboard';

		return View::make('inventory.report.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);				
	}

	public function ladger()
	{
		$title = 'Inventory Management - Ladger Report';
		$breadcrumb = 'report.index:Report|Dashboard';

		return View::make('report_module.ladger.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);
				
	}

	public function issue()
	{
		$title = 'Inventory Management - IssueReport';
		$breadcrumb = 'report.index:Report|Dashboard';
		$issue_all=IssueMaster::orderBy('id')->paginate(Esm::paginate());

		return View::make('report_module.issue')
					->withTitle($title)
					->withIssue_all($issue_all)
					->withBreadcrumb($breadcrumb);				
	}

	public function purchase()
	{
		$title = 'Inventory Management - PurchaseReport';
		$breadcrumb = 'report.index:Report|Dashboard';
		$purchase_all=ReqMaster::where('status','>',1)->orderBy('id')->paginate(Esm::paginate());

		return View::make('report_module.purchase')
					->withTitle($title)
					->withPurchase_all($purchase_all)
					->withBreadcrumb($breadcrumb);				
	}

	public function inventory()
	{

		$title = 'Easy SchoolMate - Inventory Item-Report';
		$breadcrumb = 'inventory.inv_report.index:Report|Dashboard';
		
		$item_list= Inventory::distinct()->where('req_master_id','!=',0)->get(['item_id']);
	    $item_lst =  ['' => '--Select--'] ; 
	    $category_list =  ['' => '--Select--'] + Category::orderBy('id')->lists('name', 'id');

		return View::make('inventory.report.inventory')
					->withTitle($title)
					->withItem_list($item_list)
					->withCategory_list($category_list)
					->withItem_lst($item_lst)					
					->withBreadcrumb($breadcrumb);				
	}	

	public function scrapReport()
	{

		$title = 'Inventory Management - Scrap Report';
		$breadcrumb = 'report.index:Report|Dashboard';
		
		$item_list= Scrap::distinct()->get(['item_id']);
	  $item_lst =  ['' => '--Select--'] ; 
	  $category_list =  ['' => '--Select--'] + Category::orderBy('id')->lists('name', 'id');

		return View::make('report_module.scrap')
					->withTitle($title)
					->withItem_list($item_list)
					->withCategory_list($category_list)
					->withItem_lst($item_lst)					
					->withBreadcrumb($breadcrumb);				
	}

	public function storeReport()
	{

		$title = 'Easy SchoolMate - Inventory Store-Report';
		$breadcrumb = 'inventory.inv_report.index:Report|Dashboard';
		
		$store_list= InvStorerDtl::distinct()->get(['store_id']);	   
	    $store_all_list =  ['' => '--Select--'] + Store::orderBy('id')->lists('name', 'id');
	  
		return View::make('inventory.report.store')
					->withTitle($title)				
					->withStore_all_list($store_all_list)
					->withStore_list($store_list)					
					->withBreadcrumb($breadcrumb);				
	}

	

	public function csvForm()
    {
		
		$title = 'Inventory Management - Inventory-CSV';
		$breadcrumb = 'report.inventory:Inventory|Dashboard';
					
		return View::make('report_module.inventoryCSV')
			->withTitle($title)		
			->withBreadcrumb($breadcrumb);				
    }

	public function csvStore()
	{
		
		$data = Input::all();
		$validation = Item::csvValidate($data);
		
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
				$csv_format=4;					

				while(($fileop = fgetcsv($handle, 1000,",")) !== FALSE ) :
					if($row != 1) :
						if(count($fileop) == $csv_format) :						

							$item_id = $fileop[0];
							$in_qty = $fileop[1];
							$warehouse_id = $fileop[2];
							$store_id = $fileop[3];							
								
							if($item_id=='' || empty($item_id) ) :
								$error_message = 'Item ID Can Not be Empty at Line '.$row;
								return Redirect::back()->withError_message($error_message);
							endif;
							if($in_qty=='' ||  $in_qty==0) :
								$error_message = 'Quantity in Can not be empty or 0 at Line '.$row;
								return Redirect::back()->withError_message($error_message);
							endif;
							if($warehouse_id=='' || $warehouse_id==0 ) :
								$error_message = 'Warehouse Can Not be Empty or 0 at Line '.$row;
								return Redirect::back()->withError_message($error_message);
							endif;
							if($store_id=='' || $store_id==0 ) :
								$error_message = 'Store ID Can Not be Empty or 0 at Line '.$row;
								return Redirect::back()->withError_message($error_message);
							endif;
						
							$item_count=Item::whereId($item_id)->count();
							$warehouse_count=Warehouse::whereId($warehouse_id)->count();
							$store_count=Store::whereId($store_id)->count();

							if($item_count!=1):
								$error_message = 'This Item ID Not Exist at Line '.$row;
								return Redirect::back()->withError_message($error_message);
							endif;
							if($warehouse_count!=1):
								$error_message = 'This Warehouse ID Not Exist at Line '.$row;
								return Redirect::back()->withError_message($error_message);
							endif;	
							if($store_count!=1):
								$error_message = 'This Store ID Not Found at Line '.$row;
								return Redirect::back()->withError_message($error_message);
							endif;			
							
						endif;
					endif;
					$row++;	
				endwhile;
				

				$row = 1;
				$f_id=0;		
				while(($fileop2 = fgetcsv($handle2, 1000,",")) !== FALSE ) :
					if($row != 1) :
						if(count($fileop2) == $csv_format) :						
							
							$item_id = $fileop2[0];
							$in_qty = $fileop2[1];
							$warehouse_id = $fileop2[2];
							$store_id = $fileop2[3];	
							$date=date("Y-m-d");
							$user_id = Auth::user()->id;
								
							$new_inv_ins=new Inventory;
							$new_inv_ins->item_id=$item_id;
							$new_inv_ins->qty_in=$in_qty;
							$new_inv_ins->date=$date;
							$new_inv_ins->created_by_user_id=$user_id;							
							$new_inv_ins->is_csv=1;						
							$new_inv_ins->save();
						
							$inserted_id=$new_inv_ins->id;

							$new_inv_str=new InvStorerDtl;							
							$new_inv_str->inventory_id=$inserted_id;
							$new_inv_str->item_id=$item_id;
							$new_inv_str->warehouse_id=$warehouse_id;
							$new_inv_str->store_id=$store_id;
							$new_inv_str->qty_in=$in_qty;
							$new_inv_str->created_by_user_id=$user_id;
							$new_inv_str->save();
							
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
			
		$message = 'You have successfully Uploaded CSV File';
		return Redirect::route('report.inventory')
							->withMessage($message);
					
	}

	public function csvFormat()
	{
			
		$file_path = public_path() . '/csv/inventory.csv';
		return Response::download($file_path);
					
	}

	public function searchInventory() {

		$title = 'Inventory Management - InventoryReport';
		$breadcrumb = 'report.inventory:Inventory Report|Dashboard';

		$item_id = Esm::filterInput('item_id', Input::get('item_id'));
		$item_lst =  ['' => '--Select--'] ; 
	    $category_list =  ['' => '--Select--'] + Category::where('id','>',3)->orderBy('id')->lists('name', 'id');		

		$item_list= Inventory::distinct()->whereItem_id($item_id)->get(['item_id']);
		return View::make('report_module.inventorySrh')
					->withTitle($title)
					->withItem_list($item_list)
					->withCategory_list($category_list)
					->withItem_lst($item_lst)					
					->withBreadcrumb($breadcrumb);
	}

	public function searchScrap() {

		$title = 'Inventory Management - Scrap';
		$breadcrumb = 'report.scrap:Scrap|Dashboard';

		$item_id = Esm::filterInput('item_id', Input::get('item_id'));
		$item_lst =  ['' => '--Select--'] ; 
	    $category_list =  ['' => '--Select--'] + Product::orderBy('id')->lists('name', 'id');		

		$item_list= Scrap::distinct()->whereItem_id($item_id)->get(['item_id']);
		return View::make('report_module.scrapSrh')
					->withTitle($title)
					->withItem_list($item_list)
					->withCategory_list($category_list)
					->withItem_lst($item_lst)					
					->withBreadcrumb($breadcrumb);
	}

	public function searchStore() {

		$title = 'Inventory Management - Store-Report';
		$breadcrumb = 'report.str:Store Report|Dashboard';

		$store_id = Esm::filterInput('store_id', Input::get('store_id'));		
		$store_list= InvStorerDtl::distinct()->whereStore_id($store_id)->get(['store_id']);	   
	    $store_all_list =  ['' => '--Select--'] + Store::orderBy('id')->lists('name', 'id');		

		return View::make('report_module.storeSrh')
					->withTitle($title)				
					->withStore_all_list($store_all_list)
					->withStore_list($store_list)					
					->withBreadcrumb($breadcrumb);
	}

	

	public function itemPdf($id)
	{
		
		
        $mpdf = App::make('dompdf');
		$pdf = PDF::loadView('inventory.pdf.item',['id'=>$id]);
		$name=Item::find($id);
        return $pdf->download($name->name.'.pdf');
					
	}

	public function scrapItemPdf($id)
	{
        $mpdf = new mPDF();		    
		$mpdf->WriteHTML(View::make('pdf.scrap-item')->withId($id));
		$mpdf->Output();				
	}

	


	public function storePdf($id)
	{
        $mpdf = App::make('dompdf');
		$pdf = PDF::loadView('inventory.pdf.store-pdf',['id'=>$id]);
		$name=Store::find($id);
        return $pdf->download($name->name.'.pdf');				
	}

	public function stockEntryPdf()
	{		
        $mpdf = new mPDF();		    
		$mpdf->WriteHTML(View::make('pdf.stockEntry')->withId($id));
		$mpdf->Output();				
	}

	public function scrapEntryPdf()
	{		
        $mpdf = new mPDF();		    
		$mpdf->WriteHTML(View::make('pdf.scrapEntry')->withId($id));
		$mpdf->Output();				
	}
	public function issueEntryPdf()
	{		
        $mpdf = new mPDF();		    
		$mpdf->WriteHTML(View::make('pdf.issueEntry'));
		$mpdf->Output();				
	}

	public function qcLadgerPdf()
	{		
        $mpdf = new mPDF();		    
		$mpdf->WriteHTML(View::make('pdf.qcLadger'));
		$mpdf->Output();				
	}

	public function mrrLadgerPdf()
	{		
        $mpdf = new mPDF();		    
		$mpdf->WriteHTML(View::make('pdf.mrrLadger'));
		$mpdf->Output();				
	}

	public function create()
	{
		//
	}


	public function store()
	{
		//
	}


	public function show($id)
	{
		//
	}


	public function edit($id)
	{
		//
	}

	public function update($id)
	{
		//
	}


	public function destroy($id)
	{
		//
	}

	public function getItemDetails($id) {

	    $details=Inventory::whereItem_id($id)->get();	    
	    return View::make('inventory.report.itemTable')->withDetails($details);  	    

	}

	public function getItemLocation($id) {

	    $details=InvStorerDtl::whereItem_id($id)->get();	    
	    return View::make('inventory.report.itemLocation')->withDetails($details)->withId($id);  	    

	}

	public function getScrapDetails($id) {

	    $details=Scrap::whereItem_id($id)->get();	    
	    return View::make('report_module.scrapTable')->withDetails($details);  	    

	}

	public function getScrapLocation($id) {

	    $details=ScrapStorerDtl::whereItem_id($id)->get();	    
	    return View::make('report_module.scrapLocation')->withDetails($details)->withId($id);  	    

	}


}
