<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">

                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                        <tr>
                            <td colspan="10" style="margin:4px 10px; font-weight: bold; text-align: center; ">EXPORT PROCEEDS REALISATION CERTIFICATE AGAINST DIRECT EXPORTS {{$file[0]}}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>SL</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>ELCNO</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>EXPNO</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>EXPDT</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>INVNO</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>INVDT</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>VALUE</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>RAM</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>RDT</b></th>
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>BILLNO</b></th>
                        </tr>
                    </thead>
                    <tbody>
                    @if(collect($data)->count() > 0)
                        @foreach($data as $key => $d)
                    <tr>
                                <td style="border:1px solid #ccc !important;text-align:center;">{{$key+1}}</td>
                                <td style="border:1px solid #ccc !important;text-align:center;">{{$d->elc_no}}</td>
                                <td style="border:1px solid #ccc !important;text-align:center;">{{$d->exp_no}}</td>
                                <td style="border:1px solid #ccc !important;text-align:center;">{{$d->exp_date}}</td>
                                <td style="border:1px solid #ccc !important;text-align:center;">{{$d->invoice_no}}</td>
                                <td style="border:1px solid #ccc !important;text-align:center;">{{$d->invoice_date}}</td>
                                <td style="border:1px solid #ccc !important;text-align:center;">{{$d->invoice_value}}</td>
                                <td style="border:1px solid #ccc !important;text-align:center;">{{$d->rim_value}}</td>
                                <td style="border:1px solid #ccc !important;text-align:center;">{{$d->rdt}}</td>
                                <td style="border:1px solid #ccc !important;text-align:center;">{{$d->bank_bill_no}}</td>
                    </tr>
                    @endforeach
                    @endif
                   
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
