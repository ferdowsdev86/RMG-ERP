<table id="bomTable" class="table table-bordered table-striped table-highlight bom_{{ $piId }}">
    <thead>
    <th>Category</th>
    <th>Item</th>
    <th>Description</th>
    <th>Color</th>
    <th>Article</th>
    <th>Composition</th>
    <th>Construction</th>
    <th>Uom</th>
    <th>Consumption</th>
    <th>Extra</th>
    <th>Total Qty</th>
    <th>Unit Price</th>
    <th>Currency</th>
    <th>Pi Qty</th>
    <th>Pi Value</th>
    <th>Shipped Qty</th>
    <th>Action</th>
    </thead>

    <tbody class="addRemovees min-font">
       @foreach($pi as $p)
        <tr id="bom{{$piId}}-0" class="no-padding">
            <td>
                <input type="text" readonly class="form-control" value="{{ $p->mcat_name }}">
                <?php $piIdExplodess = explode("-", $piId); ?>
                <input type="hidden"  value="{{ $p->id }}" name="id-{{$piIdExplodess[1]}}[]" class="form-control h " />
                <input type="hidden"  value="{{ $p->cm_pi_master_id }}" name="cm_pi_master_id-{{$piIdExplodess[1]}}[]" class="form-control h" />
                <?php $piIdExplodes = explode("-", $piId); ?>
                <input type="hidden" name="bomrowno[]" value="pibom-0" class="pirow" />
            </td>

            <td>
                <select name="item" id="item" class="form-control">
                    <option value="">Select</option>
                    @foreach($pi as $cp)
                        <option value="{{ $cp->id }}" @if($p->id == $cp->id) selected @endif>{{ $cp->item_name }}</option>
                        @endforeach
                </select>
            </td>


            <td>
                <input type="text" readonly value="{{ $p->item_description }}" name="description" id="description" class="form-control" />

            </td>


            <td>
                <input type="text" readonly class="form-control" value="{{ $p->clr_name }}">

            </td>


            <td>
                <input type="text" readonly class="form-control" value="{{ $p->art_name }}">
            </td>


            <td>
                <input type="text" readonly class="form-control" value="{{ $p->comp_name }}">

            </td>

            <td>
                <input type="text" readonly class="form-control" value="{{ $p->construction_name }}">
            </td>


            <td>

                <input type="text" readonly value="{{ $p->uom}}" id="uom" class="form-control">

            </td>


            <td>
                <input readonly type="text" value="{{ $p->consumption }}" name="consumption" id="consumption" class="form-control" />
            </td>


            <td>
                <input readonly type="text" value="{{ $p->extra }}" name="extra" id="extra" class="form-control" />
            </td>


            <td>
                <input readonly type="text" value="{{ $p->total_qty }}" name="t_qty" id="t_qty" class="form-control" />
            </td>


            <td>
                <input readonly type="text" value="{{ $p->unit_price }}" name="u_price" id="u_price" class="form-control" />
            </td>


            <td>
                <input readonly type="text" value="{{ $p->currency }}" name="currency" id="currency" class="form-control" />
            </td>


            <td>
                <input readonly type="text" value="{{ $p->pi_qty }}" name="pi_qty" id="pi_qty" class="form-control" />
            </td>


            <td>
                <input readonly type="text" name="pi_value" id="pi_values" class="form-control g_input" value="{{ $p->total_qty * $p->unit_price }}" />
            </td>

            <?php $piIdExplode = explode("-", $piId); ?>
            <td>
                <input type="text" name="shipped_qty-{{$piIdExplode[1]}}[]" id="shipped_qty" class="form-control" />
            </td>


            <td>
                
                <button type="button" id="bom{{$piId}}-0" class="btn btn-xs btn-success AddBtns">+</button>
                <button type="button" class="btn btn-xs btn-danger RemoveBtns">-</button>
            </td>
        </tr>
           @endforeach
    </tbody>
</table>



