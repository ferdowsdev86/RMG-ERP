
<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive pt-0">
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
                <tr class="text-center">
                    <th colspan="13" style="text-align: center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 26px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$headerData['unit_name']}}</th>
                </tr>
                <tr class="text-center">
                    <th colspan="13" style="text-align: center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 18px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">DAILY QUALITY REPORT FOR SEWING AND FINISHING</th>
                </tr>
            </thead>
        </table>
        <div style="page-break-after: always;">
            <table class="table table-bordered mb-0" style="width: 100% !important;border:1px solid #ccc;">
                <thead>
                    <tr class="text-center">
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Sl</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Date</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Line</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Buyer</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Style</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Item Description</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Front Output</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Back Output</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Assembly</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Line Inside</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Line Output</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Avg Total Quality Pass</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">AQL Audit Check Qty</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">No of AQL Audit</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Front Defects</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Back Defects</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Assembly Defects</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">End Line Inside Defects</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">End Line Output Defects</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Total Defects</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">AQL Audit Defects Qty</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">AQL Audit Fail</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Front Def %</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Back Def %</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Assembly Def %</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">EOL Inside Def %</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">EOL Output Def %</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Line DHU %</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">AQl Audit DHU %</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">AQl Fail %</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">AQl Pass %</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orderWiseReport as $order)
                        <tr>
                            <td>{{ $order->id}}</td>
                            <td>2</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                            <td>3</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>