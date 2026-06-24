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
table,td,th{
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

</style>
</head>

<body>
    <?php
    $school = School::find(Session::get('school_id'));
    ?>
    <div class="" style="width:100%; margin:0 auto;">
    <table style="border:0px; width:80%; margin:0 auto">
        <tbody>
            <tr>
                <td rowspan="2" style="border:0;">
                    <img src="{{$school->logo}}" width="100px"  height="auto" />
                </td>
                <td style="border:0; font-size:24px;text-align:center">{{$school->name}}</td>
            </tr>
            <tr>
                <td style="border:0; font-size:20px;text-align:center">{{$school->address}}</td>
            </tr>
        </tbody>
    </table>
    <hr>
    <h3 style="text-align:center; font-size:18px;">
    Subject: Attendance report of regular staff and teachers from {{$from_date}} to {{$to_date}}
    </h3>

    <?php $i=1;?>
    <table class="table table-bordered" style="font-size:14px;">
        <tbody>
            <tr>
                <th>SL</th>
                <th>Name</th>
                <th>Designation</th>
                <th>Total Attendance</th>
                <?php
                    $leave_types=HRMLeaveType::all();
                    foreach($leave_types as $leave_type){
                        echo "<th>".$leave_type->name."</th>";
                    }
                ?>
                {{--  <th>Total Absence</th>  --}}
                <th>Total Day</th>
            </tr>
            @if(isset($results))
            @foreach ($results as $result)
            
            <tr class="">
                <td>{{$i++}}</td>
                <td>{{$result->empName->full_name}}</td>
                <td>{{$result->empName->designationName->name}}</td>
                <td>{{$result->total}}</td>
                <?php
                    $leave_types=HRMLeaveType::all();
                    foreach($leave_types as $leave_type){
                        $leaveTotal=HRMLeave::where('employee_id',$result->hrm_employee_id)->whereBetween('start_date',[$from_date,$to_date])->where('leave_type',$leave_type->id)->sum('in_days');
                        echo "<td>".$leaveTotal."</td>";
                    }
                ?>
                {{--  <td></td>
                <td></td>
                <td></td>
                <td></td>  --}}
                {{--  <td>{{$day_count-$result->total}}</td>  --}}
                <td>{{$day_count}}</td>
            </tr>

            @endforeach
            @endif

        </tbody>
    </table>
</body>
</html>