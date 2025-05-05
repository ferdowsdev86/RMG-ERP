<style>
    table,
    th,
    td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>
<div class="row fs-10 m-0">
    <?php   $tableData = $dailyProductionStatusData->getData();  ?>
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered table-head item-table-head table-quick table-sm" id="reportTable">
            <tbody>
                <tr>
                    <th colspan="8">
                        <h5 style="margin: 4px 10px; font-weight: 500; color: black;">
                            <strong>{{ $tableData->sumaryName ?? '' }}</strong>
                        </h5>
                    </th>
                </tr>
                <tr>
                    @php
                        $headerStyle = 'vertical-align: middle; font-weight: 700;, text-align: center; border: 1px solid black;  background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: black;';
                        $tdStyle = 'vertical-align: middle; text-align: center; border: 1px solid black;  background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: black;';
                    @endphp
                    <th style="{{ $headerStyle }}">SL.No</th>
                    <th style="{{ $headerStyle }}">Buyer</th>
                    <th style="{{ $headerStyle }}">Ord Qty</th>
                    <th style="{{ $headerStyle }}">Sewing Done Qty</th>
                    <th style="{{ $headerStyle }}">Sewing Balance</th>
                    <th style="{{ $headerStyle }}">Wash WIP</th>
                    <th style="{{ $headerStyle }}">Finishing Done</th>
                    <th style="{{ $headerStyle }}">Finishing Balance</th>
                </tr>

                @foreach($tableData->sumaryData as $key => $data)
                <tr>
                    <td style="{{ $tdStyle }}">{{ $key + 1 }}</td>
                    <td style="{{ $tdStyle }}">{{ $data->b_name ?? '' }}</td>
                    <td style="{{ $tdStyle }}">{{ $data->ord_qty ?? 0 }}</td>
                    <td style="{{ $tdStyle }}">{{ $data->sewing_done_qty ?? 0 }}</td>
                    <td style="{{ $tdStyle }}">{{ $data->sewing_balance ?? 0 }}</td>
                    <td style="{{ $tdStyle }}">{{ $data->wash_wip ?? 0 }}</td>
                    <td style="{{ $tdStyle }}">{{ $data->finishing_done ?? 0 }}</td>
                    <td style="{{ $tdStyle }}">{{ $data->finishing_balance ?? 0 }}</td>
                </tr>
                @endforeach

                <tr>
                    <th colspan="2" style="text-align: center; border: 1px solid black; font-weight: 700; background: #b3f7ff96; color: black;">Total</th>
                    <th style="text-align: center; border: 1px solid black;  font-weight: 700; background: #b3f7ff96; color: black;">{{ $tableData->totalSumaryData->ord_qty ?? 0 }}</th>
                    <th style="text-align: center; border: 1px solid black;  font-weight: 700; background: #b3f7ff96; color: black;">{{ $tableData->totalSumaryData->sewing_done_qty ?? 0 }}</th>
                    <th style="text-align: center; border: 1px solid black;  font-weight: 700; background: #b3f7ff96; color: black;">{{ $tableData->totalSumaryData->sewing_balance ?? 0 }}</th>
                    <th style="text-align: center; border: 1px solid black;  font-weight: 700; background: #b3f7ff96; color: black;">{{ $tableData->totalSumaryData->wash_wip ?? 0 }}</th>
                    <th style="text-align: center; border: 1px solid black;  font-weight: 700; background: #b3f7ff96; color: black;">{{ $tableData->totalSumaryData->finishing_done ?? 0 }}</th>
                    <th style="text-align: center; border: 1px solid black;  font-weight: 700; background: #b3f7ff96; color: black;">{{ $tableData->totalSumaryData->finishing_balance ?? 0 }}</th>
                </tr>

                <tr><td colspan="9"><hr></td></tr>

                @foreach($tableData->weeklyReportData as $weekly)
                <tr>
                    <th colspan="8">
                        <h5 style="margin: 4px 10px; font-weight: 500; color: black;"><strong>{{ $weekly->name ?? '' }}</strong></h5>
                    </th>
                </tr>
                <tr>
                    <th style="{{ $headerStyle }}">SL.No</th>
                    <th style="{{ $headerStyle }}">Buyer</th>
                    <th style="{{ $headerStyle }}">Ord Qty</th>
                    <th style="{{ $headerStyle }}">Sewing Done Qty</th>
                    <th style="{{ $headerStyle }}">Sewing Balance</th>
                    <th style="{{ $headerStyle }}">Wash WIP</th>
                    <th style="{{ $headerStyle }}">Finishing Done</th>
                    <th style="{{ $headerStyle }}">Finishing Balance</th>
                </tr>
                @foreach($weekly->data as $key => $data)
                <tr>
                    <td style="{{ $tdStyle }}">{{ $key + 1 }}</td>
                    <td style="{{ $tdStyle }}">{{ $data->b_name ?? '' }}</td>
                    <td style="{{ $tdStyle }}">{{ $data->ord_qty ?? 0 }}</td>
                    <td style="{{ $tdStyle }}">{{ $data->sewing_done_qty ?? 0 }}</td>
                    <td style="{{ $tdStyle }}">{{ $data->sewing_balance ?? 0 }}</td>
                    <td style="{{ $tdStyle }}">{{ $data->wash_wip ?? 0 }}</td>
                    <td style="{{ $tdStyle }}">{{ $data->finishing_done ?? 0 }}</td>
                    <td style="{{ $tdStyle }}">{{ $data->finishing_balance ?? 0 }}</td>
                </tr>
                @endforeach
                <tr>
                    <th colspan="2" style="text-align: center; font-weight: 700; background: #b3f7ff96; color: black;">Total</th>
                    <th style="text-align: center; border: 1px solid black;  font-weight: 700; background: #b3f7ff96; color: black;">{{ $weekly->total->ord_qty ?? 0 }}</th>
                    <th style="text-align: center; border: 1px solid black;  font-weight: 700; background: #b3f7ff96; color: black;">{{ $weekly->total->sewing_done_qty ?? 0 }}</th>
                    <th style="text-align: center; border: 1px solid black;  font-weight: 700; background: #b3f7ff96; color: black;">{{ $weekly->total->sewing_balance ?? 0 }}</th>
                    <th style="text-align: center; border: 1px solid black;  font-weight: 700; background: #b3f7ff96; color: black;">{{ $weekly->total->wash_wip ?? 0 }}</th>
                    <th style="text-align: center; border: 1px solid black;  font-weight: 700; background: #b3f7ff96; color: black;">{{ $weekly->total->finishing_done ?? 0 }}</th>
                    <th style="text-align: center; border: 1px solid black;  font-weight: 700; background: #b3f7ff96; color: black;">{{ $weekly->total->finishing_balance ?? 0 }}</th>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
