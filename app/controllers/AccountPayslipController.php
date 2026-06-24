<?php

class AccountPayslipController extends \BaseController {

	public function __construct() {

		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.inventory.cost');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);	
	
	}
	public function index()
	{
		$title = 'Easy SchoolMate - Account Payslip Management';
		$breadcrumb = 'account.account_payslip.index:Account|Dashboard';
		//$payslip_all=AccountPayslip::orderBy('id','desc')->paginate(Esm::paginate());		
		$payslip_all=AccountPayslip::orderBy('id','desc')->get();		
	
		return View::make('account.payslip.index')
			->withTitle($title)
			->withPayslip_all($payslip_all)
			->withBreadcrumb($breadcrumb);
	}


	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{

		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name', 'id');
		$payslip_type = ['' => '--Please Select--'] + AccountPayslipType::orderBy('id')->lists('name', 'id');

		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name','id');
		$section_lists = ['' => 'Select section'] + Section::orderBy('id')->lists('name','id');
		$shift_lists = ['' => 'Select shift'] + Shift::orderBy('id')->lists('name','id');;
		// Academic Year dropdown list
		$academic_years_list = [];
		$academic_years_list[''] = 'Select academic year';
		$current_year = date('Y');
		$initial_year = $current_year - 1;
		$final_year = $current_year + 1;

		foreach(range($initial_year, $final_year) as $index) :
			$academic_years_list[$index] = $index;
		endforeach;

		return View::make('account.payslip.create')
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withShift_lists($shift_lists)
					->withPayslip_type($payslip_type)
					->withAcademic_years_list($academic_years_list);

	}


	/**
	 * Store a newly created resource in storage.
	 *
	 * @return Response
	 */
	public function store()
	{

		$data = Input::all();
		$validation = AccountPayslip::Validate($data);

		if($validation->fails()) :
			return Redirect::back()->withErrors($validation);
		endif;
		$name=Input::get('name');
		$payslip_type=Input::get('payslip_type');
		$academic_year=Input::get('academic_year');
		$classe_id=Input::get('classe_id');
		$department_id = Input::get('department_id');
		$section_id = Input::get('section_id');
		$shift_id = Input::get('shift_id');
		
		$payslip_count=AccountPayslip::where('payslip_type',$payslip_type)
		->where('classe_id',$classe_id)
		->where('department_id',$department_id)
		->where('academic_year',$academic_year)
		->count();
		if($payslip_count>0){
			$message = 'Pay-slip already exists !';
			return Redirect::back()->withError_message($message);

		}


		$payslip=new AccountPayslip;
		$payslip->name=$name;
		$payslip->payslip_type=$payslip_type;
		$payslip->classe_id=$classe_id;
		$payslip->department_id = $department_id;
		$payslip->section_id = $section_id;
		$payslip->shift_id = $shift_id;

		$payslip->academic_year=$academic_year;
		$payslip->save();

		$message = 'You have successfully create a new Payslip';
		return Redirect::route('account.account_payslip.index')
						->withMessage($message);
	}


	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function show($id)
	{
		$count=AccountStudentFee::where('payslip_id',$id)->count();
		if($count>0){
			$message = 'You can not edit this payslip because this payslip has been assigned to students';
			return Redirect::back()->withError_message($message);
		}

		$payslip = AccountPayslip::find($id);
		$sectors=AccountSector::all();

		return View::make('account.payslip.show')
					
					->withSectors($sectors)
					->withPayslip($payslip);
	}


	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function edit($id)
	{
		$count=AccountStudentFee::where('payslip_id',$id)->count();
		if($count>0){
			$message = 'You can not edit this payslip because this payslip has been assigned to students';
			return Redirect::back()->withError_message($message);
		}
		$payslip_type = ['' => '--Please Select--'] + AccountPayslipType::orderBy('id')->lists('name', 'id');
		$class_lists = ['' => 'Select class'] + Classe::orderBy('id')->lists('name', 'id');

		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name','id');
		$section_lists = ['' => 'Select section'] + Section::orderBy('id')->lists('name','id');
		$shift_lists = ['' => 'Select shift'] + Shift::orderBy('id')->lists('name','id');;

		// Academic Year dropdown list
		$academic_years_list = [];
		$academic_years_list[''] = 'Select academic year';
		$current_year = date('Y');
		$initial_year = $current_year - 1;
		$final_year = $current_year + 1;

		foreach(range($initial_year, $final_year) as $index) :
			$academic_years_list[$index] = $index;
		endforeach;
		$payslip = AccountPayslip::find($id);

		$title = 'Easy SchoolMate - Edit Account Payslip';
		$breadcrumb = 'account.account_payslip.edit:Edit| Account Payslip';
		return View::make('account.payslip.edit')
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withSection_lists($section_lists)
					->withShift_lists($shift_lists)
					->withPayslip_type($payslip_type)

					->withAcademic_years_list($academic_years_list)
					->withPayslip($payslip);
	}


