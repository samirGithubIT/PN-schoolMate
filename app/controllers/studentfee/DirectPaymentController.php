<?php

class DirectPaymentController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.studentfee.directpayment');
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);
	}


	public function index() {

    $title = 'Easy SchoolMate - Direct Payment';
    $breadcrumb = 'studentfee.directpayment.index:Index|Direct Payment';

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
	
		return View::make('studentfee.directPayment.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_years_list($academic_years_list)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
          ->withFeetype_lists($feetype_lists)
          ->withFormonth_lists($formonth_lists)
          ->withTomonth_lists($tomonth_lists)
					->withShift_lists($shift_lists);
  }


	public function create() {
		
		if(isset($_POST['classe_id'])) :
      $data = Input::all();
    endif;

    $academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));

    $classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
    $class_name = Classe::whereId($classe_id)->pluck('name');

    $roll = Esm::filterInput('roll', Input::get('roll'));
	  $start_date = Esm::filterInput('start_date', Input::get('start_date'));

    $department_id = Esm::filterInput('department_id', Input::get('department_id'));
    $department_name = Department::whereId($department_id)->pluck('name');

    $section_id = Esm::filterInput('section_id', Input::get('section_id'));
    $section_name = Section::whereId($section_id)->pluck('name');

    $shift_id = Esm::filterInput('shift_id', Input::get('shift_id'));
    $shift_name = Exam::whereId($shift_id)->pluck('name');

    $feetype_lists = Esm::filterInput('fee_type', Input::get('fee_type'));
    $formonth_lists = Esm::filterInput('from_month', Input::get('from_month'));
    $tomonth_lists = Esm::filterInput('to_month', Input::get('to_month'));

 	$academic_infos = AcademicInfo::whereAcademic_year($academic_year)
								  ->whereClasse_id($classe_id)
								  ->whereDepartment_id($department_id)
								  ->whereSection_id($section_id)
								  ->whereShift_id($shift_id)
								  ->whereRoll($roll)
								  ->get();
    if(count($academic_infos) < 1)
    {
        $error_message = 'No Student Found!';
         return Redirect::back()->withError_message($error_message);
    }
    
    if((Session::get('academic_year') == '') || (Session::get('classe_id') == '') || (Session::get('department_id') == '') || (Session::get('section_id') == '') || (Session::get('feetype_lists') == '') || (Session::get('formonth_lists') == '') || (Session::get('tomonth_lists') == '') || (Session::get('shift_id') == '') || (Session::get('roll') == '')) :
    endif;  

		try	{
		  $paybills = PayslipBill::whereAcademic_year($academic_year)
 								->select('payment_types.id as id','payslip_bills.payslip_name as title' , 'payslip_bills.total_amount as total_amount')
 								->join('payment_types','payslip_bills.payslip_name','=','payment_types.title')
							  ->whereClasse_id($classe_id)
							  ->whereDepartment_id($department_id)
							  ->whereSection_id($section_id)
							  ->whereShift_id($shift_id)
							  ->whereStudent_id($academic_infos[0]->student_id)
							  ->wherePayment_date($start_date)
							  ->get();
		}
		catch (Exception $e) {
			
		}

    $paymenttypes = PaymentType::all();

    $title = 'Easy SchoolMate - Input Direct Payment Amount';
    $breadcrumb = 'studentfee.directpayment.index:Index|Input Direct Payment Amount'; 

    return View::make('studentfee.directPayment.create')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withAcademic_year($academic_year)
          ->withClasse_id($classe_id)
          ->withDepartment_id($department_id)
          ->withSection_id($section_id)
          ->withShift_id($shift_id)	
          ->withAcademic_infos($academic_infos)
          ->withPaymenttypes($paymenttypes)
          ->withPaybills($paybills);
	}


	public function store() {

		$data = Input::all();

    $academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));

    $classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
    $class_name = Classe::whereId($classe_id)->pluck('name');

    $roll = Esm::filterInput('roll', Input::get('roll'));
    $start_date = Esm::filterInput('start_date', Input::get('start_date'));

    $department_id = Esm::filterInput('department_id', Input::get('department_id'));
    $department_name = Department::whereId($department_id)->pluck('name');

    $section_id = Esm::filterInput('section_id', Input::get('section_id'));
    $section_name = Section::whereId($section_id)->pluck('name');

    $shift_id = Esm::filterInput('shift_id', Input::get('shift_id'));
    $shift_name = Shift::whereId($shift_id)->pluck('name');

    $feetype_lists = Esm::filterInput('fee_type', Input::get('fee_type'));
    $formonth_lists = Esm::filterInput('from_month', Input::get('from_month'));
    $tomonth_lists = Esm::filterInput('to_month', Input::get('to_month'));

    if((Session::get('academic_year') == '') || (Session::get('classe_id') == '') || (Session::get('department_id') == '') || (Session::get('section_id') == '') || (Session::get('shift_id') == '') || (Session::get('roll') == '')) :
    endif;

    $academic_infos = AcademicInfo::whereAcademic_year($academic_year)
								  ->whereClasse_id($classe_id)
								  ->whereDepartment_id($department_id)
								  ->whereSection_id($section_id)
								  ->whereShift_id($shift_id)
								  ->whereRoll($roll)
								  ->first();

		try {
	   	$paybills = PayslipBill::whereAcademic_year($academic_year)
									  ->whereClasse_id($classe_id)
									  ->whereDepartment_id($department_id)
									  ->whereSection_id($section_id)
									  ->whereShift_id($shift_id)
									  ->whereStudent_id($academic_infos->student_id)
									  ->wherePayment_date($start_date)
									  ->get();

			if(count($paybills) > 0) {
		    foreach ($paybills as  $paybill) {
	    		$deletePayslipBill = PayslipBill::whereId($paybill->id)->delete();
		    }
			}
		}
		catch (Exception $e)	{

		}

    $paymenttypes = PaymentType::all();

    $school_code = '';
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

    foreach ($paymenttypes as $key => $paymenttype) {

      $amount = Input::get('total_amount'.'-'.$paymenttype->id);
      $status = 'Pending';
      if(!empty($amount ))
      {
 				$status='Paid';
      }
     	$generate_bill = new PayslipBill;
	    $generate_bill->academic_year = $academic_year;
	    $generate_bill->payslip_titles_id = 
	    $generate_bill->payslip_name = $paymenttype->title;
	    $generate_bill->classe_id = $classe_id;
	    $generate_bill->department_id = $department_id;
	    $generate_bill->section_id = $section_id;
	    $generate_bill->shift_id = $shift_id;
	    $generate_bill->total_amount = $amount;
	    $generate_bill->student_id = $academic_infos->student_id;
	    $generate_bill->status =  $status;
	    $generate_bill->start_date = $start_date;
      $generate_bill->close_date = $start_date;
      $generate_bill->scl_code = $school_code;   
	    $generate_bill->payment_date = $start_date;
      $generate_bill->from_month = $formonth_lists;
      $generate_bill->to_month = $tomonth_lists;
	    $generate_bill->save();
    }

   	$paybills = PayslipBill::whereAcademic_year($academic_year)
									  ->whereClasse_id($classe_id)
									  ->whereDepartment_id($department_id)
									  ->whereSection_id($section_id)
									  ->whereShift_id($shift_id)
									  ->whereStudent_id($academic_infos->student_id)
									  ->get();

		$title = 'Easy SchoolMate - Download Payslip';
    $breadcrumb = 'studentfee.directpayment.index:Index|Download Payslip';
		return View::make('studentfee.directPayment.payslipDownload')
					->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withAcademic_year($academic_year)
          ->withClasse_id($classe_id)
          ->withDepartment_id($department_id)
          ->withSection_id($section_id)
          ->withShift_id($shift_id)	
          ->withAcademic_infos($academic_infos)
          ->withPaymenttypes($paymenttypes)
          ->withPaybills($paybills);
	}


	public function stDownload($id,$acyear,$date) {

 		$academic_info = AcademicInfo::whereStudent_id($id)->whereAcademic_year($acyear)->first();
 		$start_date = Esm::filterInput('start_date', Input::get('start_date'));

		$showreports = PayslipBill::whereStudent_id($academic_info->student_id)->whereAcademic_year($academic_info->academic_year)->whereStatus('Paid')->wherePayment_date($start_date)->get();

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
    
        $totalpaid = PayslipBill::whereStudent_id($id)->whereAcademic_year($academic_info->academic_year)->wherePayment_date($start_date)->whereStatus('Paid')->sum('total_amount');
    
        $school = School::whereId(Session::get('school_id'))->first();
    
        $logo_path = ltrim($school->logo, '/');
        $school_logo = "<img src='" . $logo_path . "' class='logo'/>";
        $logo_path = explode('/', $logo_path);
    
        include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
       	$mpdf = new mPDF();
       	$mpdf->allow_charset_conversion = true;
        $mpdf->charset_in = 'UTF-8';
        $mpdf->AddPage('L');
        $mpdf->WriteHTML(View::make('studentfee.directPayment.stDownloadall')->withAcademic_info($academic_info)->withShowreports($showreports)->withTotalpaid($totalpaid)->withDepartment_name($department_name)->withSchool($school)->withLogo_path($logo_path)->withPaymonth($paymonth));
       	$mpdf->Output('payslip.pdf', 'I');
	}


	public function show($id) {

	}


	public function edit($id) {

		# Code.....
	}


	public function update($id) {

		# Code.....
	}



	public function destroy($id) {

		# Code.....
	}


	public function getFilterload($classe_id) {

    $departments = Department::join('classe_department', 'classe_department.department_id', '=', 'departments.id')
								->where(function($query) use ($classe_id) {

									if(isset($classe_id) && $classe_id != '') :
										$query->whereClasse_id($classe_id);
									endif;

								})->select('departments.*')->orderBy('id')->lists('name', 'id');

    return Response::json(['success' => true, 'departments' => $departments]);

	}	


	public function getFilterloadA($classe_id, $department_id) {

    $sections = Section::join('classe_section', 'classe_section.section_id', '=', 'sections.id')
						->where(function($query) use ($classe_id, $department_id) {

							if(isset($classe_id) && $classe_id != '') :
								$query->whereClasse_id($classe_id);
							endif;	

							if(isset($department_id) && $department_id != '') :
								$query->whereDepartment_id($department_id);
							endif;											

		})->select('sections.*')->orderBy('id')->lists('name', 'id');

    $shifts = Shift::join('classe_shift', 'classe_shift.shift_id', '=', 'shifts.id')
					->where(function($query) use ($classe_id, $department_id) {

						if(isset($classe_id) && $classe_id != '') :
							$query->whereClasse_id($classe_id);
						endif;	

						if(isset($department_id) && $department_id != '') :
							$query->whereDepartment_id($department_id);
						endif;											

		})->select('shifts.*')->orderBy('id')->lists('name', 'id');

		$has_optional_subject = Classe::whereId($classe_id)->pluck('has_optional_subject');

		if($has_optional_subject == 1) :

	    $subjects = Subject::join('classe_subject', 'classe_subject.subject_id', '=', 'subjects.id')
									->where(function($query) use ($classe_id, $department_id) {

										if(isset($classe_id) && $classe_id != '') :
											$query->whereClasse_id($classe_id);
										endif;

										if(isset($department_id) && $department_id != '') :
											$query->whereDepartment_id($department_id);
										endif;

			})->whereOptional(1)->select('subjects.*')->orderBy('id')->lists('name', 'id');

		endif;			

		if($has_optional_subject == 0) :
			$subjects = NULL;
		endif;											

		return Response::json(['success' => true, 'sections' => $sections, 'shifts' => $shifts, 'subjects' => $subjects]);

	}		


	public function getFilterloadB($academicinfo_id,$classe_id) {

    $departments = Department::join('classe_department', 'classe_department.department_id', '=', 'departments.id')
								->where(function($query) use ($classe_id) {

									if(isset($classe_id) && $classe_id != '') :
										$query->whereClasse_id($classe_id);
									endif;

		})->select('departments.*')->orderBy('id')->lists('name', 'id');

    return Response::json(['success' => true, 'departments' => $departments]);
	}	


	public function getFilterloadC($academicinfo_id,$classe_id,$department_id) {

		$has_optional_subject = Classe::whereId($classe_id)->pluck('has_optional_subject');

		if($has_optional_subject == 1) :

	    $subjects = Subject::join('classe_subject', 'classe_subject.subject_id', '=', 'subjects.id')
									->where(function($query) use ($classe_id, $department_id) {

										if(isset($classe_id) && $classe_id != '') :
											$query->whereClasse_id($classe_id);
										endif;	

										if(isset($department_id) && $department_id != '') :
											$query->whereDepartment_id($department_id);
										endif;										

			})->whereOptional(1)->select('subjects.*')->orderBy('id')->lists('name', 'id');

		endif;			

		if($has_optional_subject == 0) :
			$subjects = NULL;
		endif;		

    $sections = Section::join('classe_section', 'classe_section.section_id', '=', 'sections.id')
								->where(function($query) use ($classe_id, $department_id) {

									if(isset($classe_id) && $classe_id != '') :
										$query->whereClasse_id($classe_id);
									endif;	

									if(isset($department_id) && $department_id != '') :
										$query->whereDepartment_id($department_id);
									endif;											

								})->select('sections.*')->orderBy('id')->lists('name', 'id');

    $shifts = Shift::join('classe_shift', 'classe_shift.shift_id', '=', 'shifts.id')
								->where(function($query) use ($classe_id, $department_id) {

									if(isset($classe_id) && $classe_id != '') :
										$query->whereClasse_id($classe_id);
									endif;	

									if(isset($department_id) && $department_id != '') :
										$query->whereDepartment_id($department_id);
									endif;											

								})->select('shifts.*')->orderBy('id')->lists('name', 'id');								

	  return Response::json(['success' => true, 'sections' => $sections, 'shifts' => $shifts, 'subjects' => $subjects]);

	}	


}

?>