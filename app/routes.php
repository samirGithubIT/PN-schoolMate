<?php



Route::group(['prefix' => 'admin', 'before' => 'auth.admin'], function() {

	Route::resource('user', 'AdminUserController');
	Route::resource('school', 'AdminSchoolController');
	Route::resource('permission', 'AdminPermissionController', ['only' => ['index', 'store']]);
	Route::resource('role', 'AdminRoleController');	

	Route::get('/', ['as' => 'admin.home', 'uses' => 'AdminSchoolController@index']);	
	Route::get('user-reset-password/{id}', ['as' => 'admin.user.reset', 'uses' => 'AdminUserController@reset']);

	Route::put('user-status/{id}', ['as' => 'admin.user.status', 'uses' => 'AdminUserController@status']);
	Route::put('school-studentpanel/{id}', ['as' => 'admin.school.studentpanel', 'uses' => 'AdminSchoolController@studentpanel']);	
	Route::put('user-reset-password/{id}', ['as' => 'admin.user.reset.post', 'uses' => 'AdminUserController@postReset']);

	Route::any('search/user', ['as' => 'admin.user.search', 'uses' => 'AdminUserController@search']);

});

Route::group(['prefix' => 'student', 'before' => ['auth.school','auth.student']], function() {

	Route::resource('admission', 'StudentAdmissionController');
	Route::resource('updatebasic', 'StudentUpdateBasicController', ['only' => ['index']]);
	Route::resource('idcard', 'StudentIdcardController', ['only' => ['index']]);
	Route::resource('seatplan', 'StudentSeatplanController', ['only' => ['index']]);
	Route::get('rfidcard', ['as' => 'student.rfidcard.index', 'uses' => 'StudentRFIDController@index']);
	Route::post('rfidcard-list', ['as' => 'student.rfidcard.rfidcardlist', 'uses' => 'StudentRFIDController@rfIdCardList']);

	/****** For Admit Card ********/
	Route::resource('admitcard', 'StudentAdmitcardController', ['only' => ['index']]);
	Route::any('admitcard/studentlist', ['as' => 'exam.transcript.admitcard', 'uses' => 'StudentAdmitcardController@studentlist']);
	Route::any('admitcard/generate', ['as' => 'exam.admit.generate', 'uses' => 'StudentAdmitcardController@generate']);

	Route::any('admitcard/download', ['as' => 'pdf.admit.generate', 'uses' => 'PdfAdmitController@student', 'before' => 'auth.school']);	
	/****** End Admit Card ********/

	/****** For Seat Plan ********/
	Route::resource('admitcard', 'StudentAdmitcardController', ['only' => ['index']]);
	Route::any('seatplan/studentlist', ['as' => 'seatplan.student.list', 'uses' => 'StudentSeatplanController@studentlist']);
	Route::any('seatplan/download', ['as' => 'pdf.seatplan.generate', 'uses' => 'StudentSeatplanController@generate', 'before' => 'auth.school']);	
	/****** End Seat Plan ********/

	Route::resource('promotion', 'StudentPromotionController', ['only' => ['index']]);

	/********** Student Reports ***************/	
	Route::resource('report', 'StudentReportController', ['only' => ['index']]);
	Route::any('search/report', ['as' => 'student.report.search', 'uses' => 'StudentReportController@search']);
	Route::get('generateReport', ['as' => 'student.report.generateReport', 'uses' => 'StudentReportController@generateReport']);
	Route::post('generateReport', ['as' => 'student.report.generateReport', 'uses' => 'StudentReportController@generateReport']);
	Route::get('createReport', ['as' => 'student.report.createReport', 'uses' => 'StudentReportController@createReport']);	
	/********** End Student Reports ***************/

	/************* Testimonial **********************/
	Route::resource('testimonial', 'StudentTestimonialController', ['only' => ['index']]);
	Route::any('testimonial/studentlist', ['as' => 'student.testimonial.studentlist', 'uses' => 'StudentTestimonialController@studentlist']);
	Route::any('testimonial/download', ['as' => 'pdf.testimonial.generate', 'uses' => 'PdfTestimonialController@student', 'before' => 'auth.school']);
	/************* End Testimonial **********************/

	// Student Password
	Route::get('admission-password/{id}', ['as' => 'student.admission.password', 'uses' => 'StudentAdmissionController@setPassword']);
	Route::post('admission-updatepassword', ['as' => 'student.admission.updatepassword', 'uses' => 'StudentAdmissionController@updatePassword']);
	// End of Student Password

	Route::get('admission-csv', ['as' => 'student.admission.csv', 'uses' => 'StudentAdmissionController@getCsv']);
	Route::get('admission/filterload/{classe_id}', 'StudentAdmissionController@getFilterload');	
	Route::get('admission/filterload-class-dept/{classe_id}/{department_id}', 'StudentAdmissionController@getFilterloadA');
	Route::get('filterload/{classe_id}', 'StudentAdmissionController@getFilterload');	
	Route::get('filterload-class-dept/{classe_id}/{department_id}', 'StudentAdmissionController@getFilterloadA');		
	Route::get('admission/{academicinfo_id}/filterload/{classe_id}', 'StudentAdmissionController@getFilterloadB');
	Route::get('admission/{academicinfo_id}/filterload-class-dept/{classe_id}/{department_id}', 'StudentAdmissionController@getFilterloadC');	
	Route::get('csv-default', ['as' => 'student.csv.default', 'uses' => 'StudentAdmissionController@csvDefault']);	
	Route::get('csv-fourth-subject', ['as' => 'student.csv.fourth', 'uses' => 'StudentAdmissionController@csvFourth']);	
	Route::get('fourth-subject-assign', ['as' => 'student.fourthsubject.index', 'uses' => 'StudentFourthSubjectController@index']);
	Route::get('fourth-subject-form', ['as' => 'student.fourthsubject.create', 'uses' => 'StudentFourthSubjectController@create']);
	Route::get('filterload/{classe_id}', 'StudentFourthSubjectController@getFilterload');	
	Route::get('filterload-b/{classe_id}/{department_id}', 'StudentFourthSubjectController@getFilterloadB');
	Route::get('fourth-subject/{academic_year}/{classe_id}/{department_id}/{section_id}', ['as' => 'student.fourthsubject.show', 'uses' => 'StudentFourthSubjectController@show']);
	Route::get('class-reset', ['as' => 'student.classreset.index', 'uses' => 'StudentClassResetController@index']);
	Route::get('class-reset-form', ['as' => 'student.classreset.create', 'uses' => 'StudentClassResetController@create']);
	Route::get('class-reset/{academic_year}/{classe_id}/{department_id}/{section_id}', ['as' => 'student.classreset.show', 'uses' => 'StudentClassResetController@show']);
	Route::get('updatebasic/search/{academic_year}', ['as' => 'student.updatebasic.getsearch', 'uses' => 'StudentUpdateBasicController@getSearch']);
	Route::get('updatebasic/edit/{academic_year}/{classe_id}/{department_id}/{section_id}', ['as' => 'student.updatebasic.edit', 'uses' => 'StudentUpdateBasicController@edit']);
	Route::get('updatebasic/exceledit/{academic_year}/{classe_id}/{department_id}/{section_id}', ['as' => 'student.updatebasic.exceledit', 'uses' => 'StudentUpdateBasicController@excelEdit']);
	Route::get('updateguardian/edit/{academic_year}/{classe_id}/{department_id}/{section_id}', ['as' => 'student.updateguardian.edit', 'uses' => 'StudentUpdateGuardianController@edit']);
	Route::get('updateguardian/exceledit/{academic_year}/{classe_id}/{department_id}/{section_id}', ['as' => 'student.updateguardian.exceledit', 'uses' => 'StudentUpdateGuardianController@excelEdit']);
	Route::get('updateaddress/edit/{academic_year}/{classe_id}/{department_id}/{section_id}', ['as' => 'student.updateaddress.edit', 'uses' => 'StudentUpdateAddressController@edit']);
	Route::get('updateaddress/exceledit/{academic_year}/{classe_id}/{department_id}/{section_id}', ['as' => 'student.updateaddress.exceledit', 'uses' => 'StudentUpdateAddressController@excelEdit']);	
	Route::get('updatemedical/edit/{academic_year}/{classe_id}/{department_id}/{section_id}', ['as' => 'student.updatemedical.edit', 'uses' => 'StudentUpdateMedicalController@edit']);
	Route::get('updatemedical/exceledit/{academic_year}/{classe_id}/{department_id}/{section_id}', ['as' => 'student.updatemedical.exceledit', 'uses' => 'StudentUpdateMedicalController@excelEdit']);		
	Route::get('updatephoto/editform/{academic_year}/{classe_id}/{department_id}/{section_id}', ['as' => 'student.updatephoto.edit', 'uses' => 'StudentUpdatePhotoController@edit']);
	Route::get('idcard-search/{academic_year}', ['as' => 'student.idcard.getsearch', 'uses' => 'StudentIdcardController@getSearch']);
	Route::get('promotion-search/{academic_year}', ['as' => 'student.promotion.getsearch', 'uses' => 'StudentPromotionController@getSearch']);

	Route::post('admission-csv', ['as' => 'student.admission.csv_store', 'uses' => 'StudentAdmissionController@postCsv']);
	Route::post('fourth-subject/store', ['as' => 'student.fourthsubject.store', 'uses' => 'StudentFourthSubjectController@store']);
	Route::post('updatebasic/search', ['as' => 'student.updatebasic.search', 'uses' => 'StudentUpdateBasicController@postSearch']);
	Route::post('idcard-search', ['as' => 'student.idcard.search', 'uses' => 'StudentIdcardController@postSearch']);	
	Route::post('promotion-search', ['as' => 'student.promotion.search', 'uses' => 'StudentPromotionController@postSearch']);
	Route::post('promotion-store/{academic_year}/{classe_id}/{department_id}/{section_id}', ['as' => 'student.promotion.store', 'uses' => 'StudentPromotionController@store']);

	Route::put('updatebasic/update/{academic_year}/{classe_id}/{department_id}/{section_id}', ['as' => 'student.updatebasic.update', 'uses' => 'StudentUpdateBasicController@update']);
	Route::put('updateguardian/update/{academic_year}/{classe_id}/{department_id}/{section_id}', ['as' => 'student.updateguardian.update', 'uses' => 'StudentUpdateGuardianController@update']);
	Route::put('updateaddress/update/{academic_year}/{classe_id}/{department_id}/{section_id}', ['as' => 'student.updateaddress.update', 'uses' => 'StudentUpdateAddressController@update']);	
	Route::put('updatemedical/update/{academic_year}/{classe_id}/{department_id}/{section_id}', ['as' => 'student.updatemedical.update', 'uses' => 'StudentUpdateMedicalController@update']);	

	Route::any('search/admission', ['as' => 'student.admission.search', 'uses' => 'StudentAdmissionController@search']);	
	Route::any('fourth-subject-studentlist', ['as' => 'student.fourthsubject.studentlist', 'uses' => 'StudentFourthSubjectController@studentlist']);
	Route::any('class-reset-studentlist', ['as' => 'student.classreset.studentlist', 'uses' => 'StudentClassResetController@studentlist']);
	Route::any('idcard-studentlist', ['as' => 'student.idcard.studentlist', 'uses' => 'StudentIdcardController@studentlist']);
	Route::any('promotion-studentlist', ['as' => 'student.promotion.studentlist', 'uses' => 'StudentPromotionController@studentlist']);

	Route::delete('class-reset/destroy', ['as' => 'student.classreset.destroy', 'uses' => 'StudentClassResetController@destroy']);

});

