@extends('library.layouts.default')

@section('content')

	<div class='pnl pnl-white pnl-details'>

		<h5 class='title-type-d'>
			<a href="{{ URL::route('library.material.index', ['page' => $page]) }}" class='back'>&larr;</a>
			Library Material Details - {{ $maccession->material->title . ' / ' . $maccession->material->author }} 
			<button class='btn btn-primary btn-type-g' onclick="printContent('material-details')">Print details</button>
		</h5>	

		<?php

			$msubjects = Msubject::whereMaterial_id($maccession->material->id)->get();
			$subject_count = Msubject::whereMaterial_id($maccession->material->id)->count();
			$i=1; 

		?>

		<div id='material-details' class='row'>
			<div class='col-sm-6'>

				<table class='table table-bordered details'>

					<tr>
						<th>Field Name</th>
						<th>Field Value</th>
					</tr>

					<tr>
						<td>Physical Form</td>
						<td>{{ ucfirst($maccession->material->physical_form) }}</td>
					</tr>

					<tr>
						<td>Accession No</td>
						<td>{{ $maccession->accession_no }}</td>
					</tr>

					<tr>
						<td>Call No</td>
						<td>{{ $maccession->material->call_no }}</td>
					</tr>	

					<tr>
						<td>ISBN</td>
						<td>{{ $maccession->material->isbn }}</td>
					</tr>				

					<tr>
						<td>Entry Date</td>
						<td>{{ $maccession->created_at }}</td>
					</tr>

					<tr>
						<td>Subject</td>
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
					</tr>

					<tr>
						<td>Title</td>
						<td>{{ $maccession->material->title }}</td>
					</tr>

					<tr>
						<td>Subtitle</td>
						<td>{{ $maccession->material->subtitle }}</td>
					</tr>	

					<tr>
						<td>Author</td>
						<td>{{ $maccession->material->author }}</td>
					</tr>	

					<tr>
						<td>Editor</td>
						<td>{{ $maccession->material->editor }}</td>
					</tr>		

					<tr>
						<td>Location</td>
						<td>{{ $maccession->material->location }}</td>
					</tr>	

					<tr>
						<td>size</td>
						<td>{{ ucfirst($maccession->material->size) }}</td>
					</tr>		

					<tr>
						<td>Page</td>
						<td>{{ $maccession->material->no_of_pages }}</td>
					</tr>

				</table>	

			</div>
			
			<div class='col-sm-6'>	

				<table class='table table-bordered details'>

					<tr>
						<th>Field Name</th>
						<th>Field Value</th>
					</tr>					

					<tr>
						<td>Edition</td>
						<td>{{ $maccession->material->edition }}</td>
					</tr>

					<tr>
						<td>Edition Year</td>
						<td>{{ $maccession->material->edition_year }}</td>
					</tr>

					<tr>
						<td>Publisher</td>
						<td>{{ $maccession->material->publisher }}</td>
					</tr>	

					<tr>
						<td>Publishing Year</td>
						<td>{{ $maccession->material->publishing_year }}</td>
					</tr>				

					<tr>
						<td>Publication Place</td>
						<td>{{ $maccession->material->place_of_publication }}</td>
					</tr>

					<tr>
						<td>Clue Page</td>
						<td>{{ $maccession->material->clue_page }}</td>
					</tr>

					<tr>
						<td>Price</td>
						<td>{{ 'Tk.' . $maccession->material->price }}</td>
					</tr>

					<tr>
						<td>Source</td>
						<td>{{ ucfirst(str_replace('_', ' ',$maccession->material->source_details)) }}</td>
					</tr>	

					<tr>
						<td>Series</td>
						<td>{{ $maccession->material->series }}</td>
					</tr>	

					<tr>
						<td>Available</td>
						<td>
							@if($maccession->material->available == true)
								Yes
							@endif

							@if($maccession->material->available == false)
								No
							@endif
						</td>
					</tr>		

					<tr>
						<td>Condition</td>
						<td>
							@if($maccession->condition == 0)
								Damage
							@endif

							@if($maccession->condition == 1)
								Usable
							@endif

							@if($maccession->condition == 2)
								Repairable
							@endif														
						</td>
					</tr>	

					<tr>
						<td>
							Accession No {{ $maccession->accession_no }}<br/>
							{{ DNS1D::getBarcodeSVG($maccession->accession_no, 'C128') }}
							
						</td>
						<td>
							Library Call No {{ $maccession->material->call_no }}<br/>
							{{ DNS1D::getBarcodeSVG($maccession->material->call_no, 'C128') }}
							
						</td>
					</tr>		

				</table> <!-- end table -->

			</div>
		</div> <!-- end material-details -->

	</div> <!-- end pnl pnl-white -->

@stop