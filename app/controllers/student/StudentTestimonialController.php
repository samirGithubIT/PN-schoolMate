<?php

class StudentTestimonialController extends BaseController {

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

    $title = 'Easy SchoolMate - Testimonial';
    $breadcrumb = 'student.testimonial.index:Testimonial|Dashboard';
    $class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name', 'id');
    $department_lists = ['' => 'Select department'];
    $section_lists = ['' => 'Select section'];
    // $exam_lists = ['' => 'Select exam'];

    // Academic Year dropdown list
    $academic_years_list = [];
    $academic_years_list[''] = 'Select academic year';
    $current_year = date('Y');
    $initial_year = $current_year - 1;
    $final_year = $current_year + 1;

    foreach(range($initial_year, $final_year) as $index) :
      $academic_years_list[$index] = $index;
    endforeach; 

    return View::make('student.testimonial.index')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withClass_lists($class_lists)
          ->withAcademic_years_list($academic_years_list)
          ->withDepartment_lists($department_lists)
          ->withSection_lists($section_lists)
          // ->withExam_lists($exam_lists)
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
    $exam_id = Esm::filterInput('exam_id', Input::get('exam_id'));
    $exam = Exam::whereId($exam_id)->first();

    $academic_infos = AcademicInfo::whereAcademic_year($academic_year)
                    ->whereClasse_id($classe_id)
                    ->whereDepartment_id($department_id)
                    ->whereSection_id($section_id)
                    ->get();

    if($academic_infos->count() == 0) :
      $error_message = 'There is no student to download ID card';
      return Redirect::back()->withError_message($error_message);
    endif;    

    $title = 'Easy SchoolMate - Testimonial - Students List';
    $breadcrumb = 'student.testimonial.index:Testimonial|Students List';                 

    return View::make('student.testimonial.studentlist')
          ->withTitle($title)
          ->withBreadcrumb($breadcrumb)
          ->withAcademic_year($academic_year)
          ->withClasse_id($classe_id)
          // ->withExam_id($exam_id)
          ->withDepartment_id($department_id)
          ->withSection_id($section_id)
          ->withAcademic_infos($academic_infos);
  }

}