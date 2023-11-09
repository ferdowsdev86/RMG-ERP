<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">
                    <table style="width: 100%; border: 1px solid #ccc; margin-bottom: 0; font-size: 14px; text-align: left;" border="1">
                        <tr>
                            <td colspan="13" style="font-size: 20px; font-weight: bold; text-align: center;"><h2 style="text-transform: capitalize;">VESSEL BOOKING REPORT</h2></td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width: 100%; border: 1px solid #ccc; margin-bottom: 0; font-size: 14px; text-align: left;" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size: 14px; text-align: center;">
                        <tr>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">SL</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">Unit</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">Buyer</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">Country</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">PO No</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">Ship Mode</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">PO Ex-factory Date</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">Good Handover Date</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">Shipping Name</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">Shipping Line</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">PO Qty</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">Booking No</th>
                            <th style="border: 1px solid #ccc !important; text-align: center; font-weight: bold;">Booking Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(!$vesselBooking->isEmpty()) @foreach($vesselBooking as $key => $item)
                        <tr>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $key+1 }}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->unit}}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->buyer}}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->country}}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->po->po_no}}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->ship_mode}}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->po_ex_fty}}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->vessel_booking->good_handover_date}}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->vessel_booking->shipping_name}}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->vessel_booking->shipping_line}}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->po->po_qty}}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->booking_no}}</td>
                            <td style="border: 1px solid #ccc !important; text-align: center;">{{ $item->booking_date}}</td>
                        </tr>
                        @endforeach @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
