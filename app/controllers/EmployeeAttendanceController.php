<?php

class EmployeeAttendanceController extends \BaseController {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		$title = 'Easy SchoolMate - Employee Attendance';
		$breadcrumb = 'Index';

		$attendances = HRMEmpAttendance::orderBy('id','desc')->paginate(Esm::paginate());
		$employee_count = HRMEmployee::all()->count();
		return View::make('hrm.attendance.index')
					->withAttendances($attendances)
					->withEmployee_count($employee_count)
					->withTitle($title)
					->withBreadcrumb($breadcrumb);

	}


	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{
		$date=Input::get('date');

		$attendance_count=HRMEmpAttendance::where('date',$date)->count();
		if($attendance_count>0){
			$error_message = 'Already Taken';
			return Redirect::route('hrm.attendance.search')->withError_message($error_message);
		}
		else{
			$title = 'Easy SchoolMate - Employee Attendance Create';
			$breadcrumb = 'Create';
	
			$employees = HRMEmployee::all();
	
			return View::make('hrm.attendance.create')
					->withEmployees($employees)
					->withTitle($title)
					->withDate($date)
					->withBreadcrumb($breadcrumb);
		}
	}


	/**
	 * Store a newly created resource in storage.
	 *
	 * @return Response
	 */
	public function store()
	{
		$date=Input::get('date');
		$employees=Input::get('employees');

		$emp_attendance=new HRMEmpAttendance;
		$emp_attendance->date=$date;
		$emp_attendance->save();

		foreach($employees as $key=>$value){

			$emp_attendance_detail=new HRMEmpAttendanceDetail;
			$emp_attendance_detail->hrm_emp_attendance_id=$emp_attendance->id;
			$emp_attendance_detail->hrm_employee_id=$value;
			$emp_attendance_detail->date=$date;
			$emp_attendance_detail->in_time=Input::get('in_time_'.$value);
			$emp_attendance_detail->out_time=Input::get('out_time_'.$value);
			$emp_attendance_detail->save();
		}
		$message = 'Attendance has been save successfully!';
		return Redirect::route('hrm.attendance.index')->withMessage($message);


	}


	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function show($id)
	{
		//
	}


	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function edit($id)
	{
		$title = 'Easy SchoolMate - Employee Attendance Edit';
			$breadcrumb = 'Edit';
			
			$employees = HRMEmployee::all();
			$attendance = HRMEmpAttendance::find($id);
			$attendance_details = HRMEmpAttendanceDetail::where('hrm_emp_attendance_id',$id)->get();
	
			return View::make('hrm.attendance.edit')
					->withEmployees($employees)
					->withAttendance($attendance)
					->withTitle($title)
					->withAttendance_details($attendance_details)
					->withBreadcrumb($breadcrumb);
	}


	/**
	 * Update the specified resource in storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function update($id)
	{
		HRMEmpAttendance::find($id)->delete();
		HRMEmpAttendanceDetail::where('hrm_emp_attendance_id',$id)->delete();

		$date=Input::get('date');
		$employees=Input::get('employees');

		$emp_attendance=new HRMEmpAttendance;
		$emp_attendance->date=$date;
		$emp_attendance->save();

		foreach($employees as $key=>$value){

			$emp_attendance_detail=new HRMEmpAttendanceDetail;
			$emp_attendance_detail->hrm_emp_attendance_id=$emp_attendance->id;
			$emp_attendance_detail->hrm_employee_id=$value;
			$emp_attendance_detail->date=$date;
			$emp_attendance_detail->in_time=Input::get('in_time_'.$value);
			$emp_attendance_detail->out_time=Input::get('out_time_'.$value);
			$emp_attendance_detail->save();
		}

		$message = 'Attendance has been updated successfully!';
		return Redirect::route('hrm.attendance.index')->withMessage($message);

	}


	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function destroy($id)
	{
		HRMEmpAttendance::find($id)->delete();
		HRMEmpAttendanceDetail::where('hrm_emp_attendance_id',$id)->delete();
		$message = 'Attendance has been deleted successfully!';
		return Redirect::route('hrm.attendance.index')->withMessage($message);

	}
	public function search()
	{
		$title = 'Easy SchoolMate - Employee Attendance Search';
		$breadcrumb = 'Search';


		return View::make('hrm.attendance.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);


	}
	public function report_search()
	{
		$title = 'Easy SchoolMate - Employee Attendance Report';
		$breadcrumb = 'Search';


		return View::make('hrm.attendance.report-form')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);


	}
	public function search_show()
	{
		$title = 'Easy SchoolMate - Employee Attendance Report';
		$breadcrumb = 'Search Show';
		$from_date=Input::get('from_date');
		$to_date=Input::get('to_date');
		$day_count=HRMEmpAttendance::whereBetween('date',[$from_date,$to_date])->count();
		$results=HRMEmpAttendanceDetail::whereBetween('date',[$from_date,$to_date])->groupBy('hrm_employee_id')
		->selectRaw('count(*) as total, hrm_employee_id')
		->get();
		return View::make('hrm.attendance.report_show')
					->withTitle($title)
					->withResults($results)
					->withFrom_date($from_date)
					->withTo_date($to_date)
					->withDay_count($day_count)
					->withBreadcrumb($breadcrumb);


	}
	public function report_download()
	{
		$from_date=Input::get('from_date');
		$to_date=Input::get('to_date');
		$data['from_date']=Input::get('from_date');
		$data['to_date']=Input::get('to_date');
		$data['day_count']=HRMEmpAttendance::whereBetween('date',[$from_date,$to_date])->count();
		$data['results']=HRMEmpAttendanceDetail::whereBetween('date',[$from_date,$to_date])->groupBy('hrm_employee_id')
		->selectRaw('count(*) as total, hrm_employee_id')->get();
		

				   include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
				   $mpdf = new mPDF('c', 'A4-P');
				   $mpdf->allow_charset_conversion = true;
				   $mpdf->charset_in = 'UTF-8';
					
				   $mpdf->WriteHTML(View::make('hrm.attendance.report_download',$data));
			   
			   
				   $mpdf->Output('attendance.pdf', 'D');
				   
			   


	}





}