Route::any('single/upload', ['as' => 'student.updatephoto.upload', 'uses' => 'StudentUpdatePhotoController@upload', 'before' => ['auth.school','auth.student']]);

// HRM Module
Route::group(['prefix' => 'hrm', 'before' => ['auth.school','auth.hrm']], function() {

	Route::get('index', ['as' => 'hrm.index', 'uses' => 'HRMController@index']);

	Route::get('department/index', ['as' => 'hrm.department.index', 'uses' => 'DepartmentController@index']);
	Route::get('department/create', ['as' => 'hrm.department.create', 'uses' => 'DepartmentController@create']);
	Route::post('department/store', ['as' => 'hrm.department.store', 'uses' => 'DepartmentController@store']);
	Route::get('department/edit/{id}', ['as' => 'hrm.department.edit', 'uses' => 'DepartmentController@edit']);
	Route::post('department/update/{id}', ['as' => 'hrm.department.update', 'uses' => 'DepartmentController@update']);
	Route::delete('department/destroy/{id}', ['as' => 'hrm.department.destroy', 'uses' => 'DepartmentController@destroy']);	

	Route::get('designation/index', ['as' => 'hrm.designation.index', 'uses' => 'DesignationController@index']);
	Route::get('designation/create', ['as' => 'hrm.designation.create', 'uses' => 'DesignationController@create']);
	Route::post('designation/store', ['as' => 'hrm.designation.store', 'uses' => 'DesignationController@store']);
	Route::get('designation/edit/{id}', ['as' => 'hrm.designation.edit', 'uses' => 'DesignationController@edit']);
	Route::post('designation/update/{id}', ['as' => 'hrm.designation.update', 'uses' => 'DesignationController@update']);
	Route::delete('designation/destroy/{id}', ['as' => 'hrm.designation.destroy', 'uses' => 'DesignationController@destroy']);

	Route::get('employee/index', ['as' => 'hrm.employee.index', 'uses' => 'EmployeeController@index']);
	Route::get('employee/create', ['as' => 'hrm.employee.create', 'uses' => 'EmployeeController@create']);
	Route::post('employee/store', ['as' => 'hrm.employee.store', 'uses' => 'EmployeeController@store']);
	Route::get('employee/show/{id}', ['as' => 'hrm.employee.show', 'uses' => 'EmployeeController@show']);
	Route::get('employee/edit/{id}', ['as' => 'hrm.employee.edit', 'uses' => 'EmployeeController@edit']);
	Route::post('employee/update/{id}', ['as' => 'hrm.employee.update', 'uses' => 'EmployeeController@update']);
	Route::delete('employee/destroy/{id}', ['as' => 'hrm.employee.destroy', 'uses' => 'EmployeeController@destroy']);
	
	//hrm attendance start
	Route::get('employee/attendance/index', ['as' => 'hrm.attendance.index', 'uses' => 'EmployeeAttendanceController@index']);
	Route::get('employee/attendance/search', ['as' => 'hrm.attendance.search', 'uses' => 'EmployeeAttendanceController@search']);
	Route::post('employee/attendance/create', ['as' => 'hrm.attendance.create', 'uses' => 'EmployeeAttendanceController@create']);
	Route::post('employee/attendance/store', ['as' => 'hrm.attendance.store', 'uses' => 'EmployeeAttendanceController@store']);
	Route::get('employee/attendance/edit/{id}', ['as' => 'hrm.attendance.edit', 'uses' => 'EmployeeAttendanceController@edit']);
	Route::post('employee/attendance/update/{id}', ['as' => 'hrm.attendance.update', 'uses' => 'EmployeeAttendanceController@update']);
	Route::delete('employee/attendance/destroy/{id}', ['as' => 'hrm.attendance.destroy', 'uses' => 'EmployeeAttendanceController@destroy']);
	Route::get('employee/attendance/report/search', ['as' => 'hrm.attendance.report.search', 'uses' => 'EmployeeAttendanceController@report_search']);
	Route::post('employee/attendance/search/show', ['as' => 'hrm.attendance.search.show', 'uses' => 'EmployeeAttendanceController@search_show']);
	Route::post('employee/attendance/report/download', ['as' => 'hrm.attendance.report.download', 'uses' => 'EmployeeAttendanceController@report_download']);
	//hrm attendance end


	Route::get('employee/hrm/payroll/assign/{emp_id}', ['as' => 'hrm.employee.payroll.create', 'uses' => 'EmployeeController@payroll_create']);
	Route::post('employee/hrm/payroll/store', ['as' => 'hrm.employee.payroll.store', 'uses' => 'EmployeeController@payroll_store']);



	Route::get('employee/education-create/{id}', ['as' => 'hrm.employee.education-create', 'uses' => 'EmployeeController@education_create']);
	Route::post('employee/education-stote/', ['as' => 'hrm.employee.education-store', 'uses' => 'EmployeeController@education_store']);
	Route::get('employee/education-edit/{id}', ['as' => 'hrm.employee.education-edit', 'uses' => 'EmployeeController@education_edit']);
	Route::post('employee/education-update/{id}', ['as' => 'hrm.employee.education-update', 'uses' => 'EmployeeController@education_update']);
	Route::delete('employee/education-destroy/{id}', ['as' => 'hrm.employee.education-destroy', 'uses' => 'EmployeeController@education_destroy']);

	Route::get('employee/experience-create/{id}', ['as' => 'hrm.employee.experience-create', 'uses' => 'EmployeeController@experience_create']);
	Route::post('employee/experience-stote/', ['as' => 'hrm.employee.experience-store', 'uses' => 'EmployeeController@experience_store']);
	Route::get('employee/experience-edit/{id}', ['as' => 'hrm.employee.experience-edit', 'uses' => 'EmployeeController@experience_edit']);
	Route::post('employee/experience-update/{id}', ['as' => 'hrm.employee.experience-update', 'uses' => 'EmployeeController@experience_update']);
	Route::delete('employee/experience-destroy/{id}', ['as' => 'hrm.employee.experience-destroy', 'uses' => 'EmployeeController@experience_destroy']);

	Route::get('salary/index', ['as' => 'hrm.salary.index', 'uses' => 'SalaryController@index']);
	Route::post('salary/store', ['as' => 'hrm.salary.store', 'uses' => 'SalaryController@store']);
	Route::get('salary/show/{id}', ['as' => 'hrm.salary.show', 'uses' => 'SalaryController@show']);
	Route::get('salary/pdf/{month}/{year}', ['as' => 'hrm.salary.pdf', 'uses' => 'SalaryController@pdf']);
	Route::get('salary/pdf/{id}', ['as' => 'hrm.salary.download', 'uses' => 'SalaryController@pdf2']);
	Route::post('salary/destroy/{id}', ['as' => 'hrm.salary.destroy', 'uses' => 'SalaryController@destroy']);
	//mgmcl salary document download start
	Route::get('salary/letter-1/form/{id}', ['as' => 'hrm.salary.letter1', 'uses' => 'SalaryController@letter1']);
	Route::post('salary/letter-1/download', ['as' => 'hrm.employee.download.letter1', 'uses' => 'SalaryController@letter1_download']);
	Route::get('salary/letter-2/form/{id}', ['as' => 'hrm.salary.letter2', 'uses' => 'SalaryController@letter2']);
	Route::post('salary/letter-2/download', ['as' => 'hrm.employee.download.letter2', 'uses' => 'SalaryController@letter2_download']);
	Route::get('salary/letter-3/form/{id}', ['as' => 'hrm.salary.letter3', 'uses' => 'SalaryController@letter3']);
	Route::post('salary/letter-3/download', ['as' => 'hrm.employee.download.letter3', 'uses' => 'SalaryController@letter3_download']);
	//mgmcl salary document download end
	Route::get('leave/index', ['as' => 'hrm.leave.index', 'uses' => 'LeaveController@index']);
	Route::get('leave/create', ['as' => 'hrm.leave.create', 'uses' => 'LeaveController@create']);
	Route::post('leave/store', ['as' => 'hrm.leave.store', 'uses' => 'LeaveController@store']);
	Route::get('leave/show', ['as' => 'hrm.leave.show', 'uses' => 'LeaveController@show']);
	Route::get('leave/edit/{id}', ['as' => 'hrm.leave.edit', 'uses' => 'LeaveController@edit']);
	Route::post('leave/update/{id}', ['as' => 'hrm.leave.update', 'uses' => 'LeaveController@update']);
	Route::delete('leave/destroy/{id}', ['as' => 'hrm.leave.destroy', 'uses' => 'LeaveController@destroy']);

	Route::get('leave/type-create', ['as' => 'hrm.leave-type.create', 'uses' => 'LeaveController@leave_type_create']);
	Route::post('leave/type-store', ['as' => 'hrm.leave-type.store', 'uses' => 'LeaveController@leave_type_store']);
	Route::get('leave/type-edit/{id}', ['as' => 'hrm.leave-type.edit', 'uses' => 'LeaveController@leave_type_edit']);
	Route::post('leave/type-update/{id}', ['as' => 'hrm.leave-type.update', 'uses' => 'LeaveController@leave_type_update']);
	Route::delete('leave/type-destroy/{id}', ['as' => 'hrm.leave-type.destroy', 'uses' => 'LeaveController@leave_type_destroy']);
	
});
// End of HRM Module

