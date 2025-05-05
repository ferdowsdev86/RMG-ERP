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
            <div class="cost_making"  style="height: calc(100vh - 185px);overflow: scroll;">
                <template v-if="reportType">
                    <table class="table table-bordered table-hover table-fixed table-head item-table-head table-quick table-sm" id="reportTable">
                        <thead>
                            <tr class="sticky-head">
                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">SL.No</th>
                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Buyer</th>
                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Today Shipment</th>
                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Total Shipment</th>
                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Short</th>
                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Excess</th>
                                <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Average</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th colspan="6">
                                    <strong> {{ "Regular" }} </strong>
                                </th>
                            </tr>
                            
                            <tr v-for="(data, key) in tableData.regular">
                                <td style="text-align: center; font-weight: 700;" >{{ key+1 }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.b_shortname }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.today_shipment_qty }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.shipment_qty }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.short_qty }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.excess_qty }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.average_qty }}</td>
                            </tr>
                            <tr style="background: #212529b8;">
                                <th style="font-weight: 700;background: #ceebee;" colspan="2">Total</th>
                                <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.regularTotal.totalTodayShipmentQty }}</th>
                                <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.regularTotal.shipmentQty }}</th>
                                <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.regularTotal.shortQty }}</th>
                                <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.regularTotal.excessQty }}</th>
                                <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.regularTotal.averageQty }}</th>
                            </tr>
                            <tr>
                                <th colspan="6">
                                <strong> {{ "Sub Contract" }}</strong>
                                </th>
                            </tr>

                            <tr v-for="(data, key) in tableData.subContract">
                                <td style="text-align: center; font-weight: 700;" >{{ key+1 }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.b_shortname }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.today_shipment_qty }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.shipment_qty }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.short_qty }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.excess_qty }}</td>
                                <td style="text-align: center; font-weight: 700;" >{{ data.average_qty }}</td>
                            </tr>
                            <tr style="background: #212529b8;">
                                <th style="font-weight: 700;background: #ceebee;" colspan="2">Total</th>
                                <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.subContractTotal.totalTodayShipmentQty }}</th>
                                <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.subContractTotal.shipmentQty }}</th>
                                <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.subContractTotal.shortQty }}</th>
                                <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.subContractTotal.excessQty }}</th>
                                <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.subContractTotal.averageQty }}</th>
                            </tr>

                            <tr style="background: #212529b8;">
                                <th style="font-weight: 700;background: #b3f7ff96;" colspan="2">Grand Total</th>
                                <th style="font-weight: 700;background: #b3f7ff96;" class="text-center">{{ tableData.regularTotal.totalTodayShipmentQty +tableData.subContractTotal.totalTodayShipmentQty }}</th>
                                <th style="font-weight: 700;background: #b3f7ff96;" class="text-center">{{ tableData.regularTotal.shipmentQty + tableData.subContractTotal.shipmentQty }}</th>
                                <th style="font-weight: 700;background: #b3f7ff96;" class="text-center">{{ tableData.regularTotal.shortQty + tableData.subContractTotal.shortQty }}</th>
                                <th style="font-weight: 700;background: #b3f7ff96;" class="text-center">{{ tableData.regularTotal.excessQty + tableData.subContractTotal.excessQty }}</th>
                                <th style="font-weight: 700;background: #b3f7ff96;" class="text-center">{{ tableData.regularTotal.averageQty + tableData.subContractTotal.averageQty }}</th>
                            </tr>
                        </tbody>
                    </table>
                </template>
                <table class="table table-bordered table-hover table-fixed table-head item-table-head table-quick table-sm" id="reportTable">
                    <thead>
                        <tr class="sticky-head">
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">SL.No</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Buyer</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Shipment Plan Qty</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Shipment <br>Done Qty</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Waiting For  Shipment <br>(Pass Goods)</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Pass Goods + Ttl <br> Shipment</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Short</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Excess</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Average</th>
                            <th style="vertical-align: middle; text-align: center; background: linear-gradient(to right,#089bab 0,#0db5c8 100%); color: #ffffff;">Balance Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th colspan="10">
                                <strong> {{ "Regular" }} </strong>
                            </th>
                        </tr>
                        
                        <tr v-for="(data, key) in tableData.regular">
                            <td style="text-align: center; font-weight: 700;" >{{ key+1 }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.b_shortname }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.total_po_qty }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.shipment_qty }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.waiting_shipment_qty }}</td>
                            <td style="text-align: center; font-weight: 700;">{{ data.pass_goods_shipment_qty }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.short_qty }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.excess_qty }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.average_qty }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.balance_qty }}</td>
                        </tr>
                        <tr style="background: #212529b8;">
                            <th style="font-weight: 700;background: #ceebee;" colspan="2">Total</th>
                            <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.regularTotal.totalPoQty }}</th>
                            <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.regularTotal.shipmentQty }}</th>
                            <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.regularTotal.waitingShipmentQty }}</th>
                            <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.regularTotal.passGoodsShipmentQty }}</th>
                            <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.regularTotal.shortQty }}</th>
                            <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.regularTotal.excessQty }}</th>
                            <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.regularTotal.averageQty }}</th>
                            <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.regularTotal.balanceQty }}</th>
                        </tr>
                        <tr>
                            <th colspan="10">
                               <strong> {{ "Sub Contract" }}</strong>
                            </th>
                        </tr>

                        <tr v-for="(data, key) in tableData.subContract">
                            <td style="text-align: center; font-weight: 700;" >{{ key+1 }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.b_shortname }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.total_po_qty }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.shipment_qty }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.waiting_shipment_qty }}</td>
                            <td style="text-align: center; font-weight: 700;">{{ data.pass_goods_shipment_qty }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.short_qty }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.excess_qty }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.average_qty }}</td>
                            <td style="text-align: center; font-weight: 700;" >{{ data.balance_qty }}</td>
                        </tr>
                        <tr style="background: #212529b8;">
                            <th style="font-weight: 700;background: #ceebee;" colspan="2">Total</th>
                            <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.subContractTotal.totalPoQty }}</th>
                            <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.subContractTotal.shipmentQty }}</th>
                            <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.subContractTotal.waitingShipmentQty }}</th>
                            <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.subContractTotal.passGoodsShipmentQty }}</th>
                            <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.subContractTotal.shortQty }}</th>
                            <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.subContractTotal.excessQty }}</th>
                            <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.subContractTotal.averageQty }}</th>
                            <th style="font-weight: 700;background: #ceebee;" class="text-center">{{ tableData.subContractTotal.balanceQty }}</th>
                        </tr>

                        <tr style="background: #212529b8;">
                            <th style="font-weight: 700;background: #b3f7ff96;" colspan="2">Grand Total</th>
                            <th style="font-weight: 700;background: #b3f7ff96;" class="text-center">{{ tableData.regularTotal.totalPoQty +tableData.subContractTotal.totalPoQty }}</th>
                            <th style="font-weight: 700;background: #b3f7ff96;" class="text-center">{{ tableData.regularTotal.shipmentQty + tableData.subContractTotal.shipmentQty }}</th>
                            <th style="font-weight: 700;background: #b3f7ff96;" class="text-center">{{ tableData.regularTotal.waitingShipmentQty + tableData.subContractTotal.waitingShipmentQty }}</th>
                            <th style="font-weight: 700;background: #b3f7ff96;" class="text-center">{{  tableData.regularTotal.passGoodsShipmentQty + tableData.subContractTotal.passGoodsShipmentQty }}</th>
                            <th style="font-weight: 700;background: #b3f7ff96;" class="text-center">{{ tableData.regularTotal.shortQty + tableData.subContractTotal.shortQty }}</th>
                            <th style="font-weight: 700;background: #b3f7ff96;" class="text-center">{{ tableData.regularTotal.excessQty + tableData.subContractTotal.excessQty }}</th>
                            <th style="font-weight: 700;background: #b3f7ff96;" class="text-center">{{ tableData.regularTotal.averageQty + tableData.subContractTotal.averageQty }}</th>
                            <th style="font-weight: 700;background: #b3f7ff96;" class="text-center">{{ tableData.regularTotal.balanceQty + tableData.subContractTotal.balanceQty }}</th>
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
      name:"ShipmentStatus",
      props:['headerData','fields','tableData','by_qr'],
      data() {
          return {
              reportType:true,
              excelInProgress: false,
              excelDownloaded: false,
              opened: [],
          }
      },
      computed: {
            // totalPoQty() {
            //     return this.tableData.regular.reduce((i, val) => {
            //         return i + parseInt(val.total_po_qty ?? 0);
            //     }, 0);
            // },
            // waitingShipmentQty() {
            //     return this.tableData.regular.reduce((i, val) => {
            //         return i + parseInt(val.waiting_shipment_qty ?? 0);
            //     }, 0);
            // },
            // shipmentQty() {
            //     return this.tableData.regular.reduce((i, val) => {
            //         return i + parseInt(val.short_qty ?? 0);
            //     }, 0);
            // },
            // passGoodsShipmentQty() {
            //     return this.tableData.regular.reduce((i, val) => {
            //         return i + parseInt(val.pass_goods_shipment_qty ?? 0);
            //     }, 0);
            // },
            // shortQty() {
            //     return this.tableData.regular.reduce((i, val) => {
            //         return i + parseInt(val.short_qty ?? 0);
            //     }, 0);
            // },
            // excessQty() {
            //     return this.tableData.regular.reduce((i, val) => {
            //         return i + parseInt(val.excess_qty ?? 0);
            //     }, 0);
            // },
            // averageQty() {
            //     return this.tableData.regular.reduce((i, val) => {
            //         return i + parseInt(val.average_qty ?? 0);
            //     }, 0);
            // },
            // balanceQty() {
            //     return this.tableData.regular.reduce((i, val) => {
            //         return i + parseInt(val.balance_qty ?? 0);
            //     }, 0);
            // }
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
                window.open(location.origin + '/production-tracking/shipment_status_report_new/report-data-excel?' + $.param(this.fields), '_blank');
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
