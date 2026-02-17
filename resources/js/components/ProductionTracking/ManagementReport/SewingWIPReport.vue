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
                        <button type="button" class="btn btn-sm summary-btn hidden-print mt-3"
                                @click="summary = !summary" data-toggle="tooltip" data-placement="top" title="Summary"
                                data-original-title="Summary" style="font-size: 14px">
                                <i class="fa" :class="summary === true ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>
                                {{ summary === true ? 'Hide Details' : 'Show Details' }}
                            </button>
                    </div>
                    <div class="col-sm-6 p-0" style="width: 50%; float: left;">
                        <h4 style="margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;">{{ tableData.unit }} <br /></h4>
                        <h5 style="text-align: center; margin: 4px 10px; font-weight: 500;">
                          Daily Sewing Line Input Output Status
                          <span v-if="fields.shift">
                            ({{ fields.shift === '1' ? 'Day' : fields.shift === '2' ? 'Night' : '' }})
                          </span>
                          <br />
                          Date: {{ tableData.date }}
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
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center; max-width: 30px;">LINE</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">BUYER</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">STYLE</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">ORDER</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">PO NO</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">DELIVERY DATE</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">COLOR</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">OR/Qty</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">D/INPUT</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">T/INPUT</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">
                                <template v-if="fields.shift === '2'">N/OUTPUT</template>
                                <template v-else> D/OUTPUT</template>
                            </th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">T/OUTPUT</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">T/REJECT</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">WIP</th>

                        </tr>
                    </thead>

                    <tbody style="position: relative;">
                        <template v-for="(floor,i) in tableData.report_data">
                            <template v-for="(line, j) in floor.lines">
                                <tr v-for="(po,k) in line.po_list" :key="`${i}_${j}_${k}`" v-show="line.expand">
                                    <td style="max-width: 80px;">{{ line.name }}</td>
                                    <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ po.os_order_no ? 'GSL' : po.b_name }}</td>
                                    <td  style="white-space: nowrap;">{{ po.os_style ? po.os_style : po.stl_no }}</td>
                                    <td style="text-align: center;">{{ po.os_order_no ? po.os_order_no : po.order_no  }}</td>
                                    <td style="text-align: center;white-space: nowrap;">{{ po.po_no }}</td>
                                    <td style="text-align: center;white-space: nowrap;">{{ po.po_ex_fty }}</td>
                                    <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ po.clr_name }}</td>
                                    <td style="text-align: center;">{{ po.po_qty }}</td>
                                    <td style="text-align: center;">{{ po.day_in }}</td>
                                    <td style="text-align: center;">{{ po.total_in }}</td>
                                    <td style="text-align: center;">{{ po.day_out }}</td>
                                    <td style="text-align: center;">{{ po.total_out }}</td>
                                    <td style="text-align: center;">{{ po.total_reject }}</td>
                                    <td style="text-align: center;">{{ po.wip }}</td>

                                </tr>
                                <tr :key="`${i}_${j}`">
                                    <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="white-space: nowrap; max-width: 80px;"><b><i class="fa hidden-print cursor-pointer fs-18 mr-3"
                                                                        :class="line.expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"
                                                                        @click="line.expand = !line.expand"></i> Line: {{ line.name }}</b></td>
                                    <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_buyer }}</b></td>
                                    <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_style }}</b></td>
                                    <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_order }}</b></td>
                                    <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_po }}</b></td>
                                    <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"></td>
                                    <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_clr }}</b></td>
                                    <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_po_qty }}</b></td>
                                    <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_sewing_day_in }}</b></td>
                                    <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_sewing_in }}</b></td>
                                    <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_sewing_day_out }}</b></td>
                                    <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_sewing_out }}</b></td>
                                    <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_reject }}</b></td>
                                    <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_wip }}</b></td>

                                </tr>
                            </template>
                            <tr :key="`${i}`">
                                <td style="white-space: nowrap;background:#d7f9ff; max-width: 80px;"><b>Floor: {{ floor.name }}</b></td>
                                <td style="text-align: center;background:#d7f9ff;"></td>
                                <td style="text-align: center;background:#d7f9ff;"></td>
                                <td style="text-align: center;background:#d7f9ff;"></td>
                                <td style="text-align: center;background:#d7f9ff;"></td>
                                <td style="text-align: center;background:#d7f9ff;"></td>
                                <td style="text-align: center;background:#d7f9ff;"></td>
                                <td style="text-align: center;background:#d7f9ff;"><b>{{ floor.total_po_qty }}</b></td>
                                <td style="text-align: center;background:#d7f9ff;"><b>{{ floor.total_sewing_day_in }}</b></td>
                                <td style="text-align: center;background:#d7f9ff;"><b>{{ floor.total_sewing_in }}</b></td>
                                <td style="text-align: center;background:#d7f9ff;"><b>{{ floor.total_sewing_day_out }}</b></td>
                                <td style="text-align: center;background:#d7f9ff;"><b>{{ floor.total_sewing_out }}</b></td>
                                <td style="text-align: center;background:#d7f9ff;"><b>{{ floor.total_reject }}</b></td>
                                <td style="text-align: center;background:#d7f9ff;"><b>{{ floor.total_wip }}</b></td>

                            </tr>
                        </template>
                         <tr class="sticky-footer">
                            <td style="background:#fffbd7;white-space: nowrap; max-width: 80px;"><b>Grand Total</b></td>
                            <td style="text-align: center;background:#fffbd7;"></td>
                            <td style="text-align: center;background:#fffbd7;"></td>
                            <td style="text-align: center;background:#fffbd7;"></td>
                            <td style="text-align: center;background:#fffbd7;"></td>
                            <td style="text-align: center;background:#fffbd7;"></td>
                            <td style="text-align: center;background:#fffbd7;"></td>
                            <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.total_po_qty }}</b></td>
                            <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.total_sewing_day_in }}</b></td>
                             <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.total_sewing_in }}</b></td>
                            <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.total_sewing_day_out }}</b></td>
                            <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.total_sewing_out }}</b></td>
                            <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.total_reject }}</b></td>
                            <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.total_wip }}</b></td>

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
    name:"SewingWIPReport",
    props:['fields','tableData'],
    data() {
        return {
            excelInProgress: false,
            excelDownloaded: false,
            opened: [],
            summary:false
        }
    },
    watch:{
        'summary': function(newVal, oldVal) {
            this.tableData.report_data.forEach(floor=>{
                floor.lines.forEach(line => line.expand = newVal);
            });
        }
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
            a.download = "daily-sewing-line-input-output-status.xls";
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
