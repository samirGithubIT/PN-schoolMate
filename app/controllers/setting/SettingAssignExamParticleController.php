<?php

class SettingAssignExamParticleController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('auth.setting.exam_setup');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);
	}


	public function index() {

		$title = 'Easy SchoolMate - Assign Exam Particle';
		$breadcrumb = 'setting.assign_exam_particle.index:Subject Exam Particle|Dashboard';
		$classes = Classe::orderBy('id')->get();

		return View::make('setting.assign_exam_particle.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClasses($classes);
	}


	public function edit($class_id,$department_id,$subject_id) {

		$title = 'Easy SchoolMate - Assign Exam Particle';
		$breadcrumb = 'setting.assign_exam_particle.index:Subject Exam Particle|Assign Exam Particle';		
		$xmparticles = Xmparticle::orderBy('id')->get();
		$xmsubjects = ConfigExamSubject::whereClasse_id($class_id)->whereDepartment_id($department_id)->whereSubject_id($subject_id)->first();
	
		if(empty($xmsubjects)) {
			$xmsubjects = new ConfigExamSubject();
			$xmsubjects->total = null;
			$xmsubjects->pass = null;
			$xmsubjects->subject_convert = null;
		}

		return View::make('setting.assign_exam_particle.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withClass_id($class_id)
					->withDepartment_id($department_id)
					->withSubject_id($subject_id)
					->withXmparticles($xmparticles)
					->withXmsubjects($xmsubjects);
	}


	public function update($class_id,$department_id,$subject_id) {

		if($class_id !== Input::get('class_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		if($department_id !== Input::get('department_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		if($subject_id !== Input::get('subject_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$class_has_department = ClasseDepartment::whereClasse_id($class_id)->whereDepartment_id($department_id)->count();

		if($class_has_department == 0) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$class_has_subject = ClasseSubject::whereClasse_id($class_id)->whereSubject_id($subject_id)->count();

		if($class_has_subject == 0) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$xmparticles_id = [];
		$xmparticles = Xmparticle::get();
		if($xmparticles->count() > 0) :
			foreach($xmparticles as $xmparticle) :
				$xmparticle_id = $xmparticle->id;

				if(Input::get('examparticle-' . $xmparticle_id) == $xmparticle_id) :
					
					if(ctype_digit(Input::get('total-' . $xmparticle_id)) == false) :
						$error_message = 'The total value must be an integer';
						return Redirect::back()->withError_message($error_message);
					endif;	

					if(Input::get('total-' . $xmparticle_id) <= 0) :
						$error_message = 'The total must be at least 1.';
						return Redirect::back()->withError_message($error_message);
					endif;

					if(ctype_digit(Input::get('pass-' . $xmparticle_id)) == false) :
						$error_message = 'The pass value must be an integer';
						return Redirect::back()->withError_message($error_message);
					endif;

					/*	if(ctype_digit(Input::get('per-' . $xmparticle_id)) == false) :
						$error_message = 'The percentage value must be an integer';
						return Redirect::back()->withError_message($error_message);
					endif;	*/

					$xmparticles_id[] = $xmparticle_id;
				endif;	
			endforeach;

			// Delete & Insert = Update ConfigExamParticle
			ConfigExamParticle::whereClasse_id($class_id)->whereDepartment_id($department_id)->whereSubject_id($subject_id)->delete();

			if(count($xmparticles_id) > 0) :
				foreach($xmparticles_id as $xmparticle_id) :
					$total = 'total-' . $xmparticle_id;
					$pass = 'pass-' . $xmparticle_id;
					$pert = 'per-' . $xmparticle_id;
					$per = Input::get($pert);
					$total = Input::get($total);

					$par_total=($total*$per)/100;

					$data_array = ['classe_id' => $class_id, 'department_id' => $department_id, 'subject_id' => $subject_id, 'xmparticle_id' => $xmparticle_id, 'total' => $total, 'pass' => Input::get($pass),'per_centage' =>Input::get($pert),'particle_convert' => $par_total,'pass_particle_convert'=>(Input::get($pass)*$per)/100];
					ConfigExamParticle::create($data_array);					
				endforeach;

				ConfigExamSubject::whereClasse_id($class_id)->whereDepartment_id($department_id)->whereSubject_id($subject_id)->delete();

				$total_subject = Input::get('total');
				$pass_subject = Input::get('pass');
				$converted_mark = Input::get('subject_convert');

				$data_array = ['classe_id' => $class_id, 'department_id' => $department_id, 'subject_id' => $subject_id, 'total' => $total_subject , 'pass' => $pass_subject,'subject_convert' =>$converted_mark ];
					ConfigExamSubject::create($data_array);
			endif;	
		endif;

		$message = 'You have successfully updated exam particle of the class subject';		
		return Redirect::route('setting.assign_exam_particle.index')
						->withMessage($message)
						->withId($class_id)
						->withDepartment_id($department_id)
						->withSubject_id($subject_id);
	}


	public function destroy($class_id,$department_id,$subject_id) {

		if($class_id !== Input::get('class_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		if($department_id !== Input::get('department_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		if($subject_id !== Input::get('subject_id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;			

		$class_has_department = ClasseDepartment::whereClasse_id($class_id)->whereDepartment_id($department_id)->count();

		if($class_has_department == 0) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;	

		$class_has_subject = ClasseSubject::whereClasse_id($class_id)->whereSubject_id($subject_id)->count();

		if($class_has_subject == 0) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;		

		ConfigExamParticle::whereClasse_id($class_id)->whereDepartment_id($department_id)->whereSubject_id($subject_id)->delete();

		$error_message = 'You have unassigned all exam particle from the subject';
		return Redirect::back()->withError_message($error_message);			

	}


}

?>