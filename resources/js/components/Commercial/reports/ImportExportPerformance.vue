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

                        <table class="table table-borderless table-sm" style="width:100%;margin: 0;">
                            <tbody>
                                <tr>
                                    <td style="width:20%;text-align:left;" colspan="2">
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
                                    <td style="width:60%;text-align:center;" colspan="16">
                                        <h4 style="font-weight: bold;text-align: center;text-transform: capitalize;margin: 0;">Import Export Performance Report<br> {{ item.unit }}</h4>
                                        <p style="font-weight: bold;margin: 0;">{{ item.unit_address }}<br>File No. :{{ item.fno }}</p>
                                    </td>
                                    <td style="width:20%;text-align:left;" colspan="2"></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="report-section-fixed" style="margin: 0;padding: 0;" v-on:scroll="onScroll">
                            <table class="table table-bordered table-sm" style="width:100%;margin:0;" border="1">
                                <thead>
                                    <tr class="sticky-head">
                                        <th style="font-size:10px;text-align: center;">L/C No & Value</th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;">Import L/C No Dt. & Value</th>
                                        <th style="font-size:10px;text-align: center;" colspan='2'>UD No & Date <br>Qty Of Gmts As Per UD</th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;">Qty Of R.M. <br>& Acc as per UD</th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;">Bill Of Entry No<br> & Date</th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" colspan='2'>Description (Const) <br>& Qty Of Imported<br> R.M. & Acc</th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;">Pass Book <br>Page No (Import)</th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;">Description (Const) <br>& Qty Of R.M. <br>& Acc use in Production</th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;">Description & <br>Qty Of Goods Mfgd</th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;">S.B. No & Date</th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" colspan='2'>Description & <br>Qty Of Exported Goods</th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;">Passbook Page no <br>& V (Export)</th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;">Export Value</th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;">Realise Value & Date</th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;">Lien Bank Ref. No & Date</th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;">Exp No & Date</th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;">BL No & Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(i,k) in item.rows" :key="k">
                                        <td style="font-size:10px;text-align: center;white-space: nowrap;">{{ item.sc.hasOwnProperty(k) ? item.sc[k].elc_no : null}}<br>{{item.sc.hasOwnProperty(k) ? item.sc[k].elc_dt  : null}}<br>{{item.sc.hasOwnProperty(k) ? 'US$  '+numberFormat(item.sc[k].sc_value)  : null}}</td>
                                        <td style="font-size:10px;text-align: center;white-space: nowrap;">{{item.btb.hasOwnProperty(k) ? item.btb[k].btb_no : null }}<br>{{item.btb.hasOwnProperty(k) ? item.btb[k].btb_date : null }}<br>{{item.btb.hasOwnProperty(k) ? item.currencies[item.btb[k].lc_currency].currency_name+item.currencies[item.btb[k].lc_currency].currency_symbol+' '+numberFormat(item.btb[k].btb_value) : null }}</td>
                                        <td style="font-size:10px;text-align: center;white-space: nowrap;">{{ item.ud_list.hasOwnProperty(k) ? item.ud_list[k].ud_no : null }}</td>
                                        <td style="font-size:10px;text-align: center;white-space: nowrap;">{{ item.ud_list.hasOwnProperty(k) ? item.ud_list[k].ud_date : null }}</td>
                                        <td></td>
                                        <td style="font-size:10px;text-align: center;white-space: nowrap;">{{ item.consignments.hasOwnProperty(k) ? item.consignments[k].entry_no : null }}<br>{{ item.consignments.hasOwnProperty(k) ? item.consignments[k].entry_date : null }}</td>
                                        <td style="font-size:10px;text-align: center;white-space: nowrap;">{{ item.consignments.hasOwnProperty(k) ? parseFloat(item.consignments[k].imp_qty||0) : null }}</td>
                                        <td style="font-size:10px;text-align: center;white-space: nowrap;">{{ item.consignments.hasOwnProperty(k) ? item.consignments[k].imp_unit : null }}</td>
                                        <td style="font-size:10px;text-align: center;white-space: nowrap;">{{ item.consignments.hasOwnProperty(k) ? item.consignments[k].passbook_page_no : null }}<br>{{ item.consignments.hasOwnProperty(k) ? item.consignments[k].passbook_volume_no : null }}</td>
                                        <td v-if="k===0" :rowspan="item.rows" style="vertical-align: top;white-space: nowrap;white-space: nowrap;font-size:10px;text-align: center;"> {{ item.total_imp_qty.length > 0 ? item.total_imp_qty.join('\n') : null }}</td>
                                        <td v-if="k===0" :rowspan="item.rows" style="vertical-align: top;white-space: nowrap;white-space: nowrap;font-size:10px;text-align: center;"> {{ item.total_exp_qty ?? null }}</td>
                                        <td style="font-size:10px;text-align: center;white-space: nowrap;">{{ item.invoices.hasOwnProperty(k) ? item.invoices[k].ship_bill_no : null }}<br>{{ item.invoices.hasOwnProperty(k) ? item.invoices[k].ship_bill_dt : null }}</td>
                                        <td style="font-size:10px;text-align: center;white-space: nowrap;">{{ item.invoices.hasOwnProperty(k) ? item.invoices[k].qty : null }}</td>
                                        <td style="font-size:10px;">Pcs</td>
                                        <td style="font-size:10px;text-align: center;white-space: nowrap;">{{ item.invoices.hasOwnProperty(k) ? item.invoices[k].passbook_page_no : null }}<br>{{ item.invoices.hasOwnProperty(k) ? item.invoices[k].passbook_vol_no : null }}</td>
                                        <td style="font-size:10px;text-align: center;white-space: nowrap;">{{ item.invoices.hasOwnProperty(k) ? 'US$ '+numberFormat(item.invoices[k].value) : null }}</td>
                                        <td style="font-size:10px;text-align: center;white-space: nowrap;">{{ item.invoices.hasOwnProperty(k) ? 'US$ '+numberFormat(item.invoices[k].ram) : null }}<br>{{ item.invoices.hasOwnProperty(k) ? item.invoices[k].rdt : null }}</td>
                                        <td style="font-size:10px;text-align: center;white-space: nowrap;">{{ item.invoices.hasOwnProperty(k) ? item.invoices[k].bank_bill_no : null }}<br>{{ item.invoices.hasOwnProperty(k) ? item.invoices[k].bank_sub_date : null }}</td>
                                        <td style="font-size:10px;text-align: center;white-space: nowrap;">{{ item.invoices.hasOwnProperty(k) ? item.invoices[k].exp_no : null }}<br>{{ item.invoices.hasOwnProperty(k) ? item.invoices[k].exp_date : null }}</td>
                                        <td style="font-size:10px;text-align: center;white-space: nowrap;">{{ item.invoices.hasOwnProperty(k) ? item.invoices[k].bl_no : null }}<br>{{ item.invoices.hasOwnProperty(k) ? item.invoices[k].bl_date : null }}</td>

                                    </tr>
                                    <tr>
                                        <td colspan='2' rowspan='6' style='vertical-align:top;font-size:10px;'>{{ item.fno }} Total
                                        </td>
                                        <td rowspan='6' colspan='2' style='vertical-align:top;white-space: nowrap;font-size:10px;'>
                                            {{item.total_gmt_qty ?? 0}}
                                            Pcs<br>{{ item.total_fab_qty.length > 0 ? item.total_fab_qty.join('\n') : null }}
                                        </td>
                                        <td rowspan='6' style='vertical-align:top;'></td>
                                        <td rowspan='6' style='vertical-align:top;'></td>
                                        <td colspan='3' rowspan='6' style='vertical-align:top;'></td>
                                        <td rowspan='6' style='vertical-align:top;white-space: nowrap;text-align: center;font-size:10px;'>
                                            {{ item.total_imp_qty.length > 0 ? item.total_imp_qty.join('\n')  : null }}
                                        </td>
                                        <td rowspan='6' style='vertical-align:top;text-align: center;font-size:10px;'>{{item.total_exp_qty ?? 0}} Pcs</td>
                                        <td colspan='9' style="font-size:10px;"><b>Accessories:</b></td>
                                    </tr>
                                    <tr>
                                        <td colspan='3' style="font-size:10px;"><b>UD Declaration</b></td>
                                        <td colspan='3' style="font-size:10px;"><b>Imported</b></td>
                                        <td colspan='3' style="font-size:10px;"><b>Used</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size:10px;">CARTON</td>
                                        <td colspan='2' style="font-size:10px;">{{item.total_ud_ctn}} PCS</td>
                                        <td style="font-size:10px;">CARTON</td>
                                        <td colspan='2' style="font-size:10px;">{{item.total_import_ctn}} PCS</td>
                                        <td style="font-size:10px;">CARTON</td>
                                        <td colspan='2'></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size:10px;">THREAD</td>
                                        <td colspan='2' style="font-size:10px;">{{item.total_ud_thread}} CONE</td>
                                        <td style="font-size:10px;">THREAD</td>
                                        <td colspan='2' style="font-size:10px;">{{item.total_import_thread}} CONE</td>
                                        <td style="font-size:10px;">THREAD</td>
                                        <td colspan='2'></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size:10px;">HANGER</td>
                                        <td colspan='2' style="font-size:10px;">{{item.total_ud_hanger}} PCS</td>
                                        <td style="font-size:10px;">HANGER</td>
                                        <td colspan='2' style="font-size:10px;">{{item.total_import_hanger}} PCS</td>
                                        <td style="font-size:10px;">HANGER</td>
                                        <td colspan='2'></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size:10px;">POLYBAG</td>
                                        <td colspan='2' style="font-size:10px;">{{item.total_ud_polybag}} DZN</td>
                                        <td style="font-size:10px;">POLYBAG</td>
                                        <td colspan='2' style="font-size:10px;">{{item.total_import_polybag}} DZN</td>
                                        <td style="font-size:10px;">POLYBAG</td>
                                        <td colspan='2'></td>
                                    </tr>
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
                summary:false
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

            excelDownload() {
                var myBlob =  new Blob( [$("#printarea").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = "import-export-performance"+this.item.fno+".xls";
                a.click();
                setTimeout(function() {window.URL.revokeObjectURL(url);},0);
            },
            numberFormat(value)
            {
                return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(value);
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
</style>
