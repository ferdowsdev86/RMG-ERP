<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">

                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                        <tr>
                            <td colspan="5" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4><b>Import Monitoring</b></h4> </td>
                        </tr>
                        @if(isset($data['date']))<tr><td colspan="5" style="margin:4px 10px; font-weight: bold; text-align: center; ">Date: {{ $data['date'] }}</td></tr>@endif
                    </table>

                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%;" border="1" cellpadding="5">
                    <tr>
                        <td style="text-align:center;"><b>ILC No.</b></td>
                        <td style="text-align:center;"><b>Buyer</b></td>
                        <td style="text-align:center;"><b>Bank</b></td>
                        <td style="text-align:center;"><b>File No.</b></td>
                        <td style="text-align:center;"><b>Supplier</b></td>
                        <td style="text-align:center;"><b>Item</b></td>
                        <td style="text-align:center;"><b>ILC Value</b></td>
                        <td style="text-align:center;"><b>Fabric Qty</b></td>
                        <td style="text-align:center;"><b>Consignment Value</b></td>
                        <td style="text-align:center;"><b>Bank Accpt. Value</b></td>
                    </tr>
                    @if (count($data['imports']) > 0)
                        @foreach ($data['imports'] as $value)
                            <tr>
                                <td>{{ $value->lc_number }}</td>
                                <td style="text-align:center;">{{ $value->buyer }}</td>
                                <td style="text-align:center;">{{ $value->bank }}</td>
                                <td style="text-align:center;">{{ $value->file_no }}</td>
                                <td>{{ $value->supplier }}</td>
                                <td style="text-align:center;">{{ $value->item }}</td>
                                <td style="text-align:right;">$ {{ number_format($value->lc_value,2,'.','') }}</td>
                                <td style="text-align:center;">{{ $value->fabric_qty }}</td>
                                <td style="text-align:right;">$ {{ number_format($value->consignment_value,2,'.','') }}</td>
                                <td style="text-align:right;">$ {{ number_format($value->acceptance_value,2,'.','') }}</td>
                            </tr>
                        @endforeach

                    @endif


                </table>
            </div>
        </div>
    </div>
</div>
