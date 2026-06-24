<!DOCTYPE html>
<html>
<head>
	<title>Confirmation Payslip</title>
	<style type="text/css">
		body{
			margin: 0;
			padding: 15px;
			height: 100%;
			width: 100%;
			display: table;
			box-sizing: border-box;
		}

		*{
			margin: 0;
			padding: 0;
			box-sizing: border-box;
		}

		.content{
			height: 100%;
			width: 100%;
			overflow: hidden;
		}

		.left{
			width: 40%;
			height: 100%;
			float: left;
			overflow: hidden;
		}

		.right{
			width: 40%;
			height: 100%;
			float: right;
			overflow: hidden;
		}

		table{
			width: 100%;
			height: 100%;
			border-collapse: collapse;
		}

		table tr th{
			padding: 5px;
			font-size: 12px;
		}

		table tr th, table tr td{
			text-align: center;
			border: 1px solid #ddd;
			font-size: 12px;
		}
	</style>
</head>
<body>

	<div class="content">
		<div class="left">
			<table>
				<thead>
					<tr>
						<th colspan="1" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff; text-align: left; padding: none;"><img style="height: 70px; width: 80px; margin-right: 5px;" src="{{ public_path().'/upload/logo/'.$logo_path[2] }}" alt="School Logo"></th>
						<th colspan="2" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff; text-align: left; font-size: 15px; padding: none;"> {{ $school->name }}</th>
					</tr>
					<tr>
						<th colspan="3" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">Receipt Slip: {{ $paymonth }} (Office Copy)</th>
					</tr>
					<tr>
						<th colspan="2" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
							Name: {{ $academic_info[0]->student->name }}
						</th>
						<th colspan="1" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
							Group: {{ $department_name }}
						</th>
					</tr>
					<tr>
						<th colspan="2" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
							Class: {{ $academic_info[0]->classe->name }}
						</th>
						<th colspan="1" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
							Roll: {{ $academic_info[0]->roll }}
						</th>
					</tr>
					<tr>
						<th colspan="2" style="border-left-color: transparent; border-right-color: #fff; border-top-color: #fff; text-align: left; padding: 0; padding-bottom: 10px;">
							Academic Year: {{ $payslip_bills[0]->academic_year }}
						</th>
						<th colspan="1" style="border-left-color: #fff; border-right-color: #fff; border-left-color: #fff; text-align: left; padding: 0; padding-bottom: 10px; width: 200px;">
							Student ID: {{ $student_id }}
						</th>
					</tr>
					<tr>
						<th style="width: 30px;">Serial</th>
						<th>Description</th>
						<th style="width: 40px;">Amount</th>
					</tr>
				</thead>

				<?php $i=1; $grand_total = $payslip_bills[0]->total_amount + $payslip_bills[0]->late_fees; ?>
				<tr>
					<th colspan="3">{{ $payslip_bills[0]->payslip_name }}</th>
				</tr>
				@foreach($payslip_heads as $payslip_head)

					<tbody>
						<tr>
							<td>{{ $i }}</td>
							<td style="text-align: left;">{{ $payslip_head->payment_head_title }}</td>
						<td style="text-align: right;">{{ $payslip_head->head_amount }}</td>
						</tr>
					</tbody>
					<?php $i++; ?>
				@endforeach

				@if($payslip_bills[0]->late_fees != 0)
				<tr>
					<td>{{ $i }}</td>
					<td style="text-align: left;">Late Fee</td>
					<td style="text-align: right;">{{ $payslip_bills[0]->late_fees }}</td>
				</tr>
				@endif
			</table>

			<table>
				<tbody>
					<tr>
						<th colspan="3" style="text-align: right; border-left: transparent; border-right: transparent; border-bottom: transparent;">
							Grand Total: {{ $grand_total }}
						</th>
					</tr>
					<tr>
						<th colspan="3" style="text-align: center; border-left: transparent; border-right: transparent; border-bottom: transparent; border-top: transparent;">				
							<p style="text-align: left; font-weight: normal; font-size: 14px;">{{ Esm::numtowords($grand_total) }} {{ 'Taka Only' }}</p>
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
						<th colspan="1" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff; text-align: left; padding: 0px;"><img style="height: 70px; width: 80px; margin-right: 5px;" src="{{ public_path().'/upload/logo/'.$logo_path[2] }}" alt="School Logo"></th>
						<th colspan="2" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff; text-align: left; font-size: 15px; padding: 0px;"> {{ $school->name }}</th>
					</tr>
					<tr>
						<th colspan="3" style="border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">Receipt Slip: {{ $academic_info[0]->classe->name }} (Student Copy)</th>
					</tr>
					<tr>
						<th colspan="2" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
							Name: {{ $academic_info[0]->student->name }}
						</th>
						<th colspan="1" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
							Group: {{ $department_name }}
						</th>
					</tr>
					<tr>
						<th colspan="2" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
							Class: {{ $academic_info[0]->classe->name }}
						</th>
						<th colspan="1" style=" text-align: left; padding: 0; border-left-color: #fff; border-top-color: #fff; border-right-color: #fff; border-bottom-color: #fff;">
							Roll: {{ $academic_info[0]->roll }}
						</th>
					</tr>
					<tr>
						<th colspan="2" style="border-left-color: transparent; border-right-color: #fff; border-top-color: #fff; text-align: left; padding: 0; padding-bottom: 10px;">
							Academic Year: {{ $payslip_bills[0]->academic_year }}
						</th>
						<th colspan="1" style="border-left-color: #fff; border-right-color: #fff; border-left-color: #fff; text-align: left; padding: 0; padding-bottom: 10px; width: 200px;">
							Student ID: {{ $student_id }}
						</th>
					</tr>
					<tr>
						<th style="width: 30px;">Serial</th>
						<th>Description</th>
						<th style="width: 40px;">Amount</th>
					</tr>
				</thead>

				<?php $i=1; $grand_total = $payslip_bills[0]->total_amount + $payslip_bills[0]->late_fees; ?>
				<tr>
					<th colspan="3">{{ $payslip_bills[0]->payslip_name }}</th>
				</tr>
				@foreach($payslip_heads as $payslip_head)

					<tbody>
						<tr>
							<td>{{ $i }}</td>
							<td style="text-align: left;">{{ $payslip_head->payment_head_title }}</td>
						<td style="text-align: right;">{{ $payslip_head->head_amount }}</td>
						</tr>
					</tbody>
					<?php $i++; ?>
				@endforeach

				@if($payslip_bills[0]->late_fees != 0)
				<tr>
					<td>{{ $i }}</td>
					<td style="text-align: left;">Late Fee</td>
					<td style="text-align: right;">{{ $payslip_bills[0]->late_fees }}</td>
				</tr>
				@endif
			</table>

			<table>
				<tbody>
					<tr>
						<th colspan="3" style="text-align: right; border-left: transparent; border-right: transparent; border-bottom: transparent;">
							Grand Total: {{ $grand_total }}
						</th>
					</tr>
					<tr>
						<th colspan="3" style="text-align: center; border-left: transparent; border-right: transparent; border-bottom: transparent; border-top: transparent;">				
							<p style="text-align: left; font-weight: normal; font-size: 14px;">{{ Esm::numtowords($grand_total) }} {{ 'Taka Only' }}</p>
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