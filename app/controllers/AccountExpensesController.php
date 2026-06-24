<?php

class AccountExpensesController extends \BaseController {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		$title = 'Easy SchoolMate - Account Expenses Management';
		$breadcrumb = 'account.account_expenses.index:Account|Dashboard';
		//$expenses_all=AccountExpensesMaster::orderBy('id','desc')->paginate(Esm::paginate());		
		$expenses_all=AccountExpensesMaster::orderBy('id','desc')->get();		
		//AccountExpensesDetails
		return View::make('account.expenses.index')
			->withTitle($title)
			->withExpenses_all($expenses_all)
			->withBreadcrumb($breadcrumb);
					

	}


	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{
		$sector_lists = ['' => 'Select Chart of Account'] + AccountSector::orderBy('id')->where('type_id',3)->lists('name', 'id');
		$curr_vou=VoucharCounter::find(2)->current_use;
		$vou=$curr_vou+1;
		
		$vouchar="vouchar/".$vou;
		return View::make('account.expenses.create')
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
			$validation = AccountExpensesMaster::Validate($data);

			if($validation->fails()) :
				return Redirect::back()->withErrors($validation);
			endif;

			$sector_list=Input::get('sector_list');
			$date=Input::get('date');
			$vouchar=Input::get('vouchar');
			$particulars_head=Input::get('particular_head');


			$total_amount=0;
			$account_expense=new AccountExpensesMaster;
			$account_expense->sector_id=$sector_list;
			$account_expense->date=$date;
			$account_expense->vouchar=$vouchar;
			$account_expense->particulars_des=$particulars_head;
			$account_expense->save();

			$curr_vou=VoucharCounter::find(2);
			$curr_vou->current_use=$curr_vou->current_use+1;
			$curr_vou->update();

			foreach($sector as $key=>$value){
				$account_expense_detail=new AccountExpensesDetails;
				$account_expense_detail->account_expenses_master_id=$account_expense->id;
				$account_expense_detail->sector_id=Input::get('sector_id_'.$value);
				$account_expense_detail->particulars_des=Input::get('particular_des_'.$value);
				$account_expense_detail->amount=Input::get('amount_'.$value);
				$account_expense_detail->save();

				$transaction_ledgers=new AccountTransactionLedger;
				$transaction_ledgers->sector_id=Input::get('sector_id_'.$value);
				$transaction_ledgers->debit=Input::get('amount_'.$value);
				$transaction_ledgers->particulars=Input::get('particular_des_'.$value);
				$transaction_ledgers->date=$date;
				$transaction_ledgers->account_expenses_master_id=$account_expense->id;
				$transaction_ledgers->account_expenses_details_id=$account_expense_detail->id;
				$transaction_ledgers->save();

				$total_amount+=Input::get('amount_'.$value);

			}
				$transaction_ledger=new AccountTransactionLedger;
				$transaction_ledger->sector_id=8;
				$transaction_ledger->credit=$total_amount;
				$transaction_ledger->particulars=$particulars_head;
				$transaction_ledger->date=$date;
				$transaction_ledger->account_expenses_master_id=$account_expense->id;
				$transaction_ledger->account_expenses_details_id=0;
				$transaction_ledger->save();

			$message = 'You have successfully create a new expenses';
			return Redirect::route('account.account_expenses.index')
						->withMessage($message);
		}
		else{
			$error_message = 'Expenses List is Empty!';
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
		$expenses=AccountExpensesMaster::find($id);
		$expenses_details=AccountExpensesDetails::where('account_expenses_master_id',$id)->get();
		return View::make('account.expenses.show')
					->withExpenses($expenses)
					->withExpenses_details($expenses_details);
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
		AccountExpensesMaster::find($id)->delete();
		AccountExpensesDetails::where('account_expenses_master_id',$id)->delete();
		AccountTransactionLedger::where('account_expenses_master_id',$id)->delete();
		$success_message = 'Expenses has been deleted successfully !';
		return Redirect::back()->withMessage($success_message);
	}


}
