<?php 
  $item=Item::find($item_id);   
  $item_dtl = InvStorerDtl::whereItem_id($item_id)->whereQty_out(0)->get(); 
  $item_dtl2 = InvStorerDtl::whereItem_id($item_id)->get();
?>
@if($item->have_serial==0)
  <table class='table table-bordered th_new_bg '>
    <thead>
      <tr>                  
        <th>Item Name</th>          
        <th>Available Quantity</th>
        <th>Approve Quantity</th>              
      </tr>
    </thead>
    <tbody> 
    <tr>
    <?php $item_name=Item::find($item_id);?>
      <td>{{$item_name->name}}</td>
      <td>{{$avail_qty}}</td>
      <td>{{$approve_qty}}</td>
    </tr>
    </tbody>
  </table>      
   
  <table class='table table-bordered'>
    <thead>
      <tr>                  
        <th>Store</th>
        <th>Location</th>  
        <th>Store Available</th>
        <th>Quantity</th>
      </tr>
    </thead>
    <tbody> 
    <?php $i=1;?> 
    {{ Form::hidden('no_store', count($item_dtl2),array('id' => 'no_store')) }}
    {{ Form::hidden('avail_qty', $avail_qty,array('id' => 'avail_qty')) }}
    {{ Form::hidden('approve_qty', $approve_qty,array('id' => 'approve_qty')) }}
    {{ Form::hidden('item_id', $item_id,array('id' => 'item_id')) }}
    {{ Form::hidden('issue_mst_id', $issue_mst_id,array('id' => 'issue_mst_id')) }}
    {{ Form::hidden('row', $row,array('id' => 'row')) }}          
    @foreach($item_dtl2 as $st) 
    <tr>
    <?php $str=Store::find($st->store_id);?>

    {{ Form::hidden('avl_in_st[]', $st->qty_in-$st->qty_out,array('id' => "avl_in_st_".$i)) }}
    {{ Form::hidden('st_id[]', $st->id,array('id' => "st_id_".$i)) }}

      <td>{{$str->name}}</td>
      @if($st->level_1==0)
      <td>-</td>
      @elseif($st->level_2==0)
      <td>{{$st->catlog1->name}}</td>
      @elseif($st->level_3==0)
      <td>{{$st->catlog1->name}}-{{$st->catlog2->name}}</td>
      @elseif($st->level_3!=0)
      <td>{{$st->catlog1->name}}-{{$st->catlog2->name}}-{{$st->catlog3->name}}</td>
      @endif 
      <td>{{$st->qty_in-$st->qty_out}}</td>
      <?php  
        $ch_ck=StoreSrDraft::whereInv_store_id($st->id)->whereIssue_master_id($issue_mst_id)->get();
        $ch_cnt=StoreSrDraft::whereInv_store_id($st->id)->whereIssue_master_id($issue_mst_id)->count();
      ?>
      @if($ch_cnt!=0)
      <td>{{ Form::text('str_ch_qty[]',$ch_ck[0]->quantity , ['class' => 'form-control','row'=>$i,  'id' => 'str_ch_qty_'.$i]) }}</td>
      @else
      <td>{{ Form::text('str_ch_qty[]', 0, ['class' => 'form-control','row'=>$i,  'id' => 'str_ch_qty_'.$i]) }}</td> 
      @endif
    
    </tr>
    <?php $i++;?>  
    @endforeach  
    <tr>
    <td colspan="4">
      {{ Form::submit('Submit', ['class' => 'btn btn-primary' ,'id'=>'store_sr_ass']) }}
    </td>
    </tr>        
    </tbody> 
  </table>

@else
<table class='table table-bordered th_new_bg '>
  <thead>
    <tr>                  
      <th>Item Name</th>          
      <th>Available Quantity</th>
      <th>Approve Quantity</th>              
    </tr>
  </thead>
  <tbody> 
    <tr>
      <?php $item_name=Item::find($item_id);?>
      <td>{{$item_name->code}}</td>
      <td>{{$avail_qty}}</td>
      <td>{{$approve_qty}}</td>
    </tr>
  </tbody>
</table>
<table class='table table-bordered'>
  <thead>
    <tr>
      <th>Check</th>                  
      <th>Store</th> 
      <th>Location</th>         
      <th>Serial No</th>
                  
    </tr>
  </thead>
  <tbody> 
          {{ Form::hidden('avail_qty', $avail_qty,array('id' => 'avail_qty')) }}
          {{ Form::hidden('approve_qty', $approve_qty,array('id' => 'approve_qty')) }}
          {{ Form::hidden('item_id', $item_id,array('id' => 'item_id')) }}
          {{ Form::hidden('issue_mst_id', $issue_mst_id,array('id' => 'issue_mst_id')) }}
          {{ Form::hidden('row', $row,array('id' => 'row')) }}
  @foreach($item_dtl as $dtl)
  <?php  $check_count=StoreSrDraft::whereItem_id($item_id)->whereIssue_master_id($issue_mst_id)->whereSerial_no($dtl->serial_no)->count();?>
    <tr>
    @if($check_count==1) 
      <td>{{ Form::checkbox('select[]', $dtl->serial_no,true) }}</td> 
    @else  
      <td>{{ Form::checkbox('select[]', $dtl->serial_no) }}</td>
    @endif  
      <td>{{$dtl->store->name}}</td>
       @if($dtl->level_1==0)
      <td>-</td>
      @elseif($dtl->level_2==0)
      <td>{{$dtl->catlog1->name}}</td>
      @elseif($dtl->level_3==0)
      <td>{{$dtl->catlog1->name}}-{{$dtl->catlog2->name}}</td>
      @elseif($dtl->level_3!=0)
      <td>{{$dtl->catlog1->name}}-{{$dtl->catlog2->name}}-{{$dtl->catlog3->name}}</td>
      @endif 
      <td>{{$dtl->serial_no}}</td>
    </tr>
  @endforeach
  <tr>
    <td colspan="4">
      {{ Form::submit('Submit', ['class' => 'btn btn-primary' ,'id'=>'store_sr_checkbox']) }}
    </td>  
  </tbody>
</table>

@endif
