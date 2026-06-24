@extends('book.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		<div class="panel-heading">
      <h4 class="panel-title">Book Edit Form</h4>
    </div>

    {{ Form::model($book, ['route' => ['syllabus.update', $book->id], 'method' => 'put', 'files' => true]) }}

    	@include('book.book.particles.formEdit')

    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop