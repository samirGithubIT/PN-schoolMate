<html>
<head>
  <title>Annual Payment Report</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,700i" rel="stylesheet">
</head>

<body>
  <style>
    html, body, div,fieldset, form, label, legend, table, caption, tbody, tfoot, thead, tr, th, td,{margin: 0; padding: 0; border: 0; outline: 0; font-weight: inherit; font-style: inherit; font-size: 100%; font-family: inherit; vertical-align:top;}:focus {outline: 0;}

    table {border-collapse: collapse; border-spacing: 0;} input, select {vertical-align:middle;} abbr[title], dfn[title] {border-bottom:1px dotted; cursor:help;} 

    table.academic-info tr, table.academic-info td{border:1px solid #000; padding:5px;}

    table.student-info tr, table.student-info td{padding: 10px;}
    body {font-family: 'FreeSerif',sans-serif;}
    td.title{ font-size:30px; line-height:36px; color:#000;}
    td.subtitle{ font-size:24px; line-height:30px; color:#000;}
    td.mintitle{ font-size:20px; line-height:24px; color:#000;}
    td.small-title{ font-size:16px;text-align:center; font-weight:bold;}
    .order-details tr, .order-details td{ border:1px solid #cecece; padding:10px 10px;}
    div.seip-table, div.top-head{ position: relative; }
    div.photo-attachted{ border-collapse: collapse;  padding: 5px; text-align: center;border:1px solid black;width:100%;height: 105px;}
    .academic-info tr th{
      padding: 8px;
      border: 1px solid #000;
    }
  </style>

  <div class="top">
    <img style="display: inline-block; height: 80px; width: 90px; float: left; margin-left: 60px; margin-top: -10px;" src="{{ public_path().'/upload/logo/'.$logo_path[2] }}" alt="School Logo">
    <div class="top-title-one" style="font-size: 24px; text-align: center; margin-left: -80px;">
      {{ $school->name }} <br>
      <span style="font-size: 20px; text-align: center;">{{ $school->address }}</span> <br>
      <span style="font-size: 18px; text-align: center;">Telephone: {{ $school->phone }}</span>
    </div>
  </div>

  <div class="top-head" style="margin-top: 0px;">
    <div class="top-head-left" style="width:25%; float:left">&nbsp;</div>
    <div class="head-title-box" style="font-size:20px; padding:5px; border:1px solid #000; text-align:center; margin:10px auto; width:40%; float:left;">Annual Payment Report</div>
    <div class="top-head-left" style="width:25%; float:left">&nbsp;</div>
  </div>
    
  <table class="academic-info" width="100%" border="1" style="text-align:left; width:100%; margin-top:0px; vertical-align:middle;">
    <tr>
      <th><b>Academic Year</b></th>  
      <th><b>Class</b></th>
      <th><b>Total Amount</b></th>
    </tr>

    @foreach($academic_infos as $academic_info)
      <tr>
        <td>{{ $academic_year }}</td>
        <td>{{ $academic_info->name }}</td>
        <td>{{ $academic_info->sum }}</td>
      </tr>
    @endforeach
    <tr>
      <td style="text-align: center;" colspan="2"><b>Total Amount</b></td>
      <td><b>{{ $total }}</b></td>
    </tr>
  </table>

  <div width="100%" style="width:100%; padding-top:60px; text-align: right;">
    <div style=" width: 300px; float: left; text-align: left;">
      <b style=" float: left;">Accounts: </b>
    </div> 
    <div style="float: right; width: 300px;"> 
      <b style=" display: inline-block; overflow: hidden;">Powered by:</b> 
      <img style="width: 100px; height:35px; margin-left: 8px; margin-top: -8px; float: right;" src="{{ public_path() }}/upload/logo/raj-it.png" alt="Company Logo">
    </div>
  </div>
</body>

</html>