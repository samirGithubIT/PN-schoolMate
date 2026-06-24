<?php

class AccountIncomeController extends \BaseController {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		$title = 'Easy SchoolMate - Account Income Management';
		$breadcrumb = 'account.account_income.index:Account|Dashboard';
		//$income_all=AccountIncomeMaster::orderBy('id','desc')->paginate(Esm::paginate());		
		$income_all=AccountIncomeMaster::orderBy('id','desc')->get();		
		//AccountIncomeDetails
		return View::make('account.income.index')
			->withTitle($title)
			->withIncome_all($income_all)
			->withBreadcrumb($breadcrumb);
					

	}


	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{
		$sector_lists = ['' => 'Select Chart of Account'] + AccountSector::orderBy('id')->where('type_id',4)->lists('name', 'id');
		$curr_vou=VoucharCounter::find(1)->current_use;
		$vou=$curr_vou+1;
		$vouchar="vouchar/".$vou;
		return View::make('account.income.create')
					->withSector_lists($sector_lists)
					->withVouchar($vouchar);

	}


	/**
	 * Store a newly created resource in storage.
	 *
	 * @return Response
	 */
	public function store()
	{
		$sector=Input::get('sector');
		
		if(isset($sector)){

			$data = Input::all();
			$validation = AccountIncomeMaster::Validate($data);

			if($validation->fails()) :
				return Redirect::back()->withErrors($validation);
			endif;

			$sector_list=Input::get('sector_list');
			$date=Input::get('date');
			$vouchar=Input::get('vouchar');
			$particulars_head=Input::get('particular_head');


			$total_amount=0;
			$account_income=new AccountIncomeMaster;
			$account_income->sector_id=$sector_list;
			$account_income->date=$date;
			$account_income->vouchar=$vouchar;
			$account_income->particulars_des=$particulars_head;
			$account_income->save();

			$curr_vou=VoucharCounter::find(1);
			$curr_vou->current_use=$curr_vou->current_use+1;
			$curr_vou->update();

			foreach($sector as $key=>$value){
				$account_income_detail=new AccountIncomeDetails;
				$account_income_detail->account_income_master_id=$account_income->id;
				$account_income_detail->sector_id=Input::get('sector_id_'.$value);
				$account_income_detail->particulars_des=Input::get('particular_des_'.$value);
				$account_income_detail->amount=Input::get('amount_'.$value);
				$account_income_detail->save();

				$transaction_ledgers=new AccountTransactionLedger;
				$transaction_ledgers->sector_id=Input::get('sector_id_'.$value);
				$transaction_ledgers->credit=Input::get('amount_'.$value);
				$transaction_ledgers->particulars=Input::get('particular_des_'.$value);
				$transaction_ledgers->date=$date;
				$transaction_ledgers->account_income_master_id=$account_income->id;
				$transaction_ledgers->account_income_details_id=$account_income_detail->id;
				$transaction_ledgers->save();

				$total_amount+=Input::get('amount_'.$value);

			}
				$transaction_ledger=new AccountTransactionLedger;
				$transaction_ledger->sector_id=8;
				$transaction_ledger->debit=$total_amount;
				$transaction_ledger->particulars=$particulars_head;
				$transaction_ledger->date=$date;
				$transaction_ledger->account_income_master_id=$account_income->id;
				$transaction_ledger->account_income_details_id=0;
				$transaction_ledger->save();

			$message = 'You have successfully create a new income';
			return Redirect::route('account.account_income.index')
						->withMessage($message);
		}
		else{
			$error_message = 'Income List is Empty!';
			//return $error_message;
			return Redirect::back()->withError_message($error_message);
		}
	}


	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function show($id)
	{
		$income=AccountIncomeMaster::find($id);
		$income_details=AccountIncomeDetails::where('account_income_master_id',$id)->get();
		return View::make('account.income.show')
					->withIncome($income)
					->withIncome_details($income_details);
	}


	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function edit($id)
	{
		//
	}


	/**
	 * Update the specified resource in storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function update($id)
	{
		//
	}


	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function destroy($id)
	{
		AccountIncomeMaster::find($id)->delete();
		AccountIncomeDetails::where('account_income_master_id',$id)->delete();
		AccountTransactionLedger::where('account_income_master_id',$id)->delete();
		$success_message = 'Income has been deleted successfully !';
		return Redirect::back()->withMessage($success_message);
	}


}
