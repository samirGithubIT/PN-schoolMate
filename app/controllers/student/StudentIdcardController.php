<?php

class StudentIdcardController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.student.idcard');
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}



	public function index() {

		$title = 'Easy SchoolMate - ID Card';
		$breadcrumb = 'student.idcard.index:ID Card|Dashboard';
		$classes = Classe::orderBy('id')->get();

		//Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');	
		$current_year = date('Y');

		return View::make('student.idcard.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes)
					->withYear_lists($year_lists)
					->withCurrent_year($current_year);

	}	



	public function studentlist() {

		if(isset($_POST['academic_year'])) :
			$data = Input::all();
			$validation = AcademicInfo::sectionPerValidate($data);

			if($validation->fails()) :
				$error_message = 'Something went wrong! Please try again';
				return Redirect::back()->withError_message($error_message);			
			endif;
		endif;		

		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));
		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$department_id = Esm::filterInput('department_id', Input::get('department_id'));
		$section_id = Esm::filterInput('section_id', Input::get('section_id'));

		$academic_infos = AcademicInfo::whereAcademic_year($academic_year)
									  ->whereClasse_id($classe_id)
									  ->whereDepartment_id($department_id)
									  ->whereSection_id($section_id)
									  ->get();

		if($academic_infos->count() == 0) :
			$error_message = 'There is no student to download ID card';
			return Redirect::back()->withError_message($error_message);
		endif;		

		$title = 'Easy SchoolMate - ID Card - Students List';
		$breadcrumb = 'student.idcard.index:ID Card|Students List';									

		return View::make('student.idcard.studentlist')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id)
					->withAcademic_infos($academic_infos);		

	}



	public function postSearch() {

		$academic_year = Input::get('academic_year');

		if($academic_year == '') :
			$error_message = 'Academic year is required';
			return Redirect::back()->withError_message($error_message);
		endif;	

		if(!ctype_digit($academic_year)) :
			$error_message = 'Invalid academic year';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$db_year_lists = AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');		
		
		if(!in_array($academic_year, $db_year_lists)) :
			$error_message = 'Invalid academic year';
			return Redirect::back()->withError_message($error_message);
		endif;	

		return Redirect::route('student.idcard.getsearch', $academic_year);

	}	



	public function getSearch($academic_year) {

		if($academic_year == '') :
			$error_message = 'Academic year is required';
			return Redirect::route('student.idcard.index')->withError_message($error_message);
		endif;	

		if(!ctype_digit($academic_year)) :
			$error_message = 'Invalid academic year';
			return Redirect::route('student.idcard.index')->withError_message($error_message);
		endif;	

		$db_year_lists = AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');		
		
		if(!in_array($academic_year, $db_year_lists)) :
			$error_message = 'Invalid academic year';
			return Redirect::route('student.idcard.index')->withError_message($error_message);
		endif;			

		$title = 'Easy SchoolMate - ID Card';
		$breadcrumb = 'student.idcard.index:ID Card|Dashboard';
		$classes = Classe::orderBy('id')->get();

		//Search Form List
		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');	
		$current_year = $academic_year;

		return View::make('student.idcard.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes)
					->withYear_lists($year_lists)
					->withCurrent_year($current_year);

	}	


	public function front(){
		$data = Input::all();
		$validation = AcademicInfo::sectionPerValidate($data);

		if($validation->fails()) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$academic_year = Input::get('academic_year');
		$classe_id = Input::get('classe_id');
		$department_id = Input::get('department_id');
		$section_id = Input::get('section_id');

		$academic_infos = AcademicInfo::whereAcademic_year($academic_year)
									  ->whereClasse_id($classe_id)
									  ->whereDepartment_id($department_id)
									  ->whereSection_id($section_id)
									  ->get();

		if($academic_infos->count() == 0) :
			$error_message = 'There is no student to download ID card';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$total_student = $academic_infos->count();

		$school = School::whereId(Session::get('school_id'))->first();

		$logo_path = ltrim($school->logo, '/');
		$school_logo = "<img src='" . $logo_path . "' class='logo'/>";	
		
		$school_signature = '';
		if(isset($school->signature) && $school->signature!= '') :
			$signature_path = ltrim($school->signature, '/');
			$school_signature = "<img src='" . $signature_path . "' class='signature'/>";		
		endif;

			$templateActive = IdTemplate::whereStatus(1)->first();
			$path = public_path().$templateActive->template_url;

			include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
			$mpdf = new mPDF('utf-8', array(54, 85.6),9);
			$mpdf->SetTitle('Student ID Card');
			
			foreach($academic_infos as $academic_info){

				$mpdf->AddPage();
				$mpdf->SetImportUse();
				$pagecount = $mpdf->SetSourceFile($path);
				$tplIdx = $mpdf->ImportPage($pagecount);
				$mpdf->UseTemplate($tplIdx);
				//$mpdf->SetProtection(array('print','print-highres'));
				$mpdf->SetProtection(
                    array('print', 'print-highres'),    // Permissions
                    '',
                    ''
                );
				$mpdf->ignore_invalid_utf8 = true;
				$mpdf->allow_charset_conversion=true;  // Set by default to TRUE
				$mpdf->charset_in = 'UTF-8';
			
				
				//$mpdf->SetTextColor(255, 0, 0);
				$mpdf->SetFont('Arial');
				
                $mpdf->SetFontSize(7.5);
				
				
				
				
				
				$barcodeData=$academic_info->classe_id.' '.$academic_info->roll.' '.'21';
				
			
				
				$student_name_en='<div style="text-align:center;font-size:10px;font-family:Arial; font-weight:bold">'.$academic_info->student->name.'</div>';
				

				$guardian=Guardian::where('student_id',$academic_info->student_id)->first();
				$studentPhoto=Photo::where('student_id',$academic_info->student_id)->first();
				
				
				
            	//$mpdf->WriteText(18, 48.8,date_format(date_create($academic_info->student->date_of_birth),'j F, Y')); //dob
				
				$mpdf->WriteFixedPosHTML($student_name_en,5,32.6,100,10,'auto'); 
				
				



                $mpdf->SetFont('Arial'); // Bold FreeSerif
                $mpdf->SetFontSize(7.5);
				
				$mpdf->WriteText(18, 42.8, str_pad($academic_info->student->id, 4, "0", STR_PAD_LEFT)); //name
				$mpdf->WriteText(18, 68.2, $academic_info->student->medicalinfo->blood_group); //name
				$mpdf->WriteText(18, 49.3, $guardian->father_name); //name
				$mpdf->WriteText(18, 55.8, $guardian->mother_name); //father
				$mpdf->WriteText(18, 62, $guardian->guardian_mobile); //name
				
				
				if(isset($studentPhoto->photo)){
					$photo='<img style="border-radius:50% !important; display:block; width:240px; height:300px; border: 2px solid #73479c" src="'.public_path().$studentPhoto->photo.'">';
							$mpdf->WriteFixedPosHTML($photo,19.1,12,16,20,'hidden');
						}
				//$mpdf->Image("barcode.php?code={$barcodeData}", 5, 75, 30, 5, 'jpg', '', true, false);

				
			}

			$mpdf->Output('idcard.pdf', 'I');



	}



}