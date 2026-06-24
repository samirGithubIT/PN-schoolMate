<?php

class SettingAssignSectionController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.setting.section_setup');			
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);		

	}



	public function index() {

		$title = 'Easy SchoolMate - Section Assign';
		$breadcrumb = 'setting.assign_section.index:Class Section|Dashboard';
		$classes = Classe::orderBy('id')->paginate(Esm::paginate());

		return View::make('setting.assign_section.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes);

	}



	public function edit($class_id,$department_id) {

		$title = 'Easy SchoolMate - Assign Section';
		$breadcrumb = 'setting.assign_section.index:Class Section|Assign Class Section';
		$sections = Section::orderBy('id')->get();		

		return View::make('setting.assign_section.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClass_id($class_id)
					->withDepartment_id($department_id)
					->withSections($sections);

	}



	public function update($class_id,$department_id) {

		if($class_id !== Input::get('class_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		if($department_id !== Input::get('department_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$class_has_department = ClasseDepartment::whereClasse_id($class_id)->whereDepartment_id($department_id)->count();

		if($class_has_department == 0) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		//Delete & Insert = Update ClasseSection
		ClasseSection::whereClasse_id($class_id)->whereDepartment_id($department_id)->delete();

		$sections_id = [];
		$sections = Section::get();
		if($sections->count() > 0) :
			foreach($sections as $section) :
				$sec_id = $section->id;

				if(Input::get('section-' . $sec_id) == $sec_id) :
					$sections_id[] = $sec_id;
				endif;	
			endforeach;

			if(count($sections_id) > 0) :
				foreach($sections_id as $section_id) :
					$data_array = ['classe_id' => $class_id, 'department_id' => $department_id, 'section_id' => $section_id];
					Classesection::create($data_array);
				endforeach;	
			endif;	
		endif;

		$count = Classe::where('id', '<=', $class_id)->count();
		$page = ceil($count/Esm::paginate());			

		$message = 'You have successfully updated the class section';		
		return Redirect::route('setting.assign_section.index', ['page' => $page])
						->withMessage($message)
						->withId($class_id)
						->withDepartment_id($department_id);			

	}



	public function destroy($class_id,$department_id) {

		if($class_id !== Input::get('class_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		if($department_id !== Input::get('department_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$class_has_department = ClasseDepartment::whereClasse_id($class_id)->whereDepartment_id($department_id)->count();

		if($class_has_department == 0) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		ClasseSection::whereClasse_id($class_id)->whereDepartment_id($department_id)->delete();

		$error_message = 'You have unassigned all section';
		return Redirect::back()->withError_message($error_message);				

	}	



}

?>