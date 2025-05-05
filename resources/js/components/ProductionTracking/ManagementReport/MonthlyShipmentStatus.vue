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
        <!-- v-if="tableData.length > 0" -->
          <div class="col-md-12 px-3">
            <div class="headline">
                <div class="row">
                    <div class="col-sm-3" style="width: 25%; float: left;">
                        <button type="button" class="btn btn-sm btn-primary ml-3 mt-3"  @click="$parent.filterSectionToggle()"><i class="fa" :class="!$parent.filterSection ? 'fa-filter' : 'fa-times'" aria-hidden="true"></i></button>
                        <button @click="downloadExcel" class="btn btn-xs btn-success hidden-print ml-2 mt-3" style="padding: 5px 5px !important;" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                            <i class="fa fa-file-excel-o"></i>
                        </button>
                    </div>
                    <div class="col-sm-6" style="width: 50%; float: left;">
                        <h4 style="text-align: center; margin: 4px 10px; font-weight: 500;">
                            {{ headerData }}
                        </h4>
                    </div>
                    <div class="col-sm-3">
                        <!-- <span style="background-color: #25c825; width: 100px; height: 30px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Production by Scanning -->
                    </div>
                </div>
            </div>
            <br />
            <!-- style="height: calc(100vh - 185px);overflow: scroll;" -->
            <div class="cost_making"  >
                <table class="table table-bordered   table-head item-table-head table-quick table-sm" id="reportTable">

                    <tbody>
                        <tr>
                            <th colspan="8">
                                <h5 style="margin: 4px 10px; font-weight: 500;"><strong> {{ tableData.sumaryName ?? ''}}</strong> </h5>
                            </th>
                        </tr>
                        <tr>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">SL.No</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Buyer</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Ord Qty</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Sewing Done Qty</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Sewing Balance</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Wash WIP</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Finishing Done</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Finishing Balance</th>
                        </tr>

                        <tr v-for="(data, key) in tableData.sumaryData">
                            <td style="text-align: center; font-weight: 700;" >{{ key+1 }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.b_name }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.ord_qty }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.sewing_done_qty }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.sewing_balance }}</td>
                            <td style="text-align: center; font-weight: 700;">{{ data.wash_wip }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.finishing_done }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.finishing_balance }}</td>
                        </tr>
                        <tr>
                            <th style="text-align: center; font-weight: 700;background: #b3f7ff96;" colspan="2" >Total</th>
                            <th style="text-align: center; font-weight: 700;background: #b3f7ff96;" >{{ tableData.totalSumaryData.ord_qty }}</th>
                            <th style="text-align: center; font-weight: 700;background: #b3f7ff96;" >{{ tableData.totalSumaryData.sewing_done_qty }}</th>
                            <th style="text-align: center; font-weight: 700;background: #b3f7ff96;" >{{ tableData.totalSumaryData.sewing_balance }}</th>
                            <th style="text-align: center; font-weight: 700;background: #b3f7ff96;">{{ tableData.totalSumaryData.wash_wip }}</th>
                            <th style="text-align: center; font-weight: 700;background: #b3f7ff96;" >{{ tableData.totalSumaryData.finishing_done }}</th>
                            <th style="text-align: center; font-weight: 700;background: #b3f7ff96;" >{{ tableData.totalSumaryData.finishing_balance }}</th>
                        </tr>

                        <tr>
                            <td colspan="9">
                                <hr></hr>
                            </td>
                        </tr>
                        <template v-for="(weekly, key) in tableData.weeklyReportData">
                            <tr>
                                <th colspan="8">
                                    <h5 style="margin: 4px 10px; font-weight: 500;"><strong> {{ weekly.name }}</strong> </h5>
                                </th>
                            </tr>
                            <tr>
                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">SL.No</th>
                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Buyer</th>
                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Ord Qty</th>
                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Sewing Done Qty</th>
                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Sewing Balance</th>
                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Wash WIP</th>
                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Finishing Done</th>
                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Finishing Balance</th>
                            </tr>

                            <tr v-for="(data, key) in weekly.data">
                                <td style="text-align: center; font-weight: 700;" >{{ key+1 }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.b_name }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.ord_qty }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.sewing_done_qty }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.sewing_balance }}</td>
                                <td style="text-align: center; font-weight: 700;">{{ data.wash_wip }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.finishing_done }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.finishing_balance }}</td>
                            </tr>
                            <tr>
                                <th style="text-align: center; font-weight: 700;background: #b3f7ff96;" colspan="2" >Total</th>
                                <th style="text-align: center; font-weight: 700;background: #b3f7ff96;" >{{ weekly.total.ord_qty }}</th>
                                <th style="text-align: center; font-weight: 700;background: #b3f7ff96;" >{{ weekly.total.sewing_done_qty }}</th>
                                <th style="text-align: center; font-weight: 700;background: #b3f7ff96;" >{{ weekly.total.sewing_balance }}</th>
                                <th style="text-align: center; font-weight: 700;background: #b3f7ff96;">{{ weekly.total.wash_wip }}</th>
                                <th style="text-align: center; font-weight: 700;background: #b3f7ff96;" >{{ weekly.total.finishing_done }}</th>
                                <th style="text-align: center; font-weight: 700;background: #b3f7ff96;" >{{ weekly.total.finishing_balance }}</th>
                            </tr>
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
      name:"MonthlyShipmentStatus",
      props:['headerData','fields','tableData','by_qr'],
      data() {
          return {
              reportType:true,
              excelInProgress: false,
              excelDownloaded: false,
              opened: [],
            //   fields: {
            //     action: '',
            //   }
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
                window.open(location.origin + '/production-tracking/monthly_shipment_status_report_new/report-data-excel?' + $.param(this.fields), '_blank');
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
