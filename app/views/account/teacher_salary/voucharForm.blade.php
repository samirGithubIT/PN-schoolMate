@extends('account.layouts.default')
@section('content')

	<div class='pnl pnl-white'>
		<div class="panel-heading">
            <h4 class="panel-title">Vouchar</h4>
        </div>

      	<form class="form-horizontal form-label-left" action="{{route('account.salary.vouchar.download')}}" method="post">
      	<input type="hidden" name="_token" value="{{csrf_token()}}">
      	<input type="hidden" name="tax1" value="{{$tax}}">

        
        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Date</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="০১/১১/২০২০" name="date" placeholder="০১/১১/২০২০" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Date with Text</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="অক্টোবর/২০২০" name="date_text" placeholder="অক্টোবর/২০২০" required="required">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Salary</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="৫,১০,২২৭.০০" name="salary" placeholder="৫,১০,২২৭.০০">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Check No.</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="৫৬৬৩২৩" name="check_no" placeholder="৫৬৬৩২৩">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Tax</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="৭৫০.০০" name="tax" placeholder="৭৫০.০০">
          </div>
        </div>

        

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Total</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="৫,০৯,৪৭৭.০০" name="total" placeholder="৫,০৯,৪৭৭.০০">
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-md-2 col-sm-2 col-xs-12">Total in words</label>
          <div class="col-md-10 col-sm-10 col-xs-12">
            <input type="text" class="form-control" value="পাঁচ লক্ষ নয় হাজার চারশত সাতাত্তর টাকা মাত্র ।" name="total_in_word" placeholder="পাঁচ লক্ষ নয় হাজার চারশত সাতাত্তর টাকা মাত্র ।">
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