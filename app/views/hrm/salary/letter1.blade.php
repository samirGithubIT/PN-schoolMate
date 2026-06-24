@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')
	<div class='pnl pnl-white'>
		<div class="panel-heading">
            <h4 class="panel-title">Letter-1</h4>
        </div>

      	<form class="form-horizontal form-label-left" action="{{route('hrm.employee.download.letter1')}}" method="post">
      	<input type="hidden" name="_token" value="{{ csrf_token() }}">
      	<input type="hidden" name="salary_id" value="{{$salary_gen_id}}">

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Date</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="অক্টোবর/২০২০" name="date" placeholder="অক্টোবর/২০২০" required="required">
          </div>
        </div>

        

        

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Number of Teacher</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="১৫" name="teacher" placeholder="১৫">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Number of Employee</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="১" name="employee" placeholder="১">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Tax with text</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="৭৫০.০০ (সাতশত পঞ্চাশ)" name="tax_text" placeholder="৭৫০.০০ (সাতশত পঞ্চাশ)">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Total Tax</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="৭৫০.০০" name="tax" placeholder="৭৫০.০০">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Total Employee</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="১৭" name="total_employee" placeholder="১৭">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Total Salary</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="৫,১০,২৭৭.০০" name="salary" placeholder="৫,১০,২৭৭.০০">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Total Deposit</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="৫,০৯,৪৭৭.০০" name="deposit" placeholder="৫,০৯,৪৭৭.০০">
          </div>
        </div>
        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">in words</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="পাঁচ লক্ষ নয় হাজার চারশত সাতাত্তর টাকা মাত্র" name="in_word" placeholder="পাঁচ লক্ষ নয় হাজার চারশত সাতাত্তর টাকা মাত্র">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Deputy General Manager of MGMCL</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="উপ-মহাব্যবস্থাপক (অর্থ)" name="deputy_manager" placeholder="উপ-মহাব্যবস্থাপক (অর্থ)">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">General Manager of MGMCL</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="মহাব্যবস্থাপক (ইউজিওএন্ডএম)" name="manager" placeholder="মহাব্যবস্থাপক (ইউজিওএন্ডএম)">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Special instructions</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <textarea type="text" class="form-control" value="" name="instructions" placeholder=""></textarea>
          </div>
        </div>

        

        <div class="form-group">
          <div class="col-md-10 col-sm-10 col-xs-12 col-md-offset-2">
            <button type="submit" class="btn btn-primary">Download</button>
          </div>
        </div>

      </form>

	</div> <!-- end pnl -->
@stop