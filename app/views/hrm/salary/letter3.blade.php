@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')
	<div class='pnl pnl-white'>
		<div class="panel-heading">
            <h4 class="panel-title">Letter-3</h4>
        </div>

      	<form class="form-horizontal form-label-left" action="{{route('hrm.employee.download.letter3')}}" method="post">
      	<input type="hidden" name="_token" value="{{ csrf_token() }}">
      	<input type="hidden" name="salary_id" value="{{$salary_gen_id}}">

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Monthly Salary No.</label>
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
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Date with Text</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="অক্টোবর/২০২০" name="date_with_text" placeholder="অক্টোবর/২০২০" required="required">
          </div>
        </div>

       <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Total Amount</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="৫,২৯,৩৮৮.০০ (পাঁচ লক্ষ উনত্রিশ হাজার তিনশত আটাশি)" name="amount" placeholder="৫,২৯,৩৮৮.০০ (পাঁচ লক্ষ উনত্রিশ হাজার তিনশত আটাশি)">
          </div>
        </div>


        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Check No.</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="৫৬৬৩২৩" name="check_no" placeholder="৫৬৬৩২৩">
          </div>
        </div>


        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">MGMCL GM Name</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="(মোঃ আবু তালেব ফরাজী)" name="gm_name" placeholder="(মোঃ আবু তালেব ফরাজী)">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">MGMCL GM Designation</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="মহাব্যবস্থাপক (ইউজিওএন্ডএম)" name="gm_designation" placeholder="মহাব্যবস্থাপক (ইউজিওএন্ডএম)">
          </div>
        </div>

       
        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">MGMCL DGM Name</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="(মোঃ আমিনুল ইসলাম মন্ডল)" name="dgm_name" placeholder="(মোঃ আমিনুল ইসলাম মন্ডল)">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">MGMCL DGM Designation</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="উপ-মহাব্যবস্থাপক (অর্থ)" name="dgm_designation" placeholder="উপ-মহাব্যবস্থাপক (অর্থ)">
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