<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Meritlist</title>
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
table.main-transcript th{
  border:1px solid #000;
}
table.halfyearly-gpa td,table.halfyearly-gpa tr{font-size: 10px !important;border:1px solid #000; padding: 3px; margin: 2px; vertical-align: middle; text-align: center;}

</style>

  <?php $rowMerit=1; ?>
  @for ($i = 0; $i < $pages; $i++)
  <div class="seip-table">
  <?php 
    $row = $i*$pagesize;
    if($exam_id>0)
    {
      if($section_id=='')
        {
                 $result_merit_sections_pages = ResultTotal::join('academic_infos','academic_infos.id','=','result_totals.academicinfo_id')
                                ->join('students','students.id','=','academic_infos.student_id')
                                ->join('sections','sections.id','=','academic_infos.section_id')
                                ->where('academic_infos.department_id','=',$department->id)
                                ->where('academic_infos.classe_id','=',$class->id)
                                ->where('result_totals.exam_id','=',$exam_id)
                                ->where('academic_infos.academic_year','=',$academic_year)
                                ->selectRaw('result_totals.*, academic_infos.*, students.name as student_name, sections.name as section_name')
                                ->orderBy('result_totals.accumulate_gpa','DSC')  
                                ->orderBy('result_totals.total_mark','DSC')
                                ->orderBy('academic_infos.roll','ASC')
                                 ->skip($row)->take($pagesize)->get();
        }
        else
        {
             $result_merit_sections_pages = ResultTotal::join('academic_infos','academic_infos.id','=','result_totals.academicinfo_id')
                                ->join('students','students.id','=','academic_infos.student_id')
                                ->join('sections','sections.id','=','academic_infos.section_id')
                                ->where('academic_infos.department_id','=',$department->id)
                                ->where('academic_infos.section_id','=',$section->id)
                                ->where('academic_infos.classe_id','=',$class->id)
                                ->where('result_totals.exam_id','=',$exam_id)
                                ->where('academic_infos.academic_year','=',$academic_year)
                                ->selectRaw('result_totals.*, academic_infos.*, students.name as student_name, sections.name as section_name')
                                ->orderBy('result_totals.accumulate_gpa','DSC')  
                                ->orderBy('result_totals.total_mark','DSC')
                                ->orderBy('academic_infos.roll','ASC')
                                 ->skip($row)->take($pagesize)->get();
        }
      }
    else
    {
      if($section_id=='')
      {
      $result_merit_sections_pages = ResultFinal::join('academic_infos','academic_infos.id','=','result_finals.academicinfo_id')
                                ->join('students','students.id','=','academic_infos.student_id')
                                ->join('sections','sections.id','=','academic_infos.section_id')
                                ->where('academic_infos.department_id','=',$department->id)
                                ->where('academic_infos.classe_id','=',$class->id)
                                ->where('result_finals.exam_id','=',$exam_id)
                                ->where('academic_infos.academic_year','=',$academic_year)
                                ->selectRaw('result_finals.*, academic_infos.*, students.name as student_name, sections.name as section_name')
                                ->orderBy('result_finals.accumulate_gpa','DSC')  
                                ->orderBy('result_finals.total_mark','DSC')
                                ->orderBy('academic_infos.roll','ASC')
                                ->skip($row)->take($pagesize)->get();
        }
        else
        {
            $result_merit_sections_pages = ResultFinal::join('academic_infos','academic_infos.id','=','result_finals.academicinfo_id')
                                ->join('students','students.id','=','academic_infos.student_id')
                                ->join('sections','sections.id','=','academic_infos.section_id')
                                ->where('academic_infos.department_id','=',$department->id)
                                ->where('academic_infos.section_id','=',$section->id)
                                ->where('academic_infos.classe_id','=',$class->id)
                                ->where('result_finals.exam_id','=',$exam_id)
                                ->where('academic_infos.academic_year','=',$academic_year)
                                ->selectRaw('result_finals.*, academic_infos.*, students.name as student_name, sections.name as section_name')
                                ->orderBy('result_finals.accumulate_gpa','DSC')  
                                ->orderBy('result_finals.total_mark','DSC')
                                ->orderBy('academic_infos.roll','ASC')
                                ->skip($row)->take($pagesize)->get();
        }
    }
    ?> 

    <div class="top-left" style="width:100%; margin:0 auto; text-align: center;">
      <table width="100%" style="text-align:center; width:100%; margin-top:0px;">
      <tr>
      <td width="30%" style="text-align: right;">
        <div style="width:60px; height:60px;"><img style=" text-align:right;max-height: 60px; max-width: 100%; float: right;" src="{{ public_path().'/upload/logo/'.$logo_path[2] }}" alt="School Logo"></div>
      </td> 
      <td width="45%">
        <div style="border-collapse:collapse;font-size:18px; margin-bottom:5px;color:#000;text-align: center;">{{ $school->name }}</div>
        <div style="border-collapse:collapse;font-size:16px; margin-bottom:10px;color:#000;text-align: center;">{{ $exam_name }} Meritlist - {{ $academic_year }}<br>Class: {{ $class->name }}, Group: {{ $department->name }} <?php if($section_id!='') { ?> , Section: {{ $section->name }} <?php } ?></div>
      </td>
      <td width="25%">&nbsp;</td>
      </tr>
      </table>
    </div>
   
    <div width="100%" style="width:100%;padding-top:5px; margin-top: 20px;">
      <table class="main-transcript" width="100%">
        <tr>
          <th>Merit</th>
          <th>Name</th>
          <th>Section</th>
          <th>Roll</th>
          <th>Total Mark</th>
          <th>GPA</th>
          <th>Status</th>
        </tr>
    
        @foreach($result_merit_sections_pages as $result_merit_section)
          <tr>
            <td>{{ $rowMerit }}</td>
            <td style="text-align: left;">{{ $result_merit_section->student_name }}</td>
            <td style="text-align: center;">{{ $result_merit_section->section_name }}</td>
            <td>{{ $result_merit_section->roll }}</td>
            <td>{{ $result_merit_section->total_mark }}</td>
            <td>{{ $result_merit_section->accumulate_gpa }}</td>
            <?php $pass_status='Pass'; 
              if($result_merit_section->accumulate_gpa == 0)
              {
                $pass_status = 'Fail';
              }
              ?>
              <td>{{ $pass_status }}</td>
          </tr>
        <?php $rowMerit++; ?>
        @endforeach       
        
      </table>
    </div>
  </div>
@endfor
</body>
</html>