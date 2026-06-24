<?php 
  $item=Item::find($item_id);
  if($item->have_serial==0):
    $store=array();
    $store_qty_arr=array();
    $dist_store_id = InvStorerDtl::select('store_id')->distinct()->whereItem_id($item_id)->get();
    foreach ($dist_store_id as  $create) :
                $store[$create->store_id]=0;
    endforeach;

    foreach ($dist_store_id as $value) :
      $store_dtl=InvStorerDtl::whereItem_id($item_id)->whereStore_id($value->store_id)->get();
      $qty=0;
      foreach ($store_dtl as $dtls) :
        $qty+=$dtls->qty_in-$dtls->qty_out;
      endforeach;
       $str_in=StoreSrDraft::whereItem_id($item_id)->whereStore_id($value->store_id)->whereIssue_master_id($issue_mst_id)->get();
       $str_count=StoreSrDraft::whereItem_id($item_id)->whereStore_id($value->store_id)->whereIssue_master_id($issue_mst_id)->count();
      if($str_count!=0)
      $store_qty_arr[$value->store_id]=$str_in[0]->quantity;
      $store[$value->store_id]+=$qty;
    endforeach;
  else:
   
    $item_dtl = InvStorerDtl::whereItem_id($item_id)->whereQty_out(0)->get(); 
   
  endif; 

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
      </div>
   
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
          {{ Form::hidden('no_store', count($store),array('id' => 'no_store')) }}
          {{ Form::hidden('avail_qty', $avail_qty,array('id' => 'avail_qty')) }}
          {{ Form::hidden('approve_qty', $approve_qty,array('id' => 'approve_qty')) }}
          {{ Form::hidden('item_id', $item_id,array('id' => 'item_id')) }}
          {{ Form::hidden('issue_mst_id', $issue_mst_id,array('id' => 'issue_mst_id')) }}
          {{ Form::hidden('row', $row,array('id' => 'row')) }}

          
          @foreach($store as $key=> $st) 
          <tr>
          <?php $str=Store::find($key);?>

          {{ Form::hidden('avl_in_st[]', $st,array('id' => "avl_in_st_".$i)) }}
          {{ Form::hidden('st_id[]', $key,array('id' => "st_id_".$i)) }}

            <td>{{$str->name}}</td> 
            <td>{{$st}}</td>
          
          @if($str_count!=0)
            <td>{{ Form::text('str_ch_qty[]',$store_qty_arr[$key] , ['class' => 'form-control','row'=>$i,  'id' => 'str_ch_qty_'.$i]) }}</td>
            @else
            <td>{{ Form::text('str_ch_qty[]', 0, ['class' => 'form-control','row'=>$i,  'id' => 'str_ch_qty_'.$i]) }}</td> 
            @endif
          
          </tr>
          <?php $i++;?>  
          @endforeach  
          <tr>
          <td colspan="3">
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
      <td>{{$item_name->name}}</td>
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
      <td>{{$dtl->serial_no}}</td>
    </tr>
  @endforeach
  <tr>
    <td colspan="3">
      {{ Form::submit('Submit', ['class' => 'btn btn-primary' ,'id'=>'store_sr_checkbox']) }}
    </td>  
  </tbody>
</table>

@endif
