<?php

class SettingIdTemplateController extends BaseController {


	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);
		$this->beforeFilter('setting.idtemplate.index');		
		$this->beforeFilter('auth.view', ['only' => ['index', 'show']]);
		$this->beforeFilter('auth.create', ['only' => ['create', 'store']]);
		$this->beforeFilter('auth.edit', ['only' => ['edit', 'update']]);
		$this->beforeFilter('auth.delete', ['only' => 'destroy']);
		
	}


	public function index() {

		$title = 'Easy SchoolMate - ID Card Template';
		$breadcrumb = 'setting.idtemplate.index:ID Card Template|Dashboard';
		$templates = IdTemplate::orderBy('id')->paginate(Esm::paginate());

		return View::make('setting.idcard_template.templateList')
					->withTitle($title)
					->withBreadcrumb($breadcrumb)
					->withTemplates($templates);
	}


	public function store() {
			
		$templatecheckList =  Input::get('academicinfo');
		$templates = IdTemplate::all();

		foreach ($templates as $template) {
			$template->status = 0;
			$template->save();
		}

		$templateActive = IdTemplate::whereId($templatecheckList[0])->first();
		$templateActive->status = 1;
		$templateActive->save();

		$message = 'You have successfully updated the class exam';		
		return Redirect::route('setting.idtemplate.index')
						->withMessage($message);
	}



	public function edit($id) {


	}


	public function destroy($id) {

	}

}

?>