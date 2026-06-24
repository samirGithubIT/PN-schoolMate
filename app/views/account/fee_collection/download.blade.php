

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
}
table,td{
    border:1px solid;
    text-align:center;
}
td{
    padding:5px;
}
.instructions{
    padding:5px;
    border:1px solid;
}

.top_table{
    border: none;
}
.top_table tr td{
    border: none;
    text-align: left;
    padding: 2px;
}

.top_bottom_table{
    border: none;
}

.top_bottom_table tr td{
    border: none;
    text-align: left;
    padding: 2px;

}

.detail_tbl{
    border-collapse:collapse;
    width:100%;
}
.detail_tbl td{
    border:1px solid;
    padding: 2px;
}

</style>
</head>

<body>
    {{--  <p style="text-align:center; font-size:50px;margin-bottom:0px">ভাউচার</p>  --}}

    {{--  <hr>  --}}
    <table class="top_table">
        <tr>
            <td rowspan="2"><img src="{{$school->logo}}" width="50px"/></td>
            <td style="text-align: center">{{$school->name}}</td>
        </tr>
        <tr>
            <td style="text-align: center; font-size:14px">{{$school->address}}</td>
        </tr>
        
    </table>
    <p style="text-align: center;border-bottom:1px solid; font-size:14px; font-weight:bold; margin:0; padding:4px; background-color:#ddd; border-radius:3px;width:150px; margin:0 auto; margin-top:8px">Fee Collection Slip</p>
    <table class="top_table" style="font-size: 12px">
        <tr>
            <td style="text-align: left">Serial No.</td>
            <td style="text-align: right">Date: {{$fee_collection->date}}</td>
        </tr>
    </table>
    <table class="top_table" style="font-size: 12px; margin-top:10px">
        <tr>
            <td style="">Name:</td>
            <td  style="text-align: center; border-bottom:1px dotted">{{$fee_collection->studentName->name}}</td>
            <td>Roll:</td>
            <td style="text-align: center; border-bottom:1px dotted">{{$fee_collection->roll}}</td>
            <td>ID:</td>
            <td style="text-align: center; border-bottom:1px dotted">{{$fee_collection->studentName->student_no}}</td>
        </tr>
        <tr>
            <td>Class:</td>
            <td style="border-bottom:1px dotted;text-align:center">{{$fee_collection->className->name}}</td>
            <td>Dept.:</td>
            <td style="border-bottom:1px dotted">{{$fee_collection->deptName->name}}</td>
            <td>Year:</td>
            <td style="border-bottom:1px dotted">{{$fee_collection->academic_year}}</td>
        </tr>
        
    </table>
    <?php 
        $i=1;
    ?>
    <p style="text-align:center;padding:0px; margin:10px 0px; border-bottom:1px solid; font-size: 14px;font-weight:bold;">{{$payslip->name}}</p>
    <p style="margin: 0; padding:0; font-size:12px; margin-bottom:5px 0px;text-align:center">
        @if($payslip->payslip_type==2)
            Paid Month: 
            <?php
            $acc_student_fee_details=AccountStudentFee::where('account_student_fee_master_id',$fee_collection->id)->get();
            ?>
            @foreach($acc_student_fee_details as $acc_student_fee_detail)
                <span>{{$acc_student_fee_detail->monthName->name}}, </span>
            @endforeach
        @elseif($payslip->payslip_type==1)
        <?php
        $acc_student_fee_detail=AccountStudentFee::where('account_student_fee_master_id',$fee_collection->id)->first();
        ?>
        Paid Exam: {{$acc_student_fee_detail->examName->name}}
        @elseif($payslip->payslip_type==3)
        <?php
        $acc_student_fee_detail=AccountStudentFee::where('account_student_fee_master_id',$fee_collection->id)->first();
        ?>

        Paid Year: {{$acc_student_fee_detail->academic_year}}
        @endif
    </p>
    <table class="detail_tbl" style="font-size: 12px">
        <tr>
            <td>SL.</td>
            <td>Description</td>
            <td>Amount</td>
        </tr>
        @foreach($payslip_assign_sectors as $payslip_assign_sector)
        <tr>
            <td>{{$i++}}</td>
            <td>{{$payslip_assign_sector->payslipName->name}}</td>
            <td>{{$payslip_assign_sector->amount}}</td>
        </tr>
        @endforeach
        <tr>
            <td colspan="2" style="text-align: center">Total</td>
            <td>{{$fee_collection->amount}}</td>
        </tr>

    </table>
    @if($fee_collection->comment!=null)
    <p style="margin: 0; padding:0; margin-top:100px; font-size:12px">
        Comments: {{$fee_collection->comment}}
    </p>
    @endif
</body>
</html>