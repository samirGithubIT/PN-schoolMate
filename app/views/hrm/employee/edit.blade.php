@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Employee</h4>
        </div>

        <p>
          <a href="{{ URL::route('hrm.employee.education-create', $employee->id) }}" class="btn btn-primary"><i class="fa fa-plus"></i> Education</a>  

          <a href="{{ URL::route('hrm.employee.experience-create', $employee->id) }}" class="btn btn-primary"><i class="fa fa-plus"></i> Job Experience</a>     
        </p> 

      	<form class="form-horizontal form-label-left" action="{{route('hrm.employee.update', $employee->id)}}" method="post">
      	<input type="hidden" name="_token" value="{{ csrf_token() }}">

        <input type="hidden" name="id" value="{{ $employee->id }}">

        <fieldset class="scheduler-border">
        <legend class="scheduler-border">Personal Information</legend>
          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Employee Full Name</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="full_name" value="{{$employee->full_name}}" required="required">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Nick Name</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="nickname" value="{{$employee->nickname}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Father Name</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="father_name" value="{{$employee->father_name}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Mother Name</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="mother_name" value="{{$employee->mother_name}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Date of Birth</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="date" class="form-control" name="dateofbirth" value="{{$employee->dateofbirth}}">
            </div>
          </div>
        </fieldset>

        <fieldset class="scheduler-border">
        <legend class="scheduler-border">Contact Info</legend>
          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Email</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="email" value="{{$employee->email}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Mobile No. (Personal)</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="personal_mobile" value="{{$employee->personal_mobile}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Mobile No. (Official)</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="mobile_official" value="{{$employee->mobile_official}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Mobile No. (Emergency)</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="mobile_emergency" value="{{$employee->mobile_emergency}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Home Phone</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="home_phone" value="{{$employee->home_phone}}">
            </div>
          </div>
        </fieldset>

        <fieldset class="scheduler-border">
        <legend class="scheduler-border">Official Info</legend>
          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Employee ID</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="employee_id" value="{{$employee->employee_id}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Date of Joining</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="date" class="form-control" name="dateofjoining" value="{{$employee->dateofjoining}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Select Department</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <select class="form-control" name="department" required="required">
                <option value="">Choose option</option>
                @foreach ($departments as $item)
                  <option <?php if($item->id == $employee->department) {echo 'selected="selected"';} ?> value="{{$item->id}}">{{$item->display_name}}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Select Designation</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <select class="form-control" name="designation" required="required">
              <option>Choose option</option>
              @foreach ($designations as $item)
                <option <?php if($item->id == $employee->designation) {echo 'selected="selected"';} ?> value="{{$item->id}}">{{$item->display_name}}</option>
              @endforeach
              </select>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Select Class</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <select class="form-control" name="employee_class">
              <option value="">Choose option</option>
              <option <?php if($employee->employee_class == 1) {echo 'selected="selected"';} ?> value="1">First Class</option>
              <option <?php if($employee->employee_class == 2) {echo 'selected="selected"';} ?> value="2">Second Class</option>
              <option <?php if($employee->employee_class == 3) {echo 'selected="selected"';} ?> value="3">Third Class</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Salary</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="number" class="form-control" name="salary" value="{{$employee->salary}}">
            </div>
          </div>
        </fieldset>

        <fieldset class="scheduler-border">
        <legend class="scheduler-border">Current Mailing Address</legend>
          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">House / Street Address</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="curr_addr_street" value="{{$employee->curr_addr_street}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Ward No.</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="curr_addr_ward" value="{{$employee->curr_addr_ward}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Post Office</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="curr_addr_post" value="{{$employee->curr_addr_post}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Post Code</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="curr_addr_postcode" value="{{$employee->curr_addr_postcode}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Thana (P.S.)</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="curr_addr_thana" value="{{$employee->curr_addr_thana}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">District</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="curr_addr_district" value="{{$employee->curr_addr_district}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">State</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="curr_addr_state" value="{{$employee->curr_addr_state}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Country</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="curr_addr_country" value="{{$employee->curr_addr_country}}">
            </div>
          </div>
        </fieldset>

        <fieldset class="scheduler-border">
        <legend class="scheduler-border">Permanent Mailing Address</legend>
          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">House / Street Address</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="perm_addr_street" value="{{$employee->perm_addr_street}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Ward No.</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="perm_addr_ward" value="{{$employee->perm_addr_ward}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Post Office</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="perm_addr_post" value="{{$employee->perm_addr_post}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Post Code</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="perm_addr_postcode" value="{{$employee->perm_addr_postcode}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Thana (P.S.)</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="perm_addr_thana" value="{{$employee->perm_addr_thana}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">District</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="perm_addr_district" value="{{$employee->perm_addr_district}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">State</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="perm_addr_state" value="{{$employee->perm_addr_state}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Country</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="perm_addr_country" value="{{$employee->perm_addr_country}}">
            </div>
          </div>
        </fieldset>

        <fieldset class="scheduler-border">
        <legend class="scheduler-border">National Documents</legend>
          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">NID No.</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="nid" value="{{$employee->nid}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Birth Registration No.</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="birthid" value="{{$employee->birthid}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Driving License No.</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="drivinglicense" value="{{$employee->drivinglicense}}">
            </div>
          </div>

          <div class="form-group">
            <label class="control-label col-md-2 col-sm-2 col-xs-12">Driving License No.</label>
            <div class="col-md-10 col-sm-10 col-xs-12">
              <input type="text" class="form-control" name="incometax" value="{{$employee->incometax}}">
            </div>
          </div>
        </fieldset>

        <div class="form-group">
          <div class="col-md-10 col-sm-10 col-xs-12 col-md-offset-2">
            <button type="submit" class="btn btn-primary">Update</button>
          </div>
        </div>

      </form>

	</div> <!-- end pnl -->
@stop