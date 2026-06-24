<html>
<head>
  <title>Student Payment Statement</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,700i" rel="stylesheet">
</head>

<body>
  <style>
    html, body, div,fieldset, form, label, legend, table, caption, tbody, tfoot, thead, tr, th, td,{margin: 0; padding: 0; border: 0; outline: 0; font-weight: inherit; font-style: inherit; font-size: 100%; font-family: inherit; vertical-align:top;}:focus {outline: 0;}

    table {border-collapse: collapse; border-spacing: 0;} input, select {vertical-align:middle;} abbr[title], dfn[title] {border-bottom:1px dotted; cursor:help;} 

    table.academic-info tr, table.academic-info td{border:1px solid #ccc; padding:10px 5px;}

    table.student-info tr, table.student-info td{padding: 10px;}
    body {font-family: 'FreeSerif',sans-serif;}
    td.title{ font-size:30px; line-height:36px; color:#000;}
    td.subtitle{ font-size:24px; line-height:30px; color:#000;}
    td.mintitle{ font-size:20px; line-height:24px; color:#000;}
    td.small-title{ font-size:16px;text-align:center; font-weight:bold;}
    .order-details tr, .order-details td{ border:1px solid #cecece; padding:10px 10px;}
    div.seip-table, div.top-head{ position: relative; }
    div.photo-attachted{ border-collapse: collapse;  padding: 5px; text-align: center;border:1px solid black;width:100%;height: 105px;}
  </style>
  <div class="top">
    <div class="top-title-one" style="font-size: 24px; text-align: center;">{{ $school->name }}</div>
    <div class="top-title-two" style="font-size: 20px; text-align: center;">{{ $school->address }}</div>
    <div class="top-title-three" style="font-size: 18px; text-align: center;">Telephone: {{ $school->phone }}</div>
  </div>
  <div class="top-head">
    <div class="top-head-left" style="width:25%; float:left">&nbsp;</div>
    <div class="head-title-box" style="font-size:20px; padding:10px; border:1px solid #000; text-align:center; margin:10px auto; width:50%; float:left;"> STUDENT PERSONAL ACCOUNTS</div>
    <div class="top-head-left" style="width:25%; float:left">&nbsp;</div>
  </div>
  <div class="seip-table">      
    <div class="top-left" style="width:10%; float:left; display: inline;">&nbsp;</div>
    
    <div class="top-left" style="width:80%; float:left;  display: inline;">
      <table class="student-info" width="100%" style="text-align:left; width:100%; margin-top:0px; border:1px solid #000; padding:10px;">
        <tr>
          <td width="70%" colspan="2"> STUDENT NAME: {{ $academic_info->student->name }}</td> 
          <td width="30%"> SESSION: {{ $academic_info->academic_year }}</td>
        </tr>        
        <tr>
          <td width="70%" colspan="2"> STUDENT ID: {{ $academic_info->student_id }}</td> 
          <td width="30%"> YEAR: {{ $academic_info->academic_year }}</td> 
        </tr> 
        <tr>
          <td width="35%"> CLASS: {{ $academic_info->classe->name }}</td> 
          <td width="35%"> SECTION: {{ $academic_info->section->name }}</td> 
          <td width="30%"> ROLL: {{ $academic_info->roll }}</td> 
        </tr> 
      </table>
    </div>
    <div class="top-left" style="width:10%; float:left;  display: inline;">&nbsp;</div>
  </div>
    
  <table class="academic-info" width="100%" border="1" style="text-align:left; width:100%; margin-top:40px; vertical-align:middle;">
    <tr>
      <td><b>Payslip Name</b></td>
      <td><b>Total Amount</b></td>
      <td><b>End Date</b></td>
      <td><b>Status</b></td>
      <td><b>Payment Date</td>
    </tr>
    @foreach($showreports as $showreport)
      <tr>
        <td>{{ $showreport->payslip_name }}</td>
        <td>{{ $showreport->total_amount }}</td>
        <td>{{ $showreport->close_date }}</td>
        <td>
          @if($showreport->status == 'pending')
            Due
          @else
            {{ $showreport->status }}
          @endif
        </td>
        <td>
          @if($showreport->status == 'pending')
            Due
          @elseif($showreport->status == 'Paid')
            {{ $showreport->payment_date }}
          @endif
        </td>
      </tr>
    @endforeach
  </table>

  <div width="100%" style="width:100%;padding-top:60px;">
    <div style=" width:50%; float:left;" class="subtitles"><strong> Total Paid Amount: {{ $totalpaid }}</strong></div>
    <div style=" width:50%; float:right;" class="subtitles"><strong> Total Due Amount: {{ $totaldue }}</strong></div>
  </div>
</body>

</html>