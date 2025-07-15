<template>
  <div class="col-md-12">
    <div class="row" v-if="$parent.loading">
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
    <div class="row " v-else>
        <div class="col-md-12 px-3" id="printarea" v-if="Object.keys(tableData).length > 0">
            <div class="headline mb-2">
                <div class="row">
                    <div class="col-sm-3 p-0" style="width: 25%; float: left;">
                        <button type="button" class="btn btn-sm btn-primary ml-3 mt-3 hidden-print"  @click="$parent.filterSectionToggle()"><i class="fa" :class="!$parent.filterSection ? 'fa-filter' : 'fa-times'" aria-hidden="true"></i></button>
                         <button type="button" class="btn btn-sm btn-warning hidden-print mt-3"
                                @click="printFunction()" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Print Report" style="font-size: 14px">
                                <i class="las la-print"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-success hidden-print mt-3"
                                @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                data-original-title="Excel Download" style="font-size: 14px">
                                <i class="fa fa-file-excel-o"></i>
                            </button>
                    </div>
                    <div class="col-sm-6 p-0" style="width: 50%; float: left;">
                        <h4 style="margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;">{{ tableData.unit_name }} <br /></h4>
                        <h5 style="text-align: center; margin: 4px 10px; font-weight: 500;">
                            Cutting Production Report <br />
                            Date : {{ tableData.date }}<br />
                            ({{ tableData.floor_name }})
                        </h5>
                    </div>
                    <div class="col-sm-3 p-0">
                        <!-- <span style="background-color: #25c825; width: 100px; height: 30px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Production by Scanning -->
                    </div>
                </div>
            </div>
            <div class="report-section-fixed pb-0">
                <table class="table table-bordered table-fixed table-head table-sm" id="reportTable" border="1">
                    <thead>
                        <tr class="sticky-head">
                            <th class="bg-primary text-white text-center">BUYER</th>
                            <th class="bg-primary text-white text-center">STYLE</th>
                            <th class="bg-primary text-white text-center">ORDER</th>
                            <th class="bg-primary text-white text-center">PO NO</th>
                            <th class="bg-primary text-white text-center">DELIVERY DATE</th>
                            <th class="bg-primary text-white text-center">COLOR</th>
                            <th class="bg-primary text-white text-center">ORDER QTY</th>
                            <th class="bg-primary text-white text-center">CUT PLAN QTY</th>
                            <th class="bg-primary text-white text-center">CUT PLAN %</th>
                            <th class="bg-primary text-white text-center">DAY CUT</th>
                            <th class="bg-primary text-white text-center">TOTAL CUT</th>
                            <th class="bg-primary text-white text-center">BALANCE TO CUT</th>
                            <th class="bg-primary text-white text-center">CUT %</th>
                            <th class="bg-primary text-white text-center">DAY INPUT</th>
                            <th class="bg-primary text-white text-center">TOTAL INPUT</th>
                            <th class="bg-primary text-white text-center">INPUT BALANCE</th>
                    </tr>
                    </thead>

                    <tbody style="position: relative;">
                        <tr v-for="(po,i) in tableData.po_list" :key="i">
                            <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ po.os_order_no ? 'GSL' : po.b_name }}</td>
                            <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ po.stl_no }}</td>
                            <td style="text-align: center;">{{ po.os_order_no ? po.os_order_no : po.order_no  }}</td>
                            <td style="text-align: center;white-space: nowrap;">{{ po.po_no }}</td>
                            <td style="text-align: center;white-space: nowrap;">{{ po.po_ex_fty }}</td>
                            <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ po.clr_name }}</td>
                            <td style="text-align: center;">{{ po.po_qty }}</td>
                            <td style="text-align: center;">{{ po.cut_plan_qty }}</td>
                            <td style="text-align: center;">{{ po.cut_plan_pct }}%</td>
                            <td style="text-align: center;" class="line-bg"><b>{{ po.day_cut_qty }}</b></td>
                            <td style="text-align: center;"><b>{{ po.cut_qty }}</b></td>
                            <td style="text-align: center;">{{ po.balance_cut_qty }}</td>
                            <td style="text-align: center;">{{ po.cut_pct }}%</td>
                            <td style="text-align: center;"><b>{{ po.day_sewing_in_qty }}</b></td>
                            <td style="text-align: center;"><b>{{ po.sewing_in_qty }}</b></td>
                            <td style="text-align: center;"><b>{{ po.sewing_in_balance_qty }}</b></td>
                        </tr>
                        <tr class="sticky-footer">
                            <td style="background:#fffbd7;white-space: nowrap;" colspan="6"><b>Grand Total</b></td>
                            <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.po_qty }}</b></td>
                            <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.cut_plan_qty }}</b></td>
                            <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.cut_plan_pct }}%</b></td>
                            <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.day_cut_qty }}</b></td>
                            <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.cut_qty }}</b></td>
                            <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.balance_cut_qty }}</b></td>
                            <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.cut_pct }}</b></td>
                            <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.day_sewing_in_qty }}</b></td>
                            <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.sewing_in_qty }}</b></td>
                            <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.sewing_in_balance_qty }}</b></td>
                        </tr>

                    </tbody>

                </table>
            </div>
        </div>
    </div>
  </div>
</template>

<script>
export default {
    name:"CuttingReport",
    props:['fields','tableData'],
    data() {
        return {
            excelInProgress: false,
            excelDownloaded: false,
            opened: [],
        }
    },
    watch:{

    },
    methods: {
        printFunction() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/hr/head-count-report.css",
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
            a.download = "cutting-report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    }
}
</script>

<style scoped>
.opened {
    background: #d5ffc2;
}
#reportTable{
    font-size: 11px !important;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    background: rgb(255, 251, 215);
}
.fs-18{font-size: 18px;}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
</style>
