<?php

class AccountReportController extends \BaseController {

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
		
		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.account_report.index:Account|Dashboard';

		return View::make('account.report.index')
			->withTitle($title)
			->withBreadcrumb($breadcrumb);
					
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{
		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.account_report.index:Account|Dashboard';
        $sector_lists = ['' => 'Select Chart of Account','all'=>'All'] + AccountSector::orderBy('id')->lists('name', 'id');

		return View::make('account.report.search')
			->withTitle($title)
			->withSector_lists($sector_lists)
			->withBreadcrumb($breadcrumb);

	}


	/**
	 * Store a newly created resource in storage.
	 *
	 * @return Response
	 */
	public function store()
	{
        $coa=Input::get('coa');
        $from_date=Input::get('from_date');
        $to_date=Input::get('to_date');



        $title = 'Easy SchoolMate - Account Report Management';
		$breadcrumb = 'account.account_sector.store:Account|Report|Search';

        $sector_lists = ['' => 'Select Chart of Account','all'=>'All'] + AccountSector::orderBy('id')->lists('name', 'id');
		
		

		if($from_date!='' &&  $to_date!='')
        {
			if($coa=='all'){
				$results=AccountTransactionLedger::where('date','>=',$from_date)->where('date','<=',$to_date)->get();
			}
			else{
				$results=AccountTransactionLedger::where('sector_id',$coa)->where('date','>=',$from_date)->where('date','<=',$to_date)->get();
			}
		}
		else{
			if($coa=='all'){
				$results=AccountTransactionLedger::all();
			}
			else{

				$results=AccountTransactionLedger::where('sector_id',$coa)->get();
			}
		}


		if(count($results)<1){
			$message = 'Data not Found';
		return Redirect::back()->withError_message($message);
						
		}

		return View::make('account.report.create')
			->withTitle($title)
			->withSector_lists($sector_lists)
			->withFrom_date($from_date)
			->withTo_date($to_date)
			->withCoa($coa)
			->withResults($results)
			->withBreadcrumb($breadcrumb);


	}


	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function show($id)
	{
		//
	}


	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function edit($id)
	{
		$title = 'Easy SchoolMate - Account Sector Management';
		$breadcrumb = 'account.account_sector.edit:Account|Sector|Edit';

		$sector=AccountSector::find($id);
		$category_all=AccountCategory::all_category();
		$account_sector_type_all=AccountSectorType::all_account_sector_type();

		return View::make('account.sector.edit')
			->withTitle($title)
			->withSector($sector)
			->withCategory_all($category_all)
			->withAccount_sector_type_all($account_sector_type_all)
			->withBreadcrumb($breadcrumb);
	}


