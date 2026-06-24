@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Add New Experience</h4>
        </div>

      	<form class="form-horizontal form-label-left" action="{{route('hrm.employee.experience-store')}}" method="post">
      	<input type="hidden" name="_token" value="{{ csrf_token() }}">

        <input type="hidden" name="employee_id" value="{{$id}}">

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Company Name</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="company_name" placeholder="Enter Company Name" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Designation</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="designation" placeholder="Enter Designation" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Duration</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="duration" placeholder="Duration" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Responsibility</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <textarea class="form-control" name="responsibility" placeholder="Enter Responsibility" required="required"></textarea>
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Order</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="number" class="form-control" name="order" placeholder="Enter passing year" required="required">
          </div>
        </div>

        <div class="form-group">
          <div class="col-md-10 col-sm-10 col-xs-12 col-md-offset-2">
            <button type="submit" class="btn btn-primary">Create</button>
          </div>
        </div>

      </form>

	</div> <!-- end pnl -->
  
  @if(isset($experiences))
  <div class='pnl pnl-white'>

    <div class="panel-heading">
            <h4 class="panel-title">All Experiences</h4>
        </div>
        
        @foreach ($experiences as $item)
          <input type="hidden" name="employee_id" value="{{$id}}">
        
        <label class="control-label col-md-12 col-sm-12 col-xs-12" style="background-color: grey"></label>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Exam / Degree Title: </label>
          <div class="col-md-9 col-sm-9 col-xs-12">
            <p>{{$item->company_name}}</p>
          </div>
          <div class="col-md-1 col-sm-1 col-xs-12">
            
            <div style="display: inline-block;"><a href="{{ URL::route('hrm.employee.experience-edit', $item->id) }}" class="edt"><i class="fa fa-pencil"></i></a></div> 
            <div style="display: inline-block;">
            {{ Form::open(['route' => ['hrm.employee.experience-destroy', $item->id], 'method' => 'delete', 'class' => 'delete']) }}
              {{ Form::hidden('id', $item->id) }}
              <button type='submit' class='del'><i class='fa fa-trash'></i></button>
            {{ Form::close() }}
            </div>
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Group / Subject (Major): </label>
          <div class="col-md-9 col-sm-9 col-xs-12">
            <p>{{$item->designation}}</p>
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Institute: </label>
          <div class="col-md-9 col-sm-9 col-xs-12">
            <p>{{$item->duration}}</p>
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Result: </label>
          <div class="col-md-9 col-sm-9 col-xs-12">
            <p>{{$item->responsibility}}</p>
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Order: </label>
          <div class="col-md-9 col-sm-9 col-xs-12">
            <p>{{$item->order}}</p>
          </div>
        </div>

        @endforeach       
        <label class="control-label col-md-12 col-sm-12 col-xs-12" style="background-color: grey"></label>
  </div> <!-- end pnl -->
  @endif
@stop