	/**
	 * Update the specified resource in storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function update($id)
	{
		$data = Input::all();
		$validation = AccountPayslip::Validate($data);

		if($validation->fails()) :
			return Redirect::back()->withErrors($validation);
		endif;

		$name=Input::get('name');
		$academic_year=Input::get('academic_year');
		$classe_id=Input::get('classe_id');
		$department_id = Input::get('department_id');
		$section_id = Input::get('section_id');
		$shift_id = Input::get('shift_id');


		$payslip=AccountPayslip::find($id);
		$payslip->name=$name;
		$payslip->classe_id=$classe_id;
		$payslip->department_id = $department_id;
		$payslip->section_id = $section_id;
		$payslip->shift_id = $shift_id;

		$payslip->academic_year=$academic_year;
		$payslip->update();

		$message = 'You have successfully update a new Payslip';
		return Redirect::route('account.account_payslip.index')
						->withMessage($message);
	}


	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function destroy($id)
	{
		//
	}


	public function sector_assign()
	{
		$payslip_id=Input::get('payslip_id');
		$amounts=Input::get('amount');
		$sectors=Input::get('sector');
		

		if(!empty($sectors)){
			$count_sector=AccountPayslipAccountSector::where('account_payslip_id',$payslip_id)->count();
			if($count_sector>0){
				AccountPayslipAccountSector::where('account_payslip_id',$payslip_id)->delete();
			}
			foreach($sectors as $key=>$value){
				$payslip_sector=new AccountPayslipAccountSector;
				$payslip_sector->account_payslip_id=$payslip_id;
				$payslip_sector->account_sector_id=$value;
				
				$payslip_sector->amount=Input::get('amount_'.$value);
				$payslip_sector->save();
			}

			$message = 'You have successfully assigned chart of account';
			return Redirect::route('account.account_payslip.index')
							->withMessage($message);
	
		}
		else{
			$message = 'Please Select at least one chart of account';
			return Redirect::route('account.account_payslip.index')
							->withError_message($message);
		}
		//$payslip->sectors()->attach($sector_id,['amount'=>$amount[0]]);
	}

	public function show_student_payslip_asign($payslip_id){
		$amount=AccountPayslipAccountSector::where('account_payslip_id',$payslip_id)->sum('amount');
			
			if($amount==0){
				$message = 'Please Assign Chart of Account!';
				return Redirect::back()->withError_message($message);
			}



		$payslip=AccountPayslip::find($payslip_id);

		$academic_students=AcademicInfo::where('classe_id',$payslip->classe_id)
		->where('department_id',$payslip->department_id)
		->where('section_id',$payslip->section_id)
		->where('shift_id',$payslip->shift_id)
		->where('academic_year',$payslip->academic_year)
		->orderBy('roll')
		->get();

		

		return View::make('account.payslip.student_assign')
					->withAcademic_students($academic_students)
					->withPayslip($payslip)
					;



		
	}




	public function generate()
	{

		$id=Input::get('payslip_id');

		$amount=AccountPayslipAccountSector::where('account_payslip_id',$id)->sum('amount');
			
			if($amount==0){
				$message = 'Please Assign Chart of Account!';
				return Redirect::back()->withError_message($message);
			}
		
		$academicinfo_students_id=Input::get('academicinfo');
		if(!isset($academicinfo_students_id)){
			$message = 'Please select at least one student.';
			return Redirect::back()->withError_message($message);
		}
		// return $academicinfo_id;

		$account_student_fee_students_id=AccountStudentFee::where('payslip_id',$id)
    	->groupBy('student_id')->lists('student_id');

		$result = array_diff($academicinfo_students_id, $account_student_fee_students_id);
		$arr1=[1,2,3,4,5];
		$arr2=[1,2,3,4,5];
		//$result = array_diff($arr1, $arr2);
		//return $result;

		if(!isset($result)){
			$message = 'New student not found.';
			return Redirect::back()->withError_message($message);
		}
		
		$payslip=AccountPayslip::find($id);

		$students=AcademicInfo::where('classe_id',$payslip->classe_id)
		->where('department_id',$payslip->department_id)
		->where('section_id',$payslip->section_id)
		->where('shift_id',$payslip->shift_id)
		->where('academic_year',$payslip->academic_year)
		->whereIn('student_id',$result)
		->get();
		
		if($payslip->payslip_type==1){
			$exams=Exam::all();
			foreach($students as $student){
				foreach($exams as $exam){
					$studentFee=new AccountStudentFee;
					$studentFee->student_id=$student->student_id;
					$studentFee->payslip_id=$id;
					$studentFee->academic_year=$payslip->academic_year;
					$studentFee->amount=$amount;
					$studentFee->exam=$exam->id;
					$studentFee->save();
				}
			}
			$payslip->status=0;
			$payslip->update();
			$message = 'You have successfully assigned this payslip to all students.';
			return Redirect::back()->withMessage($message);

		}


		elseif($payslip->payslip_type==2){
			$months=Month::all();
			foreach($students as $student){
				foreach($months as $month){
					$studentFee=new AccountStudentFee;
					$studentFee->student_id=$student->student_id;
					$studentFee->payslip_id=$id;
					$studentFee->academic_year=$payslip->academic_year;
					$studentFee->amount=$amount;
					$studentFee->month=$month->id;
					$studentFee->save();
				}
			}

			$payslip->status=0;
			$payslip->update();
			$message = 'You have successfully assigned this payslip to all students.';
			return Redirect::back()->withMessage($message);
		}
		elseif($payslip->payslip_type==3){
			
			foreach($students as $student){
					$studentFee=new AccountStudentFee;
					$studentFee->student_id=$student->student_id;
					$studentFee->payslip_id=$id;
					$studentFee->academic_year=$payslip->academic_year;
					$studentFee->amount=$amount;
					$studentFee->save();
			}

			$payslip->status=0;
			$payslip->update();
			$message = 'You have successfully assigned this payslip to all students.';
			return Redirect::back()->withMessage($message);
		}
	}

	public function student_show($payslip_id){
		
		$payslip=AccountPayslip::find($payslip_id);
		$account_student_fees=AccountStudentFee::where('payslip_id',$payslip_id)
    	->groupBy('student_id')
		//->selectRaw("SUM(amount) as total")
		->selectRaw('*, sum(amount) as total')
		->get();
		return View::make('account.payslip.show_student')
					->withAccount_student_fees($account_student_fees)
					->withPayslip($payslip);
	}
	public function student_download($payslip_id){
		$data['payslip']=AccountPayslip::find($payslip_id);
		$data['account_student_fees']=AccountStudentFee::where('payslip_id',$payslip_id)
    	->groupBy('student_id')
		//->selectRaw("SUM(amount) as total")
		->selectRaw('*, sum(amount) as total')
		->get();

		include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
		$mpdf = new mPDF('utf-8', array(210,297));
   
		$mpdf->AddPageByArray([
		   'margin-left' => '15',
		   'margin-right' => '5',
		   'margin-top' => '10',
		   'margin-bottom' => '5',
	   ]);
   
	   $mpdf->allow_charset_conversion = true;
	   $mpdf->charset_in = 'UTF-8';
	   $mpdf->WriteHTML(View::make('account.payslip.download',$data));   
	   $mpdf->Output('payslip_status.pdf', 'D');
	}


	public function department_filter($classe_id){
			
	
	return Response::json(['success' => true, 'departments' => $classe_id]);
	$departments = Department::join('classe_department', 'classe_department.department_id', '=', 'departments.id')
	->where(function($query) use ($classe_id) {
	
		if(isset($classe_id) && $classe_id != '') :
			$query->whereClasse_id($classe_id);
		endif;	
	
	})->select('departments.*')->orderBy('id')->lists('name', 'id');
	return Response::json(['success' => true, 'departments' => $departments]);
	}


}
