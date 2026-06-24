<?php

class PdfController extends BaseController {



	public function __construct() {

		parent::__construct();
		$this->beforeFilter('csrf', ['on' => ['post', 'put', 'delete']]);

	}



	public function test() {

		$pdf = App::make('dompdf');
		$pdf->loadHTML('<h1 style="text-align: center">Shaikh Muhammad Jaber</h1>');
		return $pdf->stream();

	}



}