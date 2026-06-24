<div class='form-group'>
	{{ Form::label('accession_no', 'Accession No', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		@if(isset($maccession))
			<?php $accession_no = $maccession->accession_no; ?>
			{{ Form::text('accession_no', $accession_no, ['class' => 'form-control', 'placeholder' => 'Enter accession no', 'readonly' => true]) }}			
		@else
			{{ Form::text('accession_no', NULL, ['class' => 'form-control', 'placeholder' => 'Enter accession no']) }}			
		@endif
		{{ $errors->first('accession_no', '<i>:message</i>') }}
	</div>	
</div> <!-- end form-group -->

@if(!isset($material))
	<div class='form-group'>
		{{ Form::label('no_of_books', 'No Of Books', ['class' => 'col-sm-2 align-r']) }}

		<div class='col-sm-10'>
			{{ Form::text('no_of_books', NULL, ['class' => 'form-control', 'placeholder' => 'Enter no of books']) }}
			{{ $errors->first('no_of_books', '<i>:message</i>') }}
		</div>
	</div> <!-- end form-group -->
@endif		    	

<div class='form-group'>
	{{ Form::label('isbn', 'ISBN/ISSN', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('isbn', NULL, ['class' => 'form-control', 'placeholder' => 'Enter ISBN/ISSN']) }}
		{{ $errors->first('isbn', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('call_no', 'Call No', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('call_no', NULL, ['class' => 'form-control', 'placeholder' => 'Enter call no']) }}
		{{ $errors->first('call_no', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->		    	

<div class='form-group'>
	{{ Form::label('physical_form', 'Physical Form', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('physical_form', $physical_form_lists, NULL, ['class' => 'form-control']) }}
		{{ $errors->first('physical_form', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	    	

<div class='form-group'>
	{{ Form::label('title', 'Title', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('title', NULL, ['class' => 'form-control', 'placeholder' => 'Enter book title']) }}
		{{ $errors->first('title', '<i>:message</i>') }}
	</div>	
</div> <!-- end form-group -->	    		

<div class='form-group'>
	{{ Form::label('subtitle', 'Subtitle', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('subtitle', NULL, ['class' => 'form-control', 'placeholder' => 'Enter subtitle']) }}
		{{ $errors->first('subtitle', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	

<div class='form-group'>
	{{ Form::label('author', 'Author', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('author', NULL, ['class' => 'form-control', 'placeholder' => 'Enter author name']) }}
		{{ $errors->first('author', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	  

<div class='form-group'>
	{{ Form::label('editor', 'Editor', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('editor', NULL, ['class' => 'form-control', 'placeholder' => 'Enter editor name']) }}
		{{ $errors->first('editor', '<i>:message</i>') }}
	</div>	
</div> <!-- end form-group -->	

<div class='form-group'>
	{{ Form::label('edition', 'Edition', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('edition', NULL, ['class' => 'form-control', 'placeholder' => 'Enter edition']) }}
		{{ $errors->first('edition', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	 

<div class='form-group'>
	{{ Form::label('edition_year', 'Edition Year', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('edition_year', NULL, ['class' => 'form-control', 'placeholder' => 'Enter edition year']) }}
		{{ $errors->first('edition_year', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	  

<div class='form-group'>
	{{ Form::label('publisher', 'Publisher', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('publisher', NULL, ['class' => 'form-control', 'placeholder' => 'Enter publisher name']) }}
		{{ $errors->first('publisher', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	

<div class='form-group'>
	{{ Form::label('publishing_year', 'Publishing Year', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('publishing_year', NULL, ['class' => 'form-control', 'placeholder' => 'Enter Publishing Year']) }}
		{{ $errors->first('publishing_year', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('place_of_publication', 'Publication Place', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('place_of_publication', NULL, ['class' => 'form-control', 'placeholder' => 'Enter publication place']) }}
		{{ $errors->first('place_of_publication', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	

<div class='form-group'>
	{{ Form::label('location', 'Location', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('location', NULL, ['class' => 'form-control', 'placeholder' => 'Enter location']) }}
		{{ $errors->first('location', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->		    	

<div class='form-group'>
	{{ Form::label('price', 'Price', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('price', NULL, ['class' => 'form-control', 'placeholder' => 'Enter price']) }}
		{{ $errors->first('price', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->		    	

<div class='form-group'>
	{{ Form::label('series', 'Series', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('series', NULL, ['class' => 'form-control', 'placeholder' => 'Enter series']) }}
		{{ $errors->first('series', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->		    	    		    	  	   	    	  	    		    	

<div class='form-group'>
	{{ Form::label('size', 'Size', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('size', $size_lists, NULL, ['class' => 'form-control']) }}
		{{ $errors->first('size', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	

<div class='form-group'>
	{{ Form::label('no_of_pages', 'No Of Pages', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('no_of_pages', NULL, ['class' => 'form-control', 'placeholder' => 'Enter no of pages']) }}
		{{ $errors->first('no_of_pages', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	

<div class='form-group'>
	{{ Form::label('clue_page', 'Clue Page', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('clue_page', NULL, ['class' => 'form-control', 'placeholder' => 'Enter clue page']) }}
		{{ $errors->first('clue_page', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->		    	    	

<div class='form-group'>
	{{ Form::label('source_details', 'Source Details', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('source_details', $source_details_lists, NULL, ['class' => 'form-control']) }}
		{{ $errors->first('source_details', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	

<div class='form-group'>
	{{ Form::label('subject', 'Subject', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10 checkbox-group'>
		@foreach($subjects as $subject)
			@if(isset($material))
				<?php $subject_exist = Msubject::whereMaterial_id($material->id)->whereSubject_id($subject->id)->count(); ?>

				@if($subject_exist > 0)
					<p>
						{{ Form::checkbox($subject->id, $subject->id, true) . ' ' . $subject->subject_name }}
					</p>
				@else
					<p>
						{{ Form::checkbox($subject->id, $subject->id) . ' ' . $subject->subject_name }}
					</p>
				@endif
			@else
				<p>
					{{ Form::checkbox($subject->id, $subject->id) . ' ' . $subject->subject_name }}
				</p>
			@endif	
		@endforeach

		{{ $errors->first('subject', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

@if(isset($maccession->id))
	{{ Form::hidden('id', $maccession->id) }}
@endif

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->