@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')
	<div class='pnl pnl-white'>
		<div class="panel-heading">
            <h4 class="panel-title">Letter-2</h4>
        </div>

      	<form class="form-horizontal form-label-left" action="{{route('hrm.employee.download.letter2')}}" method="post">
      	<input type="hidden" name="_token" value="{{ csrf_token() }}">
      	<input type="hidden" name="salary_id" value="{{$salary_gen_id}}">

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Tax no</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="(২০২০)/৯" name="tax_no" placeholder="০১/১১/২০২০" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Date</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="০১/১১/২০২০" name="date" placeholder="০১/১১/২০২০" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Date</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="অক্টোবর/২০২০" name="date_with_text" placeholder="অক্টোবর/২০২০" required="required">
          </div>
        </div>

       

        

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Check No.</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="৫৬৬৩২৩" name="check_no" placeholder="৫৬৬৩২৩">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Total Tax</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="৭৫০.০০ (সাতশত পঞ্চাশ) টাকা মাত্র।" name="tax" placeholder="৭৫০.০০ (সাতশত পঞ্চাশ) টাকা মাত্র।">
          </div>
        </div>

       
        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">General Manager of MGMCL</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="মহাব্যবস্থাপক (ইউজিওএন্ডএম)" name="manager" placeholder="মহাব্যবস্থাপক (ইউজিওএন্ডএম)">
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