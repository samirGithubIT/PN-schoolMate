<?php

class StudentRFIDController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
	}


	public function index() {

    $title = 'Easy SchoolMate - Student RF ID Card';
    $breadcrumb = 'student.rfidcard.index:Student RF ID Card|Dashboard';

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
		$shift_lists = ['' => 'Select shift'];
		$template_lists = ['' => 'Select Template Side', 1 => 'Front Side', 2 => 'Back Side'];
	
		return View::make('student.idcard.rfidindex')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_years_list($academic_years_list)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withShift_lists($shift_lists)
					->withTemplate_lists($template_lists);
  }


	public function rfIdCardList() {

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
		$shift_id = Input::get('shift_id');
		$template_lists = Input::get('template_lists');
		$roll = Input::get('roll');

		if (!empty($roll))
		{
			$academic_infos = AcademicInfo::whereAcademic_year($academic_year)
								  ->whereClasse_id($classe_id)
								  ->whereDepartment_id($department_id)
								  ->whereSection_id($section_id)
								  ->whereRoll($roll)
								  ->get();
		}
		else
		{
			$academic_infos = AcademicInfo::whereAcademic_year($academic_year)
									  ->whereClasse_id($classe_id)
									  ->whereDepartment_id($department_id)
									  ->whereSection_id($section_id)
									  ->get();
		}

		if($academic_infos->count() == 0) :
			$error_message = 'There is no student to download ID card';
			return Redirect::back()->withError_message($error_message);
		endif;

		$school = School::whereId(Session::get('school_id'))->first();

		$logo_path = ltrim($school->logo, '/');
		$school_logo = "<img src='" . $logo_path . "' class='logo'/>";	
		
		$school_signature = '';
		if(isset($school->signature) && $school->signature!= '') :
			$signature_path = ltrim($school->signature, '/');
			$school_signature = "<img src='" . $signature_path . "' class='signature'/>";		
		endif;

		$templateActive = IdTemplate::whereStatus(1)->first();

		if($templateActive->template_name == 'brsc')
		{
			// FRONT RFID CARD TEMPLATE FOR BRCS
			if($template_lists == 1)
			{
				$templateFront=$templateActive->rfid_front;
				$path = public_path().$templateFront;

				include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
				$mpdf = new mPDF('utf-8', array(54.102,85.598),10,'Arial',0,0,0,0);
				$mpdf->showImageErrors = true;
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

		    	if(isset($academic_infos[$i]->student->photo->photo)) :
						$photo_path = ltrim($academic_infos[$i]->student->photo->photo, '/');
						$mpdf->Image(public_path().'/'.$photo_path, 16.5, 25.55, 22.8, 25.70);
					endif;
						
					$mpdf->SetTextColor(51, 51, 204);
					$mpdf->SetFont('sans-serif', 'B', 12);
					// $mpdf->WriteText(45, 66, $academic_infos[$i]->student->name);
					$css_style= 'style="margin-left: 0px; margin-top:-8px; width:100%;	margin-right: auto;	margin-bottom: auto; color:blue; padding:10px 0px; text-align:center; font-size:9pt; line-height:1; font-weight:bold;"';
					$name_html =sprintf(
						'<div %s>
								<p>%s</p>
						</div>',$css_style,strtoupper($academic_infos[$i]->student->name));
					$mpdf->WriteHTML($name_html);
					$mpdf->SetTextColor(255, 0, 0);
					$mpdf->SetFont('sans-serif', 'B', 8);
			    $mpdf->WriteText(26, 63.5, $academic_infos[$i]->student_id);
			    $mpdf->WriteText(26, 67.4, $academic_infos[$i]->classe->name);
			    $mpdf->WriteText(26, 72, $academic_infos[$i]->section->name);
			    $mpdf->WriteText(26, 76.2, $academic_infos[$i]->department->name);
			    $mpdf->WriteText(26, 80.3, $academic_infos[$i]->student->medicalinfo->blood_group);
			  
		    	$i = $i+1;
				}
				$mpdf->debug = true;
				$mpdf->Output('idcard.pdf', 'I');
			}

			// BACK RFID CARD TEMPLATE FOR BRCS 
		elseif($template_lists == 2)
			{

				$templateFront=$templateActive->rfid_back;
				$path = public_path().$templateFront;

				include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
					$mpdf = new mPDF('utf-8', array(54.102,85.598),10,'Arial',0,0,0,0);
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

		   		$qrText =  $academic_infos[$i]->roll;
					$qrImg = "<div style='margin-left:465px; text-align:center; padding-top:10px;'><img src='http://chart.apis.google.com/chart?chs=80x80&amp;cht=qr&amp;chl=".$qrText."&amp;choe=UTF-8' /></div>";
			    $mpdf->WriteHTML($qrImg);
			    if(isset($school->signature) && $school->signature!= '') :
						$signature_path = ltrim($school->signature, '/');
						$mpdf->Image(public_path().'/'.$signature_path, 18, 66, 18, 8); 
					endif;	    	
			  
		    	$i = $i+1;
				}
				
				$mpdf->Output('idcard.pdf', 'I');
			}
		}

	}

}