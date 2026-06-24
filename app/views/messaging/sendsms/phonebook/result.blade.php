@extends('messaging.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class='panel-heading'>
            <h4 class='panel-title'>Send Result To Guardian</h4>
        </div>

        <div class='col-sm-offset-2 col-sm-10'>
			<div class=' search-filter custom-a'>
				{{ Form::open(['class' => 'form-inline']) }}
					@include('messaging.sendsms.guardian.particles.form-search-result-studentlist')
				{{ Form::close() }}
			</div> <!-- end serach-filter -->
		</div>		

		{{ Form::open(['route' => 'messaging.sendsms_guardian.result.store']) }}

			<div class='form-group'>
				{{ Form::label('student_list', 'Student List', ['class' => 'col-sm-2 align-r']) }}

				<div class='col-sm-10'>
					<div class=' scroll-list'>
						<table id='fixed-header-table' class='table table-bordered'>
							<thead>
								<tr>
									<th><input type='checkbox' onchange='checkboxAll(this)' name='toggleCheck' id='toggle-check' checked/></th>
									<th>Roll</th>
									<th style='width: 25%'>Name</th>
									<th style='width: 20%'>Guardian Mobile</th>
									<th style='width: 14%'>Class</th>
									<th style='width: 13%'>Department</th>
									<th style='width: 13%'>Section</th>
									<th style='width: 13%'>Total Marks</th>
									<th style='width: 13%'>GPA</th>
								</tr>
							</thead>	

							<tbody>
							@if($merits != NULL)
									@foreach($merits as $merit)
									<tr>
										<td>{{ Form::checkbox('academicinfo[]', $merit->academic_info->id.'-'.$merit->total_mark.'-'.$merit->gpa , true) }}</td>
										<td>{{  $merit->academic_info->roll }}</td>
										<td class='align-l'>{{  $merit->academic_info->student->name }}</td>
										<td class='align-l'>
											
												
										
										 {{  $merit->academic_info->student->guardian['guardian_mobile'] }}
											  
											
										</td>
										<td>{{  $merit->academic_info->classe->name }}</td>
										<td>{{  $merit->academic_info->department->name }}</td>
										<td>{{  $merit->academic_info->section->name }}</td>
										<td>{{  $merit->total_mark }}</td>
										<td>{{  $merit->gpa }}</td>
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