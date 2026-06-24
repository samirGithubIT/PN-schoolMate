@extends('inventory.layouts.default')
@section('content')
@include('inventory.store.subMenu')

	<div class='pnl pnl-white'>
		<p>
			<a href="{{ URL::route('inventory.inventory_catalog.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Store Catalog</a>
			<a href="{{ URL::route('inventory.asgn-1') }}" class='btn btn-primary'><i class='fa fa-plug'></i> Assign Level-1</a>
			<a href="{{ URL::route('inventory.asgn-2') }}" class='btn btn-primary'><i class='fa fa-plug'></i> Assign Level-2</a>
			<a href="{{ URL::route('inventory.asgn-3') }}" class='btn btn-primary'><i class='fa fa-plug'></i> Assign Level-3</a>
		</p>
		<h5 style="text-align: right;color: green;">Showing {{$logfile_all->getFrom()}} to  {{$logfile_all->getTo()}} of {{$logfile_all->getTotal()}}</h5>
		<table class='table table-bordered'>
			<tr>
				<th>ID</th>			
				<th>Name</th>
				<th>Last Log</th>					
				<th>Edit</th>				
			</tr>
			@foreach($logfile_all as $logs)
				<tr class="{{ Esm::updatedRow('id', $logs->id) }}">
					<td>{{ $logs->id }}</td>
					<td>{{ $logs->name }}</td>	
					<td>
						@if($logs->last_log==0)No
						@elseif($logs->last_log==1)Yes
					    @endif
					</td>													
					<td><a href="{{ URL::route('inventory.inventory_catalog.edit', $logs->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>					
				</tr>
			@endforeach
		</table>		

		<div>
			<nav>
				{{ $logfile_all->links() }}
			</nav>
		</div>
	</div>
@stop