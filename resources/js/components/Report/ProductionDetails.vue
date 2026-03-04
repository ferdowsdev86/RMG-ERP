<template>
   <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"  aria-modal="true" style="display: block">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
            <div class="modal-content">
                <div class="modal-header py-1">
                    <div class="col-md-9 text-left d-flex">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Challan List">
                            <i class="las la-chevron-right"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            {{ opr }} Production Details
                        </h5>
                    </div>
                    <div class="col-md-3 text-right">
                         <button v-if="(['sewing','finishing']).includes(opr)" type="button" class="btn btn-sm summary-btn hidden-print mt-1"
                                @click="summary = !summary" data-toggle="tooltip" data-placement="top" title="Summary"
                                data-original-title="Summary" style="font-size: 14px">
                                <i class="fa" :class="summary === true ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>
                                {{ summary === true ? 'Hide Details' : 'Show Details' }}
                            </button>
                            <button type="button" class="btn btn-sm btn-success hidden-print"
                            @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                            data-original-title="Excel Download" style="font-size: 14px">
                            <i class="fa fa-file-excel-o"></i>
                        </button>
                       <a target="_blank" class="btn btn-sm btn-danger ml-3" :href="`/production/production-report?${$parent.urlEncode()}&opr=${opr}&pdf=download`"><i class="fa fa-file-pdf-o text-white"></i></a>
                    </div>
                </div>
                <div class="modal-body" style="padding: 0px 5px;position: relative;">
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
                    <div v-else class="col-md-12" id="printarea">
                        <template v-if="(['sewing','finishing']).includes(opr)">
                            <template v-if="Object.keys(report_data).length">
                                <template v-for="(value,i) in report_data.report">
                                    <div class="content py-5 px-3 w-100" :key="i">
                                        <table style="width: 100%;" border="0">
                                            <tr>
                                                <td style="width: 100%;text-align:center;">
                                                    <h3 style="text-transform: uppercase;font-size:14px;font-weight:bold;">{{value.unit_name}}</h3>
                                                    <h4 style="text-transform: uppercase;font-size:13px;font-weight:bold;">{{report_data.title}}</h4>
                                                    <h5 style="text-transform: uppercase;font-size:12px;font-weight:bold;">{{report_data.date}}</h5>
                                                </td>
                                            </tr>
                                        </table>
                                        <table class="table table-bordered table-hover table-head cutsom-table" style="width:100%;margin-top:20px;margin-bottom:0;font-size:14px;text-align:left" cellpadding="5">
                                            <thead class="table-head">
                                                <tr>
                                                    <th class="bg-primary text-white text-center">LINE</th>
                                                    <th class="bg-primary text-white text-center">BUYER</th>
                                                    <th class="bg-primary text-white text-center">STYLE</th>
                                                    <th class="bg-primary text-white text-center">ORDER</th>
                                                    <th class="bg-primary text-white text-center">PO NO</th>
                                                    <th class="bg-primary text-white text-center">DELIVERY DATE</th>
                                                    <th class="bg-primary text-white text-center">COLOR</th>
                                                    <th class="bg-primary text-white text-center">OR/Qty</th>
                                                    <th class="bg-primary text-white text-center">D/INPUT</th>
                                                    <th class="bg-primary text-white text-center">T/INPUT</th>
                                                    <th class="bg-primary text-white text-center">D/OUTPUT</th>
                                                    <th class="bg-primary text-white text-center">T/OUTPUT</th>
                                                    <th class="bg-primary text-white text-center">T/REJECT</th>
                                                    <th class="bg-primary text-white text-center">WIP</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                <template  v-for="(floor,j) in value.floors">
                                                    <template  v-for="(line, k) in floor.lines">
                                                        <tr v-for="(po,l) in line.po_list" :key="`${i}_${j}_${k}_${l}`" v-show="line.expand">
                                                            <td>{{ line.name }}</td>
                                                            <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ po.os_order_no ? 'GSL' : po.b_name }}</td>
                                                            <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ po.os_style ? po.os_style : po.stl_no }}</td>
                                                            <td style="text-align: center;">{{ po.os_order_no ? po.os_order_no : po.order_no  }}</td>
                                                            <td style="text-align: center;white-space: nowrap;">{{ po.po_no }}</td>
                                                            <td style="text-align: center;white-space: nowrap;">{{ po.po_ex_fty }}</td>
                                                            <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ po.clr_name }}</td>
                                                            <td style="text-align: center;">{{ po.po_qty }}</td>
                                                            <td style="text-align: center;"><b>{{ po.day_in }}</b></td>
                                                            <td style="text-align: center;">{{ po.total_in }}</td>
                                                            <td style="text-align: center;"><b>{{ po.day_out }}</b></td>
                                                            <td style="text-align: center;">{{ po.total_out }}</td>
                                                            <td style="text-align: center;">{{ po.total_reject }}</td>
                                                            <td style="text-align: center;"><b>{{ po.wip }}</b></td>
                                                        </tr>

                                                        <tr :key="`${j}_${k}`">
                                                            <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="white-space: nowrap;"><b><i class="fa hidden-print cursor-pointer fs-18 mr-3"
                                                                        :class="line.expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"
                                                                        @click="line.expand = !line.expand"></i> Line: {{ line.name }}</b></td>
                                                            <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_buyer }}</b></td>
                                                            <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_style }}</b></td>
                                                            <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_order }}</b></td>
                                                            <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_po }}</b></td>
                                                            <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"></td>
                                                            <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_clr }}</b></td>
                                                            <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_po_qty }}</b></td>
                                                            <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_day_in }}</b></td>
                                                            <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_in }}</b></td>
                                                            <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_day_out }}</b></td>
                                                            <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_out }}</b></td>
                                                            <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_reject }}</b></td>
                                                            <td :style="line.expand ? 'background:#d5ffc2;' : ''" style="text-align: center;"><b>{{ line.total_wip }}</b></td>
                                                        </tr>
                                                    </template>
                                                    <tr :key="`${j}`">
                                                        <td style="white-space: nowrap;background:#d7f9ff;"><b>Floor: {{ floor.name }}</b></td>
                                                        <td style="text-align: center;background:#d7f9ff;"></td>
                                                        <td style="text-align: center;background:#d7f9ff;"></td>
                                                        <td style="text-align: center;background:#d7f9ff;"></td>
                                                        <td style="text-align: center;background:#d7f9ff;"></td>
                                                        <td style="text-align: center;background:#d7f9ff;"></td>
                                                        <td style="text-align: center;background:#d7f9ff;"></td>
                                                        <td style="text-align: center;background:#d7f9ff;"><b>{{ floor.total_po_qty }}</b></td>
                                                        <td style="text-align: center;background:#d7f9ff;"><b>{{ floor.total_day_in }}</b></td>
                                                        <td style="text-align: center;background:#d7f9ff;"><b>{{ floor.total_in }}</b></td>
                                                        <td style="text-align: center;background:#d7f9ff;"><b>{{ floor.total_day_out }}</b></td>
                                                        <td style="text-align: center;background:#d7f9ff;"><b>{{ floor.total_out }}</b></td>
                                                        <td style="text-align: center;background:#d7f9ff;"><b>{{ floor.total_reject }}</b></td>
                                                        <td style="text-align: center;background:#d7f9ff;"><b>{{ floor.total_wip }}</b></td>
                                                    </tr>
                                                </template>
                                                <tr :key="`${i}_footer`">
                                                    <td style="background:#fffbd7;white-space: nowrap;"><b>Grand Total</b></td>
                                                    <td style="text-align: center;background:#fffbd7;"></td>
                                                    <td style="text-align: center;background:#fffbd7;"></td>
                                                    <td style="text-align: center;background:#fffbd7;"></td>
                                                    <td style="text-align: center;background:#fffbd7;"></td>
                                                    <td style="text-align: center;background:#fffbd7;"></td>
                                                    <td style="text-align: center;background:#fffbd7;"></td>
                                                    <td style="text-align: center;background:#fffbd7;"><b>{{ value.total_po_qty }}</b></td>
                                                    <td style="text-align: center;background:#fffbd7;"><b>{{ value.total_day_in }}</b></td>
                                                    <td style="text-align: center;background:#fffbd7;"><b>{{ value.total_in }}</b></td>
                                                    <td style="text-align: center;background:#fffbd7;"><b>{{ value.total_day_out }}</b></td>
                                                    <td style="text-align: center;background:#fffbd7;"><b>{{ value.total_out }}</b></td>
                                                    <td style="text-align: center;background:#fffbd7;"><b>{{ value.total_reject }}</b></td>
                                                    <td style="text-align: center;background:#fffbd7;"><b>{{ value.total_wip }}</b></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </template>
                            </template>
                        </template>
                        <template v-else>
                            <template v-if="Object.keys(report_data).length">
                                <template v-for="(value,i) in report_data.report">
                                    <div class="content py-5 px-3 w-100" :key="i">
                                        <table style="width: 100%;" border="0">
                                            <tr>
                                                <td style="width: 100%;text-align:center;">
                                                    <h3 style="text-transform: uppercase;font-size:14px;font-weight:bold;">{{value.unit_name}}</h3>
                                                    <h4 style="text-transform: uppercase;font-size:13px;font-weight:bold;">{{report_data.title}}</h4>
                                                    <h5 style="text-transform: uppercase;font-size:12px;font-weight:bold;">{{report_data.date}}</h5>
                                                </td>
                                            </tr>
                                        </table>
                                        <table class="table table-bordered table-hover table-head cutsom-table" style="width:100%;margin-top:20px;margin-bottom:0;font-size:14px;text-align:left" cellpadding="5">
                                            <thead class="table-head">
                                                <tr>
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
                                            <tbody>
                                                <tr v-for="(po,j) in value.po_list" :key="`${i}_${j}`">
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

                                                <tr :key="`${i}_footer`">
                                                    <td style="background:#fffbd7;white-space: nowrap;" colspan="6"><b>Grand Total</b></td>
                                                    <td style="text-align: center;background:#fffbd7;"><b>{{ value.po_qty }}</b></td>
                                                    <td style="text-align: center;background:#fffbd7;"><b>{{ value.cut_plan_qty }}</b></td>
                                                    <td style="text-align: center;background:#fffbd7;"><b>{{ value.cut_plan_pct }}%</b></td>
                                                    <td style="text-align: center;background:#fffbd7;"><b>{{ value.day_cut_qty }}</b></td>
                                                    <td style="text-align: center;background:#fffbd7;"><b>{{ value.cut_qty }}</b></td>
                                                    <td style="text-align: center;background:#fffbd7;"><b>{{ value.balance_cut_qty }}</b></td>
                                                    <td style="text-align: center;background:#fffbd7;"><b>{{ value.cut_pct }}</b></td>
                                                    <td style="text-align: center;background:#fffbd7;"><b>{{ value.day_sewing_in_qty }}</b></td>
                                                    <td style="text-align: center;background:#fffbd7;"><b>{{ value.sewing_in_qty }}</b></td>
                                                    <td style="text-align: center;background:#fffbd7;"><b>{{ value.sewing_in_balance_qty }}</b></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </template>
                            </template>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import * as XLSX from "xlsx-js-style";
