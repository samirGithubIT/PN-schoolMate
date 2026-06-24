<?php

class InvCatalogController extends BaseController {

	
	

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
		$breadcrumb = 'inventory.inventory_catalog.index:Store Catalog|Dashboard';

		$logfile_all = LogFile::orderBy('id')->paginate(Esm::paginate());
		
		return View::make('inventory.log.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLogfile_all($logfile_all);
	}

	public function assignL1()
	{
		$title = 'Easy SchoolMate - Inventory Store Management';
		$breadcrumb = 'inventory.asgn-1:Assign L-1|Dashboard';
		$catalog_all = LogFile::orderBy('id')->paginate(Esm::paginate());
		$store_list = Store::orderBy('id')->paginate(Esm::paginate());
		
		return View::make('inventory.log.assignL1')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withStore_list($store_list)
					->withCatalog_all($catalog_all);
	}


	public function asgnStrL1($id)
	{
		$title = 'Easy SchoolMate - Inventory Store Management';
		$breadcrumb = 'inventory.inventory_store.index:Warehouse|Dashboard';
		$store=Store::find($id);
		$catalog_all = LogFile::all();
		
		
		return View::make('inventory.log.assignLevel1')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withCatalog_all($catalog_all)					
					->withStore($store);
	}

	public function assignL1DB()
	{
		$data = Input::all();		
		$catelog_lists = LogFile::all();
		$log_arr=[];
		$i=0;
		foreach ($catelog_lists as  $value):
			if (Input::get('catelog-'.$value->id)==$value->id):
				$i++;
				$log_arr[$i]=$value->id;
			endif;
		endforeach;
		
		if(empty($log_arr))
		{
			$error_message = 'Select Catelog! Please try again';
			return Redirect::back()->withError_message($error_message);
		}

		$id = Esm::filterInput('id', Input::get('id'));
		$currentuserid = Auth::user()->id;

		AssignedCatelogL1::whereStore_id($id)->delete();
		foreach ($log_arr as  $value):
			$log_file=LogFile::find($value);
			$insert_br= new AssignedCatelogL1;
			$insert_br->store_id=$id;
			$insert_br->catelog_id=$value;
			$insert_br->last_log=$log_file->last_log;		  
			$insert_br->save();

		endforeach;

		$message = 'You have successfully Assign Lavel-1 Catelog to Store';
		return Redirect::route('inventory.asgn-1')
						->withMessage($message);
						

	}

	public function assignL2()
	{
		$title = 'Easy SchoolMate - Inventory Store Management';
		$breadcrumb = 'inventory.asgn-2:Assign L-2|Dashboard';
		$lavel1_all = AssignedCatelogL1::whereLast_log(0)->orderBy('id')->paginate(Esm::paginate());
		
		return View::make('inventory.log.assignL2')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLavel1_all($lavel1_all);				
	}

	public function asgnStrL2($id)
	{
		$title = 'Inventory Management - Lavel-2 Assign';
		$breadcrumb = 'inventory.asgn-2:Lavel-2 Assign|Dashboard';
		$ass_level_1=AssignedCatelogL1::find($id);
		$ass_cat1=AssignedCatelogL1::whereStore_id($ass_level_1->store_id)->get();
		$new_arr=[];
		foreach($ass_cat1 as $value) :
			$new_arr[]=$value->catelog_id;
		endforeach;
		$catalog_all = LogFile::whereNotIn('id',$new_arr)->get();			
		
		return View::make('inventory.log.assignLevel2')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withCatalog_all($catalog_all)					
					->withAss_level_1($ass_level_1);
	}
	public function assignL2DB()
	{
		$data = Input::all();
		$store_id = Esm::filterInput('store_id', Input::get('store_id'));
		$level_1_id = Esm::filterInput('level_1_id', Input::get('level_1_id'));
		$id = Esm::filterInput('id', Input::get('id'));

		$catelog_lists = LogFile::all();
		$log_arr=[];
		$i=0;
		foreach($catelog_lists as  $value):
			if (Input::get('catelog-2-'.$value->id)==$value->id):
				$i++;
				$log_arr[$i]=$value->id;
			endif;
		endforeach;
		
		if(empty($log_arr)):		
			$error_message = 'Select Catelog! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$currentuserid = Auth::user()->id;
		AssignedCatelogL2::whereStore_id($store_id)->whereLevel_1_catelog_id($level_1_id)->delete();
		foreach($log_arr as  $value):
			$log_file=LogFile::find($value);
			$insert_br= new AssignedCatelogL2;
			$insert_br->store_id=$store_id;
			$insert_br->level_1_catelog_id=$level_1_id;
			$insert_br->level_2_catelog_id=$value;
			$insert_br->last_log=$log_file->last_log;		  
			$insert_br->save();
		endforeach;

		$count = AssignedCatelogL1::whereLast_log(0)->where('id', '<=', $id)->count();
	    $page = ceil($count/Esm::paginate());	

		$message = 'You have successfully Assign Lavel-2 Catelog to Store';
		return Redirect::route('inventory.asgn-2', ['page' => $page])
						->withMessage($message)
						->withId($id);
	}

	public function assignL3()
	{
		$title = 'Easy SchoolMate - Inventory Store Management';
		$breadcrumb = 'inventory.asgn-3:Assign L-3|Dashboard';
		$lavel2_all = AssignedCatelogL2::whereLast_log(0)->orderBy('id')->paginate(Esm::paginate());		
		
		return View::make('inventory.log.assignL3')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withLavel2_all($lavel2_all);				
	}

	public function asgnStrL3($id)
	{
		$title = 'Easy SchoolMate - Inventory Store Management';
		$breadcrumb = 'inventory.asgn-3:Lavel-3 Assign|Dashboard';
		$ass_level_2=AssignedCatelogL2::find($id);
		$ass_cat2=AssignedCatelogL2::whereStore_id($ass_level_2->store_id)->whereLevel_1_catelog_id($ass_level_2->level_1_catelog_id)->get();
		$new_arr=[];
		foreach($ass_cat2 as $value) :
			$new_arr[]=$value->level_2_catelog_id;
		endforeach;
	
		$ass_cat1=AssignedCatelogL1::whereStore_id($ass_level_2->store_id)->whereCatelog_id($ass_level_2->level_1_catelog_id)->get();
		
		foreach($ass_cat1 as $value) :
			$new_arr[]=$value->catelog_id;
		endforeach;
		
		$catalog_all = LogFile::whereNotIn('id',$new_arr)->get();			
		
		return View::make('inventory.log.assignLevel3')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withCatalog_all($catalog_all)					
					->withAss_level_2($ass_level_2);
	}


	public function assignL3DB()
	{
		$data = Input::all();
		$store_id = Esm::filterInput('store_id', Input::get('store_id'));
		$level_1_id = Esm::filterInput('level_1_id', Input::get('level_1_id'));
		$level_2_id = Esm::filterInput('level_2_id', Input::get('level_2_id'));

		$id = Esm::filterInput('id', Input::get('id'));

		$catelog_lists = LogFile::all();
		$log_arr=[];
		$i=0;
		foreach ($catelog_lists as  $value):
			if (Input::get('catelog-3-'.$value->id)==$value->id):
				$i++;
				$log_arr[$i]=$value->id;
			endif;
		endforeach;
		
		if(empty($log_arr)):
		
			$error_message = 'Select Catelog! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$currentuserid = Auth::user()->id;
		AssignedCatelogL3::whereStore_id($store_id)->whereLevel_1_catelog_id($level_1_id)->whereLevel_2_catelog_id($level_2_id)->delete();
		foreach ($log_arr as  $value):
			$log_file=LogFile::find($value);
			$insert_br= new AssignedCatelogL3;
			$insert_br->store_id=$store_id;
			$insert_br->level_1_catelog_id=$level_1_id;
			$insert_br->level_2_catelog_id=$level_2_id;	
			$insert_br->level_3_catelog_id=$value;
			$insert_br->last_log=$log_file->last_log;		  
			$insert_br->save();
		endforeach;

		$count = AssignedCatelogL2::whereLast_log(0)->where('id', '<=', $id)->count();
	    $page = ceil($count/Esm::paginate());	
	    
		$message = 'You have successfully Assign Lavel-3 Catelog to Store';
		return Redirect::route('inventory.asgn-3', ['page' => $page])
						->withMessage($message)
						->withId($id);
	}

	public function create()
	{
		$title = 'Inventory Management - Add Warehouse';
		$breadcrumb = 'inventory.inventory_catalog.index:Store Catalog|Add Store Catalog';
	    
		return View::make('inventory.log.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);
					
	}


	public function store()
	{
		$data = Input::all();

		$validation = LogFile::validate($data,false,'');

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$name = Esm::stripSlashes(Esm::filterInput('name', Input::get('name')));
		$last_log = Esm::filterInput('last_log', Input::get('last_log'));		

		$currentuserid = Auth::user()->id;

		$insert_new_row= new LogFile;
		$insert_new_row->name=$name;
		$insert_new_row->last_log=$last_log;
		$insert_new_row->created_by_user_id=$currentuserid;	
		$insert_new_row->save();
		$id=$insert_new_row->id;

		$count = LogFile::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully inserted new Log';
		return Redirect::route('inventory.inventory_catalog.index', ['page' => $page])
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
		$breadcrumb = 'inventory.inventory_catalog.index:Store Catalog|Edit Store Catalog';
		
		$edt_rslt = LogFile::find($id);
		return View::make('inventory.log.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withEdt_rslt($edt_rslt);							

	}

	public function update($id)
	{
		$data = Input::all();

		$validation = LogFile::validate($data,true,$id);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$name =Esm::stripSlashes(Input::get('name'));	
		$last_log =Esm::filterInput('last_log', Input::get('last_log'));

		$currentuserid = Auth::user()->id;

		$update_warehouse= LogFile::find($id);
		$update_warehouse->name=$name;
		$update_warehouse->last_log=$last_log;
		$update_warehouse->updated_by_user_id=$currentuserid;
		$update_warehouse->save();
		$id=$update_warehouse->id;

		$count = LogFile::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());
		$message = 'You have successfully updated Log';
		return Redirect::route('inventory.inventory_catalog.index', ['page' => $page])
						->withMessage($message)
						->withId($id);


	}


	
	public function destroy($id)
	{
		

	}


	


}
