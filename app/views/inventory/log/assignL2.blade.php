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
				<th>Store</th>			
				<th>Level 1 Catalog</th>
				<th >Level-2 Catalog</th>
				<th>Assign</th>				
			</tr>

			@foreach($lavel1_all as $lavel1)
				<?php if($lavel1->catelog->last_log==1):
						continue;
					 endif	;
				 ?>
				<tr class="{{ Esm::updatedRow('id', $lavel1->id) }}">
					<td>{{ $lavel1->store->name }}</td>
					<td>{{ $lavel1->catelog->name }}</td>
					<?php  $catelog_list=AssignedCatelogL2::whereStore_id($lavel1->store_id)->whereLevel_1_catelog_id($lavel1->catelog_id)->get(); $i=1;?>
					<td style='text-align: left'>@foreach($catelog_list as $ctg)
						<span class='subject'>{{ '<i>'.$i.'</i>'.'.'.$ctg->catelog2->name}}</span>
						<?php $i++;?>
						@endforeach	
					</td>						
					<td><a href="{{ URL::route('inventory.asgn-2-store', $lavel1->id) }}" class='edt'><i class='fa fa-plug'></i></a></td>					
				</tr>
			@endforeach
		</table>		

		<div>
			<nav>{{ $lavel1_all->links() }}</nav>
		</div>
	</div>
@stop