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
      <div class="row" v-else>
          <div class="col-md-12 px-3" v-if="tableData.length > 0">
            <div class="headline">
                <div class="row">
                    <div class="col-sm-3" style="width: 25%; float: left;">
                        <button type="button" class="btn btn-sm btn-primary ml-3 mt-3"  @click="$parent.filterSectionToggle()"><i class="fa" :class="!$parent.filterSection ? 'fa-filter' : 'fa-times'" aria-hidden="true"></i></button>
                        <button @click="downloadExcel" class="btn btn-xs btn-success hidden-print ml-2 mt-3" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                            <i class="fa fa-file-excel-o"></i>
                        </button>
                    </div>
                    <div class="col-sm-6" style="width: 50%; float: left;">
                        <h4 style="margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;">{{ headerData.unit_name }} ({{ headerData.floor_name}}) <br /></h4>
                        <h5 style="text-align: center; margin: 4px 10px; font-weight: 500;">
                            Daily Finishing Line Input Output Status <br />
                            Date : {{ headerData.production_date }}
                        </h5>
                    </div>
                    <div class="col-sm-3">
                        <!-- <span style="background-color: #25c825; width: 100px; height: 30px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Production by Scanning -->
                    </div>
                </div>
            </div>
            <br />
            <div class="cost_making"  style="height: calc(100vh - 185px);overflow: scroll;">
                <table class="table table-bordered table-hover table-fixed table-head item-table-head table-quick table-sm" id="reportTable">
                    <thead>
                        <tr class="sticky-head">
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">LINE</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">BUYER</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">STYLE</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">PO NO</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">DELIVERY DATE</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">COLOR</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">OR/Qty</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">D/INPUT</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">T/INPUT</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">D/OUTPUT</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">T/OUTPUT</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">WIP</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">EXPECTED DATE</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">REMARKS</th>
                        </tr>
                    </thead>

                    <tbody>
                        <template v-for="(data, key) in tableData">
                            <!-- <tr :style="data.type != 'regular' ? 'background: rgb(247, 247, 247);' : ''"> -->

                                <template v-if="data.type == 'line_total'">
                                    <tr style="cursor: pointer;" @click="toggleDetails(data.line_id)" :class="{ opened: opened.includes(data.line_id) }">
                                        <td style="font-weight: 700;white-space: nowrap;"><i style="font-size: 14px;" :class="`fa fa-chevron-circle-${opened.includes(data.line_id) ? 'up text-danger' : 'right text-success'}`"></i> {{ data.type == 'line_total' ? 'Line: ' + data.line_name : data.type == 'floor_total' ? 'Floor Total' : 'Grand Total' }}</td>

                                        <td style="text-align: center;" :style="data.type != 'regular' ? 'font-weight: 700' : ''">{{ data.total_buyer }}</td>
                                        <td style="text-align: center;" :style="data.type != 'regular' ? 'font-weight: 700' : ''">{{ data.total_style }}</td>
                                        <td style="text-align: center;" :style="data.type != 'regular' ? 'font-weight: 700' : ''">{{ data.total_po }}</td>
                                        <td style="text-align: center;">&nbsp;</td>
                                        <td style="text-align: center;" :style="data.type != 'regular' ? 'font-weight: 700' : ''">{{ data.total_clr }}</td>
                                        <td style="text-align: center;" :style="data.type != 'regular' ? 'font-weight: 700' : ''">{{ data.total_clr_qty }}</td>
                                        <td style="text-align: center;" :style="data.type != 'regular' ? 'font-weight: 700' : ''">{{ data.in }}</td>
                                        <td style="text-align: center;" :style="data.type != 'regular' ? 'font-weight: 700' : ''">{{ data.total_in }}</td>
                                        <td style="text-align: center;" :style="data.type != 'regular' ? 'font-weight: 700' : ''">{{ data.out }}</td>
                                        <td style="text-align: center;" :style="data.type != 'regular' ? 'font-weight: 700' : ''">{{ data.total_out }}</td>
                                        <td style="text-align: center;" :style="data.type != 'regular' ? 'font-weight: 700' : ''">{{ data.wip }}</td>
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
                                        <td class="text-center" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.line }}</td>
                                        <td class="text-center" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.buyer }}</td>
                                        <td class="text-center" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.style }}</td>
                                        <td v-if="data.ref_pos" data-toggle="tooltip" data-placement="right" :title="`Ref Po: ${data.ref_pos}`" class="text-center text-yellow" style="white-space: nowrap; cursor: pointer;" :data-line-id="data.line_id" :data-po-id="data.po_id" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.po }}</td>
                                        <td v-else class="text-center" style="white-space: nowrap;" :data-line-id="data.line_id" :data-po-id="data.po_id" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.po }}</td>

                                        <td class="text-center" :data-line-id="data.line_id" :data-po-id="data.po_id" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.po_ex_fty }}</td>
                                        <td class="text-center" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.clr }}</td>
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
                        </template>
                        <!-- <template v-for="(data, key) in tableData">
                            <template v-if="data.type == 'line_total'">
                                <tr :style="`background: rgb(247, 247, 247); cursor: pointer;`" @click="toggleDetails(data.line_id)" :class="{ opened: opened.includes(data.line_id) }">
                                    <td colspan="6" style="font-weight: 700;">{{ data.type == 'line_total' ? 'Total: Line ' + data.line_name : data.type == 'floor_total' ? 'Floor Total' : 'Grand Total' }}</td>
                                    <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-right">{{ data.in }}</td>
                                    <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-right">{{ data.total_in }}</td>
                                    <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-right">{{ data.out }}</td>
                                    <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-right">{{ data.total_out }}</td>
                                    <td :style="data.type != 'regular' ? 'font-weight: 700' : ''" class="text-right">{{ data.wip }}</td>
                                </tr>
                            </template>
                            <template v-if="data.type == 'regular'">
                                <tr v-if="opened.includes(data.line_id)">
                                    <td :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.line }}</td>
                                    <td :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.buyer }}</td>
                                    <td :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.style }}</td>
                                    <td :data-line-id="data.line_id" :data-po-id="data.po_id" :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.po }}</td>
                                    <td :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.clr }}</td>
                                    <td :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.clr_qty }}</td>

                                    <td :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.in }}</td>
                                    <td :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.total_in }}</td>
                                    <td :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.out }}</td>
                                    <td :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.total_out }}</td>
                                    <td :style="by_qr.findIndex(qr => qr.po_id == data.po_id || qr.hr_line_id == data.line_id) != -1 ? 'background-color: #c7eed8' : 'background-color: white'">{{ data.wip }}</td>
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
      name:"FinishingWIPReport",
      props:['headerData','fields','tableData','by_qr'],
      data() {
          return {
              excelInProgress: false,
              excelDownloaded: false,
              opened: [],
          }
      },
      methods: {
            toggleDetails(id) {
                const index = this.opened.indexOf(id);
                if (index > -1) {
                    this.opened.splice(index, 1)
                } else {
                    this.opened.push(id)
                }
            },
            downloadExcel() {
                this.fields.action = 'excel';
                window.open(location.origin + '/production-tracking/finishing_wip_projection_report_excel?' + $.param(this.fields), '_blank');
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