// Attendance Module
Route::group(['prefix' => 'attendance', 'before' => ['auth.school','auth.attendance']], function() {

	Route::resource('dailypresent', 'StudentAttendanceController');
	Route::resource('smscontent', 'SmsTemplateController');
	Route::resource('biometric', 'BiometricIdController');

	Route::any('biometric-info', ['as' => 'attendance.biometric.form', 'uses' => 'BiometricIdController@biometricId']);

	Route::any('dailypresent-entry', ['as' => 'attendance.dailypresent.form', 'uses' => 'StudentAttendanceController@dailypresentEntry']);
	Route::get('dailypresent-csv', ['as' => 'attendance.dailypresent.csv', 'uses' => 'StudentAttendanceController@getCsv']);
	Route::post('dailypresent-csv', ['as' => 'attendance.dailypresent.csv_store', 'uses' => 'StudentAttendanceController@postCsv']);
	Route::get('dailypresent-csv-default', ['as' => 'attendance.csv.default', 'uses' => 'StudentAttendanceController@csvDefault']);

	Route::any('dailyreport-form', ['as' => 'attendance.dailyreport.form', 'uses' => 'StudentAttendanceController@dailyReportIndex']);
	Route::any('dailyreport', ['as' => 'attendance.dailyreport.show', 'uses' => 'StudentAttendanceController@dailyReportShow']);
	Route::post('dailyreport-download', ['as' => 'attendance.dailyreport.download', 'uses' => 'StudentAttendanceController@getDownload']);
	Route::any('attendance-report', ['as' => 'attendance.report.index', 'uses' => 'AttendanceReportController@index']);
	Route::any('search/attendancereport', ['as' => 'attendance.report.search', 'uses' => 'AttendanceReportController@search']);
	Route::get('attendancereport/{id}', ['as' => 'attendance.report.show', 'uses' => 'AttendanceReportController@show']);
	Route::get('report-download/{id}', ['as' => 'attendance.report.download', 'uses' => 'AttendanceReportController@statementDownload']);

	// Filterload in Dropdown List
	Route::get('dailypresent/filterload/{classe_id}', 'StudentAttendanceController@getFilterload');
	Route::get('dailypresent/filterload-class-dept/{classe_id}/{department_id}', 'StudentAttendanceController@getFilterloadA');
	Route::get('filterload/{classe_id}', 'StudentAttendanceController@getFilterload');
	Route::get('filterload-class-dept/{classe_id}/{department_id}', 'StudentAttendanceController@getFilterloadA');
	Route::get('dailypresent/{academicinfo_id}/filterload/{classe_id}', 'StudentAttendanceController@getFilterloadB');
	Route::get('dailypresent/{academicinfo_id}/filterload-class-dept/{classe_id}/{department_id}', 'StudentAttendanceController@getFilterloadC');

});
// End of Attendance Module

