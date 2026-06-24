
<div class="panel panel-default">
    <div class="panel-body">
       
        <div class="col-md-12 changable">
          <table class='table table-bordered th_new_bg'>
             <caption>Approve Section for <strong style="color:#1976D2">{{$role_name}}</strong></caption> 
            <div class="row">
                <tr>
                    <th>SR NO</th> 
                    <th>By Name</th> 
                    <th>Form Department</th>
                    <th>Due Date</th>                    
                </tr>
            </div>
            <div class="row">
                     {{ Form::hidden('master_id', $issue_master->id,array('id' => 'master_id')) }}                 
                <tr>
                    <td>{{'SR-'.$issue_master->issue_id}}</td>
                    <td>{{$issue_master->user->name}}</td>      
                    <td>{{$issue_master->dep->name}}</td> 
                    <td>{{$issue_master->due_date}}</td>              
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
                 

                </div> 
            </tr>    
            <?php $i++;?>
            @endforeach 
          </table>        
        </div>
       
    </div>
</div>
<?php  $comment=CommentStatus::whereIssue_master_id($issue_master->id)->get();?>
<div class="panel panel-info ">
    <div class="panel-body">
        <h4 class="panel-title" style="margin-bottom: 20px;"></h4>
         <div class="col-md-12 changable">
         <table class='table table-bordered comment'>
            @if($comment->count()!=0)
            <div class="row">
                <tr> <td>Message By <strong style="color:#1976D2">{{$comment[0]->role->name}}</strong></td></tr>
                <tr><td><strong style="color:#FF5722">{{$comment[0]->comment}}</strong></td></tr>
            </div>
            @endif 
             <div class="row">
                <tr>
                    <th>Your Comment</th>
                </tr>
            </div>          
            <div class="row">
                <tr>                    
                    <td>{{ Form::textarea('comment', NULL,['size' => '140x3','id' => 'comment']) }}</td>
                </tr>                  
            </div>         
            </table>           
        </div>       
    </div>
</div>


<div class="col-md-12">

        <div class="form-group text-right">
            @if($issue_master->status==1)               
                {{ Form::submit('Forward', ['class' => 'btn btn-primary','id' => 'forward']) }}
            @elseif($issue_master->status==6) 
                {{ Form::submit('Backward', ['class' => 'btn btn-primary','id' => 'backward']) }}   

            @else
                {{ Form::submit('Backward', ['class' => 'btn btn-primary','id' => 'backward']) }}
                {{ Form::submit('Forward', ['class' => 'btn btn-primary','id' => 'forward']) }}
            @endif     


        </div> <!-- end form-group -->   
</div>
