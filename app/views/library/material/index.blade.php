@extends('library.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('library.material.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Material</a>
			<a href="{{ URL::route('library.material.upload') }}" class='btn btn-primary'><i class='fa fa-upload'></i> Upload Material From CSV</a>			
		</p>

		<div class='search-filter'>
			{{ Form::open(['route' => 'library.material.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}

				{{ Form::select('physical_form', $physical_form_lists, NULL, ['class' => 'form-control m-left-0']) }}

				{{ Form::text('accession_no', NULL, ['class' => 'form-control', 'placeholder' => 'Enter accession no']) }}

				{{ Form::text('call_no', NULL, ['class' => 'form-control', 'placeholder' => 'Enter library call no']) }}

				{{ Form::text('title', NULL, ['class' => 'form-control', 'placeholder'	=> 'Enter book title']) }}

				{{ Form::text('author', NULL, ['class' => 'form-control', 'placeholder' => 'Enter author name']) }}

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div> <!-- end serach-filter -->		

		<table class='table table-bordered'>

			<tr>
				<th>Accession No</th>
				<th>Call No</th>
				<th>ISBN</th>
				<th>Subject</th>
				<th>Physical Form</th>
				<th>Title</th>
				<th>Author</th>
				<th>Editor</th>
				<th style='width: 4%'>Catalog</th>
				<th style='width: 4%'>Edit</th>
				<th style='width: 4%'>Delete</th>
			</tr>

			@foreach($maccessions as $maccession)

				<?php

					$msubjects = Msubject::whereMaterial_id($maccession->material->id)->get();
					$subject_count = Msubject::whereMaterial_id($maccession->material->id)->count();
					$i = 1; 

				?>

				<tr class="{{ Study::updatedRow('id', $maccession->material->id) }}">
					<td><a href="{{ URL::route('library.material.show', $maccession->id) }}">{{ $maccession->accession_no }}</a></td>
					<td>{{ $maccession->material->call_no }}</td>
					<td>{{ $maccession->material->isbn }}</td>
					<td>
						@foreach($msubjects as $msubject)
							@if($i == $subject_count)
								{{ ucfirst($msubject->subject->subject_name) }}
							@else
								{{ ucfirst($msubject->subject->subject_name) . ',' }}
							@endif

							<?php $i++; ?>
						@endforeach
					</td>
					<td>{{ ucfirst($maccession->material->physical_form) }}</td>
					<td>{{ $maccession->material->title }}</td>
					<td>{{ $maccession->material->author }}</td>
					<td>{{ $maccession->material->editor }}</td>
					<td><a class='print' href=''><i class='fa fa-print'></i></a></td>
					<td><a href="{{ URL::route('library.material.edit', $maccession->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>
					<td>
						{{ Form::open(['route' => ['library.material.destroy', $maccession->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $maccession->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>

			@endforeach

		</table> <!-- end table -->

		<div>
			<nav>
				{{ $maccessions->links() }}
			</nav>
		</div>	

	</div> <!-- end pnl pnl-white -->

@stop