// Section Student Fee
Route::group(['prefix' => 'studentfee', 'before' => ['auth.school','auth.studentfee']], function() {

	Route::resource('paymentitle', 'PaymentTitleController', ['except' => ['show', 'destroy']]);
	Route::resource('paymenthead', 'PaymentHeadController', ['except' => ['show', 'destroy']]);
	
	Route::resource('payslipgenerate', 'PayslipGenerateController', ['only' => ['index']]);
	Route::get('payslip-generate-form', ['as' => 'studentfee.payslipgenerate.form', 'uses' => 'PayslipGenerateController@payslipGenerate']);	
	Route::get('filterload/{classe_id}', 'PayslipGenerateController@getFilterload');
	Route::get('filterload-b/{classe_id}/{department_id}', 'PayslipGenerateController@getFilterloadB');
	Route::any('payslip-amount', ['as' => 'studentfee.payslipgenerate.amount', 'uses' => 'PayslipGenerateController@payslipAmount']);
	Route::any('payslip-amount-store', ['as' => 'studentfee.payslipgenerate.store', 'uses' => 'PayslipGenerateController@store']);
	Route::get('payslipgenerate/edit/{id}', ['as' => 'studentfee.payslip_generate.edit', 'uses' => 'PayslipGenerateController@edit']);
	Route::any('payslipgenerate/update/{id}', ['as' => 'studentfee.payslip_generate.update', 'uses' => 'PayslipGenerateController@update']);
	Route::any('payslipgenerate/generateBill/{id}', ['as' => 'studentfee.payslip_generate.bill', 'uses' => 'PayslipGenerateController@generateBill']);
	Route::get('payslip/{id}', ['as' => 'studentfee.payslip.show', 'uses' => 'PayslipGenerateController@show']);
	Route::get('payslipgenerate/edit-bill/{id}', ['as' => 'studentfee.payslip_generate.editbill', 'uses' => 'PayslipGenerateController@editBill']);
	Route::any('update-single-bill/update/{id}', ['as' => 'studentfee.singlebill.update', 'uses' => 'PayslipGenerateController@updateBill']);
	Route::get('paymentrules/{id}', ['as' => 'studentfee.paymentrules.viewrules', 'uses' => 'PayslipGenerateController@viewRules']);
	Route::any('payslipgenerate/paymentcash/{id}', ['as' => 'studentfee.payslip_generate.paymentcash', 'uses' => 'PayslipGenerateController@paymentCash']);
	
	Route::any('payslip', ['as' => 'studentfee.payslip.index', 'uses' => 'PayslipGenerateController@paySlip']);
	Route::post('payslip/create', ['as' => 'studentfee.payslip.create', 'uses' => 'PayslipGenerateController@payslipCreate']);
	Route::post('payslip-download/{id}', ['as' => 'studentfee.payslip.download', 'uses' => 'PayslipGenerateController@getDownload']);

	Route::any('directpayment', ['as' => 'studentfee.directpayment.index', 'uses' => 'DirectPaymentController@index']);
	Route::post('directpayment/create', ['as' => 'studentfee.directpayment.create', 'uses' => 'DirectPaymentController@create']);
	Route::any('directpayment-store', ['as' => 'studentfee.directpayment.store', 'uses' => 'DirectPaymentController@store']);
    Route::get('directpayment-download/{id}/{acyear}/{date}', ['as' => 'studentfee.directpayment.download', 'uses' => 'DirectPaymentController@stDownload']);
	
	Route::any('dailyreport', ['as' => 'studentfee.dailyreport.index', 'uses' => 'DailyReportController@index']);
	Route::post('dailyreport/search', ['as' => 'studentfee.dailyreport.search', 'uses' => 'DailyReportController@search']);
	Route::post('dailyreport-download', ['as' => 'studentfee.dailyreport.download', 'uses' => 'DailyReportController@download']);

	Route::any('payment-report', ['as' => 'studentfee.paymentreport.index', 'uses' => 'PaymentReportController@index']);
	Route::any('search/paymentreport', ['as' => 'studentfee.paymentreport.search', 'uses' => 'PaymentReportController@search']);
	Route::get('paymentreport/{id}', ['as' => 'studentfee.paymentreport.show', 'uses' => 'PaymentReportController@show']);
	Route::get('paymentreportall/{id}', ['as' => 'studentfee.report.showall', 'uses' => 'PaymentReportController@showAll']);
	Route::get('statement-download/{id}', ['as' => 'studentfee.paymentreport.download', 'uses' => 'PaymentReportController@statementDownload']);
	Route::get('statement-download-all/{id}', ['as' => 'studentfee.reportall.download', 'uses' => 'PaymentReportController@statementDownloadAll']);

	Route::any('annualreport', ['as' => 'studentfee.annualreport.index', 'uses' => 'AnnualReportController@index']);
	Route::any('annualreport/search', ['as' => 'studentfee.annualreport.search', 'uses' => 'AnnualReportController@search']);
	Route::get('annualreport-download', ['as' => 'studentfee.annualreport.download', 'uses' => 'AnnualReportController@download']);
	
});
// End Section Student Fee

// Module Notice Board
Route::group(['prefix' => 'notice', 'before' => ['auth.school','auth.notice']], function() {

	Route::get('noticeboard', ['as' => 'notice.index', 'uses' => 'NoticeController@index']);
	Route::get('create', ['as' => 'notice.create', 'uses' => 'NoticeController@create']);
	Route::post('notice/store', ['as' => 'notice.store', 'uses' => 'NoticeController@store']);
	Route::get('notice/edit/{id}', ['as' => 'notice.edit', 'uses' => 'NoticeController@edit']);
	Route::put('notice/update/{id}', ['as' => 'notice.update', 'uses' => 'NoticeController@update']);
	Route::delete('notice/destroy/{id}', ['as' => 'notice.destroy', 'uses' => 'NoticeController@destroy']);

	// Filterload in Dropdown List
	Route::get('notice/filterload/{classe_id}', 'NoticeController@getFilterload');
	Route::get('notice/filterload-class-dept/{classe_id}/{department_id}', 'NoticeController@getFilterloadA');
	Route::get('filterload/{classe_id}', 'NoticeController@getFilterload');
	Route::get('filterload-class-dept/{classe_id}/{department_id}', 'NoticeController@getFilterloadA');
	Route::get('notice/{academicinfo_id}/filterload/{classe_id}', 'NoticeController@getFilterloadB');
	Route::get('notice/{academicinfo_id}/filterload-class-dept/{classe_id}/{department_id}', 'NoticeController@getFilterloadC');
});
// End Module Notice Board

// Module syllabus 
Route::group(['prefix' => 'syllabus', 'before' => ['auth.school','auth.notice']], function() {

	Route::get('syllabus', ['as' => 'syllabus.index', 'uses' => 'SyllabusController@index']);
	Route::get('create', ['as' => 'syllabus.create', 'uses' => 'SyllabusController@create']);
	Route::post('syllabus/store', ['as' => 'syllabus.store', 'uses' => 'SyllabusController@store']);
	Route::get('syllabus/edit/{id}', ['as' => 'syllabus.edit', 'uses' => 'SyllabusController@edit']);
	Route::put('syllabus/update/{id}', ['as' => 'syllabus.update', 'uses' => 'SyllabusController@update']);
	Route::delete('syllabus/destroy/{id}', ['as' => 'syllabus.destroy', 'uses' => 'SyllabusController@destroy']);

	// Filterload in Dropdown List
	Route::get('notice/filterload/{classe_id}', 'NoticeController@getFilterload');
	Route::get('notice/filterload-class-dept/{classe_id}/{department_id}', 'NoticeController@getFilterloadA');
	Route::get('filterload/{classe_id}', 'NoticeController@getFilterload');
	Route::get('filterload-class-dept/{classe_id}/{department_id}', 'NoticeController@getFilterloadA');
	Route::get('notice/{academicinfo_id}/filterload/{classe_id}', 'NoticeController@getFilterloadB');
	Route::get('notice/{academicinfo_id}/filterload-class-dept/{classe_id}/{department_id}', 'NoticeController@getFilterloadC');
});
// End Module syllabus 

// Module Book 
Route::group(['prefix' => 'book', 'before' => ['auth.school','auth.notice']], function() {

	Route::get('board', ['as' => 'book.index', 'uses' => 'BookController@index']);
	Route::get('create', ['as' => 'book.create', 'uses' => 'BookController@create']);
	Route::post('book/store', ['as' => 'book.store', 'uses' => 'BookController@store']);
	Route::get('book/edit/{id}', ['as' => 'book.edit', 'uses' => 'BookController@edit']);
	Route::put('book/update/{id}', ['as' => 'book.update', 'uses' => 'BookController@update']);
	Route::delete('book/destroy/{id}', ['as' => 'book.destroy', 'uses' => 'BookController@destroy']);

	// Filterload in Dropdown List
	Route::get('notice/filterload/{classe_id}', 'NoticeController@getFilterload');
	Route::get('notice/filterload-class-dept/{classe_id}/{department_id}', 'NoticeController@getFilterloadA');
	Route::get('filterload/{classe_id}', 'NoticeController@getFilterload');
	Route::get('filterload-class-dept/{classe_id}/{department_id}', 'NoticeController@getFilterloadA');
	Route::get('notice/{academicinfo_id}/filterload/{classe_id}', 'NoticeController@getFilterloadB');
	Route::get('notice/{academicinfo_id}/filterload-class-dept/{classe_id}/{department_id}', 'NoticeController@getFilterloadC');
});

// End Module Book


