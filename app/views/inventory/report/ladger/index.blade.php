@extends('report_module.layouts.default')

@section('content')
	
<a href="{{URL::route('pdf.stock_entry')}}" target="_blank" class='btn btn-info'></i>Stock Entry Ledger</a>
<a href="{{URL::route('pdf.issue_entry')}}" target="_blank" class='btn btn-info'></i>Requisition and Issue Ledger</a>
<a href="{{URL::route('pdf.qc_ladger')}}" target="_blank" class='btn btn-info'></i>QC Ledger</a>
<a href="{{URL::route('pdf.mrr_ladger')}}" target="_blank" class='btn btn-info'></i>MRR Ledger</a>

{{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}
@stop