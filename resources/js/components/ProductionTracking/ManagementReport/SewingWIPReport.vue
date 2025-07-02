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
            <div class="headline">
                <div class="row">
                    <div class="col-sm-3 p-0" style="width: 25%; float: left;">
                        <button type="button" class="btn btn-sm btn-primary ml-3 mt-3"  @click="$parent.filterSectionToggle()"><i class="fa" :class="!$parent.filterSection ? 'fa-filter' : 'fa-times'" aria-hidden="true"></i></button>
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
                            Daily Sewing Line Input Output Status <br />
                            Date : {{ tableData.date }}
                        </h5>
                    </div>
                    <div class="col-sm-3 p-0">
                        <!-- <span style="background-color: #25c825; width: 100px; height: 30px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Production by Scanning -->
                    </div>
                </div>
            </div>
            <div class="cost_making mt-2" style="height: calc(100vh - 185px);overflow: scroll;">
                <table class="table table-bordered table-fixed table-head table-sm" id="reportTable" border="1">
                    <thead>
                        <tr class="sticky-head">
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">LINE</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">BUYER</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">STYLE</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">ORDER</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">PO NO</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">DELIVERY DATE</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">COLOR</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">OR/Qty</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">D/INPUT</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">T/INPUT</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">D/OUTPUT</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">T/OUTPUT</th>
                            <th class="bg-primary text-white" style="vertical-align: middle; text-align: center;">WIP</th>
                            <!-- <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">EXPECTED DATE</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">REMARKS</th> -->
                        </tr>
                    </thead>

                    <tbody style="position: relative;">
                        <template v-for="(floor,i) in tableData.report_data">
                            <template v-for="(line, j) in floor.lines">
                                <tr v-for="(po,k) in line.po_list" :key="`${i}_${j}_${k}`" v-show="line.expand">
                                    <td style="text-align: center;">{{ line.name }}</td>
                                    <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ po.b_name }}</td>
                                    <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ po.stl_no }}</td>
                                    <td style="text-align: center;">{{ po.order_no }}</td>
                                    <td style="text-align: center;white-space: nowrap;">{{ po.po_no }}</td>
                                    <td style="text-align: center;white-space: nowrap;">{{ po.po_ex_fty }}</td>
                                    <td  style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ po.clr_name }}</td>
                                    <td style="text-align: center;">{{ po.po_qty }}</td>
                                    <td style="text-align: center;">{{ po.day_in }}</td>
                                    <td style="text-align: center;">{{ po.total_in }}</td>
                                    <td style="text-align: center;">{{ po.day_out }}</td>
                                    <td style="text-align: center;">{{ po.total_out }}</td>
                                    <td style="text-align: center;">{{ po.wip }}</td>
                                </tr>
                                <tr :key="`${i}_${j}`">
                                    <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;white-space: nowrap;"><b><i class="fa hidden-print cursor-pointer fs-18 mr-3"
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
                                    <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_wip }}</b></td>
                                </tr>
                            </template>
                            <tr :key="`${i}`">
                                <td style="text-align: center;white-space: nowrap;background:#d7f9ff;"><b>Floor: {{ floor.name }}</b></td>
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
                                <td style="text-align: center;background:#d7f9ff;"><b>{{ floor.total_wip }}</b></td>
                            </tr>
                        </template>
                         <tr class="sticky-footer">
                            <td style="text-align: center;background:#fffbd7;white-space: nowrap;"><b>Grand Total</b></td>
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
                            <td style="text-align: center;background:#fffbd7;"><b>{{ tableData.total_wip }}</b></td>
                        </tr>
                        <!-- <template v-if="_tableData.length > 0">
                            <template v-for="(data, key) in tableData">
                                <template v-for="(d, k) in data">
                                    <tr>
                                        <td :style="by_qr.findIndex(qr => qr.po_id == d.po_id || qr.hr_line_id == d.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ d.line }}</td>
                                        <td :style="by_qr.findIndex(qr => qr.po_id == d.po_id || qr.hr_line_id == d.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ d.buyer }}</td>
                                        <td :style="by_qr.findIndex(qr => qr.po_id == d.po_id || qr.hr_line_id == d.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ d.style }}</td>
                                        <td :data-line-id="d.line_id" :data-po-id="d.po_id" :style="by_qr.findIndex(qr => qr.po_id == d.po_id || qr.hr_line_id == d.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ d.po }}</td>
                                        <td :style="by_qr.findIndex(qr => qr.po_id == d.po_id || qr.hr_line_id == d.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ d.clr }}</td>
                                        <td :style="by_qr.findIndex(qr => qr.po_id == d.po_id || qr.hr_line_id == d.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ d.clr_qty }}</td>

                                        <td :style="by_qr.findIndex(qr => qr.po_id == d.po_id || qr.hr_line_id == d.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ d.in }}</td>
                                        <td :style="by_qr.findIndex(qr => qr.po_id == d.po_id || qr.hr_line_id == d.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ d.total_in }}</td>
                                        <td :style="by_qr.findIndex(qr => qr.po_id == d.po_id || qr.hr_line_id == d.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ d.out }}</td>
                                        <td :style="by_qr.findIndex(qr => qr.po_id == d.po_id || qr.hr_line_id == d.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.total_out }}</td>
                                        <td :style="by_qr.findIndex(qr => qr.po_id == d.po_id || qr.hr_line_id == d.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ d.wip }}</td>
                                    </tr>
                                </template>
                            </template>
                        </template> -->


                        <!-- <template v-for="(data, key) in tableData">
                                <template v-if="data.type == 'line_total'">
                                    <tr style="cursor: pointer;" @click="toggleDetails(data.line_id)" :class="{ opened: opened.includes(data.line_id) }">
                                        <td style="font-weight: 700;white-space: nowrap;"><i style="font-size: 14px;" :class="`fa fa-chevron-circle-${opened.includes(data.line_id) ? 'up text-danger' : 'right text-success'}`"></i> {{ data.type == 'line_total' ? 'Line: ' + data.line_name : data.type == 'floor_total' ? 'Floor Total' : 'Grand Total' }}</td>

                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.total_buyer }}</td>
                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.total_style }}</td>
                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.total_po }}</td>
                                        <td>&nbsp;</td>
                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.total_clr }}</td>
                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.total_clr_qty }}</td>
                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.in }}</td>
                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.total_in }}</td>
                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.out }}</td>
                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.total_out }}</td>
                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.wip }}</td>
                                        <td colspan="2">&nbsp;</td>
                                    </tr>
                                </template>
                                <template v-else-if="data.type == 'floor_total'">
                                    <tr style="background: #d7f9ff">
                                        <td style="font-weight: 700;" colspan="7">{{ 'Floor: ' + data.floor_name }}</td>

                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.in }}</td>
                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.total_in }}</td>
                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.out }}</td>
                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.total_out }}</td>
                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.wip }}</td>
                                        <td colspan="2">&nbsp;</td>
                                    </tr>
                                </template>
                                <template v-else-if="data.type == 'regular'">
                                    <tr v-if="opened.includes(data.line_id)">
                                        <td class="text-center"  :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.line }}</td>
                                        <td class="text-center" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.buyer }}</td>
                                        <td class="text-center" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.style }}</td>
                                        <td v-if="data.ref_pos" data-toggle="tooltip" data-placement="right" :title="`Ref Po: ${data.ref_pos}`" class="text-center text-yellow" style="white-space: nowrap; cursor: pointer;" :data-line-id="data.line_id" :data-po-id="data.po_id" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.po }}</td>
                                        <td v-else class="text-center" style="white-space: nowrap;" :data-line-id="data.line_id" :data-po-id="data.po_id" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.po }}</td>

                                        <td class="text-center" :data-line-id="data.line_id" :data-po-id="data.po_id" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.po_ex_fty }}</td>
                                        <td class="text-center" style="white-space: nowrap;" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.clr }}</td>
                                        <td class="text-center" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.clr_qty }}</td>

                                        <td class="text-center" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.in }}</td>
                                        <td class="text-center" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.total_in }}</td>
                                        <td class="text-center" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.out }}</td>
                                        <td class="text-center" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.total_out }}</td>
                                        <td class="text-center" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.wip }}</td>
                                        <td class="text-center" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'" :data-tollarance-date="data.tolarance_date">{{ data.expected_date }}</td>
                                        <td class="text-center" style="white-space: nowrap;" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : `background-color: ${data.remarks_class};color:${data.remarks_class ? 'white':'black'};`">{{ data.remarks }}</td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr style="background: #fffbd7" class="sticky-footer">
                                        <td style="font-weight: 700;" colspan="7">Grand Total</td>

                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.in }}</td>
                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.total_in }}</td>
                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.out }}</td>
                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.total_out }}</td>
                                        <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-center">{{ data.wip }}</td>
                                        <td colspan="2">&nbsp;</td>
                                    </tr>
                                </template>
                        </template> -->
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
</style>