//Video Module
Route::group(['prefix' => 'video', 'before' => ['auth.school','auth.notice']], function() {

	Route::get('video', ['as' => 'video.index', 'uses' => 'VideoController@index']);
	Route::get('create', ['as' => 'video.create', 'uses' => 'VideoController@create']);
	Route::post('video/store', ['as' => 'video.store', 'uses' => 'VideoController@store']);
	Route::get('video/edit/{id}', ['as' => 'video.edit', 'uses' => 'VideoController@edit']);
	Route::get('video/show/{id}', ['as' => 'video.show', 'uses' => 'VideoController@show']);
	Route::put('video/update/{id}', ['as' => 'video.update', 'uses' => 'VideoController@update']);
	Route::delete('video/destroy/{id}', ['as' => 'video.destroy', 'uses' => 'VideoController@destroy']);

	// Filterload in Dropdown List
	Route::get('notice/filterload/{classe_id}', 'NoticeController@getFilterload');
	Route::get('notice/filterload-class-dept/{classe_id}/{department_id}', 'NoticeController@getFilterloadA');
	Route::get('filterload/{classe_id}', 'NoticeController@getFilterload');
	Route::get('filterload-class-dept/{classe_id}/{department_id}', 'NoticeController@getFilterloadA');
	Route::get('notice/{academicinfo_id}/filterload/{classe_id}', 'NoticeController@getFilterloadB');
	Route::get('notice/{academicinfo_id}/filterload-class-dept/{classe_id}/{department_id}', 'NoticeController@getFilterloadC');
});
//End Video Module


// Library Module
Route::group(['prefix' => 'library', 'before' => 'auth.library'], function() {

	Route::resource('material', 'LibraryMaterialController');
	Route::resource('member', 'LibraryMemberController');
	Route::resource('circulation', 'LibraryCirculationController', ['except' => ['create']]);

	Route::get('/', ['as' => 'library.home', 'uses' => 'LibraryMaterialController@index']);
	Route::get('check/circulation', ['as' => 'library.circulation.check', 'uses' => 'LibraryCirculationController@check']);
	Route::get('upload/material', ['as' => 'library.material.upload', 'uses' => 'LibraryMaterialController@upload']);
	Route::get('csv/material', ['as' => 'library.material.csv', 'uses' => 'LibraryMaterialController@csv']);

	Route::post('returnbook', ['as' => 'library.circulation.returnbook', 'uses' => 'LibraryCirculationController@returnBook']);
	Route::post('upload/material/post', ['as' => 'library.material.postupload', 'uses' => 'LibraryMaterialController@postUpload']);

	Route::any('search/material', ['as' => 'library.material.search', 'uses' => 'LibraryMaterialController@search']);
	Route::any('search/member', ['as' => 'library.member.search', 'uses' => 'LibraryMemberController@search']);
	Route::any('search/circulation', ['as' => 'library.circulation.search', 'uses' => 'LibraryCirculationController@search']);
	Route::any('checkpost/circulation', ['as' => 'library.circulation.checkpost', 'uses' => 'LibraryCirculationController@checkpost']);

});
// End Library Module

Route::group(['prefix' => 'setting', 'before' => ['auth.school','auth.setting']], function() {

	Route::resource('class', 'SettingClassController');
	Route::resource('department', 'SettingDepartmentController');
	Route::resource('section', 'SettingSectionController');
	Route::resource('assign_section', 'SettingAssignSectionController', ['only' => ['index']]);	
	Route::resource('shift', 'SettingShiftController');
	Route::resource('assign_shift', 'SettingAssignShiftController', ['only' => ['index']]);		
	Route::resource('subject', 'SettingSubjectController');
	Route::resource('subPermission', 'SettingSubjectPermissionController');
	Route::resource('parent_subject', 'SettingParentSubjectController');
	Route::resource('assign_subject', 'SettingAssignSubjectController', ['only' => ['index']]);
	
	Route::get('idtemplate', ['as' => 'setting.idtemplate.index', 'uses' => 'SettingIdTemplateController@index']);
	Route::post('idtemplate-store', ['as' => 'setting.idtemplate.store', 'uses' => 'SettingIdTemplateController@store']);
	
	// Uncount Subject
	Route::resource('uncount_subject', 'SettingUncountSubjectController', ['only' => ['index']]);
	
	Route::resource('exam', 'SettingExamController');
	Route::resource('examparticle', 'SettingExamParticleController');	
	Route::resource('assign_exam', 'SettingAssignExamController', ['only' => ['index', 'edit', 'update', 'destroy']]);
	Route::resource('assign_exam_particle', 'SettingAssignExamParticleController', ['only' => ['index']]);
	Route::resource('grade_system', 'SettingGradeSystemController');
	Route::resource('pass_percentage', 'SettingPassPercentageController');
	Route::resource('relative_exam', 'SettingRelativeExamController');
	Route::resource('publish_result', 'SettingPublishResultController', ['only' => ['index']]);

	Route::get('assign-section/edit/{class_id}/{department_id}', ['as' => 'setting.assign_section.edit', 'uses' => 'SettingAssignSectionController@edit']);
	Route::get('assign-shift/edit/{class_id}/{department_id}', ['as' => 'setting.assign_shift.edit', 'uses' => 'SettingAssignShiftController@edit']);
	Route::get('assign-subject/edit/{class_id}/{department_id}', ['as' => 'setting.assign_subject.edit', 'uses' => 'SettingAssignSubjectController@edit']);

	// Uncount Subject (edit)
	Route::get('uncount-subject/edit/{class_id}/{department_id}', ['as' => 'setting.uncount_subject.edit', 'uses' => 'SettingUncountSubjectController@edit']);

	Route::get('assign-exam-particle/edit/{class_id}/{department_id}/{subject_id}', ['as' => 'setting.assign_exam_particle.edit', 'uses' => 'SettingAssignExamParticleController@edit']);
	Route::get('assign-grade-scale/create/{id}', ['as' => 'setting.grade_system.assign_scale', 'uses' => 'SettingGradeSystemController@assignScale']);
	Route::get('publish-result/edit/{academic_year}/{classe_id}/{exam_id}', ['as' => 'setting.publish_result.edit', 'uses' => 'SettingPublishResultController@edit']);
	Route::get('publish-result/search/{academic_year}', ['as' => 'setting.publish_result.getsearch', 'uses' => 'SettingPublishResultController@getSearch']);
	Route::get('studentpanel', ['as' => 'setting.studentpanel.index', 'uses' => 'SettingStudentpanelController@index']);

	Route::post('assign-grade-scale/{id}', ['as' => 'setting.grade_system.assign_scale_store', 'uses' => 'SettingGradeSystemController@assignScaleStore']);
	Route::post('publish-result/search', ['as' => 'setting.publish_result.search', 'uses' => 'SettingPublishResultController@postSearch']);

	Route::put('assign-section/update/{class_id}/{department_id}', ['as' => 'setting.assign_section.update', 'uses' => 'SettingAssignSectionController@update']);
	Route::put('assign-shift/update/{class_id}/{department_id}', ['as' => 'setting.assign_shift.update', 'uses' => 'SettingAssignShiftController@update']);	
	Route::put('assign-subject/update/{class_id}/{department_id}', ['as' => 'setting.assign_subject.update', 'uses' => 'SettingAssignSubjectController@update']);

	// Uncount Subject (update)
	Route::put('uncount-subject/update/{class_id}/{department_id}', ['as' => 'setting.uncount_subject.update', 'uses' => 'SettingUncountSubjectController@update']);

	Route::put('assign-exam-particle/update/{class_id}/{department_id}/{subject_id}', ['as' => 'setting.assign_exam_particle.update', 'uses' => 'SettingAssignExamParticleController@update']);	
	Route::put('grade-system-status/{id}', ['as' => 'setting.grade_system.status', 'uses' => 'SettingGradeSystemController@status']);
	Route::put('publish-result/update/{academic_year}/{classe_id}/{exam_id}', ['as' => 'setting.publish_result.update', 'uses' => 'SettingPublishResultController@update']);
	Route::put('studentpanel/{id}', ['as' => 'setting.studentpanel.status', 'uses' => 'SettingStudentpanelController@status']);

	Route::delete('assign-section/delete/{class_id}/{department_id}', ['as' => 'setting.assign_section.destroy', 'uses' => 'SettingAssignSectionController@destroy']);
	Route::delete('assign-shift/delete/{class_id}/{department_id}', ['as' => 'setting.assign_shift.destroy', 'uses' => 'SettingAssignShiftController@destroy']);
	Route::delete('assign-subject/delete/{class_id}/{department_id}', ['as' => 'setting.assign_subject.destroy', 'uses' => 'SettingAssignSubjectController@destroy']);

	// Uncount Subject (destroy)
	Route::delete('uncount-subject/delete/{class_id}/{department_id}', ['as' => 'setting.uncount_subject.destroy', 'uses' => 'SettingUncountSubjectController@destroy']);

	Route::delete('assign-exam-particle/delete/{class_id}/{department_id}/{subject_id}', ['as' => 'setting.assign_exam_particle.destroy', 'uses' => 'SettingAssignExamParticleController@destroy']);
	Route::delete('grade-scale/{scale_id}', ['as' => 'setting.grade_system.destroy_scale', 'uses' => 'SettingGradeSystemController@destroyScale']);	
	Route::delete('publish-result/delete/{academic_year}/{classe_id}/{exam_id}', ['as' => 'setting.publish_result.destroy', 'uses' => 'SettingPublishResultController@destroy']);

	Route::any('search/subject', ['as' => 'setting.subject.search', 'uses' => 'SettingSubjectController@search']);

});

