<?php

class StudentUpdatePhotoController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.student.update');
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);

	}



	public function edit($academic_year, $classe_id, $department_id, $section_id) {

		$title = 'Easy SchoolMate - Edit Photo';
		$breadcrumb = 'student.updatebasic.index:Update Info|Edit Photo';		

		$academic_infos = AcademicInfo::whereAcademic_year($academic_year)->whereClasse_id($classe_id)->whereDepartment_id($department_id)->whereSection_id($section_id)->get();

		if($academic_infos->count() == 0) :
			$error_message = 'There is no student to edit photo';
			return Redirect::back()->withError_message($error_message);
		endif;	

		return View::make('student.update.edit-photo')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withAcademic_infos($academic_infos)
					->withAcademic_year($academic_year)
					->withClasse_id($classe_id)
					->withDepartment_id($department_id)
					->withSection_id($section_id);

	}



	public function upload() {

		//return 1;

		$data = Input::all();
		$validation = Photo::uploadValidate($data);

		$status = true;

		if($validation->fails()) :
			$status = false;
		endif;	

		$db_path = NULL;
		$academicinfo_id = Input::get('academicinfo_id');
		$student_id = AcademicInfo::whereId($academicinfo_id)->pluck('student_id');

		if($status == 1) :
			$has_photo = Photo::whereStudent_id($student_id)->first();

			if(isset($has_photo)) :
				$the_photo = Photo::find($has_photo->id);

				$photo = Input::file('photo');
				$filename = rand(1, 999999999) . $photo->getClientOriginalName();
				$upload_path = public_path('upload/photo/' . $filename);
				$db_path = '/upload/photo/' . $filename;

				Image::make($photo->getRealPath())->save($upload_path);

				//unlink existing logo
				if($the_photo->photo != '') :			
					$unlink_path = public_path($the_photo->photo); 
					if(file_exists($unlink_path)) :
						unlink($unlink_path);	
					endif;
				endif;	

				$the_photo->student_id = $student_id;
				$the_photo->photo = $db_path;	
				$the_photo->update();		
			else :
				$photo = Input::file('photo');
				$filename = rand(1, 999999999) . $photo->getClientOriginalName();
				$upload_path = public_path('upload/photo/' . $filename);
				$db_path = '/upload/photo/' . $filename;

				Image::make($photo->getRealPath())->save($upload_path);

				$new_photo = new Photo;
				$new_photo->student_id = $student_id;
				$new_photo->photo = $db_path;
				$new_photo->save();		
			endif;	
		endif;	

	    return Response::json(['success' => $status, 'academicinfo_id' => $academicinfo_id, 'db_path' => $db_path]);

	}
}