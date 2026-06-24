@extends('messaging.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class='panel-heading'>
	    <h4 class='panel-title'>Send SMS To Teacher</h4>
	  </div>

		{{ Form::open(['route' => 'messaging.phonebook.smsstore']) }}

			<div class='form-group'>
				<div class='col-sm-12'>
					<div class='scroll-list'>
						<table id='fixed-header-table' class='table table-bordered'>
							<thead>
								<tr>
									<th><input type='checkbox' onchange='checkboxAll(this)' name='toggleCheck' id='toggle-check' checked/></th>
									<th>Category</th>
									<th>Name</th>
									<th>Mobile</th>
								</tr>
							</thead>	

							<tbody>
								@if($phonebooks != NULL)
									@foreach($phonebooks as $phonebook)
										<tr>
											<td>{{ Form::checkbox('academicinfo[]', $phonebook->id, true) }}</td>
											<td>{{ $phonebook->phonebookcategory->name }}</td>										
											<td class='align-l'>{{ $phonebook->contact_name }}</td>
											<td>{{ $phonebook->mobile_no }}</td>
										</tr>
									@endforeach
								@endif 
							</tbody>
						</table>
					</div> 
				</div>
			</div> 

			<div class='form-group'>
				{{ Form::label('smstemplate_id', 'SMS Template', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::select('smstemplate_id', $smstemplate_lists, NULL, ['class' => 'form-control', 'id' => 'smstemplate']) }}
				</div>
			</div>

			<div class='form-group'>
				{{ Form::label('message', 'Message', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::textarea('message', NULL, ['class' => 'form-control', 'id' => 'message', 'placeholder' => 'Enter your message']) }}
					{{ $errors->first('message', '<i>:message</i>') }}
				</div>
			</div>

			<div class='form-group'>
				<div class='col-sm-offset-2 col-sm-10'>
					{{ Form::submit('Send', ['class' => 'btn btn-primary']) }}
				</div>
			</div>

		{{ Form::close() }}	

	</div> <!-- end pnl -->

@stop