<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Tabulation Sheet</title>
</head>

<body>
  <style>
  /*.page-break {page-break-after: always;}*/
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
  table.main-transcript td,table.main-transcript tr{font-size: 12px !important;border:1px solid #000; padding: 3px; margin: 2px; vertical-align: middle; text-align: center;}
  table.halfyearly-gpa td,table.halfyearly-gpa tr{font-size: 10px !important;border:1px solid #000; padding: 3px; margin: 2px; vertical-align: middle; text-align: center;}

  </style>

  {{-- @for ($i = 0; $i < $pages; $i++) --}}
   <div class="seip-table">

    <?php 
    // $row = $i*$pagesize;
    // $academic_infos_pages = AcademicInfo::join('students', 'academic_infos.student_id', '=', 'students.id')
    // ->where('academic_infos.academic_year', $academic_year)
    // ->where('academic_infos.classe_id', $classe_id)
    // ->where('academic_infos.department_id', $department_id)
    // ->where('academic_infos.section_id', $section_id)
    // ->orderBy('academic_infos.roll', 'ASC')
    // ->skip($row)
    // ->take($pagesize)
    // ->select(
    //     'academic_infos.*',
    //     'students.name as student_name'
    // )
    // ->get();
    ?> 
    <div class="top-left" style="width:100%; margin:0 auto; text-align: center;">
      <table width="100%" style="text-align:center; width:100%; margin-top:0px;">
      <tr>
      <td width="30%" style="text-align: right;">
        <div style="width:60px; height:60px;"><img style=" text-align:right;max-height: 60px; max-width: 100%; float: right;" src="{{ public_path().'/upload/logo/'.$logo_path[2] }}" alt="School Logo"></div>
      </td> 
      <td width="40%">
        <div style="border-collapse:collapse;font-size:18px; margin-bottom:5px;color:#000;text-align: center;">{{ $school->name }}</div>
        <div style="border-collapse:collapse;font-size:16px; margin-bottom:10px;color:#000;text-align: center;">{{ $exam->name }} Exam Tabulation - {{ $academic_year }}<br>Class: {{ $class->name }}, Group: {{ $department->name }}, Section: {{ $section->name }}</div>
      </td>
      <td width="30%">&nbsp;</td>
      </tr>
      </table>
    </div>

    <div width="100%" style="width:100%;padding-top:5px; margin-top: 20px;">
      <table class="main-transcript" width="100%" style="font-size: 12px;">
        <tr>
          <td rowspan="2" width="3%">Roll</td>
          <td rowspan="2" width="10%" style="font-size: 12px;">Name</td>
          @foreach($parentsubjects as $parentsubject)
          <?php
          $total_sub_mark = 0;

          foreach ($parentsubjects_total_marks as $parentsubjects_total_mark) 
          {
            if ($parentsubjects_total_mark->SubjectID == $parentsubject->SubjectID)
            {
              $total_sub_mark = $total_sub_mark + $parentsubjects_total_mark->Total_Mark;
            }
          }

          $xmparticles_assigns= ConfigExamParticle::whereClasse_id($classe_id)
                              ->whereDepartment_id($department_id)
                              ->whereSubject_id($parentsubject->SubjectID)
                              ->orderBy('xmparticle_id')
                              ->get();
          ?>
          <td colspan="{{ count($xmparticles_assigns) }}">{{ $parentsubject->SubShortName }} </br> ({{ $total_sub_mark }})</td>

          @endforeach
          <td rowspan="2" width="4%">LG</td>
          <td rowspan="2" width="4%">GPA</td>
          <td rowspan="2" width="4%">Total Mark</td>
          <td rowspan="2" width="4%">Status</td>
        </tr>
        <tr>
           @foreach($parentsubjects as $parentsubject)
           <?php 
           $xmparticles_assigns= ConfigExamParticle::whereClasse_id($classe_id)
                                ->join('xmparticles','xmparticles.id','=','config_exam_particles.xmparticle_id')
                                ->whereDepartment_id($department_id)
                                ->whereSubject_id($parentsubject->SubjectID)
                                ->selectRaw('config_exam_particles.*,xmparticles.name,xmparticles.short_name')
                                ->orderBy('xmparticle_id')
                                ->get();

           ?>
              @foreach($xmparticles_assigns as $xmparticle)
              <td colspan="1">{{ $xmparticle->short_name }}</td>
              @endforeach
           @endforeach
        </tr>
        
        @foreach($academic_infos as $academic_info)

       
        <tr>
          <td>{{ $academic_info->roll }}</td> 
          <td style='text-align:left'>{{ $academic_info->student->name }}</td>
          @foreach($parentsubjects as $parentsubject)
           <?php 

           $xmparticles_assigns= ConfigExamParticle::whereClasse_id($classe_id)
                                ->whereDepartment_id($department_id)
                                ->whereSubject_id($parentsubject->SubjectID)
                                ->orderBy('xmparticle_id')
                                ->get();

           ?>
            @foreach($xmparticles_assigns as $xmparticle)
            <?php 
              $ResultPerticalConvert = ResultPerticalConvert::whereExam_id($exam_id)
                                        ->whereAcademicinfo_id($academic_info->id)
                                        ->whereSubject_id($parentsubject->SubjectID)
                                        ->whereXmparticle_id($xmparticle->xmparticle_id)
                                        ->first();


            ?>
                <td>{{ round($ResultPerticalConvert->xmpartical_mark) }}</td> 
            @endforeach            
          @endforeach
          <?php
          $ResultTotal = ResultTotal::whereAcademicinfo_id($academic_info->id)
                        ->whereExam_id($exam_id)
                        ->first();

          $passStatus = 'Pass';
          if ($ResultTotal->accumulate_gpa == 0.00)
          {
            $passStatus = 'Fail';
          }
          ?>
          
          @if ($passStatus=='Pass')
          <td>{{ $ResultTotal->grade }}</td>
          <td>{{ $ResultTotal->gpa }}</td>
          @else
          <td>F</td>
          <td>0</td>
          @endif

          <td>{{ round($ResultTotal->total_mark) }}</td>
          <td>{{ $passStatus }}</td>
        </tr>
        @endforeach
      </table>
    </div>

</div>
{{-- @endfor --}}
</body>
</html>