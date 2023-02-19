<style>
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>
<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
            <tr class="text-center">
                <td colspan="12" style="text-align: center; font-weight: bold;"><h1>Daily Production</h1></td>
            </tr>
            </thead>
            <thead>
            <tr class="text-center">
                @if(isset($filterHeader['SL']) && $filterHeader['SL']->first()->checked)
                    <th style="text-align: center;font-weight: bold;">SL</th>
                @endif
                @if(isset($filterHeader['Unit Name']) && $filterHeader['Unit Name']->first()->checked)
                    <th style="text-align: center;font-weight: bold;">Unit</th>
                @endif
                @if(isset($filterHeader['Floor']) && $filterHeader['Floor']->first()->checked)
                    <th style="text-align: center;font-weight: bold;">Floor</th>
                @endif
                @if(isset($filterHeader['Lines']) && $filterHeader['Lines']->first()->checked)
                    <th style="text-align: center;font-weight: bold;">Lines</th>
                @endif
                @if(isset($filterHeader['Production Date']) && $filterHeader['Production Date']->first()->checked)
                    <th style="text-align: center;font-weight: bold;">Production Date</th>
                @endif
                @if(isset($filterHeader['Production Qty']) && $filterHeader['Production Qty']->first()->checked)
                    <th style="text-align: center;font-weight: bold;">Qty</th>
                @endif
                @if(isset($filterHeader['Operation Type']) && $filterHeader['Operation Type']->first()->checked)
                    <th style="text-align: center;font-weight: bold;">Operation Type</th>
                @endif
                @if(isset($filterHeader['Status']) && $filterHeader['Status']->first()->checked)
                    <th style="text-align: center;font-weight: bold;">Status</th>
                @endif
                @if(isset($filterHeader['Style']) && $filterHeader['Style']->first()->checked)
                    <th style="text-align: center;font-weight: bold;">Style</th>
                @endif
                @if(isset($filterHeader['Order']) && $filterHeader['Order']->first()->checked)
                    <th style="text-align: center;font-weight: bold;">Order No</th>
                @endif
                @if(isset($filterHeader['PO No']) && $filterHeader['PO No']->first()->checked)
                    <th style="text-align: center;font-weight: bold;">PO No</th>
                @endif
                @if(isset($filterHeader['Color']) && $filterHeader['Color']->first()->checked)
                    <th style="text-align: center;font-weight: bold;">Color</th>
                @endif
            </tr>
            </thead>
            <tbody>
            @php
                $totalQty = 0;
            @endphp

            @foreach($dailyProductionExcelData as $key => $singleProductionExcelData)
                @php $totalQty += (int) $singleProductionExcelData->prod_qty ?? 0 @endphp
                <tr class="text-center">
                    @if(isset($filterHeader['SL']) && $filterHeader['SL']->first()->checked)
                        <td style="text-align: center;">{{ $loop->iteration }}</td>
                    @endif
                    @if(isset($filterHeader['Unit Name']) && $filterHeader['Unit Name']->first()->checked)
                        <td style="text-align: center;">{{ $singleProductionExcelData->unit->hr_unit_short_name ?? '' }}</td>
                    @endif
                    @if(isset($filterHeader['Floor']) && $filterHeader['Floor']->first()->checked)
                        <td style="text-align: center;">{{ $singleProductionExcelData->dailyLineTarget->floor->hr_floor_name ?? '' }}</td>
                    @endif
                    @if(isset($filterHeader['Lines']) && $filterHeader['Lines']->first()->checked)
                        <td style="text-align: center;">{{ $singleProductionExcelData->dailyLineTarget->line->hr_line_name ?? '' }}</td>
                    @endif
                    @if(isset($filterHeader['Production Date']) && $filterHeader['Production Date']->first()->checked)
                        <td style="text-align: center;">{{ $singleProductionExcelData->dailyLineTarget->production_date ?? '' }}</td>
                    @endif
                    @if(isset($filterHeader['Production Qty']) && $filterHeader['Production Qty']->first()->checked)
                        <td style="text-align: center;">{{ $singleProductionExcelData->prod_qty ?? 0 }}</td>
                    @endif
                    @if(isset($filterHeader['Operation Type']) && $filterHeader['Operation Type']->first()->checked)
                        <td style="text-align: center;">{{ $singleProductionExcelData->operationType->opr_name ?? '' }}</td>
                    @endif
                    @if(isset($filterHeader['Status']) && $filterHeader['Status']->first()->checked)
                        <td style="text-align: center;">{{ $singleProductionExcelData->status ?? '' }}</td>
                    @endif
                    @if(isset($filterHeader['Style']) && $filterHeader['Style']->first()->checked)
                        <td style="text-align: center;">{{ $singleProductionExcelData->style->stl_no ?? '' }}</td>
                    @endif
                    @if(isset($filterHeader['Order']) && $filterHeader['Order']->first()->checked)
                        <td style="text-align: center;">{{ $singleProductionExcelData->order->order_code ?? '' }}</td>
                    @endif
                    @if(isset($filterHeader['PO No']) && $filterHeader['PO No']->first()->checked)
                        <td style="text-align: center;">{{ $singleProductionExcelData->purchaseOrder->po_no ?? '' }}</td>
                    @endif
                    @if(isset($filterHeader['Color']) && $filterHeader['Color']->first()->checked)
                        <td style="text-align: center;">{{ $singleProductionExcelData->materialColor->clr_name ?? '' }}</td>
                    @endif
                </tr>
            @endforeach

            <tr class="text-center">
                @if(isset($filterHeader['SL']) && $filterHeader['SL']->first()->checked)
                    <th style="text-align: center;font-weight: bold;"></th>
                @endif
                @if(isset($filterHeader['Unit Name']) && $filterHeader['Unit Name']->first()->checked)
                    <th style="text-align: center;font-weight: bold;"></th>
                @endif
                @if(isset($filterHeader['Floor']) && $filterHeader['Floor']->first()->checked)
                    <th style="text-align: center;font-weight: bold;"></th>
                @endif
                @if(isset($filterHeader['Lines']) && $filterHeader['Lines']->first()->checked)
                    <th style="text-align: center;font-weight: bold;"></th>
                @endif
                @if(isset($filterHeader['Production Date']) && $filterHeader['Production Date']->first()->checked)
                    <th style="text-align: center;font-weight: bold;">Total Production Qty</th>
                @endif
                @if(isset($filterHeader['Production Qty']) && $filterHeader['Production Qty']->first()->checked)
                    <th style="text-align: center;font-weight: bold;">{{ $totalQty }}</th>
                @endif
                @if(isset($filterHeader['Operation Type']) && $filterHeader['Operation Type']->first()->checked)
                    <th style="text-align: center;font-weight: bold;"></th>
                @endif
                @if(isset($filterHeader['Status']) && $filterHeader['Status']->first()->checked)
                    <th style="text-align: center;font-weight: bold;"></th>
                @endif
                @if(isset($filterHeader['Style']) && $filterHeader['Style']->first()->checked)
                    <th style="text-align: center;font-weight: bold;"></th>
                @endif
                @if(isset($filterHeader['Order']) && $filterHeader['Order']->first()->checked)
                    <th style="text-align: center;font-weight: bold;"></th>
                @endif
                @if(isset($filterHeader['PO No']) && $filterHeader['PO No']->first()->checked)
                    <th style="text-align: center;font-weight: bold;"></th>
                @endif
                @if(isset($filterHeader['Color']) && $filterHeader['Color']->first()->checked)
                    <th style="text-align: center;font-weight: bold;"></th>
                @endif
            </tr>
            </tbody>
        </table>
    </div>
</div>
