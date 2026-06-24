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
table.gradepointmarks td,table.gradepointmarks tr{font-size: 8px !important;border:1px solid #000; padding: 2 0px; margin: 2px; text-align: center;}
table.academic-infos td,table.academic-infos tr{font-size: 12px !important;border:1px solid #000; padding: 3px; margin: 2px;}
table.main-transcript td,table.main-transcript tr{font-size: 10px !important;border:1px solid #000; padding: 3px; margin: 2px; vertical-align: middle; text-align: center;}
table.halfyearly-gpa td,table.halfyearly-gpa tr{font-size: 10px !important;border:1px solid #000; padding: 3px; margin: 2px; vertical-align: middle; text-align: center;}

</style>
@foreach($academic_infos as $academic_info)
<?php

$totalGpa=0;
$fullMark=[];
$particleSum=[];
$totalSubMax=[];
$totalMark=[];
$totalCovMark=[];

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
    <div style="font-size:18px; margin-bottom:5px;text-align:center">{{ $school->name }}</div>
    <table style="width:100%;">
      <tr>
        <td style="width: 20%; vertical-align: bottom;" align="left">
          @if(!empty($academic_info->student->photo->photo))
          <img style="width:120px; height: 120px;" src="{{ $academic_info->student->photo->photo }}" alt="Student Photo">
          @else
          <img style="width:120px; height: 120px;" src="{{public_path().'/upload/photo/dummy.jpg' }}" alt="Student Photo">
          @endif
        </td>
        <td style="width: 60%; vertical-align: middle;" align="center">
          <div style="margin-bottom:10px">
            <img style=" text-align:left;max-height: 60px; max-width: 100%; float: left;margin-top:-10px;" src="{{ public_path().'/upload/logo/'.$logo_path[2] }}" alt="School Logo">
          </div>
          <br>
          <div>{{ $exam_trans }}</div>
        </td>
        <td style="width: 20%" align="right">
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
        </td>
      </tr>
    </table>

    <table class="academic-infos" width="100%" style="margin-top: 10px;">
      <tr>
          <td style="width:20%;background-color: #e5e5e5">STUDENTS NAME</td>
          <td colspan="3">{{ $academic_info->student->name }}</td>
          <td style="width:10%;background-color: #e5e5e5">CLASS</td>
          <td style="width:25%;">{{ $academic_info->classe->name }} - {{ $academic_info->department->name }} - {{ isset($academic_info->shift)?$academic_info->shift->name:'' }} - {{ $academic_info->section->name}}</td>
      </tr>
      <tr>
          <td style="background-color: #e5e5e5">STUDENT ID</td>
          <td style="width:10%;">{{ $academic_info->student->id }}</td>
          <td style="width:20%;background-color: #e5e5e5">EXAMINATION</td>
          <td>{{ $exam_name}} - {{ $academic_year }}</td>
          <td style="background-color: #e5e5e5">ROLL</td>
          <td>{{ $academic_info->roll }}</td>
      </tr>
      <tr>
          <td style="background-color: #e5e5e5">OVERALL POSITION</td>
          <td>{{ $positionClass }}</td>
          <td style="background-color: #e5e5e5">SECTION POSITION</td>
          <td>{{ $positionSection }}</td>
          <td style="background-color: #e5e5e5">GPA</td>
          <td>{{ $obtainTotalGpa }}</td>
      </tr>
    </table>

    {{-- <table class="academic-infos" width="100%" style="margin-top: 10px;">
      <tr>
        <td style="text-align: center;">Obtained Mark:</td>
        <td>{{ round($obtainMark) }}</td>
        <td style="text-align: center;">Position<br>GPA Based</td>
        <td>Section: {{ $positionSection }}<br>Overall: {{ $positionClass }}</td>
      </tr>
    </table> --}}

    <div width="100%" style="width:100%;padding-top:5px; margin-top: 5px;">
      <table class="main-transcript" width="100%">
        <thead>
        <tr>
          <td rowspan="3" width="13%">Subject</td>
          <td rowspan="3" width="6%">Exam Marks</td>
          <td colspan="{{count($xmparticles)}}" width="50%">Marks Distribution</td>
          {{-- <td rowspan="3" width="7%">Sub Total</td> --}}
          <td rowspan="3" width="7%">Subject Total Mark</td>
          <td rowspan="3" width="5%">LG</td>
          <td rowspan="3" width="5%">GP</td>
          <td rowspan="3" width="7%">Top Mark</td>
        </tr>
        <tr>
          @foreach($xmparticles as $xmparticle)
          <td colspan="1">{{ $xmparticle->name }}</td>
          @endforeach
        </tr>
        <tr>
          @foreach($xmparticles as $xmparticle)
            <td>Obtained</td>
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

            $is_forth_subjecct= "";                   
            $forth_subject_exist= FourthSubject::whereSubject_id($result_exam_sub->subject_id)
                          ->whereAcademicinfo_id($academic_info->id)
                          ->count();
            if($forth_subject_exist>0)
            {
                $is_forth_subjecct="4th";
            }

          ?>
          <tr>
            <td>{{ $result_exam_sub->short_name }}{{$uncount_subject}} {{ empty($is_forth_subjecct)?"":'('.$is_forth_subjecct.')' }}</td>    
            <td>{{ $result_exam_sub->Sub_Total }}</td> 
            <?php
              $result_subject=ResultSubject::whereExam_id($exam_id)
                ->whereAcademicinfo_id($academic_info->id)
                ->whereSubject_id($result_exam_sub->subject_id)->get();                      
            ?>
            @foreach($xmparticles as $xmparticle)
            <?php
              $ResultPerticalConvert = ResultPerticalConvert::whereExam_id($exam_id)
                                      ->whereAcademicinfo_id($academic_info->id)
                                      ->whereSubject_id($result_exam_sub->subject_id)
                                      ->whereXmparticle_id($xmparticle->id)->get();
              
              if ($result_subject[0]->subject_id != $result_subject[0]->parentsubject_id) {
                  $parentId = $result_subject[0]->parentsubject_id;
                  $mark = 0;
                  if (!empty($ResultPerticalConvert) && isset($ResultPerticalConvert[0]->xmpartical_mark)) {
                      $mark = floatval($ResultPerticalConvert[0]->xmpartical_mark);
                  }
                  
                  if (!isset($particleSum[$parentId])) {
                      $particleSum[$parentId] = [];
                  }

                  $key = isset($xmparticle->name) ? $xmparticle->name : '--';
                  if (!isset($particleSum[$parentId][$key])) {
                      $particleSum[$parentId][$key] = 0;
                  }
                  $newMark=$particleSum[$parentId][$key]+$mark;
                  $particleSum[$parentId][$key] = $newMark;
              }

              if(count($ResultPerticalConvert)>0)
              {
               $xamparticlemark= $ResultPerticalConvert[0]->xmpartical_mark;               
              }
              else {
                 $xamparticlemark= '--';
              }
             ?>
             <td>{{$xamparticlemark}}</td>        
            @endforeach   

            <?php 
              $ResultSubjectParticalMark = ResultSubjectParticalMark::whereExam_id($exam_id)
                                      ->whereAcademicinfo_id($academic_info->id)
                                      ->whereSubject_id($result_exam_sub->subject_id)->get();


              $ResultSubjectParticalMark_max = ResultSubjectParticalMark::join('academic_infos','academic_infos.id','=','result_sub_particle_marks.academicinfo_id')
                                      ->where('academic_infos.section_id','=',$section_id)
                                      ->where('academic_infos.classe_id','=',$classe_id)
                                      ->where('academic_infos.academic_year','=',$academic_info->academic_year)
                                      ->whereExam_id($exam_id)
                                      ->whereSubject_id($result_exam_sub->subject_id)
                                      ->selectRaw('max(result_sub_particle_marks.total_subject_mark) as Sub_Max')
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
            ?>
            {{-- <td>{{ $sub_main_total_mark }}</td> --}}
            <td>{{ $sub_convert_mark }}</td>
            <td>
              @if($result_subject[0]->subject_id==$result_subject[0]->parentsubject_id)
                {{ $result_subject[0]->grade}}
              @endif
            </td>
            <td>
              @if($result_subject[0]->subject_id==$result_subject[0]->parentsubject_id)
                <?php
                  if($forth_subject_exist>0){
                    $totalGpa+=$resultSubjectFull->gpa>=2?$resultSubjectFull->gpa-2:0;
                  }
                  else{
                    $totalGpa+=$resultSubjectFull->gpa;
                  }
                ?>
                {{ $result_subject[0]->grade=='F'?'':$result_subject[0]->gpa}}
              @endif
            </td>
            <td>
              <?php
                if ($result_subject[0]->subject_id != $result_subject[0]->parentsubject_id) {
                    $parentId = $result_subject[0]->parentsubject_id;
                    $value = round($ResultSubjectParticalMark_max->Sub_Max);

                    // Use isset() instead of ??
                    if (isset($totalSubMax[$parentId])) {
                        $totalSubMax[$parentId] += $value;
                    } else {
                        $totalSubMax[$parentId] = $value;
                    }


                    if (isset($totalMark[$parentId])) {
                        $totalMark[$parentId] += $sub_main_total_mark;
                    } else {
                        $totalMark[$parentId] = $sub_main_total_mark;
                    }

                    if (isset($totalCovMark[$parentId])) {
                        $totalCovMark[$parentId] += $sub_convert_mark;
                    } else {
                        $totalCovMark[$parentId] = $sub_convert_mark;
                    }

                    
                    if (isset($fullMark[$parentId])) {
                        $fullMark[$parentId] += $result_exam_sub->Sub_Total;
                    } else {
                        $fullMark[$parentId] = $result_exam_sub->Sub_Total;
                    }
                }
              ?>
              {{ round($ResultSubjectParticalMark_max->Sub_Max) }}
            </td>
          </tr>

          @if($result_subject[0]->subject_id!=$result_subject[0]->parentsubject_id)
            <?php
              $lastParentSub=ResultSubject::whereExam_id($exam_id)
              ->whereAcademicinfo_id($academic_info->id)
              ->where('parentsubject_id', $result_subject[0]->parentsubject_id)
              ->orderBy('subject_id', 'desc')
              ->first();
              $resultSubjectFull=ResultSubjectFull::whereExam_id($exam_id)
              ->whereAcademicinfo_id($academic_info->id)
              ->where('subject_id', $result_subject[0]->parentsubject_id)
              ->first();
            ?>
            @if($result_subject[0]->subject_id==$lastParentSub->subject_id)
              <?php
                $totalGpa+=$resultSubjectFull->gpa;
              ?>
            <tr>
              <td align="right"><strong>Total:</strong></td>
              <td>{{ isset($fullMark[$lastParentSub->parentsubject_id]) ?$fullMark[$lastParentSub->parentsubject_id]:''}}</td>
              @if(isset($particleSum[$lastParentSub->parentsubject_id]))
                  @foreach ($particleSum[$lastParentSub->parentsubject_id] as $key=>$mark)
                      <td>{{ number_format($mark, 2) }}</td>
                  @endforeach
              @else
                  <td colspan="{{count($xmparticles)}}"></td>
              @endif
              
              {{-- <td>{{ isset($totalMark[$lastParentSub->parentsubject_id]) ?number_format($totalMark[$lastParentSub->parentsubject_id],2):''}}</td> --}}
              <td>{{ isset($totalCovMark[$lastParentSub->parentsubject_id]) ?number_format($totalCovMark[$lastParentSub->parentsubject_id],2):''}}</td>
              <td>{{ $resultSubjectFull->grade }}</td>
              <td>{{ $resultSubjectFull->gpa }}</td>
              <td>{{ isset($totalSubMax[$lastParentSub->parentsubject_id]) ?$totalSubMax[$lastParentSub->parentsubject_id]:''}}</td>
            </tr>
            @endif
          @endif
        @endforeach
        </thead>
        <tr>
          <tr>
            <td colspan="{{count($xmparticles)+2}}">Total</td>
            {{-- <td>{{ $obtainMark }}</td> --}}
            <td>{{ $obtainMark }}</td>
            <td></td>
            <td>{{ $totalGpa }}</td>
            <td></td>
          </tr>
        </tr>
      </table>
      <br>
      <table style="width: 100%">
        <tr>
          <td style="width:49%">
              <table class="main-transcript" style="width: 100%">
                <tr>
                  <td colspan="4" align="center">STUDENT'S BEHAVIOUR</td>
                </tr>
                <tr>
                  <td style="width:10%"></td>
                  <td style="width:40%">VERY GOOD</td>
                  <td style="width:10%"></td>
                  <td style="width:40%">GOOD</td>
                </tr>
                <tr>
                  <td style="width:10%"></td>
                  <td style="width:40%">NOT SATISFACTORY</td>
                  <td style="width:10%"></td>
                  <td style="width:40%">IMPROVEMENT NEEDED</td>
                </tr>
              </table>
          </td>
          <td style="width:2%"></td>
          <td style="width:49%">
            <table class="main-transcript" style="width: 100%">
                <tr>
                  <td colspan="4" align="center">CO-CURRICULAR ACTIVITIES</td>
                </tr>
                <tr>
                  <td style="width:10%"></td>
                  <td style="width:40%">CULTURAL ACTIVITIES</td>
                  <td style="width:10%"></td>
                  <td style="width:40%">SCOUTS/GIRLS GUIDE</td>
                </tr>
                <tr>
                  <td style="width:10%"></td>
                  <td style="width:40%">SPORTS</td>
                  <td style="width:10%"></td>
                  <td style="width:40%">RED CRESCENT</td>
                </tr>
              </table>
          </td>
        </tr>
      </table>
      <br>
      <table style="width: 100%" class="main-transcript">
        <tr>
          <td colspan="8" align="center">REMARKS</td>
        </tr>
        <tr>
          <td style="width:10%"></td>
          <td style="width:15%">GOOD</td>
          <td style="width:10%"></td>
          <td style="width:15%">SATISFACTORY</td>
          <td style="width:10%"></td>
          <td style="width:15%">POOR</td>
          <td style="width:10%"></td>
          <td style="width:15%">FAIL</td>
        </tr>
      </table>

    </div>
  </div>

@endforeach

</body>
</html>