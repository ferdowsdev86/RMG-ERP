<template>
    <div
      id="right_modal_item"
      tabindex="-1"
      role="dialog"
      aria-labelledby="right_modal_item"
      class="modal right fade show"
      style="display: block"
      aria-modal="true"
    >
      <div role="document" class="modal-dialog modal-lg right-modal-width">
        <div class="modal-content">
          <div class="modal-header">
            <div class="row w-100">
              <div class="col-md-8">
                <a style="float:left;"
                  data-toggle="tooltip"
                  data-dismiss="modal"
                  data-placement="top"
                  title=""
                  data-original-title="Back"
                  class="view prev_btn"
                  @click="$emit('hideModal', '')"
                  ><i class="las la-chevron-left"></i
                ></a>
                <h5 style="float:left;"
                  id="modal-title-right"
                  class="modal-title right-modal-title text-center">
                  Order Details Report
                </h5>

              </div>
              <div class="col-md-4">
                <!-- <div class="icon-input">
                  <input
                    class="form-control float-right"
                    style="width: 250px"
                    type="text"
                    v-model="searchValue"
                    @input="setSearchBoxTextToUrlParam"
                  />
                  <i class="fa fa-search"></i>
                </div> -->
              </div>
            </div>
          </div>
          <div class="modal-body">
            <div id="content-result" class="modal-content-result">
              <div class="panel">
                <div class="panel-body pb-5" id="panel-body-section">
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
                  <div v-else class="row" >
                        <div class="col-md-12 text-center">
                            <h5 style="font-weight:bold;">Order Details Report</h5>
                            <p style="font-weight:bold;">Date: {{ order_data.start_date }} To {{ order_data.end_date }}</p>
                        </div>
                        <div class="col-md-6 text-left"><b>Total Qty:</b> {{ total_qty }}</div>
                        <div class="col-md-6 text-right"><b>Total Value:</b> {{ total_value }}</div>
                        <div class="col-md-12">
                            <table class="table table-bordered table-small">
                                <thead>
                                    <th class="bg-primary text-white">SL.</th>
                                    <th class="bg-primary text-white">Order No.</th>
                                    <th class="bg-primary text-white">Quantity</th>
                                    <th class="bg-primary text-white">Exp Date</th>
                                    <th class="bg-primary text-white">FOB</th>
                                    <th class="bg-primary text-white">Value</th>
                                    <th class="bg-primary text-white">PO No.</th>
                                    <th class="bg-primary text-white">Quantity</th>
                                    <th class="bg-primary text-white">Exp Date</th>
                                    <th class="bg-primary text-white">Value</th>
                                </thead>
                                <tbody>
                                    <template v-if="resultData.length > 0">
                                        <template v-for="(data,i) in resultData">
                                            <template v-if="parseInt(data.total_po) > 0">
                                                <tr v-for="(po,k) in data.po_list" :key="i+'_'+k">
                                                    <td :rowspan="data.total_po" v-if="k == 0">{{ i+1 }}</td>
                                                    <td :rowspan="data.total_po" v-if="k == 0">{{ data.order_code }}</td>
                                                    <td :rowspan="data.total_po" v-if="k == 0">{{ data.order_qty }}</td>
                                                    <td :rowspan="data.total_po" v-if="k == 0">{{ data.order_delivery_date }}</td>
                                                    <td :rowspan="data.total_po" v-if="k == 0">{{ data.fob }}</td>
                                                    <td :rowspan="data.total_po" v-if="k == 0">{{ parseFloat(data.total_order_fob).toFixed(2) }}</td>
                                                    <td>{{ po.po_no }}</td>
                                                    <td>{{ po.po_qty }}</td>
                                                    <td>{{ po.po_ex_fty }}</td>
                                                    <td>{{ parseFloat(po.total_order_fob).toFixed(2) }}</td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr :key="i">
                                                    <td>{{ i+1 }}</td>
                                                    <td>{{ data.order_code }}</td>
                                                    <td>{{ data.order_qty }}</td>
                                                    <td>{{ data.order_delivery_date }}</td>
                                                    <td>{{ data.fob }}</td>
                                                    <td>{{ parseFloat(data.total_order_fob).toFixed(2) }}</td>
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
                                            <td colspan="11" class="text-center text-danger"><b>No Data Found</b></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </template>

  <script>
  import moment from "moment";
  export default {
    name: "BFOrderReport",
    props: ["order_data"],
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
            .post("budget-and-costing-order-report", {
                order_data: this.order_data.orders,
            })
            .then((response) => {
                self.resultData = [];
                if (response.data.type === "success") {
                setTimeout(function () {
                    self.resultData = response.data.data;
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
        // console.log(this.order_data);
    //   this.fields.buyer = this.serach_params.buyer;
    //   this.fields.unit = this.serach_params.unit;
    //   this.fields.month_year = this.serach_params.month_year;
      // this.fields.columns = this.availcolumn;
      this.report_preview();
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
