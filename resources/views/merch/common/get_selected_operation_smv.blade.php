<div class="row " style="padding-left: 15px;" >
	@foreach($smvWiseOperation as $key => $operationSmv)
    @if($operationSmv->opr_type != 1)
	<div class="col text-center pr-2 pl-0">
        <div class="form-group has-float-label"><input type="text" id="opsmv_{{$operationSmv->opr_id}}" name="operation_smv[]" readonly placeholder="SMV" class=" form-control smv-calculate" autocomplete="off"  value="{{number_format($operationSmv->operation_smv,2)}}"/>
            <label for="opsmv_{{$operationSmv->opr_id}}">{{$operationSmv->opr_name}}</label>
            <input type="hidden" name="smv_opr_id[]" value="{{$operationSmv->opr_id}}">
        </div>
    </div>
    @endif
	@endforeach
</div>
