
<div class="panel-body pb-0">
   <form class="form-horizontal" method="post" action="{{ url('merch/setup/item_update') }}" id="itemFormEdit" role="form" enctype="multipart/form-data">
        {{ csrf_field() }}
        {{-- <div class="row">
            <div class="offset-3 col-6">
              <input type="hidden" name="mcat_id" value="{{ $mitem->id }}">
                <div class="form-group has-float-label has-required select-search-group">
                  {{ Form::select('mcat_name', $cat_list, $mitem->mcat_id, ['placeholder'=>'Select Category Name','id'=>'mcat_id_edit','class'=> 'form-control', 'required']) }}
                  <label for="mcat_id_edit">Main Category</label>
                </div>

                <div class="form-group has-float-label">
                    <input type="text" class="autocomplete_sub_cat form-control" id="subcategory_name_edit" name="subcategory_name" data-type="subcategory_name" placeholder="Enter Sub Category" value="{{ $mitem->msubcat_name }}" autocomplete="off" />
                    <input type="hidden" name="msubcat_id" id="msubcat_id" value="{{$mitem->msubcat_id}}">
                  <label for="subcategory_name_edit">Sub Category</label>
                </div>
            </div>
        </div> --}}
        <input type="hidden" id="edit_inventory_account_id" value="{{ $mitem->inventory_account_id }}">
        <input type="hidden" id="edit_cogs_account_id" value="{{ $mitem->cogs_account_id }}">
        <input type="hidden" id="edit_debit_account" value="{{ $mitem->debit_account}}">
        <input type="hidden" name="id" value="{{ $mitem->id }}">
        <div class="row">
            <div class="col">
                <div class="newItem">
                    <div class="row">
                            <div class="col-md-6">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <label for="add_mcat_id">Main Category</label>
                                    <select id="edit_mcat_id" name="mcat_id" class="form-control" required>
                                        <option value="">Select Category Name</option>
                                        @foreach ($maincategory as $cat)
                                        <option value="{{$cat->mcat_id}}" {{ $cat->mcat_id == $mitem->mcat_id ? 'selected' : '' }} data-inventory_account_id="{{$cat->inventory_account_id}}" data-cogs_account_id="{{$cat->cogs_account_id}}">{{$cat->mcat_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group has-float-label">
                                    <input type="text" class="autocomplete_sub_cat form-control" id="subcategory_name_edit" name="subcategory_name" data-type="subcategory_name" placeholder="Enter Sub Category" value="{{ $mitem->msubcat_name }}" autocomplete="off" />
                                    <input type="hidden" name="msubcat_id" id="msubcat_id" value="{{$mitem->msubcat_id}}">
                                    <label for="subcategory_name">Sub Category</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group has-float-label has-required">
                                    <input type="text" class=" form-control" id="item_name-0" name="item_name" placeholder="Enter Item Name" value="{{$mitem->item_name}}" autocomplete="off" required />
                                  <label for="item_name-0">Item Name</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group has-float-label has-required select-search-group">
                                    {{ Form::select('uom[]',$uom, $uomThis, ['id'=>'uom-edit','class'=> 'form-control', 'required', 'multiple']) }}
                                    <label for="uom-0">UOM</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group has-float-label">
                                    <input type="text" class=" form-control" id="description-0" name="description" placeholder="Enter Description" value="{{$mitem->description}}" autocomplete="off" />
                                  <label for="description-0">Description</label>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                               {{--  <div class="form-group has-float-label">
                                    <input type="text" class=" form-control" id="item_code-0" name="item_code" placeholder="Enter Item Code" value="" autocomplete="off" />
                                  <label for="item_code-0">Item Code</label>
                                </div> --}}
                                {{-- <div class="form-group has-float-label select-search-group">
                                  {{ Form::select('buyer', $buyerList, null, ['placeholder'=>'Select Buyer','id'=>'buyer-0','class'=> 'form-control']) }}
                                  <label for="buyer-0">Buyer</label>
                                </div> --}}

                                <div class="">
                                    <label>Depends On:</label>
                                    <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                        <input type="radio" id="color-0-edit" name="depends" class="custom-control-input bg-primary" value="1" @if($mitem->dependent_on==1) checked @endif>
                                        <label class="custom-control-label" for="color-0-edit"> Color </label>
                                    </div>
                                    <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                        <input type="radio" id="size-0-edit" name="depends" class="custom-control-input bg-primary" value="2" @if($mitem->dependent_on==2) checked @endif>
                                        <label class="custom-control-label" for="size-0-edit"> Size</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                        <input type="radio" id="sizecolor-0-edit" name="depends" class="custom-control-input bg-primary" value="3" @if($mitem->dependent_on==3) checked @endif>
                                        <label class="custom-control-label" for="sizecolor-0-edit"> Size & Color </label>
                                    </div>
                                    <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                        <input type="radio" id="country-0" name="depends" class="custom-control-input bg-primary" value="4" @if($mitem->dependent_on==4) checked @endif>
                                        <label class="custom-control-label" for="country-0"> Country </label>
                                    </div>
                                    <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                        <input type="radio" id="po-0" name="depends" class="custom-control-input bg-primary" value="5" @if($mitem->dependent_on==5) checked @endif>
                                        <label class="custom-control-label" for="po-0"> PO </label>
                                    </div>
                                    <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                        <input type="radio" id="waist-0" name="depends" class="custom-control-input bg-primary" value="6" @if($mitem->dependent_on==6) checked @endif>
                                        <label class="custom-control-label" for="waist-0"> Waist Wise </label>
                                    </div>
                                    <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                        <input type="radio" id="none-0-edit" name="depends" class="custom-control-input bg-primary" value="0" @if($mitem->dependent_on==0) checked @endif>
                                        <label class="custom-control-label" for="none-0-edit"> None </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <label for="inventory_acc">Inventory Account</label>
                                    <select id="edit_inventory_acc" name="inventory_account_id" class="form-control" required>
                                        <option value="">Select Account</option>
                                        {!! $accounts !!}
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <label for="consumption_acc">Consumption Account</label>
                                    <select id="edit_consumption_acc" name="cogs_account_id" class="form-control" required>
                                        <option value="">Select Account</option>
                                        {!! $accounts !!}
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                        <div class="form-group has-float-label has-required select-search-group">
                            <label for="debit_acc">Debit Account</label>
                            <select id="edit_debit_acc" name="debit_account" class="form-control" required>
                                <option value="">Select Account</option>
                            <option disabled style="color: red !important;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;[1020103] Work-in-progress</option>
                                <option data-closing-balance="0" value="102010301">
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;[102010301] Cutting
                                </option>
                                <option data-closing-balance="0" value="102010302">
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;[102010302] Sewing
                                </option>
                                <option data-closing-balance="0" value="102010303">
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;[102010303] Washing
                                </option>
                                <option data-closing-balance="0" value="102010304">
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;[102010304] Finishing
                                </option>
                                <option data-closing-balance="0" value="102010305">
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;[102010305] Packing
                                </option>
                            </select>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="form-group text-right">
                  <button class="btn btn-outline-success btn-md" type="submit" id="itemEditBtn"><i class="fa fa-save"></i> Update</button>
                </div>
            </div>
        </div>

    </form>
</div>

@push('js')

  <script>


  </script>
@endpush
