  <?php  
    $serial_list=AssignedSerialDraft::whereItem_id($item_id)->whereReq_master_id($qc_no)->get();
    $serial_list_ctn=AssignedSerialDraft::whereItem_id($item_id)->whereReq_master_id($qc_no)->count(); 
    $store_list =  ['' => '--Select--']+ Store::orderBy('id')->lists('name', 'id'); 
   
    $exist_serial=SerialStoreDraft::whereItem_id($item_id)->whereReq_master_id($qc_no)->get();
    $exist_serial_ctn=SerialStoreDraft::whereItem_id($item_id)->whereReq_master_id($qc_no)->count();
    $enterd_qty=0;
      $arr_new=array();
      if($exist_serial_ctn!=0):
        $i=0;
        foreach($exist_serial as $serial):
        $srl=$serial->serial_no;
        $srl=explode(',',$srl);
          foreach ($srl as  $value) {
            $arr_new[]=$value;
          }
    
          $i++;
        endforeach;
      endif;
      if($exist_serial_ctn!=0):
         $selected_si_list=implode(",",$arr_new); 
      else:
         $selected_si_list='';
      endif;   

  ?>
  @if($serial_list_ctn!=0)
    <div class="col-md-9 scroll2">
      <div class="row" style="padding: 0px 5px;">
         <table class='table table-bordered th_new_bg'>
            <thead>
              <tr>                  
                <th>Item</th>          
                <th>Total Quantity</th>             
              </tr>
            </thead>
            <tbody> 
            <tr>
            <?php $item_name=Item::find($item_id);?>
              <td>{{$item_name->name}}</td>
              <td>{{$qc_quantity}}</td>
            </tr>
            </tbody>
          </table>
      </div>
      
      <div class="col-md-4" style="padding: 0px 5px;">
        <table class='table table-bordered'>
          <thead>
            <tr>                  
              <th>Si No</th>
              <th>Serial NO</th>             
            </tr>
          </thead>
          <tbody> 
          <?php $i=1;?>  
          @foreach( $serial_list as $serial)
            @if(count($arr_new)!=0)
              @if(in_array($i, $arr_new))               
                <tr class="selected_serial" id='si_{{$i}}'>
              @else 
              <tr id='si_{{$i}}'>
              @endif  
            @else
              <tr id="si_{{$i}}">             
            @endif 
          
              <td>{{$i}}</td>
              <td>{{$serial->serial_no}}</td>
            </tr> 
            <?php $i++;?>
          @endforeach                  
          </tbody> 
        </table>
      </div> 
      <div class="col-md-8" style="padding: 0px 5px;">
        <table class='table table-bordered'>
          <thead>
            <tr>          
              <th>Store</th> 
              <th>Location</th>
              <th>Quantity</th> 
              <th>Details</th>  
              <th>Delete</th>           
            </tr>
          
          </thead>
          <tbody id="add_row"> 
            @if($exist_serial_ctn!=0)
            <?php $i=1?>
              @foreach($exist_serial as $serial)
                <tr id="del_222">                 
                  <td>{{$serial->store->name}}</td>
                  @if($serial->level_1==0)
                  <td>-</td>
                  @elseif($serial->level_2==0)
                  <td>{{$serial->catlog1->name}}</td>
                  @elseif($serial->level_3==0)
                  <td>{{$serial->catlog1->name}}-{{$serial->catlog2->name}}</td>
                  @elseif($serial->level_3!=0)
                  <td>{{$serial->catlog1->name}}-{{$serial->catlog2->name}}-{{$serial->catlog3->name}}</td>
                  @endif
                  <td>{{$serial->quantity}}</td>
                  <td>{{$serial->serial_no}}</td>
                  @if($i==1) 
                  <td rowspan={{$exist_serial_ctn}}><a id="del_serial"  class='del2'><i class='fa fa-trash'></i></td> @endif                
                </tr>
                <?php $i++;?>
              @endforeach
            @endif
          </tbody>
        </table>
      </div>
    </div> 

    <div class="col-md-3 changable well">
          <div class="row">
              <div class="form-group">
                
                {{ Form::hidden('item_id', $item_id,array('id' => 'item_id')) }}
                {{ Form::hidden('item_total_qty', $qc_quantity,array('id' => 'item_total_qty')) }}
                {{ Form::hidden('qc', $qc_no,array('id' => 'qc')) }}
                {{ Form::hidden('sel_si_list', $selected_si_list,array('id' => 'sel_si_list')) }}
                {{ Form::hidden('row', $row,array('id' => 'row')) }} 
                {{ Form::hidden('cat_log_level',$row,array('id' => 'cat_log_level')) }}                 
                 
              </div> 
          </div>
            <div class="row">
              <div class="form-group">
                  <label class="control-label col-sm-12" for="field1">Select Store</label>
                  <div class="col-sm-12">
                  @if($qc_quantity==count($arr_new))
                    {{ Form::select('store', $store_list, NULL, ['class' => 'form-control store', 'id' => 'store','disabled'=>'true']) }}
                  @else
                    {{ Form::select('store', $store_list, NULL, ['class' => 'form-control store', 'id' => 'store']) }}
                  @endif
                  </div>          
              </div>
          </div>
          <div class="row" id="level-1-log">
              <div class="form-group">
                  <label class="control-label col-sm-12" for="field1">Lavel-1 Catalog</label>
                  <div class="col-sm-12">                 
                    {{ Form::select('level_1',$store_list, NULL, ['class' => 'form-control level_1', 'id' => 'level_1']) }}                 
                  </div>
              </div>
          </div>
          <div class="row" id="level-2-log">
              <div class="form-group" >
                  <label class="control-label col-sm-12" for="field1">Lavel-2 Catalog</label>
                  <div class="col-sm-12">            
                  {{ Form::select('level_2', $store_list, NULL, ['class' => 'form-control level_2', 'id' => 'level_2']) }}              
                  </div>
              </div>
          </div>
          <div class="row" id="level-3-log">
              <div class="form-group" >
                  <label class="control-label col-sm-12" for="field1">Lavel-3 Catalog</label>
                  <div class="col-sm-12">               
                  {{ Form::select('level_3', $store_list, NULL, ['class' => 'form-control level_3', 'id' => 'level_3']) }}        
                  </div>
              </div>
          </div>
          <div class="row">
              <div class="form-group">
                  <label class="control-label col-sm-12" for="field1">Quantity</label>
                  <div class="col-sm-12">
                  @if($qc_quantity==count($arr_new))
                    {{ Form::number('store_qty', 0, ['class' => 'form-control', 'id' => 'store_qty','min' => 0 , 'row'=>1 ,'disabled'=>'true']) }}
                  @else
                    {{ Form::number('store_qty', 0, ['class' => 'form-control', 'id' => 'store_qty','min' => 0]) }}
                  @endif
                  </div>
              </div>
          </div>

          <div class="row">
              <div class="form-group">
                  <label class="control-label col-sm-12" for="field1">Serial</label>
                  <div class="col-sm-12"> 
                  @if($qc_quantity==count($arr_new)) 
                   {{ Form::text('serial[]', NULL, ['class' => 'form-control', 'id' => 'serial_1','disabled'=>'true']) }}
                  @else 
                    {{ Form::text('serial[]', NULL, ['class' => 'form-control', 'id' => 'serial_1']) }}
                  @endif
                  </div>
              </div>
          </div>
             
          <div class="row"> 
              <div class="form-group">
                  <div class="col-sm-12">
                  @if($qc_quantity==count($arr_new)) 
                      <button type="button" class="btn btn-primary" id="assign_to_store" disabled>Assign Store</button>
                  @else 
                      <button type="button" class="btn btn-primary" id="assign_to_store" >Assign Store</button>
                  @endif
                  </div>
              </div>
          </div>
    </div>    
    @else
    <div class="col-md-9 scroll2">
      <div class="row" style="padding: 0px 5px;">
          <table class='table table-bordered th_new_bg'>
            <thead>
              <tr>                  
                <th>Item</th>          
                <th>Total Quantity</th>             
              </tr>
            </thead>
            <tbody> 
            <tr>
            <?php $item_name=Item::find($item_id);?>
              <td>{{$item_name->name}}</td>
              <td>{{$qc_quantity}}</td>
            </tr>
            </tbody>
          </table>
      </div>
    
      <div class="col-md-12" style="padding: 0px 5px;">
        <table class='table table-bordered'>
          <thead>
            <tr>          
              <th>Store</th> 
              <th>Location</th>
              <th>Quantity</th>               
              <th>Delete</th>           
            </tr>
         
          </thead>
          <tbody id="add_row2">
          @if($exist_serial_ctn!=0)
              @foreach($exist_serial as $serial)
                <tr id="del_{{$serial->id}}">
                  <td>{{$serial->store->name}}</td>
                  @if($serial->level_1==0)
                  <td>-</td>
                  @elseif($serial->level_2==0)
                  <td>{{$serial->catlog1->name}}</td>
                  @elseif($serial->level_3==0)
                  <td>{{$serial->catlog1->name}}-{{$serial->catlog2->name}}</td>
                  @elseif($serial->level_3!=0)
                  <td>{{$serial->catlog1->name}}-{{$serial->catlog2->name}}-{{$serial->catlog3->name}}</td>
                  @endif
                  <td>{{$serial->quantity}}</td>
                  <td><a  id="{{$serial->id}}" qty="{{$serial->quantity}}"  class='del'><i class='fa fa-trash'></i></td>
                   <?php $enterd_qty+=$serial->quantity ;?>                
                </tr>
              @endforeach
            @endif 
          </tbody>
        </table>
      </div>
    </div> 

    <div class="col-md-3 changable well">
          <div class="row">
              <div class="form-group">                
                  {{ Form::hidden('item_id',$item_id,array('id' => 'item_id')) }}
                  {{ Form::hidden('item_total_qty', $qc_quantity,array('id' => 'item_total_qty')) }}
                  {{ Form::hidden('qc', $qc_no,array('id' => 'qc')) }}
                  {{ Form::hidden('enterd_qty', $enterd_qty,array('id' => 'enterd_qty')) }}
                  {{ Form::hidden('row', $row,array('id' => 'row')) }} 
                  {{ Form::hidden('cat_log_level',$row,array('id' => 'cat_log_level')) }}             
              </div> 
          </div>
          <div class="row">
              <div class="form-group">
                  <label class="control-label col-sm-12" for="field1">Select Store</label>
                  <div class="col-sm-12">
                  @if($qc_quantity==$enterd_qty)
                    {{ Form::select('store', $store_list, NULL, ['class' => 'form-control store', 'id' => 'store','disabled'=>'true']) }}
                  @else
                    {{ Form::select('store', $store_list, NULL, ['class' => 'form-control store', 'id' => 'store']) }}
                  @endif
                  </div>          
              </div>
          </div>
          <div class="row" id="level-1-log">
              <div class="form-group">
                  <label class="control-label col-sm-12" for="field1">Lavel-1 Catalog</label>
                  <div class="col-sm-12">                 
                    {{ Form::select('level_1',$store_list, NULL, ['class' => 'form-control level_1', 'id' => 'level_1']) }}                 
                  </div>
              </div>
          </div>
          <div class="row" id="level-2-log">
              <div class="form-group" >
                  <label class="control-label col-sm-12" for="field1">Lavel-2 Catalog</label>
                  <div class="col-sm-12">            
                  {{ Form::select('level_2', $store_list, NULL, ['class' => 'form-control level_2', 'id' => 'level_2']) }}              
                  </div>
              </div>
          </div>
          <div class="row" id="level-3-log">
              <div class="form-group" >
                  <label class="control-label col-sm-12" for="field1">Lavel-3 Catalog</label>
                  <div class="col-sm-12">               
                  {{ Form::select('level_3', $store_list, NULL, ['class' => 'form-control level_3', 'id' => 'level_3']) }}        
                  </div>
              </div>
          </div>
          <div class="row">
              <div class="form-group">
                  <label class="control-label col-sm-12" for="field1">Quantity</label>
                  <div class="col-sm-12">
                  @if($qc_quantity==$enterd_qty)
                    {{ Form::number('store_qty', 0, ['class' => 'form-control', 'id' => 'store_qty','min' => 0 ,'disabled'=>'true']) }}
                  @else
                    {{ Form::number('store_qty', 0, ['class' => 'form-control', 'id' => 'store_qty','min' => 0]) }}
                  @endif
                  </div>
              </div>
          </div>

         
             
          <div class="row"> 
              <div class="form-group">
                  <div class="col-sm-12">
                  @if($qc_quantity==$enterd_qty) 
                      <button type="button" class="btn btn-primary" id="assign_to_store2" disabled>Assign Store</button>
                  @else 
                      <button type="button" class="btn btn-primary" id="assign_to_store2" >Assign Store</button>
                  @endif
                  </div>
              </div>
          </div>
    </div>

  @endif
