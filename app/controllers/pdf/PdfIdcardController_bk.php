<?php

class PdfIdcardController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
	}



	public function index() {
	    
return "ok";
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

		$content = '';

		$student_count = 0;

		$templateActive = IdTemplate::whereStatus(1)->first();
		if ($templateActive->template_name == 'Default')
		{
		    
		// DEFAULT TEMPLATE
		foreach($academic_infos as $academic_info) :
			$student_count++;

			// Default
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
										<p class='para-type-a'>Established & Governed by Ministry of Education, the People's Republic of Bangladesh</p>
										<h3 class='title-type-a'>" . $school->name . "</h3>
									</div>
								</div>
								<div class='front-content'>
									<h3 class='title-type-b'>Identity Card</h3>
									" . $photo . "
									<div class='info'>
										<div class='fieldname'>
											Name:
										</div>
										<div class='fieldvalue'>
										" . $student_name . "
										</div>
									</div>
									<div class='info'>
										<div class='fieldname'>
											Mother Name:
										</div>
										<div class='fieldvalue'>
										" . $mother_name . "
										</div>
									</div>
									<div class='info'>
										<div class='fieldname'>
											Father Name:
										</div>
										<div class='fieldvalue'>
										" . $father_name . "
										</div>
									</div>		
									<div class='info'>
										<div class='fieldname'>
											Class:
										</div>
										<div class='fieldvalue'>
										" . $academic_info->classe->name . "
										</div>
									</div>
									<div class='info'>
										<div class='fieldname' style='float:left; width:9%; text-align:left; margin-left:4px;'>
										Roll: 
										</div>
										<div class='fieldvalue' style='float:left; width:25%; text-align:left;'>
										" . $academic_info->roll . "
										</div>
										<div class='fieldname' style='float:left; width:24%; text-align:left;'>
											Student ID:
										</div>
										<div class='fieldvalue' style='float:left; width:42%; text-align:left;'>
										" . $academic_info->student_id . "
										</div>
									</div>
									<div class='info'>
										<div class='fieldname'>
											Section:
										</div>
										<div class='fieldvalue'>
										" . $academic_info->section->name . "
										</div>
									</div>
								</div>
								<div class='front-footer'>
									" . $school_signature . "
									<div class='address'>
										" . $school->address . "
									</div>
									<div class='signature'>
										<p class='highest-post'>" . $school->highest_post . "</p>
									</div>
								</div>
							</div>
							<div class='idcard-back'>
								<div class='back-header'>
									<h3 class='title-type-c'>Present Address</h3> 
								</div>
								<div class='back-content'>
									<div class='info-b'>
										<div class='fieldname'>
											Village:
										</div>
										<div class='fieldvalue'>
										" . $village . "
										</div>
									</div>	
									<div class='info-b'>
										<div class='fieldname'>
											Post:
										</div>
										<div class='fieldvalue'>
										" . $post . "
										</div>
									</div>	
									<div class='info-b'>
										<div class='fieldname'>
											Thana:
										</div>
										<div class='fieldvalue'>
										" . $thana . "
										</div>
									</div>	
									<div class='info-b'>
										<div class='fieldname'>
											District:
										</div>
										<div class='fieldvalue'>
										" . $district . "
										</div>
									</div>		
									<div class='info-b'>
										<div class='fieldname'>
											Date Of Birth:
										</div>
										<div class='fieldvalue'>
										" . $date_of_birth . "
										</div>
									</div>	
									<div class='info-b'>
										<div class='fieldname'>
											Blood Group:
										</div>
										<div class='fieldvalue'>
										" . $blood_group . "
										</div>
									</div>	
									<div class='info-b'>
										<div class='fieldname'>
											Mobile No:
										</div>
										<div class='fieldvalue'>
										" . $guardian_mobile . "
										</div>
									</div>
								</div>
								<div class='back-footer'>
									<p class='para-type-a'>If the card is lost, contact with the following address:</p> 
									<h3 class='title-type-d'>" . $school->name . "</h3>
									<p class='para-type-b'>" . $school->address . "</p>
									<p class='para-type-b'>Phone: " . $school->phone . "</p>
									<p class='para-type-b'>" . $school->website . "</p>
								</div>
							</div>
						</div>";
			if($student_count%3 == 0) :
				if($student_count < $total_student) :
					$content .= "<div class='page-break'></div>";
				endif;
			endif;			
		endforeach;	

		// PDF HTML Data
		$html_header = "<!DOCTYPE html>
							<html lang='en'>	
								<head>
									<meta http-equiv='Content-Type' content='text/html; charset=utf-8'/>
									<meta http-equiv='X-UA-Compatible' content='IE=edge'>		
									<meta name='viewport' content='width=device-width, initial-scale=1'>

									<title>Transcript</title>

									<link rel='stylesheet' type='text/css' href='css/pdf-idcard.css'/>
								</head>

								<body>
											<div id='main-container' class='container-fluid'>";

		$html_footer = "					</div> <!-- end main-container -->	
								</body>
							</html>	";	

		$html = $html_header . $content . $html_footer;	

		return PDF::loadHTML($html)->setPaper('a4')->setWarnings(false)->download('idcard.pdf');

		} 
		else 
		{

			$path = public_path().$templateActive->template_url;

			include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
			$mpdf = new mPDF('utf-8', array(220,345));
			$mpdf->SetTitle('Student ID Card');
			  		
			for ($i = 0;$i<count($academic_infos);) 
			{

				$row = $i;
		    $mpdf->AddPage();
		    $mpdf->SetImportUse();
	    	$pagecount = $mpdf->SetSourceFile($path);
	    	$tplIdx = $mpdf->ImportPage($pagecount);
	    	$mpdf->UseTemplate($tplIdx);
	    	$mpdf->ignore_invalid_utf8 = true;

		   if ($academic_infos[$i] != null) {

		   		$qrText =  $academic_infos[$i]->roll;
					$qrImg1 = "<div style='margin-left:465px;margin-top:-250px;padding-top:10px;'><img src='http://chart.apis.google.com/chart?chs=90x90&amp;cht=qr&amp;chl=".$qrText."&amp;choe=UTF-8' /></div>";
	
		    	if(isset($academic_infos[$i]->student->photo->photo)) :
						$photo_path = ltrim($academic_infos[$i]->student->photo->photo, '/');
						$mpdf->Image(public_path().'/'.$photo_path,50,34,23.5,26);
					endif;
					
					$mpdf->SetTextColor(51, 51, 204);
					$mpdf->SetFont('sans-serif', 'B', 10);
					$css_style= 'style="margin-left: 0px; margin-top:-8px; width:50%;	margin-right: auto;	margin-bottom: auto; color:blue; padding:10px 0px; text-align:center; font-size:7pt; line-height:1; font-weight:bold;"';
					$name_html =sprintf(
						'<div %s>
								<p>%s</p>
						</div>',$css_style,strtoupper($academic_infos[$i]->student->name));
					$mpdf->WriteHTML($name_html);
					$mpdf->SetTextColor(255, 0, 0);
					$mpdf->SetFont('sans-serif', 'B', 8);
			    $mpdf->WriteText(60, 72, $academic_infos[$i]->student_id);
			    $mpdf->WriteText(60, 76, $academic_infos[$i]->classe->name);
			    $mpdf->WriteText(60, 80.4, $academic_infos[$i]->section->name);
			    $mpdf->WriteText(60, 84.5, $academic_infos[$i]->department->name);
			    $mpdf->WriteText(60, 88.8, $academic_infos[$i]->student->medicalinfo->blood_group);
			    $mpdf->WriteHTML($qrImg1);
			    if(isset($school->signature) && $school->signature!= '') :
						$signature_path = ltrim($school->signature, '/');
						$mpdf->Image(public_path().'/'.$signature_path,139,73.5,18,8); 
					endif;
		    }
		    if ($academic_infos[$i+1] != null) {
		    	$qrText =$academic_infos[$i]->roll;
		    	$qrImg2 = "<div style='margin-left:465px;margin-top:-250px;padding-top:10px;'><img src='http://chart.apis.google.com/chart?chs=90x90&amp;cht=qr&amp;chl=".$qrText."&amp;choe=UTF-8' /></div>";
	
		    	if (isset($academic_infos[$i+1]->student->photo->photo)) :
						$photo_path = ltrim($academic_infos[$i+1]->student->photo->photo, '/');	
						$mpdf->Image(public_path().'/'.$photo_path,50,130.5,23.5,26);
					endif;
					$mpdf->SetTextColor(0,0,255);
					$mpdf->SetFont('sans-serif', 'B', 12);
					$css_style= 'style="text-align:center; width:258px; text-align: center; margin-left: 0px; margin-top:-8px; width:50%;	margin-right: auto;	margin-bottom: auto; color:blue; padding:10px 0px; font-size:7pt; line-height:1; font-weight: bold;"';
					$name_html =sprintf(
						'<div %s>
							<p>%s</p>
						</div>',$css_style,strtoupper($academic_infos[$i+1]->student->name));
					$mpdf->WriteHTML($name_html);
					$mpdf->SetTextColor(255, 0, 0);
					$mpdf->SetFont('sans-serif', 'B', 8);
					$mpdf->WriteText(60, 169, $academic_infos[$i+1]->student_id);
					$mpdf->WriteText(60, 173, $academic_infos[$i+1]->classe->name);
					$mpdf->WriteText(60, 177, $academic_infos[$i+1]->section->name);
					$mpdf->WriteText(60, 181.6, $academic_infos[$i+1]->department->name);
					$mpdf->WriteText(60, 185.6, $academic_infos[$i+1]->student->medicalinfo->blood_group);
					$mpdf->WriteHTML($qrImg2);
					if(isset($school->signature) && $school->signature!= '') :
						$signature_path = ltrim($school->signature, '/');
						$mpdf->Image(public_path().'/'.$signature_path,139,170.5,18,8); 
					endif;
		    }
		    if ($academic_infos[$i+2] != null) {
		    	$qrText =  $academic_infos[$i]->roll;
					$qrImg3 = "<div style='margin-left:465px;margin-top:-250px;padding-top:0px;'><img src='http://chart.apis.google.com/chart?chs=90x90&amp;cht=qr&amp;chl=".$qrText."&amp;choe=UTF-8' /></div>";
	    	
		    	if(isset($academic_infos[$i+2]->student->photo->photo)) :
						$photo_path = ltrim($academic_infos[$i+2]->student->photo->photo, '/');
						$mpdf->Image(public_path().'/'.$photo_path,50,230,23.5,26);
					endif;
					$mpdf->SetTextColor(0,0,255);
					$mpdf->SetFont('sans-serif', 'B', 12);
					$css_style= 'style="text-align:center; width:258px; text-align: center; margin-left: 0px; width:50%; margin-top:-8px;	margin-right: auto;	margin-bottom: auto; color:blue; padding:10px 0px; font-size:7pt; line-height:1; font-weight:bold;"';
					$name_html =sprintf(
						'<div %s>
							<p>%s</p>
						</div>',$css_style,strtoupper($academic_infos[$i+2]->student->name));
					$mpdf->WriteHTML($name_html);
					
					$mpdf->SetTextColor(255, 0, 0);
					$mpdf->SetFont('sans-serif', 'B', 8);
					$mpdf->WriteText(60, 268, $academic_infos[$i+2]->student_id);
					$mpdf->WriteText(60, 272, $academic_infos[$i+2]->classe->name);
					$mpdf->WriteText(60, 276.3, $academic_infos[$i+2]->section->name);
					$mpdf->WriteText(60, 280.6, $academic_infos[$i+2]->department->name);
					$mpdf->WriteText(60, 284.8, $academic_infos[$i+2]->student->medicalinfo->blood_group);
					$mpdf->WriteHTML($qrImg3);
					if(isset($school->signature) && $school->signature!= '') :
						$signature_path = ltrim($school->signature, '/');
						$mpdf->Image(public_path().'/'.$signature_path,139,269.5,18,8); 
					endif;
		    }
		  
	    	$i = $i+3;
			}
			
			$mpdf->Output('idcard.pdf', 'I');
			
		}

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

		$logo_path = ltrim($school->logo, '/');
		$school_logo = "<img src='" . $logo_path . "' class='logo'/>";	
		
		$school_signature = '';
		if(isset($school->signature) && $school->signature!= '') :
			$signature_path = ltrim($school->signature, '/');
			$school_signature = "<img src='" . $signature_path . "' class='signature'/>";		
		endif;

		$content = '';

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
										<p class='para-type-a'>Established & Governed by Ministry of Education, the People's Republic of Bangladesh</p>
										<h3 class='title-type-a'>" . $school->name . "</h3>
									</div>
								</div>
								<div class='front-content'>
									<h3 class='title-type-b'>Identity Card</h3>
									" . $photo . "
									<div class='info'>
										<div class='fieldname'>
											Name:
										</div>
										<div class='fieldvalue'>
										" . $student_name . "
										</div>
									</div>
									<div class='info'>
										<div class='fieldname'>
											Mother Name:
										</div>
										<div class='fieldvalue'>
										" . $mother_name . "
										</div>
									</div>
									<div class='info'>
										<div class='fieldname'>
											Father Name:
										</div>
										<div class='fieldvalue'>
										" . $father_name . "
										</div>
									</div>		
									<div class='info'>
										<div class='fieldname' style='text-align:left; margin-left:4px;'>
											Class:
										</div>
										<div class='fieldvalue'>
										" . $academic_info->classe->name . "
										</div>
									</div>
									<div class='info'>
										<div class='fieldname' style='float:left; width:9%; text-align:left; margin-left:4px;'>
										Roll: 
										</div>
										<div class='fieldvalue' style='float:left; width:25%; text-align:left;'>
										" . $academic_info->roll . "
										</div>
										<div class='fieldname' style='float:left; width:24%; text-align:left;'>
											Student ID:
										</div>
										<div class='fieldvalue' style='float:left; width:42%; text-align:left;'>
										" . $academic_info->student_id . "
										</div>
									</div>
									<div class='info'>
										<div class='fieldname'>
											Section:
										</div>
										<div class='fieldvalue'>
										" . $academic_info->section->name . "
										</div>
									</div>																																																	
								</div>
								<div class='front-footer'>
									" . $school_signature . "
									<div class='address'>
										" . $school->address . "
									</div>
									<div class='signature'>
										<p class='highest-post'>" . $school->highest_post . "</p>
									</div>
								</div>
							</div>
							<div class='idcard-back'>
								<div class='back-header'>
									<h3 class='title-type-c'>Present Address</h3> 
								</div>
								<div class='back-content'>
									<div class='info-b'>
										<div class='fieldname'>
											Village:
										</div>
										<div class='fieldvalue'>
										" . $village . "
										</div>
									</div>	
									<div class='info-b'>
										<div class='fieldname'>
											Post:
										</div>
										<div class='fieldvalue'>
										" . $post . "
										</div>
									</div>	
									<div class='info-b'>
										<div class='fieldname'>
											Thana:
										</div>
										<div class='fieldvalue'>
										" . $thana . "
										</div>
									</div>	
									<div class='info-b'>
										<div class='fieldname'>
											District:
										</div>
										<div class='fieldvalue'>
										" . $district . "
										</div>
									</div>		
									<div class='info-b'>
										<div class='fieldname'>
											Date Of Birth:
										</div>
										<div class='fieldvalue'>
										" . $date_of_birth . "
										</div>
									</div>	
									<div class='info-b'>
										<div class='fieldname'>
											Blood Group:
										</div>
										<div class='fieldvalue'>
										" . $blood_group . "
										</div>
									</div>	
									<div class='info-b'>
										<div class='fieldname'>
											Mobile No:
										</div>
										<div class='fieldvalue'>
										" . $guardian_mobile . "
										</div>
									</div>																																																				
								</div>
								<div class='back-footer'>
									<p class='para-type-a'>If the card is lost, contact with the following address:</p> 
									<h3 class='title-type-d'>" . $school->name . "</h3>
									<p class='para-type-b'>" . $school->address . "</p>
									<p class='para-type-b'>Phone: " . $school->phone . "</p>
									<p class='para-type-b'>" . $school->website . "</p>
								</div>
							</div>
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

									<link rel='stylesheet' type='text/css' href='css/pdf-idcard.css'/>								
								</head>

								<body>
											<div id='main-container' class='container-fluid'>";

		$html_footer = "					</div> <!-- end main-container -->	
								</body>
							</html>	";	

		$html = $html_header . $content . $html_footer;	

		return PDF::loadHTML($html)->setPaper('a4')->setWarnings(false)->download('idcard.pdf');													  

	}



}