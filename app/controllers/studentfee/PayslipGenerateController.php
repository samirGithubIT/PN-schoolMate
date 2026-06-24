<?php

class PayslipGenerateController extends BaseController {

  public function __construct() {

    parent::__construct();
    $this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
    $this->beforeFilter('auth.studentfee.payslipgenerate');
    $this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
    $this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
    $this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
    $this->beforeFilter('auth.delete', ['only' => 'destroy']);
  }


  public function index() {

    $title = 'Easy SchoolMate - Payslip Generate';
    $breadcrumb = 'studentfee.payslipgenerate.index:Payslip Generate|Dashboard';

    $paysliptitles = PayslipTitle::orderBy('id')->paginate(Esm::paginate());

    return View::make('studentfee.payslipGenerate.index')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withPaysliptitles($paysliptitles);
  }


  public function payslipGenerate() {

    $title = 'Easy SchoolMate - Payslip Generate Form';
    $breadcrumb = 'studentfee.payslipgenerate.index:Payslip Generate|Dashboard';
    $class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name', 'id');
    $department_lists = ['0' => 'Select department']+ Department::orderBy('id')->lists('name', 'id');
    $section_lists = ['0' => 'Select section']+ Section::orderBy('id')->lists('name', 'id');
    $shift_lists = ['0' => 'Select shift'] + Shift::orderBy('id')->lists('name', 'id');
    $payment_lists = ['0' => 'Select payment'] + PaymentType::orderBy('id')->lists('title','id');

    // Academic Year dropdown list
    $academic_years_list = [];
    $academic_years_list[''] = 'Select academic year';
    $current_year = date('Y');
    $initial_year = $current_year - 1;
    $final_year = $current_year + 1;

    foreach(range($initial_year, $final_year) as $index) :
      $academic_years_list[$index] = $index;
    endforeach; 

    return View::make('studentfee.payslipGenerate.payslipGenerate')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withClass_lists($class_lists)
          ->withAcademic_years_list($academic_years_list)
          ->withDepartment_lists($department_lists)
          ->withSection_lists($section_lists)
          ->withShift_lists($shift_lists)
          ->withPayment_lists($payment_lists)
          ->withCurrent_year($current_year);
  }

  
  public function payslipAmount() {

    if(isset($_POST['classe_id'])) :
      $data = Input::all();
    endif;

    $academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));

    $classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
    $class_name = Classe::whereId($classe_id)->pluck('name') == NULL ? 'All' : "Classe::whereId($classe_id)->pluck('name')";

    $department_id = Esm::filterInput('department_id', Input::get('department_id'));
    $department_name = Department::whereId($department_id)->pluck('name') == "" ? "ALL" : Department::whereId($department_id)->pluck('name') ;

    $section_id = Esm::filterInput('section_id', Input::get('section_id'));
    $section_name = Section::whereId($section_id)->pluck('name');

    $shift_id = Esm::filterInput('shift_id', Input::get('shift_id'));
    $shift_name = Exam::whereId($shift_id)->pluck('name');

    $payment_id = Esm::filterInput('payment_types_id', Input::get('payment_types_id'));
    $payment_name = PaymentType::whereId($payment_id)->pluck('title');

    $phead_id = Esm::filterInput('id', Input::get('id'));
    $phead_name = PaymentHead::whereId($phead_id)->pluck('payment_head_title');

    $start_date = Input::get('start_date');
    $close_date = Input::get('close_date');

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

    if((Session::get('academic_year') == '') || (Session::get('classe_id') == '') || (Session::get('department_id') == '') || (Session::get('section_id') == '') || (Session::get('shift_id') == '') || (Session::get('payment_types_id') == '')) :
    endif;

    $paymentheads = PaymentHead::all();

    $title = 'Easy SchoolMate - Input Payslip Amount';
    $breadcrumb = 'studentfee.payslipgenerate.index:Payslip Amount|Dashboard';

    return View::make('studentfee.payslipGenerate.create')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withAcademic_year($academic_year)
          ->withClasse_id($classe_id)
          ->withDepartment_id($department_id)
          ->withSection_id($section_id)
          ->withShift_id($shift_id)
          ->withPayment_id($payment_id)
          ->withStart_date($start_date)
          ->withClose_date($close_date)
          ->withFormonth_lists($formonth_lists)
          ->withPaymentheads($paymentheads);
  }
  

  public function store() {

    $data = Input::all();

    $academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));

    $classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
    $class_name = Classe::whereId($classe_id)->pluck('name');

    $department_id = Esm::filterInput('department_id', Input::get('department_id'));
    $department_name = Department::whereId($department_id)->pluck('name');

    $section_id = Esm::filterInput('section_id', Input::get('section_id'));
    $section_name = Section::whereId($section_id)->pluck('name');

    $shift_id = Esm::filterInput('shift_id', Input::get('shift_id'));
    $shift_name = Exam::whereId($shift_id)->pluck('name');

    $payment_id = Esm::filterInput('payment_types_id', Input::get('payment_types_id'));
    $payment_name = PaymentType::whereId($payment_id)->pluck('title');

    $phead_id = Esm::filterInput('id', Input::get('id'));
    $phead_name = PaymentHead::whereId($phead_id)->pluck('payment_head_title');

    if((Session::get('academic_year') == '') || (Session::get('classe_id') == '') || (Session::get('department_id') == '') || (Session::get('section_id') == '') || (Session::get('shift_id') == '') || (Session::get('payment_types_id') == '')) :
    endif;

    // Start & Close Date
    $start_date = Input::get('start_date');
    $close_date = Input::get('close_date');
    $payslip_name = Input::get('payslip_name');
    $from_month = Input::get('from_month');
    $fee_type = 1;

    if($start_date > $close_date) :
      $error_message = 'Closing date should not before than publishing date';
      return Redirect::back()->withError_message($error_message);
    endif;

    // Insert Total Amount
    $payslip_total = 0;
    $payment_head_id = Esm::filterInput('payment_head_id', Input::get('payment_head_id'));  

    for ($i=0; $i < count($payment_head_id); $i++) { 
      $payslip_total += Input::get('total_amount-'.$payment_head_id[$i]);
    }

    // Insert Payslip Amount
    $psamount = new PayslipTitle;
    $psamount->academic_year = $academic_year;
    $psamount->classe_id = $classe_id;
    $psamount->department_id = $department_id;
    $psamount->section_id = $section_id;
    $psamount->shift_id = $shift_id;
    $psamount->payment_types_id = $payment_id;
    $psamount->subject_id = 0;
    $psamount->fee_type = $fee_type;
    $psamount->total_amount = $payslip_total;
    $psamount->payslip_name = $payslip_name;
    $psamount->from_month = $from_month;
    $psamount->start_date = $start_date;
    $psamount->close_date = $close_date;
    $psamount->save();

    // Insert Payslip Head Amount
    $payment_head_id = Esm::filterInput('payment_head_id', Input::get('payment_head_id'));     
    for ($i=0; $i < count($payment_head_id); $i++) {

      $pheadamount = new PayslipHead;
      $pheadamount->payslip_title_id = $psamount->id;
      $pheadamount->payment_heads_id = $payment_head_id[$i];
      $pheadamount->head_amount = Input::get('total_amount-'.$payment_head_id[$i]);
      $pheadamount->save();
    }

    $id = $psamount->id;    
    $message = 'You have successfully inserted payslip amount';
    return Redirect::route('studentfee.payslipgenerate.index')
            ->withMessage($message)
            ->withId($id);
  }


  public function edit($id) {

    $title = 'Easy SchoolMate - Edit Payslip';
    $breadcrumb = 'studentfee.payslipgenerate.index:Payslip Generate|Edit Payslip';

    $psamount = PayslipTitle::find($id);
    $payslipheads = PayslipHead::where('payslip_title_id', $id)->get();
    $paymentheads = PaymentHead::all();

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

    return View::make('studentfee.payslipGenerate.formEdit')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withPsamount($psamount)
          ->withPayslipheads($payslipheads)
          ->withPaymentheads($paymentheads)
          ->withFormonth_lists($formonth_lists);
  }


  public function update($id) {

    $data = Input::all();

    $start_date = Input::get('start_date');
    $close_date = Input::get('close_date');
    $from_month = Input::get('from_month');
     
    if($start_date > $close_date) :      
      $error_message = 'Closing date should not before than publishing date';
      return Redirect::back()->withError_message($error_message);
    endif;

    $payslip_total = 0;
    $payment_head_id = Esm::filterInput('payment_head_id', Input::get('payment_head_id'));
    for ($i=0; $i < count($payment_head_id); $i++) { 
      $payslip_total += Input::get('total_amount-'.$payment_head_id[$i]);
    }

    // Update Payslip Title
    $psamount = PayslipTitle::find($id);
    $psamount->start_date = Input::get('start_date');
    $psamount->close_date = Input::get('close_date');
    $psamount->from_month = $from_month;
    $psamount->total_amount = $payslip_total;
    $psamount->update();
  
    // Update Payslip Head Amount
    $pheadamount = PayslipHead::wherePayslip_title_id($id)->delete();
    $payment_head_id = Esm::filterInput('payment_head_id', Input::get('payment_head_id'));
    for ($i = 0; $i < count($payment_head_id); $i++) { 

      $pheadamount = new PayslipHead;
      $pheadamount->payslip_title_id  = $id;
      $pheadamount->payment_heads_id  = $payment_head_id[$i];
      $pheadamount->head_amount  = Input::get('total_amount-'.$payment_head_id[$i]);
      $pheadamount->save();
    }

    $count = PayslipTitle::where('id', '<=', $id)->count();
    $page = ceil($count/Esm::paginate());

    $message = 'You have successfully updated the payslip amount & date';
    return Redirect::route('studentfee.payslipgenerate.index', ['page' => $page])
            ->withMessage($message)
            ->withId($id);
  }


  public function editBill($id) {

    $title = 'Easy SchoolMate - Edit Bill';
    $breadcrumb = 'studentfee.payslipgenerate.index:Edit Bill|Edit Bill';

    $updatebills = PayslipBill::find($id);
    $feetype_lists = ['' => 'Select payment',
                      1 => '1 Month Fee',
                      2 => '2 Month Fee',
                      3 => '3 Month Fee',
                      4 => '4 Month Fee',
                      6 => '6 Month Fee',
                      12 => '12 Month Fee'];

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

    $tomonth_lists = [1 => 'January',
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

    return View::make('studentfee.payslipGenerate.editBill')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withUpdatebills($updatebills)
          ->withFeetype_lists($feetype_lists)
          ->withFormonth_lists($formonth_lists)
          ->withTomonth_lists($tomonth_lists);
  }


  public function updateBill($id) {
    
    $data = Input::all();
    $late_fees = Input::get('late_fees');
    $total_amount = Input::get('total_amount');
    $total_amount = $total_amount + $late_fees;

    // Update payslip bill total amount
    $updatebills = PayslipBill::find($id);
    $updatebills->total_amount = Input::get('total_amount');
    $updatebills->fee_type = Input::get('fee_type');
    $updatebills->from_month = Input::get('from_month');
    $updatebills->to_month = Input::get('to_month');
    $updatebills->late_fees = Input::get('late_fees');
    $updatebills->update();

    $fname = '';
    $father_name = 'none';    
    try {
      $fname = $updatebills->student->guardian->father_name;
    }
    catch(Exception $ex) {
      
    } 
    if($fname != '') {
      $father_name = $fname;
    }

    $student_name = $updatebills->student->name;
    $admission_name = 'student fee';
    $roll = $updatebills->student_id;
    $auto_id = 'none';
    $refference_id = 'none';
    $pro_group = $updatebills->department->name;
    $admission_session = $updatebills->academic_year;
    $slip_name = $updatebills->payslip_name;
    $slip_type = $updatebills->payslip_titles_id;      
    $trx_id = 'none';
    $registration_no = 'none';
    $remarks = 'none';
    $date_start = $updatebills->start_date;
    $date_end = $updatebills->close_date;
    $institute_code = $updatebills->scl_code;
    $status = 'pending';
    $update_date  = date('y-m-d');

    $curl_url = "http://rajbilling.com/schoolapi/public/api/insertpayment/$student_name/$father_name/$admission_name/$roll/$auto_id/$refference_id/$pro_group/$admission_session/$slip_name/$slip_type/$total_amount/$trx_id/$registration_no/$remarks/$date_start/$date_end/$institute_code/$status/$update_date";
    
    $curl_url = str_replace(" ",'%20',$curl_url);
    $response = Curl::to($curl_url)->get();
    
    $message = 'You have successfully updated the amount';
    return Redirect::route('studentfee.payslipgenerate.index')
            ->withMessage($message);
  }


  public function show($id) {

    $title = 'Easy SchoolMate - Student Payslip List';
    $breadcrumb = 'studentfee.payslipgenerate.index:Student Payslip List|Student Payslip List';

    $payslipTitle = PayslipTitle::whereId($id)->first();
    $not_generatbill = PayslipBill::wherePayslip_titles_id($id)->count('payslip_titles_id');
    if ($not_generatbill == 0) {
      $error_message = 'This bill has not been generate yet. So please generate the bill first.';
      return Redirect::route('studentfee.payslipgenerate.index')
            ->withError_message($error_message);
    }
    
    $paysliplists = PayslipBill::wherePayslip_titles_id($id)->whereStart_date($payslipTitle->start_date)->whereClose_date($payslipTitle->close_date)->get();
    $paytotalfees = PayslipBill::wherePayslip_titles_id($id)->whereStatus('Paid')->sum('total_amount');
    $totalstudent = PayslipBill::wherePayslip_titles_id($id)->whereStatus('Paid')->count('total_amount');

    return View::make('studentfee.payslipGenerate.show')
          ->withTitle($title)
          ->withPaysliplists($paysliplists) 
          ->withPaytotalfees($paytotalfees)
          ->withTotalstudent($totalstudent)
          ->withBreadcrumb($breadcrumb);
  }


  public function viewRules($id) {

    $paysliplists = PayslipTitle::whereId($id)->get();
    $payslbill = PayslipBill::wherePayslip_titles_id($id)->first();

    $title = 'Easy SchoolMate - Payment Submit Rules';
    $breadcrumb = 'studentfee.payslipgenerate.index:Payment Submit Rules|Payment Rules';
    return View::make('studentfee.payslipGenerate.paymentRules')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withPaysliplists($paysliplists)
          ->withPayslbill($payslbill);
  }


  public function paymentCash($id) {

    $paysliplist = PayslipBill::whereId($id)->first();
    $paysliplist->status = 'Paid';
    $paysliplist->update();

    $message = 'Your payment was successfully paid';
    return Redirect::back()->withMessage($message);
  }


  public function generateBill($id) {

    $psamount = PayslipTitle::find($id); 
    $generated_bill = PayslipBill::wherePayslip_titles_id($id)->count('payslip_titles_id');
    $generated_bill2 = PayslipBill::wherePayslip_titles_id($id)->where('close_date','<',date('Y-m-d'))->count('payslip_titles_id');
    
    $fname='';
    $flag = 1;
    if ($generated_bill > 0) {       
      $flag = 0;
    }
   if($generated_bill2 > 1) {
      $flag = 1;
    }
    if($flag == 0) {
      $error_message = 'This bill has been already generated.';
      return Redirect::route('studentfee.payslipgenerate.index')
            ->withError_message($error_message);
    }

    if ($psamount->department_id == 0) {
      $department_ids = Department::orderBy('id')->lists('id');
    }
    else
    {
      $department_ids = [$psamount->department_id];
    }
    if ($psamount->section_id == 0) {
      $section_ids = Section::orderBy('id')->lists('id');
    }
    else
    {
      $section_ids = [$psamount->department_id];
    }
    if ($psamount->shift_id == 0) {
      $shift_ids = Shift::orderBy('id')->lists('id');
    }
    else
    {
      $shift_ids = [$psamount->department_id];
    }

    $studentall = AcademicInfo::whereAcademic_year($psamount->academic_year)->whereClasse_id($psamount->classe_id)->whereIn('department_id', $department_ids)->whereIn('shift_id', $shift_ids)->whereIn('section_id', $section_ids)->get();

    // School Database Short Code For Insert To API 
    $school_code = 'test';
    $school = School::whereId(Session::get('school_id'))->first();
    if ($school->database == 'easysch2_rglhs') {
      $school_code = 'glscl';
    }
    elseif ($school->database == 'easysch2_mainam') {
      $school_code = 'mmscl';
    }
    elseif ($school->database == 'easysch2_helenabad2') {
      $school_code = 'hbscl';
    }
    elseif ($school->database == 'easysch2_skhscl') {
      $school_code = 'ssc';
    }

    foreach ($studentall as $value) :
     
      $generate_bill = new PayslipBill;
      $generate_bill->academic_year = $psamount->academic_year;
      $generate_bill->payslip_titles_id = $id;
      $generate_bill->payslip_name = $psamount->payslip_name;
      $generate_bill->classe_id = $psamount->classe_id;
      $generate_bill->department_id = $value->department_id;
      $generate_bill->section_id = $value->section_id;
      $generate_bill->shift_id = $value->shift_id;
      $generate_bill->subject_id = 0;
      $generate_bill->total_amount = $psamount->total_amount;
      $generate_bill->start_date = $psamount->start_date;
      $generate_bill->close_date = $psamount->close_date;
      $generate_bill->student_id = $value->student_id;
      $generate_bill->status = 'pending';
      $generate_bill->scl_code = $school_code;
      $generate_bill->payment_date = date('y-m-d');
      $generate_bill->fee_type = $psamount->fee_type;
      $generate_bill->from_month = $psamount->from_month;
      $generate_bill->to_month = $psamount->from_month;
      $generate_bill->save();

    endforeach;

    // Inser Data For API
    foreach ($studentall as $value) :

      $generate_bill = new PayslipBill;
      $generate_bill->name = $value->student->name;
      $generate_bill->admission_name = 'Admission Name';
      $generate_bill->roll = $value->student_id;
      $generate_bill->auto_id = 'auto id';
      $generate_bill->refference_id = 'refference id';
      $generate_bill->pro_group = $value->department->name;
      $generate_bill->admission_session =  $psamount->academic_year;
      $generate_bill->slip_name = $psamount->payslip_name;
      $generate_bill->slip_type = 'slip type';
      $generate_bill->total_amount = $psamount->total_amount;
      $generate_bill->trx_id = 0;
      $generate_bill->registration_no = 'registration no';
      $generate_bill->remarks = 'remarks';
      $generate_bill->date_start = $psamount->start_date;
      $generate_bill->date_end = $psamount->close_date;
      $generate_bill->institute_code = $school_code;
      $generate_bill->status = 'pending';
      $generate_bill->update_date = date('y-m-d');      
      
     $father_name = 'none';
      try {
        $fname = $value->student->guardian->father_name;
      }
      catch(Exception $ex)
      {
      
      }

      if ($fname != '') {
      $father_name = $fname;
      }

      // Passing Variable to URL
      $student_name = $value->student->name;
      $admission_name = 'student fee';
      $roll = $value->student_id;
      $auto_id = 'none';
      $refference_id = 'none';
      $pro_group = $value->department->name;
      $admission_session = $psamount->academic_year;
      $slip_name = $psamount->payslip_name;
      $slip_type = $id;
      $total_amount = $psamount->total_amount;
      $trx_id = 'none';
      $registration_no = 'none';
      $remarks = 'none';
      $date_start = $psamount->start_date;
      $date_end = $psamount->close_date;
      $institute_code = $school_code;
      $status = 'pending';
      $update_date  = date('y-m-d');

      $curl_url = "http://rajbilling.com/schoolapi/public/api/insertpayment/$student_name/$father_name/$admission_name/$roll/$auto_id/$refference_id/$pro_group/$admission_session/$slip_name/$slip_type/$total_amount/$trx_id/$registration_no/$remarks/$date_start/$date_end/$institute_code/$status/$update_date";
      
      $curl_url = str_replace(" ",'%20',$curl_url);
      $response = Curl::to($curl_url)->get();
 
    endforeach;

    $message = 'You have successfully generate payslip bill';
    return Redirect::route('studentfee.payslipgenerate.index')
            ->withMessage($message);
  }


  public function paySlip() {

    $title = 'Easy SchoolMate - Payslip Download Form';
    $breadcrumb = 'studentfee.payslipgenerate.index:Index|Payslip Download';

    // Academic Year dropdown list
    $academic_years_list = [];
    $academic_years_list[''] = 'Select academic year';
    $current_year = date('Y');
    $initial_year = $current_year - 1;
    $final_year = $current_year + 1;

    foreach(range($initial_year, $final_year) as $index) :
      $academic_years_list[$index] = $index;
    endforeach; 

    $class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');
    $department_lists = ['' => 'Select department'];
    $section_lists = ['' => 'Select section'];
    // $shift_lists = ['' => 'Select shift'];
    $shift_lists = ['' => 'Select shift'] + Shift::orderBy('id')->lists('name', 'id');
  
    return View::make('studentfee.payslipGenerate.payslip')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withAcademic_years_list($academic_years_list)
          ->withClass_lists($class_lists)
          ->withDepartment_lists($department_lists)
          ->withSection_lists($section_lists)
          ->withShift_lists($shift_lists);
  }


  public function payslipCreate() {

    if(isset($_POST['classe_id'])) :
      $data = Input::all();
    endif;
    $academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));
    $classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));    
    $department_id = Esm::filterInput('department_id', Input::get('department_id'));
    $section_id = Esm::filterInput('section_id', Input::get('section_id'));
    $shift_id = Esm::filterInput('shift_id', Input::get('shift_id'));
    $roll = Esm::filterInput('roll', Input::get('roll'));
    $start_date = Esm::filterInput('start_date', Input::get('start_date'));
    $end_date = Esm::filterInput('end_date', Input::get('end_date'));

    $academic_infos = AcademicInfo::whereAcademic_year($academic_year)
                  ->whereClasse_id($classe_id)
                  ->whereDepartment_id($department_id)
                  ->whereSection_id($section_id)
                  ->whereShift_id($shift_id)
                  ->whereRoll($roll)
                  ->get();

    if((Session::get('academic_year') == '') || (Session::get('classe_id') == '') || (Session::get('department_id') == '') || (Session::get('section_id') == '') || (Session::get('shift_id') == '') || (Session::get('roll') == '') || (Session::get('start_date') == '')) :
    endif;

    $paybills = PayslipBill::where('payslip_bills.academic_year','=',$academic_year)
              ->select('payslip_bills.*','payslip_titles.payslip_name')
              ->join('payslip_titles','payslip_bills.payslip_titles_id','=','payslip_titles.id')
              ->whereStudent_id($academic_infos[0]->student_id)
              ->where('payment_date','>=',$start_date)
              ->where('payment_date','<=',$end_date)
              ->whereStatus('Paid')
              ->get();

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
    if ($paybills[0]->from_month == $paybills[0]->to_month) {
      $paymonth = $formonth_lists[$paybills[0]->from_month]." ".date('Y');
    }
    else {
      $formmonth = $formonth_lists[$paybills[0]->from_month];
      $tomonth = $formonth_lists[$paybills[0]->to_month];
      $paymonth = $formmonth."".' to '.$tomonth." ".date('Y');
    }

    $paymenttypes = PaymentType::all();

    $title = 'Easy SchoolMate - Payslip Download';
    $breadcrumb = 'studentfee.payslipgenerate.index:Index|Payslip Download';

    return View::make('studentfee.payslipGenerate.createPayslip')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withAcademic_year($academic_year)
          ->withClasse_id($classe_id)
          ->withDepartment_id($department_id)
          ->withSection_id($section_id)
          ->withShift_id($shift_id) 
          ->withAcademic_infos($academic_infos)
          ->withPaymenttypes($paymenttypes)
          ->withPaybills($paybills)
          ->withPaymonth($paymonth);
  }


  public function getDownload($id) {

    $id = Input::get('student_id');
    $academic_info = AcademicInfo::whereStudent_id($id)->first();
    $start_date = Esm::filterInput('start_date', Input::get('start_date'));
    $end_date = Esm::filterInput('end_date', Input::get('end_date'));

    $showreports = PayslipBill::where('payslip_bills.academic_year','=',$academic_info->academic_year)
                ->select('payslip_bills.*','payslip_titles.payslip_name')
                ->join('payslip_titles','payslip_bills.payslip_titles_id','=','payslip_titles.id')
                ->whereStudent_id($academic_info->student_id)
                ->where('payment_date','>=',$start_date)
                ->where('payment_date','<=',$end_date)
                ->whereStatus('Paid')
                ->get();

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
    if ($showreports[0]->from_month == $showreports[0]->to_month) {
      $paymonth = $formonth_lists[$showreports[0]->from_month]." ".date('Y');
    }
    else {
      $formmonth = $formonth_lists[$showreports[0]->from_month];
      $tomonth = $formonth_lists[$showreports[0]->to_month];
      $paymonth = $formmonth."".' to '.$tomonth." ".date('Y');
    }

    $totalpaid = PayslipBill::whereStudent_id($id)->whereAcademic_year($academic_info->academic_year) ->where('payment_date','>=',$start_date)->where('payment_date','<=',$end_date)->whereStatus('Paid')->sum('total_amount');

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
    		$mpdf->WriteHTML(View::make('studentfee.payslipGenerate.payslipDownload')->withAcademic_info($academic_info)->withShowreports($showreports)->withPaymonth($paymonth)->withTotalpaid($totalpaid)->withSchool($school)->withLogo_path($logo_path));
    $mpdf->Output('statement.pdf', 'I');
  }


  public function getFilterload($classe_id) {

    $departments = Department::join('classe_department', 'classe_department.department_id', '=', 'departments.id')
                ->where(function($query) use ($classe_id) {

                  if(isset($classe_id) && $classe_id != '') :
                    $query->whereClasse_id($classe_id);
                  endif;  

                })->select('departments.*')->orderBy('id')->lists('name', 'id');

    $exams = Exam::join('classe_exam', 'classe_exam.exam_id', '=', 'exams.id')
                ->where(function($query) use ($classe_id) {

                  if(isset($classe_id) && $classe_id != '') :
                    $query->whereClasse_id($classe_id);
                  endif;  

                })->select('exams.*')->orderBy('id')->lists('name', 'id');  

    return Response::json(['success' => true, 'departments' => $departments, 'exams' => $exams]);

  }


  public function getFilterloadB($classe_id, $department_id) {

    $subjects = Subject::join('classe_subject', 'classe_subject.subject_id', '=', 'subjects.id')
                ->where(function($query) use ($classe_id, $department_id) {

                  if(isset($classe_id) && $classe_id != '') :
                    $query->whereClasse_id($classe_id);
                  endif;  

                  if(isset($department_id) && $department_id != '') :
                    $query->whereDepartment_id($department_id);
                  endif;                    

                })->select('subjects.*')->orderBy('id')->lists('name', 'id');

    $sections = Section::join('classe_section', 'classe_section.section_id', '=', 'sections.id')
                ->where(function($query) use ($classe_id, $department_id) {

                  if(isset($classe_id) && $classe_id != '') :
                    $query->whereClasse_id($classe_id);
                  endif;  

                  if(isset($department_id) && $department_id != '') :
                    $query->whereDepartment_id($department_id);
                  endif;                      

                })->select('sections.*')->orderBy('id')->lists('name', 'id');

    return Response::json(['success' => true, 'sections' => $sections, 'subjects' => $subjects]);

  }

}