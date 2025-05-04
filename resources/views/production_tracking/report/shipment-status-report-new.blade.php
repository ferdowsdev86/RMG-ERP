<style>
    table,
    th,
    td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>
<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
                <tr class="text-center">
                    <td colspan="6" style="text-align: center; font-weight: bold; border: 1px solid black;"><h3>{{ $heading }}</h3></td>
                </tr>
            </thead>
            <thead>
                <tr class="sticky-head">
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">SL.No</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Buyer</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Today Shipment</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Total Shipment</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Short</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Excess</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Average</th>
                </tr>
            </thead>
            <tbody>
            <tr>
                <th colspan="6">
                    <strong> {{ "Regular" }} </strong>
                </th>
            </tr>
            <?php   $data = $dailyProductionStatusData->getData()->value; ?>
            @foreach ($data->regular as $key =>$floorData)
                <tr>
                    <td style="border: 1px solid black; text-align: center;">{{ $key+1 }}</td>
                    <td style="border: 1px solid black; text-align: center;">{{ $floorData->b_shortname ?? '' }}</td>
                    <td style="border: 1px solid black; text-align: center;">{{ $floorData->today_shipment_qty ?? '' }}</td>
                    <td style="border: 1px solid black; text-align: center;">{{ $floorData->shipment_qty ?? '' }}</td>
                    <td style="border: 1px solid black; text-align: center;">{{ $floorData->short_qty ?? '' }}</td>
                    <td style="border: 1px solid black; text-align: center;">{{ $floorData->excess_qty ?? '' }}</td>
                    <td style="border: 1px solid black; text-align: center;">{{ $floorData->average_qty ?? '' }}</td>
                </tr>
            @endforeach
                <tr style="background: #212529b8;">
                    <th style="font-weight: 700;background: #ceebee; border: 1px solid black; text-align: center;" colspan="2">Total</th>
                    <th style="font-weight: 700;background: #ceebee; border: 1px solid black;" class="text-center">{{ $data->regularTotal->totalTodayShipmentQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee; border: 1px solid black;" class="text-center">{{ $data->regularTotal->shipmentQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee; border: 1px solid black;" class="text-center">{{ $data->regularTotal->shortQty ?? 0  }}</th>
                    <th style="font-weight: 700;background: #ceebee; border: 1px solid black;" class="text-center">{{ $data->regularTotal->excessQty ?? 0  }}</th>
                    <th style="font-weight: 700;background: #ceebee; border: 1px solid black;" class="text-center">{{ $data->regularTotal->averageQty ?? 0  }}</th>
                </tr>
                <tr>
                    <th colspan="6" style="border: 1px solid black; text-align: center;">
                    <strong> {{ "Sub Contract" }}</strong>
                    </th>
                </tr>
                @foreach ($data->subContract as $key =>$floorData)
                <tr>
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $key+1 }}</td>
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $floorData->b_shortname ?? '' }}</td>
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $floorData->today_shipment_qty ?? '' }}</td>
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $floorData->shipment_qty ?? '' }}</td>
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $floorData->short_qty ?? '' }}</td>
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $floorData->excess_qty ?? '' }}</td>
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $floorData->average_qty ?? '' }}</td>
                </tr>
                @endforeach
                <tr style="background: #212529b8;">
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" colspan="2">Total</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->subContractTotal->totalTodayShipmentQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->subContractTotal->shipmentQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->subContractTotal->shortQty ?? 0  }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->subContractTotal->excessQty ?? 0  }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->subContractTotal->averageQty ?? 0  }}</th>
                </tr>
                <tr style="background: #212529b8;">
                    <th style="font-weight: 700;background: #b3f7ff96;border: 1px solid black; text-align: center;" colspan="2">Grand Total</th>
                    <th style="font-weight: 700;background: #b3f7ff96;border: 1px solid black; text-align: center;" class="text-center">{{ $data->regularTotal->totalTodayShipmentQty ?? 0 + $data->subContractTotal->totalTodayShipmentQty ?? 0}}</th>
                    <th style="font-weight: 700;background: #b3f7ff96;border: 1px solid black; text-align: center;" class="text-center">{{ $data->regularTotal->shipmentQty ?? 0 +  $data->subContractTotal->shipmentQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #b3f7ff96;border: 1px solid black; text-align: center;" class="text-center">{{ $data->regularTotal->shortQty ?? 0 + $data->subContractTotal->shortQty ?? 0  }}</th>
                    <th style="font-weight: 700;background: #b3f7ff96;border: 1px solid black; text-align: center;" class="text-center">{{ $data->regularTotal->excessQty ?? 0 + $data->subContractTotal->excessQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #b3f7ff96;border: 1px solid black; text-align: center;" class="text-center">{{ $data->regularTotal->averageQty ?? 0  + $data->subContractTotal->averageQty ?? 0 }}</th>
                </tr>
            </tbody>
        </table>

        <table class="table table-bordered table-hover table-fixed table-head item-table-head table-quick table-sm" id="reportTable">
            <thead>
                <tr class="sticky-head">
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">SL.No</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Buyer</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Shipment Plan Qty</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Shipment <br>Done Qty</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Waiting For  Shipment <br>(Pass Goods)</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Pass Goods + Ttl <br> Shipment</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Short</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Excess</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Average</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Balance Qty</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th colspan="10">
                        <strong> {{ "Regular" }} </strong>
                    </th>
                </tr>
                @foreach ($data->regular as $key => $floorData)
                <tr>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $key + 1 }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->b_shortname ?? '' }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->total_po_qty ?? 0 }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->shipment_qty ?? 0 }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->waiting_shipment_qty ?? 0 }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->pass_goods_shipment_qty ?? 0 }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->short_qty ?? 0 }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->excess_qty ?? 0 }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->average_qty ?? 0 }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->balance_qty ?? 0 }}</td>
                </tr>
                @endforeach
                <tr style="background: #212529b8;">
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" colspan="2">Total</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->regularTotal->totalPoQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->regularTotal->shipmentQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->regularTotal->waitingShipmentQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->regularTotal->passGoodsShipmentQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->regularTotal->shortQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->regularTotal->excessQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->regularTotal->averageQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->regularTotal->balanceQty ?? 0 }}</th>
                </tr>
                
                <tr>
                    <th colspan="10">
                       <strong> {{ "Sub Contract" }}</strong>
                    </th>
                </tr>

                @foreach ($data->subContract as $key => $floorData)
                <tr>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $key + 1 }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->b_shortname ?? '' }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->total_po_qty ?? 0 }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->shipment_qty ?? 0 }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->waiting_shipment_qty ?? 0 }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->pass_goods_shipment_qty ?? 0 }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->short_qty ?? 0 }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->excess_qty ?? 0 }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->average_qty ?? 0 }}</td>
                    <td style="text-align: center; font-weight: 700;border: 1px solid black; text-align: center;">{{ $floorData->balance_qty ?? 0 }}</td>
                </tr>
                @endforeach
                <tr style="background: #212529b8;">
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" colspan="2">Total</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->subContractTotal->totalPoQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->subContractTotal->shipmentQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->subContractTotal->waitingShipmentQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->subContractTotal->passGoodsShipmentQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->subContractTotal->shortQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->subContractTotal->excessQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->subContractTotal->averageQty ?? 0 }}</th>
                    <th style="font-weight: 700;background: #ceebee;border: 1px solid black; text-align: center;" class="text-center">{{ $data->subContractTotal->balanceQty ?? 0 }}</th>
                </tr>
                
                <tr style="background: #212529b8;">
                    <th style="font-weight: 700;background: #b3f7ff96;border: 1px solid black; text-align: center;" colspan="2">Grand Total</th>
                    <th style="font-weight: 700;background: #b3f7ff96;border: 1px solid black; text-align: center;" class="text-center">{{ ($data->regularTotal->totalPoQty ?? 0) + ($data->subContractTotal->totalPoQty ?? 0) }}</th>
                    <th style="font-weight: 700;background: #b3f7ff96;border: 1px solid black; text-align: center;" class="text-center">{{ ($data->regularTotal->shipmentQty ?? 0) + ($data->subContractTotal->shipmentQty ?? 0) }}</th>
                    <th style="font-weight: 700;background: #b3f7ff96;border: 1px solid black; text-align: center;" class="text-center">{{ ($data->regularTotal->waitingShipmentQty ?? 0) + ($data->subContractTotal->waitingShipmentQty ?? 0) }}</th>
                    <th style="font-weight: 700;background: #b3f7ff96;border: 1px solid black; text-align: center;" class="text-center">{{ ($data->regularTotal->passGoodsShipmentQty ?? 0) + ($data->subContractTotal->passGoodsShipmentQty ?? 0) }}</th>
                    <th style="font-weight: 700;background: #b3f7ff96;border: 1px solid black; text-align: center;" class="text-center">{{ ($data->regularTotal->shortQty ?? 0) + ($data->subContractTotal->shortQty ?? 0) }}</th>
                    <th style="font-weight: 700;background: #b3f7ff96;border: 1px solid black; text-align: center;" class="text-center">{{ ($data->regularTotal->excessQty ?? 0) + ($data->subContractTotal->excessQty ?? 0) }}</th>
                    <th style="font-weight: 700;background: #b3f7ff96;border: 1px solid black; text-align: center;" class="text-center">{{ ($data->regularTotal->averageQty ?? 0) + ($data->subContractTotal->averageQty ?? 0) }}</th>
                    <th style="font-weight: 700;background: #b3f7ff96;border: 1px solid black; text-align: center;" class="text-center">{{ ($data->regularTotal->balanceQty ?? 0) + ($data->subContractTotal->balanceQty ?? 0) }}</th>
                </tr>
                
            </tbody>
        </table>

    </div>
</div>
