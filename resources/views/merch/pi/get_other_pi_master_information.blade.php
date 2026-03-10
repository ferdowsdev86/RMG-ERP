<div class="row fs-10">

    <div class="col-md-12">
        <table class="table table-bordered" style="width:100%;">
                <tr>
                    <td><b>Unit:</b></td>
                    <td>{{$pIMaster->first()->hr_unit_name??''}}</td>
                    <td><b>Sales Contract No:</b></td>
                    <td>{{$pIMaster->first()->lc_contract_no??''}}</td>

                </tr>

                <tr>
                    <td><b>Buyer </b></td>
                    <td>{{ $pIMaster->first()->b_name??'' }}</td>
                    <td><b>File No:</b></td>
                    <td>{{$pIMaster->first()->file_no??''}}</td>
                </tr>
                <tr>
                    <td><b>Supplier:</b></td>
                    <td>{{ $pIMaster->first()->sup_name??''}}</td>
                    <td><b>Booking No:</b></td>
                    <td>{{ $booking_no??'' }}</td>


                </tr>

                <tr>
                    <td><b>Style:</b></td>
                    <td>{{ $stl_no??'' }}</td>

                    <td><b>PI No:</b></td>
                    <td>{{ $pIMaster->first()->pi_no??'' }}</td>
                </tr>
                <tr>
                    <td><b>Season</b></td>
                    <td>{{ $season??'' }}</td>
                    <td><b>Pi Quantity</b></td>
                    <td>{{ $pIMaster->first()->total_pi_qty??'' }}</td>

                </tr>
                <tr>
                    <td><b>Garment Qty:</b></td>
                    <td>{{ $greige_order_qty??'' }}</td>


                    <td><b>Pi Value:</b></td>
                    <td>
                        @if($pIMaster->first()->pi_type == 5 && $pIMaster->first()->pi_lc_portion > 0)
                            @if($pIMaster->first()->pi_lc_portion > 0)
                                {{ $pIMaster->first()->pi_lc_portion }}
                            @else
                                {{ $pIMaster->first()->total_pi_value + $pIMaster->first()->freight_charge }}
                            @endif
                        @else
                            {{ $pIMaster->first()->total_pi_value + $pIMaster->first()->freight_charge ?? '' }}
                        @endif
                    </td>

                </tr>
                <tr>
                    <td><b>Garment Ex factory</b></td>
                    <td>{{ $garment_exfactory_date != ''?date('d-M-y',strtotime($garment_exfactory_date??'')):'' }}</td>
                    <td><b>PI Date</b></td>
                    <td>{{ date('d-M-y',strtotime($pIMaster->first()->pi_date??'')) }}</td>

                </tr>
                @if(isset($pIMaster->first()->block_pi_id))
                    <tr>
                        <td><b>BlocK PI NO</b></td>
                        <td>{{ $block_pi_info->pi_no }}</td>
                        <td><b>BlocK PI VALUE</b></td>
                        <td>{{ $block_pi_info->total_pi_value }}</td>
                    </tr>
                @endif
                @if(isset($pIMaster->first()->block_status) && $pIMaster->first()->block_status==1)
                    <tr>
                        <td><b>BlocK VALUE</b></td>
                        <td>{{ $pIMaster->first()->total_pi_value }}</td>
                        <td><b>BlocK REMAINING VALUE</b></td>
                        <td>{{ $pIMaster->first()->block_remaining_value }}</td>
                    </tr>
                    <tr>
                        <td><b>Orders</b></td>
                        <td colspan="3">{{ $pi_ref_no }}</td>
                    </tr>
                    <tr>
                        <td><b>Items</b></td>
                        <td colspan="3">{{ $item_name }}</td>
                    </tr>
                @endif
                <tr>
                    <td><b>Last Shipment Date</b></td>
                    <td>{{ $pIMaster->first()->last_shipment_date}}</td>
                    <td><b>HS CODE</b></td>
                    <td>{{ $pIMaster->first()->hs_code }}</td>
                </tr>
                <tr>
                    <td><b>Management Status</b></td>
                    <td>{{ $pIMaster->first()->management_approval_status == 0 ? 'Pending' : ($pIMaster->first()->management_approval_status == 2 ? 'Rejected' : 'Approved') }}</td>
                    <td><b>Management Comments</b></td>
                    <td>{{ $pIMaster->first()->management_reject_reason }}</td>
                </tr>
                @if (isset($reportType) && ($reportType == 'Zipper' || $reportType == 'Thread') && isset($piOrders) && count($piOrders) > 0)
                <tr>
                    <td><b>Orders</b></td>
                    <td colspan="{{ $reportType == 'Thread' ? 1 : 3}}">
                        @foreach ($piOrders as $order)
                            <span class="badge badge-info pi_order comma-separator" id="pi_{{ $order['id'] }}" data-pi-id="{{ $order['id'] }}"
                                style="cursor: pointer; font-size: 14px;" class="mr-2">{{ $order['order'] }}</span>
                        @endforeach
                    </td>
                    @if($reportType == 'Thread')
                    <td><b>Notify Unit</b></td>
                    <td>{{$pIMaster->first()->notify_unit}}</td>
                    @endif
                </tr>
                @endif
        </table>
    </div>
</div>
