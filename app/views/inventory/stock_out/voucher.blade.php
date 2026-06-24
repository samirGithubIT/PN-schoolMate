<!DOCTYPE html>
<html>
<head>
  <title>Voucher Download</title>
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

  <div class="content">
    <div class="left">
      <table>
        <thead>
          <tr>
            <th colspan="1" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff; text-align: left; padding: none;"><img style="height: 70px; width: 80px; margin-right: 5px;" src="{{ public_path().'/upload/logo/'.$logo_path[2] }}" alt="School Logo"></th>
            <th colspan="4" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff; text-align: left; font-size: 15px; padding: none;"> {{ $school->name }}</th>
          </tr>
          <tr>
            <th colspan="2" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
              Name: {{$issue_master->to_whom}}
            </th>
            <th colspan="3" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff; text-align: right;">Receipt Slip: (Student Copy)</th>
          </tr>
          <tr><th colspan="5" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; padding: 0;"></th></tr>
          <tr>
            <th colspan="1">Serial</th>
            <th colspan="1" style="white-space: nowrap;">Item Name</th>
            <th colspan="1">Quntity</th>
            <th colspan="1" style="white-space: nowrap;">Unit Price</th>
            <th colspan="1" style="white-space: nowrap;">Total Price</th>
          </tr>
        </thead>

        <tbody >
          <?php $i=1; $grand_total = 0; ?>
          @foreach($inventorys as $inventory)
            <tr>
              <td style="text-align: center;">{{ $i }}</td>            
              <td>{{ $inventory->item->name }}</td>
              <td style="text-align: center;">{{ $inventory->qty_out }}</td>
              <td style="text-align: center;">{{ $inventory->unit_price }}</td>
              <td style="text-align: center;">{{ $inventory->total_price }}</td>
              <?php  $i++;$grand_total=$grand_total+$inventory->total_price; ?>
            </tr>
          @endforeach
        </tbody>
      </table>

      <table>
        <tr>
          <th colspan="3" style="text-align: right; border-left: transparent; border-right: transparent; border-bottom: transparent;">Grand Total: {{ $grand_total }} TK</th>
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
      </table>
    </div> <!-- Left -->
    
    <div class="right">
      <table>
        <thead>
          <tr>
            <th colspan="1" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff; text-align: left; padding: none;"><img style="height: 70px; width: 80px; margin-right: 5px;" src="{{ public_path().'/upload/logo/'.$logo_path[2] }}" alt="School Logo"></th>
            <th colspan="4" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff; text-align: left; font-size: 15px; padding: none;"> {{ $school->name }}</th>
          </tr>
          <tr>
            <th colspan="2" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
              Name: {{$issue_master->to_whom}}
            </th>
            <th colspan="3" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff; text-align: right;">Receipt Slip: (Office Copy)</th>
          </tr>
          <tr><th colspan="5" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; padding: 0;"></th></tr>
          <tr>
            <th colspan="1">Serial</th>
            <th colspan="1" style="white-space: nowrap;">Item Name</th>
            <th colspan="1">Quntity</th>
            <th colspan="1" style="white-space: nowrap;">Unit Price</th>
            <th colspan="1" style="white-space: nowrap;">Total Price</th>
          </tr>
        </thead>

        <tbody >
          <?php $i=1; $grand_total = 0; ?>

          @foreach($inventorys as $inventory)
            <tr>
              <td style="text-align: center;">{{ $i }}</td>            
              <td>{{ $inventory->item->name }}</td>
              <td style="text-align: center;">{{ $inventory->qty_out }}</td>
              <td style="text-align: center;">{{ $inventory->unit_price }}</td>
              <td style="text-align: center;">{{ $inventory->total_price }}</td>
              <?php  $i++;$grand_total=$grand_total+$inventory->total_price; ?>
            </tr>
          @endforeach
        </tbody>
      </table>

      <table>
        <tr>
          <th colspan="3" style="text-align: right; border-left: transparent; border-right: transparent; border-bottom: transparent;">Grand Total: {{ $grand_total }} TK</th>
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
      </table>
    </div> <!-- Right -->
  </div> <!-- Content -->

</body>
</html>