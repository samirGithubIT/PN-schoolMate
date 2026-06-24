<div class="panel panel-default">
    <div class="panel-body">
        <div class="col-md-12 changable">
          <table class='table table-bordered th_new_bg'>
            <caption>Final Store Out</caption> 
            <div class="row">
                <tr>
                    <th>SO NO</th>
                    <th>To Whom</th>                  
                    <th>Date</th>                    
                </tr>
            </div>
            <div class="row">
                {{ Form::hidden('master_id', $issue_master->id,array('id' => 'master_id')) }}

                <tr>
                    <td>{{'SO-'.$issue_master->issue_id}}</td> 
                    <td>{{$issue_master->to_whom}}</td>                  
                    <td>{{$issue_master->date}}</td>              
                </tr>                   
            </div> 
          </table>         
        </div>
    </div>
</div>

<div class="panel panel-info scroll">
    <div class="panel-body">
        
        <div class="col-md-12 changable">
          <table class='table table-bordered'>  
            <div class="row">
                <caption>Main Table</caption> 
                <tr>                   
                    <th>Si</th>
                    <th>Category</th>
                    <th>Item</th>         
                    <th>Quantity</th>
                    <th>Unit</th>
                    <th>Available Quantity</th> 
                    <th>Approved Quantity</th>
                    <th>Store</th> 
                    <th></th>               
                </tr>        
                
            </div>
            <?php  $i=1; ?>
            @foreach($issue_table as $tbl)
            <tr>
                <div class="row">
                    <?php 
                        $item_dtl=Item::where('id','=',$tbl->item_id)->get();
                        $total=Inventory::where('item_id','=',$tbl->item_id)->get();
                        $in_qty=0;
                        $out_qty=0;                        
                        $total_qty=0;                      
                            
                        foreach ($total as  $value):                            
                            $in_qty+=$value->qty_in;
                            $out_qty+=$value->qty_out;                              
                        endforeach;                   

                        $total_qty=$in_qty-$out_qty; 

                    ?>
                    <?php
                   
                    $app_qty=ApproveQty::whereItem_id($tbl->item_id)->whereIssue_mst_id($issue_master->id)->get(); 
                    $app_count=ApproveQty::whereItem_id($tbl->item_id)->whereIssue_mst_id($issue_master->id)->count(); ?>

                    {{ Form::hidden('available_qty[]', $total_qty,array('id' => "available_".$i)) }}
                    {{ Form::hidden('item_id[]', $tbl->item_id,array('id' => "item_id_".$i)) }}
                  
                    <td>{{$i}}</td>
                    <td>{{$tbl->item->category->name}}</td>
                    <td>{{$tbl->item->name}}</td>
                    <td>{{$tbl->quantity}}</td>
                    <td>{{$tbl->item->unit->name}}</td>
                    <td style="color: #D31145;">
                        {{$total_qty}}                        
                    </td>
                    @if($app_count!=0)
                    <td>
                        {{ Form::text('approve[]', $app_qty[0]->approve_qty, ['class' => 'form-control',  'id' => 'approve_'.$i,'required']) }}
                    </td>
                    @else
                    <td>
                        {{ Form::text('approve[]', Null, ['class' => 'form-control',  'id' => 'approve_'.$i,'required']) }}
                    </td>
                    @endif
                    <td>
                        <a  style="cursor: pointer;" class='storeSel' row="{{$i}}" id="{{$tbl->item->id}}"><i class='fa fa-asterisk'></i></a> 
                    </td>
                    @if($app_count!=0)
                      <td class="tik_mark_ch" id="tik_mark_check_{{$i}}">
                        <i class="fa fa-check-square-o" aria-hidden="true"></i>
                      </td>
                    @else
                    <td class="tik_mark" id="tik_mark_check_{{$i}}">
                        <i class="fa fa-check-square-o" aria-hidden="true"></i>

                    </td>
                    @endif

                </div> 
            </tr>    
            <?php $i++;?>
            @endforeach 
          </table>        
        </div>
    </div>
</div>

<div class="col-md-12">
    <div class="form-group text-right">
        {{ Form::submit('Submit', ['class' => 'btn btn-primary']) }}
    </div> <!-- end form-group -->   
</div>
