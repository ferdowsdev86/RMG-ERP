<template>
    <div class="row" v-if="loader">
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
    <div v-else>
        <div class="row py-0 my-0">
            <div class="col py-0 my-0">
                <div class="form-group text-center pull-right">
                    <button type="button" class="btn btn-sm btn-primary hidden-print" @click="printFunction()"
                        data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report"
                        style="font-size: 14px;">
                        <i class="las la-print"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-info hidden-print" @click="excelDownload()"
                        data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download"
                        style="font-size: 14px">
                        <i class="fa fa-file-excel-o"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-warning hidden-print" @click="excelDownloadTwo()"
                        data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download"
                        style="font-size: 14px">
                        <i class="fa fa-file-excel-o"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="row py-0 my-0" id="printArea">
            <div class="col ">
                <div class="table-responsive" style="max-height: calc(100vh - 170px);">
                    <table class="table table-bordered table-hover table-sm">
                        <thead>
                            <tr style="background: aliceblue;" class="sticky-top">
                                <th scope="col">S.L</th>
                                <th scope="col">Challan&nbsp;Date</th>
                                <th scope="col">Transport&nbsp;In&nbsp;Date</th>
                                <th scope="col">Challan&nbsp;#</th>
                                <th scope="col">Vehicle&nbsp;#</th>
                                <th scope="col">LOCK&nbsp;#</th>
                                <th scope="col">Buyer</th>
                                <th scope="col">Unit</th>
                                <th scope="col">Mode Of Shipment</th>
                                <th scope="col">Invoice&nbsp;#</th>
                                <th scope="col">Style&nbsp;#</th>
                                <th scope="col">Description</th>
                                <th scope="col">Order&nbsp;#</th>
                                <th scope="col">Country</th>
                                <th scope="col">Color&nbsp;#</th>
                                <th scope="col">PO&nbsp;#</th>
                                <th scope="col">Order Qty</th>
                                <th scope="col">Cut Qty</th>
                                <th scope="col">Shipped Qty</th>
                                <th scope="col">Short/Excess Qty</th>
                                <th scope="col">CTN Qty</th>
                                <th scope="col">Depot</th>
                                <th scope="col">Unit price</th>
                                <th scope="col">Total Amount</th>
                                <th scope="col">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="Object.values(challan_data).length == 0">

                                <td colspan="25">No Data Found!</td>

                            </tr>

                            <template v-for="(cd, ck) in challan_data">
                                <template v-if="cd.no_of_data == 0">
                                    <tr>
                                        <th scope="row">{{ ck + 1 }}</th>
                                        <td style="white-space: nowrap;">
                                            {{ cd.challan_date }}
                                        </td>
                                        <td >
                                            {{ cd.transport_in_date }}
                                        </td>
                                        <td>{{ cd.challan_no }}</td>
                                        <td>{{ cd.vehicle_no }}</td>
                                        <td>{{ cd.lock_no }}</td>
                                        <td>{{ cd.b_shortname }}</td>
                                        <td>{{ cd.unit_name }}</td>
                                        <td>{{ cd.shipping_mode_name }}</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <template v-for="(ch_d, ch_k) in cd.child_data">

                                        <tr v-if="ch_k == 0">
                                            <th :rowspan="cd.no_of_data" scope="row">{{ ck + 1 }}
                                            </th>
                                            <td :rowspan="cd.no_of_data" style="white-space: nowrap;">
                                                {{ cd.challan_date }}
                                            </td>
                                            <td :rowspan="cd.no_of_data" style="white-space: nowrap;">
                                                {{ cd.transport_in_date }}
                                            </td>
                                            <td :rowspan="cd.no_of_data"> {{ cd.challan_no }} </td>
                                            <td :rowspan="cd.no_of_data"> {{ cd.vehicle_no }} </td>
                                            <td :rowspan="cd.no_of_data"> {{ cd.lock_no }} </td>
                                            <td :rowspan="cd.no_of_data"> {{ cd.b_shortname }} </td>
                                            <td :rowspan="cd.no_of_data"> {{ cd.unit_name }} </td>
                                            <td :rowspan="cd.no_of_data"> {{ cd.shipping_mode_name }} </td>

                                            <td> {{ ch_d.invoice }} </td>
                                            <td> {{ ch_d.stl_no }} </td>
                                            <td> {{ ch_d.stl_description }} </td>
                                            <td> {{ ch_d.order_code }} </td>
                                            <td> {{ ch_d.cnt_name }} </td>
                                            <td> {{ ch_d.clr_name }} </td>
                                            <td> {{ ch_d.po_no }} </td>
                                            <td> {{ ch_d.po_qty }} </td>
                                            <td></td>
                                            <td> {{ ch_d.shift_qty }} </td>
                                            <td> {{ ch_d.shift_qty - ch_d.po_qty }} </td>
                                            <td> {{ ch_d.carton_qty }} </td>
                                            <td></td>
                                            <td> {{ ch_d.country_fob }} </td>
                                            <td>
                                                {{ ch_d.country_fob == null ? '' : (ch_d.country_fob *
                                                    ch_d.shift_qty).toFixed(2)
                                                }}
                                            </td>
                                            <td> {{ ch_d.remarks }} </td>
                                        </tr>
                                        <tr v-else>
                                            <td> {{ ch_d.invoice }} </td>
                                            <td> {{ ch_d.stl_no }} </td>
                                            <td> {{ ch_d.stl_description }} </td>
                                            <td> {{ ch_d.order_code }} </td>
                                            <td> {{ ch_d.cnt_name }} </td>
                                            <td> {{ ch_d.clr_name }} </td>
                                            <td> {{ ch_d.po_no }} </td>
                                            <td> {{ ch_d.po_qty }} </td>
                                            <td></td>
                                            <td> {{ ch_d.shift_qty }} </td>
                                            <td> {{ ch_d.shift_qty - ch_d.po_qty  }}</td>
                                            <td> {{ ch_d.carton_qty }} </td>
                                            <td></td>
                                            <td> {{ ch_d.country_fob }} </td>
                                            <td>
                                                {{ ch_d.country_fob == null ? '' : (ch_d.country_fob *
                                                    ch_d.shift_qty).toFixed(2)
                                                }}
                                            </td>
                                            <td> {{ ch_d.remarks }} </td>
                                        </tr>

                                    </template>
                                </template>

                            </template>

                        </tbody>
                    </table>
                </div>



            </div>

        </div>
        <div class="row py-0 my-0" id="printExcelWithoutSpan" style="display: none;">
            <div class="col ">
                <div class="table-responsive" style="max-height: calc(100vh - 170px);">
                    <table class="table table-bordered table-hover table-sm">
                        <thead>
                            <tr style="background: aliceblue;" class="sticky-top">
                                <th scope="col">S.L</th>
                                <th scope="col">Challan&nbsp;Date</th>
                                <th scope="col">Transport&nbsp;In&nbsp;Date</th>
                                <th scope="col">Challan&nbsp;#</th>
                                <th scope="col">Vehicle&nbsp;#</th>
                                <th scope="col">LOCK&nbsp;#</th>
                                <th scope="col">Buyer</th>
                                <th scope="col">Unit</th>
                                <th scope="col">Mode Of Shipment</th>
                                <th scope="col">Invoice&nbsp;#</th>
                                <th scope="col">Style&nbsp;#</th>
                                <th scope="col">Description</th>
                                <th scope="col">Order&nbsp;#</th>
                                <th scope="col">Country</th>
                                <th scope="col">Color&nbsp;#</th>
                                <th scope="col">PO&nbsp;#</th>
                                <th scope="col">Order Qty</th>
                                <th scope="col">Cut Qty</th>
                                <th scope="col">Shipped Qty</th>
                                <th scope="col">Short/Excess Qty</th>
                                <th scope="col">CTN Qty</th>
                                <th scope="col">Depot</th>
                                <th scope="col">Unit price</th>
                                <th scope="col">Total Amount</th>
                                <th scope="col">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="Object.values(challan_data).length == 0">

                                <td colspan="25">No Data Found!</td>

                            </tr>

                            <template v-for="(cdd, ckk) in challan_data">
                                <tr v-if="Object.values(cdd.child_data).length == 0">
                                    <th scope="row">{{ ckk + 1 }}
                                    </th>
                                    <td style="white-space: nowrap;">
                                        {{ cdd.challan_date }}
                                    </td>
                                    <td style="white-space: nowrap;">
                                        {{ cdd.transport_in_date }}
                                    </td>
                                    <td> {{ cdd.challan_no }} </td>
                                    <td> {{ cdd.vehicle_no }} </td>
                                    <td> {{ cdd.lock_no }} </td>
                                    <td> {{ cdd.b_shortname }} </td>
                                    <td> {{ cdd.unit_name }} </td>
                                    <td> {{ cdd.shipping_mode_name }} </td>

                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <template v-else>
                                    <tr v-for="(ch_dd, ch_kk) in cdd.child_data">
                                        <th scope="row">{{ ckk + 1 }}
                                        </th>
                                        <td style="white-space: nowrap;">
                                            {{ cdd.challan_date }}
                                        </td>
                                        <td style="white-space: nowrap;">
                                            {{ cdd.transport_in_date }}
                                        </td>
                                        <td> {{ cdd.challan_no }} </td>
                                        <td> {{ cdd.vehicle_no }} </td>
                                        <td> {{ cdd.lock_no }} </td>
                                        <td> {{ cdd.b_shortname }} </td>
                                        <td> {{ cdd.unit_name }} </td>
                                        <td> {{ cdd.shipping_mode_name }} </td>
                                        <td> {{ ch_dd.invoice }} </td>
                                        <td> {{ ch_dd.stl_no }} </td>
                                        <td> {{ ch_dd.stl_description }} </td>
                                        <td> {{ ch_dd.order_code }} </td>
                                        <td> {{ ch_dd.cnt_name }} </td>
                                        <td> {{ ch_dd.clr_name }} </td>
                                        <td> {{ ch_dd.po_no }} </td>
                                        <td> {{ ch_dd.po_qty }} </td>
                                        <td></td>
                                        <td> {{ ch_dd.shift_qty }} </td>
                                        <td> {{ ch_dd.po_qty - ch_dd.shift_qty }} </td>
                                        <td> {{ ch_dd.carton_qty }} </td>
                                        <td></td>
                                        <td> {{ ch_dd.country_fob }} </td>
                                        <td>
                                            {{ ch_dd.country_fob == null ? '' : (ch_dd.country_fob *
                                                ch_dd.shift_qty).toFixed(2)
                                            }}
                                        </td>
                                        <td> {{ ch_dd.remarks }} </td>
                                    </tr>
                                </template>
                            </template>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>
