<?php

class AccountFeeCollectionController extends \BaseController {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		$title = 'Easy SchoolMate - Account Fee Collection Management';
		$breadcrumb = 'account.account_fee_collection.index:Account|Dashboard';
		//$all_student_fee=AccountStudentFeeMaster::orderBy('id','desc')->paginate(Esm::paginate());		
		$all_student_fee=AccountStudentFeeMaster::orderBy('id','desc')->get();		
	
		return View::make('account.fee_collection.index')
			->withTitle($title)
			->withAll_student_fee($all_student_fee)
			->withBreadcrumb($breadcrumb);
	}


	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{
		$title = 'Easy SchoolMate - Fee Collection Form';
		$breadcrumb = 'account.account_fee_collection.index:Account|Fee Collection Form';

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
		$payslip_lists = ['' => 'Select payslip'] + AccountPayslip::orderBy('id')->lists('name','id');
		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name','id');
		//$department_lists = ['' => 'Select department'];
	
		return View::make('account.fee_collection.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_years_list($academic_years_list)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withPayslip_lists($payslip_lists);
	}


	/**
	 * Store a newly created resource in storage.
	 *
	 * @return Response
	 */
	public function store()
	{
		
		$academic_year=Input::get('academic_year');
		$classe_id=Input::get('classe_id');
		$department_id=Input::get('department');
		$payslip_id=Input::get('payslip_id');
		$payslip_type=Input::get('payslip_type');
		$roll=Input::get('roll');
		$total=Input::get('total');
		$comment=Input::get('comment');
		$lateFee=Input::get('lateFee');
		$student_id=Input::get('student_id');
		$sectors=Input::get('sector');
		$months=Input::get('months');



		if(!isset($months)){
				$error=[
				'1'=>'Please Select Exam',
				'2'=>'Please Select at least one month',
				'3'=>'Please Select Year'
				]	;		
				$message = $error[$payslip_type];
			return Redirect::route('account.account_fee_collection.index')->withError_message($message);
		}

		$account_sectors=AccountPayslipAccountSector::where('account_payslip_id',$payslip_id)->get();
			
		$account_student_fee_master=new AccountStudentFeeMaster;
		$account_student_fee_master->academic_year=$academic_year;
		$account_student_fee_master->classe_id=$classe_id;
		$account_student_fee_master->student_id=$student_id;
		$account_student_fee_master->roll=$roll;
		$account_student_fee_master->department=$department_id;
		$account_student_fee_master->payslip_id=$payslip_id;
		if($account_sectors->sum('amount')==$total){
			$account_student_fee_master->amount=$account_sectors->sum('amount')*count($months);
		}
		else{
			$account_student_fee_master->amount=$total*count($months);
		}
		$account_student_fee_master->comment=$comment;
		$account_student_fee_master->date=date('Y-m-d');
		$account_student_fee_master->save();

		$payslip=AccountPayslip::find($payslip_id);
		foreach($months as $key=>$value){
			if($payslip->payslip_type==1){


				$studentFee=AccountStudentFee::where('student_id',$student_id)
				->where('payslip_id',$payslip_id)
				->where('academic_year',$academic_year)
				->where('exam',$value)
				->first();

			}
			elseif($payslip->payslip_type==2){
				$studentFee=AccountStudentFee::where('student_id',$student_id)
				->where('payslip_id',$payslip_id)
				->where('academic_year',$academic_year)
				->where('month',$value)
				->first();
			}
			elseif($payslip->payslip_type==3){
				$studentFee=AccountStudentFee::where('student_id',$student_id)
				->where('payslip_id',$payslip_id)
				->where('academic_year',$academic_year)
				->first();
			}

			$studentFee->account_student_fee_master_id=$account_student_fee_master->id;
			if($account_sectors->sum('amount')!=$total){
				$studentFee->receive_amount=$total;
				$studentFee->status=1;
				$studentFee->date=date("Y-m-d");
				$studentFee->update();

				foreach($sectors as $key=>$value){
				$transaction=new AccountTransactionLedger;
				$transaction->sector_id=$value;
				$transaction->credit=Input::get('amount_'.$value);
				$transaction->student_fees_id=$studentFee->id;
				$transaction->student_fee_sector_id=$value;
				$transaction->account_student_fee_master_id=$account_student_fee_master->id;
				$transaction->student_fee_sector_id=$value;
				$transaction->date=date("Y-m-d");

				$transaction->save();
			}
			}
			else{
				$studentFee->receive_amount=$studentFee->amount;
				$studentFee->status=1;
				$studentFee->date=date("Y-m-d");
				$studentFee->update();

				foreach($account_sectors as $account_sector){
					$transaction=new AccountTransactionLedger;
					$transaction->sector_id=$account_sector->account_sector_id;
					$transaction->credit=$account_sector->amount;
					$transaction->student_fees_id=$studentFee->id;
					$transaction->account_student_fee_master_id=$account_student_fee_master->id;
					$transaction->student_fee_sector_id=$account_sector->account_sector_id;
					$transaction->date=date("Y-m-d");
					$transaction->save();
				}

			}
			


			
		}





		// $studentFee=new AccountStudentFee;
		// $studentFee->student_id=$student_id;
		// $studentFee->payslip_id=$payslip_id;
		// $studentFee->academic_year=$academic_year;
		// $studentFee->amount=$total+$lateFee;
		// //$studentFee->pending_amount=
		// $studentFee->save();

		// if(!empty($sectors)){
		// 	// $count_sector=AccountPayslipAccountSector::where('account_payslip_id',$payslip_id)->count();
		// 	// if($count_sector>0){
		// 	// 	$count_sector=AccountPayslipAccountSector::where('account_payslip_id',$payslip_id)->delete();
		// 	// }
		// 	foreach($sectors as $key=>$value){
		// 		$transaction=new AccountTransactionLedger;
		// 		$transaction->sector_id=$value;
		// 		$transaction->credit=Input::get('amount_'.$value);
		// 		$transaction->student_fees_id=$studentFee->id;
		// 		$transaction->student_fee_sector_id=$value;
		// 		$transaction->save();
		// 	}
		// }

		$message = 'You have successfully create a new fee collection';
			return Redirect::route('account.account_fee_collection.index')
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
		//
	}


	/**
	 * Update the specified resource in storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function update($id)
	{
		//
	}


	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function destroy($id)
	{
		// $account_student_fees=AccountStudentFee::where('account_student_fee_master_id',$id)->get();
		// $account_student_fees->account_student_fee_master_id=0;
		// $account_student_fees->status=0;
		// $account_student_fees->save();

		AccountStudentFee::where('account_student_fee_master_id',$id)->update(['account_student_fee_master_id' => 0, 'status' => 0]);
		
		AccountStudentFeeMaster::find($id)->delete();
		AccountTransactionLedger::where('account_student_fee_master_id',$id)->delete();
	
		$message = 'You have successfully deleted fee collection';
			return Redirect::route('account.account_fee_collection.index')
						->withMessage($message);
	
	}
	public function search()
	{
		
		$title = 'Easy SchoolMate - Fee Collection Form';
		$breadcrumb = 'account.account_fee_collection.index:Account|Fee Collection Form';

		$academic_year=Input::get('academic_year');
		$classe_id=Input::get('classe_id');
		$department_id=Input::get('department_id');
		$payslip_id=Input::get('payslip_id');
		$roll=Input::get('roll');


		$student=AcademicInfo::whereClasse_id($classe_id)

		->whereDepartment_id($department_id)
		->whereAcademic_year($academic_year)
		->whereRoll($roll)->first();

		if(count($student)<1){
			$error_message = 'Student not found!';
			//return $error_message;
			return Redirect::back()->withError_message($error_message);

		}

		$student_month=AccountStudentFee::where('payslip_id',$payslip_id)->where('student_id',$student->student_id)->get();
		
		
		if(count($student_month)<1){
			$error_message = 'There are no students in this payslip!';
			return Redirect::back()->withError_message($error_message);
		}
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
		$payslip_lists = ['' => 'Select payslip'] + AccountPayslip::orderBy('id')->lists('name','id');
		$department_lists = ['' => 'Select department'] + Department::orderBy('id')->lists('name','id');
		$payslip=AccountPayslip::find($payslip_id);
		$payslip_details=AccountPayslipAccountSector::whereAccount_payslip_id($payslip_id)->get();
		return View::make('account.fee_collection.search')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withStudent($student)
					->withStudent_month($student_month)

					->withAcademic_years_list($academic_years_list)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withClass_lists($class_lists)
					->withDepartment_lists($department_lists)
					->withDepartment_id($department_id)
					->withPayslip_lists($payslip_lists)
					->withPayslip_id($payslip_id)
					->withPayslip($payslip)
					->withRoll($roll)
					->withPayslip_details($payslip_details);
	}

	public function getFilterload($classe_id) {

		$departments = Department::join('classe_department', 'classe_department.department_id', '=', 'departments.id')
									->where(function($query) use ($classe_id) {
	
										if(isset($classe_id) && $classe_id != '') :
											$query->whereClasse_id($classe_id);
										endif;
	
									})->select('departments.*')->orderBy('id')->lists('name', 'id');
	
		return Response::json(['success' => true, 'departments' => $classe_id]);
	
		}

		public function fee_collection_download($fee_id){
			$fee_collection=AccountStudentFeeMaster::find($fee_id);
			$payslip=AccountPayslip::find($fee_collection->payslip_id);
			//$payslip_assign_sectors=AccountPayslipAccountSector::where('account_payslip_id',$payslip->id)->get();
			$payslip_assign_sectors=AccountPayslipAccountSector::where('account_payslip_id',$payslip->id)
			->get();
			$school = School::find(Session::get('school_id'));
			include app_path().'/libs/mpdf/third_party/mpdf60/mpdf.php';
			$mpdf = new mPDF('utf-8', array(105,148));
	   
			$mpdf->AddPageByArray([
			   'margin-left' => '4',
			   'margin-right' => '4',
			   'margin-top' => '2',
			   'margin-bottom' => '0',
		   ]);
		   $footer = "<table style='border:none;margin-top:35px' width=\"100\">
           <tr>
             <td style='padding:0;font-size: 14px; border:none; text-align:left'>Submitter's signature</td>
             <td style='padding:0;font-size: 14px; border:none; text-align:right'>Collector's signature and date</td>
           </tr>
         </table>";
		   $mpdf->allow_charset_conversion = true;
		   $mpdf->charset_in = 'UTF-8';
		   $mpdf->WriteHTML(View::make('account.fee_collection.download',compact('fee_collection','payslip','payslip_assign_sectors','school')));  
		   $mpdf->SetFooter($footer); 
		   $mpdf->Output('fee_collection.pdf', 'D');
		}


		


}