	/**
	 * Update the specified resource in storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function update($id)
	{
		$data = Input::all();
		$validation = AccountSector::Validate($data);

		if($validation->fails()) :
			return Redirect::back()->withErrors($validation);
		endif;
		$name=Input::get('name');
		$category_id=Input::get('category_id');
		$type_id=Input::get('type_id');

		$category=AccountSector::find($id);
		$category->name=$name;
		$category->category_id=$category_id;
		$category->type_id=$type_id;
		$category->update();

		$message = 'You have successfully update a sector';
		return Redirect::route('account.account_sector.index')
						->withMessage($message);
	}


	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function destroy($id)
	{
		//
	}



	public function audit_report_index(){
		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.report.audit.form:Audit Report | Dashboard';

		return View::make('account.report.audit.form')
			->withTitle($title)
			->withBreadcrumb($breadcrumb);

	}

	
	

	public function audit_report_search(){


		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.report.audit.form:Audit Report Search | Dashboard';

		
		$from_date=Input::get('from_date');
		$to_date=Input::get('to_date');

		$category_ids=[10,11];



		return View::make('account.report.audit.search')
			->withTitle($title)
			->withBreadcrumb($breadcrumb)
			->withFrom_date($from_date)
			->withTo_date($to_date)
			->withCategory_ids($category_ids);


	}

	public function audit_report_download(){
		$data['from_date']=Input::get('from_date');
		$data['to_date']=Input::get('to_date');
		$data['school']=School::find(Session::get('school_id'));

		$data['category_ids']=[10,11];

		include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
		$mpdf = new mPDF();

		$mpdf->AddPageByArray([
			'orientation' => 'P',
			'margin-left' => '10',
			'margin-right' => '10',
			'margin-top' => '10',
			'margin-bottom' => '20',
		]);
		
		$footer='<div style="width:100%"><div style="width:90%; text-align:center; margin-top:5px;">Powered by: raj IT Solution Ltd. (An ISO 9001:2015 Certified Company)</div><div>{PAGENO}</div></div>';
		$mpdf->setFooter($footer);
		$mpdf->allow_charset_conversion = true;
		$mpdf->charset_in = 'UTF-8';
		$mpdf->WriteHTML(View::make('account.report.audit.download',$data));
		$mpdf->Output('Month based expenditure details.pdf', 'D');

	}

	

	//sector based

	public function sector_report_expense_index(){
		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.report.sector.expense.form:Sector based Report | Dashboard';

		$coas=[''=>'-Please select-','0'=>'All'] + AccountSector::where('type_id',3)->orderBy('category_id')->lists('name','id');

		return View::make('account.report.sector_based.form_expense')
			->withTitle($title)
			->withBreadcrumb($breadcrumb)
			->withCoas($coas);

	}

	public function sector_expense_report_search(){


		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.report.sector.expense.search: Sector Expense Report Search | Dashboard';

		
		$from_date=Input::get('from_date');
		$to_date=Input::get('to_date');
		$coa=Input::get('coa');
		if($coa==0){
			$sector_ids=AccountSector::where('type_id',3)->orderBy('category_id')->get();
		}
		else{
			$sector_ids=AccountSector::where('id',$coa)->get();
		}
		return View::make('account.report.sector_based.expense_search')
			->withTitle($title)
			->withBreadcrumb($breadcrumb)
			->withFrom_date($from_date)
			->withTo_date($to_date)
			->withSector_ids($sector_ids)
			->withCoa($coa);


	}

	public function sector_expense_report_download(){
		
		$data['from_date']=Input::get('from_date');
		$data['to_date']=Input::get('to_date');
		$data['school']=School::find(Session::get('school_id'));

		$coa=Input::get('coa');
		if($coa==0){
			$data['sector_ids']=AccountSector::where('type_id',3)->orderBy('category_id')->get();
		}
		else{
			$data['sector_ids']=AccountSector::where('id',$coa)->get();
		}

		include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
		$mpdf = new mPDF();
		$mpdf->AddPageByArray([
			'orientation' => 'P',
			'margin-left' => '10',
			'margin-right' => '10',
			'margin-top' => '10',
			'margin-bottom' => '20',
		]);

		$footer='<div style="width:100%"><div style="width:90%; text-align:center; margin-top:5px;">Powered by: raj IT Solution Ltd. (An ISO 9001:2015 Certified Company)</div><div>{PAGENO}</div></div>';
		$mpdf->setFooter($footer);
		$mpdf->allow_charset_conversion = true;
		$mpdf->charset_in = 'UTF-8';
		$mpdf->WriteHTML(View::make('account.report.sector_based.expense_download',$data));
		$mpdf->Output('sector_based_expense_report.pdf', 'D');




	}

	public function sector_report_income_index(){
		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.report.sector.income.form: Sector based Report | Dashboard';

		$coas=[''=>'-Please select-','0'=>'All'] + AccountSector::where('type_id',4)->orderBy('category_id')->lists('name','id');

		return View::make('account.report.sector_based.form_income')
			->withTitle($title)
			->withBreadcrumb($breadcrumb)
			->withCoas($coas);

	}

	
	public function sector_income_report_search(){


		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.report.sector.income.search: Sector Income Report Search | Dashboard';

		
		$from_date=Input::get('from_date');
		$to_date=Input::get('to_date');
		$coa=Input::get('coa');
		if($coa==0){
			$sector_ids=AccountSector::where('type_id',4)->orderBy('category_id')->get();
		}
		else{
			$sector_ids=AccountSector::where('id',$coa)->get();
		}
		return View::make('account.report.sector_based.income_search')
			->withTitle($title)
			->withBreadcrumb($breadcrumb)
			->withFrom_date($from_date)
			->withTo_date($to_date)
			->withSector_ids($sector_ids)
			->withCoa($coa);

	}
	public function sector_income_report_download(){
		
		$data['from_date']=Input::get('from_date');
		$data['to_date']=Input::get('to_date');
		$data['school']=School::find(Session::get('school_id'));

		$coa=Input::get('coa');
		if($coa==0){
			$data['sector_ids']=AccountSector::where('type_id',4)->orderBy('category_id')->get();
		}
		else{
			$data['sector_ids']=AccountSector::where('id',$coa)->get();
		}

		include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
		$mpdf = new mPDF();
		$mpdf->AddPageByArray([
			'orientation' => 'P',
			'margin-left' => '10',
			'margin-right' => '10',
			'margin-top' => '10',
			'margin-bottom' => '20',
		]);

		$footer='<div style="width:100%"><div style="width:90%; text-align:center; margin-top:5px;">Powered by: raj IT Solution Ltd. (An ISO 9001:2015 Certified Company)</div><div>{PAGENO}</div></div>';
		$mpdf->setFooter($footer);
		$mpdf->allow_charset_conversion = true;
		$mpdf->charset_in = 'UTF-8';
		$mpdf->WriteHTML(View::make('account.report.sector_based.income_download',$data));
		$mpdf->Output('sector_based_income_report.pdf', 'D');


	}


	//month based
	public function month_report_expense_index(){
		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.report.month.expense.form: Month based Report | Dashboard';

		$coas=[''=>'-Please select-','0'=>'All'] + AccountSector::where('category_id',12)->where('type_id',3)->orderBy('category_id')->lists('name','id');

		return View::make('account.report.month_based.form_expense')
			->withTitle($title)
			->withBreadcrumb($breadcrumb)
			->withCoas($coas);

	}
	

	public function month_expense_report_search(){
		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.report.month.expense.search: Monthly Expense Report Search | Dashboard';
		$from_date=Input::get('from_date');
		$to_date=Input::get('to_date');
		$coa=Input::get('coa');
		$months=[1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',7=>'July',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'];

		if($coa==0){
			$sector_ids=AccountSector::where('category_id',12)->where('type_id',3)->orderBy('category_id')->get();
		}
		else{
			$sector_ids=AccountSector::where('id',$coa)->get();
		}
		return View::make('account.report.month_based.expense_search')
			->withTitle($title)
			->withBreadcrumb($breadcrumb)
			->withFrom_date($from_date)
			->withTo_date($to_date)
			->withMonths($months)
			->withCoa($coa)
			->withSector_ids($sector_ids);

	}

	public function month_expense_report_download(){
		$from_date=Input::get('from_date');
		$to_date=Input::get('to_date');
		$coa=Input::get('coa');
		$months=[1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',7=>'July',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'];

		if($coa==0){
			$sector_ids=AccountSector::where('category_id',12)->where('type_id',3)->orderBy('category_id')->get();
		}
		else{
			$sector_ids=AccountSector::where('id',$coa)->get();
		}

		$data['from_date']=$from_date;
		$data['to_date']=$to_date;
		$data['months']=$months;
		$data['coa']=$coa;
		$data['sector_ids']=$sector_ids;
		$data['school']=School::find(Session::get('school_id'));

		include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
		$mpdf = new mPDF();
		$mpdf->AddPageByArray([
			'orientation' => 'L',
			'margin-left' => '10',
			'margin-right' => '10',
			'margin-top' => '10',
			'margin-bottom' => '10',
		]);
		$mpdf->allow_charset_conversion = true;
		$mpdf->charset_in = 'UTF-8';
		$mpdf->WriteHTML(View::make('account.report.month_based.expense_download',$data));
		$mpdf->Output('Month based expenditure details.pdf', 'D');


	}


	public function month_report_income_index(){
		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.report.month.income.form: Month based Report | Dashboard';

		$coas=[''=>'-Please select-','0'=>'All'] + AccountSector::where('category_id',12)->where('type_id',4)->orderBy('category_id')->lists('name','id');

		return View::make('account.report.month_based.form_income')
			->withTitle($title)
			->withBreadcrumb($breadcrumb)
			->withCoas($coas);

	}
	

	public function month_income_report_search(){
		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.report.month.income.search: Monthly Income Report Search | Dashboard';
		$from_date=Input::get('from_date');
		$to_date=Input::get('to_date');
		$coa=Input::get('coa');
		$months=[1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',7=>'July',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'];

		if($coa==0){
			$sector_ids=AccountSector::where('category_id',12)->where('type_id',4)->orderBy('category_id')->get();
		}
		else{
			$sector_ids=AccountSector::where('id',$coa)->get();
		}
		return View::make('account.report.month_based.income_search')
			->withTitle($title)
			->withBreadcrumb($breadcrumb)
			->withFrom_date($from_date)
			->withTo_date($to_date)
			->withMonths($months)
			->withCoa($coa)
			->withSector_ids($sector_ids);

	}

	public function month_income_report_download(){
		$from_date=Input::get('from_date');
		$to_date=Input::get('to_date');
		$coa=Input::get('coa');
		$months=[1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',7=>'July',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'];

		if($coa==0){
			$sector_ids=AccountSector::where('category_id',12)->where('type_id',4)->orderBy('category_id')->get();
		}
		else{
			$sector_ids=AccountSector::where('id',$coa)->get();
		}

		$data['from_date']=$from_date;
		$data['to_date']=$to_date;
		$data['months']=$months;
		$data['coa']=$coa;
		$data['sector_ids']=$sector_ids;
		$data['school']=School::find(Session::get('school_id'));

		include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
		$mpdf = new mPDF();
		$mpdf->AddPageByArray([
			'orientation' => 'L',
			'margin-left' => '10',
			'margin-right' => '10',
			'margin-top' => '10',
			'margin-bottom' => '10',
		]);
		$mpdf->allow_charset_conversion = true;
		$mpdf->charset_in = 'UTF-8';
		$mpdf->WriteHTML(View::make('account.report.month_based.income_download',$data));
		$mpdf->Output('Month based income details.pdf', 'D');


	}

	public function report_category_index(){
		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.report.category.form: Category based Report | Dashboard';

		$category=[''=>'-Please select-'] + AccountCategory::whereIn('id',[12,13])->lists('name','id');

		return View::make('account.report.category_based.form')
			->withTitle($title)
			->withBreadcrumb($breadcrumb)
			->withCategory($category);
	}


	public function report_category_search(){
		
		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.report.category.search: Category Based Report Search | Dashboard';
		$from_date=Input::get('from_date');
		$to_date=Input::get('to_date');
		$category_id=Input::get('category');
		$category=AccountCategory::find($category_id);

		$income_sector_ids=AccountSector::where('category_id',$category_id)->where('type_id',4)->get();
		$expense_sector_ids=AccountSector::where('category_id',$category_id)->where('type_id',3)->get();
		return View::make('account.report.category_based.search')
			->withTitle($title)
			->withBreadcrumb($breadcrumb)
			->withFrom_date($from_date)
			->withTo_date($to_date)
			->withCategory_id($category_id)
			->withCategory($category)
			->withIncome_sector_ids($income_sector_ids)
			->withExpense_sector_ids($expense_sector_ids);
	}


	public function report_category_download(){
		$category_id=Input::get('category');
		$data['from_date']=Input::get('from_date');
		$data['to_date']=Input::get('to_date');
		$data['category_id']=Input::get('category');
		$data['category']=AccountCategory::find($category_id);
		$data['school']=School::find(Session::get('school_id'));
		$data['income_sector_ids']=AccountSector::where('category_id',$category_id)->where('type_id',4)->get();
		$data['expense_sector_ids']=AccountSector::where('category_id',$category_id)->where('type_id',3)->get();
		include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
		$mpdf = new mPDF();
		$mpdf->AddPageByArray([
			'orientation' => 'P',
			'margin-left' => '10',
			'margin-right' => '10',
			'margin-top' => '10',
			'margin-bottom' => '20',
		]);
		$footer='<div style="width:100%"><div style="width:90%; text-align:center; margin-top:5px;">Powered by: raj IT Solution Ltd. (An ISO 9001:2015 Certified Company)</div><div>{PAGENO}</div></div>';
		$mpdf->setFooter($footer);
		$mpdf->allow_charset_conversion = true;
		$mpdf->charset_in = 'UTF-8';
		$mpdf->WriteHTML(View::make('account.report.category_based.download',$data));
		$mpdf->Output('category_based_report.pdf', 'D');
	}


	public function report_salary_index(){
		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.report.salary.form: Salary Report | Dashboard';

		return View::make('account.report.salary.form')
			->withTitle($title)
			->withBreadcrumb($breadcrumb);
	}
	public function report_salary_search(){
		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.report.salary.search: Salary Report Search | Dashboard';
		$from_date=Input::get('from_date');
		$to_date=Input::get('to_date');
		$months=[1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',7=>'July',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'];


		return View::make('account.report.salary.search')
			->withTitle($title)
			->withBreadcrumb($breadcrumb)
			->withFrom_date($from_date)
			->withTo_date($to_date)
			->withMonths($months);
	}

	public function report_salary_download(){
		$data['from_date']=Input::get('from_date');
		$data['to_date']=Input::get('to_date');
		$data['months']=[1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',7=>'July',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'];
		$data['school']=School::find(Session::get('school_id'));


		include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
		$mpdf = new mPDF();
		$mpdf->AddPageByArray([
			'orientation' => 'P',
			'margin-left' => '10',
			'margin-right' => '10',
			'margin-top' => '10',
			'margin-bottom' => '20',
		]);
		$footer='<div style="width:100%"><div style="width:90%; text-align:center; margin-top:5px;">Powered by: raj IT Solution Ltd. (An ISO 9001:2015 Certified Company)</div><div>{PAGENO}</div></div>';
		$mpdf->setFooter($footer);
		$mpdf->allow_charset_conversion = true;
		$mpdf->charset_in = 'UTF-8';
		$mpdf->WriteHTML(View::make('account.report.salary.download',$data));
		$mpdf->Output('salary_report.pdf', 'D');
	}

	public function report_monthlyFee_index(){
		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.report.monthlyFee.form: Monthly Fee  Report | Dashboard';

		$classe=[''=>'-Please select-'] + Classe::orderBy('id')->lists('name','id');

		return View::make('account.report.monthly_fee.form')
			->withTitle($title)
			->withBreadcrumb($breadcrumb)
			->withClasse($classe);

	}

	

	public function report_monthlyFee_search(){

		$title = 'Easy SchoolMate - Account Report';
		$breadcrumb = 'account.report.monthlyFee.search: Salary Report Search | Dashboard';
		
		$class=Input::get('class');
		$from_date=Input::get('from_date');
		$to_date=Input::get('to_date');

		$month=[
			1=>'January',
			2=>'February',
			3=>'March',
			4=>'April',
			5=>'May',
			6=>'June',
			7=>'July',
			8=>'August',
			9=>'September',
			10=>'October',
			11=>'November',
			12=>'December',
		];


		$monthly_fees=AccountTransactionLedger::join('account_student_fees', 'account_student_fees.id', '=', 'account_transaction_ledgers.student_fees_id')
		->join('account_student_fee_master', 'account_student_fee_master.id', '=', 'account_transaction_ledgers.account_student_fee_master_id')
		->where('account_student_fee_master.classe_id', $class)
		->where('account_transaction_ledgers.sector_id', 13)
		->where('account_transaction_ledgers.date','>=',$from_date)
		->where('account_transaction_ledgers.date','<=',$to_date)
		->groupBy('student_fees_id')
		->orderBy('account_student_fee_master.student_id','asc')
		->get();

		


		return View::make('account.report.monthly_fee.search')
			->withTitle($title)
			->withBreadcrumb($breadcrumb)
			->withFrom_date($from_date)
			->withTo_date($to_date)
			->withClass($class)
			->withMonthly_fees($monthly_fees)
			->withMonth($month);
	}

	

	public function report_monthlyFee_download(){
		$data['from_date']=Input::get('from_date');
		$data['to_date']=Input::get('to_date');
		$class=Input::get('class');
		$from_date=Input::get('from_date');
		$to_date=Input::get('to_date');
		$data['school']=School::find(Session::get('school_id'));

		$data['monthly_fees']=AccountTransactionLedger::join('account_student_fees', 'account_student_fees.id', '=', 'account_transaction_ledgers.student_fees_id')
		->join('account_student_fee_master', 'account_student_fee_master.id', '=', 'account_transaction_ledgers.account_student_fee_master_id')
		->where('account_student_fee_master.classe_id', $class)
		->where('account_transaction_ledgers.sector_id', 13)
		->where('account_transaction_ledgers.date','>=',$from_date)
		->where('account_transaction_ledgers.date','<=',$to_date)
		->groupBy('student_fees_id')
		->orderBy('account_student_fee_master.student_id','asc')
		->get();

		$data['month']=[
			1=>'January',
			2=>'February',
			3=>'March',
			4=>'April',
			5=>'May',
			6=>'June',
			7=>'July',
			8=>'August',
			9=>'September',
			10=>'October',
			11=>'November',
			12=>'December',
		];


		include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
		$mpdf = new mPDF();
		$mpdf->AddPageByArray([
			'orientation' => 'P',
			'margin-left' => '10',
			'margin-right' => '10',
			'margin-top' => '10',
			'margin-bottom' => '20',
		]);
		$footer='<div style="width:100%"><div style="width:90%; text-align:center; margin-top:5px;">Powered by: raj IT Solution Ltd. (An ISO 9001:2015 Certified Company)</div><div>{PAGENO}</div></div>';
		$mpdf->setFooter($footer);
		$mpdf->allow_charset_conversion = true;
		$mpdf->charset_in = 'UTF-8';
		$mpdf->WriteHTML(View::make('account.report.monthly_fee.download',$data));
		$mpdf->Output('monthly_fee_report.pdf', 'D');
	}

	

}
