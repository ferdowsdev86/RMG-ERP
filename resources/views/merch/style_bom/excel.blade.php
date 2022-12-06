<table>
    <tr>
        <td align="center" colspan="13" style="font-weight: bold; font-size: 15px; border: 1px solid black; background: #d9d9d9;"><h4>Style Bom</h4></td>
    </tr>
    <tr></tr>

    <tr>
        <th colspan="2" style="font-weight: bold; font-size: 11px; border: 1px solid black;">Style Reference 1</th>
        <td colspan="2" style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ (!empty($style->stl_no)?$style->stl_no:null) }}</td>
        <td></td>

        <th colspan="1" style="font-weight: bold; font-size: 11px; border: 1px solid black;">Style Reference 2</th>
        <td colspan="2" style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ (!empty($style->stl_product_name)?$style->stl_product_name:null) }}</td>
    </tr>
    <tr>
        <th colspan="2" style="font-weight: bold; font-size: 11px; border: 1px solid black;">Buyer</th>
        <td colspan="2" style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ (!empty($style->b_name)?$style->b_name:null) }}</td>
        <td></td>

        <th colspan="1" style="font-weight: bold; font-size: 11px; border: 1px solid black;">Production Type</th>
        <td colspan="2" style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{-- (!empty($style->stl_type)?($style->stl_type=='Development'?'Development':'Bulk'):null) --}}</td>
    </tr>
    <tr>
        <th colspan="2" style="font-weight: bold; font-size: 11px; border: 1px solid black;">Sample Type</th>
        <td colspan="2" style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ (!empty($samples->name)?$samples->name:null) }}</td>
        <td></td>

        <th colspan="1" style="font-weight: bold; font-size: 11px; border: 1px solid black;">Operation</th>
        <td colspan="2" style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ (!empty($operations->name)?$operations->name:null) }}</td>
    </tr>
    <tr>
        <th colspan="2" style="font-weight: bold; font-size: 11px; border: 1px solid black;">SMV/PC</th>
        <td align="left" colspan="2" style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ (!empty($style->stl_smv)?$style->stl_smv:null) }}</td>
        <td></td>

        <th colspan="1" style="font-weight: bold; font-size: 11px; border: 1px solid black;">Speacial Machine</th>
        <td colspan="2" style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ (!empty($machines->name)?$machines->name:null) }}</td>
    </tr>
    <tr>
        <th colspan="2" style="font-weight: bold; font-size: 11px; border: 1px solid black;">Remarks</th>
        <td colspan="2" style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ (!empty($style->stl_description)?$style->stl_description:null) }}</td>
    </tr>
</table>

