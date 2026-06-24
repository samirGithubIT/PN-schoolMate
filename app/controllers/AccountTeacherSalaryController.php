<?php

class AccountTeacherSalaryController extends \BaseController {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		$title = 'Easy SchoolMate - Account Teacher Salary';
		$breadcrumb = 'account.account_teacher_salary.index:Account|Teacher|Salary';

		//$teacher_salary_all=AccountTeacherSalaryMaster::orderBy('id','desc')->paginate(Esm::paginate());
		$teacher_salary_all=AccountTeacherSalaryMaster::orderBy('id','desc')->get();

		return View::make('account.teacher_salary.index')
			->withTitle($title)
			->withTeacher_salary_all($teacher_salary_all)
			->withBreadcrumb($breadcrumb);
	}


	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{

		$title = 'Easy SchoolMate - Account Teacher Salary';
		$breadcrumb = 'account.account_teacher_salary.create:Account|Teacher|Salary';


		$year_array=array(
			''=>'--Please Select--',
			'2020'=>'2020',
			'2021'=>'2021',
			'2022'=>'2022',
			'2023'=>'2023',
		);
		$month_array=array(
			''=>'--Please Select--',
			'January'=>'January',
			'February'=>'February',
			'March'=>'March',
			'April'=>'April',
			'May'=>'May',
			'June'=>'June',
			'July'=>'July',
			'August'=>'August',
			'September'=>'September',
			'October'=>'October',
			'November'=>'November',
			'December'=>'December',
		);

		return View::make('account.teacher_salary.create')
			->withTitle($title)
			->withYear_array($year_array)
			->withMonth_array($month_array)
			->withBreadcrumb($breadcrumb);


	}


	/**
	 * Store a newly created resource in storage.
	 *
	 * @return Response
	 */
	public function store()
	{
		$date=Input::get('date');
		//$payslip=AccountPayslip::find($payslip_id);
		$month=Input::get('month');
		$year=Input::get('year');
		$particulars=Input::get('particulars');
		$teacher_salary_id=Input::get('teacher_salary_id');
		$emp=Input::get('emp');
		
		$count_teacher_salary_master=AccountTeacherSalaryMaster::where('year',$year)->where('month',$month)->count();

		if($count_teacher_salary_master>0){
			$error_message = 'Salary already generated !';
			//return $error_message;
			return Redirect::back()->withError_message($error_message);
		}

		$tax_amount=SalaryGenerateDetail::where('salary_generate_id',$teacher_salary_id)->where('hrm_payroll_khat_id',7)->sum('amount');
		
		$total_amount=0;

		if(!empty($emp)){
			foreach($emp as $key=>$value){
				$total_amount+=Input::get('amount_'.$value);
			}

			$account_teacher_salary_master=new AccountTeacherSalaryMaster;
			$account_teacher_salary_master->particulars=$particulars;
			$account_teacher_salary_master->month=$month;
			$account_teacher_salary_master->year=$year;
			$account_teacher_salary_master->total=$total_amount;
			$account_teacher_salary_master->tax_amount=$tax_amount;
			$account_teacher_salary_master->date=$date;
			$account_teacher_salary_master->save();


			foreach($emp as $key=>$value){
				$account_teacher_salary_detail=new AccountTeachersSalaryDetail;
				$account_teacher_salary_detail->account_teachers_salary_master_id=$account_teacher_salary_master->id;
				$account_teacher_salary_detail->emp_id=$value;
				
				$account_teacher_salary_detail->salary_amount=Input::get('amount_'.$value);
				$account_teacher_salary_detail->khat_id=7;
				$account_teacher_salary_detail->save();
				


				$transaction_ledgers=new AccountTransactionLedger;
				$transaction_ledgers->sector_id=7;
				$transaction_ledgers->debit=Input::get('amount_'.$value);
				$transaction_ledgers->particulars=$particulars;
				$transaction_ledgers->date=$date;
				$transaction_ledgers->account_teachers_salary_master_id=$account_teacher_salary_master->id;
				$transaction_ledgers->account_teachers_salary_detail_id=$account_teacher_salary_detail->id;
				$transaction_ledgers->save();

			}


				$transaction_ledger=new AccountTransactionLedger;
				$transaction_ledger->sector_id=8;
				$transaction_ledger->credit=$total_amount;
				$transaction_ledger->particulars=$particulars;
				$transaction_ledger->date=$date;
				$transaction_ledger->account_teachers_salary_master_id=$account_teacher_salary_master->id;
				$transaction_ledger->account_teachers_salary_detail_id=0;
				$transaction_ledger->save();


				$success_message = 'Salary has been transferred successfully !!';
				return Redirect::route('account.account_teacher_salary.index')->withMessage($success_message);




		}
		else{
			return 'fail';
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
		//$mpdf = new \Mpdf\Mpdf();
		
		$account_teacher_salary_master=AccountTeacherSalaryMaster::find($id);
		
		$total=strval($account_teacher_salary_master->total);
		$tax=$account_teacher_salary_master->tax_amount;

		$taxWithoutMinus=abs($tax);

		$total_with_tax=strval($total+$taxWithoutMinus);

		$path = public_path().'/pdf/vouchar.pdf';

			include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
			$mpdf = new mPDF('utf-8', array(220,345));
			$mpdf->SetTitle('Student ID Card');

			$mpdf->SetImportUse();

			$pagecount = $mpdf->SetSourceFile($path);

// Import the last page of the source PDF file
			$tplId = $mpdf->ImportPage($pagecount);
			$mpdf->UseTemplate($tplId);

			$mpdf->WriteText( 140, 84, $total_with_tax);
			$mpdf->WriteText( 145, 125, strval($taxWithoutMinus));
			$mpdf->WriteText( 140, 189, strval($total));
			$mpdf->Output();
	}

	
	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function edit($id)
	{
		$data['account_salary_generate_details']=AccountTeachersSalaryDetail::where('account_teachers_salary_master_id',$id)->get();
		$data['account_salary_generate']=AccountTeacherSalaryMaster::find($id);
		//include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
		//$mpdf = new mPDF('utf-8', array(220,245));


		$pdf = PDF::loadView('account.teacher_salary.teacher_salary_pdf', $data);//->setOrientation('landscape')
		return $pdf->download('salary_sheet.pdf');
	}


	/**
	 * Update the specified resource in storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function update($id)
	{
		return $id;
	}


	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function destroy($id)
	{
		AccountTeacherSalaryMaster::find($id)->delete();
		AccountTeachersSalaryDetail::where('account_teachers_salary_master_id',$id)->delete();
		AccountTransactionLedger::where('account_teachers_salary_master_id',$id)->delete();
		$success_message = 'Salary salary has been deleted successfully !';
		return Redirect::back()->withMessage($success_message);
	}
	public function teacher_salary_search()
	{
		$date=Input::get('date');
		$month=Input::get('month');
		$year=Input::get('year');
		$particulars=Input::get('particulars');
		
		$salary_generate_check=SalaryGenerate::where('year',$year)->where('month',$month)->first();
		if(count($salary_generate_check)>0){
			$teacher_salary_id=$salary_generate_check->id;
			$teacher_salary_details=SalaryGenerateDetail::groupBy('emp_id')->where('salary_generate_id',$salary_generate_check->id)->get();
			return View::make('account.teacher_salary.search')
			->withTeacher_salary_details($teacher_salary_details)
			->withTeacher_salary_id($teacher_salary_id)
			->withDate($date)
			->withMonth($month)
			->withYear($year)
			->withParticulars($particulars);

		}
		else{
			$success_message = 'Salary is not ready yet!';
			return Redirect::back()->withError_message($success_message);
		}

	}
	public function vouchar($id)
	{
		//$mpdf = new \Mpdf\Mpdf();
		$account_teacher_salary_master=AccountTeacherSalaryMaster::find($id);
		
		$tax=$account_teacher_salary_master->tax_amount;

		$tax=abs($tax);

		return View::make('account.teacher_salary.voucharForm')
			
			->withTax($tax);



	}

	public function vouchar_download(){
		$data['tax']=Input::get('tax');
		$data['date']=Input::get('date');
		$data['date_text']=Input::get('date_text');
		$data['salary']=Input::get('salary');
		$data['check_no']=Input::get('check_no');
		$data['tax']=Input::get('tax');
		$data['total']=Input::get('total');
		$data['total_in_word']=Input::get('total_in_word');
		include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
	 $mpdf = new mPDF('utf-8', array(137.16,215.9));

	 $mpdf->AddPageByArray([
		'margin-left' => '5',
		'margin-right' => '5',
		'margin-top' => '5',
		'margin-bottom' => '5',
	]);

	$mpdf->allow_charset_conversion = true;
	$mpdf->charset_in = 'UTF-8';
	 
	$mpdf->WriteHTML(View::make('account.teacher_salary.pdf.vouchar',$data));


	$mpdf->Output('Vouchar.pdf', 'D');
	}

	public function tax_vouchar($id)
	{
		//$mpdf = new \Mpdf\Mpdf();
		$account_teacher_salary_master=AccountTeacherSalaryMaster::find($id);
		$tax=$account_teacher_salary_master->tax_amount;
		$tax=abs($tax);
		return View::make('account.teacher_salary.taxVoucharForm')
			->withTax($tax);
	}

	public function tax_vouchar_download(){
		$data['tax']=Input::get('tax');
		$data['date']=Input::get('date');
		$data['date_text']=Input::get('date_text');
		$data['check_no']=Input::get('check_no');
		$data['tax']=Input::get('tax');
		$data['total']=Input::get('total');
		$data['total_in_word']=Input::get('total_in_word');
		include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
	 $mpdf = new mPDF('utf-8', array(137.16,215.9));
	 $mpdf->AddPageByArray([
		'margin-left' => '5mm',
		'margin-right' => '5mm',
		'margin-top' => '5mm',
		'margin-bottom' => '5mm'
	]);
	$mpdf->allow_charset_conversion = true;
	$mpdf->charset_in = 'UTF-8';
	

	 
	$mpdf->WriteHTML(View::make('account.teacher_salary.pdf.taxVouchar',$data));


	$mpdf->Output('Vouchar.pdf', 'D');
	}


}
