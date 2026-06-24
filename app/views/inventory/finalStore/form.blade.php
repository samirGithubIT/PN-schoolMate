
<div class="panel panel-default">
    <div class="panel-body">
        <h4 class="panel-title" style="margin-bottom: 20px;">Final Store</h4>
        <div class="col-md-12 changable">
            <table class='table table-bordered th_new_bg'>
                <div class="row">
                    <tr>
                        <th>SI ID</th>
                        <th>Date</th>                     
                    </tr>
                </div>
                <div class="row">
                        {{ Form::hidden('master_id', $qc_master->id) }}
                        {{ Form::hidden('qc_no', $qc_master->id,array('id' => 'qc_no')) }}
                    <tr>                       
                        <td>SI-{{ $qc_master->req_id}}</td>
                        <td>{{ $qc_master->req_date}}</td>                       
                    </tr>
                </div>        
            </table>                               
        </div>
    </div>
</div>

<div class="panel panel-info scroll">
    <div class="panel-body">
        <h4 class="panel-title" style="margin-bottom: 20px;">Main Table</h4>
         <div class="col-md-12 changable">
          <table class='table table-bordered'>
            <div class="row">
                <tr>
                    <th>Si</th>
                    <th>Category</th>  
                    <th>Item</th>                   
                    <th>Quantity</th>
                    <th>Unit</th>
                    <th>Input Serial</th>
                    <th>Assign Store</th>
                    <th></th>                                
                </tr>              
            </div>
            <?php  $i=1; ?>
            @foreach($qc_table as $tbl)
            <div class="row"> 
              <?php 
              $check=SerialStoreDraft::whereItem_id($tbl->item_id)->whereReq_master_id( $qc_master->id)->get();
              $qtn=0;
              foreach ($check as  $value):
                $qtn+=$value->quantity;
              endforeach;
              ?>

                <tr>
                    {{ Form::hidden('quantity[]', $tbl->quantity,array('id' => 'qc_'.$i)) }}
                   <td>{{$i}}</td>
                   <td>{{ $tbl->item->category->name}}</td> 
                   <td>{{ $tbl->item->name }}</td>                    
                   <td>{{ $tbl->quantity }}</td>
                   <td>{{ $tbl->item->unit->name }}</td>
                    <td>
                       @if($tbl->item->have_serial==1)
                        <a  style="cursor: pointer;" class='serial' row="{{$i}}" id="{{$tbl->item->id}}"><i class='fa fa-life-ring'></i></a>
                       @else
                       -
                       @endif
                   </td> 
                   <td>
                       <a  style="cursor: pointer;" class='storeSel' row="{{$i}}" id="{{$tbl->item->id}}"><i class='fa fa-asterisk'></i></a>
                   </td>
                   @if( $qtn==$tbl->quantity)
                    <td class="tik_mark" id="tik_mark_check_{{$i}}">
                        <i class="fa fa-check-square-o" aria-hidden="true"></i>
                      </td>
                   @else
                     <td class="tik_mark_ch" id="tik_mark_check_{{$i}}">
                        <i class="fa fa-check-square-o" aria-hidden="true"></i>
                     </td>  
                   @endif           

                </tr>
                
            </div> 
            <?php $i++;?>
            @endforeach  
            </table>        
        </div>
    </div>
</div>



<div class="row">    
<div class="col-md-12">
  <div class="form-group text-right">
    {{ Form::submit('Submit', ['class' => 'btn btn-primary', 'id' =>'assign' ]) }}
  </div>
</div>
</div>
