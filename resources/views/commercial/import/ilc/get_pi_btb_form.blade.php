<div class="col-sm-6">
    <div class="form-group">
        <label class="col-sm-4 control-label no-padding-right" for="cm_payment_type_id" > Payment Type<span style="color: red">&#42;</span></label>
        <div class="col-sm-8">
            {{ Form::select('cm_payment_type_id', $paymentTypeList, $piForwardMaster->cm_payment_type_id, ['id'=>'cm_payment_type_id', 'placeholder' =>'Select Payment Type', 'class' => 'col-xs-12','data-validation'=>'required'])}}
        </div>
    </div>
    <div class="form-group ">
        <label class="form-check-label col-sm-4 control-label no-padding-right" for="lc_status" >LC Status<span style="color: red">&#42;</span></label>
        <div class="col-sm-8">
            <div class="radio">
                <label>
                    <input class="ace" data-validation="required"  name="lc_status" type="radio" value="Foreign" {{ $piForwardMaster->lc_status == 'Foreign' ? 'checked' : '' }}>
                    <span class="lbl" value="Foreign"> Foreign</span>
                </label>
                <label>
                    <input class="ace" name="lc_status" type="radio" value="Local" {{ $piForwardMaster->lc_status == 'Local' ? 'checked' : '' }}>
                    <span class="lbl" value="Local"> Local</span>
                </label>
            </div>
            </div>
       </div>
    

    

    <div class="form-group">
        <label class="col-sm-4 control-label no-padding-right" for="cm_inco_term_id" >Inco Terms<span style="color: red">&#42;</span></label>
        <div class="col-sm-8">

          {{ Form::select('cm_inco_term_id', $termList, $piForwardMaster->cm_inco_term_id,['id'=>'cm_inco_term_id', 'placeholder'=>'Select Inco. Term', 'class'=>'col-xs-12 form-control', 'data-validation'=>'required'])}}
        </div>
    </div>

    <div class="form-group ">
        <label class="col-sm-4 control-label no-padding-right" for="b2b_amend_total_amount">L/C Amount <span style="color: red">&#42;</span></label>
        <div class="col-sm-8">
            <input type="text" name="lc_amount" id="lc_amount" value="{{ $piForwardMaster->lc_amount }}" placeholder="L/C Amount" class="col-xs-12 form-control" data-validation="required number" data-validation-allowing="float" readonly/>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-4 control-label no-padding-right" for="lc_currency" >Currency<span style="color: red">&#42;</span></label>
        <div class="col-sm-8">
            <select class="col-xs-12" name="lc_currency" id="lc_currency" style="width: 100%" data-validation="required">
                <option value="">Select Currency</option>
                <option value="USD" {{ $piForwardMaster->lc_currency == 'USD' ? 'selected' : '' }}>USD</option>
                <option value="EUR" {{ $piForwardMaster->lc_currency == 'EUR' ? 'selected' : '' }}>EUR</option>
                <option value="GBD" {{ $piForwardMaster->lc_currency == 'GBD' ? 'selected' : '' }}>GBD</option>
                <option value="TK" {{ $piForwardMaster->lc_currency == 'TK' ? 'selected' : '' }}>TK</option>
          </select>
        </div>
    </div>


    <div class="form-group ">
        <label class="col-sm-4 control-label no-padding-right" for="amend_remark">Remarks</label>
        <div class="col-sm-8">
            <textarea name="remarks" class="col-xs-12" id="remarks" data-validation="required" placeholder="Remarks" data-validation="required length" data-validation-length="1-255" data-validation-optional="true">{{ $piForwardMaster->remarks }}</textarea>
        </div>
    </div>






    <div class="form-group">
        <label class="col-sm-4 control-label no-padding-right" for="marine_ins_no" >Insurance No<span style="color: red">&#42;</span></label>
        <div class="col-sm-8">
            <input type="text" name="insurance_no" id="insurance_no" value="{{ $piForwardMaster->insurance_no }}" placeholder="Marine Insurance No" class="col-xs-12 form-control" data-validation="required"  data-validation="required length custom" data-validation-length="1-45"/>
        </div>
    </div>

    <div class="form-group ">
        <label class="col-sm-4 control-label no-padding-right" for="marine_ins_cover_date">Cover Date <span style="color: red">&#42;</span></label>
        <div class="col-sm-8">
            <input type="text" name="cover_date" id="cover_date" value="{{ $piForwardMaster->cover_date}}" placeholder="Insurance Cover Date" class="col-xs-12 form-control datepicker" data-validation="required" />
        </div>
    </div>
