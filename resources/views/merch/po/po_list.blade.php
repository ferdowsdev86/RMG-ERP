<div class="panel panel-info">
    <div class="panel-body">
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
                        $country = $country[$po->po_delivery_country]->cnt_name ?? '';
                        $remarks = $po->remarks ? '-' . $po->remarks : '';
                        echo $country . $remarks;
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
    </div>
</div>