@extends('messaging.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Edit Category</h4>
        </div>

	    {{ Form::model($phonebook_category, ['route' => ['messaging.phonebook_category.update', $phonebook_category->id], 'method' => 'put']) }}

	    	@include('messaging.phonebook_category.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop