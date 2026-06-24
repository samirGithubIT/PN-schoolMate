<?php

class PdfAdmitController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);

	}


	public function student() {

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

		$academic_info_ids = [];

		foreach($academic_infos as $academic_info) :			
			$field_name = 'academicinfo-' . $academic_info->id;
			if($academic_info->id == Input::get($field_name)) :
				$academic_info_ids[] = $academic_info->id;
			endif;
		endforeach;	

		if(count($academic_info_ids) == 0) :
			$error_message = 'You have not requested any student ID Card';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;			

		$total_student = count($academic_info_ids);

		$school = School::whereId(Session::get('school_id'))->first();

		$exam_id = Esm::filterInput('exam_id', Input::get('exam_id'));
		$exam = Exam::whereId($exam_id)->first();

		$school_code = 'default';
    if ($school->database == 'easysch2_brscl') :
      $school_code = 'brsc';
    endif;
    if ($school->database == 'easysch2_skhscl') :
      $school_code = 'ssc';
    endif;
    

		$logo_path = ltrim($school->logo, '/');
		$school_logo = "<img src='" . $logo_path . "' class='logo'/>";	
		
		$school_logo_brsc = "<img src='upload/logo/brsc.jpg' class='logo'/>";

		$school_signature = '';
		if(isset($school->signature) && $school->signature!= '') :
			$signature_path = ltrim($school->signature, '/');
			$school_signature = "<img src='" . $signature_path . "' class='signature'/>";		
		endif;

		$content = '';


		if ($school_code == 'default') {
			$student_count = 0;
		foreach($academic_info_ids as $academic_info_id) :
			$student_count++;

			$academic_info = AcademicInfo::whereId($academic_info_id)->first();

			//Default
			$photo_path = 'img/default-photo.png';
			$student_name = '';
			$mother_name = '';
			$father_name = '';
			$village = '';
			$post_office = '';
			$postal_code = '';
			$post = '';
			$thana = '';
			$district = '';
			$date_of_birth = '';
			$blood_group = '';
			$guardian_mobile = '';

			$student_name = Esm::filterFieldValue($academic_info->student->name);

			if(isset($academic_info->student->photo->photo)) :
				$photo_path = ltrim($academic_info->student->photo->photo, '/');	
			endif;

			if(isset($academic_info->student->guardian->mother_name)) :
				$mother_name = Esm::filterFieldValue($academic_info->student->guardian->mother_name);
			endif;	

			if(isset($academic_info->student->guardian->father_name)) :
				$father_name = Esm::filterFieldValue($academic_info->student->guardian->father_name);
			endif;	

			if(isset($academic_info->student->addressinfo->village)) :
				$village = Esm::filterFieldValue($academic_info->student->addressinfo->village);
			endif;	

			if(isset($academic_info->student->addressinfo->post_office)) :
				$post_office = $academic_info->student->addressinfo->post_office;
			endif;

			if(isset($academic_info->student->addressinfo->postal_code)) :
				$postal_code = $academic_info->student->addressinfo->postal_code;
			endif;	

			if($post_office != '' && $postal_code != '') :
				$post = $post_office . ' - ' . $postal_code;
			endif;	

			if($post_office == '') :
				$post = $postal_code;
			endif;	

			if($postal_code == '') :
				$post = $post_office;
			endif;	

			$post = Esm::filterFieldValue($post);			

			if(isset($academic_info->student->addressinfo->thana)) :
				$thana = Esm::filterFieldValue($academic_info->student->addressinfo->thana);
			endif;	

			if(isset($academic_info->student->addressinfo->district)) :
				$district = Esm::filterFieldValue($academic_info->student->addressinfo->district);
			endif;	

			if(isset($academic_info->student->date_of_birth)) :
				$date_of_birth = Esm::dateBD($academic_info->student->date_of_birth);
			endif;	

			if(isset($academic_info->student->medicalinfo->blood_group)) :
				$blood_group = Esm::filterFieldValue($academic_info->student->medicalinfo->blood_group);
			endif;	

			if(isset($academic_info->student->guardian->guardian_mobile)) :
				$guardian_mobile = Esm::filterFieldValue($academic_info->student->guardian->guardian_mobile);
			endif;

			$photo = "<img src='" . $photo_path . "' class='photo'/>";	
		
			$content .= "<div class='idcard-container'>
							<div class='idcard-front'>								
								<div class='front-header'>
									<div class='logo'>"
									. $school_logo .
									"</div>
									<div class='school'>
										
										<h3 class='title-type-a'>" . $school->name . "</h3>
									</div>
								</div>
								<div class='front-content'>
									<h3 class='title-type-b'>Admit Card</h3>

									<div class='sinfo'>
										<div class='info'>
											<div class='fieldname'>
												Name:
											</div>
											<div class='fieldvalue'>
											" . $student_name . "
											</div>
										</div> <!--End Of Student Name-->
										<div class='info'>
											<div class='fieldname'>
												Mother Name:
											</div>
											<div class='fieldvalue'>
											" . $mother_name . "
											</div>
										</div> <!--End Of Mother Name-->
										<div class='info'>
											<div class='fieldname'>
												Father Name:
											</div>
											<div class='fieldvalue'>
											" . $father_name . "
											</div>
										</div>	<!--End Of Father Name-->	
										<div class='info'>
											<div class='fieldname'>
												Class:
											</div>
											<div class='fieldvalue'>
											" . $academic_info->classe->name . "
											</div>
										</div> <!--End Of Class Name-->
										<div class='info'>
											<div class='fieldname'>
												Roll:
											</div>
											<div class='fieldvalue'>
											" . $academic_info->roll . "
											</div>
										</div> <!--End Of Roll Number-->
										<div class='info'>
											<div class='fieldname'>
												Section:
											</div>
											<div class='fieldvalue'>
											" . $academic_info->section->name . "
											</div>
										</div> <!--End Of Section Name-->
										<div class='info'>
											<div class='fieldname'>
												Exam:
											</div>
											<div class='fieldvalue'>
											" . $exam->name . "
											</div>
										</div> <!--End Of Exam Name-->
									</div> <!--End Of sinfo-->
									<div class='sphoto'>
										" . $photo . "
									</div>

								</div> <!--End Of front-content-->

								<div class='front-footer'>
									<div class='signature-img'>" . $school_signature . "</div>
									<div class='signature'><p class='highest-post'>" . $school->highest_post . "</p></div>
								</div>
							</div>
							<!--Back Part-->
						</div>";

			if($student_count%3 == 0) :
				if($student_count < $total_student) :
					$content .= "<div class='page-break'></div>";
				endif;
			endif;			
		endforeach;	

		//PDF HTML Data
		$html_header = "<!DOCTYPE html>
							<html><head><meta http-equiv='Content-Type' content='text/html; charset=utf-8'/><meta http-equiv='X-UA-Compatible' content='IE=edge'><meta name='viewport' content='width=device-width, initial-scale=1'><title>Transcript</title><link rel='stylesheet' type='text/css' href='css/pdf-admitcard.css'/></head><body><div id='main-container' class='container-fluid'>";

		$html_footer = "					</div></body></html>	";	

		$html = $html_header . $content.$html_footer;
//	return $html;
	
		return PDF::loadHTML($html)->setPaper('a4')->setWarnings(false)->download('admitcard.pdf');
		}

		if ($school_code == 'brsc') {
			$student_count = 0;
		foreach($academic_info_ids as $academic_info_id) :
			$student_count++;

			$academic_info = AcademicInfo::whereId($academic_info_id)->first();

			//Default
			$photo_path = 'img/default-photo.png';
			$student_name = '';
			$mother_name = '';
			$father_name = '';
			$village = '';
			$post_office = '';
			$postal_code = '';
			$post = '';
			$thana = '';
			$district = '';
			$date_of_birth = '';
			$blood_group = '';
			$guardian_mobile = '';

			$student_name = Esm::filterFieldValue($academic_info->student->name);

			if(isset($academic_info->student->photo->photo)) :
				$photo_path = ltrim($academic_info->student->photo->photo, '/');	
			endif;

			if(isset($academic_info->student->guardian->mother_name)) :
				$mother_name = Esm::filterFieldValue($academic_info->student->guardian->mother_name);
			endif;	

			if(isset($academic_info->student->guardian->father_name)) :
				$father_name = Esm::filterFieldValue($academic_info->student->guardian->father_name);
			endif;	

			if(isset($academic_info->student->addressinfo->village)) :
				$village = Esm::filterFieldValue($academic_info->student->addressinfo->village);
			endif;	

			if(isset($academic_info->student->addressinfo->post_office)) :
				$post_office = $academic_info->student->addressinfo->post_office;
			endif;

			if(isset($academic_info->student->addressinfo->postal_code)) :
				$postal_code = $academic_info->student->addressinfo->postal_code;
			endif;	

			if($post_office != '' && $postal_code != '') :
				$post = $post_office . ' - ' . $postal_code;
			endif;	

			if($post_office == '') :
				$post = $postal_code;
			endif;	

			if($postal_code == '') :
				$post = $post_office;
			endif;	

			$post = Esm::filterFieldValue($post);			

			if(isset($academic_info->student->addressinfo->thana)) :
				$thana = Esm::filterFieldValue($academic_info->student->addressinfo->thana);
			endif;	

			if(isset($academic_info->student->addressinfo->district)) :
				$district = Esm::filterFieldValue($academic_info->student->addressinfo->district);
			endif;	

			if(isset($academic_info->student->date_of_birth)) :
				$date_of_birth = Esm::dateBD($academic_info->student->date_of_birth);
			endif;	

			if(isset($academic_info->student->medicalinfo->blood_group)) :
				$blood_group = Esm::filterFieldValue($academic_info->student->medicalinfo->blood_group);
			endif;	

			if(isset($academic_info->student->guardian->guardian_mobile)) :
				$guardian_mobile = Esm::filterFieldValue($academic_info->student->guardian->guardian_mobile);
			endif;

			$photo = "<img src='" . $photo_path . "' class='photo'/>";	
		
			$content .= "<div class='idcard-container'>
							<div class='idcard-front'>								
								<div class='front-header'>
									<div class='logo'>"
									. $school_logo .
									"</div>
									<div class='school'>
										" . $school_logo_brsc . "
									</div>
								</div>
								<div class='front-content'>
									<h3 class='title-type-b'>Admit Card</h3>

									<div class='sinfo'>
										<div class='info'>
											<div class='fieldname'>
												Name:
											</div>
											<div class='fieldvalue'>
											" . $student_name . "
											</div>
										</div> <!--End Of Student Name-->
										<div class='info'>
											<div class='fieldname'>
												Mother Name:
											</div>
											<div class='fieldvalue'>
											" . $mother_name . "
											</div>
										</div> <!--End Of Mother Name-->
										<div class='info'>
											<div class='fieldname'>
												Father Name:
											</div>
											<div class='fieldvalue'>
											" . $father_name . "
											</div>
										</div>	<!--End Of Father Name-->	
										<div class='info'>
											<div class='fieldname'>
												Class:
											</div>
											<div class='fieldvalue'>
											" . $academic_info->classe->name . "
											</div>
										</div> <!--End Of Class Name-->
										<div class='info'>
											<div class='fieldname'>
												Roll:
											</div>
											<div class='fieldvalue'>
											" . $academic_info->roll . "
											</div>
										</div> <!--End Of Roll Number-->
										<div class='info'>
											<div class='fieldname'>
												Section:
											</div>
											<div class='fieldvalue'>
											" . $academic_info->section->name . "
											</div>
										</div> <!--End Of Section Name-->
										<div class='info'>
											<div class='fieldname'>
												Exam:
											</div>
											<div class='fieldvalue'>
											" . $exam->name . "
											</div>
										</div> <!--End Of Roll Number-->
									</div> <!--End Of sinfo-->
									<div class='sphoto'>
										" . $photo . "
									</div>

								</div> <!--End Of front-content-->

								<div class='front-footer'>
									<div class='signature-img'>" . $school_signature . "</div>
									<div class='signature'><p class='highest-post'>" . $school->highest_post . "</p></div>
								</div>
							</div>
							<!--Back Part-->
						</div>";

			if($student_count%3 == 0) :
				if($student_count < $total_student) :
					$content .= "<div class='page-break'></div>";
				endif;
			endif;			
		endforeach;	

		//PDF HTML Data
		$html_header = "<!DOCTYPE html>
							<html lang='en'>	
								<head>
									<meta http-equiv='Content-Type' content='text/html; charset=utf-8'/>
									<meta http-equiv='X-UA-Compatible' content='IE=edge'>		
									<meta name='viewport' content='width=device-width, initial-scale=1'>

									<title>Transcript</title>

									<link rel='stylesheet' type='text/css' href='css/pdf-admitcard-brsc.css'/>								
								</head>

								<body>
									<div id='main-container' class='container-fluid'>";

		$html_footer = "					</div> <!-- end main-container -->	
								</body>
							</html>	";	

		$html = $html_header . $content . $html_footer;	
	
		return PDF::loadHTML($html)->setPaper('a4')->setWarnings(false)->download('admitcard.pdf');
		}

		// ssc
		if ($school_code == 'ssc') {
			$student_count = 0;
			$academic_infos = AcademicInfo::whereIn('id',$academic_info_ids)->get();

			include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
	    $mpdf = new mPDF();
	    $mpdf->allow_charset_conversion = true;
	    $mpdf->charset_in = 'UTF-8';
	    $mpdf->AddPage('P');
	    $mpdf->WriteHTML(View::make('student.admitcard.admitcard')->withAcademic_infos($academic_infos));
	    $mpdf->Output('payslip.pdf', 'I');
		}

	}




}