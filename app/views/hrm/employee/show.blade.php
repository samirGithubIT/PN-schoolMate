@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Employee Details</h4>
        </div>

        <fieldset class="scheduler-border">
        <legend class="scheduler-border">Personal Information</legend>
          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Employee Full Name</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->full_name}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Nick Name</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->nickname}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Father Name</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->father_name}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Mother Name</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->mother_name}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Date of Birth</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->dateofbirth}}</p>
            </div>
          </div>
        </fieldset>

        <fieldset class="scheduler-border">
        <legend class="scheduler-border">Educational Information</legend>

          @foreach ($educations as $item)

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Exam / Degree Title: </label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$item->degree}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Group / Subject: </label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$item->group}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Institute: </label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$item->institute}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Result: </label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$item->result}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Passing Year: </label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$item->pass_year}}</p>
            </div>
          </div>

          <label class="control-label col-md-12 col-sm-12 col-xs-12" style="margin-bottom: 20px;"></label>
          @endforeach
        </fieldset>

        <fieldset class="scheduler-border">
        <legend class="scheduler-border">Job Experiences</legend>

          @foreach ($experiences as $item)

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Exam / Degree Title: </label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$item->company_name}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Group / Subject: </label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$item->designation}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Institute: </label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$item->duration}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Result: </label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$item->responsibility}}</p>
            </div>
          </div>

          <label class="control-label col-md-12 col-sm-12 col-xs-12" style="margin-bottom: 20px;"></label>
          @endforeach
        </fieldset>

        <fieldset class="scheduler-border">
        <legend class="scheduler-border">Conact Info</legend>
          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Email</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->email}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Personal Mobile No.</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->personal_mobile}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Official Mobile No.</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->mobile_official}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Emergency Contact.</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->mobile_emergency}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Home Phone</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->home_phone}}</p>
            </div>
          </div>
        </fieldset>

        <fieldset class="scheduler-border">
        <legend class="scheduler-border">Official Info</legend>
          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Employee ID</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->employee_id}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Date of Joining</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->dateofjoining}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Department</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$department->display_name}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Designation</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$designation->display_name}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Class</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>
              @if($employee->employee_class==1){{'First Class'}}@endif
              @if($employee->employee_class==2){{'Second Class'}}@endif
              @if($employee->employee_class==3){{'Third Class'}}@endif
              </p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Salary</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>Tk. {{$employee->salary}}</p>
            </div>
          </div>
        </fieldset>

        <fieldset class="scheduler-border">
        <legend class="scheduler-border">Current Mailing Address</legend>
          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">House / Street Address</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->curr_addr_street}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Ward No.</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->curr_addr_ward}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Post Office</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->curr_addr_post}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Post Code</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->curr_addr_postcode}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Thana</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->curr_addr_thana}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">District</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->curr_addr_district}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">State</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->curr_addr_state}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Country</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->curr_addr_country}}</p>
            </div>
          </div>
        </fieldset>

        <fieldset class="scheduler-border">
        <legend class="scheduler-border">Permanent Mailing Address</legend>
          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">House / Street Address</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->perm_addr_street}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Ward No.</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->perm_addr_ward}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Post Office</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->perm_addr_post}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Post Code</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->perm_addr_postcode}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Thana</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->perm_addr_thana}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">District</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->perm_addr_district}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">State</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->perm_addr_state}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Country</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->perm_addr_country}}</p>
            </div>
          </div>
        </fieldset>

        <fieldset class="scheduler-border">
        <legend class="scheduler-border">National Documents</legend>
          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">NID No.</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->nid}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Birth Registration No.</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->birthid}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Driving License No.</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->drivinglicense}}</p>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">TIN</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <p>{{$employee->incometax}}</p>
            </div>
          </div>
        </fieldset>

	</div> <!-- end pnl -->
@stop