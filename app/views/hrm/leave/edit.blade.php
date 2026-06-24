@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Leave</h4>
        </div>

      	<form class="form-horizontal form-label-left" action="{{route('hrm.leave.update', $leave->id)}}" method="post">
      	<input type="hidden" name="_token" value="{{ csrf_token() }}">

        <input type="hidden" name="id" value="{{$leave->id}}">

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Select Employee</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <select class="form-control" name="employee_id" required="required">
              <option value="">Choose option</option>
              @foreach ($employees as $item)
                <option value="{{$item->id}}" <?php if($item->id == $leave->employee_id) {echo 'selected="selected"';} ?> >{{$item->full_name}}</option>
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
                <option value="{{$item->id}}" <?php if($item->id == $leave->leave_type) {echo 'selected="selected"';} ?>>{{$item->name}}</option>
              @endforeach
            </select>
          </div>
        </div>


        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Start Date</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="date" class="form-control" name="start_date" value="{{$leave->start_date}}" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">End Date</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="date" class="form-control" name="end_date" value="{{$leave->end_date}}" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Total Days</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="number" class="form-control" name="in_days" value="{{$leave->in_days}}" required="required">
          </div>
        </div>

        <div class="form-group">
          <div class="col-md-10 col-sm-10 col-xs-12 col-md-offset-2">
            <button type="submit" class="btn btn-primary">Update</button>
          </div>
        </div>

      </form>

	</div> <!-- end pnl -->
@stop