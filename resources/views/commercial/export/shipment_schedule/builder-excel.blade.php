<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">

                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">

                        <tr>
                            <td colspan="18" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;font-weight:bold;">Shipment Schedule</h4> </td>
                        </tr>
                        <tr>
                            <td style="text-align: left;" colspan="9">
                            <b>Sent By:</b>{{ $data['sent_by'] }}
                            </td>
                            <td style="text-align: right;" colspan="9">
                            <b>Sent Date:</b>{{ $data['sent_date'] }}
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: left;" colspan="5"><b>Unit: {{ $data['unit'] }}</b></td>
                            <td style="text-align: center;" colspan="4"><b>Total PO Qty: {{ $data['total_po_qty'] }}</b></td>
                            <td style="text-align: center;" colspan="3"><b>Total CM: {{ $data['total_cm'] > 0 ? number_format($data['total_cm'],4,'.','') : '0' }}</b></td>
                            <td style="text-align: center;" colspan="3"><b>Total Wash: {{ $data['total_wash'] > 0 ? number_format($data['total_wash'],4,'.','') : '0' }}</b></td>
                            <td style="text-align: right;" colspan="3"><b>Total Fob: {{ $data['total_fob'] > 0 ? number_format($data['total_fob'],4,'.','') : '0' }}</b></td>
                        </tr>
                        
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">SL</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">unit</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">order no</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">buyer</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">brand</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">style</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">po no</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">country</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">po qty</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">color name</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">color qty</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">final inspection date</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">po ex fty</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">tod</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">cm</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">wash cm</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">fob</th>
                            <th style="border:1px solid #ccc !important;text-transform: capitalize;text-align:center;font-weight:bold;">smv</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($data['report']))
                        @foreach ($data['report'] as $key => $item)
                        <tr>
                            <td style="border:1px solid #ccc !important;text-align:center;">{{ $key+1 }}</td>
                        <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->unit }}</td>
                        <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->order_no }}</td>
                        <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->buyer }}</td>
                        <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->brand }}</td>
                        <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->style }}</td>
                        <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->po_no }}</td>
                        <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->country }}</td>
                        <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->po_qty }}</td>
                        <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->color_name }}</td>
                        <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->color_qty }}</td>
                        <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->final_inspection_date }}</td>
                        <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->po_ex_fty }}</td>
                        <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->tod }}</td>
                        <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->cm }}</td>
                        <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->wash }}</td>
                        <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->fob }}</td>
                        <td style="border:1px solid #ccc !important;text-align:center;">{{ $item->smv }}</td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
