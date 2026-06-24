@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Add New Leave</h4>
        </div>

      	<form class="form-horizontal form-label-left" action="{{route('hrm.leave.store')}}" method="post">
      	<input type="hidden" name="_token" value="{{ csrf_token() }}">

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Select Employee</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <select class="form-control" name="employee_id" required="required">
              <option value="">Choose option</option>
              @foreach ($employees as $item)
                <option value="{{$item->id}}">{{$item->full_name}}</option>
              @endforeach
            </select>
          </div>
        </div>
        
        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Select Leave Type</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <select class="form-control" name="leave_type" required="required">
              <option value="">Choose option</option>
              @foreach ($leave_types as $item)
                <option value="{{$item->id}}">{{$item->name}}</option>
              @endforeach
            </select>
          </div>
        </div>


        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Start Date</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="date" class="form-control" name="start_date" placeholder="Start Date" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">End Date</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="date" class="form-control" name="end_date" placeholder="End Date" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Total Days</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="number" class="form-control" name="in_days" placeholder="Days for leave" required="required">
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