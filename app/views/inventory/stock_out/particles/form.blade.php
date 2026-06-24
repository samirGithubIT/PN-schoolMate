
<div class="panel panel-default">
    <div class="panel-body">
        <h4 class="panel-title" style="margin-bottom: 20px;">Create New Stock Out</h4>
        <div class="col-md-12 changable">
          <table class='table table-bordered th_new_bg'>
                <div class="row">
                    <tr>
                        <th>Stock In ID</th>                                
                        <th>Date</th> 
                        <th>To</th>                                          
                    </tr>
                </div>
                <div class="row">            		
                    <tr>
                     {{ Form::hidden('issue_id', $issue_id,array('id' => 'issue_id')) }}
                        <td>SO-{{$issue_id}}</td>                              
                        <td>{{$date}}</td>
                        <td>{{Form::text('ins',$ins,['class'=>'form-control','id'=>'ins'])}}</td>                                 
                    </tr>              
                </div> 
            </table>         
        </div>
    </div>
</div>

<div class="panel panel-info">
    <div class="panel-body">
        <div class="col-md-8 scroll" id="table1">
          <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>Category</th>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Delete</th>
                  </tr>
                </thead>
                <tbody id="add_row">
                    @if(isset($edt)):
                        <?php $i=1;?>
                        @foreach($req_table as $tble)
                          <tr id="del_{{$tble->id}}">
                            <td>{{$tble->item->category->name}}</td>
                            <td>{{$tble->item->name}}</td>
                            <td>{{$tble->quantity}}</td>
                            <td><a  id="{{$tble->id}}"  class='del'><i class='fa fa-trash'></i></td>
                          </tr>
                           <?php $i++;?>
                        @endforeach
                    @endif                
                </tbody>
          </table>
        </div>        
       
        <div class="col-md-3 col-md-offset-1 changable well">
            <div class="row">
                <div class="form-group">
                    <label class="col-sm-12" for="field1">Category</label>
                    <div class="col-sm-12">
                        {{ Form::select('category[]', $category_list, NULL, ['class' => 'form-control category', 'id' => 'category_1', 'row'=>1]) }}          
                    </div>
                </div> 
            </div>
            <div class="row">
                <div class="form-group">
                    <label class="control-label col-sm-12" for="field1">Item</label>
                    <div class="col-sm-12">
        			{{ Form::select('item[]', $item_list, NULL, ['class' => 'form-control item', 'id' => 'item_1', 'row'=>1]) }}
                    </div>          
                </div>
            </div>
            <div class="row">
                <div class="form-group">
                    <label class="control-label col-sm-12" for="field1">Quantity</label>
                    <div class="col-sm-12">
        			{{ Form::number('quantity[]', NULL, ['class' => 'form-control', 'id' => 'qty_1','min' => 0]) }}
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label class="control-label col-sm-12" for="field1">Unit</label>
                    <div class="col-sm-12">   
        			{{ Form::text('unit[]', NULL, ['class' => 'form-control', 'id' => 'unit_1']) }}
                    </div>
                </div>
            </div>
               
            <div class="row"> 
                <div class="form-group">
                    <div class="col-sm-12">
                        <button type="button" class="btn btn-primary" id="save_to_draft">Save To Draft</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="col-md-12">

		<div class="form-group pull-right">
				{{ Form::submit('Submit', ['class' => 'btn btn-primary']) }}
		</div> <!-- end form-group -->   
</div>