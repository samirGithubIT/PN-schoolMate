<?php

class BaseController extends Controller {

	/**
	 * Setup the layout used by the controller.
	 *
	 * @return void
	 */
	public function __construct() 
	{
		date_default_timezone_set('Asia/Dhaka');
		ini_set('max_execution_time', 1000);
		ini_set('max_input_vars', 4000);
		ini_set("memory_limit", "500M");
	}

	protected function setupLayout()
	{
		if ( ! is_null($this->layout))
		{
			$this->layout = View::make($this->layout);
		}
	}

}
