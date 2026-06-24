<?php

class SalaryController extends BaseController {


	public function __construct() {

		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		// $this->beforeFilter('auth.inventory.item');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);		

	}


	public function index() {

		$title = 'Easy SchoolMate - HRM';
		$breadcrumb = 'hrm.salary.index:Salary|hrm.index:Dashboard';

		$salaries = SalaryGenerate::groupBy('month', 'year')->orderBy('id', 'desc')->get();

		return View::make('hrm.salary.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withSalaries($salaries);

	}


	public function create() {

	}


	public function store() {
		$data=Input::all();
		
		$date = Input::get('date');
		$month=Input::get('month');
		$year=Input::get('year');

		$isExist = SalaryGenerate::where('month', $month)->where('year',$year)->first();
		if($isExist) {
			$message = 'Salary already generated';
			return Redirect::route('hrm.salary.index')
						->withMessage($message);
		}

		$validation = SalaryGenerate::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;
		$total_addition=TeachersPayrollSalary::where('is_active',1)->where('type','addition')->sum('amount');
		$total_deduction=TeachersPayrollSalary::where('is_active',1)->where('type','deduction')->sum('amount');
		$total_amount=$total_addition-$total_deduction;
		$employees = HRMEmployee::groupBy('employee_id')->get();

		$salary_generate=new SalaryGenerate;
		$salary_generate->year=$year;
		$salary_generate->month=$month;
		$salary_generate->total_amount=$total_amount;
		$salary_generate->date=$date;
		$salary_generate->save();

	

		foreach ($employees as $employee) {
			$teacher_payroll_salaries=TeachersPayrollSalary::where('employee_id',$employee->id)->where('is_active',1)->get();
			if(count($teacher_payroll_salaries)>0){
				
				foreach($teacher_payroll_salaries as $teacher_payroll_salary){
					$salary_generate_detail = new SalaryGenerateDetail;
					$salary_generate_detail->emp_id = $employee->id;
					$salary_generate_detail->salary_generate_id = $salary_generate->id;
					$salary_generate_detail->hrm_payroll_khat_id = $teacher_payroll_salary->hrm_payroll_khat_id;
					$salary_generate_detail->amount = $teacher_payroll_salary->type=='addition'?$teacher_payroll_salary->amount:-$teacher_payroll_salary->amount;
					$salary_generate_detail->type = $teacher_payroll_salary->type;
					$salary_generate_detail->save();
				}
			}

		}


		$page = ceil(HRMEmployee::count()/Esm::paginate());

		$message = 'You have successfully generated salary';
		return Redirect::route('hrm.salary.index', ['page' => $page])
						->withMessage($message);

	}


	public function show($id) {
		$salary_generate=SalaryGenerate::find($id);
		$salary_generate_details=SalaryGenerateDetail::where('salary_generate_id',$id)->groupBy('emp_id')->get();
		$all_sectors_additions=HrmPayrollKhat::where('type','addition')->get();
		$all_sectors_deductions=HrmPayrollKhat::where('type','deduction')->get();
		$title = 'Easy SchoolMate - All Salary';
		$breadcrumb = 'hrm.salary.index:Index|All Salary';

		return View::make('hrm.salary.show')
					->withTitle($title)
					->withSalary_generate($salary_generate)
					->withBreadcrumb($breadcrumb)
					->withAll_sectors_additions($all_sectors_additions)
					->withAll_sectors_deductions($all_sectors_deductions)
					->withSalary_generate_details($salary_generate_details);
	}

	public function pdf($month, $year) {
		//dd($year);
		
		$salaries = HRMSalary::where('month', $month)->where('year', $year)->get();
		$date = HRMSalary::where('month', $month)->where('year', $year)->first();

		include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
   		$mpdf = new mPDF('utf-8', array(220,245));
		$mpdf->WriteHTML('<h3 style="text-align: center;">Salary Sheet</h3>');
		$table1 = '<table align="center" style="margin-bottom: 20px">
						<tr>
							<td>Month:</td>
							<td>'.$month.', </td>
							<td>Year:</td>
							<td>'.$year.', </td>
							<td>Salary Generation Date:</td>
							<td>'.$date->date.'</td>
						</tr>
					</table>';
		$mpdf->WriteHTML($table1);

		$tableHeader = '<table width="100%" border="1">
						<tr>
							<th>Sl. No.</th>
							<th>Employee Info</th>
							<th>Salary</th>
						</tr>';
		$mpdf->WriteHTML($tableHeader);

		$i = 1;
		foreach($salaries as $item) {
		  $tableBody.= '<tr>';
		  $tableBody.= '<td style="text-align: center;">'.$i.'</td>';
		  $employee = HRMEmployee::where('id', $item->employee_id)->first();
			$designation = HRMDesignation::where('id', $employee->designation)->pluck('display_name');
			$department = HRMDepartment::where('id', $employee->department)->pluck('display_name');
		  	$tableBody.= '<td>'.$employee->full_name.'<br />'
		  					.$designation.', '
		  					.$department.'</td>';
		  	$tableBody.= '<td style="text-align: right;">Tk. '.$item->salary.'</td>';
		  	$tableBody.= '</tr>';
		  	$i++;
		}
		
		$mpdf->WriteHTML($tableBody);
		$tableFooter = '</table>';
		$mpdf->WriteHTML($tableFooter);
		$mpdf->Output('salary.pdf', 'I');

		dd($year);

		$title = 'Easy SchoolMate - All Salary';
		$breadcrumb = 'hrm.salary.index:Index|All Salary';

		return View::make('hrm.salary.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withMonth($month)
					->withYear($year)
					->withDate($date)
					->withSalaries($salaries);
	}


	public function edit($id) {


	}



	public function update($id) {


	}



	public function destroy($id) {
		//dd($month);

		//$salary = HRMSalary::where('month', $month)->where('year', $year)->delete();

		// $error_message = 'You have deleted the inventory item';
		// return Redirect::back()->withError_message($error_message);
		SalaryGenerate::find($id)->delete();
		SalaryGenerateDetail::where('salary_generate_id',$id)->delete();

		$success_message = 'Salary has been deleted successfully';
		return Redirect::back()->withError_message($success_message);
	}


	public function pdf2($id){
		$data['salary_generate']=SalaryGenerate::find($id);

		$data['salary_generate_details']=SalaryGenerateDetail::where('salary_generate_id',$id)->groupBy('emp_id')->get();
		$data['all_sectors_additions']=HrmPayrollKhat::where('type','addition')->get();
		$data['all_sectors_deductions']=HrmPayrollKhat::where('type','deduction')->get();
		$title = 'Easy SchoolMate - All Salary';
		$breadcrumb = 'hrm.salary.index:Index|All Salary';
		
		//include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
		//$mpdf = new mPDF('utf-8', array(220,245));


		$pdf = PDF::loadView('hrm.salary.pdf2', $data)->setOrientation('landscape');
		return $pdf->download('salary.pdf');
	}


	public function letter1($salary_id){
		$salary_gen_id=$salary_id;
		return View::make('hrm.salary.letter1')
					->withSalary_gen_id($salary_gen_id);
	}

	public function letter1_download(){
			$data['date']=Input::get('date');
			$data['teacher']=Input::get('teacher');
			$data['employee']=Input::get('employee');
			$data['tax']=Input::get('tax');
			$data['tax_text']=Input::get('tax_text');
			$data['total_employee']=Input::get('total_employee');
			$data['salary']=Input::get('salary');
			$data['deposit']=Input::get('deposit');
			$data['in_word']=Input::get('in_word');
			$data['deputy_manager']=Input::get('deputy_manager');
			$data['manager']=Input::get('manager');
			$data['instructions']=Input::get('instructions');

			include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
			

			 $mpdf = new mPDF();
			 

			// $mpdf->AddPageByArray([
			// 	'margin-left' => '33.02',
			// 	'margin-right' => '20.32',
			// 	'margin-top' => '35.56',
			// 	'margin-bottom' => '7.62',
			// ]);

			$mpdf->AddPageByArray([
				'margin-left' => '0mm',
				'margin-right' => '0mm',
				'margin-top' => '0mm',
				'margin-bottom' => '0mm',
			]);

		 	$mpdf->allow_charset_conversion = true;
			$mpdf->charset_in = 'UTF-8';
			 
			$mpdf->WriteHTML(View::make('hrm.salary.pdf.letter1-download',$data));

			$mpdf->Output('letter1.pdf', 'D');


	}

	public function letter2($salary_id){
		$salary_gen_id=$salary_id;
		return View::make('hrm.salary.letter2')
					->withSalary_gen_id($salary_gen_id);
	
	}

	public function letter2_download(){
		$data['date']=Input::get('date');
		$data['date_with_text']=Input::get('date_with_text');
		
		$data['tax_no']=Input::get('tax_no');
		
		$data['tax']=Input::get('tax');
		$data['check_no']=Input::get('check_no');
		$data['manager']=Input::get('manager');

		include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
		 $mpdf = new mPDF();

		 $mpdf->AddPageByArray([
			'margin-left' => '0mm',
			'margin-right' => '0mm',
			'margin-top' => '0mm',
			'margin-bottom' => '0mm',
		]);


		$mpdf->allow_charset_conversion = true;
		$mpdf->charset_in = 'UTF-8';
		 
		$mpdf->WriteHTML(View::make('hrm.salary.pdf.letter2_download',$data));


		$mpdf->Output('letter2.pdf', 'D');


}

	
public function letter3($salary_id){
	$salary_gen_id=$salary_id;
	return View::make('hrm.salary.letter3')
				->withSalary_gen_id($salary_gen_id);

}

public function letter3_download(){
	$data['date']=Input::get('date');
	$data['date_with_text']=Input::get('date_with_text');
	
	
	$data['tax_no']=Input::get('tax_no');
	$data['amount']=Input::get('amount');
	$data['check_no']=Input::get('check_no');
	
	$data['gm_name']=Input::get('gm_name');
	$data['gm_designation']=Input::get('gm_designation');

	$data['dgm_name']=Input::get('dgm_name');
	$data['dgm_designation']=Input::get('dgm_designation');



	include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
	 $mpdf = new mPDF();

	 $mpdf->AddPageByArray([
		'margin-left' => '0mm',
		'margin-right' => '0mm',
		'margin-top' => '0mm',
		'margin-bottom' => '0mm',
	]);


	$mpdf->allow_charset_conversion = true;
	$mpdf->charset_in = 'UTF-8';
	 
	$mpdf->WriteHTML(View::make('hrm.salary.pdf.letter3-download',$data));


	$mpdf->Output('letter3.pdf', 'D');


}

}