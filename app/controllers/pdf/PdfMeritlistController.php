<?php

class PdfMeritlistController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);

	}

	public function index() {

		$merit_content = Input::get('merit_content');

		$html_header = "<!DOCTYPE html>
							<html lang='en'>	
								<head>
									<meta http-equiv='Content-Type' content='text/html; charset=utf-8'/>
									<meta http-equiv='X-UA-Compatible' content='IE=edge'>		
									<meta name='viewport' content='width=device-width, initial-scale=1'>

									<title>Tabulation Sheet</title>

									<link rel='stylesheet' type='text/css' href='css/pdf-meritlist.css'/>								
								</head>

								<body>
											<div id='main-container' class='container-fluid'>";

		$html_footer = "					</div> <!-- end main-container -->	
								</body>
							</html>	";			

		$html = $html_header . $merit_content . $html_footer;	

		return PDF::loadHTML($html)->setPaper('a4')->setWarnings(false)->download('meritlist.pdf');		

	}


}