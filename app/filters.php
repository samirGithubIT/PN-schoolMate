<?php

/*
|--------------------------------------------------------------------------
| Application & Route Filters
|--------------------------------------------------------------------------
|
| Below you will find the "before" and "after" events for the application
| which may be used to do any work before or after a request into your
| application. Here you may also register your custom route filters.
|
*/

App::before(function($request)
{
	//
});


App::after(function($request, $response)
{
	//
});

/*
|--------------------------------------------------------------------------
| Authentication Filters
|--------------------------------------------------------------------------
|
| The following filters are used to verify that the user of the current
| session is logged into this application. The "basic" filter easily
| integrates HTTP Basic authentication for quick, simple checking.
|
*/

Route::filter('auth', function()
{
	if (Auth::guest())
	{
		if (Request::ajax())
		{
			return Response::make('Unauthorized', 401);
		}
		else
		{
			return Redirect::guest('login');
		}
	}
});


Route::filter('auth.basic', function()
{
	return Auth::basic();
});

/*
|--------------------------------------------------------------------------
| Guest Filter
|--------------------------------------------------------------------------
|
| The "guest" filter is the counterpart of the authentication filters as
| it simply checks that the current user is not logged in. A redirect
| response will be issued if they are, which you may freely change.
|
*/

Route::filter('guest', function()
{
	if (Auth::check()) return Redirect::to('/');
});

Route::filter('auth.admin', function()
{
	if (Auth::guest() || Auth::user()->type != 1) 
	{
		$error_msg = 'You don\'t have permission to access admin panel';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($error_msg);
		else :
			return Redirect::route('home');
		endif;
	}	
});

Route::filter('auth.school', function()
{
	if (Auth::guest() || Auth::user()->type != 2) 
	{
		$error_msg = 'You don\'t have permission to access the panel';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($error_msg);
		else :
			return Redirect::route('home');
		endif;
	}	
});

Route::filter('auth.studentpanel', function()
{
	if (!Session::get('school_db')) : 
		$error_msg = 'You have not selected your school';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($error_msg);
		else :
			return Redirect::route('studentpanel.login')->withError_message($error_msg);
		endif;
	endif;	
});

/**
 * Access Permission Authentication
 */
Route::filter('auth.view', function()
{
	if(!Entrust::can('view')) :
		$view_msg = 'You don\'t have permission to view the content';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($view_msg);
		else :
			return Redirect::route('home');
		endif;
	endif;	
});

Route::filter('auth.create', function()
{
	if(!Entrust::can('create')) :
		$create_msg = 'You don\'t have permission to add new one';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($create_msg);
		else :
			return Redirect::route('home');
		endif;
	endif;	
});

Route::filter('auth.edit', function()
{
	if(!Entrust::can('edit')) :
		$edit_msg = 'You don\'t have permission to edit';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($edit_msg);
		else :
			return Redirect::route('home');
		endif;
	endif;	
});

Route::filter('auth.delete', function()
{
	if(!Entrust::can('delete')) :
		$delete_msg = 'You don\'t have permission to delete';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($delete_msg);
		else :
			return Redirect::route('home');
		endif;
	endif;	
});

/**
 * Module Permission Authentication
 */