export default {
    name:"ProductionDetails",
    props:["opr"],
    data() {
        return {
            loader:true,
            report_data:[],
            summary:false
        }
    },
    watch:{
        'summary': function(newVal, oldVal) {
            this.report_data.report.forEach(value=>{
                value.floors.forEach(floor=>{
                    floor.lines.forEach(line => line.expand = newVal);
                });
            });
        }
    },
    created() {
        this.fetchData();
    },
    methods:{
        async fetchData()
        {
            await axios.get(`/production/production-report?${this.$parent.urlEncode()}&opr=${this.opr}`)
            .then(response => {
                this.report_data = response.data;
            })
            .finally(error => {
                this.loader = false;
            })
        },
        excelDownload() {
          const table = document.getElementById("printarea");
          const worksheet = XLSX.utils.table_to_sheet(table);
          const workbook = XLSX.utils.book_new();

          const range = XLSX.utils.decode_range(worksheet["!ref"]);

          for (let R = range.s.r; R <= range.e.r; ++R) {
            for (let C = range.s.c; C <= range.e.c; ++C) {
              const cellRef = XLSX.utils.encode_cell({ r: R, c: C });
              const cell = worksheet[cellRef];
              if (!cell) continue;

              // ===== STYLE SETTINGS =====
              const baseBorder = {
                top: { style: "thin", color: { rgb: "000000" } },
                bottom: { style: "thin", color: { rgb: "000000" } },
                left: { style: "thin", color: { rgb: "000000" } },
                right: { style: "thin", color: { rgb: "000000" } },
              };

              // Summary header (first row)
              if (R === 0) {
                cell.s = {
                  fill: { fgColor: { rgb: "C6EFCE" } }, // light green
                  font: { bold: true, color: { rgb: "000000" } },
                  alignment: { horizontal: "center", vertical: "center", wrapText: true },
                  border: baseBorder,
                };
              }
              // Body rows
              else {
                cell.s = {
                  border: baseBorder,
                  alignment: { horizontal: "left", vertical: "center" },
                };
              }
            }
          }

          // Optional: Auto column width
          const colCount = range.e.c - range.s.c + 1;
          worksheet["!cols"] = Array.from({ length: colCount }, () => ({ wch: 15 }));

          XLSX.utils.book_append_sheet(workbook, worksheet, "Sheet1");
          XLSX.writeFile(workbook, this.opr+"-daily-line-input-output-status.xlsx");
        },
        /*excelDownload() {
            var myBlob =  new Blob( [$("#printarea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "daily-finishing-line-input-output-status.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },*/
    }
}
</script>

<style scoped>
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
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
.line-bg { background: #d5ffc2; }
.floor-bg { background: #d7f9ff; }
.total-bg { background: #fffbd7; }
.teal-bg{background: #E0F2F1;}
.orange-bg{background: #FFF3E0;}

.cutsom-table th,
.cutsom-table td{font-size:11px !important;}
</style>
