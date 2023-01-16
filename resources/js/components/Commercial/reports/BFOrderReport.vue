<template>
    <div class="col-md-12  hidden-print px-0">
        <div class="col-md-12 px-0 pb-0">
            <table class="table table-bordered table-sm">
                <thead>
                    <th class="bg-primary text-white text-center"><b>Level</b></th>
                    <th class="bg-primary text-white text-center"><b>Value</b></th>
                    <th class="bg-primary text-white text-center"><b>Percentage (%)</b></th>
                </thead>
                <tbody>
                    <tr style="background: rgba(174, 213, 129, 0.3);">
                        <th>Order Level</th>
                        <td class="text-right">{{ resultData.total_order_value }}</td>
                        <td class="text-center">{{ resultData.total_order_value_percentage }}%</td>

                    </tr>
                    <tr style="background: rgba(206,235,238,0.7);">
                        <th>PO Level</th>
                        <td class="text-right">{{ resultData.total_order_po_value }}</td>
                        <td class="text-center">{{ resultData.total_order_po_value_percentage }}%</td>
                    </tr>
                    <tr style="background: white;">
                        <th>Expected Stage</th>
                        <td class="text-right">{{ resultData.total_expected_value }}</td>
                        <td class="text-center">{{ resultData.total_expected_value_percentage }}%</td>

                    </tr>
                </tbody>
            </table>

        </div>
        <div class="sticky-heading col-md-12 px-0 pt-0">
            <div class="row m-0">
                <div class="col-md-1 text-left">
                    <!-- <a :href="`budget-and-costing-order-report?start_date=${start_date}&&end_date=${end_date}&&excel=download`" target="_blank"
                        type="button"
                        class="btn btn-sm btn-info hidden-print"
                        data-toggle="tooltip"
                        data-placement="top"
                        title=""
                        data-original-title="Excel Download"
                        style="font-size: 14px"
                    >
                        <i class="fa fa-file-excel-o"></i>
                    </a> -->
                </div>
                <div class="col-md-3 text-left"><b>Total Qty:</b> {{ total_qty }}</div>
                <div class="col-md-4 text-center">
                    <!-- <h5 style="font-weight:bold;">Order Details Report</h5> -->
                    <p style="font-weight:bold;">Date: {{ start_date }} To {{ end_date }}</p>
                </div>
                <div class="col-md-4 text-right pr-3"><b>Total Value:</b> {{ total_value }}</div>
            </div>
        </div>
        <div class="row m-0">
            <div class="col-md-12 px-0">
                <table class="table table-bordered table-sm">
                    <thead>
                        <th class="bg-primary text-white text-center sticky-head2">SL.</th>
                        <th class="bg-primary text-white text-center sticky-head2">Buyer</th>
                        <th class="bg-primary text-white text-center sticky-head2">Order No.</th>
                        <th class="bg-primary text-white text-center sticky-head2">Quantity</th>
                        <th class="bg-primary text-white text-center sticky-head2">Delivery Date</th>
                        <th class="bg-primary text-white text-center sticky-head2">Exp Date</th>
                        <!-- <th class="bg-primary text-white text-center sticky-head2">FOB</th> -->
                        <th class="bg-primary text-white text-center sticky-head2">Value</th>
                        <th class="bg-primary text-white text-center sticky-head2">PO No.</th>
                        <th class="bg-primary text-white text-center sticky-head2">PO Quantity</th>
                        <th class="bg-primary text-white text-center sticky-head2">Exp Date</th>
                        <th class="bg-primary text-white text-center sticky-head2">Value</th>
                    </thead>
                    <tbody>
                        <template v-if="Object.values(resultData.data).length > 0">
                            <template v-for="(data,i) in Object.values(resultData.data)">
                                <template v-if="parseInt(data.total_po) > 0">
                                    <tr v-for="(po,k) in data.po_list" :key="i+'_'+k" :style="`background:${data.background}`">
                                        <td :rowspan="data.total_po" v-if="k == 0" class="text-center">{{ i+1 }}</td>
                                        <td :rowspan="data.total_po" v-if="k == 0">{{ data.buyer }}</td>
                                        <td :rowspan="data.total_po" v-if="k == 0">{{ data.order_code }}</td>
                                        <td :rowspan="data.total_po" v-if="k == 0" class="text-center">{{ data.order_qty }}</td>
                                        <td :rowspan="data.total_po" v-if="k == 0" class="text-center">{{ data.order_delivery_date }}</td>
                                        <td :rowspan="data.total_po" v-if="k == 0" class="text-center"></td>
                                        <!-- <td :rowspan="data.total_po" v-if="k == 0" class="text-right">{{ data.order_fob }}</td> -->
                                        <td :rowspan="data.total_po" v-if="k == 0" class="text-right">{{ parseFloat(data.order_value).toFixed(2) }}</td>
                                        <td>{{ po.erp_po }}</td>
                                        <td class="text-center">{{ po.exqty }}</td>
                                        <td class="text-center">{{ po.exp_date }}</td>
                                        <td class="text-right">{{ parseFloat(po.po_value).toFixed(2) }}</td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr :key="i" :style="`background:${data.background}`">
                                        <td>{{ i+1 }}</td>
                                        <td>{{ data.buyer }}</td>
                                        <td>{{ data.order_code }}</td>
                                        <td class="text-center">{{ data.order_qty }}</td>
                                        <td class="text-center">{{ data.order_delivery_date }}</td>
                                        <td class="text-center">{{ data.exp_date }}</td>
                                        <!-- <td class="text-right">{{ data.order_fob }}</td> -->
                                        <td class="text-right">{{ parseFloat(data.order_value).toFixed(2) }}</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </template>
                            </template>
                        </template>
                        <template v-else>
                            <tr>
                                <td colspan="12" class="text-center text-danger"><b>No Data Found</b></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
  </template>

  <script>
  import moment from "moment";
  export default {
    name: "BFOrderReport",
    props: ["order_data","start_date","end_date"],
    data() {
      return {
        base_url: window.location.origin,
        loader: true,
        resultData: [],
        urldata: "",
        total_qty: 0,
        total_value: 0,
      };
    },

    methods: {

        report_preview() {
            let self = this;
            self.loader = true;
            axios
            .get("budget-and-costing-order-report", {params:{
                start_date: this.order_data.start_date,
                end_date: this.order_data.end_date,
                excel: "",
            }})
            .then((response) => {
                self.resultData = [];
                if (response.data.type === "success") {
                setTimeout(function () {
                    self.resultData = response.data;
                    self.total_qty = response.data.total_qty;
                    self.total_value = response.data.total_value;
                    $(".app-loader").hide();
                    self.loader = false;
                }, 1000);
                } else {
                $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            });
        },


    },
    created() {
        // this.loader = true;
        console.log(this.order_data);
        this.resultData = [];
        this.resultData = this.order_data;
        this.total_qty = this.order_data.total_qty;
        this.total_value = this.order_data.total_value;
        this.loader = false;
        // console.log(this.order_data);
    //   this.fields.buyer = this.serach_params.buyer;
    //   this.fields.unit = this.serach_params.unit;
    //   this.fields.month_year = this.serach_params.month_year;
      // this.fields.columns = this.availcolumn;
    //   this.report_preview();
    //   this.fields.excel = "download";
    //   this.urldata =
    //     "/merch/reports/builder/capacity_utilization_order_details_report_data?" +
    //     $.param(this.fields);
    },
  };
  </script>

  <style scoped>
  .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
  }

  .icon-input {
    margin-bottom: 10px;
    position: relative;
    top: 0px;
    /* left: 574px; */
  }
  .icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
  }
  .available-column{
      position: absolute;
    left: 0px;
    top: 69px;
    z-index: 999;
    border: 1px solid #dee2e6;
    background: white;
    height: 100%;
  }
  .sticky-heading{
      position: sticky;
      top:0;
      z-index: 999;
    background: white;
  }
  .sticky-head2{
    position: sticky;
    top:50px;
    z-index: 999;
  }
  .keeptogether {
      page-break-inside:avoid;
      break-inside: avoid;
      overflow-wrap: break-word;
      word-wrap: break-word;
      -ms-word-break: keep-all;
      word-break: keep-all;
      -ms-hyphens: auto;
      -moz-hyphens: auto;
      -webkit-hyphens: auto;
      hyphens: auto;
  }
  </style>