</div>

<div class="col-sm-6">
    <div class="form-group">
        <label class="col-sm-4 control-label no-padding-right" for="lca_no" >LCA No<span style="color: red">&#42;</span></label>
        <div class="col-sm-8">
            <input type="text" name="lca_no" id="lca_no" placeholder="LCA No" value="{{ $piForwardMaster->lca_no }}" class="col-xs-12 form-control" data-validation="required"  data-validation="required length custom" data-validation-length="1-45"/>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-4 control-label no-padding-right" for="shipment_date" >Shipment Date<span style="color: red">&#42;</span></label>
        <div class="col-sm-8">
            <input type="text" name="shipment_date" id="shipment_date" value="{{ $piForwardMaster->shipment_date }}" placeholder="Last Shipment Date" class="col-xs-12 form-control datepicker" data-validation="required"/>
        </div>
    </div>


    <div class="form-group ">
        <label class="col-sm-4 control-label no-padding-right" for="expiry_date">Expiry Date <span style="color: red">&#42;</span></label>
        <div class="col-sm-8">
            <input type="text" name="expiry_date" id="expiry_date" value="{{ $piForwardMaster->expiry_date }}" placeholder="Expiry Date" class="col-xs-12 form-control datepicker" data-validation="required"/>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-4 control-label no-padding-right" for="cm_period_id" >Period<span style="color: red">&#42;</span></label>
        <div class="col-sm-8">
            {{ Form::select('cm_period_id', $periodList, $piForwardMaster->cm_period_id,['id'=>'cm_period_id', 'placeholder'=>'Select Period', 'class'=>'col-xs-12 form-control', 'data-validation'=>'required'])}}
        </div>
    </div>

    <div class="form-group ">
        <label class="col-sm-4 control-label no-padding-right" for="cm_from_date_id">From date of <span style="color: red">&#42;</span></label>
        <div class="col-sm-8">
            <input type="text" name="cm_from_date" id="cm_from_date" value="{{ $piForwardMaster->cm_from_date }}" placeholder="From Date" class="col-xs-12 form-control datepicker" data-validation="required"/>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-4 control-label no-padding-right" for="cm_lc_type_id" >L/C Type<span style="color: red">&#42;</span></label>
        <div class="col-sm-8">
            {{ Form::select('cm_lc_type_id', $lcTypeList, $piForwardMaster->cm_lc_type_id,['id'=>'cm_lc_type_id', 'placeholder'=>'Select L/C Type', 'class'=>'col-xs-12 form-control', 'data-validation'=>'required'])}}
        </div>
    </div>

    <div class="form-group ">
        <label class="form-check-label col-sm-4 control-label no-padding-right" for="interest" >Interest<span style="color: red">&#42;</span></label>
        <div class="col-sm-8">
            <div class="radio">
                <label>
                                               
                    <input class="ace valid" data-validation="required"  name="interest" type="radio" value="With Interest" {{ $piForwardMaster->interest == 'With Interest' ? 'checked' : '' }}>
                    <span class="lbl" value="With Interest"> WITH INTEREST</span>
                </label>
                <label>
                    <input class="ace valid" data-validation="required"  name="interest" type="radio" value="Without Interest" {{ $piForwardMaster->interest == 'Without Interest' ? 'checked' : '' }}>
                    <span class="lbl" value="Without Interest"> WITH OUT INTEREST</span>
                </label>
            </div>
        </div>
    </div>

</div>
