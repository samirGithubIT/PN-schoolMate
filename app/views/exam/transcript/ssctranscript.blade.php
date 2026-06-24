<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Result Card</title>
</head>

<body>
<style>
html, body, div,fieldset, form, label, legend, table, caption, tbody, tfoot, thead, tr, th, td,{margin: 0; padding: 0; border: 0; outline: 0; font-weight: inherit; font-style: inherit; font-family: inherit; vertical-align:top;}:focus {outline: 0;}

table {border-collapse: collapse; border-spacing: 0;} input, select {vertical-align:middle;} abbr[title], dfn[title] {border-bottom:1px dotted; cursor:help;} 
table.academic-info{ border:1px solid #000;}
table.academic-info tr, table.academic-info td{border:1px solid #000; padding: 3px 5px; color: #000;}

body {font-family: 'FreeSerif',sans-serif;}

div.seip-table{ position: relative; margin-bottom:40px; color: #000;}
div.photo-attachted{ border-collapse: collapse;  padding: 5px; text-align: center;border:1px dotted black;width:100%;height: 60px;}
table.academic-info.gradepointmarks tr, table.academic-info.gradepointmarks td{ padding: 1px; margin: 0px; font-size: 8px !important; }
table.gradepointmarks td,table.gradepointmarks tr{font-size: 8px !important;border:1px solid #000; padding: 4 0px; margin: 2px; text-align: center;}
table.academic-infos td,table.academic-infos tr{font-size: 12px !important;border:1px solid #000; padding: 3px; margin: 2px;}
table.main-transcript td,table.main-transcript tr{border:1px solid #000; padding: 3px; margin: 2px; vertical-align: middle; text-align: center;}
table.halfyearly-gpa td,table.halfyearly-gpa tr{font-size: 10px !important;border:1px solid #000; padding: 3px; margin: 2px; vertical-align: middle; text-align: center;}
div.result-table{page-break-after: always;}

.wrap-right table tr td{
    font-size: 13px !important;
}
.wrap-left table tr td{
    font-size: 14px !important;
}
</style>

@foreach($academic_infos as $academic_info)
<?php

  $obtainMark = 0;
  $obtainTotalGpa = 0;
  $rowOrderSection = 0;
  $positionSection = 0;
  $total_student_class=count($result_merit_class);
  $total_student_section= count($result_merit_sections);
  foreach ($result_merit_sections as $result_merit_section) {
    if ($result_merit_section->academicinfo_id == $academic_info->id)
    {
      $positionSection = $rowOrderSection+1;
      $obtainMark = $result_merit_section->total_mark;
      $obtainTotalGpa = $result_merit_section->accumulate_gpa;
      $obtainTotalGrade = $result_merit_section->grade;
      if($obtainTotalGpa == 0)
      {
        $obtainTotalGrade='F';
      }
      break;
    }
    $rowOrderSection = $rowOrderSection+1;
  }

  $rowOrderClass = 1;
  $positionClass = 0;
  foreach ($result_merit_class as $result_merit_clas) {
    if ($result_merit_clas->academicinfo_id == $academic_info->id)
    {
      $positionClass = $rowOrderClass;
      break;
    }
    $rowOrderClass = $rowOrderClass+1;
  }
  $rowCount = 0;
  $exam_name = Exam::whereId($exam_id)->pluck('name');
  $exam_trans = "<h3>" . Exam::whereId($exam_id)->pluck('name') . " Exam Transcript - " . $academic_year . "</h3>";
 ?>
  <div class="result-table">
    <div class="top-left" style="width:30%; float:left">
     <table width="100%" style="text-align:left; width:100%; margin-top:0px;">
      <tr>
        <td width="100%">
        <div style="width:60px; height:60px;margin-top:-10px;"><img style=" text-align:left;max-height: 60px; max-width: 100%; float: left;margin-top:-10px;" src="{{ public_path().'/upload/logo/'.$logo_path[2] }}" alt="School Logo"></div>
        </td></tr> 
     </table>
    </div>
    <div class="top-left" style="width:40%; float:left">
      <table class="academic-result-info" width="100%" style="margin-top: 0px;border:0;">
          <thead>
            <tr style="border:0;"><td style="text-align: center;border:0;"><h3>Shikkha School & College</h3></td></tr>
            <tr style="border:0;"><td style="text-align: center;border:0;"><b>Result card -</b> {{$academic_year}}</td></tr>
            <tr style="border:0;"><td style="text-align: center;border:0;"><b>Exam Name:</b> {{$exam_name}}</td></tr>
          </thead>
      </table>
    </div>
    <div class="top-left" style="width:30%; float:left">
      <h1>&nbsp;</h1>  
    </div>
    <div class="academic-information" style="width:100%">
      <div class="academic-information-one" style="width:40%; float:left; margin-right: 2%;">
        <table border="0" style="border:0;">
          <thead>
            <tr><td><b>Name:</b> {{ $academic_info->student->name }}</td></tr>
            <tr><td><b>Class:</b> {{ $academic_info->classe->name }}</td></tr>
            <tr><td><b>Section:</b> {{ $academic_info->section->name }}</td></tr>
          </thead>
        </table>
      </div>
      <div class="academic-information-two" style="width:33%; float:left; margin-right: 2%;">
        <table border="0" style="border:0;">
          <thead>
            <tr><td><b>&nbsp;</b> &nbsp;</td></tr>
            <tr><td><b>Group:</b> {{ $academic_info->department->name }}</td></tr>
            <tr><td><b>Roll:</b> {{ $academic_info->roll }}</td></tr>
          </thead>
        </table>
      </div>
      <div class="academic-information-three" style="width:23%; float:left; margin-right: 0;">
        <table border="0" style="border:0;">
          <thead>
            <tr><td><b>&nbsp;</b> &nbsp;</td></tr>
            <tr><td><b>Students in class:</b>  {{ $total_student_class }}</td></tr>
            <tr><td><b>Students in section:</b> {{ $total_student_section }}</td></tr>
          </thead>
        </table>
      </div>
    </div>
    <div class="wrap-left" style="float:left;width:76%;padding-top:5px; margin-top: 0px; margin-right:1%;">
      <table class="main-transcript" width="100%">
      <thead>
        <tr>
          <td width="8%" rowspan="2">Subject</td>
          <td width="12%" rowspan="2">Exam</td>
          <td colspan="{{ count($xmparticles)+3 }}" width="50%">Achived Number</td>
          <td width="8%" rowspan="2">100%</td>
          <td width="7%" rowspan="2">GPA</td>
          <td width="5%" rowspan="2">LG</td>
        </tr>
        <tr>
          @foreach($xmparticles as $xmparticle)
            <td colspan="1" width="5%">{{ $xmparticle->name }}</td>
          @endforeach
          <td width="7%">Total</td>
          <td width="12%">Total<br />Numbers</td>
          <td width="11%">Heighest<br />Marks</td>
        </tr>
        <tr>
         @foreach($result_exam_subs as $result_exam_sub)
          <?php 
          $uncount_subject = "";

          $uncount_subject_exist = UncountSubject::whereClasse_id($academic_info->classe_id)
                              ->whereSubject_id($result_exam_sub->subject_id)
                              ->whereDepartment_id($academic_info->department_id)
                              ->count();
          if($uncount_subject_exist > 0)
          {
            $uncount_subject = "(uncnt.)";
          }

        ?>
        <tr>
          <td>{{ $result_exam_sub->short_name }}{{ $uncount_subject }} </td>    
          <td> {{$exam_name}} </td> 
          @foreach($xmparticles as $xmparticle)
          <?php
            $ResultPerticalConvert = ResultPerticalConvert::whereExam_id($exam_id)
                                    ->whereAcademicinfo_id($academic_info->id)
                                    ->whereSubject_id($result_exam_sub->subject_id)
                                    ->whereXmparticle_id($xmparticle->id)->get();

            if (count($ResultPerticalConvert) > 0)
            {
             $xamparticlemark = $ResultPerticalConvert[0]->xmpartical_mark;               
            }
            else {
              $xamparticlemark = '--';
            }
           ?>
           <td>{{ round($xamparticlemark) }}</td>        
          @endforeach   

          <?php 
            $ResultSubjectParticalMark = ResultSubjectParticalMark::whereExam_id($exam_id)
                                    ->whereAcademicinfo_id($academic_info->id)
                                    ->whereSubject_id($result_exam_sub->subject_id)->get();

            $result_subject = ResultSubject::whereExam_id($exam_id)
                            ->whereAcademicinfo_id($academic_info->id)
                            ->whereSubject_id($result_exam_sub->subject_id)->get();                      

            $ResultSubjectParticalMark_max = ResultSubjectParticalMark::join('academic_infos','academic_infos.id','=','result_sub_particle_marks.academicinfo_id')
                                    ->where('academic_infos.section_id','=',$section_id)
                                    ->where('academic_infos.classe_id','=',$classe_id)
                                    ->whereExam_id($exam_id)
                                    ->whereSubject_id($result_exam_sub->subject_id)
                                    ->selectRaw('max(result_sub_particle_marks.total_subject_main_mark) as Sub_Max')
                                    ->first();

            if (count($ResultSubjectParticalMark) > 0)
            {
              $sub_main_total_mark = $ResultSubjectParticalMark[0]->total_subject_main_mark;
              //$sub_convert_mark = $ResultSubjectParticalMark[0]->total_subject_mark;
              $sub_convert_mark = $result_subject[0]->subject_mark;
            }
            else
            {
              $sub_main_total_mark = "--";
              $sub_convert_mark = "--";
            }

            $gpa = '--';
            $lg = '--';
            if (count($result_subject) > 0)
            {
              $gpa = $result_subject[0]->gpa;
              $grade = $result_subject[0]->grade;
            }
          ?>
          <td></td>
          <td>{{ $sub_main_total_mark }}</td>        
          <td>{{ round($ResultSubjectParticalMark_max->Sub_Max) }}</td>           
          <td>{{ $sub_convert_mark }}</td>
          <td>{{ $gpa }}</td>           
          <td>{{ $grade }}</td>
           <?php  $rowCount++; ?>
        </tr>
      @endforeach
    </tr>

    </thead>
    </table>
  </div>
    <div class="wrap-right" style="float:left;width:24%;padding-top:5px;margin-left:1%; margin-top: 0px; margin-right:0;">
        <table class="gradepointmarks" width="100%">
          <thead>
            <tr>
              <td width=33%><b>ClassnInterval%</b></td>
              <td width=33% width=33%><b>Letter Grade</b></td>
              <td width=33%><b>Grade Point</b></td>
            </tr>
            <tr>
              <td>80-100</td>
              <td>A+</td>
              <td>5.0</td>
            </tr>
            <tr>
              <td>70-79</td>
              <td>A</td>
              <td>4.0</td>
            </tr>
            <tr>
              <td>60-69</td>
              <td>A-</td>
              <td>3.5</td>
            </tr>
            <tr>
              <td>50-59</td>
              <td>B</td>
              <td>3.0</td>
            </tr>
            <tr>
              <td>45-49</td>
              <td>C</td>
              <td>2.0</td>
            </tr>
            <tr>
              <td>40-44</td>
              <td>D</td>
              <td>1.0</td>
            </tr>
            <tr>
              <td>00-39</td>
              <td>F</td>
              <td>0.0</td>
            </tr>
          </thead>
        </table>
        <table class="gradepointmarks" width="100%" border="1" style="margin-top: 10px;">
          <thead>
            <tr><td colspan="4"><b>Attendance Information</b></td></tr>
            <tr>
              <td width="25%">Exam</td>
              <td width="25%">Total Class</td>
              <td width="25%">Present</td>
              <td width="25%">%</td>
            </tr>
            <tr>
              <?php
                $result_total =ResultTotal::whereAcademicinfo_id($academic_info->id)
                                    ->whereExam_id($exam_id)
                                    ->first();
                 $total_class =   $result_total->total_class;                 
                 $total_present =   $result_total->total_present; 
                 if($total_class>0)
                 {
                    $percentage= round(($total_present/$total_class)*100);
                 }
                 else
                 {
                  $percentage =0;
                 }

               ?>
              <td>{{$exam_name}}</td>
              <td>{{$total_class}}</td>
              <td>{{$total_present}}</td>
              <td>{{$percentage}}</td>
            </tr>
           
          </thead>
        </table> 
        <table class="gradepointmarks" width="100%" border="1" style="margin-top: 10px;">
          <thead>
            <tr><td colspan="2"><b>Result</b></td></tr>
            <tr>
              <td width="15%">&nbsp;</td>
              <td width="20%">  {{$exam_name}} </td>              
            </tr>
            <tr>
              <td>Total Marks</td>
              <td>{{ $obtainMark }}</td>
            </tr>
            <tr>
              <td>LG</td>
              <td>{{ $obtainTotalGrade }}</td>
            </tr>
            <tr>
              <td>GPA</td>
              <td>{{ $obtainTotalGpa }}</td>
            </tr>
            <tr>
              <td>Merit(class)</td>
              <td>{{ $positionClass }}</td>
            </tr>
            <tr>
              <td>Merit(section)</td>
              <td>{{ $positionSection }}</td>
            </tr>
            <tr>
              <?php
                $result_subject_count = ResultSubject::whereAcademicinfo_id($academic_info->id)
                                  ->whereExam_id($exam_id)
                                  ->whereGrade('F')
                                  ->count();

               ?>
              <td>Fail Subjects</td>
              <td>{{$result_subject_count}}</td>
            </tr>
          </thead>
        </table>
        <table class="gradepointmarks" width="100%" border="1" style="margin-top: 10px;">
          <thead>
            <?php 
              $fourth_subject = FourthSubject::join('subjects','subjects.id','=','fourth_subjects.subject_id')->whereAcademicinfo_id($academic_info->id)
                ->selectRaw('subjects.*')->first();

            ?>
            <tr><td><b>Optional Subject:</b> {{$fourth_subject->name}}</td></tr>
          </thead>
        </table>
        <table class="gradepointmarks" width="100%" border="1" style="margin-top: 10px;">
          <?php 
         

           
          $img_tick= '<img style=" text-align:left;max-height: 15px; max-width: 100%; float: left;margin-top:-5px;" src="'.public_path().'/img/tickmark.png" alt="School Logo">';
          
            $exellent = '<input type="checkbox" name="exellent">';
            $very_Good   = '<input type="checkbox" name="very-good">';             
            $good   = '<input type="checkbox" name="very-good">';             
            $needd_to_improve  = '<input type="checkbox" name="very-good">';  
          
            if($result_total->remark_lists==1)
            {
               $exellent=$img_tick;
            }
             if($result_total->remark_lists==2)
            {
               $very_Good=$img_tick;
            }
             if($result_total->remark_lists==3)
            {
               $good=$img_tick;
            }
            if($result_total->remark_lists==4)
            {
               $needd_to_improve=$img_tick;
            }
           
          
          
          ?>
          <tr><td colspan="4"><b>Remarks</b></td></tr>
          <tr style="border-bottom: 0;">
            <td width="30%" style="border:0;"><b>Exellent</b></td>
            <td width="10%" style="border:0;">{{$exellent}}</td>
            <td width="40%" style="border:0;"><b>Very Good</b></td>
            <td width="20%" style="border:0;">{{$very_Good}}</td>
          </tr>
          <tr style="border-top: 0;">
          
            <td style="border:0;"><b>Good</b></td>
            <td style="border:0;">{{$good}}</td>
            <td style="border:0;"><b>Need to improve</b></td>
            <td style="border:0;">{{$needd_to_improve}}</td>
          </tr>
        </table>
      </div>
    </div>
  @endforeach
</body>
</html>