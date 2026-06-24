@extends('setting.layouts.default')

@section('content')

	@include('setting.subject.particles.subMenu')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('setting.subject.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Subject</a>
		</p>

		<div class='search-filter'>
			{{ Form::open(['route' => 'setting.subject.search', 'method' => 'post','class' => 'form-inline']) }}
				{{ Form::text('subject_name', $subject_name, ['class' => 'form-control','placeholder' => 'Enter subject name']) }}
				{{ Form::select('parent_subject', $parent_subject_lists, $parent_subject, ['class' => 'form-control']) }}
				{{ Form::select('optional', $subject_type_lists, $optional, ['class' => 'form-control']) }}
				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}
			{{ Form::close() }}
		</div> <!-- end search-filter -->

		<table class='table table-bordered'>

			<tr>
				<th>Subject Id</th>			
				<th>Subject</th>
				<th>Short Name</th>
				<th>Parent Subject</th>
				<th>Optional</th>
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($subjects as $subject)

				<tr class="{{ Esm::updatedRow('id', $subject->id) }}">
					<td>{{ $subject->id }}</td>
					<td style='text-align: left'>{{ $subject->name }}</td>		
					<td>{{ $subject->short_name }}</td>	
					<td>
						@if(isset($subject->papersubject->parentsubject->name))
							{{ $subject->papersubject->parentsubject->name }}
						@else
							None	
						@endif
					</td>	
					<td>
						@if($subject->optional == 1)
							Yes
						@else
							No	
						@endif
					</td>													
					<td><a href="{{ URL::route('setting.subject.edit', $subject->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['setting.subject.destroy', $subject->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $subject->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>	

			@endforeach

		</table>

		<div>
			<nav>
				{{ $subjects->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop