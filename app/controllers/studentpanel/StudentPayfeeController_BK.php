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
  	
 	$curl_url = "http://rajbilling.com/schoolapi/public/api/paymentstatus/$student_id/$payslip_titles_id/$total_amount/$scl_code";
      
     	$curl_url = str_replace(" ",'%20',$curl_url);

  	$response = Curl::to($curl_url)->get();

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


  public function payslipDownload() {
    $student_id = Input::get('student_id');
    $payslip_titles_id = Input::get('payslip_titles_id');
    $total_amount = Input::get('total_amount');
    $scl_code = Input::get('scl_code');
    $academic_info = AcademicInfo::whereStudent_id($student_id)->get();
    $school = School::whereId(Session::get('school_id'))->first();

    $payslip_bill = PayslipBill::whereStudent_id($student_id)->whereClasse_id($academic_info[0]->classe_id)->whereDepartment_id($academic_info[0]->department_id)->whereSection_id($academic_info[0]->section_id)->wherePayslip_titles_id($payslip_titles_id)->get();


      $curl_url = "http://rajbilling.com/schoolapi/public/api/paymentdate/$student_id/$payslip_titles_id/$total_amount/$scl_code";
      
      $curl_url = str_replace(" ",'%20',$curl_url);

    $response = Curl::to($curl_url)->get();

    $date = ''.$response.'';
    $academic_year = ''.$payslip_bill[0]->academic_year.'';
    $roll = ''.$academic_info[0]->roll.'';

    include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
    $mpdf = new mPDF('utf-8', array(200,210));
    $mpdf->SetImportUse();
    $pagecount = $mpdf->SetSourceFile(public_path().'/upload/payslip/payslip.pdf');
    $tplIdx = $mpdf->ImportPage($pagecount);
    $mpdf->AddPage('L');
    $mpdf->UseTemplate($tplIdx);
    $mpdf->SetFont('Times New Roman','',22);
    $mpdf->WriteText(30, 20, $school->name);
    $mpdf->SetFont('Times New Roman','',20);
    $mpdf->WriteText(30, 32, $payslip_bill[0]->payslip_name);
    $mpdf->SetFont('Times New Roman','',14);
    $mpdf->WriteText(88, 45, $academic_info[0]->student->name);
    $mpdf->WriteText(88, 56, $student_id);
    $mpdf->WriteText(88, 66, $academic_info[0]->department->name);
    $mpdf->WriteText(88, 76, $academic_year);
    $mpdf->WriteText(88, 88, $academic_info[0]->classe->name);
    $mpdf->WriteText(88, 98, $roll);
    $mpdf->WriteText(88, 110, $total_amount);
    $mpdf->WriteText(88, 120, $payslip_bill[0]->payment_date);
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