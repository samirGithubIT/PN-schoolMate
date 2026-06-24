<!DOCTYPE html>
<html>
<head>
  <title>Confirmation Payslip</title>
  <style type="text/css">
    body { margin: 0; padding: 15px; height: 100%; width: 100%; display: table; box-sizing: border-box; }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    .content { height: 100%; width: 100%; overflow: hidden; }
    .left { width: 47%; height: 100%; float: left; overflow: hidden; }
    .right { width: 47%; height: 100%; float: right; overflow: hidden; }
    table { width: 100%; height: 100%; border-collapse: collapse; }
    table tr th { padding: 10px; font-size: 12px; }
    table tr th, table tr td { border: 1px solid #111; }
  </style>
</head>
<body>
  <?php  ?>
  <div class="content">
    <div class="left">
      <table>
        <thead>
          <tr>
            <th colspan="1" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff; text-align: left; padding: none;"><img style="height: 70px; width: 80px; margin-right: 5px;" src="{{ public_path().'/upload/logo/'.$logo_path[2] }}" alt="School Logo"></th>
            <th colspan="2" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff; text-align: left; font-size: 15px; padding: none; padding-left: 30px;"> {{ $school->name }}</th>
          </tr>
          <tr>
            <th colspan="3" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">Receipt Slip: {{ $paymonth }} (Office Copy)</th>
          </tr>
          <tr>
            <th colspan="2" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
              Name: {{ $academic_info->student->name }}
            </th>
            <th colspan="1" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
              Group: {{ $academic_info->section->name }}
            </th>
          </tr>
          <tr>
            <th colspan="2" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
              Class: {{ $academic_info->classe->name }}
            </th>
            <th colspan="1" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
              Roll: {{ $academic_info->roll }}
            </th>
          </tr>
          <tr>
            <th colspan="2" style="border-left-color: transparent; border-right-color: #fff; border-top-color: #fff; text-align: left; padding: 0; padding-bottom: 10px;">
              Academic Year: {{ $academic_info->academic_year }}
            </th>
            <th colspan="1" style="border-left-color: #fff; border-right-color: #fff; border-left-color: #fff; text-align: left; padding: 0; padding-bottom: 10px; width: 200px;">
              Student ID: {{ $academic_info->student_id }}
            </th>
          </tr>

          <tr>
            <th>Serial</th>
            <th>Description</th>
            <th>Amount</th>
          </tr>
        </thead>

        <?php $i=1; ?>

        @foreach($showreports as $showreport)
          <tbody>
            <tr>
              <td style="width: 15%; text-align: center;">{{ $i }}</td>
              <td style="text-align: left;">{{ $showreport->payslip_name }}</td>
              <td style="text-align: right; width: 30%">{{ $showreport->total_amount }}</td>
            </tr>
          </tbody>
          <?php $i++; ?>
        @endforeach
      </table>

      <table>
        <tbody>
          <tr>
            <th colspan="3" style="text-align: right; border-left: transparent; border-right: transparent; border-bottom: transparent;">
              Grand Total: {{ $totalpaid }}
            </th>
          </tr>
          <tr>
            <th colspan="3" style="text-align: center; border-left: transparent; border-right: transparent; border-bottom: transparent; border-top: transparent;">        
              <p style="text-align: left; font-weight: normal; font-size: 14px;">{{ Esm::numtowords($totalpaid) }} {{ 'Taka Only' }}</p>
            </th>
          </tr>
          <tr>
            <td colspan="3" style="text-align: center; border-left: #fff; border-right: #fff; border-bottom: #fff; border-top: #fff; padding-top: 30px;"></td>
          </tr>
          <tr>
            <th colspan="1" style="border-right: none; border-top: transparent; border-color: transparent; border-bottom: transparent; border-left: transparent; text-align: left;">
              <p style="text-align: left; display: inline-block; float: left !important; height: 100px;">Student Signature</p>
            </th>
            <th colspan="2" style="text-align: right; border-left: none; border-bottom: none; border-top: none; border-right: transparent; padding-top: 20px;">
              <p style="text-align: right; display: inline-block; float: right;">
                <p style="display: block;">Received by</p>
                <span style="font-weight: normal;">Date: <?php echo date('d-m-Y'); ?></span>
              </p>
            </th>
          </tr>
          <tr>
            <th colspan="2" style="text-align: right; border-left: none; border-bottom: none; border-top: none; border-right: none;">Powered by </th>
            <th colspan="1" style="text-align: left; border-left: none; border-bottom: none; border-top: none; border-right: transparent;"> <p><img style="width: 100px; height:35px; display: inline-block; overflow: hidden;" src="{{ public_path() }}/upload/logo/raj-it.png" alt="Company Logo"></p> </th>
          </tr>
        </tbody>
      </table>
    </div> <!-- Left -->
    
    <div class="right">
      <table>
        <thead>
          <tr>
            <th colspan="1" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff; text-align: left; padding: none;"><img style="height: 70px; width: 80px; margin-right: 5px;" src="{{ public_path().'/upload/logo/'.$logo_path[2] }}" alt="School Logo"></th>
            <th colspan="2" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff; text-align: left; font-size: 15px; padding: none; padding-left: 30px;"> {{ $school->name }}</th>
          </tr>
          <tr>
            <th colspan="3" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">Receipt Slip: {{ $paymonth }} (Student Copy)</th>
          </tr>
          <tr>
            <th colspan="2" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
              Name: {{ $academic_info->student->name }}
            </th>
            <th colspan="1" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
              Group: {{ $academic_info->section->name }}
            </th>
          </tr>
          <tr>
            <th colspan="2" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
              Class: {{ $academic_info->classe->name }}
            </th>
            <th colspan="1" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
              Roll: {{ $academic_info->roll }}
            </th>
          </tr>
          <tr>
            <th colspan="2" style="border-left-color: transparent; border-right-color: #fff; border-top-color: #fff; text-align: left; padding: 0; padding-bottom: 10px;">
              Academic Year: {{ $academic_info->academic_year }}
            </th>
            <th colspan="1" style="border-left-color: #fff; border-right-color: #fff; border-left-color: #fff; text-align: left; padding: 0; padding-bottom: 10px; width: 200px;">
              Student ID: {{ $academic_info->student_id }}
            </th>
          </tr>

          <tr>
            <th>Serial</th>
            <th>Description</th>
            <th>Amount</th>
          </tr>
        </thead>

        <?php $i=1; ?>

        @foreach($showreports as $showreport)
          <tbody>
            <tr>
              <td style="width: 15%; text-align: center;">{{ $i }}</td>
              <td style="text-align: left;">{{ $showreport->payslip_name }}</td>
              <td style="text-align: right; width: 30%">{{ $showreport->total_amount }}</td>
            </tr>
          </tbody>
          <?php $i++; ?>
        @endforeach
      </table>

      <table>
        <tbody>
          <tr>
            <th colspan="3" style="text-align: right; border-left: transparent; border-right: transparent; border-bottom: transparent;">
              Grand Total: {{ $totalpaid }}
            </th>
          </tr>
          <tr>
            <th colspan="3" style="text-align: center; border-left: transparent; border-right: transparent; border-bottom: transparent; border-top: transparent;">        
              <p style="text-align: left; font-weight: normal; font-size: 14px;">{{ Esm::numtowords($totalpaid) }} {{ 'Taka Only' }}</p>
            </th>
          </tr>
          <tr>
            <td colspan="3" style="text-align: center; border-left: #fff; border-right: #fff; border-bottom: #fff; border-top: #fff; padding-top: 30px;"></td>
          </tr>
          <tr>
            <th colspan="1" style="border-right: none; border-top: transparent; border-color: transparent; border-bottom: transparent; border-left: transparent; text-align: left;">
              <p style="text-align: left; display: inline-block; float: left !important; height: 100px;">Student Signature</p>
            </th>
            <th colspan="2" style="text-align: right; border-left: none; border-bottom: none; border-top: none; border-right: transparent; padding-top: 20px;">
              <p style="text-align: right; display: inline-block; float: right;">
                <p style="display: block;">Received by</p>
                <span style="font-weight: normal;">Date: <?php echo date('d-m-Y'); ?></span>
              </p>
            </th>
          </tr>
          <tr>
            <th colspan="2" style="text-align: right; border-left: none; border-bottom: none; border-top: none; border-right: none;">Powered by </th>
            <th colspan="1" style="text-align: left; border-left: none; border-bottom: none; border-top: none; border-right: transparent;"> <p><img style="width: 100px; height:35px; display: inline-block; overflow: hidden;" src="{{ public_path() }}/upload/logo/raj-it.png" alt="Company Logo"></p> </th>
          </tr>
        </tbody>
      </table>
    </div> <!-- Right -->
  </div> <!-- Content -->

</body>
</html>