Route::group(['prefix' => 'exam', 'before' => ['auth.school','auth.exam']], function() {

	Route::resource('mark', 'ExamMarkController');
	Route::resource('meritlist', 'ExamMeritlistController', ['except' => ['edit', 'update']]);

	Route::get('meritlistold/old', ['as' => 'exam.newmeritlist.indexold', 'uses' => 'ExamMeritlistController@indexOld']);
	Route::get('meritlistold/showold/{id}', ['as' => 'exam.newmeritlist.showold', 'uses' => 'ExamMeritlistController@showold']);
	Route::get('meritlist/remarks/{id}', ['as' => 'exam.newmeritlist.remarks', 'uses' => 'ExamMeritlistController@RemarksAdd']);
	Route::post('meritlistremarks/store', ['as' => 'exam.meritlistremarks.store', 'uses' => 'ExamMeritlistController@remarkstore']);
	Route::any('meritlistold/download', ['as' => 'exam.newmeritlist.download', 'uses' => 'ExamMeritlistController@PDFDownload']);
	Route::get('newmeritlist/create', ['as' => 'exam.newmeritlist.create', 'uses' => 'ExamNewMeritlistController@create']);
	Route::post('newmeritlist/store', ['as' => 'exam.newmeritlist.store', 'uses' => 'ExamNewMeritlistController@store']);

	Route::get('mark/filterload/{classe_id}', 'ExamMarkController@getFilterload');	
	Route::get('mark/filterload-b/{classe_id}/{department_id}', 'ExamMarkController@getFilterloadB');		
	Route::get('tabulation/create', ['as' => 'exam.tabulation.create', 'uses' => 'ExamTabulationController@create']);
	Route::get('transcript/create', ['as' => 'exam.transcript.create', 'uses' => 'ExamTranscriptController@create']);
	Route::get('custom-meritlist-form', ['as' => 'exam.custom.meritlist.create', 'uses' => 'ExamMeritlistController@customMerit']);

	Route::get('newtranscript/create', ['as' => 'exam.newtranscript.create', 'uses' => 'ExamNewTranscriptController@create']);
	Route::any('newtranscript/student-list', ['as' => 'exam.newtranscript.studentlist', 'uses' => 'ExamNewTranscriptController@studentlist']);
	Route::any('newtranscript/generate', ['as' => 'exam.newtranscript.generate', 'uses' => 'ExamNewTranscriptController@generate']);
	
	Route::get('tabulation/filterload/{classe_id}', 'ExamTabulationController@getFilterload');	
	Route::get('tabulation/filterload-b/{classe_id}/{department_id}', 'ExamTabulationController@getFilterloadB');
	Route::get('transcript/filterload/{classe_id}', 'ExamTranscriptController@getFilterload');	
	Route::get('transcript/filterload-b/{classe_id}/{department_id}', 'ExamTranscriptController@getFilterloadB');
	Route::get('meritlist/filterload/{classe_id}', 'ExamMeritlistController@getFilterload');	
	Route::get('meritlist/filterload-b/{classe_id}/{department_id}', 'ExamMeritlistController@getFilterloadB');
	Route::get('filterload/{classe_id}', 'ExamMeritlistController@getFilterload');	
	Route::get('filterload-b/{classe_id}/{department_id}', 'ExamMeritlistController@getFilterloadB');

	Route::get('newmeritlist/filterload/{classe_id}', 'ExamNewMeritlistController@getFilterload');	
	Route::get('newmeritlist/filterload-b/{classe_id}/{department_id}', 'ExamNewMeritlistController@getFilterloadB');

	Route::any('input-exam-mark', ['as' => 'exam.mark.input_mark', 'uses' => 'ExamMarkController@inputMark']);
	Route::any('search/exam-mark', ['as' => 'exam.mark.search', 'uses' => 'ExamMarkController@search']);	
	Route::any('tabulation/result', ['as' => 'exam.tabulation.result', 'uses' => 'ExamTabulationController@result']);
	Route::post('tabulation-pdf', ['as' => 'tabulation.pdf', 'uses' => 'ExamTabulationController@PDFTabulation']);

	Route::any('transcript/student-list', ['as' => 'exam.transcript.studentlist', 'uses' => 'ExamTranscriptController@studentlist']);
	Route::any('transcript/generate', ['as' => 'exam.transcript.generate', 'uses' => 'ExamTranscriptController@generate']);
	Route::any('newtranscript/generate', ['as' => 'exam.newtranscript.generate', 'uses' => 'ExamTranscriptController@generateNew']);
// 	Route::any('custom-meritlist', ['as' => 'exam.custom.meritlist', 'uses' => 'ExamMeritlistController@generateCustomMerit']);
    Route::any('custom-meritlist', ['as' => 'exam.custom.meritlist', 'uses' => 'ExamNewMeritlistController@generateCustomMerit']);
	Route::any('search/exam-meritlist', ['as' => 'exam.meritlist.search', 'uses' => 'ExamMeritlistController@search']);

});

