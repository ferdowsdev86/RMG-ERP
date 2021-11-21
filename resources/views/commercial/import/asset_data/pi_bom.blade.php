<table id="bomTable" class="table table-bordered table-striped table-highlight pi_{{$piId}}">
    <thead>
        <th>Machine Type</th>
        <th>Model No</th>
        <th>Description</th>
        <th>Manufacture</th>
        <th>Section</th>
        <th>Quantity</th>
        <th>Uom</th>
        <th>Unit Price</th>
        <th>Currency</th>
        <th>Pi Amount</th>
        <th>Shipped Qty</th>
        <th>Action</th>
    </thead>

    <tbody class="addRemovees min-font" pi-bom-id="{{$piId}}">
    @foreach($pi_list as $eachPi)
        <tr id="{{$eachPi->id}}" class="no-padding {{ $eachPi->id }}" bom-id="{{ $eachPi->id }}">
            <td>
                <input type="text" value="{{ $eachPi->type_name }}" readonly>
                <input type="hidden" name="cm_pi_asset_description_id[]" value="{{$eachPi->id}}" class="pirow" />
            </td>

            <td>
                <input type="text" readonly value="{{ $eachPi->model_no }}" class="form-control" />

            </td>


            <td>
                <input type="text" readonly class="form-control" value="{{ $eachPi->description }}">

            </td>


            <td>
                <input type="text" readonly class="form-control" value="{{ $eachPi->manufacturer  }}">
            </td>


            <td>
                <input type="text" readonly class="form-control" value="{{ $eachPi->section_name }}">

            </td>

            <td>
                <input type="text" readonly class="form-control" value="{{ $eachPi->qty }}">
            </td>


            <td>

                <input type="text" readonly value="{{ $eachPi->uom}}" id="uom" class="form-control">

            </td>


            <td>
                <input readonly type="text" value="{{ $eachPi->unit_price }}" id="consumption" class="form-control" />
            </td>


            <td>
                <input readonly type="text" value="{{ $eachPi->currency }}" id="extra" class="form-control" />
            </td>


            <td>
                <input readonly type="text" name="pi_value" id="pi_values" class="form-control g_input" value="{{ $eachPi->qty * $eachPi->unit_price }}" />
            </td>

            
            <td>
                <input type="text" name="shipped_qty[]" data-validation="required" value="0">
            </td>


            <td>

                <button type="button" id="bom{{$eachPi->id}}-0" class="btn btn-xs btn-success AddBtns" bom-row-id="{{$piId}}">+</button>
                <button type="button" class="btn btn-xs btn-danger RemoveBtns">-</button>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>



