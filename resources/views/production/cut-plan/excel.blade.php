
<div class="col-md-12 py-0 mb-10">
    <table class="table table-borderless table-sm" style="width:100%;">
        <tr><td style="font-size:16px;font-weight:bold;text-align:center;">{{ $data['master']->hr_unit_name }}</td></tr>
        <tr><td style="font-size:13px;font-weight:bold;text-decoration:underline;text-align:center;">CUT PLAN</td></tr>
    </table>
</div>
<div class="col-md-12 heading-table py-0">
    <table class="table table-bordered table-sm" style="width:100%;">
        <tbody>
            <tr>
                <td><b>Buyer</b></td>
                <td><b>:</b> {{ $data['master']->b_name }}</td>
                <td><b>Style</b></td>
                <td><b>:</b> {!! str_replace('&','&amp;',$data['master']->stl_no) !!}</td>
                <td><b>Order</b></td>
                <td><b>:</b> {{ $data['master']->order_code }}</td>
                <td><b>Description</b></td>
                <td><b>:</b> {!! str_replace('&','&amp;',$data['master']->stl_description) !!}</td>
            </tr>
            <tr>
                <td><b>G. Qty</b></td>
                <td><b>:</b> {{ $data['master']->order_qty }}</td>
                <td><b>Color</b></td>
                <td><b>:</b> {{ $data['master']->clr_name }}</td>
                <td><b>Color Qty</b></td>
                <td><b>:</b> {{ $data['master']->clr_qty }}</td>
                <td><b>Season</b></td>
                <td><b>:</b> {{ $data['master']->se_name }}</td>
            </tr>
            <tr>
                <td><b>Fabric Supplier</b></td>
                <td colspan="5"><b>:</b>{{ $data['master']->sup_name }}</td>
                <td><b>Excess Cut %</b></td>
                <td><b>:</b> {{ $data['master']->excess_cut_prctg }}%</td>
            </tr>
        </tbody>
    </table>
