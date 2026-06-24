<table class='table table-bordered'>
  <thead>
    <tr>                 
      <th>Si No</th>
      <th>SI No</th>
      <th>SO No</th>
      <th>To Whom</th>                  
      <th>Date</th>
      <th>Item</th>
      <th>Unit</th>
      <th>In Quantity</th>                  
      <th>Out Quantity</th>               
      <th>Total Quantity</th>          

    </tr>
  </thead>
  <tbody>
  <?php $i=1; $total=0; ?>
      @foreach($details as $value)
      <tr>
        <td>{{$i}}</td>
        @if($value->req_master_id!=0)
        <td>SI-{{$value->ReqMaster->req_id}}</td>
        @else
         <td>-</td>
        @endif
        @if($value->issue_master_id!=0)
        <td>SO-{{$value->IssueMaster->issue_id}}</td>
         <td>{{$value->IssueMaster->to_whom}}</td>
        @else
        <td>-</td>
        <td>-</td>
        @endif
        <td>{{$value->date}}</td>
        <td>{{$value->item->name}}</td>
        <td>{{$value->item->unit->name}}</td>
        @if($value->qty_in!=0)
        <td>{{$value->qty_in}}</td>
        @else
        <td>-</td>
        @endif
        @if($value->qty_out!=0)
        <td>{{$value->qty_out}}</td>
        @else
        <td>-</td>
        @endif
        @if($i==1)
        <?php $total+=$value->qty_in ?>
        <td>{{$total}}</td>
        @else
        <?php $total+=$value->qty_in-$value->qty_out?>
        <td>{{$total}}</td>
        @endif
      </tr>
      <?php $i++;?>
      @endforeach
  </tbody> 
</table>