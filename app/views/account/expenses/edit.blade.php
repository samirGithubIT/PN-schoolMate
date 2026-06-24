@extends('account.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Account Category</h4>
        </div>
	    
	     {{ Form::model($category, ['route' => ['account.account_category.update',$category->id], 'method' => 'put']) }}

			@include('account.category.particles.form-edit') 	    	

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

	    {{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}	

			
@stop
