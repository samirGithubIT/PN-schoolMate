<?php

class AdminSchoolController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);

	}



	public function index() {

		$title = 'Easy SchoolMate - School Management';
		$breadcrumb = 'admin.school.index:School Management|Dashboard';
		$schools = School::orderBy('id')->paginate(Esm::paginate());

		return View::make('admin.school.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withSchools($schools);

	}



	public function create() {

		$title = 'Easy SchoolMate - Add School';
		$breadcrumb = 'admin.school.index:School Management|Add School';

		return View::make('admin.school.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);

	}



	public function store() {

		$data = Input::all();
		$validation = School::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		$logo = Input::file('logo');
		$filename = rand(1, 999999999) . $logo->getClientOriginalName();
		$upload_path = public_path('upload/logo/' . $filename);
		$db_path = '/upload/logo/' . $filename;

		Image::make($logo->getRealPath())->save($upload_path);		

		$db_sign = '';
		if(Input::hasFile('signature')) :
			$signature = Input::file('signature');
			$filenm = rand(1, 999999999) . $signature->getClientOriginalName();
			$upload_sign = public_path('upload/signature/' . $filenm);
			$db_sign = '/upload/signature/' . $filenm;

			Image::make($signature->getRealPath())->save($upload_sign);	
		endif;		

		//Insert School
		$school = new School;
		$school->name = Input::get('name');
		$school->address = Input::get('address');
		$school->website = Input::get('website');				
		$school->phone = Input::get('phone');
		$school->logo = $db_path;
		$school->highest_post = Input::get('highest_post');
		$school->signature = $db_sign;
		$school->database = Input::get('database');
		$school->studentpanel_password = Input::get('studentpanel_password');
		$school->sms_username = Input::get('sms_username');
		$school->sms_password = Input::get('sms_password');
		$school->save();

		//Page
		$page = ceil(School::count()/Esm::paginate());
		$id = $school->id;

		$message = 'You have successfully created a new school';
		return Redirect::route('admin.school.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function show($id) {

		$exist = School::whereId($id)->count();

		if($exist == 0) :
			$error_message = 'There is no school with this id';
			return Redirect::route('admin.school.index')->withError_message($error_message);
		endif;	

		$school = School::find($id);

		$title = 'Easy SchoolMate - School - ' . $school->name;
		$breadcrumb = 'admin.school.index:School Management|School - ' . $school->name;

		return View::make('admin.school.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withSchool($school);

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Edit School';
		$breadcrumb = 'admin.school.index:School Management|Edit School';
		$school = School::find($id);

		return View::make('admin.school.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withSchool($school);

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';			
			return Redirect::back()->withError_message($error_message);
		endif;	

		$data = Input::all();
		$validation = School::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;	

		//Update School
		$school = School::find($id);

		if(Input::hasFile('logo')) :

			$logo = Input::file('logo');
			$filename = rand(1, 999999999) . $logo->getClientOriginalName();
			$upload_path = public_path('upload/logo/' . $filename);
			$db_path = '/upload/logo/' . $filename;

			Image::make($logo->getRealPath())->save($upload_path);

			//unlink existing logo
			if($school->logo != '') :			
				$unlink_path = public_path($school->logo); 
				if(file_exists($unlink_path)) :
					unlink($unlink_path);	
				endif;
			endif;	

			$school->logo = $db_path;			

		endif;

		if(Input::hasFile('signature')) :

			$signature = Input::file('signature');
			$filenm = rand(1, 999999999) . $signature->getClientOriginalName();
			$upload_sign = public_path('upload/signature/' . $filenm);
			$db_sign = '/upload/signature/' . $filenm;

			Image::make($signature->getRealPath())->save($upload_sign);

			//unlink existing signature
			if($school->signature != '') :
				$unlink_path = public_path($school->signature); 
				if(file_exists($unlink_path)) :
					unlink($unlink_path);	
				endif;	
			endif;

			$school->signature = $db_sign;			

		endif;		

		$school->name = Input::get('name');
		$school->address = Input::get('address');
		$school->website = Input::get('website');				
		$school->phone = Input::get('phone');
		$school->highest_post = Input::get('highest_post');		
		$school->database = Input::get('database');
		$school->studentpanel_password = Input::get('studentpanel_password');		
		$school->sms_username = Input::get('sms_username');
		$school->sms_password = Input::get('sms_password');		
		$school->update();

		//Page Count
		$count = School::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the school';
		return Redirect::route('admin.school.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		User::whereSchool_id($id)->delete();

		$school = School::find($id);

		//unlink existing logo
		if($school->logo != '') :
			$unlink_path = public_path($school->logo); 
			if(file_exists($unlink_path)) :
				unlink($unlink_path);	
			endif;
		endif;

		//unlink existing signature
		if($school->signature != '') :		
			$unlink_sign = public_path($school->signature); 
			if(file_exists($unlink_sign)) :
				unlink($unlink_sign);	
			endif;	
		endif;	

		$school->delete();

		$error_message = 'You have deleted the school';
		return Redirect::back()->withError_message($error_message);	

	}



	public function studentpanel($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$studentpanel = Input::get('studentpanel');

		if($studentpanel != 1 && $studentpanel != 0) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		
		
		$school = School::find($id);
		$school->studentpanel = $studentpanel;
		$school->update();

		if($studentpanel == 1) :
			$message = 'You have opened student panel of the school';
			return Redirect::back()->withMessage($message)->withId($id);
		else :
			$error_message = 'You have closed student panel of the school';
			return Redirect::back()->withError_message($error_message)->withId($id);		
		endif;			

	}	



}