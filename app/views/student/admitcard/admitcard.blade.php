<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admit card</title>
</head>

<body>
<style>
  html, body, div,fieldset, form, label, legend, table, caption, tbody, tfoot, thead, tr, th, td,{margin: 0; padding: 0; border: 0; outline: 0; font-weight: inherit; font-style: inherit; font-size: 100%; font-family: inherit; vertical-align:top;}:focus {outline: 0;}

  table {border-collapse: collapse; border-spacing: 0;} input, select {vertical-align:middle;} abbr[title], dfn[title] {border-bottom:1px dotted; cursor:help;} 
  table.academic-info{ border:1px solid #008000;}
  table.academic-info tr, table.academic-info td{border:1px solid #008000; padding: 3px 5px; color: #008000;}
  body {font-family: 'FreeSerif',sans-serif;}

  div.seip-table{ position: relative; margin-bottom:28px; color: #008000; height: 60px;}
  div.photo-attachted{ border-collapse: collapse;  padding: 5px; text-align: center;border:1px dotted black;width:auto;height: 40px;}
</style>
 
  @foreach($academic_infos as $academic_info)
  
    <div class="seip-table" style="border: 1px dotted #111; padding-bottom: 0px;">
      <div class="head" style="width: 100%; float: left;padding-bottom:0px;margin-bottom:0px;">
        <div class="top-left" style="width:8%; float:left">&nbsp;</div>
        <div class="top-left" style="width:80%; float:left">
          <table width="100%" style="text-align:center; width:100%; padding-top:0px; margin-top:0px;margin-bottom:0px;">
            <tr>
              <td width="100%">
                <div style="border-collapse:collapse;margin-bottom:0px;color:#000;"><img style=" margin-bottom:0px; padding-bottom:0px;width: auto; height:80px; " src="{{ public_path().'/upload/logo/ssc-logo.png' }}" alt="logo" /></div>
              </td> 
            </tr>
             <tr> <td>&nbsp;</td>  </tr>  
             <tr> <td>&nbsp;</td>  </tr>
             <tr> <td>&nbsp;</td>  </tr>
          </table>
        </div>
        <div class="top-left" style="width:12%; float:left">
          <div class="photo-attachted">
            <img src="{{ public_path(). $academic_info->student->photo->photo }}" alt="Photo">
          </div>
        </div>
      </div>

      <div width="100%" style="text-align:left; width:100%;padding-top:0px; margin-top: -20px; overflow: hidden;">
        <div style=" width:100%; text-align: center; background: green; color: #fff; padding: 5px 0px; margin-top:0px;" class="subtitles"><strong>Admit Card</strong></div>      
      </div>

      <div width="100%" style="text-align:left; width:100%;margin-top:10px;">
        <table class="academic-info" width="100%">
          <thead>
            <tr>
              <td colspan="3" width="100%">Student Name: {{ $academic_info->student->name }}</td>
            </tr>
            <tr>
              <td width="33%">Class: {{ $academic_info->classe->name }}</td>
              <td width="33%">Section: {{ $academic_info->section->name }}</td>
              <td width="34%">Roll No.: {{ $academic_info->roll }}</td>
            </tr>
          </thead>
        </table>
      </div>
      
      <div style="float:left; text-align:left; width:47%; margin-top:5px;">
        <table class="academic-info" width="100%">
          <thead>
            <tr>
              <td width="45%">Exam</td>
              <td width="55%">Exam Time</td>
            </tr>
             <tr>
              <td width="45%">1st Terminal</td>
              <td width="55%">&nbsp;</td>
            </tr>
            <tr>
              <td width="45%">2nd Terminal</td>
              <td width="55%">&nbsp;</td>
            </tr>
             <tr>
              <td width="45%">Annual</td>
              <td width="55%">&nbsp;</td>
            </tr>
          </thead>
        </table>
      </div>

      <div style="float:left;text-align:left; width:3%;margin-top:5px;">
        <p>&nbsp;</p>
      </div>

      <div style=" float:left;text-align:left; width:50%;margin-top:-5px;">
        <table class="academic-info" width="100%">
          <thead>
            <tr>
              <td colspan="3" width="100%" style="text-align: center;">Exam Controller</td>
            </tr>
            <tr>
              <td width="33%">1st Terminal</td>
              <td width="33%">2nd Terminal</td>
              <td width="34%">Annual</td>
            </tr>
            <tr>
              <td width="33%" style="padding:15px 10px;">&nbsp;</td>
              <td width="33%" style="padding:15px 10px;">&nbsp;</td>
              <td width="34%" style="padding:15px 10px;">&nbsp;</td>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  @endforeach
</body>
</html>