<?php $rand = rand(1,1000); ?>
<div class="col-sm-12 q-div" id="row{{ $rand }}" style="padding: 5px 0;">
    <div class="col-sm-3">
        <div class="form-group">
            <label class="col-sm-5 control-label no-padding" for="inv_qty" >Quantity </label>
            <div class="col-sm-7">
                <input type="text" id="inv_qty" placeholder="" value="" class="col-xs-12 form-control" />
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label class="col-sm-5 control-label no-padding" for="consumption" >Consumption </label>
            <div class="col-sm-7">
                <input type="text" name="consumption[]" placeholder="" value="" class="col-xs-12 form-control"/>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label class="col-sm-5 control-label no-padding" for="fabric_qty" >Fabric Qty</label>
            <div class="col-sm-7">
                <input type="text" name="fabric_qty[]" placeholder="" value="" class="col-xs-12 form-control"/>
            </div>
        </div>
    </div>
    <div class="col-sm-2">
        <div class="form-group">
            <label class="col-sm-3 control-label no-padding" for="uom" >UOM</label>
            <div class="col-sm-9">
            {{ Form::select("uom[]", $uom, null, ['class'=>'col-xs-12 form-control', 'placeholder'=>'Select UOM']) }}
            </div>
        </div>
    </div>
    
    <div class="col-sm-1 pull-right" style="text-align:center;">
        <button type="button" onclick="deleteRow('row{{ $rand }}')" class="btn btn-danger btn-xs">
            <i class="fa fa-trash"></i>
    </button>
    </div>
</div>

<script type="text/javascript">
    function deleteRow(id) {
        $('#'+id).remove();
    }
</script>