<template>
    <div>
        <div class="row" v-if="$parent.loader">
            <div class="col">
                <div class="panel">
                    <div class="panel-body pt-5">
                        <div class="pageload report-section-fixed">
                            <div class="animationLoading">
                                <div id="container-loader">
                                    <div id="one"></div>
                                    <div id="two"></div>
                                    <div id="three"></div>
                                </div>
                                <div id="four"></div>
                                <div id="five"></div>
                                <div id="six"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else class="row">
            <div class="col-sm-12" id="printarea">
                <div class="panel">
                    <div class="panel-body" id="report-section">

                        <table class="table table-borderless table-sm table-header" style="width:100%;margin: 0;">
                            <tbody>
                                <tr>
                                    <td style="width:20%;text-align:left;border: 1px solid white;" colspan="2">
                                        <button type="button" class="btn btn-sm btn-warning hidden-print"
                                            @click="printReport()" data-toggle="tooltip" data-placement="top" title=""
                                            data-original-title="Print Report" style="font-size: 14px">
                                            <i class="las la-print"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-success hidden-print"
                                            @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                            data-original-title="Excel Download" style="font-size: 14px">
                                            <i class="fa fa-file-excel-o"></i>
                                        </button>
                                    </td>
                                    <td style="width:60%;text-align:center;border: 1px solid white;" colspan="16">
                                        <h4 style="font-weight: bold;text-align: center;text-transform: uppercase;margin: 0;">Import Export Performance Of {{ item[0].unit }}</h4>
                                        <h4 style="font-weight: bold;text-align: center;text-transform: uppercase;margin: 0;">{{ item[0].unit_address }}</h4>
                                        <h4 style="font-weight: bold;text-align: center;text-transform: uppercase;margin: 0;">For the period of {{ fields.ie_from_date ? dateFormat(fields.ie_from_date) : null }} To {{ fields.ie_to_date ? dateFormat(fields.ie_to_date) : null }} Licence No. {{ fields.licence_no ?? '' }}</h4>
                                    </td>
                                    <td style="width:20%;text-align:left;border: 1px solid white;" colspan="4"></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="report-section-fixed" style="margin: 0;padding: 0;" v-on:scroll="onScroll">
                            <table class="table table-bordered table-sm content-table" border="1" style="width:100%;margin:0 0 15px 0;">
                                <thead>
                                    <tr class="sticky-head">
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;">SL No.</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;">Export L/C No<br>Dt. & Value</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">Import L/C No Dt. & Value</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;">UD No & Date <br>Amend No & Dt<br>Qty Of Gmts As Per UD</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">Qty Of R.M. <br>& Acc as per UD</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">Bill Of Entry No<br> & Date</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">Description (Const) <br>& Qty Of Imported<br> R.M. & Acc</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">Pass Book <br>Page No (Import)</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">Description (Const) <br>& Qty Of R.M. <br>& Acc use in Production</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">Description & <br>Qty Of Goods Mfgd</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">S.B. No & Date</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">Description & <br>Qty Of Exported Goods</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">Passbook Page no <br>& V (Export)</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">Export Value</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">Realise Value & Date</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">Lien Bank Ref. No & Date</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">Exp No & Date</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">BL No & Date</th>
                                        <th style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;" colspan="2">Closing Blalance</th>
                                        <th rowspan="2" style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">Our Ref #<br>Remarks</th>
                                    </tr>
                                    <tr class="sticky-head2">
                                        <th style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">Finished Goods</th>
                                        <th style="font-size:10px;text-align: center;border-bottom: 1px solid white;white-space: nowrap;">R.M. & Accs</th>
                                    </tr>
                                    <tr>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(1)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(2)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(3)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(4)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(5)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(6)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(7)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(8)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(9)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(10)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(11)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(12)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(13)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(14)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(15)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(16)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(17)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(18)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(19)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(20)</b></td>
                                        <td style="font-size:9px;text-align: center;border-top: 1px solid white;"><b>&#8203;(21)</b></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(file,i) in item">
                                        <tr :key="i">
                                            <td style="vertical-align: top;font-size:10px;text-align: center;">{{ i+1 }}</td>
                                            <td style="vertical-align: top;padding: 0 !important;font-size:10px;">
                                                <table class="table table-borderless table-sm each-row-border-bottom" style="width: 100%;">
                                                <tbody>
                                                    <template v-for="(sc,k) in file.sc">
                                                        <tr><td style="white-space: nowrap;text-align: center;font-size:10px;">{{ sc.elc_no ?? null }}</td></tr>
                                                        <tr><td style="white-space: nowrap;text-align: center;font-size:10px;">{{ sc.elc_dt  ?? null }}</td></tr>
                                                        <tr><td style="white-space: nowrap;text-align: center;font-size:10px;">{{ sc.sc_value ? 'US$  '+numberFormat(sc.sc_value) : null }}</td></tr>
                                                    </template>
                                                </tbody>
                                                </table>
                                            </td>
                                            <td style="vertical-align: top;padding: 0 !important;font-size:10px;">
                                                <table class="table table-borderless table-sm each-row-border-bottom"  style="width: 100%;">
                                                <tbody>
                                                    <template v-for="(btb,k) in file.btb">
                                                        <tr><td style="white-space: nowrap;text-align: center;font-size:10px;">{{btb.btb_no ?? null }}</td></tr>
                                                        <tr><td style="white-space: nowrap;text-align: center;font-size:10px;">{{btb.btb_date ?? null }}</td></tr>
                                                        <tr><td style="white-space: nowrap;text-align: center;font-size:10px;">{{ btb.btb_value ? file.currencies[btb.lc_currency].currency_name+file.currencies[btb.lc_currency].currency_symbol+' '+numberFormat(btb.btb_value) : null }}</td></tr>
                                                    </template>
                                                </tbody>
                                                </table>
                                            </td>
                                            <td style="vertical-align: top;padding: 0 !important;font-size:10px;">
                                                <table class="table table-borderless table-sm" style="width: 100%;">
                                                    <tbody>
                                                        <template v-for="(ud,k) in file.ud_list">
                                                            <tr><td colspan="2" class="border-bottom" style="white-space: nowrap;text-align: center;font-size:10px;">{{ud.ud_no ?? null }}</td></tr>
                                                            <tr><td colspan="2" class="border-bottom" style="white-space: nowrap;text-align: center;font-size:10px;">{{ud.ud_date ?? null }}</td></tr>
                                                            <tr v-for="(amend,j) in ud.amends" :key="`amend_${k}_${j}`">
                                                                <td  class="border-right border-bottom" style="white-space: nowrap;width:50%;text-align: center;font-size:10px;">{{ amend.amend_no }}</td>
                                                                <td  class="border-left border-bottom" style="white-space: nowrap;width: 50%;text-align: center;font-size:10px;">{{ amend.amend_date }}</td>
                                                            </tr>
                                                        </template>
                                                        <tr><td colspan="2"  class="border-bottom" style="white-space: nowrap;text-align: center;font-size:10px;">{{ file.total_imp_gmt_qty }} Pcs</td></tr>
                                                        <tr><td colspan="2"  class="border-bottom" style="white-space: nowrap;text-align: center;font-size:10px;">Total: {{ numberFormat(file.total_imp_fab_qty,2) }}</td></tr>
                                                    </tbody>
                                                </table>
                                            </td>
                                            <td style="vertical-align: top;font-size:10px;">{{ file.construction }}</td>
                                            <td style="vertical-align: top;padding: 0 !important;font-size:10px;">
                                                <table class="table table-borderless table-sm last-row-border-bottom" style="width: 100%;">
                                                    <tbody>
                                                        <template v-for="(consignment,k) in file.consignments">
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;">{{consignment.entry_no ?? null }}</td></tr>
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;">{{consignment.entry_date ?? null }}</td></tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </td>
                                            <td style="vertical-align: top;padding: 0 !important;white-space: nowrap;font-size:10px;">
                                                <table class="table table-borderless table-sm last-row-border-bottom" style="width: 100%;">
                                                    <tbody>
                                                        <template v-for="(consignment,k) in file.consignments">
                                                            <tr>
                                                                <td style="white-space: nowrap;font-size:10px;text-align: center;">{{parseFloat(consignment.imp_qty||0) ?? null }}</td>
                                                                <td style="font-size:10px;text-align: center;">YDS</td>
                                                            </tr>
                                                            <tr><td></td><td></td></tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </td>
                                            <td style="vertical-align: top;padding: 0 !important;white-space: nowrap;font-size:10px;">
                                                <table class="table table-borderless table-sm last-row-border-bottom"  style="width: 100%;">
                                                    <tbody>
                                                        <template v-for="(consignment,k) in file.consignments">
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;">{{consignment.passbook_page_no ?? null }}</td></tr>
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;">{{consignment.passbook_vol_no ?? null }}</td></tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </td>
                                            <td style="vertical-align: top;padding: 0 !important;white-space: nowrap;font-size:10px;text-align: center;">{{  numberFormat(file.total_exp_fab_qty,2) }}</td>
                                            <td style="vertical-align: top;padding: 0 !important;white-space: nowrap;font-size:10px;text-align: center;">{{ numberFormat(file.total_exp_qty,0) }} Pcs</td>
                                            <td style="vertical-align: top;padding: 0 !important;white-space: nowrap;font-size:10px;">
                                                <table class="table table-borderless table-sm last-row-border-bottom"  style="width: 100%;">
                                                    <tbody>
                                                        <template v-for="(invoice,k) in file.invoices">
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;">{{invoice.ship_bill_no ?? null }}</td></tr>
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;">{{invoice.ship_bill_dt ?? null }}</td></tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </td>
                                            <td style="vertical-align: top;padding: 0 !important;white-space: nowrap;font-size:10px;">
                                                <table class="table table-borderless table-sm last-row-border-bottom"  style="width: 100%;">
                                                    <tbody>
                                                        <template v-for="(invoice,k) in file.invoices">
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: right;">{{numberFormat(invoice.qty,0) }}</td><td style="font-size:10px;text-align: center;">Pcs</td></tr>
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;"></td><td></td></tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </td>
                                            <td style="vertical-align: top;padding: 0 !important;white-space: nowrap;font-size:10px;">
                                                <table class="table table-borderless table-sm last-row-border-bottom"  style="width: 100%;">
                                                    <tbody>
                                                        <template v-for="(invoice,k) in file.invoices">
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;">{{invoice.passbook_page_no ?? null }}</td></tr>
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;">{{invoice.passbook_vol_no ?? null }}</td></tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </td>
                                            <td style="vertical-align: top;padding: 0 !important;white-space: nowrap;font-size:10px;">
                                                <table class="table table-borderless table-sm last-row-border-bottom"  style="width: 100%;">
                                                    <tbody>
                                                        <template v-for="(invoice,k) in file.invoices">
                                                            <tr><td style="font-size:10px;text-align: center;"></td><td style="white-space: nowrap;font-size:10px;text-align: center;"> {{numberFormat(invoice.value,2) }}</td></tr>
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;"></td><td></td></tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </td>
                                            <td style="vertical-align: top;padding: 0 !important;white-space: nowrap;font-size:10px;">
                                                <table class="table table-borderless table-sm last-row-border-bottom"   style="width: 100%;">
                                                    <tbody>
                                                        <template v-for="(invoice,k) in file.invoices" >
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;">{{numberFormat(invoice.ram,2) }}</td></tr>
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;"></td></tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </td>
                                            <td style="vertical-align: top;padding: 0 !important;white-space: nowrap;font-size:10px;">
                                                <table class="table table-borderless table-sm last-row-border-bottom"  style="width: 100%;">
                                                    <tbody>
                                                        <template v-for="(invoice,k) in file.invoices">
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;">{{invoice.bank_bill_no }}</td></tr>
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;">{{ invoice.bank_sub_date }}</td></tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </td>
                                            <td style="vertical-align: top;padding: 0 !important;white-space: nowrap;font-size:10px;">
                                                <table class="table table-borderless table-sm last-row-border-bottom"  style="width: 100%;">
                                                    <tbody>
                                                        <template v-for="(invoice,k) in file.invoices">
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;">{{invoice.exp_no }}</td></tr>
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;">{{ invoice.exp_date }}</td></tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </td>
                                            <td style="vertical-align: top;padding: 0 !important;white-space: nowrap;font-size:10px;">
                                                <table class="table table-borderless table-sm last-row-border-bottom"  style="width: 100%;">
                                                    <tbody>
                                                        <template v-for="(invoice,k) in file.invoices">
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;">{{invoice.bl_no }}</td></tr>
                                                            <tr><td style="white-space: nowrap;font-size:10px;text-align: center;">{{ invoice.bl_date }}</td></tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </td>
                                            <td style="vertical-align: top;white-space: nowrap;font-size:10px;text-align: center;">NILL</td>
                                            <td style="vertical-align: top;white-space: nowrap;font-size:10px;text-align: center;">{{ numberFormat(file.total_remaining_fab_qty,2) }}</td>
                                            <td style="vertical-align: top;white-space: nowrap;font-size:10px;text-align: center;">{{ file.fno }}</td>
                                        </tr>
                                        <tr :key="i+'_t'">
                                            <td colspan="2"><b>Total</b></td>
                                            <td><b>{{ numberFormat(file.total_btb_value,2) }}</b></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td><b>{{ numberFormat(file.total_imp_qty,0) }}</b></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td><b>{{ numberFormat(file.total_exp_qty,0) }}</b></td>
                                            <td></td>
                                            <td><b>{{ numberFormat(file.total_exp_value,2) }}</b></td>
                                            <td><b>{{ numberFormat(file.total_exp_rim,2) }}</b></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name:"ImportExportPerformance",
        props: ["item", "fields"],
        data() {
            return {
                base_url: window.location.origin,
                summary:false,
                columns:21
            };
        },
        computed:{

        },
        methods: {
            onScroll: function (event) {

            },
            printReport()
            {
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [
                        base_url + "/assets/css/print/commercial/ud_report.css",
                    ],
                });

                print.render(document.getElementById("printarea"));
            },

            // excelDownload() {
            //     document.querySelector('.table-borderless').setAttribute('border', '1');
            //     var myBlob =  new Blob( [$("#printarea").html()] , {type:'application/vnd.ms-excel'});
            //     var url = window.URL.createObjectURL(myBlob);
            //     var a = document.createElement("a");
            //     document.body.appendChild(a);
            //     a.href = url;
            //     a.download = "import-export-performance"+this.item.fno+".xls";
            //     a.click();
            //     setTimeout(function() {window.URL.revokeObjectURL(url);},0);
            //     document.querySelector('.table-borderless').removeAttribute('border');
            // },
            excelDownload() {
    // Clone the print area HTML
    let printAreaClone = document.querySelector('#printarea').cloneNode(true);

    // Apply inline styles
    printAreaClone.querySelectorAll('td').forEach(td => {
        td.style.textAlign = 'center';
        td.style.fontSize = '10px';
        td.style.padding = '0';
    });

    printAreaClone.querySelectorAll('.last-row-border-bottom tr:nth-child(even) td').forEach(td => {
        td.style.borderBottom = '1px solid #000';
    });

    printAreaClone.querySelectorAll('.each-row-border-bottom tr td').forEach(td => {
        td.style.borderBottom = '1px solid #000';
    });

    printAreaClone.querySelectorAll('.border-bottom').forEach(td => {
        td.style.borderBottom = '1px solid #000';
    });

    printAreaClone.querySelectorAll('.border-left').forEach(td => {
        td.style.borderLeft = '1px solid #000';
    });

    printAreaClone.querySelectorAll('.border-right').forEach(td => {
        td.style.borderRight = '1px solid #000';
    });

    printAreaClone.querySelector('.table-borderless').setAttribute('border', '1');
    printAreaClone.querySelector('.table-borderless').style.borderCollapse = 'collapse';

    // Generate the Excel file
    var myBlob = new Blob([printAreaClone.outerHTML], { type: 'application/vnd.ms-excel' });
    var url = window.URL.createObjectURL(myBlob);
    var a = document.createElement("a");
    document.body.appendChild(a);
    a.href = url;
    a.download = "import-export-performance" + this.item.fno + ".xls";
    a.click();

    // Cleanup
    setTimeout(function() {
        window.URL.revokeObjectURL(url);
        a.remove();
    }, 0);
},


            numberFormat(value,decimal)
            {
                return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: decimal }).format(value);
            },
            dateFormat(date)
            {
                return moment(date).format('DD-MMM-YY');
            }
        },
    }
</script>

<style scoped>
.summary-btn{
    border-radius: 5px;
    box-shadow: 13px 9px 26px -7px rgba(0, 0, 0, 0.16), -2px -3px 26px -7px rgba(255, 255, 255, 1);
    background: #eee;
    border: 0;
    position: relative;
}
.summary-btn:active,
.summary-btn:focus {
    border: 0;
    outline: none;
}

.summary-btn.active {
    box-shadow: inset 7px 6px 15px -7px rgba(0, 0, 0, 0.17), inset -6px -5px 26px -6px rgba(255, 255, 255, 0.6);
}
.sticky-head2{position: sticky;top: 42px;background: white;}
.content-table td{text-align: center;font-size: 10px !important;padding:0 !important;}
.content-table td table td{text-align: center;height: 20px !important;font-size: 10px !important;}
.last-row-border-bottom tr:nth-child(even) td{border-bottom: 1px solid #dee2e6;}
.each-row-border-bottom tr td{border-bottom: 1px solid #dee2e6;}
.border-bottom{border-bottom: 1px solid #dee2e6;}
.border-left{border-left: 1px solid #dee2e6;}
.border-right{border-right: 1px solid #dee2e6;}
.table-borderlss{border-collapse: collapse !important;}
</style>
