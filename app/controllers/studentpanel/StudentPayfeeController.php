<?php

class StudentPayfeeController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);

	}


	public function paymentInfo() {

    $title = 'Easy SchoolMate - Student Payment Info';
    $breadcrumb = 'studentfees.paymentinfo:Student Payment Info';

    $student_id= Session::get('student_id');
    $academic_info = AcademicInfo::whereStudent_id($student_id)->get();

    $payslip_bill = PayslipBill::whereStudent_id($student_id)->whereClasse_id($academic_info[0]->classe_id)->whereDepartment_id($academic_info[0]->department_id)->whereSection_id($academic_info[0]->section_id)->get();

    $payment_lists = ['' => 'Select Payment Type'];
    foreach ($payslip_bill as $key => $value) {
    	$payment_lists += [$value->payslip_titles_id => $value->payslip_name.' (Amount: '.$value->total_amount.')'];
    }

    return View::make('studentpanel.payfees.paymentInfo')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withPayslip_bill($payslip_bill)
          ->withPayment_lists($payment_lists);

  }


  public function submitPayment() {

    if(isset($_POST['classe_id'])) :
      $data = Input::all();
    endif;

    $student_id= Session::get('student_id');
    $academic_info = AcademicInfo::whereStudent_id($student_id)->get();
    $payslip_titles_id = Input::get('payslip_titles_id');

    $payslip_bill = PayslipBill::whereStudent_id($student_id)->whereClasse_id($academic_info[0]->classe_id)->whereDepartment_id($academic_info[0]->department_id)->whereSection_id($academic_info[0]->section_id)->wherePayslip_titles_id($payslip_titles_id)->get();

    $title = 'Easy SchoolMate - Submit Payment';
    $breadcrumb = 'studentfees.paymentinfo:Submit Payment'; 

    return View::make('studentpanel.payfees.create')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withPayslip_bill($payslip_bill);

  }


  public function submitPayfees() {

  	$student_id = Input::get('student_id');
  	$payslip_titles_id = Input::get('payslip_titles_id');
  	$scl_code = Input::get('scl_code');
  	$total_amount = Input::get('total_amount');

  	$response = Curl::to('http://www.rajitdemos.net/schoolapi/public/api/paymentstatus/'.$student_id.'/'.$payslip_titles_id.'/'.$total_amount.'/'.$scl_code)
      ->get();

    $payslipBill_status = PayslipBill::whereStudent_id($student_id)->wherePayslip_titles_id($payslip_titles_id)->whereScl_code($scl_code)->whereTotal_amount($total_amount)->get();

    if ($response == 'Paid' || $payslipBill_status[0]->status == 'Paid')
    {
    	// $update_status = PayslipBill::where('student_id', Input::get('student_id'))->first();
    	$update_status = PayslipBill::whereStudent_id($student_id)->wherePayslip_titles_id($payslip_titles_id)->whereScl_code($scl_code)->whereTotal_amount($total_amount)->first();
    	$update_status->status = 'Paid';
    	$update_status->update();
    	return View::make('studentpanel.payfees.payslipDownload')
                  ->withStudent_id($student_id)
                  ->withPayslip_titles_id($payslip_titles_id)
                  ->withTotal_amount($total_amount)
                  ->withScl_code($scl_code);
    }
    elseif ($response == 'pending') {
    	$error_message = 'দুঃখিত আপনার বিলটি এখনো পরিশোধ হয়নি ।';
    	return Redirect::route('studentfees.paymentinfo')
                      ->withError_message($error_message);
    }

  }

