@extends('messaging.layouts.default')

@section('content')

	@include('messaging.phonebook.particles.subMenu')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('messaging.phonebook.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Contact</a>
		</p>

		<div class='search-filter'>
			{{ Form::open(['route' => 'messaging.phonebook.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}

				{{ Form::select('phonebookcategory_id', $phonebook_category_lists, $phonebookcategory_id, ['class' => 'form-control']) }}

				{{ Form::text('contact_name', $contact_name, ['class' => 'form-control', 'placeholder' => 'Enter contact name']) }}

				{{ Form::text('mobile_no', $mobile_no, ['class' => 'form-control', 'placeholder' => 'Enter mobile no']) }}

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div> <!-- end serach-filter -->			

		<table class='table table-bordered'>

			<tr>
				<th style='width: 20%'>Category</th>
				<th style='width: 30%'>Contact Name</th>
				<th>Mobile</th>
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($phonebooks as $phonebook)

				<tr class="{{ Esm::updatedRow('id', $phonebook->id) }}">
					<td class='align-l'>{{ $phonebook->phonebookcategory->name }}</td>
					<td class='align-l'>{{ $phonebook->contact_name }}</td>	
					<td class='align-l'>{{ $phonebook->mobile_no }}</td>
					<td><a href="{{ URL::route('messaging.phonebook.edit', $phonebook->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['messaging.phonebook.destroy', $phonebook->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $phonebook->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>	

			@endforeach

		</table>

		<div>
			<nav>
				{{ $phonebooks->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop