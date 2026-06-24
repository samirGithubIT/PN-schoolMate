<div class='form-group'>
	{{ Form::label('name', 'Subject Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter subject name']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('short_name', 'Short Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('short_name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter subject short name']) }}
		{{ $errors->first('short_name', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('parent_subject', 'Parent Subject', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10 checkbox-group'>
		@if(isset($subject->papersubject->parentsubject->id))
			<p>
				{{ Form::radio('parent_subject', 0) }} None
			</p>

			@foreach($parent_subjects as $parent_subject)
				@if($parent_subject->id == $subject->papersubject->parentsubject->id)
					<p>
						{{ Form::radio('parent_subject', $parent_subject->id, true) . ' ' . $parent_subject->name }}
					</p>
				@else
					<p>
						{{ Form::radio('parent_subject', $parent_subject->id) . ' ' . $parent_subject->name }}
					</p>
				@endif
			@endforeach
		@else
			@if(isset($subject->id))
				<p>
					{{ Form::radio('parent_subject', 0, true) }} None
				</p>
			@else
				<p>
					{{ Form::radio('parent_subject', 0) }} None
				</p>
			@endif

			@foreach($parent_subjects as $parent_subject)
				<p>
					{{ Form::radio('parent_subject', $parent_subject->id) . ' ' . $parent_subject->name }}
				</p>
			@endforeach
		@endif
	</div>

	<div class='col-sm-offset-2 col-sm-10'>
		{{ $errors->first('parent_subject', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('optional', 'Can be taken as fourth subject?', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10 checkbox-group'>
		<p>
			{{ Form::radio('optional', 1) }} Yes
		</p>

		<p>
			{{ Form::radio('optional', 0) }} No
		</p>
	</div>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ $errors->first('optional', '<i>:message</i>') }}
	</div>
</div>

@if(isset($subject->id))
	{{ Form::hidden('id', $subject->id) }}
@endif

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div>