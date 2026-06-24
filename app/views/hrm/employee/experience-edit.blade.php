@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Add New Experience</h4>
        </div>

      	<form class="form-horizontal form-label-left" action="{{route('hrm.employee.experience-update', $experience->id)}}" method="post">
      	<input type="hidden" name="_token" value="{{ csrf_token() }}">

        <input type="hidden" name="id" value="{{$experience->id}}">

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Company Name</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="company_name" value="{{$experience->company_name}}" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Designation</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="designation" value="{{$experience->designation}}" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Duration</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="duration" value="{{$experience->duration}}" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Responsibility</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <textarea class="form-control" name="responsibility" required="required">{{$experience->responsibility}}</textarea>
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Order</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="number" class="form-control" name="order" value="{{$experience->order}}" required="required">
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