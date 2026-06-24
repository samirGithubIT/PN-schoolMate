@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Add New Education</h4>
        </div>

      	<form class="form-horizontal form-label-left" action="{{route('hrm.employee.education-store')}}" method="post">
      	<input type="hidden" name="_token" value="{{ csrf_token() }}">

        <input type="hidden" name="employee_id" value="{{$id}}">

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Exam / Degree Title</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="degree" placeholder="Enter Exam Title or Degree Title" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Group / Subject (Major)</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="group" placeholder="Enter group (i.e. Science, Arts, etc. or Major (i.e. Bangla, Economics, etc.)" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Institute</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="institute" placeholder="Enter School, College, University or Institute name" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Result</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="result" placeholder="Enter result" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Passing Year</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" name="pass_year" placeholder="Enter passing year" required="required">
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
  
  @if(isset($educations))
  <div class='pnl pnl-white'>

    <div class="panel-heading">
            <h4 class="panel-title">All Educations</h4>
        </div>
        
        @foreach ($educations as $item)
          <input type="hidden" name="employee_id" value="{{$id}}">
        
        <label class="control-label col-md-12 col-sm-12 col-xs-12" style="background-color: grey"></label>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Exam / Degree Title: </label>
          <div class="col-md-9 col-sm-9 col-xs-12">
            <p>{{$item->degree}}</p>
          </div>
          <div class="col-md-1 col-sm-1 col-xs-12">
            
            <div style="display: inline-block;"><a href="{{ URL::route('hrm.employee.education-edit', $item->id) }}" class="edt"><i class="fa fa-pencil"></i></a></div> 
            <div style="display: inline-block;">
            {{ Form::open(['route' => ['hrm.employee.education-destroy', $item->id], 'method' => 'delete', 'class' => 'delete']) }}
              {{ Form::hidden('id', $item->id) }}
              <button type='submit' class='del'><i class='fa fa-trash'></i></button>
            {{ Form::close() }}
            </div>
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Group / Subject (Major): </label>
          <div class="col-md-9 col-sm-9 col-xs-12">
            <p>{{$item->group}}</p>
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Institute: </label>
          <div class="col-md-9 col-sm-9 col-xs-12">
            <p>{{$item->institute}}</p>
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Result: </label>
          <div class="col-md-9 col-sm-9 col-xs-12">
            <p>{{$item->result}}</p>
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Passing Year: </label>
          <div class="col-md-9 col-sm-9 col-xs-12">
            <p>{{$item->pass_year}}</p>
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