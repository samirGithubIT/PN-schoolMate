@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Add New Employee</h4>
        </div>

      	<form class="form-horizontal form-label-left" action="{{route('hrm.employee.store')}}" method="post">
      	<input type="hidden" name="_token" value="{{ csrf_token() }}">

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Employee Full Name</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="full_name" placeholder="Enter Full Name" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Select Department</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <select class="form-control" name="department" required="required">
              <option value="">Choose option</option>
              @foreach ($departments as $item)
              	<option value="{{$item->id}}">{{$item->display_name}}</option>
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
            	<option value="{{$item->id}}">{{$item->display_name}}</option>
            @endforeach
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Employee ID</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="employee_id" placeholder="Enter Employee ID">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Email</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="email" placeholder="Enter Email">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Mobile No.</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="personal_mobile" placeholder="Enter Mobile">
          </div>
        </div>

        <div class="form-group">
          <div class="col-md-10 col-sm-10 col-xs-12 col-md-offset-2">
            <button type="submit" class="btn btn-primary">Create</button>
          </div>
        </div>

      </form>

	</div> <!-- end pnl -->
@stop