<?php

foreach ($merits as  $merit) {
	//echo  $merit->academic_info->roll ;
	
	echo   $merit->academic_info->student->guardian['guardian_mobile'];
    /*echo $merit->academic_info->department->name;
    echo $merit->academic_info->section->name;*/
    //echo $merit->academic_info->student->guardian->guardian_mobile;
}
?>