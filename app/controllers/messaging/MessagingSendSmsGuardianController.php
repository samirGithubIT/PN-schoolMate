<?php

class MessagingSendSmsGuardianController extends BaseController {

	public function __construct() {

		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);	

	}


	public function index() {

		$title = 'Easy SchoolMate - Guardian SMS';
		$breadcrumb = 'messaging.sendsms_guardian.index:Guardian SMS|Dashboard';

		$config_messages = ConfigMessage::whereType(1)->orderBy('id', 'desc')->paginate(Esm::paginate());

		return View::make('messaging.sendsms.guardian.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withConfig_messages($config_messages);
	}


	public function create() {

		$title = 'Easy SchoolMate - Send SMS To Guardian';
		$breadcrumb = 'messaging.sendsms_guardian.index:Guardian SMS|Send SMS To Guardian';

		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');		
		$department_lists = ['' => 'Select department'];	
		$section_lists = ['' => 'Select section'];
		$smstemplate_lists = ['' => 'Select SMS Template'] + SmsTemplate::orderBy('id')->lists('title', 'id');
		
		$academic_infos = NULL;
		$academic_year = NULL;
		$classe_id = NULL;
		$department_id = NULL;
		$section_id = NULL;

		if(isset($_POST['search-studentlist']) || Session::has('errors') || Session::has('error_message')) :
			$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));
			$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
			$department_id = Esm::filterInput('department_id', Input::get('department_id'));
			$section_id = Esm::filterInput('section_id', Input::get('section_id'));
			$academic_infos = Esm::searchStudentList($academic_year, $classe_id, $department_id, $section_id);
		endif;

		return View::make('messaging.sendsms.guardian.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withYear_lists($year_lists)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withSmstemplate_lists($smstemplate_lists)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id)
					->withAcademic_infos($academic_infos);	

	}


	// Exam Result SMS
	public function result() {


		$title = 'Easy SchoolMate - Send Result To Guardian';
		$breadcrumb = 'messaging.sendsms_guardian.index:Guardian SMS|Send Result To Guardian';

		$data = Input::all();
		$validation = ConfigMerit::customMeritValidate($data);

		$year_lists = ['' => 'Select Year'] + AcademicInfo::groupBy('academic_year')->orderBy('academic_year', 'desc')->lists('academic_year','academic_year');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');		
		$department_lists = ['' => 'Select department'];	
		$section_lists = ['' => 'Select section'];
		$exam_lists = ['' => 'Select exam'];
		$smstemplate_lists = ['' => 'Select SMS Template'] + SmsTemplate::orderBy('id')->lists('title', 'id');
		
		$academic_infos = NULL;
		$academic_year = NULL;
		$classe_id = NULL;
		$department_id = NULL;
		$section_id = NULL;
		$merits = NULL;

		if(isset($_POST['search-studentlist']) || Session::has('errors') || Session::has('error_message')) :

		$data = Input::all();

		$academic_year = Input::get('academic_year');

		$classe_id = Input::get('class_id');
		$class = Classe::whereId($classe_id)->first();

		$department_id = Input::get('department_id');
		$department = Department::whereId($department_id)->first();

		$section_id = Input::get('section_id');
		$section = Section::whereId($section_id)->first();

		$exam_id = Input::get('exam_id');
		$exam = Exam::whereId($exam_id)->first();

		$data=array("academic_year"=>$academic_year,"classe_id"=>$classe_id ,"department_id"=>$department_id,"section_id"=>$section_id,"exam_id"=>$exam_id);
			$validation = ConfigMerit::customMeritValidate($data);

		if($validation->fails()) :
			return Redirect::back();		
				
		endif;

		// Single Section and Single Exam Checker
		if($section_id != '' && $exam_id != 0) :

			$case = 1;
			$configmerit = ResultMerit::whereAcademic_year($academic_year)
										->whereClasse_id($classe_id)
										->whereDepartment_id($department_id)
										->whereSection_id($section_id)
										->whereExam_id($exam_id)
										->first();


			if(!isset($configmerit)) :
				$error_message = 'The merit list is not generated';
				return Redirect::back();
			endif;
		endif;

		// All section and Single exam Checker
		if($section_id == '' && $exam_id != 0) :
			$case = 2;

			$classe_sections = ClasseSection::whereClasse_id($classe_id)
											->whereDepartment_id($department_id)
											->get();
			foreach($classe_sections as $classe_section) :				
				$configmerit = ResultMerit::whereAcademic_year($academic_year)
											->whereClasse_id($classe_id)
											->whereDepartment_id($department_id)
											->whereSection_id($classe_section->section_id)
											->whereExam_id($exam_id)
											->first();											
				if(!isset($configmerit)) :
					$error_message = 'The merit list of the section ' . Section::whereId($classe_section->section_id)->pluck('name') . ' is not generated';
					return Redirect::back();
				endif;
			endforeach;	
		endif;	

		// All Section and All Exam
		if($section_id == '' && $exam_id == 0) :
			$case = 3;
			$classe_sections = ClasseSection::whereClasse_id($classe_id)
											->whereDepartment_id($department_id)
											->get();
			$classe_exams = ClasseExam::whereClasse_id($classe_id)->get();
			foreach($classe_sections as $classe_section) :
				foreach($classe_exams as $classe_exam) :
					$configmerit = ResultMerit::whereAcademic_year($academic_year)
												->whereClasse_id($classe_id)
												->whereDepartment_id($department_id)
												->whereSection_id($classe_section->section_id)
												->whereExam_id($classe_exam->exam_id)
												->first();
					if(!isset($configmerit)) :
						$error_message = 'The merit list of section ' . Section::whereId($classe_section->section_id)->pluck('name') . '  of ' . Exam::whereId($classe_exam->exam_id)->pluck('name') . ' exam is not generated';
						return Redirect::back();					
					endif;							
				endforeach;
			endforeach;
		endif;	

		// Single Section and All Exam
		if($section_id != '' and $exam_id == 0) :
			$case = 4;

			$classe_exams = ClasseExam::whereClasse_id($classe_id)->get();
			foreach($classe_exams as $classe_exam) :
				$configmerit = ResultMerit::whereAcademic_year($academic_year)
											->whereClasse_id($classe_id)
											->whereDepartment_id($department_id)
											->whereSection_id($section_id)
											->whereExam_id($classe_exam->exam_id)
											->first();	
				if(!isset($configmerit)) :
					$error_message = 'The merit list of ' . Exam::whereId($classe_exam->exam_id)->pluck('name') . ' exam is not generated';
					return Redirect::back();
				endif;										
			endforeach;
		endif;	

		if($case == 1 || $case == 2) :

			if($class->meritlist == 1) :
		
				$merits = Merit::join('config_merits', 'merits.configmerit_id', '=', 'config_merits.id')
								->join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
								->where(function($query) use ($academic_year, $classe_id, $department_id, $section_id, $exam_id) {

									if(isset($academic_year) && $academic_year != '') :
										$query->where('config_merits.academic_year', '=', $academic_year);
									endif;	

									if(isset($classe_id) && $classe_id != '') :
										$query->where('config_merits.classe_id', '=', $classe_id);
									endif;

									if(isset($department_id) && $department_id != '') :
										$query->where('config_merits.department_id', '=', $department_id);
									endif;

									if(isset($section_id) && $section_id != '') :
										$query->where('config_merits.section_id', '=', $section_id);
									endif;	

									if(isset($exam_id) && $exam_id != '') :
										$query->where('config_merits.exam_id', '=', $exam_id);
									endif;																																

								})
							/*	->orderBy('pass', 'DESC')
								->orderBy('total_mark', 'DESC')
								->orderBy('gpa', 'DESC')*/
								->orderBy('roll')
								->select('merits.*')
								->get();
			elseif($class->meritlist == 2) :
		
            $merits= ResultTotal::join('academic_infos','academic_infos.id','=','result_totals.academicinfo_id')
								->whereExam_id($exam_id)
								->whereClasse_id($classe_id)
								->whereSection_id($section_id)
								->whereDepartment_id($department_id)
								->select('result_totals.*')
								->orderBy('academic_infos.roll')
								->get();


			else :	
				$merits = Merit::join('config_merits', 'merits.configmerit_id', '=', 'config_merits.id')
								->join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
								->where(function($query) use ($academic_year, $classe_id, $department_id, $section_id, $exam_id) {

									if(isset($academic_year) && $academic_year != '') :
										$query->where('config_merits.academic_year', '=', $academic_year);
									endif;	

									if(isset($classe_id) && $classe_id != '') :
										$query->where('config_merits.classe_id', '=', $classe_id);
									endif;

									if(isset($department_id) && $department_id != '') :
										$query->where('config_merits.department_id', '=', $department_id);
									endif;

									if(isset($section_id) && $section_id != '') :
										$query->where('config_merits.section_id', '=', $section_id);
									endif;	

									if(isset($exam_id) && $exam_id != '') :
										$query->where('config_merits.exam_id', '=', $exam_id);
									endif;																																

								})
								/*->orderBy('pass', 'DESC')
								->orderBy('total_mark', 'DESC')
								->orderBy('gpa', 'DESC')*/
								->orderBy('roll')
								->select('merits.*')
								->get();
			endif;

			// Merit List Type 1=Mark, 2=GPA, Else endif
			$academic_infos = Esm::searchStudentList($academic_year, $classe_id, $department_id, $section_id);
			return View::make('messaging.sendsms.guardian.result')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withYear_lists($year_lists)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withExam_lists($exam_lists)
					->withMerits($merits)
					->withCase($case)
					->withSmstemplate_lists($smstemplate_lists)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id)
					->withAcademic_infos($academic_infos);	
		
		endif;

		if($case == 3 || $case == 4) :
			if($section_id != '') :
				$configmerit = ConfigMerit::whereAcademic_year($academic_year)
											->whereClasse_id($classe_id)
											->whereDepartment_id($department_id)
											->whereSection_id($section_id)
											->whereExam_id(0)
											->first();	
				if(!isset($configmerit)) :
					$error_message = 'The merit list of overall exams basis is not generated';
					return Redirect::back();
				endif;					
			endif;
			
			if($section_id == '') :
				foreach($classe_sections as $classe_section) :
					$configmerit = ConfigMerit::whereAcademic_year($academic_year)
												->whereClasse_id($classe_id)
												->whereDepartment_id($department_id)
												->whereSection_id($classe_section->section_id)
												->whereExam_id(0)
												->first();	
					if(!isset($configmerit)) :
						$error_message = 'The merit list of section ' . Section::whereId($classe_section->section_id)->pluck('name') . ' of overall exams basis is not generated';
						return Redirect::back();
					endif;					
				endforeach;								
			endif;	

			if($class->meritlist == 1) :
				$merits = Merit::join('config_merits', 'merits.configmerit_id', '=', 'config_merits.id')
								->join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
								->where(function($query) use ($academic_year, $classe_id, $department_id, $section_id, $exam_id) {

									if(isset($academic_year) && $academic_year != '') :
										$query->where('config_merits.academic_year', '=', $academic_year);
									endif;	

									if(isset($classe_id) && $classe_id != '') :
										$query->where('config_merits.classe_id', '=', $classe_id);
									endif;

									if(isset($department_id) && $department_id != '') :
										$query->where('config_merits.department_id', '=', $department_id);
									endif;

									if(isset($section_id) && $section_id != '') :
										$query->where('config_merits.section_id', '=', $section_id);
									endif;	

									if(isset($exam_id) && $exam_id != '') :
										$query->where('config_merits.exam_id', '=', $exam_id);
									endif;																																

								})
								/*->orderBy('pass', 'DESC')
								->orderBy('total_mark', 'DESC')
								->orderBy('gpa', 'DESC')*/
								->orderBy('roll')
								->select('merits.*')
								->get();
			elseif($class->meritlist == 2) :
				$merits = Merit::join('config_merits', 'merits.configmerit_id', '=', 'config_merits.id')
								->join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
								->where(function($query) use ($academic_year, $classe_id, $department_id, $section_id, $exam_id) {

									if(isset($academic_year) && $academic_year != '') :
										$query->where('config_merits.academic_year', '=', $academic_year);
									endif;	

									if(isset($classe_id) && $classe_id != '') :
										$query->where('config_merits.classe_id', '=', $classe_id);
									endif;

									if(isset($department_id) && $department_id != '') :
										$query->where('config_merits.department_id', '=', $department_id);
									endif;

									if(isset($section_id) && $section_id != '') :
										$query->where('config_merits.section_id', '=', $section_id);
									endif;	

									if(isset($exam_id) && $exam_id != '') :
										$query->where('config_merits.exam_id', '=', $exam_id);
									endif;																																

								})
							/*	->orderBy('pass', 'DESC')
								->orderBy('gpa', 'DESC')
								->orderBy('total_mark', 'DESC')*/
								->orderBy('roll')
								->select('merits.*')
								->get();
			else :	
				$merits = Merit::join('config_merits', 'merits.configmerit_id', '=', 'config_merits.id')
								->join('academic_infos', 'merits.academicinfo_id', '=', 'academic_infos.id')
								->where(function($query) use ($academic_year, $classe_id, $department_id, $section_id, $exam_id) {

									if(isset($academic_year) && $academic_year != '') :
										$query->where('config_merits.academic_year', '=', $academic_year);
									endif;	

									if(isset($classe_id) && $classe_id != '') :
										$query->where('config_merits.classe_id', '=', $classe_id);
									endif;

									if(isset($department_id) && $department_id != '') :
										$query->where('config_merits.department_id', '=', $department_id);
									endif;

									if(isset($section_id) && $section_id != '') :
										$query->where('config_merits.section_id', '=', $section_id);
									endif;	

									if(isset($exam_id) && $exam_id != '') :
										$query->where('config_merits.exam_id', '=', $exam_id);
									endif;																																

								})
							/*	->orderBy('pass', 'DESC')
								->orderBy('total_mark', 'DESC')
								->orderBy('gpa', 'DESC')*/
								->orderBy('roll')
								->select('merits.*')
								->get();
			endif;

			$title = 'Easy SchoolMate - Send Result To Guardian';
		  $breadcrumb = 'messaging.sendsms_guardian.index:Guardian SMS|Send Result To Guardian';

			return View::make('messaging.sendsms.guardian.result')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withYear_lists($year_lists)
					->withClass_lists($class_lists)
					->withMerits($merits)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withExam_lists($exam_lists)
					->withSmstemplate_lists($smstemplate_lists)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id)
					->withAcademic_infos($academic_infos);			
		endif;

			$academic_infos = Esm::searchStudentList($academic_year, $classe_id, $department_id, $section_id);
		endif;

		return View::make('messaging.sendsms.guardian.result')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withYear_lists($year_lists)
					->withClass_lists($class_lists)
					->withMerits($merits)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withExam_lists($exam_lists)
					->withSmstemplate_lists($smstemplate_lists)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id)
					->withAcademic_infos($academic_infos);	

	}	


	public function result_send() {

		$data = Input::all();

		if(is_null(Input::get('academicinfo')) ) :

			$error_message = 'You have not selected any student';
				return Redirect::back()->withError_message($error_message);
		endif;
	

		$academic_infos = Input::get('academicinfo');

		$school = School::find(Session::get('school_id'));	
		
		if($school->sms_username == '' || $school->sms_username == NULL || $school->sms_password == '' || $school->sms_password == NULL) :
			$error_message = 'The school has not set sms username & password';
			return Redirect::back()->withInput();
		endif;	

		$config_message = new ConfigMessage;
		$config_message->type = 1;
		$config_message->sms_content = Input::get('message');
		$config_message->sms_count = Esm::getMessageCount(Input::get('message'));
		$config_message->save();

		$configmessage_id = $config_message->id;

		foreach($academic_infos as $academic_info) :
			$academic_info=explode("-", $academic_info);
			$student_id = AcademicInfo::whereId($academic_info[0])->pluck('student_id');
			$student = Student::find($student_id);

			$guardian_mobile = $student->guardian->guardian_mobile;
			if(isset($guardian_mobile)) :
				$guardian_mobile=$guardian_mobile;
			else :
				$guardian_mobile = NULL;
			endif;

			$msg = Input::get('message');
			$msg = str_replace("&marks",$academic_info[1],$msg);
			$msg = str_replace("&gpa",$academic_info[2],$msg);

			$status = json_decode(Esm::sendSMS($guardian_mobile, $msg));

			if($status == NULL) :
				$status = false;
			else :
				$status = $status->{'status'};
			endif; 

			$message = new Message;
			$message->configmessage_id = $configmessage_id;
			$message->receiver_id = $academic_info[0];
			$message->mobile_no = $guardian_mobile;
			$message->status = $status;
			$message->save();

		endforeach;	

		$message = 'You have successfully sent sms to guardian';
		return Redirect::route('messaging.sendsms_guardian.index')
						->withMessage($message)
						->withId($configmessage_id);

	}


	public function store() {

		$data = Input::all();
		$validation = ConfigMessage::sendSmsValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		if(is_null(Input::get('academicinfo'))) :
			$error_message = 'You have not selected any student';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;

		$academic_infos = Input::get('academicinfo');

		$school = School::find(Session::get('school_id'));	
		
		if($school->sms_username == '' || $school->sms_username == NULL || $school->sms_password == '' || $school->sms_password == NULL) :
			$error_message = 'The school has not set sms username & password';
			return Redirect::back()->withInput()->withError_message($error_message);
		endif;	

		$config_message = new ConfigMessage;
		$config_message->type = 1;
		$config_message->sms_content = Input::get('message');
		$config_message->sms_count = Esm::getMessageCount(Input::get('message'));
		$config_message->save();

		$configmessage_id = $config_message->id;

		foreach($academic_infos as $academic_info) :

			$student_id = AcademicInfo::whereId($academic_info)->pluck('student_id');
			$student = Student::find($student_id);
            if(Guardian::where('student_id',$student_id)->count()>0)
            {
    			$guardian_mobile = $student->guardian->guardian_mobile;
    			if(isset($guardian_mobile)) :
    				$guardian_mobile=$guardian_mobile;
    			else :
    				$guardian_mobile = NULL;
    			endif;	
    
    			$status = json_decode(Esm::sendSMS($guardian_mobile, Input::get('message')));
    
    			if($status == NULL) :
    				$status = false;
    			else :
    				$status = $status->{'status'};
    			endif; 
    
    			$message = new Message;
    			$message->configmessage_id = $configmessage_id;
    			$message->receiver_id = $academic_info;
    			$message->mobile_no = $guardian_mobile;
    			$message->status = $status;
    			$message->save();
            }
            else
            {
                $message = new Message;
    			$message->configmessage_id = $configmessage_id;
    			$message->receiver_id = $academic_info;
    			$message->mobile_no = '';
    			$message->status = 0;
    			$message->save();
            }
		endforeach;	

		$message = 'You have successfully sent sms to guardian';
		return Redirect::route('messaging.sendsms_guardian.index')
						->withMessage($message)
						->withId($configmessage_id);

	}


	public function resend($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	
		
		$config_message = ConfigMessage::find($id);
		$failed_messages = Message::whereConfigmessage_id($id)->whereStatus(0)->get();

		if($failed_messages->count() > 0) :
			foreach($failed_messages as $failed_message) :

				$academicinfo_id = $failed_message->receiver_id;	

				$student_id = AcademicInfo::whereId($academicinfo_id)->pluck('student_id');
				$student = Student::find($student_id);

				if(isset($student->guardian->guardian_mobile)) :
					$guardian_mobile = $student->guardian->guardian_mobile;
				else :
					$guardian_mobile = NULL;
				endif;	

				$status = json_decode(Esm::sendSMS($guardian_mobile, $config_message->sms_content));

				if($status == NULL) :
					$status = false;
				else :
					$status = $status->{'status'};
				endif; 

				$the_failed_message = Message::find($failed_message->id);
				$the_failed_message->mobile_no = $guardian_mobile;
				$the_failed_message->status = $status;
				$the_failed_message->update();

			endforeach;
		endif;	

		$message = 'You have successfully resent to failed contacts';
		return Redirect::route('messaging.sendsms_guardian.show', $id)
						->withMessage($message);

	}



	public function show($id) {

		$exist = ConfigMessage::whereId($id)->count();

		if($exist == 0) :
			$error_message = 'There is no message sending record with this id';
			return Redirect::route('messaging.sendsms_guardian.index')->withError_message($error_message);
		endif;

		$config_message = ConfigMessage::find($id);
	$messages = Message::whereConfigmessage_id($id)->get();

		$title = 'Easy SchoolMate - Guardian SMS';
		$breadcrumb = 'messaging.sendsms_guardian.index:Guardian SMS|SMS Details';

		// get pagination page
		$count = ConfigMessage::where('id', '>=', $id)->count();
		$page = ceil($count/Esm::paginate());

		return View::make('messaging.sendsms.guardian.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withConfig_message($config_message)
					->withMessages($messages);		

	}


	// Teachers
	public function teacherIndex() {

		$title = 'Easy SchoolMate - Teachers SMS';
		$breadcrumb = 'messaging.sendsms_guardian.index:Teachers SMS|Dashboard';

		$config_messages = ConfigTeacherMsg::whereType(5)->orderBy('id', 'desc')->paginate(Esm::paginate());

		return View::make('messaging.sendsms.phonebook.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withConfig_messages($config_messages);
	}


	public function phoneBook() {

		$title = 'Easy SchoolMate - Send SMS To Teachers';
		$breadcrumb = 'messaging.sendsms_guardian.index:Teachers SMS|Send SMS To Teachers';

		$phonebooks = Phonebook::orderBy('id')->get();
		$phonebook_category_lists = ['' => 'Select category'] + PhonebookCategory::orderBy('id')->lists('name', 'id');
		$smstemplate_lists = ['' => 'Select SMS Template'] + SmsTemplate::orderBy('id')->lists('title', 'id');

		return View::make('messaging.sendsms.phonebook.phonebook')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withPhonebooks($phonebooks)
					->withPhonebook_category_lists($phonebook_category_lists)
					->withSmstemplate_lists($smstemplate_lists);
	}


	public function phoneBookSms_send()	{
		
		$data = Input::all();
		
		if(is_null(Input::get('academicinfo')) ) :
			$error_message = 'You have not selected any Teachers';
			return Redirect::back()->withError_message($error_message);
		endif;

		$teacher_infos = Input::get('academicinfo');
		$school = School::find(Session::get('school_id'));
		
		if($school->sms_username == '' || $school->sms_username == NULL || $school->sms_password == '' || $school->sms_password == NULL) :
			$error_message = 'The school has not set sms username & password';
			return Redirect::back()->withInput();
		endif;	

		$config_message = new ConfigTeacherMsg;
		$config_message->type = 5;
		$config_message->sms_content = Input::get('message');
		$config_message->sms_count = Esm::getMessageCount(Input::get('message'));
		$config_message->save();

		$configmessage_id = $config_message->id;
		foreach($teacher_infos as $teacher_info) :
		
			$teacher = Phonebook::find($teacher_info);
			$teacher_mobile = $teacher->mobile_no;
			
			if(isset($teacher_mobile)) :
				$teacher_mobile=$teacher_mobile;
			else :
				$teacher_mobile = NULL;
			endif;	

			$msg = Input::get('message');		
			$status = json_decode(Esm::sendSMS($teacher_mobile, $msg));
			if($status == NULL) :
				$status = false;
			else :
				$status = $status->{'status'};
			endif; 

			$message = new TeachersMessage;
			$message->config_teachermsg_id = $configmessage_id;
			$message->receiver_id = $teacher_info[0];
			$message->mobile_no = $teacher_mobile;
			$message->status = $status;
			$message->save();
		endforeach;	

		$message = 'You have successfully sent sms to teacher';
		return Redirect::route('messaging.sendsms_guardian.teacherindex')
						->withMessage($message)
						->withId($configmessage_id);
	}


	public function showPhonebook($id) {

		$exist = ConfigTeacherMsg::whereId($id)->count();

		if($exist == 0) :
			$error_message = 'There is no message sending record with this id';
			return Redirect::route('messaging.sendsms_guardian.teacherindex')->withError_message($error_message);
		endif;

		$config_message = ConfigTeacherMsg::find($id);
		$messages = TeachersMessage::whereConfig_teachermsg_id($id)->get();

		$title = 'Easy SchoolMate - Teachers SMS';
		$breadcrumb = 'messaging.sendsms_guardian.index:Teachers SMS|SMS Details';

		// get pagination page
		$count = ConfigTeacherMsg::where('id', '>=', $id)->count();
		$page = ceil($count/Esm::paginate());

		return View::make('messaging.sendsms.phonebook.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withConfig_message($config_message)
					->withMessages($messages);		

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

	    return Response::json(['success' => true, 'departments' => $departments,'exams' => $exams]);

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

	  return Response::json(['success' => true, 'sections' => $sections]);

	}	



	public function getFilterloadMessage($smstemplate_id) {

		$has_smstemplate = SmsTemplate::whereId($smstemplate_id)->count();

		if($has_smstemplate > 0) :
			$message = SmsTemplate::whereId($smstemplate_id)->pluck('content');
		endif;

		if($has_smstemplate == 0) :		
			$message = '';
		endif;	

		return Response::json(['success' => true, 'message' => $message]);

	}	



}