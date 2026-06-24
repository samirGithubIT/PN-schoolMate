<?php

class AnnualReportController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.studentfee.annualreport');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
	}


	public function index() {

		$title = 'Easy SchoolMate - Annual Report';
		$breadcrumb = 'studentfee.annualreport.index:Index|Annual Report';

		// Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');	
		$current_year = date('Y');
		$class_lists = ['0' => 'Select Class'] + Classe::orderBy('id')->lists('name','id');

		return View::make('studentfee.annualReport.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withYear_lists($year_lists)
					->withCurrent_year($current_year)
					->withClass_lists($class_lists);
	}


	public function search() {

		$title = 'Easy SchoolMate - Annual Payment Report';
		$breadcrumb = 'studentfee.paymentreport.index:Index|Annual Payment Report';

		// Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');

		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));
		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));

		if ($classe_id == 0) {
      $classs = Classe::orderBy('id')->lists('id');
    }
	  else {
      $classs = [$classe_id];
    }

		$academic_infos = PayslipBill::whereAcademic_year($academic_year)->whereIn('classe_id', $classs)->whereStatus('paid')
										->selectRaw('*, sum(payslip_bills.total_amount) as sum')
										->join('classes','payslip_bills.classe_id','=','classes.id')
										->groupBy('payslip_bills.classe_id', 'payslip_bills.academic_year')
										->get();

    $total = 0;
		if(count($academic_infos) > 0) {
			$total = PayslipBill::whereAcademic_year($academic_year)->whereIn('classe_id', $classs)->whereStatus('paid')
							->sum('total_amount');
		}

		return View::make('studentfee.annualReport.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_infos($academic_infos)
					->withClass_lists($class_lists)
					->withYear_lists($year_lists)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withTotal($total);
	}


	public function download() {
 
		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));
		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));

		if ($classe_id == 0) {
      $classs = Classe::orderBy('id')->lists('id');
    }
	  else {
      $classs = [$classe_id];
    }
		
		$academic_infos = PayslipBill::whereAcademic_year($academic_year)->whereIn('classe_id', $classs)->whereStatus('paid')
										->selectRaw('*, sum(payslip_bills.total_amount) as sum')
										->join('classes','payslip_bills.classe_id','=','classes.id')
										->groupBy('payslip_bills.classe_id', 'payslip_bills.academic_year')
										->get();
		$total = 0;
		if(count($academic_infos) > 0) {
			$total = PayslipBill::whereAcademic_year($academic_year)->whereIn('classe_id', $classs)->whereStatus('paid')
							->sum('total_amount');
		}

    $school = School::whereId(Session::get('school_id'))->first();

    $logo_path = ltrim($school->logo, '/');
    $school_logo = "<img src='" . $logo_path . "' class='logo'/>";
    $logo_path = explode('/', $logo_path);

    include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
   	$mpdf = new mPDF();
   	$mpdf->allow_charset_conversion = true;
    $mpdf->charset_in = 'UTF-8';
    $mpdf->WriteHTML(View::make('studentfee.annualReport.annualReport')->withAcademic_infos($academic_infos)->withAcademic_year($academic_year)->withTotal($total)->withSchool($school)->withLogo_path($logo_path));
   	$mpdf->Output('paymentreport.pdf', 'I');

	}

}

?>