@extends('setting.layouts.default')

@section('content')

	@include('setting.subject.particles.subMenu')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th>Subject Id</th>			
				<th>Subject</th>
				<th>Short Name</th>
				<th>Parent Subject</th>				
			</tr>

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
			</tr>	

		</table>

	</div> <!-- end panel -->

@stop