// Inventory Module 
Route::group(['prefix' => 'inventory', 'before' => ['auth.school', 'auth.inventory']], function() {

	Route::resource('inventory_item', 'InventoryItemController');
	Route::resource('inventory_category', 'InvCategoryController');
	Route::resource('inventory_unit', 'InvUnitController');
	Route::resource('inv_report', 'InventoryReportController');
	Route::resource('inventory_store', 'InvStoreController');
	Route::resource('inventory_stock_in', 'InvStockInController');
	Route::resource('inventory_stock_out', 'InvStockOutController');
	Route::resource('inventory_stock_store', 'InvStockStoreController');
	Route::resource('inventory_out_store', 'InvOutStoreController');
	Route::resource('inventory_sub_item', 'InventorySubItemController', ['only' => ['index', 'update', 'destroy']]);

	Route::get('/item_report',['as' => 'report.inventory', 'uses' => 'InventoryReportController@inventory'] );
	Route::get('/store_report',['as' => 'report.store', 'uses' => 'InventoryReportController@storeReport'] );
	Route::get('/csv',['as' => 'report.inventory.csv', 'uses' => 'InventoryReportController@csvForm'] );
	Route::any('/search',['as' =>'report.inventory.search','uses' => 'InventoryReportController@searchInventory']);
	Route::get('item-pdf/{id}',['as'=>'report.item-pdf','uses'=>'InventoryReportController@itemPdf']);
	Route::get('store-pdf/{id}',['as'=>'report.store-pdf','uses'=>'InventoryReportController@storePdf']);
	Route::get('item-details/{id}', 'InventoryReportController@getItemDetails');
	Route::get('item-location/{id}', 'InventoryReportController@getItemLocation');

	Route::get('stock_in/store_assign/{id}', 'InvStockStoreController@assignStoreSelect');
	Route::get('stock_in/serial_assign/{id}', 'InvStockStoreController@assignSerial');
	Route::get('stock_in/serial_store/{id}', 'InvStockStoreController@assignSerialStore');
	Route::get('stock_in/serial_store_assign/{id}', 'InvStockStoreController@SerialAssignStore');

	Route::get('stock_in/find_level_1/{id}', 'InvStockStoreController@getLevel1');
	Route::get('stock_in/find_level_2/{id}', 'InvStockStoreController@getLevel2');
	Route::get('stock_in/find_level_3/{id}', 'InvStockStoreController@getLevel3');
	Route::get('stock_in/serial_store2_assign/{id}', 'InvStockStoreController@SlAssSt2');
	Route::get('inventory_stock_store/delrow/{id}', 'InvStockStoreController@deleteRow');
	Route::get('inventory_stock_store/delrow2/{id}', 'InvStockStoreController@deleteRow2');
	Route::get('inventory_stock_store/store_assign/{id}', 'InvStockStoreController@assignStoreSelect');

	Route::get('inventory_stock_in/filterload-item/{id}', 'InvStockInController@getItem');
	Route::get('inventory_stock_out/filterload-item/{id}', 'InvStockOutController@getItem');
	Route::get('inventory_stock_in/filterload-b/{id}', 'InvStockInController@getFilterload');
	Route::get('inventory_stock_out/filterload-b/{id}', 'InvStockOutController@getFilterload');
	Route::get('stock_in/delrow/{id}', 'InvStockInController@deleteRow');
	Route::get('stock_out/delrow/{id}', 'InvStockOutController@deleteRow');
	Route::get('stock_in/filterload-details/{id}', 'InvStockInController@getDetails');
	Route::get('stock_out/filterload-details/{id}', 'InvStockOutController@getDetails');
	Route::get('voucher-download/{id}', ['as' => 'voucher.download', 'uses' => 'InvStockOutController@voucherDownload']);

	Route::get('store_out/srStoreSel/{id}', 'InvOutStoreController@srStoreSel');
	Route::get('store_out/srStoreAss/{id}', 'InvOutStoreController@srStoreAss');
	Route::get('store_out/srStrCheckBox/{id}', 'InvOutStoreController@srStrCheckBox');
	Route::get('store_out/details/{id}', 'InvOutStoreController@getDetails');
	Route::resource('inventory_catalog', 'InvCatalogController');

	Route::get('stock_in/save_to_draft', 'InvStockInController@saveDraft');
	Route::get('stock_out/save_to_draft', 'InvStockOutController@saveDraft');
	Route::get('assign-L1',['as' => 'inventory.asgn-1', 'uses' => 'InvCatalogController@assignL1'] );
  	Route::get('L1-Str/{id}',['as' => 'inventory.asgn-1-store', 'uses' => 'InvCatalogController@asgnStrL1'] );
  	Route::post('store-L1',['as' => 'inventory.l1.store', 'uses' => 'InvCatalogController@assignL1DB'] );

  	Route::get('assign-L2',['as' => 'inventory.asgn-2', 'uses' => 'InvCatalogController@assignL2'] );
  	Route::get('L2-Str/{id}',['as' => 'inventory.asgn-2-store', 'uses' => 'InvCatalogController@asgnStrL2'] );
  	Route::post('store-L2',['as' => 'inventory.l2.store', 'uses' => 'InvCatalogController@assignL2DB'] );

  	Route::get('assign-L3',['as' => 'inventory.asgn-3', 'uses' => 'InvCatalogController@assignL3'] );
  	Route::get('L3-Str/{id}',['as' => 'inventory.asgn-3-store', 'uses' => 'InvCatalogController@asgnStrL3'] );
  	Route::post('store-L3',['as' => 'inventory.l3.store', 'uses' => 'InvCatalogController@assignL3DB'] );    

	Route::any('search/icost', ['as' => 'inventory.icost.search', 'uses' => 'InventoryCostController@search']);
	Route::any('search/inventory-sub-item', ['as' => 'inventory.inventory_sub_item.search', 'uses' => 'InventorySubItemController@search']);

});
// End of Inventory Module


// Account Module

Route::group(['prefix' => 'account', 'before' => ['auth.school', 'auth.inventory']], function() {
	Route::get('filterload/{classe_id}', 'AccountFeeCollectionController@getFilterload');

	Route::resource('account_category', 'AccountCategoryController');
	Route::resource('account_sector', 'AccountSectorController');
	Route::resource('account_payslip', 'AccountPayslipController');
	Route::resource('account_teacher_salary', 'AccountTeacherSalaryController');
	Route::resource('account_expenses', 'AccountExpensesController');
	Route::resource('account_income', 'AccountIncomeController');
	Route::resource('account_report', 'AccountReportController');
	
	Route::get('report/audit/form',['as' => 'account.report.audit.form', 'uses' => 'AccountReportController@audit_report_index']);
	Route::post('report/audit/search',['as' => 'account.report.audit.search', 'uses' => 'AccountReportController@audit_report_search']);
	Route::post('report/audit/download',['as' => 'account.report.audit.download', 'uses' => 'AccountReportController@audit_report_download']);
	
	Route::get('report/sector/expense/form',['as' => 'account.report.sector.expense.form', 'uses' => 'AccountReportController@sector_report_expense_index']);
	Route::post('report/sector/expense/search',['as' => 'account.report.sector.expense.search', 'uses' => 'AccountReportController@sector_expense_report_search']);
	Route::post('report/sector/expense/download',['as' => 'account.report.sector.expense.download', 'uses' => 'AccountReportController@sector_expense_report_download']);
	
	
	Route::get('report/sector/income/form',['as' => 'account.report.sector.income.form', 'uses' => 'AccountReportController@sector_report_income_index']);
	Route::post('report/sector/income/search',['as' => 'account.report.sector.income.search', 'uses' => 'AccountReportController@sector_income_report_search']);
	Route::post('report/sector/income/download',['as' => 'account.report.sector.income.download', 'uses' => 'AccountReportController@sector_income_report_download']);
	//monthly expense report
	Route::get('report/month/expense/form',['as' => 'account.report.month.expense.form', 'uses' => 'AccountReportController@month_report_expense_index']);
	Route::post('report/month/expense/search',['as' => 'account.report.month.expense.search', 'uses' => 'AccountReportController@month_expense_report_search']);
	Route::post('report/month/expense/download',['as' => 'account.report.month.expense.download', 'uses' => 'AccountReportController@month_expense_report_download']);
	
	//monthly income report
	Route::get('report/month/income/form',['as' => 'account.report.month.income.form', 'uses' => 'AccountReportController@month_report_income_index']);
	Route::post('report/month/income/search',['as' => 'account.report.month.income.search', 'uses' => 'AccountReportController@month_income_report_search']);
	Route::post('report/month/income/download',['as' => 'account.report.month.income.download', 'uses' => 'AccountReportController@month_income_report_download']);
	
	//category based
	Route::get('report/category/form',['as' => 'account.report.category.form', 'uses' => 'AccountReportController@report_category_index']);
	Route::post('report/category/search',['as' => 'account.report.category.search', 'uses' => 'AccountReportController@report_category_search']);
	Route::post('report/category/download',['as' => 'account.report.category.download', 'uses' => 'AccountReportController@report_category_download']);
	
	//salary report
	Route::get('report/salary/form',['as' => 'account.report.salary.form', 'uses' => 'AccountReportController@report_salary_index']);
	Route::post('report/salary/search',['as' => 'account.report.salary.search', 'uses' => 'AccountReportController@report_salary_search']);
	Route::post('report/salary/download',['as' => 'account.report.salary.download', 'uses' => 'AccountReportController@report_salary_download']);
	//monthly Fee report
	Route::get('report/monthlyFee/form',['as' => 'account.report.monthlyFee.form', 'uses' => 'AccountReportController@report_monthlyFee_index']);
	Route::post('report/monthlyFee/search',['as' => 'account.report.monthlyFee.search', 'uses' => 'AccountReportController@report_monthlyFee_search']);
	Route::post('report/monthlyFee/download',['as' => 'account.report.monthlyFee.download', 'uses' => 'AccountReportController@report_monthlyFee_download']);


	Route::post('account_teacher_salary/search',['as' => 'account.account_teacher_salary.search', 'uses' => 'AccountTeacherSalaryController@teacher_salary_search']);
	Route::get('salary/vouchar/{id}',['as' => 'account.account_teacher_salary.vouchar', 'uses' => 'AccountTeacherSalaryController@vouchar']);
	Route::post('salary/vouchar/download',['as' => 'account.salary.vouchar.download', 'uses' => 'AccountTeacherSalaryController@vouchar_download']);
	
	Route::get('salary/vouchar/tax/{id}',['as' => 'account.account_teacher_salary.tax.vouchar', 'uses' => 'AccountTeacherSalaryController@tax_vouchar']);
	Route::post('salary/vouchar/tax/download',['as' => 'account.salary.tax.vouchar.download', 'uses' => 'AccountTeacherSalaryController@tax_vouchar_download']);

	Route::get('department_filter/{class_id}','AccountPayslipController@department_filter');
	Route::get('payslip/student/show/{payslip_id}',['as' => 'account.payslip.students','uses'=>'AccountPayslipController@show_student_payslip_asign']);
	Route::post('payslip/student/generate',['as' => 'account.payslip.student.generate','uses'=>'AccountPayslipController@generate']);
	Route::post('account_payslip/sector/assign',['as' => 'account.account_payslip.sector.assign', 'uses' => 'AccountPayslipController@sector_assign']);
	Route::get('account_payslip/student/show/{payslip_id}',['as' => 'account.payslip.student.show', 'uses' => 'AccountPayslipController@student_show']);
	Route::get('account_payslip/student/download/{payslip_id}',['as' => 'account.payslip.student.download', 'uses' => 'AccountPayslipController@student_download']);
	Route::resource('account_fee_collection', 'AccountFeeCollectionController');
	Route::post('account/fee/collection/search',['as' => 'account.fee_collection.search', 'uses' => 'AccountFeeCollectionController@search']);
	Route::get('account/fee/collection/download/{fee_id}',['as' => 'account.fee_collection.download', 'uses' => 'AccountFeeCollectionController@fee_collection_download']);
	Route::get('payslipfilter/{class_id}/{year}','FilterController@payslip_filter');


});


