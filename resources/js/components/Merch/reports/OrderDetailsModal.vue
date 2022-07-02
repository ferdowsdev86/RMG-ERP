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
          <a
            data-toggle="tooltip"
            data-dismiss="modal"
            data-placement="top"
            title=""
            data-original-title="Back"
            class="view prev_btn"
            @click="$emit('hideModal','')"
            ><i class="las la-chevron-left"></i
          ></a>
          <h5
            id="modal-title-right"
            class="modal-title right-modal-title text-center"
          >
            Order Details Report
          </h5>
          <button
            type="button"
            class="btn btn-sm btn-primary hidden-print"
            @click="printReport"
            data-toggle="tooltip"
            data-placement="top"
            title=""
            data-original-title="Print Report"
            style="font-size: 14px;position: absolute;top:12px;right: 150px;"
        >
            <i class="las la-print"></i>
        </button>

        <a :href="urldata"
            target="_blank"
            class="btn btn-sm btn-info hidden-print"
            id="excel"
            data-toggle="tooltip"
            data-placement="top"
            title=""
            data-original-title="Excel Download" style="position: absolute;right: 105px;top: 12px;"
            ><i class="fa fa-file-excel-o"></i
        ></a>
          <button
            type="button"
            data-dismiss="modal"
            aria-label="Close"
            class="close"
            @click="$emit('hideModal','')"
          >
            <span aria-hidden="true">×</span>
          </button>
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
                <div v-else class="row">
                    <div class="col-sm-12" id="printArea">
                        <div class="row">
                            <div class="col-md-12 text-center"><h5 class="font-weight-bold">Order Details Report</h5></div>
                            <div class="col-md-12 text-center" v-if="getData.total_qty"><b>Total Order Quantity: {{ getData.total_qty }}</b></div>
                            <div class="col-md-12">
                                <table class="table table-borderless">
                                    <tr>
                                        <td style="text-align:left;"><b>Unit:</b>{{getData.unit}}</td>
                                        <td style="text-align:center;"><b>Month:</b>{{getData.month}}</td>
                                        <td style="text-align:right;"><b>Year:</b>{{getData.year}}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-12">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>Order No.</th>
                                            <th>File No.</th>
                                            <th>Month</th>
                                            <th>Year</th>
                                            <th>Buyer</th>
                                            <th>Brand</th>
                                            <th>Style</th>
                                            <th>Season</th>
                                            <th>Order Qty</th>
                                            <th>PCD Date</th>
                                            <th>Ex Factory Date</th>
                                            <th>SMV</th>
                                            <th>CM</th>
                                            <th>Wash CM</th>
                                            <th>Total FOB</th>
                                            <th>SAH</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="resultData.length === 0">
                                            <tr><td colspan="17">No Data Found</td></tr>
                                        </template>
                                        <template v-for="(item,index) in resultData">
                                            <tr :key="index">
                                                <td>{{ index+1 }}</td>
                                                <td>{{ item.order_no }}</td>
                                                <td>{{ item.file_no }}</td>
                                                <td>{{ item.month }}</td>
                                                <td>{{ item.year }}</td>
                                                <td>{{ item.buyer }}</td>
                                                <td>{{ item.brand }}</td>
                                                <td>{{ item.style }}</td>
                                                <td>{{ item.season }}</td>
                                                <td>{{ item.order_qty }}</td>
                                                <td>{{ item.pcd_date }}</td>
                                                <td>{{ item.ex_factory_date }}</td>
                                                <td>{{ item.smv }}</td>
                                                <td>{{ item.cm }}</td>
                                                <td>{{ item.wash_cm }}</td>
                                                <td>{{ item.total_fob }}</td>
                                                <td>{{ item.sah }}</td>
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
    </div>
  </div>
</template>

<script>
import moment from "moment";
export default {
  name: "OrderDetailsModal",
  props: ["serach_params"],
  data() {
    return {
      base_url: window.location.origin,
      loader: true,
      availableColumnSection: false,
      resultData: [],
      getData: [],
      sort: {
        field: "",
        format: "text",
        desc: false,
      },
      searchValue: "",
      fields:{
        buyer:[],
        unit:"",
        month_year:"",
        excel:"",
      },
      urldata:""
    };
  },
  computed: {

    sortedData: function () {
      let self = this;
      let field = self.sort.field;
      $(".app-loader").hide();
      this.$nextTick(() => {
        $('[data-toggle="tooltip"]').tooltip();
      });
      try {
        let resultArray = $.map(self.resultData, function (value, index) {
          return [value];
        });
        if (this.searchValue != "" && this.searchValue) {
          resultArray = resultArray.filter((item) => {
            return (
              item.unit
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              item.order_no
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              item.file_no
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              item.month
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              item.year
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              item.buyer
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              item.brand
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              item.style
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              item.season
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              JSON.stringify(item.order_qty)
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              item.pcd_date
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              item.ex_factory_date
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              JSON.stringify(item.smv)
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              JSON.stringify(item.cm)
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              JSON.stringify(item.wash_cm)
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              JSON.stringify(item.total_fob)
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              JSON.stringify(item.sah)
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim())
            );
          });
        }
        $(".app-loader").hide();
        return resultArray.sort((a, b) => {
          let modifier = 1;
          if (self.sort.desc) modifier = -1;
          if (self.sort.format === "digit") {
            if (self.sort.desc) {
              return a[field] - b[field];
            } else {
              return b[field] - a[field];
            }
          } else {
            if (a[field] < b[field]) return -1 * modifier;
            if (a[field] > b[field]) return 1 * modifier;
            return 0;
          }
        });
      } catch (error) {
        console.log(error);
      }
    },

  },
  methods: {
    report_preview()
    {
        let self = this;
        self.loader = true;
        axios.get("builder/capacity_utilization_order_details_report_data", {
            params: self.fields,
        })
        .then((response) => {

            self.resultData = [];
            if (response.data.type === "success") {
                setTimeout(function () {
                    self.getData = response.data;
                    self.resultData = response.data.report;
                    self.loader = false;
                    // self.dataCount = self.dataLimit;
                    $(".app-loader").hide();
                }, 1000);
            } else {
                $.notify(response.data.message, response.data.type);
            }
        })
        .catch((error) => {
            console.log(error);
        });
    },
    download_excel()
    {
        this.fields.excel = 'download';
        // this.report_preview();
        let self = this;
            var query = $.param(self.fields);
            self.urldata =
                "/merch/reports/builder/capacity_utilization_order_details_report_data?" +
                query;
    },
     printReport()
        {
            var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    // base_url + "/assets/css/print/store/stock.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        }
  },
  created() {
    this.fields.buyer = this.serach_params.buyer;
    this.fields.unit = this.serach_params.unit;
    this.fields.month_year = this.serach_params.month_year;
    this.report_preview();
    this.fields.excel = 'download';
    this.urldata ="/merch/reports/builder/capacity_utilization_order_details_report_data?" +$.param(this.fields);
  }

};
</script>

<style scoped>
.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}
</style>