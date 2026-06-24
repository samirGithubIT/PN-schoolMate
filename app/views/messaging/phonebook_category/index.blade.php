@extends('messaging.layouts.default')

@section('content')

	@include('messaging.phonebook_category.particles.subMenu')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('messaging.phonebook_category.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Category</a>
		</p>

		<table class='table table-bordered'>

			<tr>
				<th style='width: 7%'>Id</th>
				<th>Category Name</th>
				<th style='width: 15%'>No. Of Contacts</th>
				<th style='width: 7%'>Edit</th>
				<th style='width: 7%'>Delete</th>
			</tr>

			@foreach($phonebook_categories as $phonebook_category)

				<?php $contacts_count = Phonebook::wherePhonebookcategory_id($phonebook_category->id)->count(); ?>

				<tr class="{{ Esm::updatedRow('id', $phonebook_category->id) }}">
					<td>{{ $phonebook_category->id }}</td>
					<td class='align-l'>{{ $phonebook_category->name }}</td>
					<td>
						{{ Form::open(['route' => 'messaging.phonebook.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}
							{{ Form::hidden('phonebookcategory_id', $phonebook_category->id) }}
							{{ Form::hidden('contact_name', NULL) }}
							{{ Form::hidden('mobile_no', NULL) }}
							{{ Form::submit($contacts_count, ['class' => 'btn btn-type-c']) }}
						{{ Form::close() }}					
					</td>
					<td><a href="{{ URL::route('messaging.phonebook_category.edit', $phonebook_category->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['messaging.phonebook_category.destroy', $phonebook_category->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $phonebook_category->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>	

			@endforeach

		</table>

		<div>
			<nav>
				{{ $phonebook_categories->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop