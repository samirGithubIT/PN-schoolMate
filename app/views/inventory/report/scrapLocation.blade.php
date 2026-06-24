<table class='table table-bordered'>
  <thead>
    <?php  $item_dtl=Item::find($id);?>
    @if($item_dtl->have_serial==0)
      <tr>  
        <th>Store Name</th>                  
        <th>Location</th>               
        <th>Quantity</th>
      </tr>
    @else
      <tr>  
      <th>Store Name</th>                  
      <th>Location</th> 
      <th>Serial No</th>               
      <th>Quantity</th>
    </tr>
    @endif
  </thead>
  <tbody>
  
    @if($item_dtl->have_serial==0)
      <?php $i=1; $total=0;?>
      @foreach($details as $dtl)
      @if($dtl->qty_in-$dtl->qty_out==0)
          <?php $i++;continue; ?>
        @endif
      <tr>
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
        <td>{{$dtl->qty_in-$dtl->qty_out}}</td>
        <?php $total+=$dtl->qty_in-$dtl->qty_out;?>
      </tr>  
      @if($i==count($details))
        <tr>
          <td colspan="2">Total</td>
          <td>{{$total}}</td>
        </tr>
      @endif
      <?php $i++; ?>
      @endforeach
      @else
      <?php $i=1; $total=0;?>
      @foreach($details as $dtl)
        @if($dtl->qty_in-$dtl->qty_out==0)
          <?php $i++;continue; ?>
        @endif

      <tr>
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
        <td>{{$dtl->qty_in-$dtl->qty_out}}</td>
        <?php $total+=$dtl->qty_in-$dtl->qty_out;?>
      </tr> 
      @if($i==count($details))
        <tr>
          <td colspan="3">Total</td>
          <td>{{$total}}</td>
        </tr>
      @endif
      <?php $i++; ?> 
      @endforeach
      
    @endif             
  </tbody> 
</table>