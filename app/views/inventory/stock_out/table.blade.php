<table class='table table-bordered'>
  <thead>
    <tr>
      @foreach($details as $value) 
      <?php $ap_qty=$value->approved_quantity;?> 
      @endforeach
      <th>Si No</th>
      <th>SI ID</th>
      <th>Category</th>                  
      <th>Item</th>
      <th>Unit</th>
      <th>Quantity</th>
    </tr>
  </thead>
  <tbody>
  <?php $i=1; ?>
      @foreach($details as $value)     
      <tr>
        <td>{{$i}}</td>
        <td>SI-{{$value->issue->issue_id}}</td>
        <td>{{$value->item->category->name}}</td>
        <td>{{$value->item->name}}</td>
        <td>{{$value->item->unit->name}}</td>
        <td>{{$value->quantity}}</td>        
      </tr>
      <?php $i++;?>
      @endforeach
  </tbody> 
</table>