Route::filter('auth.setting', function()
{
	if(!Entrust::can('module.setting')) :
		$access_msg = 'You don\'t have permission to access settings module';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.student', function()
{
	if(!Entrust::can('module.student')) :
		$access_msg = 'You don\'t have permission to access student module';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.hrm', function()
{
	if(!Entrust::can('module.hrm')) :
		$access_msg = 'You don\'t have permission to access hrm module';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.attendance', function()
{
	if(!Entrust::can('module.attendance')) :
		$access_msg = 'You don\'t have permission to access attendance module';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.studentfee', function()
{
	if(!Entrust::can('module.studentfee')) :
		$access_msg = 'You don\'t have permission to access student fee module';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.notice', function()
{
	if(!Entrust::can('module.notice')) :
		$access_msg = 'You don\'t have permission to access notice board module';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.library', function()
{
	if(!Entrust::can('module.library')) :
		$access_msg = 'You don\'t have permission to access library module';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.exam', function()
{
	if(!Entrust::can('module.exam')) :
		$access_msg = 'You don\'t have permission to access exam module';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.inventory', function()
{
	if(!Entrust::can('module.inventory')) :
		$access_msg = 'You don\'t have permission to access inventory module';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.messaging', function()
{
	if(!Entrust::can('module.messaging')) :
		$access_msg = 'You don\'t have permission to access messaging module';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

/**
 * Setting's Sub Module Permission Authentication
 */
Route::filter('auth.setting.class_setup', function()
{
	if(!Entrust::can('setting.class_setup')) :
		$access_msg = 'You don\'t have permission to access class setup';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.setting.section_setup', function()
{
	if(!Entrust::can('setting.section_setup')) :
		$access_msg = 'You don\'t have permission to access section setup';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.setting.shift_setup', function()
{
	if(!Entrust::can('setting.shift_setup')) :
		$access_msg = 'You don\'t have permission to access shift setup';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.setting.subject_setup', function()
{
	if(!Entrust::can('setting.subject_setup')) :
		$access_msg = 'You don\'t have permission to access subject setup';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.setting.exam_setup', function()
{
	if(!Entrust::can('setting.exam_setup')) :
		$access_msg = 'You don\'t have permission to access exam setup';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.setting.letter_grade_setup', function()
{
	if(!Entrust::can('setting.letter_grade_setup')) :
		$access_msg = 'You don\'t have permission to access letter grade setup';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.setting.publish_result', function()
{
	if(!Entrust::can('setting.publish_result')) :
		$access_msg = 'You don\'t have permission to access publish result';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.setting.student_panel', function()
{
	if(!Entrust::can('setting.student_panel')) :
		$access_msg = 'You don\'t have permission to access student panel';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

/**
 * Student's Sub Module Permission Authentication
 */
Route::filter('auth.student.admission', function()
{
	if(!Entrust::can('student.admission')) :
		$access_msg = 'You don\'t have permission to access student admission';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.student.fourthsubject', function()
{
	if(!Entrust::can('student.fourth_subject')) :
		$access_msg = 'You don\'t have permission to access fourth subject';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.student.classreset', function()
{
	if(!Entrust::can('student.class_reset')) :
		$access_msg = 'You don\'t have permission to access class reset';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.student.update', function()
{
	if(!Entrust::can('student.update')) :
		$access_msg = 'You don\'t have permission to access student update';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.student.idcard', function()
{
	if(!Entrust::can('student.iD_card')) :
		$access_msg = 'You don\'t have permission to access student ID card';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.student.promotion', function()
{
	if(!Entrust::can('student.promotion')) :
		$access_msg = 'You don\'t have permission to access student promotion';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

/**
 * Exam's Sub Module Permission Authentication
 */
Route::filter('auth.exam.exam_marks', function()
{
	if(!Entrust::can('exam.exam_marks')) :
		$access_msg = 'You don\'t have permission to access exam marks';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.exam.tabulation_sheet', function()
{
	if(!Entrust::can('exam.tabulation_sheet')) :
		$access_msg = 'You don\'t have permission to access tabulation sheet';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.exam.transcript', function()
{
	if(!Entrust::can('exam.transcript')) :
		$access_msg = 'You don\'t have permission to access exam transcript';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.exam.meritlist', function()
{
	if(!Entrust::can('exam.meritlist')) :
		$access_msg = 'You don\'t have permission to access exam merit list';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

/**
 * Inventory's Sub Module Permission Authentication
 */
Route::filter('auth.inventory.item', function()
{
	if(!Entrust::can('inventory.item')) :
		$access_msg = 'You don\'t have permission to access inventory item';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.inventory.cost', function()
{
	if(!Entrust::can('inventory.cost')) :
		$access_msg = 'You don\'t have permission to access inventory cost';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

Route::filter('auth.inventory.sub_item', function()
{
	if(!Entrust::can('inventory.sub_item')) :
		$access_msg = 'You don\'t have permission to access inventory sub item';
		if(Auth::check()) :
			return Redirect::to(URL::previous())->withError_message($access_msg);
		else :
			return Redirect::route('home');
		endif;	
	endif;
});

/*
|--------------------------------------------------------------------------
| CSRF Protection Filter
|--------------------------------------------------------------------------
|
| The CSRF filter is responsible for protecting your application against
| cross-site request forgery attacks. If this special token in a user
| session does not match the one given in this request, we'll bail.
|
*/

Route::filter('csrf', function()
{
	if (Session::token() != Input::get('_token'))
	{
		throw new Illuminate\Session\TokenMismatchException;
	}
});
