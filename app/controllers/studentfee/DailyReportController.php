<?php

class DailyReportController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.studentfee.dailyreport');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
	}


	public function index() {

		$title = 'Easy SchoolMate - Daily Report';
		$breadcrumb = 'studentfee.dailyreport.index:Index|Daily Report';

		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');	
		$current_year = date('Y');
		$class_lists = ['0' => 'Select Class'] + Classe::orderBy('id')->lists('name','id');
		return View::make('studentfee.dailyReport.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withYear_lists($year_lists)
					->withCurrent_year($current_year)
					->withClass_lists($class_lists);
	}


	public function search() {

		$title = 'Easy SchoolMate - Daily Search Report';
		$breadcrumb = 'studentfee.dailyreport.search:Search|Daily Payment Report';

		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));
    $classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$from_date = Esm::filterInput('from_date', Input::get('from_date'));
		$to_date = Esm::filterInput('to_date', Input::get('to_date'));

		// Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');

		$classs = [];
		if ($classe_id == 0) {
      $classs = Classe::orderBy('id')->lists('id');
    }
	  else {
      $classs = [$classe_id];
    }

		$dailyreports1 = PayslipBill::where('payslip_bills.academic_year','=',$academic_year)
									->join('academic_infos','academic_infos.student_id','=','payslip_bills.student_id')
									->whereIn('payslip_bills.classe_id', $classs)->where('payslip_bills.status','=','paid')
									->where('payment_date' ,'>=', $from_date)->where('payment_date' ,'<=', $to_date)
									->where('payslip_titles_id','!=','0')
									->selectRaw('payslip_bills.*,academic_infos.roll')  //->groupBy('classe_id','payslip_titles_id')
									->orderBy('payment_date')
									->get();
		
		$dailyreports2 = PayslipBill::where('payslip_bills.academic_year','=',$academic_year)
									->join('academic_infos','academic_infos.student_id','=','payslip_bills.student_id')
									->whereIn('payslip_bills.classe_id', $classs)->where('payslip_bills.status','=','paid')
									->where('payment_date' ,'>=', $from_date)->where('payment_date' ,'<=', $to_date)
									->where('payslip_titles_id','==','0')
									->selectRaw('payslip_bills.*,academic_infos.roll')  //->groupBy('classe_id','payslip_name')
									->orderBy('payment_date')
									->get();

		$dailyreports = $dailyreports1 ->merge($dailyreports2);
		$paid_student = count($dailyreports);
		
		$academic_infos = PayslipBill::whereAcademic_year($academic_year)->whereIn('classe_id', $classs)->whereStatus('paid')->get();

    $total = 0;
		if(count($dailyreports) > 0) {
			$total = PayslipBill::whereAcademic_year($academic_year)->whereIn('classe_id', $classs)->whereStatus('paid')
							->where('payment_date' ,'>=', $from_date)->where('payment_date' ,'<=', $to_date)->sum('total_amount');
		}

		return View::make('studentfee.dailyReport.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_infos($academic_infos)
					->withDailyreports($dailyreports)
					->withPaid_student($paid_student)
					->withClass_lists($class_lists)
					->withYear_lists($year_lists)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withTotal($total);
	}


	public function download() {
 
		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));
    $classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$from_date = Esm::filterInput('from_date', Input::get('from_date'));
		$to_date = Esm::filterInput('to_date', Input::get('to_date'));

		$classs = [];
		if ($classe_id == 0) {
      $classs = Classe::orderBy('id')->lists('id');
    }
	  else {
      $classs = [$classe_id];
    }

		// $dailyreports = PayslipBill::whereAcademic_year($academic_year)->whereIn('classe_id', $classs)->whereStatus('paid')
		// 							->where('payment_date' ,'>=', $from_date)->where('payment_date' ,'<=', $to_date)->get();

		$dailyreports1 = PayslipBill::where('payslip_bills.academic_year','=',$academic_year)
									->join('academic_infos','academic_infos.student_id','=','payslip_bills.student_id')
									->whereIn('payslip_bills.classe_id', $classs)->where('payslip_bills.status','=','paid')
									->where('payment_date' ,'>=', $from_date)->where('payment_date' ,'<=', $to_date)
									->where('payslip_titles_id','!=','0')
									->selectRaw('payslip_bills.*,academic_infos.roll')  //->groupBy('classe_id','payslip_titles_id')
									->orderBy('payment_date')
									->get();
		
		$dailyreports2 = PayslipBill::where('payslip_bills.academic_year','=',$academic_year)
									->join('academic_infos','academic_infos.student_id','=','payslip_bills.student_id')
									->whereIn('payslip_bills.classe_id', $classs)->where('payslip_bills.status','=','paid')
									->where('payment_date' ,'>=', $from_date)->where('payment_date' ,'<=', $to_date)
									->where('payslip_titles_id','==','0')
									->selectRaw('payslip_bills.*,academic_infos.roll')  //->groupBy('classe_id','payslip_name')
									->orderBy('payment_date')
									->get();
									
		$dailyreports = $dailyreports1 ->merge($dailyreports2);
		$paid_student = count($dailyreports);

		$academic_infos = PayslipBill::whereAcademic_year($academic_year)->whereIn('classe_id', $classs)->whereStatus('paid')->get();

    $total = 0;
		if(count($dailyreports) > 0) {
			$total = PayslipBill::whereAcademic_year($academic_year)->whereIn('classe_id', $classs)->whereStatus('paid')
							->where('payment_date' ,'>=', $from_date)->where('payment_date' ,'<=', $to_date)->sum('total_amount');
		}

    $school = School::whereId(Session::get('school_id'))->first();

    $logo_path = ltrim($school->logo, '/');
    $school_logo = "<img src='" . $logo_path . "' class='logo'/>";
    $logo_path = explode('/', $logo_path);
    
    include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
   	$mpdf = new mPDF();
   	$mpdf->allow_charset_conversion = true;
    $mpdf->charset_in = 'UTF-8';
    $mpdf->SetHTMLFooter('<table width="100%" style="vertical-align: bottom; font-family: serif; 
	    font-size: 8pt; color: #000000; font-weight: bold; font-style: italic;">
		    <tr> <td width="50%" align="right">Page No {PAGENO} of {nbpg}</td> </tr>
			</table>');
    $mpdf->WriteHTML(View::make('studentfee.dailyReport.dailyReport')->withDailyreports($dailyreports)->withPaid_student($paid_student)->withAcademic_infos($academic_infos)->withAcademic_year($academic_year)->withTotal($total)->withSchool($school)->withLogo_path($logo_path));
   	$mpdf->Output('Reports.pdf', 'I');
	}


}

?>