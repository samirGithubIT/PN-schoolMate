<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Transcript Sheet</title>
</head>

<body>
<style>
html, body, div,fieldset, form, label, legend, table, caption, tbody, tfoot, thead, tr, th, td,{margin: 0; padding: 0; border: 0; outline: 0; font-weight: inherit; font-style: inherit; font-size: 100%; font-family: inherit; vertical-align:top;}:focus {outline: 0;}

table {border-collapse: collapse; border-spacing: 0;} input, select {vertical-align:middle;} abbr[title], dfn[title] {border-bottom:1px dotted; cursor:help;} 
table.academic-info{ border:1px solid #000;}
table.academic-info tr, table.academic-info td{border:1px solid #000; padding: 3px 5px; color: #000;}

body {font-family: 'FreeSerif',sans-serif;}

div.seip-table{ position: relative; margin-bottom:40px; color: #000;page-break-after: always;}
div.photo-attachted{ border-collapse: collapse;  padding: 5px; text-align: center;border:1px dotted black;width:100%;height: 60px;}
table.academic-info.gradepointmarks tr, table.academic-info.gradepointmarks td{ padding: 1px; margin: 0px; font-size: 8px !important; }
table.gradepointmarks td,table.gradepointmarks tr{font-size: 8px !important;border:1px solid #000; padding: 4 0px; margin: 2px; text-align: center;}
table.academic-infos td,table.academic-infos tr{font-size: 12px !important;border:1px solid #000; padding: 3px; margin: 2px;}
table.main-transcript td,table.main-transcript tr{font-size: 10px !important;border:1px solid #000; padding: 3px; margin: 2px; vertical-align: middle; text-align: center;}
table.halfyearly-gpa td,table.halfyearly-gpa tr{font-size: 10px !important;border:1px solid #000; padding: 3px; margin: 2px; vertical-align: middle; text-align: center;}

</style>
@foreach($academic_infos as $academic_info)
<?php
  $obtainMark = 0;
  $obtainTotalGpa = 0;
  $rowOrderSection = 0;
  $positionSection = 0;
  foreach ($result_merit_sections as $result_merit_section) {
    if ($result_merit_section->academicinfo_id == $academic_info->id)
    {
      $positionSection = $rowOrderSection+1;
      $obtainMark = $result_merit_section->total_mark;
      $obtainTotalGpa = $result_merit_section->accumulate_gpa;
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
  $exam_trans = "<h3>" . Exam::whereId($exam_id)->pluck('name') . " Exam Transcript - " . $academic_year . "</h3>";
  $exam_name = Exam::whereId($exam_id)->pluck('name');
 ?>
  <div class="seip-table">
    <div class="top-left" style="width:80%; float:left; margin-bottom:10px;">
      <table width="100%" style="text-align:left; width:100%; margin-top:0px;">
        <tr>
          <td width="10%" style="text-align: left;">
            <div style="width:60px; height:60px;margin-top:-10px;"><img style=" text-align:left;max-height: 60px; max-width: 100%; float: left;margin-top:-10px;" src="{{ public_path().'/upload/logo/'.$logo_path[2] }}" alt="School Logo"></div>
          </td>
          <td width="90%">
          <div style="border-collapse:collapse;font-size:18px; margin-bottom:5px;color:#000;">{{ $school->name }}
            <br>{{ $exam_trans }}
          </div>
          </td> 
        </tr>
      </table>

      <table class="academic-infos" width="100%" style="margin-right: 20%; margin-top: 10px;">
        <thead>
        <tr>
          <td width="20%" style="text-align: center;">Name:</td>
          <td width="40%">{{ $academic_info->student->name }}</td>          
          <td width="20%" style="text-align: center;">Roll</td>
          <td width="20%">{{ $academic_info->roll }}</td>
        </tr>
        <tr>
          <td style="text-align: center;">Shift:</td>
          <td>{{ $academic_info->shift->name }}</td>
          <td style="text-align: center;">Class</td>
          <td>{{ $academic_info->classe->name }}</td>
        </tr>
        <tr>
          <td style="text-align: center;">Section:</td>
          <td>{{ $academic_info->section->name }}</td>
          <td style="text-align: center;">Group</td>
          <td>{{ $academic_info->department->name }}</td>
        </tr>
        <tr>
          <td style="text-align: center;">Obtained Mark:</td>
          <td>{{ round($obtainMark) }}</td>
          <td style="text-align: center;">Position<br>GPA Based</td>
          <td>Section: {{ $positionSection }}<br>Overall: {{ $positionClass }}</td>
        </tr>
        </thead>
      </table>
    </div>

    <div class="top-left" style="width:20%; float:left;margin-top: 10px;">
      <table class="gradepointmarks" width="100%">
        <thead>
          <tr>
            <td>Grade</td>
            <td>Marks</td>
            <td>Points</td>
          </tr>
          <tr>
            <td>A+</td>
            <td>80-100</td>
            <td>5.0</td>
          </tr>
          <tr>
            <td>A</td>
            <td>70-79</td>
            <td>4.0</td>
          </tr>
          <tr>
            <td>A-</td>
            <td>60-69</td>
            <td>3.5</td>
          </tr>
          <tr>
            <td>B</td>
            <td>50-59</td>
            <td>3.0</td>
          </tr>
          <tr>
            <td>C</td>
            <td>40-49</td>
            <td>2.0</td>
          </tr>
          <tr>
            <td>D</td>
            <td>33-39</td>
            <td>1.0</td>
          </tr>
          <tr>
            <td>F</td>
            <td>00-32</td>
            <td>0.0</td>
          </tr>
        </thead>
      </table>
    </div>
    <div width="100%" style="width:100%;padding-top:5px; margin-top: 5px;">
      <table class="main-transcript" width="100%">
        <thead>
        <tr>
        <td rowspan="3" width="13%">Subject</td>
        <td rowspan="3" width="6%">Subject<br>Marks</td>
        <td colspan="{{ count($xmparticles) * 2 }}" width="50%">Marks Distribution</td>
        <td rowspan="3" width="6%">Obtain Total</td>
        <td rowspan="3" width="5%">Top Mark</td>
        <td rowspan="3" width="5%">Total Mark</td>
        </tr>
        <tr>
          @foreach($xmparticles as $xmparticle)
          <td colspan="2">{{ $xmparticle->name }}</td>
          @endforeach
        </tr>
        <tr>
          @foreach($xmparticles as $xmparticle)
            <td>Obtain</td> 
            <td>Convert</td>
          @endforeach
        </tr>

        @foreach($result_exam_subs as $result_exam_sub)
          <?php 
            $uncount_subject="";

            $uncount_subject_exist = UncountSubject::whereClasse_id($academic_info->classe_id)
                                ->whereSubject_id($result_exam_sub->subject_id)
                                ->whereDepartment_id($academic_info->department_id)
                                ->count();
            if($uncount_subject_exist>0)
            {
              $uncount_subject="(uncnt.)";
            }


            $configexamsubject= ConfigExamSubject::whereClasse_id($academic_info->classe_id)
                                ->whereSubject_id($result_exam_sub->subject_id)
                                ->whereDepartment_id($academic_info->department_id)
                                ->first();

          ?>
          <tr>
            <td>{{ $result_exam_sub->short_name }}{{$uncount_subject}} </td>    
            <td>{{ round($configexamsubject->subject_convert) }}</td> 
            @foreach($xmparticles as $xmparticle)
            <?php
              $ResultPerticalConvert = ResultPerticalConvert::whereExam_id($exam_id)
                                      ->whereAcademicinfo_id($academic_info->id)
                                      ->whereSubject_id($result_exam_sub->subject_id)
                                      ->whereXmparticle_id($xmparticle->id)->get();

              if(count($ResultPerticalConvert)>0)
              {
               $xamparticlemark= $ResultPerticalConvert[0]->xmpartical_mark;               
               $xamparticle_convertmark= $ResultPerticalConvert[0]->partical_convertion_mark;               
              }
              else {
                 $xamparticlemark= '--';
                 $xamparticle_convertmark= '--';
              }
             ?>
             <td>{{$xamparticlemark}}</td>        
             <td>{{$xamparticle_convertmark}}</td>        
            @endforeach   

            <?php 
              $ResultSubjectParticalMark = ResultSubjectParticalMark::whereExam_id($exam_id)
                                      ->whereAcademicinfo_id($academic_info->id)
                                      ->whereSubject_id($result_exam_sub->subject_id)->get();

                 $result_subject      =    ResultSubject::whereExam_id($exam_id)
                                      ->whereAcademicinfo_id($academic_info->id)
                                      ->whereSubject_id($result_exam_sub->subject_id)->get();                      

              $ResultSubjectParticalMark_max = ResultSubjectParticalMark::join('academic_infos','academic_infos.id','=','result_sub_particle_marks.academicinfo_id')
                                      ->where('academic_infos.section_id','=',$section_id)
                                      ->where('academic_infos.classe_id','=',$classe_id)
                                      ->whereExam_id($exam_id)
                                      ->whereSubject_id($result_exam_sub->subject_id)
                                      ->selectRaw('max(result_sub_particle_marks.total_subject_mark) as Sub_Max')
                                      ->first();

              if (count($ResultSubjectParticalMark) > 0)
              {
                $sub_main_total_mark = round($ResultSubjectParticalMark[0]->total_subject_main_mark);
                //$sub_convert_mark = $ResultSubjectParticalMark[0]->total_subject_mark;
                $sub_convert_mark = round($result_subject[0]->subject_mark);
              }
              else
              {
                $sub_main_total_mark = "--";
                $sub_convert_mark = "--";
              }
            ?>
            <td>{{ $sub_convert_mark }}</td>
            <td>{{ round($ResultSubjectParticalMark_max->Sub_Max) }}</td>
            <?php if($rowCount == 0) { ?>  <td rowspan="16">{{ round($obtainMark) }}</td> <?php } $rowCount++; ?>
          </tr>
        @endforeach
        </thead>
      </table>
    </div>
    <div width="100%" style="width:100%;padding-top:5px; margin-top: 5px;">
      <div style="margin-bottom: 5px; text-align: center; font-size: 14px;">{{ $exam_name }} GPA</div>
      <table class="halfyearly-gpa" width="100%">
        <thead>
          <tr>
          @foreach($parentsubjects as $parentsubject)
          <?php 
            $is_forth_subjecct= "";                   
            $forth_subject_exist= FourthSubject::whereSubject_id($parentsubject->SubjectID)
                          ->whereAcademicinfo_id($academic_info->id)
                          ->count();
          if($forth_subject_exist>0)
          {
              $is_forth_subjecct="4th";
          } 

          ?>
           <td>{{$parentsubject->SubShortName}} {{$is_forth_subjecct}} </td>
          @endforeach
          </tr>
          <td>GPA</td>
          <tr>
          @foreach($parentsubjects as $parentsubject)

        <?php
        $ResultSubjectFull = ResultSubjectFull::whereExam_id($exam_id)
                            ->whereSubject_id($parentsubject->SubjectID)
                            ->whereAcademicinfo_id($academic_info->id)
                            ->first();    
                            
                          

            $gpa_sub = $ResultSubjectFull->gpa;
                            
            if( $ResultSubjectFull->grade == "F") 
            {
                $gpa_sub = '0.00';
            }

         ?>
          <td>{{ $ResultSubjectFull->grade }}<br>({{ $gpa_sub }})</td>
          
          
          @endforeach
          <td>{{ $obtainTotalGpa }}</td>
          </tr>
        </thead>
      
      </table>
    </div>
  </div>
@endforeach
</body>
</html>