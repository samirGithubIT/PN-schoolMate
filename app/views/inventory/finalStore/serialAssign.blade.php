<table class='table table-bordered'>
  <thead>
    <tr>                  
      <th>Si No</th>
      <th>Serial NO</th>             
    </tr>
  </thead>
  <tbody>
    <tr>
      <td colspan="2">{{$item->name}}</td>
      <?php  $serial_no_list=AssignedSerialDraft::whereItem_id($item->id)->whereReq_master_id($qc_no)->get();?>
    </tr>
    @for ($i = 1; $i <= $qc_quantity; $i++)             
    <tr>
       {{ Form::hidden('qc_qty', $qc_quantity , array('id' => 'qc_qty')) }}
       {{ Form::hidden('item_id', $item->id , array('id' => 'item_ids')) }}
       {{ Form::hidden('qc_no', $qc_no, array('id' => 'qc_no')) }}
       
      <td>{{$i}}</td>
      <td>
        @if(count($serial_no_list)!=0)
          {{ Form::text('serial[]', $serial_no_list[$i-1]->serial_no, ['class' => 'form-control' ,'id'=>'serial_assign_'.$i]) }} 

        @else
          {{ Form::text('serial[]', Null, ['class' => 'form-control' ,'id'=>'serial_assign_'.$i]) }} 
        @endif
      </td>                   
    </tr>
    @endfor
    <tr>
      <td colspan="2">
        {{ Form::submit('Submit', ['class' => 'btn btn-primary' ,'id'=>'assign']) }}
      </td>
    </tr>                 
  </tbody> 
</table>