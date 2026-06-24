@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Employee Payroll Create</h4>
        </div>
        <table class="table" style="margin-bottom:20px">
            <tbody>
                <tr>
                    <td>Name: {{$employee->full_name}}</td>
                    <td>Designation: {{$employee->designation}}</td>
                </tr>
            </tbody>
        </table>

      	<form class="form-horizontal form-label-left" action="{{route('hrm.employee.payroll.store')}}" method="post">
      	<input type="hidden" name="_token" value="{{ csrf_token() }}">
        <input type="hidden" name="emp_id" value="{{$employee->id}}">
        <table class="table" style="width:40%; margin:0 auto">
            <tbody>
                @foreach ($payrolls as $payroll)
                    <?php
                        $check_khat=TeachersPayrollSalary::where('employee_id',$employee->id)->where('hrm_payroll_khat_id',$payroll->id)->first();
                         $house_rent=HRMHouseRent::where('emp_id',$employee->id)->first();

                    ?>
                    <input type="hidden" name="khat[]" value="{{$payroll->id}}">

                    <tr>
                        <td style="text-align:left">{{$payroll->khat_name}}</td>
                        @if($payroll->id==2 && count($house_rent)>0)
                            <td><input type="text" class="form-control" name="amount_{{$payroll->id}}" value="{{$house_rent->house_rent_percent}}"></td>
                        @else
                            <td><input type="text" class="form-control" name="amount_{{$payroll->id}}" value="{{isset($check_khat)?$check_khat->amount:0}}"></td>
                        @endif

                    </tr>
                    
                @endforeach
                <tr>
                    <td style="text-align:left" colspan="2">
                        @if(isset($check_khat))
                            <input type="checkbox" name="is_active" value="" {{$check_khat->is_active==0?'':'checked'}} > 
                        @else 
                        <input type="checkbox" name="is_active" value="" checked > 
                        @endif
                        <label for="is_active">Active</label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align:right">
                        <button type="submit" class="btn btn-primary">Create</button>
                    </td>
                </tr>
            </tbody>
            
        </table>

      </form>

	</div> <!-- end pnl -->
@stop