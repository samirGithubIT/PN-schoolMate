@extends('account.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

        
        <!-- Split button -->
        <div class="btn-group">
            <a href="{{ URL::route('account.report.audit.form') }}" class="btn btn-primary" style="margin: 2px">Audit Report</a>    
            <a href="{{ URL::route('account.report.sector.expense.form') }}" class="btn btn-primary" style="margin: 2px">Sector based Expense report</a>    
            <a href="{{ URL::route('account.report.sector.income.form') }}" class="btn btn-primary" style="margin: 2px">Sector based Income report</a>    
            <a href="{{ URL::route('account.report.month.expense.form') }}" class="btn btn-primary" style="margin: 2px">Monthly expenditure statement</a>    
            <a href="{{ URL::route('account.report.month.income.form') }}" class="btn btn-primary" style="margin: 2px">Monthly income statement</a>    
            <a href="{{ URL::route('account.report.category.form') }}" class="btn btn-primary" style="margin: 2px">Category Based Report</a>    
            <a href="{{ URL::route('account.report.salary.form') }}" class="btn btn-primary" style="margin: 2px">Salary Report</a>    
            <a href="{{ URL::route('account.report.monthlyFee.form') }}" class="btn btn-primary" style="margin: 2px">Monthly Fee Report</a>    
        </div>


	</div> <!-- end pnl -->

	    {{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{-- {{ HTML::script('js/bootstrap-datepicker.min.js') }} --}}
		{{ HTML::script('js/app.js') }}	

		
@stop
