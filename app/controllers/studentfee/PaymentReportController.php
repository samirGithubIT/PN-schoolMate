<?php

class PaymentReportController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.studentfee.payslipgenerate');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
	}


	public function index() {

		$title = 'Easy SchoolMate - Student Payment Report';
		$breadcrumb = 'studentfee.paymentreport.index:Payment Report|Dashboard';
		$academic_infos = AcademicInfo::orderBy('id', 'desc')->paginate(Esm::paginate());

		//Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');
		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name', 'id');
		$section_lists = ['' => 'Select section'] + Section::orderBy('id')->lists('name', 'id');
		$shift_lists = ['' => 'Select shift'] + Shift::orderBy('id')->lists('name', 'id');		

		return View::make('studentfee.payslipGenerate.paymentReport')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_infos($academic_infos)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withShift_lists($shift_lists)
					->withYear_lists($year_lists);

	}


	public function show($id) {

		$title = 'Easy SchoolMate - Student Payment Report';
    $breadcrumb = 'studentfee.paymentreport.index:Payment Report|Show';

    $academic_info = AcademicInfo::whereId($id)->first();
    $not_generatbill = PayslipFee::whereStudent_id($academic_info->student_id)->whereAcademic_year($academic_info->academic_year)->count('student_id');

    if ($not_generatbill == 0) {
      $error_message = 'This bill has not been generate yet. So please generate the bill first.';
      return Redirect::route('studentfee.paymentreport.index')
            ->withError_message($error_message);
    }
    
    $showreports = PayslipFee::whereStudent_id($academic_info->student_id)
								->select('payslip_fees.*','payslip_titles.payslip_name')
								->join('payslip_titles','payslip_fees.payslip_titles_id','=','payslip_titles.id')->where('payslip_fees.academic_year','=',$academic_info->academic_year)->orderBy('payslip_fees.payslip_titles_id')
								->get();

    $totalpayment = PayslipFee::whereStudent_id($academic_info->student_id)->whereAcademic_year($academic_info->academic_year)->sum('amount');

    return View::make('studentfee.payslipGenerate.showReport')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withAcademic_info($academic_info)
          ->withShowreports($showreports)
          ->withTotalpayment($totalpayment);
	}


	public function showAll($id) {

		$title = 'Easy SchoolMate - Student Payment Report All';
    $breadcrumb = 'studentfee.paymentreport.index:Payment Report|Show All Report';

    $academic_info = AcademicInfo::whereId($id)->first(); 
    $not_generatbill = PayslipBill::whereStudent_id($academic_info->student_id)->whereAcademic_year($academic_info->academic_year)->count('student_id');

    if ($not_generatbill == 0) {
      $error_message = 'This bill has not been generate yet. So please generate the bill first.';
      return Redirect::route('studentfee.paymentreport.index')
            ->withError_message($error_message);
    }
    
    $showreports = PayslipBill::whereStudent_id($academic_info->student_id)->whereAcademic_year($academic_info->academic_year)->get();
    $totalpaid = PayslipBill::whereStudent_id($academic_info->student_id)->whereAcademic_year($academic_info->academic_year)->whereStatus('Paid')->sum('total_amount');
    $totaldue = PayslipBill::whereStudent_id($academic_info->student_id)->whereAcademic_year($academic_info->academic_year)->whereStatus('pending')->sum('total_amount');

    return View::make('studentfee.payslipGenerate.showReportAll')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withAcademic_info($academic_info)
          ->withShowreports($showreports)
          ->withTotaldue($totaldue)
          ->withTotalpaid($totalpaid);
	}
	

	public function statementDownload($id) {
 
		$academic_info = AcademicInfo::whereStudent_id($id)->first();
    // $showreports = PayslipFee::whereStudent_id($id)->whereAcademic_year($academic_info->academic_year)->get();
    $showreports = PayslipFee::whereStudent_id($academic_info->student_id)
								->select('payslip_fees.*','payslip_titles.payslip_name')
								->join('payslip_titles','payslip_fees.payslip_titles_id','=','payslip_titles.id')->where('payslip_fees.academic_year','=',$academic_info->academic_year)->orderBy('payslip_fees.payslip_titles_id')->get();
    $totalpayment = PayslipFee::whereStudent_id($id)->whereAcademic_year($academic_info->academic_year)->sum('amount');
    $school = School::whereId(Session::get('school_id'))->first();

    include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
   	$mpdf = new mPDF();
   	$mpdf->allow_charset_conversion = true;
    $mpdf->charset_in = 'UTF-8';
    $mpdf->WriteHTML(View::make('studentfee.payslipGenerate.statementDownload')->withAcademic_info($academic_info)->withShowreports($showreports)->withTotalpayment($totalpayment)->withSchool($school));
   	$mpdf->Output('statement.pdf', 'I');

	}


	public function statementDownloadAll($id) {
 
		$academic_info = AcademicInfo::whereStudent_id($id)->first();
    $showreports = PayslipBill::whereStudent_id($academic_info->student_id)->whereAcademic_year($academic_info->academic_year)->get();
    $totalpayment = PayslipFee::whereStudent_id($id)->whereAcademic_year($academic_info->academic_year)->sum('amount');
    $totalpaid = PayslipBill::whereStudent_id($id)->whereAcademic_year($academic_info->academic_year)->whereStatus('Paid')->sum('total_amount');
    $totaldue = PayslipBill::whereStudent_id($id)->whereAcademic_year($academic_info->academic_year)->whereStatus('pending')->sum('total_amount');
    $school = School::whereId(Session::get('school_id'))->first();

    include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
   	$mpdf = new mPDF();
   	$mpdf->allow_charset_conversion = true;
    $mpdf->charset_in = 'UTF-8';
    $mpdf->WriteHTML(View::make('studentfee.payslipGenerate.stDownloadall')->withAcademic_info($academic_info)->withShowreports($showreports)->withTotalpaid($totalpaid)->withTotaldue($totaldue)->withSchool($school));
   	$mpdf->Output('statement-all.pdf', 'I');

	}


	public function search() {

		$title = 'Easy SchoolMate - Student Payment Report';
		$breadcrumb = 'studentfee.paymentreport.index:Payment Report|Dashboard';

		//Search Admission
		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));
		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$department_id = Esm::filterInput('department_id', Input::get('department_id'));
		$section_id = Esm::filterInput('section_id', Input::get('section_id'));
		$shift_id = Esm::filterInput('shift_id', Input::get('shift_id'));
		$roll = Esm::filterInput('roll', Input::get('roll'));

		$academic_infos = Esm::searchAdmission($academic_year, $classe_id, $department_id, $section_id, $shift_id, $roll);

		//Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');
		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name', 'id');
		$section_lists = ['' => 'Select section'] + Section::orderBy('id')->lists('name', 'id');
		$shift_lists = ['' => 'Select shift'] + Shift::orderBy('id')->lists('name', 'id');

		return View::make('studentfee.payslipGenerate.searchReport')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_infos($academic_infos)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withShift_lists($shift_lists)
					->withYear_lists($year_lists)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id)
					->withShift_id($shift_id)
					->withRoll($roll);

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