<table>
    <thead>
        <tr>
            <th style="font-weight: bold; font-size: 11px; border: 1px solid black; background: #d9d9d9;">Main Category</th>
            <th style="font-weight: bold; font-size: 11px; border: 1px solid black; background: #d9d9d9;">Item</th>

            <th style="font-weight: bold; font-size: 11px; border: 1px solid black; background: #d9d9d9;">Item Description</th>
            <th style="font-weight: bold; font-size: 11px; border: 1px solid black; background: #d9d9d9;">Supplier</th>
            <th style="font-weight: bold; font-size: 11px; border: 1px solid black; background: #d9d9d9;">Article No/Item Code</th>
            <th style="font-weight: bold; font-size: 11px; border: 1px solid black; background: #d9d9d9;">Color/Shade</th>
            <th style="font-weight: bold; font-size: 11px; border: 1px solid black; background: #d9d9d9;">Size/Width</th>

            <th style="font-weight: bold; font-size: 11px; border: 1px solid black; background: #d9d9d9;">Thread Brand</th>

            <th style="font-weight: bold; font-size: 11px; border: 1px solid black; background: #d9d9d9;">UoM</th>
            <th style="font-weight: bold; font-size: 11px; border: 1px solid black; background: #d9d9d9;">Consumption</th>
            <th style="font-weight: bold; font-size: 11px; border: 1px solid black; background: #d9d9d9;">Extra (%)</th>
            <th style="font-weight: bold; font-size: 11px; border: 1px solid black; background: #d9d9d9;">Extra Qty</th>
            <th style="font-weight: bold; font-size: 11px; border: 1px solid black; background: #d9d9d9;">Total Consumption</th>
            <th style="font-weight: bold; font-size: 11px; border: 1px solid black; background: #d9d9d9;">Unit Price</th>
            <th style="font-weight: bold; font-size: 11px; border: 1px solid black; background: #d9d9d9;">
                Total<br />
                Price
            </th>
            <th style="font-weight: bold; font-size: 11px; border: 1px solid black; background: #d9d9d9;">
                Required<br />
                Qty
            </th>
            <th style="font-weight: bold; font-size: 11px; border: 1px solid black; background: #d9d9d9;">
                Total<br />
                Value
            </th>
        </tr>
    </thead>
    <tbody>
        <?php if(count($styleCatMcats) == 0){ ?>
        <tr>
            <td colspan="15"><h4 class="text-center">No BOM found for this style</h4></td>
        </tr>
        <?php }else{ ?>
        @php @endphp @foreach ($styleCatMcats as $catwise) @foreach ($catwise->categories as $item) @php $netFab = 0; @endphp @foreach ($item->items as $key => $styleCatMcat) @php $thisUnit =
        ($styleCatMcat->precost_unit_price+$styleCatMcat->precost_fob+$styleCatMcat->precost_lc+$styleCatMcat->precost_freight+$styleCatMcat->precost_req_qty+$styleCatMcat->precost_value); $thisTotal = ($thisUnit + $thisUnit *
        ($styleCatMcat->extra_percent / 100)) * $styleCatMcat->consumption; $netFab = $netFab + $thisTotal; @endphp

        <tr>
            @if ($loop->parent->index == 0)
            <td rowspan="{{$catwise->catRowSpan}}" style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ $styleCatMcat->mcat_name}}</td>
            @endif @if ($loop->index == 0)
            <td rowspan="{{$item->itemRowSpan}}" style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ $styleCatMcat->item_name}}</td>
            @endif

            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ $styleCatMcat->item_description}}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ $styleCatMcat->sup_name}}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ $styleCatMcat->art_name}}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ $styleCatMcat->clr_name}}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ $styleCatMcat->size}}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ $styleCatMcat->thread_brand}}</td>

            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ $styleCatMcat->uom}}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ $styleCatMcat->consumption}}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ $styleCatMcat->extra_percent}}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"><?= ($styleCatMcat->consumption * $styleCatMcat->extra_percent) / 100 ?></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"><?= $styleCatMcat->extra_percent != 0 ? (($styleCatMcat->consumption * $styleCatMcat->extra_percent) / 100) + $styleCatMcat->consumption: 0 ?></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ $thisUnit }}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{ round($thisTotal,4) }}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;">{{-- $poCatMcat['precost_value'] --}}</td>
        </tr>
        @endforeach @endforeach @endforeach

        <tr>
            <td colspan="12" style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">Testing Cost</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">Piece</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">{{ isset($other_cost->testing_cost) ? $other_cost->testing_cost : '' }}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">{{ isset($other_cost->testing_cost) ? round($other_cost->testing_cost,4) : '' }}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
        </tr>
        <tr>
            <td colspan="12" style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">CM</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">Piece</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">{{ isset($other_cost->cm) ? $other_cost->cm : '' }}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">{{ isset($other_cost->cm) ? round($other_cost->cm,4) : '' }}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
        </tr>
        <tr>
            <td colspan="12" style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">Commercial Cost</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">{{ isset($other_cost->commercial_cost) ? $other_cost->commercial_cost : '' }}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">{{ isset($other_cost->commercial_cost) ? round($other_cost->commercial_cost,4) : '' }}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
        </tr>
        <tr>
            <td colspan="12" style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">Net FOB</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">{{ isset($other_cost->net_fob) ? round($other_cost->net_fob,4) : '' }}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
        </tr>
        <tr>
            <td colspan="12" style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">Buyer Commission</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">
                @php $buyer_comm = number_format($other_cost->net_fob * ($other_cost->buyer_comission_percent / 100), 2, '.', ''); @endphp {{ $buyer_comm }}
            </td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">{{ round($buyer_comm,4) }}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
        </tr>
        <tr>
            <td colspan="12" style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center; text-align: center;">Buyer FOB</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">{{ isset($other_cost->buyer_fob) ? round($other_cost->buyer_fob,4) : '' }}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
        </tr>
        <tr>
            <td colspan="12" style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">Agent Commission</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">
                @php $agent_comm = number_format($other_cost->buyer_fob * ($other_cost->agent_comission_percent / 100), 2, '.', ''); @endphp {{ $agent_comm }}
            </td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">{{ round($agent_comm,4) }}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
        </tr>
        <tr>
            <td colspan="12" style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">Agent FOB</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">{{ isset($other_cost->agent_fob) ? $other_cost->agent_fob : '' }}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
        </tr>
        <tr>
            <td colspan="12" style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">Total FOB</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black; text-align: center;">{{ isset($other_cost->agent_fob) ? round($other_cost->agent_fob,4) : '' }}</td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
            <td style="font-weight: bold; font-size: 11px; border: 1px solid black;"></td>
        </tr>

        <?php } ?>
    </tbody>
</table>
