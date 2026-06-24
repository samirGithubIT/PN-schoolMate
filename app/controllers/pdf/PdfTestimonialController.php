<?php

class PdfTestimonialController extends BaseController {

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
      $error_message = 'There is no student to download testimonial';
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
      $error_message = 'You have not requested any student testimonial';
      return Redirect::back()->withInput()->withError_message($error_message);
    endif;      

    $total_student = count($academic_info_ids);

    $school = School::whereId(Session::get('school_id'))->first();

    $exam_id = Esm::filterInput('exam_id', Input::get('exam_id'));
    $exam = Exam::whereId($exam_id)->first();    

    $content = '';

    include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
    $mpdf = new mPDF('utf-8', array(220,245));

    $student_count = 0;
    foreach($academic_info_ids as $academic_info_id) :
      $student_count++;

      $logo_path = ltrim($school->logo, '/');
      $school_logo = "<img src='" . $logo_path . "' class='logo'/>";  
      
      $school_signature = '';
      if(isset($school->signature) && $school->signature!= '') :
        $signature_path = ltrim($school->signature, '/');
        $school_signature = "<img src='" . $signature_path . "' class='signature'/>";   
      endif;

      $academic_info = AcademicInfo::whereId($academic_info_id)->first();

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

      // MPDF Template      
      $mpdf->SetImportUse();
      if ($academic_info->classe->name == 'Nine' OR $academic_info->classe->name == 'Ten') {

        $pagecount = $mpdf->SetSourceFile(public_path().'/upload/testimonial/testimonial2.pdf');
        $tplIdx = $mpdf->ImportPage($pagecount);
        $mpdf->AddPage('L');
        $mpdf->UseTemplate($tplIdx);
        $logo_path = explode('/', $logo_path);     
        $mpdf->Image(public_path().'/upload/logo/'.$logo_path[2],20,20,25,25);
        $mpdf->SetFont('','I',20);
        $mpdf->WriteText(60, 30, $school->name);
        $mpdf->SetFont('','',16);
        $mpdf->WriteText(90, 40, $school->address);
        $mpdf->SetFont('Aegyptus','',18);
        $mpdf->WriteText(55, 85, $student_name);
        $mpdf->WriteText(25, 96, $father_name);
        $mpdf->WriteText(150, 96, $mother_name);
        $mpdf->WriteText(133, 108, $academic_info->classe->name);
        $mpdf->WriteText(55, 119, $academic_info->department->name);
        $mpdf->WriteText(193, 108, $academic_year);
        $mpdf->WriteText(120, 119, $school->name);
        $mpdf->WriteText(180, 130, $date_of_birth);
        $signature_path = explode('/', $signature_path);
        $mpdf->Image(public_path().'/upload/signature/'.$signature_path[2],190,170,25,25);
        $mpdf->WriteText(190, 200, $school->highest_post);

      }
      else
      {
        $pagecount = $mpdf->SetSourceFile(public_path().'/upload/testimonial/testimonial.pdf');
        $tplIdx = $mpdf->ImportPage($pagecount);
        $mpdf->AddPage('L');
        $mpdf->UseTemplate($tplIdx);
        $logo_path = explode('/', $logo_path);
        $mpdf->Image(public_path().'/upload/logo/'.$logo_path[2],20,20,25,25);
        $mpdf->SetFont('','I',20);
        $mpdf->WriteText(60, 30, $school->name);
        $mpdf->SetFont('','',16);
        $mpdf->WriteText(90, 40, $school->address);
        $mpdf->SetFont('Aegyptus','',18);
        $mpdf->WriteText(55, 85, $student_name);
        $mpdf->WriteText(25, 96, $father_name);
        $mpdf->WriteText(148, 96, $mother_name);
        $mpdf->WriteText(135, 108, $academic_info->classe->name);
        $mpdf->WriteText(60, 119, $academic_year);
        $mpdf->WriteText(103, 119, $school->name);
        $mpdf->WriteText(170, 130, $date_of_birth);
        $signature_path = explode('/', $signature_path);
        $mpdf->Image(public_path().'/upload/signature/'.$signature_path[2],190,170,25,25);
        $mpdf->WriteText(190, 200, $school->highest_post);
        // $mpdf->Output();
        
      }
    
    endforeach;

    $mpdf->Output('testimonial.pdf', 'I');
    
  } 
}