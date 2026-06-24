<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Final Exam Transcript</title>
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
  table.main-transcript td,table.main-transcript tr{font-size: 12px !important;border:1px solid #000; padding:2px 0px; margin: 0; vertical-align: middle; text-align: center;}
  table.halfyearly-gpa td,table.halfyearly-gpa tr{font-size: 12px !important;border:1px solid #000; padding: 3px; margin: 2px; vertical-align: middle; text-align: center;}

</style>
  @foreach($academic_infos as $academic_info)
    <?php
    $td_exam_row_span = round( 70 / count($exam_lists));

    $rowCount = 0;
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
    $exam_trans = "<h3>" . "Final Exam Transcript - " . $academic_year . "</h3>";
    ?>

    <div class="seip-table">
      <div style="font-size:18px; margin-bottom:5px;text-align:center;font-weight:bold">{{ $school->name }}</div>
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
          <td style="width:20%;background-color: #e5e5e5">EXAMINATION YEAR</td>
          <td>{{ $academic_year }}</td>
          <td style="background-color: #e5e5e5">ROLL</td>
          <td>{{ $academic_info->roll }}</td>
      </tr>
      <tr>
          <td style="background-color: #e5e5e5">OVERALL POSITION</td>
          <td>{{ $positionClass }}</td>
          <td style="background-color: #e5e5e5">SECTION POSITION</td>
          <td>{{ $positionSection }}</td>
          <td style="background-color: #e5e5e5">GPA</td>
          <td>{{ $obtainTotalGpa }} ({{ $obtainTotalGpa>0?'Pass':'Fail' }})</td>
      </tr>
    </table>

 
      <div width="100%" style="width:100%;padding-top:2px; margin-top: 10px;">
      <table class="main-transcript" width="100%">
        <thead>
          <tr>
          <td rowspan="3" width="9%">Subject</td>
          <td rowspan="3" width="4%">Exam Marks</td>
          @foreach($exam_lists as $exam_list)            
          <td colspan="{{ count($xmparticles) }}" width="{{$td_exam_row_span}}%">{{$exam_list->name}}</td>
          @endforeach            
          <td colspan="4">Overall</td>
          </tr>
          <tr>
            @foreach($exam_lists as $exam_list)   
              @foreach($xmparticles as $xmparticle)
                <td colspan="1" style="padding: 0px; margin: 0px;">{{ $xmparticle->name }}</td>
              @endforeach
            @endforeach
            <td rowspan="2">Sub<br>Mark</td>
            <td rowspan="2">Con<br>Mark</td>
            <td rowspan="2">Percentage<br>(%)</td>
            <td rowspan="2">Total<br>Mark</td>
          </tr>
          <tr>
            @foreach($exam_lists as $exam_list)   
             @foreach($xmparticles as $xmparticle)
                <td colspan="1" style="padding: 0px; margin: 0px;">Obtain</td>
             @endforeach
            @endforeach
          </tr>
          
         @foreach($result_exam_subs as $result_exam_sub)
          <?php 
            $uncount_subject = "";

            $uncount_subject_exist = UncountSubject::whereClasse_id($academic_info->classe_id)
                                ->whereSubject_id($result_exam_sub->subject_id)
                                ->whereDepartment_id($academic_info->department_id)
                                ->count();
            if($uncount_subject_exist > 0)
            {
              $uncount_subject = "(uncnt)";
            }
          ?>
          <tr>
            <td>{{ $result_exam_sub->short_name }}{{ $uncount_subject }}</td>
            <td>{{ $result_exam_sub->Sub_Total }}</td>

          @foreach($exam_lists as $exam_list)
            @foreach($xmparticles as $xmparticle)
            <?php
              $ResultPerticalConvert = ResultPerticalConvert::whereExam_id($exam_list->id)
                                      ->whereAcademicinfo_id($academic_info->id)
                                      ->whereSubject_id($result_exam_sub->subject_id)
                                      ->whereXmparticle_id($xmparticle->id)->get();

              if(count($ResultPerticalConvert) > 0)
              {
               $xamparticlemark = $ResultPerticalConvert[0]->xmpartical_mark;
              }
              else {
                 $xamparticlemark = '--';
              }
             ?>
             <td>{{ $xamparticlemark }}</td>
            @endforeach
          @endforeach
          <?php
        $ResultFinalExmSubjectAll = ResultFinalExmSubjectAll::whereSubject_id($result_exam_sub->subject_id)
                                      ->whereAcademicinfo_id($academic_info->id)
                                      ->whereExam_id(0)
                                      ->first();
           ?>
            <td>{{ $ResultFinalExmSubjectAll->total_obtain_mark }}</td>
            <td>{{ $ResultFinalExmSubjectAll->total_converted_mark }}</td>
            <td>{{ $ResultFinalExmSubjectAll->average_mark }}</td>
             <?php if($rowCount == 0) { ?>  <td rowspan="16">{{ round($obtainMark) }}</td> <?php } $rowCount++; ?>
          </tr>
        @endforeach
        </thead>
      </table>
    </div>
    <div width="100%" style="width:100%;padding-top:3px; margin-top: 3px;">
      <div style="margin-bottom: 5px; text-align: center; font-size: 14px;">Overall CGPA</div>
      <table class="halfyearly-gpa" width="100%">
        <thead>
          <tr>
            @foreach($parentsubjects as $parentsubject)
              <?php 
              $is_forth_subjecct = "";
              $forth_subject_exist = FourthSubject::whereSubject_id($parentsubject->SubjectID)
                            ->whereAcademicinfo_id($academic_info->id)
                            ->count();
              if($forth_subject_exist > 0 )
              {
                $is_forth_subjecct = "4th";
              }
              ?>
              <td width="6%">{{ $parentsubject->SubShortName }} {{ $is_forth_subjecct }}</td>
            @endforeach
            <td width="4%">GPA</td>
          </tr>
          <tr>
            @foreach($parentsubjects as $parentsubject)

            <?php
            $ResultFinalSubjectFull = ResultFinalSubjectFull::whereExam_id(0)
                                ->whereSubject_id($parentsubject->SubjectID)
                                ->whereAcademicinfo_id($academic_info->id)
                                ->first();

            $is_forth_subjecct = "";
            $forth_subject_exist = FourthSubject::whereSubject_id($parentsubject->SubjectID)
                            ->whereAcademicinfo_id($academic_info->id)
                            ->count();
            $accumulate_gpa = $ResultFinalSubjectFull->accumulate_gpa;
            if($forth_subject_exist > 0 )
            {
             $accumulate_gpa = $ResultFinalSubjectFull->gpa;
            }
             ?>
            <td>{{ $ResultFinalSubjectFull->accumulate_grade }}<br>({{ $accumulate_gpa }})</td>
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