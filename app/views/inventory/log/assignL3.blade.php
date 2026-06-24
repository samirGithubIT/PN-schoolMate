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

		<table class='table table-bordered'>
			<tr>
				<th>Id</th>
				<th>Store</th>			
				<th>Level 1 Catalog</th>
				<th>Level-2 Catalog</th>
				<th>Level-3 Catalog</th>
				<th>Assign</th>				
			</tr>

			@foreach($lavel2_all as $lavel2)
				
				<tr class="{{ Esm::updatedRow('id', $lavel2->id) }}">
					<td>{{$lavel2->id}}</td>
					<td>{{ $lavel2->store->name }}</td>
					<td>{{ $lavel2->catelog1->name }}</td>
					<td>{{ $lavel2->catelog2->name }}</td>
					<?php  $catelog_list=AssignedCatelogL3::whereStore_id($lavel2->store_id)->whereLevel_1_catelog_id($lavel2->level_1_catelog_id)->whereLevel_2_catelog_id($lavel2->level_2_catelog_id)->get(); $i=1;?>
					<td style='text-align: left'>@foreach($catelog_list as $ctg)
						<span class='subject'>{{ '<i>'.$i.'</i>'.'.'.$ctg->catelog3->name}}</span>
						<?php $i++;?>
						@endforeach	
					</td>						
					<td><a href="{{ URL::route('inventory.asgn-3-store', $lavel2->id) }}" class='edt'><i class='fa fa-plug'></i></a></td>					
				</tr>
			@endforeach
		</table>		

		<div>
			<nav>{{ $lavel2_all->links() }}</nav>
		</div>
	</div>
@stop