<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Meritlist</title>

<style>

body {font-family: 'FreeSerif',sans-serif; font-size:18px;}
table{
border-collapse:collapse;
width:100%;
font-size: 14px;
}
table,td,th{
    border:1px solid;
}
table td{
    padding: 5px;
}
.top_table{
    border:none;
    width: 80%;
    margin: 0 auto;
}
.top_table td{
    border:none;
    padding: 8px;
}
.instructions{
    padding:5px;
    border:1px solid;
}


</style>
</head>

<body>
    <?php
    $school = School::find(Session::get('school_id'));
    ?>
    <table class="top_table" style="border: none">
        <tr>
            <td rowspan="3"><img src="{{$school->logo}}" width="90px"/></td>
            <td style="text-align: center"><h2>{{$school->name}}</h2></td>
        </tr>
        <tr>
            <td style="text-align: center; font-size:14px"><h4>(Powered by MGMCL)</h4></td>
        </tr>
        <tr>
            <td style="text-align: center; font-size:14px"><h4>{{$school->address}}</h4></td>
        </tr>
        
    </table>
    <hr>
<p style="text-align:center; font-size:18px; font-weight:bold">{{$payslip->name}} Details</p>
<p style="text-align:center; font-size:14px">Academic Year: {{$payslip->academic_year}} | Class: {{$payslip->classe->name}} | Department: {{$payslip->department->name}}</p>
<table>
    <tr>
        <th style="width: 5%">SL</th>
        <th style="width: 5%">Roll</th>
        <th style="width: 20%">Name</th>
        {{-- <th>Photo</th> --}}
        <th style="width: 6%">Class</th>
        <th style="width: 10%">Year</th>
        @if($payslip->payslip_type==1)
        <th style="width: 40%">Paid Exam</th>
        @elseif($payslip->payslip_type==2)
        <th style="width: 40%">Paid Month</th>
        @elseif($payslip->payslip_type==3)
        <th style="width: 40%">Paid Year</th>
        @endif
        <th style="width: 14%">Paid Amount</th>
        {{-- <th>Unpaid</th> --}}
    </tr>
    <?php
    $i=1;	
    $total=0;
    ?>
    @foreach($account_student_fees as $account_student_fee)
        <tr>
            <td><p>{{$i++}}</p></td>
            <td>{{$account_student_fee->academicInfo->roll}}</td>
            <td style="text-align:left">{{ $account_student_fee->studentName->name }}</td>
            {{-- <td>
                <img src="{{$account_student_fee->photo->photo}}" width="60px">
            </td> --}}
            <td>{{ $account_student_fee->academicInfo->classe->name }}</td>
            <td>{{ $account_student_fee->academic_year }}</td>
            <td>
                <?php
                    $paid_total_amount=AccountStudentFee::where('student_id',$account_student_fee->student_id)
                    ->where('payslip_id',$payslip->id)
                    ->where('status',1)
                    ->sum('receive_amount');
                    $paid_months=AccountStudentFee::where('student_id',$account_student_fee->student_id)
                    ->where('payslip_id',$payslip->id)
                    ->where('status',1)
                    ->get();
                ?>
            @if($payslip->payslip_type==1)
                @foreach($paid_months as $paid_month)
                
                    <button type="type">{{$paid_month->examName->name}}, </button>
                @endforeach
            @elseif($payslip->payslip_type==2)
                @foreach($paid_months as $paid_month)
                
                    <button type="type">{{$paid_month->monthName->name}}, </button>
                @endforeach
            @elseif($payslip->payslip_type==3)
                <button type="type">{{$payslip->academic_year}}, </button>
            @endif
            </td>
            <td style="text-align: right">{{$paid_total_amount}}</td>
            <?php $total+=$paid_total_amount?>
            {{-- <td>{{ $account_student_fee->total-$paid_total_amount}}</td> --}}
        </tr>
    @endforeach
        <tr>
            <td colspan="6" style="text-align: center">Total</td>
            <td style="text-align: right">{{$total}}</td>
        </tr>
</table>

</body>
</html>


