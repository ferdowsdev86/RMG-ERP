<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">

                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">

                        <tr>
                            <td colspan="39" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;font-weight:bold;">Shipment Schedule</h4> </td>
                        </tr>
                        <tr>
                            <td style="text-align: left;" colspan="8">
                                {{-- <b>Unit: {{ $data['unit'] }}</b> --}}
                            </td>
                            <td style="text-align: center;" colspan="7"><b>Total PO Qty: {{ $data['total_po_qty'] }}</b></td>
                            <td style="text-align: center;" colspan="6"><b>Total CM: {{ $data['total_cm'] > 0 ? number_format($data['total_cm'],4,'.','') : '0' }}</b></td>
                            <td style="text-align: center;" colspan="9"><b>Total Wash: {{ $data['total_wash'] > 0 ? number_format($data['total_wash'],4,'.','') : '0' }}</b></td>
                            <td style="text-align: right;" colspan="9"><b>Total Fob: {{ $data['total_fob'] > 0 ? number_format($data['total_fob'],4,'.','') : '0' }}</b></td>
                        </tr>

                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">SL</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Month</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Order Unit</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Prod Unit</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Buyer</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Brand</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Buyer Contract</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Style</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Sales&nbsp;Contract</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Invoice No</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">File&nbsp;Number</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Order NO.</th>
                            <!-- <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Production Unit</th> -->
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">PO&nbsp;Vendor&nbsp;Code</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">PO Ex Fty</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Actual Ex Fty</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Ex-fty&nbsp;date<br>(7&nbsp;days&nbsp;earlier)</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Color Name</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">PO NO.</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Country</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">DC&nbsp;Code&nbsp;/&nbsp;Plant</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Ship&nbsp;Mode</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">PO Qty</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Color Qty</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Carton Qty</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Carton Size</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;background-color:yellow;">Carton and Qty Status</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Total Carton</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">CBM</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Unit&nbsp;Price</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Remarks</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold; background-color:yellow;">D8 With Pack and Hold</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold; background-color:yellow;">Shipment Priority</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Seller</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Pre Recycled</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Storage Location</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">final inspection date</th>

                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">TOD</th>

                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Year</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Mill&nbsp;Name</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Article</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Garment Description</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Mill&nbsp;Country</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Season&nbsp;Code</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">RFID&nbsp;Requirement</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Hanger&nbsp;Status</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Inco&nbsp;Term</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Tier&nbsp;Position</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">Sent&nbsp;Date</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">PO&nbsp;Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($data['report']))
                        @foreach ($data['report'] as $key => $item)
                        <tr>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $key+1 }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->order_month}}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->unit }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->prod_unit }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->buyer }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->brand }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->buyer_contract }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->style }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->lc_contract_no }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->invoice_no }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->file_no }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->order_no }}</td>
                            <!-- <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->unit }}</td> -->
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->vendor_code }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->po_ex_fty }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->ex_factory_date }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->priority_flag == '0' ? $item->ex_fty_date : '' }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->color_name }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->po_no }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->country }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->dc_code_plant }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->ship_mode }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->po_qty }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->color_qty }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->carton_qty }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->carton_size }}</td>
                            @if($item->carton_status == 2)
                            <td style="border:1px solid #ccc !important;text-align:center; background-color:yellow;">Not OK</td>
                            @else
                            <td style="border:1px solid #ccc !important;text-align:center;">OK</td>
                            @endif
                            @php
                                $totalCarton = ($item->carton_qty > 0 && $item->po_qty > 0)
                                    ? round($item->po_qty / $item->carton_qty)
                                    : 0;

                                $cbm = 0;
                                $rawCartonSize = strtolower(trim($item->carton_size));

                                // Remove prefixes like rs, ra, rs-, ra-, rs*, ra* to get numeric size
                                // We'll check prefix separately for condition then remove prefix for numeric size
                                if (str_starts_with($rawCartonSize, 'rs')) {
                                    $prefix = 'rs';
                                } elseif (str_starts_with($rawCartonSize, 'ra')) {
                                    $prefix = 'ra';
                                } else {
                                    $prefix = '';
                                }

                                // Remove any prefix plus possible - or * after prefix to get the size number
                                $sizeValue = preg_replace('/^(rs|ra)([-*])?/', '', $rawCartonSize);

                                $cntSize = is_numeric($sizeValue) ? abs((float)$sizeValue) : 0;

                                if ($totalCarton > 0 && $cntSize > 0) {
                                    if ($prefix === 'rs') {
                                        $cbm = round((24 * 16 * $cntSize * $totalCarton) / 61027.318, 2);
                                    } elseif ($prefix === 'ra') {
                                        $cbm = round((22 * 164.5 * ($cntSize + 0.125) * $totalCarton) / 61027.318, 2);
                                    } else {
                                        $cbm = 0;
                                    }
                                }
                            @endphp

                            <td style="border:1px solid #ccc !important;text-align:center;">
                                {{ $totalCarton }}
                            </td>
                            <td style="border:1px solid #ccc !important;text-align:center;">
                                {{ $cbm }}
                            </td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->unit_price_po }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->comments}}</td>
                            @if($item->priority_flag == '1')
                            <td style="border:1px solid #ccc !important;text-align:center;background-color: green;">{{ $item->priority_flag == '1'?'Yes':'No' }}</td>
                            @else
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->priority_flag == '1'?'Yes':'No' }}</td>
                            @endif
                            @if($item->ship_priority_flag == '1')
                            <td style="border:1px solid #ccc !important;text-align:center;background-color: green;">{{ $item->ship_priority_flag == '1'?'HOT':'Regular' }}</td>
                            @else
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->ship_priority_flag == '1'?'HOT':'Regular' }}</td>
                            @endif
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->seller }}</td>
                            @if($item->re_cycle_flag == '1')
                            <td style="border:1px solid #ccc !important;text-align:center;background-color: green;">{{ $item->re_cycle_flag == '1'?'Pre Recycled':'No' }}</td>
                            @else
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->re_cycle_flag == '1'?'Pre Recycled':'No' }}</td>
                            @endif
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->b_id == 49 ? ($item->country_address ? explode(",",$item->country_address)[1] : '') : '' }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->final_inspection_date }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->tod }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->order_year}}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->sup_name  }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->article }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->stl_garment_description }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->cnt_name }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->season_code }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->rfid_requirement == 1 ? 'Yes' : ($item->rfid_requirement == 0 ? 'No' : $item->rfid_requirement) }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->hanger_status == 1 ? 'Yes' : 'No' }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->inco_term }}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;"></td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->sent_date}}</td>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->po_type}}</td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
