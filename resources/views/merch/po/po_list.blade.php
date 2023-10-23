<div class="panel panel-info">
    <div class="panel-body pt-0">
        <button class="pull-right btn btn-md btn-success" onclick="printMe('print-po-scan')"><i class="fa fa-print"></i> QR Code</button>
        <table class="table table-striped table-bordered">
            <thead>
                <tr class="success">
                    <th class="bg-primary" width="5%">SL.</th>
                    <th class="bg-primary" width="10%">Order No</th>
                    <th class="bg-primary" width="10%">Unit</th>
                    <th class="bg-primary" width="10%">Buyer</th>
                    <th class="bg-primary" width="10%">Style No</th>
                    <th class="bg-primary" width="10%">PO No</th>
                    <th class="bg-primary" width="10%">Color</th>
                    <th class="bg-primary" width="10%">Country</th>
                    <th class="bg-primary" width="10%">Qty.</th>
                    <th class="bg-primary" width="10%">Value</th>
                    <th class="bg-primary" width="10%">Ex-fty</th>
                </tr>
            </thead>
            <tbody>
                @php $i=0; @endphp
                @foreach($getPo as $po)
                <tr>
                    <td>{{ ++$i }}</td>
                    <td>{{ $po->order_code }}</td>
                    <td>{{ $unit[$po->unit_id]['hr_unit_short_name'] ?? '' }}</td>
                    <td>{{ $buyer[$po->mr_buyer_b_id]->b_shortname ?? '' }}</td>
                    <td>{{ $po->stl_no ?? '' }}</td>
                    <td>{{ $po->po_no ?? '' }}</td>
                    <td>{{ $color[$po->clr_id]->clr_name ?? '' }}</td>
                    <td>
                        @php
                        $countryName = $country[$po->po_delivery_country]->cnt_name;
                        $remarks = $po->remarks ? '-' . $po->remarks : '';
                        echo $countryName . $remarks;
                        @endphp
                    </td> 
                    <td> {{$po->po_qty }} </td> 
                    <td> {{$po->country_fob }} </td> 
                    <td>{{ custom_date_format($po->po_ex_fty) }}</td> 
                </tr>
                @endforeach
                @if(count($getPo) == 0)
                <tr>
                    <td colspan="11" class="text-center">No Data Found!</td>
                </tr>
                @endif
            </tbody>
        </table>
        @if(count($getPo) > 0)
        <div id="print-po-scan" class="hide">
            @foreach($getPo as $po)
            <div class="row justify-content-center" style="padding-bottom:65px;">
                <div class="col-4 p-3">
                    <p style="font-size:15px; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;margin-left:10px;">{{ $po->po_no }}</p>
                    @php
                        $data = 'ID%3A'.$po->po_id.'%0APO%3A%20'.$po->po_no.'%0AOrder%3A'.$po->order_code.'%0Astyle%3A'.$po->stl_no;
                        $url = "https://chart.googleapis.com/chart?cht=qr&chl=".$data."&chs=100x100&choe=UTF-8&chld=L|2";
                    @endphp
                    <img src="{{ $url }}" rel="nofollow" alt="qr code" style=" height: 100px;">
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>