</div>

    <table class="table table-bordered table-sm" style="width:100%;">
        <thead>
            @if (count($data['inseams']) > 0)
            <tr>
                <th colspan="2" class="text-right"><b>Inseam</b></th>
                @foreach ($data['inseams'] as $inseam)
                <th colspan="{{$inseam->colspan}}" class="text-center">{{ $inseam->group_no }}</th>
                @endforeach
                <th class="text-center" colspan="3"><b>ALL</b></th>
            </tr>
            @endif

            <tr>
                <th colspan="2" class="text-right"><b>Size</b></th>
                @foreach ($data['sizes'] as $size)
                <th class="text-center">{{ $size->size_no }}</th>
                @endforeach
                <th class="text-center"><b>Total</b></th>
                <th style="white-space: nowrap;" class="text-center"><b>Delivery Date</b></th>
                <th class="text-center"><b>Country</b></th>
            </tr>
        </thead>
        <tbody>
            @if (count($data['po_sizes']) > 0)
                @foreach ($data['po_sizes'] as $key =>  $po)
                <tr>
                    <td class="text-center">{{ $key+1 }}</td>
                    <td>{{ $po->po_no }}</td>
                    @foreach ($po->sizes as $size)
                    <td class="text-center">{{ $size->size_qty > 0 ? $size->size_qty : '' }}</td>
                    @endforeach
                    <td class="text-center">{{ $po->total_qty }}</td>
                    <td class="text-center">{{ $po->delivery_dt }}</td>
                    <td class="text-center">{{ $po->country }}</td>
                </tr>
                @endforeach
            @endif

                <tr>
                    <td colspan="2" class="text-right"><b>Total Order Qty</b></td>
                    @foreach ($data['sizes'] as $size)
                    <td class="text-center">{{ $size->size_order_qty }}</td>
                    @endforeach
                    <td class="text-center">{{ $data['master']->total_order_size_qty }}</td>
                    <td colspan="2" rowspan="3" style="vertical-align:bottom;">{{ $data['master']->total_plan_cut_prctg }}%</td>
                </tr>
                <tr>
                    <td colspan="2" class="text-right"><b>Total Excess Cut Qty</b></td>
                    @foreach ($data['sizes'] as $size)
                    <td class="text-center">{{ $size->size_exc_cut_qty }}</td>
                    @endforeach
                    <td class="text-center">{{ $data['master']->total_exc_cut_qty }}</td>
                </tr>
                <tr>
                    <td colspan="2" class="text-right"><b>Total Planned Cut Qty</b></td>
                    @foreach ($data['sizes'] as $size)
                    <td class="text-center">{{ $size->size_plan_cut_qty }}</td>
                    @endforeach
                    <td class="text-center">{{ $data['master']->total_plan_cut_qty }}</td>
                </tr>
                <tr>
                    <td style="white-space: nowrap;" class="text-center"><b>Marker ID</b></td>
                    <td class="text-center"><b>Cut No</b></td>
                    <td v-for="(size,i) in item.sizes" :key="i"></td>
                    <td class="text-center"><b>Pcs</b></td>
                    <td class="text-center"><b>No of Plies</b></td>
                    <td class="text-center"><b>Qty</b></td>
                    <td class="text-center"><b>Marker C/W(")</b></td>
                    <td class="text-center"><b>Yds</b></td>
                    <td class="text-center"><b>Inch</b></td>
                    <td class="text-center"><b>Net Yds</b></td>
                    <td class="text-center"><b>Net Yds + 2%</b></td>
                    <td class="text-center"><b>M/ Eff</b></td>
                    <td class="text-center"><b>Pattern</b></td>
                    <td class="text-center"><b>SG#</b></td>
                    <td class="text-center"><b>Cut Date</b></td>
                    <td class="text-center"><b>Shade</b></td>
                    <td class="text-center"><b>Remarks</b></td>
                </tr>

                @if (count($data['markers']) > 0)
                    @foreach ($data['markers'] as $marker)
                    <tr>
                        <td class="text-center">{{ $marker->marker_no }}</td>
                        <td class="text-center">{{ $marker->cut_no }}</td>
                        @foreach ($marker->sizes as $size)
                        <td class="text-center" style="{{$size->cut_qty > 0 ? 'background:#cde4cd;' : ''}}">
                            {{ $size->cut_qty > 0 ? $size->cut_qty : '' }}
                        </td>
                        @endforeach
                        <td class="text-center">{{ $marker->total_cut_qty }}</td>
                        <td class="text-center">{{$marker->total_plies}}</td>
                        <td class="text-center">{{ $marker->total_item_qty }}</td>
                        <td class="text-center">{{$marker->marker_cw}}</td>
                        <td class="text-center">{{$marker->yds}}</td>
                        <td class="text-center">{{$marker->inches}}</td>
                        <td class="text-center">{{ $marker->net_yds }}</td>
                        <td class="text-center">{{ $marker->net_yds_extra }}</td>
                        <td class="text-center">{{$marker->m_eff}}</td>
                        <td class="text-center">{{$marker->pattern}}</td>
                        <td class="text-center">{{$marker->sg}}</td>
                        <td class="text-center" style="white-space:nowrap;">{{$marker->cut_date ? date('d-M-y',strtotime($marker->cut_date)) : ''}}</td>
                        <td class="text-center">{{$marker->shade}}</td>
                        <td class="text-center">{{$marker->remarks}}</td>
                    </tr>
                    @endforeach
                @endif

                <tr>
                    <td class="text-right" colspan="2"><b>Balance</b></td>
                    @foreach ($data['sizes'] as $size)
                    <td class="text-center" style="{{$size->size_balance_qty > 0 ? 'background:#ffd68b;' : ''}}">{{ $size->size_balance_qty }}</td>
                    @endforeach
                    <td class="text-center">{{$data['master']->total_marker_balance_qty > 0 && $data['master']->total_plan_cut_qty > 0 ? number_format(($data['master']->total_marker_balance_qty/$data['master']->total_plan_cut_qty) * 100,2,'.','') : 0 }}% </td>
                    <td class="text-center"><b>{{ $data['master']->total_marker_plies }}</b></td>
                    <td class="text-center"><b>{{ $data['master']->total_marker_item_qty }}</b></td>
                    <td></td>
                    <td class="text-center font-weight-bold">{{ $data['master']->total_yds }}</td>
                    <td class="text-center font-weight-bold">{{ $data['master']->total_inches }}</td>
                    <td class="text-center font-weight-bold">{{ $data['master']->total_net_yds }}</td>
                    <td class="text-center font-weight-bold">{{ $data['master']->total_net_yds_extra }}</td>
                    <td colspan="6"></td>
                </tr>
                <tr>
                    <td class="text-right" colspan="2"><b>Actual Cut Qty</b></td>
                    @foreach ($data['sizes'] as $size)
                    <td class="text-center">{{ $size->size_actual_cut_qty }}</td>
                    @endforeach
                    <td class="text-center">{{ $data['master']->total_marker_actual_qty }}</td>
                    <td colspan="5" class="text-right">Per Unit Consumption</td>
                    <td class="text-center">{{ $data['master']->consumption }}</td>
                    <td colspan="7"></td>
                </tr>
                <tr>
                    <td class="text-right" colspan="2"><b>Cutting (%)</b></td>
                    @foreach ($data['sizes'] as $size)
                    <td class="text-center">{{ $size->size_cut_prctg }}%</td>
                    @endforeach
                    <td class="text-center"><b>{{ $data['master']->total_marker_cut_qty }}</b></td>
                    <td colspan="13"></td>
                </tr>
            </template>
        </tbody>
    </table>