/*
  public function payslipDownload() {
    $student_id = Input::get('student_id');
    $payslip_titles_id = Input::get('payslip_titles_id');
    $total_amount = Input::get('total_amount');
    $scl_code = Input::get('scl_code');
    $academic_info = AcademicInfo::whereStudent_id($student_id)->get();
    $school = School::whereId(Session::get('school_id'))->first();

    $payslip_heads = PayslipHead::wherePayslip_title_id($payslip_titles_id)->get();

    $logo_path = ltrim($school->logo, '/');
    $school_logo = "<img src='" . $logo_path . "' class='logo'/>";

    $payslip_bill = PayslipBill::whereStudent_id($student_id)->whereClasse_id($academic_info[0]->classe_id)->whereDepartment_id($academic_info[0]->department_id)->whereSection_id($academic_info[0]->section_id)->wherePayslip_titles_id($payslip_titles_id)->get();

    $response = Curl::to('http://www.rajitdemos.net/schoolapi/public/api/paymentdate/'.$student_id.'/'.$payslip_titles_id.'/'.$total_amount.'/'.$scl_code)
      ->get();

    $date = ''.$response.'';
    $academic_year = ''.$payslip_bill[0]->academic_year.'';
    $roll = ''.$academic_info[0]->roll.'';

    $department_name = '';
    if ($academic_info[0]->department->name == 'Common') {
      $department_name = '';
    } else {
      $department_name = $academic_info[0]->department->name;
    }

    include app_path().'\libs\mpdf\third_party\mpdf60\mpdf.php';
    $mpdf = new mPDF('utf-8');
    $mpdf->SetImportUse();
    $pagecount = $mpdf->SetSourceFile(public_path().'\upload\payslip\payslip2.pdf');
    $tplIdx = $mpdf->ImportPage($pagecount);
    $mpdf->AddPage('P');
    $mpdf->UseTemplate($tplIdx);
    $logo_path = explode('/', $logo_path);     
    $mpdf->Image(public_path().'/upload/logo/'.$logo_path[2],19,19,15,15);
    $mpdf->SetFont('Times New Roman','',22);
    $mpdf->WriteText(38, 28, $school->name);
    $mpdf->SetFont('Times New Roman','',14);
    $mpdf->WriteText(56, 48, $academic_info[0]->student->name);
    $mpdf->WriteText(56, 56, $student_id);
    $mpdf->WriteText(140, 40, 'Group '.$department_name);
    $mpdf->WriteText(56, 40, 'Academic Year '.$academic_year);
    $mpdf->WriteText(110, 40, 'Class '.$academic_info[0]->classe->name);
    $mpdf->WriteText(56, 63, $roll);
    $mpdf->WriteText(56, 71, $total_amount);
    $mpdf->WriteText(56, 78, $payslip_bill[0]->payment_date);
    $mpdf->WriteText(56, 85, $payslip_bill[0]->payslip_name);
    $mpdf->Output('payslip.pdf', 'I');
  }
*/

  public function payslipDownload() {

    $student_id = Input::get('student_id');
    $payslip_titles_id = Input::get('payslip_titles_id');
    $total_amount = Input::get('total_amount');
    $scl_code = Input::get('scl_code');
    $academic_info = AcademicInfo::whereStudent_id($student_id)->get();
    $school = School::whereId(Session::get('school_id'))->first();

    $payslip_heads = PayslipHead::wherePayslip_title_id($payslip_titles_id)
                    ->join('payment_heads','payslip_heads.payment_heads_id','=','payment_heads.id')->get();

    $logo_path = ltrim($school->logo, '/');
    $school_logo = "<img src='" . $logo_path . "' class='logo'/>";
    $logo_path = explode('/', $logo_path);

    $payslip_bills = PayslipBill::whereStudent_id($student_id)->whereClasse_id($academic_info[0]->classe_id)->whereDepartment_id($academic_info[0]->department_id)->whereSection_id($academic_info[0]->section_id)->wherePayslip_titles_id($payslip_titles_id)->get();

    $formonth_lists = [1 => 'January',
                      2 => 'February',
                      3 => 'March',
                      4 => 'April',
                      5 => 'May',
                      6 => 'June',
                      7 => 'July',
                      8 => 'August',
                      9 => 'September',
                      10 => 'October',
                      11 => 'November',
                      12 => 'December'];
    $paymonth = "";
    if ($payslip_bills[0]->from_month == $payslip_bills[0]->to_month) {
      $paymonth = $formonth_lists[$payslip_bills[0]->from_month]." ".date('Y');
    }
    else {
      $formmonth = $formonth_lists[$payslip_bills[0]->from_month];
      $tomonth = $formonth_lists[$payslip_bills[0]->to_month];
      $paymonth = $formmonth."".' to '.$tomonth." ".date('Y');
    }

    $response = Curl::to('http://www.rajitdemos.net/schoolapi/public/api/paymentdate/'.$student_id.'/'.$payslip_titles_id.'/'.$total_amount.'/'.$scl_code)
      ->get();

    $date = ''.$response.'';
    $academic_year = ''.$payslip_bills[0]->academic_year.'';
    $roll = ''.$academic_info[0]->roll.'';

    $department_name = '';
    if ($academic_info[0]->department->name == 'Common') {
      $department_name = '';
    } else {
      $department_name = $academic_info[0]->department->name;
    }

    include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
    $mpdf = new mPDF();
    $mpdf->allow_charset_conversion = true;
    $mpdf->charset_in = 'UTF-8';
    $mpdf->AddPage('L');
    $mpdf->WriteHTML(View::make('studentfee.payslipGenerate.confirmationSlip')->withAcademic_info($academic_info)->withPayslip_bills($payslip_bills)->withPayslip_heads($payslip_heads)->withSchool($school)->withLogo_path($logo_path)->withStudent_id($student_id)->withDepartment_name($department_name)->withPaymonth($paymonth));
    $mpdf->Output('payslip.pdf', 'I');
  }


  public function paymentStatus() {

    $title = 'Easy SchoolMate - Student Payment Status';
    $breadcrumb = 'student.payment.status:Payment Status';
    // $paymentstatus = PayslipBill::orderBy('id')->paginate(Esm::paginate());

    $student_id= Session::get('student_id');
    $academic_info = AcademicInfo::whereStudent_id($student_id)->get();
    $paymentstatus = PayslipBill::whereStudent_id($student_id)->whereClasse_id($academic_info[0]->classe_id)->whereDepartment_id($academic_info[0]->department_id)->whereSection_id($academic_info[0]->section_id)->get();

    return View::make('studentpanel.payfees.paymentStatus')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withPaymentstatus($paymentstatus);
  }


}