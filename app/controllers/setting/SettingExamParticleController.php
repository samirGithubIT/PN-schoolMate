<?php

class SettingExamParticleController extends BaseController {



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

		$title = 'Easy SchoolMate - Exam Particles';
		$breadcrumb = 'setting.examparticle.index:Exam Particle|Dashboard';
		$xmparticles = Xmparticle::orderBy('id')->paginate(Esm::paginate());

		return View::make('setting.examparticle.index')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withXmparticles($xmparticles);

	}



	public function create() {

		$title = 'Easy SchoolMate - Add Exam Particles';
		$breadcrumb = 'setting.examparticle.index:Exam Particle|Add Exam Particle';

		return View::make('setting.examparticle.create')
					->withTitle($title)
					->withBreadcrumb($breadcrumb);

	}



	public function store() {

		$data = Input::all();
		$validation = Xmparticle::validate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		//Insert Xmparticle
		$xmparticle = new Xmparticle;
		$xmparticle->name = Input::get('name');
		$xmparticle->short_name = Input::get('short_name');
		$xmparticle->total = Input::get('total');
		$xmparticle->pass = Input::get('pass');
		$xmparticle->save();

		//Page
		$page = ceil(Xmparticle::count()/Esm::paginate());
		$id = $xmparticle->id;

		$message = 'You have successfully created a new exam particle';
		return Redirect::route('setting.examparticle.index', ['page' => $page])
						->withMessage($message)
						->withId($id);	

	}



	public function show($id) {

		$exist = Xmparticle::whereId($id)->count();

		if($exist == 0) :
			$error_message = 'There is no exam with this id';
			return Redirect::route('setting.examparticle.index')->withError_message($error_message);
		endif;	

		$xmparticle = Xmparticle::find($id);

		$title = 'Easy SchoolMate - Exam Particle - ' . $xmparticle->name;
		$breadcrumb = 'setting.examparticle.index:Exam Particle|Exam Particle - ' . $xmparticle->name;

		return View::make('setting.examparticle.show')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withXmparticle($xmparticle);

	}



	public function edit($id) {

		$title = 'Easy SchoolMate - Edit Exam Particle';
		$breadcrumb = 'setting.examparticle.index:Exam Particle|Edit Exam Particle';
		$xmparticle = Xmparticle::find($id);

		return View::make('setting.examparticle.edit')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withXmparticle($xmparticle);

	}



	public function update($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';			
			return Redirect::back()->withError_message($error_message);
		endif;	

		$data = Input::all();
		$validation = Xmparticle::updateValidate($data);

		if($validation->fails()) :
			return Redirect::back()->withInput()->withErrors($validation);
		endif;

		$xmparticle = Xmparticle::find($id);
		$xmparticle->name = Input::get('name');
		$xmparticle->short_name = Input::get('short_name');
		$xmparticle->total = Input::get('total');
		$xmparticle->pass = Input::get('pass');
		$xmparticle->update();

		//Page
		$count = Xmparticle::where('id', '<=', $id)->count();
		$page = ceil($count/Esm::paginate());

		$message = 'You have successfully updated the exam particle';
		return Redirect::route('setting.examparticle.index', ['page' => $page])
						->withMessage($message)
						->withId($id);

	}



	public function destroy($id) {

		if($id !== Input::get('id')) :
			$error_message = 'Something went wrong! Please try again';
			return Redirect::back()->withError_message($error_message);
		endif;

		$xmparticle = Xmparticle::find($id);
		$xmparticle->delete();

		$error_message = 'You have deleted the exam particle';
		return Redirect::back()->withError_message($error_message);

	}



}