<script>




export default {
    name: "Report",
    data() {
        return {
            base_url: window.location.origin,
        };
    },
    props: ["challan_data", 'loader'],


    methods: {
        printFunction() {
            var print = new SimplePrint({
                styles: [this.base_url + "/assets/css/bootstrap-5-2-0.css",
                this.base_url + "/assets/css/print/production/challan-report.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },
        excelDownload() {
            // step-1
            // var result =
            //     "data:application/vnd.ms-excel," +
            //     encodeURIComponent($("#printArea").html());
            // var link = document.createElement("a");
            // document.body.appendChild(link);
            // link.download = "download.xls"; //You need to change file_name here.
            // link.href = result;
            // link.click();
            // step-2
            // var myWindow = window.open(
            //     "data:application/vnd.ms-excel," + $("#printArea").html()
            // );
            // myWindow.document.title = "mywindow";
            // e.preventDefault();
            // step-3
            // var url =
            //     "data:application/vnd.ms-excel," +
            //     encodeURIComponent($("#printArea").html());
            // location.href = url;
            // return false;

            // step-4
            var tab_text =
                '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
            tab_text =
                tab_text +
                "<head><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>";
            tab_text = tab_text + "<x:Name>Test Sheet</x:Name>";
            tab_text =
                tab_text +
                "<x:WorksheetOptions><x:Panes></x:Panes></x:WorksheetOptions></x:ExcelWorksheet>";
            tab_text =
                tab_text +
                "</x:ExcelWorksheets></x:ExcelWorkbook></xml></head><body>";
            tab_text = tab_text + "<table border='1px'>";
            var exportTable = $("#printArea").clone();
            exportTable.find("input").each(function (index, elem) {
                $(elem).remove();
            });
            tab_text = tab_text + exportTable.html();
            tab_text = tab_text + "</table></body></html>";
            var fileName =
                name + "_" + parseInt(Math.random() * 10000000000) + ".xlsx";

            //Save the file
            var blob = new Blob([tab_text], {
                type: "application/vnd.ms-excel;charset=utf-8",
            });

            var link = window.URL.createObjectURL(blob);
            window.location = link;
        },
        excelDownloadTwo() {
            // step-1
            // var result =
            //     "data:application/vnd.ms-excel," +
            //     encodeURIComponent($("#printArea").html());
            // var link = document.createElement("a");
            // document.body.appendChild(link);
            // link.download = "download.xls"; //You need to change file_name here.
            // link.href = result;
            // link.click();
            // step-2
            // var myWindow = window.open(
            //     "data:application/vnd.ms-excel," + $("#printArea").html()
            // );
            // myWindow.document.title = "mywindow";
            // e.preventDefault();
            // step-3
            // var url =
            //     "data:application/vnd.ms-excel," +
            //     encodeURIComponent($("#printArea").html());
            // location.href = url;
            // return false;
            // step-4
            var tab_text =
                '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
            tab_text =
                tab_text +
                "<head><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>";
            tab_text = tab_text + "<x:Name>Test Sheet</x:Name>";
            tab_text =
                tab_text +
                "<x:WorksheetOptions><x:Panes></x:Panes></x:WorksheetOptions></x:ExcelWorksheet>";
            tab_text =
                tab_text +
                "</x:ExcelWorksheets></x:ExcelWorkbook></xml></head><body>";
            tab_text = tab_text + "<table border='1px'>";
            var exportTable = $("#printExcelWithoutSpan").clone();
            exportTable.find("input").each(function (index, elem) {
                $(elem).remove();
            });
            tab_text = tab_text + exportTable.html();
            tab_text = tab_text + "</table></body></html>";
            var fileName =
                name + "_" + parseInt(Math.random() * 10000000000) + ".xlsx";

            //Save the file
            var blob = new Blob([tab_text], {
                type: "application/vnd.ms-excel;charset=utf-8",
            });

            var link = window.URL.createObjectURL(blob);
            window.location = link;
        },

    },
    mounted() {
        console.log(this.challan_data, typeof this.challan_data);
    },
};

</script>
<style scoped></style>
