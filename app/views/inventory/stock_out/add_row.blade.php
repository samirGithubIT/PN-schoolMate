<div id="row_{{$count}}">
    <div class="col-md-12 changable">
        <div class="form-group">
           <label class="control-label" >{{$count}}.</label>
           
        </div>
        <div class="form-group">
           <label class="control-label" for="field1">Category</label>
           {{Form::select("category[]", $category_list, NULL, ["class" => "form-control category", "id" => "category_".$count,"row"=>$count])}}
        </div>
        <div class="form-group">
            <label class="control-label" for="field1">Item</label>
        	{{ Form::select("item[]", $item, NULL, ["class" => "form-control item", "id" => "item_".$count,"row"=>$count]) }}
        </div>
        <div class="form-group">
            <label class="control-label" for="field1">Quantity</label>
        	{{ Form::number("quantity[]", NULL, ["class" => "form-control", "id" => "qty_".$count,"min" => 0]) }}
        </div>
        <div class="form-group">
            <label class="control-label" for="field1">Unit</label>
        	{{ Form::text("unit[]", NULL, ["class" => "form-control", "id" => "unit_".$count]) }}
        </div>
        <div class="form-group">
            <button type="button" class="btn btn-danger remove" row="{{$count}}">Remove</button>
        </div>
    </div>
</div>