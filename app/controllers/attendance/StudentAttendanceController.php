<?php

class StudentAttendanceController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.attendance.dailypresent');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);
	}


	public function index() {

    $title = 'Easy SchoolMate - Attendance';
    $breadcrumb = 'attendance.dailypresent.index:Attendance|Dashboard';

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
	
		return View::make('attendance.dailyAttendance.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_years_list($academic_years_list)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withShift_lists($shift_lists);
  }


	public function create() {
		# code...
	}


	public function dailypresentEntry() {

		if(isset($_POST['classe_id'])) :
			$data = Input::all();
		endif;

		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));

		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$class_name = Classe::whereId($classe_id)->pluck('name');

		$department_id = Esm::filterInput('department_id', Input::get('department_id'));
		$department_name = Department::whereId($department_id)->pluck('name');

		$section_id = Esm::filterInput('section_id', Input::get('section_id'));
		$section_name = Section::whereId($section_id)->pluck('name');

		$shift_id = Esm::filterInput('shift_id', Input::get('shift_id'));
    $shift_name = Exam::whereId($shift_id)->pluck('name');

		if((Session::get('academic_year') == '') || (Session::get('classe_id') == '') || (Session::get('department_id') == '') || (Session::get('section_id') == '') || (Session::get('shift_id') == '')) :
		endif;

		$academic_infos = AcademicInfo::whereClasse_id($classe_id)
										->whereDepartment_id($department_id)
										->whereSection_id($section_id)
										->whereAcademic_year($academic_year)
										->whereShift_id($shift_id)
										->orderBy('roll')
										->get();

		$smslists = ['' => 'Select SMS',
									1 => 'Send SMS To Present Student',
									2 => 'Send SMS To Absent Student',
									3 => 'Send SMS To ALL',
									0 => 'Not Send SMS'];

		$title = 'Easy SchoolMate - Attendance Entry Form';
    $breadcrumb = 'attendance.dailypresent.index:Attendance Entry|Dashboard';

    return View::make('attendance.dailyAttendance.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id)
					->withShift_id($shift_id)
					->withAcademic_infos($academic_infos)
					->withSmslists($smslists);
	}


	public function store() {

		$data = Input::all();
		$academic_year = Input::get('academic_year');
		$classe_id = Input::get('classe_id');
		$department_id = Input::get('department_id');
		$section_id = Input::get('section_id');
		$shift_id = Input::get('shift_id');
		$sms_status = Input::get('sms_status');
		$sms_body_present = SmsContent::whereType('present')->first()->content;
		$sms_body_absent = SmsContent::whereType('absent')->first()->content;
		$attendMonth = date('F', strtotime(Input::get('created_date')));
		$attendDate = date('d', strtotime(Input::get('created_date')));
		$checkListAttend =  Input::get('academicinfo');

		$academic_infos = AcademicInfo::whereClasse_id($classe_id)
										->whereDepartment_id($department_id)
										->whereSection_id($section_id)
										->whereAcademic_year($academic_year)
										->whereShift_id($shift_id)
										->get();

		//$this_attendance = Attendance::whereAttendance_date(Input::get('created_date'))->whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSection_id($section_id);
		//$this_attendance->delete();
		$current_attendance = Esm::filterInput('academicinfo', Input::get('academicinfo'));
	  for ($i = 0; $i < count($current_attendance); $i++) { 
	    $presencetime = Input::get('present_time-'.$current_attendance[$i]); 
	    if ($presencetime == NULL) {
	      $error_message = 'For Student ID: '.$current_attendance[$i].' present time field is required';	    
				// return Redirect::back()->withError_message($error_message);
			}
	  }

		foreach ($academic_infos as $key => $value) {
			$message = '';
			$student_id = $value->student_id;
			$is_present = 0;
			$present_time = 0;
			$out_time = 0;
			$sendSMS_status = 0;
			$key = '';

			if (count($checkListAttend)>0)	{
				$key = array_search($value->id, $checkListAttend);					
			}
			if ($key>-1) {
				$is_present = 1;
			}

			if ($is_present != 0) {

				if (!empty(Input::get('present_time-'.$value->id))) {
					$present_time = Input::get('present_time-'.$value->id);
  			 	$is_present = 1;
				}
				else
				{
					$present_time = date('h:i');
					$is_present = 1;
				}

				if (!empty(Input::get('out_time-'.$value->id))) {
					$out_time = Input::get('out_time-'.$value->id);
				}
				else
				{
					$out_time = date('h:i');
				}
			}
			
			$student = Student::find($value->student_id);
			$guardian_mobile ="";
			try
			{
				$guardian_mobile= $student->guardian->guardian_mobile;
			}
			catch(Exception $e)
			{
			}

			if ($guardian_mobile != "") {
				if ($sms_status == 3) {
		
					$message = '';
					$sendSMS_status = 1;

					if ($is_present == 1)	{
						$message = $sms_body_present;
					}
					else
					{
						$message = $sms_body_absent;
					}
					$status = json_decode(Esm::sendSMS($guardian_mobile, $message));
				}

				if ($sms_status == 1) {

					$student = Student::find($value->student_id);
					$guardian_mobile = $student->guardian->guardian_mobile;
					$message = '';

					if ($is_present == 1)	{
						$message = $sms_body_present;
						$status = json_decode(Esm::sendSMS($guardian_mobile, $message));
						$sendSMS_status = 1;
					}
				}
			
				if ($sms_status == 2) {
					$student = Student::find($value->student_id);
					$guardian_mobile = $student->guardian->guardian_mobile;
					$message = '';

					if ($is_present == 0)	{
						$message = $sms_body_absent;
						$status = json_decode(Esm::sendSMS($guardian_mobile, $message));
						$sendSMS_status = 1;
					}
				}
			}

			$studentName = Student::find($value->student_id);
			
			// Insert Attendance Table
			$attendance = new Attendance;
			$attendance->academic_year = Input::get('academic_year');
			$attendance->class_roll = $value->roll;
			$attendance->student_id = $student_id;
			$attendance->student_name =$studentName->name;
			$attendance->classe_id = Input::get('classe_id');
			$attendance->department_id = Input::get('department_id');
			$attendance->section_id = Input::get('section_id');
			$attendance->shift_id = Input::get('shift_id');
			$attendance->entry_month = $attendMonth;
			$attendance->entry_date = $attendDate;
			$attendance->is_present = $is_present;
			$attendance->present_time = $present_time;
			$attendance->out_time = $out_time;
			$attendance->attendance_date = Input::get('created_date');
			$attendance->sms_status = $sendSMS_status;
			$attendance->sms_body = $message;
			$attendance->created_date = date('y-m-d');
			$attendance->save();
		}

		$message = 'You have successfully insert daily attendance';
		return Redirect::route('attendance.dailypresent.index')
						->withMessage($message);

	}


	public function dailyReportIndex() {

		$title = 'Easy SchoolMate - Attendance Daily Report';
    $breadcrumb = 'attendance.dailyreport.form:Attendance|Attendance Daily Report';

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
	
		return View::make('attendance.dailyAttendance.dailyReport')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_years_list($academic_years_list)
					->withClass_lists($class_lists);
	}


	public function dailyReportShow()	{

		if(isset($_POST['classe_id'])) :
			$data = Input::all();
		endif;

		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));
		$classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
        $from_date = Input::get('from_date');
        $to_date = Input::get('to_date');

		if((Session::get('academic_year') == '') || (Session::get('classe_id') == '') || (Session::get('department_id') == '') || (Session::get('section_id') == '') || (Session::get('shift_id') == '')) :
		endif;

		$attendance_infos = Attendance::whereClasse_id($classe_id)
										->whereAcademic_year($academic_year)
										->where('attendance_date','>=',$from_date)
										->where('attendance_date','<=',$to_date)
										->orderBy('attendance_date','desc')
										->orderBy('class_roll','asc')
										->get();
		$attendance_info_status_present = Attendance::whereClasse_id($classe_id)
										->whereAcademic_year($academic_year)
										->where('attendance_date','>=',$from_date)
										->where('attendance_date','<=',$to_date)
										->where('attendance_date','<=',$to_date)
										->where('attendances.is_present','!=',0)
										->orderBy('attendance_date','desc') 
										->orderBy('class_roll','asc')
										->count();								
       $attendance_info_status_absent = Attendance::whereClasse_id($classe_id)
										->whereAcademic_year($academic_year)
										->where('attendance_date','>=',$from_date)
										->where('attendance_date','<=',$to_date)
										->where('attendance_date','<=',$to_date)
										->where('attendances.is_present','=',0)
										->orderBy('attendance_date','desc') 
										->orderBy('class_roll','asc')
										->count();								
       $attendance_info_status_late = Attendance::whereClasse_id($classe_id)
										->whereAcademic_year($academic_year)
										->where('attendance_date','>=',$from_date)
										->where('attendance_date','<=',$to_date)
										->where('attendance_date','<=',$to_date)
										->where('attendances.is_present','=',2)
										->orderBy('attendance_date','desc') 
										->orderBy('class_roll','asc')
										->count();
        $attendance_info_status_sendsms = Attendance::whereClasse_id($classe_id)
										->whereAcademic_year($academic_year)
										->where('attendance_date','>=',$from_date)
										->where('attendance_date','<=',$to_date)
										->where('attendance_date','<=',$to_date)
										->orderBy('attendance_date','desc') 
										->orderBy('class_roll','asc')
										->sum('sms_status');		

       
		$title = 'Easy SchoolMate - Attendance Entry Form';
        $breadcrumb = 'attendance.dailypresent.index:Attendance Entry|Dashboard';

        return View::make('attendance.dailyAttendance.showDailyReport')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withFrom_date($from_date)
					->withTo_date($to_date)
					->withAttendance_info_status_present($attendance_info_status_present)	
					->withAttendance_info_status_absent($attendance_info_status_absent)
					->withAttendance_info_status_late($attendance_info_status_late)
				    ->withAttendance_info_status_sendsms($attendance_info_status_sendsms)
					->withAttendance_infos($attendance_infos);
	}
	

	public function getDownload() {
 
		$academic_year = Esm::filterInput('academic_year', Input::get('academic_year'));
        $classe_id = Esm::filterInput('classe_id', Input::get('classe_id'));
		$from_date = Esm::filterInput('from_date', Input::get('from_date'));
		$to_date = Esm::filterInput('to_date', Input::get('to_date'));

        $attendance_infos = Attendance::whereClasse_id($classe_id)
										->whereAcademic_year($academic_year)
										->where('attendance_date','>=',$from_date)
										->where('attendance_date','<=',$to_date)
										->orderBy('attendance_date','desc')
										->orderBy('student_name','asc')
										->get();
										
        $attendance_info_status_present = Attendance::whereClasse_id($classe_id)
										->whereAcademic_year($academic_year)
										->where('attendance_date','>=',$from_date)
										->where('attendance_date','<=',$to_date)
										->where('attendance_date','<=',$to_date)
										->where('attendances.is_present','!=',1)
										->orderBy('attendance_date','desc') 
										->orderBy('student_name','asc')
										->count();								
        $attendance_info_status_absent = Attendance::whereClasse_id($classe_id)
										->whereAcademic_year($academic_year)
										->where('attendance_date','>=',$from_date)
										->where('attendance_date','<=',$to_date)
										->where('attendance_date','<=',$to_date)
										->where('attendances.is_present','=',0)
										->orderBy('attendance_date','desc') 
										->orderBy('student_name','asc')
										->count();								
        $attendance_info_status_late = Attendance::whereClasse_id($classe_id)
										->whereAcademic_year($academic_year)
										->where('attendance_date','>=',$from_date)
										->where('attendance_date','<=',$to_date)
										->where('attendance_date','<=',$to_date)
										->where('attendances.is_present','=',2)
										->orderBy('attendance_date','desc') 
										->orderBy('student_name','asc')
										->count();								
     				
       
        $attendance_info_status_sendsms = Attendance::whereClasse_id($classe_id)
										->whereAcademic_year($academic_year)
										->where('attendance_date','>=',$from_date)
										->where('attendance_date','<=',$to_date)
										->where('attendance_date','<=',$to_date)
										->orderBy('attendance_date','desc') 
										->orderBy('student_name','asc')
										->count();
										
    $school = School::whereId(Session::get('school_id'))->first();

    include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
   	$mpdf = new mPDF();
   	$mpdf->allow_charset_conversion = true;
    $mpdf->charset_in = 'UTF-8';
    $mpdf->defaultfooterline = false;
    // $mpdf->setFooter('Page No {PAGENO} of {nb}');
    $mpdf->SetHTMLFooter('<table width="100%" style="vertical-align: bottom; font-family: serif; 
	    font-size: 8pt; color: #000000; font-weight: bold; font-style: italic;">
		    <tr>
	        <td width="50%">Powered By raj-IT</td>
	        <td width="50%" align="right">Page No {PAGENO} of {nbpg}</td>			        
		    </tr>
			</table>');
    $mpdf->WriteHTML(View::make('attendance.dailyAttendance.reportPdf')->withAttendance_infos($attendance_infos)->withSchool($school)->withAttendance_info_status_present($attendance_info_status_present)	
					->withAttendance_info_status_absent($attendance_info_status_absent)->withAttendance_info_status_late($attendance_info_status_late)->withAttendance_info_status_sendsms($attendance_info_status_sendsms));
   	$mpdf->Output('daily-report.pdf', 'D');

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


	public function getCsv() {

		$title = 'Easy SchoolMate - Attendance Entry Form - CSV';
		$breadcrumb = 'attendance.dailypresent.index:Admission|Attendance Entry Form - CSV';

		// Academic Year dropdown list
		$academic_years_list = [];
		$academic_years_list[''] = 'Select academic year';		
		$current_year = date('Y');
		$initial_year = $current_year - 1;
		$final_year = $current_year + 1;

		foreach(range($initial_year, $final_year) as $index) :
			$academic_years_list[$index] = $index;
		endforeach;

		$smslists = ['' => 'Select SMS',
									1 => 'Send SMS To Present Student',
									2 => 'Send SMS To Absent Student',
									3 => 'Send SMS To ALL',
									0 => 'Not Send SMS'];

		// Class Lists
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name','id');

		return View::make('attendance.dailyAttendance.create-csv')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_years_list($academic_years_list)
					->withClass_lists($class_lists)
					->withSmslists($smslists);
	}


	public function postCsv() {

		return 1;


		$data = Input::all();

		if(Input::hasFile('csv_file')) :

			$file = Input::file('csv_file');
			$extension = $file->getClientOriginalExtension();

			if(strtolower($extension) == 'csv') :

				$classe_id = Input::get('classe_id');
				$department_id = 0;
				$section_id = 0;
				$shift_id = 0;
				$academic_year = Input::get('academic_year');
				$sms_status = Input::get('sms_status');
				$sms_present = SmsContent::whereType('present')->first()->content;
				$sms_absent = SmsContent::whereType('absent')->first()->content;
				$attendance_date = Input::get('attendance_date');

				$academic_infos = AcademicInfo::whereClasse_id($classe_id)
												->whereAcademic_year($academic_year)
												->get();

				$attendMonth = date("m",strtotime($attendance_date)); // date('F', strtotime(date('y-m-d')));
				$attendDate = date("d",strtotime($attendance_date));

				ini_set("auto_detect_line_endings", true);
				$tmp_file = $file->getRealPath();
				$handle = fopen($tmp_file, 'r');
				$csv_rolls = [];

				$row = 1;

				$checkAttendence = Attendance::whereClasse_id($classe_id)
								->whereAcademic_year($academic_year)
								->where('attendance_date','=',$attendance_date)
								->get();

				if(count($checkAttendence)>0)	{
					$this_attendance = Attendance::whereClasse_id($classe_id)
														->whereAcademic_year($academic_year)
														->where('attendance_date','=',$attendance_date);
					$this_attendance->delete();
				}
				while(($fileop = fgetcsv($handle, 1000,",")) !== FALSE ) :
					if($row != 1):
						$biometric_id = $fileop[1];
						$guardian_mobile = $fileop[2];
						$student_name = $fileop[3];
						$present_time = 0;
						$absent = 'FALSE';
						$roll = 0;
						$student_id = 0;
						$is_present = 1;
						$sendSMS_status = 0;
						$message = '';

						if(!empty($fileop[9])) {
							$present_time = $fileop[9];
						}

						$out_time = 0;
						if(!empty($fileop[10]))	{
							$out_time = $fileop[10];
						}
						if(!empty($fileop[15]))	{
							$absent = $fileop[15];
							if($absent == 'TRUE') {
								$is_present = 0;
							}
						}
					 
						$student_id=0;
						$student_ids = Biometric::whereBiometrics_id($biometric_id)->get();
						if (count($student_ids) > 0) {
							$academic_info_student = AcademicInfo::whereClasse_id($classe_id)
																		->whereAcademic_year($academic_year)
																		->whereStudent_id($student_ids[0]->student_id)
																		->first();
							$student_id=$student_ids[0]->student_id;
							$roll = $academic_info_student->roll;
						}

						if(empty($guardian_mobile) && $student_id != 0)	{
								$student = Student::find($student_id);
								$guardian_mobile = $student->guardian->guardian_mobile;
							}

						if(!empty($guardian_mobile)) {
						
							if(substr($guardian_mobile, 0, 1)!= 0)
							{
								$guardian_mobile = '0'.$guardian_mobile;
							}
							
							if ($sms_status == 3) {
								$message = '';
								$sendSMS_status = 1;

								if ($is_present == 1)	{
									$message = $sms_present;
								}
								else
								{
									$message = $sms_absent;
								}
								$status = json_decode(Esm::sendSMS($guardian_mobile, $message));
							}
							if ($sms_status == 1) {
								$message = '';

								if ($is_present == 1)	{
									$message = $sms_present;
									$status = json_decode(Esm::sendSMS($guardian_mobile, $message));
									$sendSMS_status = 1;
								}
							}
							if ($sms_status == 2) {
								$message = '';

								if ($is_present == 0)	{
									$message = $sms_absent;
									$status = json_decode(Esm::sendSMS($guardian_mobile, $message));
									$sendSMS_status = 1;
								}
							}
						}

					$attendance = new Attendance;
					$attendance->academic_year = $academic_year;
					$attendance->class_roll = $roll;
					$attendance->student_id = $student_id;
					$attendance->biometrics_id = $biometric_id;
					$attendance->mobileno = $guardian_mobile;
					$attendance->student_name = $student_name;
					$attendance->classe_id = $classe_id;
					$attendance->department_id = 0;
					$attendance->section_id = 0;
					$attendance->shift_id = 0;
					$attendance->entry_month = $attendMonth;
					$attendance->entry_date = $attendDate;
					$attendance->is_present = $is_present;
					$attendance->present_time = $present_time;
					$attendance->out_time = $out_time;
					$attendance->attendance_date = $attendance_date;
					$attendance->sms_status = $sendSMS_status;
					$attendance->sms_body = $message;
					$attendance->created_date = date('y-m-d');
					$attendance->save();

					endif;
					/*if($row != 1)	:
						$student_id = $fileop[0];
						if(!ctype_digit($student_id)) :
							$error_message = 'The Student id must be an integer. Problem find out in row no ' . $row;
							return Redirect::back()->withError_message($error_message);
						endif;
						if($fileop[1] == "") :						
							$error_message = 'You can not blank present time filed ' . $row;
							return Redirect::back()->withError_message($error_message);
						endif;
					endif;*/
					$row++;
				endwhile;

				$message = 'You have successfully insert daily attendance';
				return Redirect::route('attendance.dailypresent.csv')->withMessage($message);

			else :

				$error_message = 'Only CSV file type is acceptable';
				return Redirect::back()->withError_message($error_message);

			endif;
		
		else :

			$error_message = 'You have not selected any file';
			return Redirect::back()->withError_message($error_message);

		endif;

	}


	public function isStudentExist($studentID, $tmp_file) {

		$handle = fopen($tmp_file, 'r');
		while(($fileop = fgetcsv($handle, 1000,",")) !== FALSE ) :

			if($studentID == $fileop[0]) {
				fclose($handle);
				return 1;
			}

		endwhile;
		fclose($handle);
		return 0;
	}


	public function find_present_time_fromcsv($studentID, $tmp_file) {

		$handle = fopen($tmp_file, 'r');
		while(($fileop = fgetcsv($handle, 1000,",")) !== FALSE ) :

				if($studentID == $fileop[0]) {
					$present_time = $fileop[1];
					fclose($handle);
					return $present_time;
				}

		endwhile;
		fclose($handle);
		return 0;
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


	public function csvDefault() {

		$file_path = public_path() . '/csv/attendance-default.csv';
		return Response::download($file_path);

	}

}

?>