//end account Module


Route::group(['prefix' => 'messaging', 'before' => ['auth.school','auth.messaging']], function() {

	Route::resource('smstemplate', 'MessagingSmsTemplateController', ['except' => ['show']]);
	Route::resource('phonebook', 'MessagingPhonebookController', ['except' => ['show']]);
	Route::resource('phonebook_category', 'MessagingPhonebookCategoryController', ['except' => ['show']]);
	Route::resource('sendsms_guardian', 'MessagingSendSmsGuardianController', ['only' => ['index', 'store', 'show']]);
	
	Route::any('sms_result', ['as' => 'messaging.sendsms_guardian.result', 'uses' => 'MessagingSendSmsGuardianController@result']);	
	Route::any('sms_result_send', ['as' => 'messaging.sendsms_guardian.result.store', 'uses' => 'MessagingSendSmsGuardianController@result_send']);	
	
	Route::any('teacher-sms', ['as' => 'messaging.sendsms_guardian.teacherindex', 'uses' => 'MessagingSendSmsGuardianController@teacherIndex']);
	Route::any('sendsms-teacher', ['as' => 'messaging.sendsms_guardian.sendsmsteacher', 'uses' => 'MessagingSendSmsGuardianController@phoneBook']);
	Route::any('send_sms_phonebook', ['as' => 'messaging.phonebook.smsstore', 'uses' => 'MessagingSendSmsGuardianController@phoneBookSms_send']);
	Route::any('teachersms/{id}', ['as' => 'messaging.sendsms_guardian.teachersms', 'uses' => 'MessagingSendSmsGuardianController@showPhonebook']);

	Route::get('filterload/{classe_id}', 'MessagingSendSmsGuardianController@getFilterload');	
	Route::get('filterload-class-dept/{classe_id}/{department_id}', 'MessagingSendSmsGuardianController@getFilterloadA');
	Route::get('filterload-message/{smstemplate_id}', 'MessagingSendSmsGuardianController@getFilterloadMessage');
	Route::get('balance', ['as' => 'messaging.balance', 'uses' => 'MessagingPagesController@balance']);

	Route::post('resend-sms-guardian/{id}', ['as' => 'messaging.sendsms_guardian.resend', 'uses' => 'MessagingSendSmsGuardianController@resend']);

	Route::any('search/phonebook', ['as' => 'messaging.phonebook.search', 'uses' => 'MessagingPhonebookController@search']);	
	Route::any('sendsms-to-guardian', ['as' => 'messaging.sendsms_guardian.create', 'uses' => 'MessagingSendSmsGuardianController@create']);

});

Route::group(['prefix' => 'pdf'], function() {

	Route::get('test', ['as' => 'pdf.test', 'uses' => 'PdfController@test']);

	Route::any('tabulation', ['as' => 'pdf.tabulation', 'uses' => 'PdfTabulationController@index', 'before' => 'auth.school']);
	Route::any('transcript-v1', ['as' => 'pdf.transcript', 'uses' => 'PdfTranscriptController@index', 'before' => 'auth.studentpanel']);
	Route::any('transcript', ['as' => 'pdf.transcript.b', 'uses' => 'PdfTranscriptController@indexB', 'before' => 'auth.studentpanel']);
	Route::any('transcript-generate', ['as' => 'pdf.transcript.generate', 'uses' => 'PdfTranscriptController@generate', 'before' => 'auth.school']);
	Route::any('meritlist', ['as' => 'pdf.meritlist', 'uses' => 'PdfMeritlistController@index', 'before' => 'auth.school']);
	Route::any('idcard', ['as' => 'pdf.idcard', 'uses' => 'PdfIdcardController@index', 'before' => 'auth.school']);
	Route::post('idcard-front', ['as' => 'pdf.idcard.front', 'uses' => 'StudentIdcardController@front']);
	Route::any('idcard-student', ['as' => 'pdf.idcard.student', 'uses' => 'PdfIdcardController@student', 'before' => 'auth.school']);

});

Route::group(['prefix' => 'studentpanel'], function() {

	Route::get('/', ['as' => 'studentpanel.login', 'uses' => 'StudentpanelController@login']);

	Route::post('login', ['as' => 'studentpanel.login.post', 'uses' => 'StudentpanelController@postLogin']);

	Route::group(['before' => 'auth.studentpanel'], function() {

		Route::get('home', ['as' => 'studentpanel.home', 'uses' => 'StudentpanelController@home']);
		Route::get('exit', ['as' => 'studentpanel.exit', 'uses' => 'StudentpanelController@exitStudentPanel']);
		Route::get('transcript/create', ['as' => 'transcript.create', 'uses' => 'TranscriptController@create']);
		Route::get('transcript/filterload/{classe_id}', 'TranscriptController@getFilterload');	
		Route::get('transcript/filterload-b/{classe_id}/{department_id}', 'TranscriptController@getFilterloadB');

		Route::any('transcript/generate', ['as' => 'transcript.generate', 'uses' => 'TranscriptController@generate']);	
		Route::any('transcript/generate-b', ['as' => 'transcript.generate.b', 'uses' => 'TranscriptController@generateB']);

		Route::any('student/profile', ['as' => 'student.profile', 'uses' => 'ProfileController@viewProfile']);

		Route::any('student/paymentinfo', ['as' => 'studentfees.paymentinfo', 'uses' => 'StudentPayfeeController@paymentInfo']);
		Route::any('student/submitpayment', ['as' => 'studentfees.submitpayment', 'uses' => 'StudentPayfeeController@submitPayment']);
		Route::any('submit-payfees', ['as' => 'studentfees.submitayfees.store', 'uses' => 'StudentPayfeeController@submitPayfees']);
		Route::any('payslip/download', ['as' => 'payslip.download', 'uses' => 'StudentPayfeeController@payslipDownload']);
		Route::any('payment-status', ['as' => 'student.payment.status', 'uses' => 'StudentPayfeeController@paymentStatus']);
		// Student Notice
		Route::get('student/notice', ['as' => 'student.notice.index', 'uses' => 'StudentNoticeController@index']);
		Route::get('student/notice/{id}', ['as' => 'student.notice.view', 'uses' => 'StudentNoticeController@show']);
		Route::post('student/notice-download/{id}', ['as' => 'student.notice.download', 'uses' => 'StudentNoticeController@getDownload']);
		//Student Syllabus
		Route::get('student/syllabus', ['as' => 'student.syllabus.index', 'uses' => 'StudentSyllabusController@index']);
	
		//Student Board book
		Route::get('student/board/book', ['as' => 'student.book.index', 'uses' => 'StudentBookController@index']);
	
		//Student Board book
		Route::get('student/elearning/video', ['as' => 'student.elearning.index', 'uses' => 'StudentBookController@show']);
	});

});

/**
 * Get
 */
Route::get('/', ['as' => 'home', 'uses' => 'PagesController@home']);
Route::get('home', ['as' => 'dashboard', 'uses' => 'PagesController@dashboard', 'before' => 'auth.school']);
Route::get('login', ['as' => 'user.login', 'uses' => 'UserController@getLogin']);
Route::get('logout', ['as' => 'user.logout', 'uses' => 'UserController@getLogout']);

/**
 * Post
 */
Route::post('login', ['as' => 'user.login.post', 'uses' => 'UserController@postLogin']);