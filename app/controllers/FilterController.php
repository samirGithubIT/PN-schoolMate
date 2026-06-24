<?php

class FilterController extends BaseController {

/**
 * Show the profile for the given user.
 */
public function payslip_filter($class_id,$year){
    $payslips = AccountPayslip::where(function($query) use ($class_id,$year) {

                                if(isset($class_id) && $class_id != '') :
                                    $query->whereClasse_id($class_id);
                                endif;	

                                if(isset($year) && $year != '') :
                                	$query->whereAcademic_year($year);
                                endif;											

                            })->select('account_payslips.*')->orderBy('id')->lists('name', 'id');


return Response::json(['success' => true, 'payslips' => $payslips]);
}

}