<html>
<head>
  <title>Daily Attendance Report</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,700i" rel="stylesheet">
</head>

<body>
  <style>
  .page-break {page-break-after: always;}
    html, body, div,fieldset, form, label, legend, table, caption, tbody, tfoot, thead, tr, th, td, {margin: 0; padding: 0; border: 0; outline: 0; font-weight: inherit; font-style: inherit; font-size: 100%; font-family: inherit; vertical-align:top;}:focus {outline: 0;}

    table {border-collapse: collapse; border-spacing: 0;} input, select {vertical-align:middle;} abbr[title], dfn[title] {border-bottom:1px dotted; cursor:help;} 

    table.academic-info tr, table.academic-info td {border:1px solid #000; padding:7px 5px;}

    table.student-info tr, table.student-info td{padding: 10px;}
    table.academic-info th { padding:10px 0px; border:1px solid #000;}
    body {font-family: 'FreeSerif',sans-serif;}
    td.title { font-size:30px; line-height:36px; color:#000;}
    td.subtitle { font-size:24px; line-height:30px; color:#000;}
    td.mintitle { font-size:20px; line-height:24px; color:#000;}
    td.small-title { font-size:16px;text-align:center; font-weight:bold;}
    .order-details tr, .order-details td { border:1px solid #cecece; padding:10px 10px;}
    div.seip-table, div.top-head { position: relative; }
    div.photo-attachted { border-collapse: collapse;  padding: 5px; text-align: center;border:1px solid black;width:100%;height: 105px;}
  </style>
  
  <?php $n = 1; ?>
  @foreach($attendance_infos as $attendance_info)
    @if($n%23 == 1)

      <div class="top">
        {{--  <div style="height: 50px; width: 50px; background:  url({{ public_path('upload/logo/'.$school->logo) }});">
        
        </div> --}}
        <div class="top-title-one" style="font-size: 24px; text-align: center;">{{ $school->name }}</div>
        <div class="top-title-two" style="font-size: 20px; text-align: center;">{{ $school->address }}</div>
        <div class="top-title-three" style="font-size: 18px; text-align: center;">Telephone: {{ $school->phone }}</div>
      </div>

      <div class="top-head">
        <div class="top-head-left" style="width:25%; float:left">&nbsp;</div>
        <div class="head-title-box" style="font-size:20px; padding:10px; border:1px solid #000; text-align:center; margin:10px auto; width:50%; float:left;">Daily Attendance Report</div>
        <div class="top-head-left" style="width:25%; float:left">&nbsp;</div>
      </div>

      <table class="academic-info" width="100%" border="1" style="text-align:left; width:100%; margin-top:10px; vertical-align:middle;">
      <caption>
        <strong>Academic Year:</strong> <span>{{ $attendance_info->academic_year }}</span> 
        <strong>Class:</strong> <span>{{ $attendance_info->classe->name }}</span>  
      </caption>
      <thead>
        <tr>
          <th><b>Student Name</b></th>
          <th><b>Class Roll</b></th>
          <th><b>Department</b></th>
          <th><b>Section</b></th>
          <th><b>Check In</b></th>
          <th><b>Check Out</b></th>
          <th><b>Present/Absent</b></th>
          <th><b>SMS Status</b></th>
          <th><b>Date</b></th>
        </tr>
      </thead>
    @endif
      <tr>
        <td>{{ $attendance_info->student_name }}</td>
        <td>{{ $attendance_info->class_roll }}</td>
        <td>{{ $attendance_info->department->name }}</td>
		<td>{{ $attendance_info->section->name }}</td>
        <td>{{ $attendance_info->present_time }}<?php if($attendance_info->is_present == 2){ echo "(LATE)"; } ?></td>
        <td>{{ $attendance_info->out_time }}</td>
        <td>
            @if($attendance_info->is_present == 0) 
                Absent
              @elseif($attendance_info->is_present == 2) 
                Present(Late)
              @else
                Present
              @endif
        </td>
        <td>
          @if($attendance_info->sms_status == 0) 
            Not Send
          @else
            Send
          @endif
        </td>
        <td>{{ date('j-M-Y', strtotime($attendance_info->attendance_date)) }}</td>
      </tr>
        
    @if($n%23 == 0)
      </table>
     <div class="page-break"></div>
    @endif
    <?php $n++; ?>
  @endforeach
   <tr>
    <td colspan="3">
      <p><b>Total Present</b>: <b>{{ $attendance_info_status_present }}</b></p>
      <p><b>Total Absent</b>: <b>{{ $attendance_info_status_absent }}</b></p>
    </td>
    <td colspan="6">
      <p><b>Total Late</b>: {{ $attendance_info_status_late }}</p>
      <p> <b>Total SMS Send</b>: <b>{{ $attendance_info_status_sendsms }}</b></p>
    </td>
  </tr>

  
  </table>
</body>

</html>