<html>
<head>
  <title>Daily Payment Report</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,700i" rel="stylesheet">
</head>

<body>
  <style>
    html, body, div,fieldset, form, label, legend, table, caption, tbody, tfoot, thead, tr, th, td, {margin: 0; padding: 0; border: 0; outline: 0; font-weight: inherit; font-style: inherit; font-size: 100%; font-family: inherit; vertical-align:top;}:focus {outline: 0;}

    table {border-collapse: collapse; border-spacing: 0;} input, select {vertical-align:middle;} abbr[title], dfn[title] {border-bottom:1px dotted; cursor:help;} 

    table.academic-info tr, table.academic-info td {border:1px solid #333; padding:3px 5px;}

    table.student-info tr, table.student-info td{padding: 5px 10px;}
    table.academic-info th { padding:5px 0px; border:1px solid #333;}
    body {font-family: 'FreeSerif',sans-serif;}
    td.title { font-size:30px; line-height:36px; color:#000;}
    td.subtitle { font-size:24px; line-height:30px; color:#000;}
    td.mintitle { font-size:20px; line-height:24px; color:#000;}
    td.small-title { font-size:16px;text-align:center; font-weight:bold;}
    .order-details tr, .order-details td { border:1px solid #333; padding:10px 10px;}
    div.seip-table, div.top-head { position: relative; }
    div.photo-attachted { border-collapse: collapse;  padding: 5px; text-align: center;border:1px solid black;width:100%;height: 105px;}
  </style>
  <div class="top" style="width: 80%; margin: 0 auto;">
    <div class="top-title-one" style=" text-align: left; width: 20%; float:left;"><img style="max-width: 80px; height: auto;" src="{{ public_path().'/upload/logo/'.$logo_path[2] }}" alt="School Logo"></div>
    <div class="top-title-two" style="font-size: 24px; text-align: left; width: 75%; float:left; padding-top:20px;">
      {{ $school->name }}
      <div class="head-title-box" style="width:100%; margin-top: 8px; margin-bottom: 8px;  text-align:center;">
        <span style="font-size:18px; padding:0px;">Payment Report</span>
      </div>
    </div>
  </div>
 
  <div class="head-bottom" style="width: 50%; margin: 0 auto;">
    <div class="year-class">
      <div class="top-title-three" style="font-size: 16px; text-align: left; width: 50%; float: left;"><strong>Clss:</strong> {{ $dailyreports[0]->classe->name }}</div>
      <div class="top-title-three" style="font-size: 16px; text-align: left;width: 50%; float: left;"><strong>Academic Year:</strong> {{ $academic_year }}</div>
    </div>
    <div class="top-title-three" style="font-size: 16px; text-align: left;"><strong>Paslip Name:</strong> {{ $dailyreports[0]->payslip_name }}</div>
  </div>

  <table class="academic-info" width="100%" border="1" style="text-align:left; width:100%; margin-top:10px; vertical-align:middle;">
    <thead>
      <tr>
        <th><b>Student ID</b></th>
        <th><b>Student Name</b></th>
        <th><b>Roll</b></th>
        <th><b>Payment Date</b></th>
        <th><b>Total Amount</b></th>
      </tr>
    </thead>
    @foreach($dailyreports as $dailyreport)
      <tr>
        <td>{{ $dailyreport->student_id }}</td>
        <td>{{ $dailyreport->student->name }}</td>
        <td>{{ $dailyreport->roll }}</td>
        <td>{{ date('j-M-Y', strtotime($dailyreport->payment_date)) }}</td>
        <td>{{ $dailyreport->total_amount }}</td>
      </tr>
    @endforeach
    <tr>
      <td colspan="2" style="text-align: center;"><strong>Total Paid Student</strong></td>
      <td><strong>{{ $paid_student }}</strong></td>
      <td style="text-align: center;"><b>Total Amount</b></td>
      <td><b>{{ $total }}</b></td>
    </tr>
  </table>

  <div width="100%" style="width:100%; padding-top:60px;">
    <div style="width:50%; float:left;vertical-align: middle;" class="subtitles">Accounts:</div>
    <div style="width:50%; float:left; text-align: right;" class="subtitles">Powered by: <img style="max-width: 100px; height:auto; display: inline-block; overflow: hidden; vertical-align: middle; text-align: right;" src="{{ public_path() }}/upload/logo/raj-it.png" alt="Company Logo"></div>
  </div>
</body>

</html>