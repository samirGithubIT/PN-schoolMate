@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Education</h4>
        </div>

      	<form class="form-horizontal form-label-left" action="{{route('hrm.employee.education-update', $education->id)}}" method="post">
      	<input type="hidden" name="_token" value="{{ csrf_token() }}">

        <input type="hidden" name="id" value="{{$education->id}}">

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Exam / Degree Title</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="degree" value="{{$education->degree}}" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Group / Subject (Major)</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="group" value="{{$education->group}}" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Institute</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="institute" value="{{$education->institute}}" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Result</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="result" value="{{$education->result}}" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Passing Year</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="pass_year" value="{{$education->pass_year}}" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Order</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="number" class="form-control" name="order" value="{{$education->order}}"  required="required">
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