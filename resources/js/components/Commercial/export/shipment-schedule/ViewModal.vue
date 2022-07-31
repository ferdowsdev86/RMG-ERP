<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Shipment Schedule 
                        </h5>
                        <div class="icon-input">
            <input
              class="form-control float-right"
              style="width: 250px"
              type="text"
              v-model="searchValue"
              @input="setSearchBoxTextToUrlParam"
            />
            <i class="fa fa-search"></i>
          </div>

          <button
            type="button"
            class="btn btn-md btn-primary hidden-print"
            @click="printReport"
            data-toggle="tooltip"
            data-placement="top"
            title=""
            data-original-title="Print Report"
            style="font-size: 14px; position: absolute; top: 12px; right: 80px"
          >
            <i class="las la-print"></i>
          </button>

          <a
            :href="urldata"
            target="_blank"
            class="btn btn-md btn-info hidden-print mr-3"
            id="excel"
            data-toggle="tooltip"
            data-placement="top"
            title=""
            data-original-title="Excel Download"
            style="position: absolute; right: 28px; top: 12px"
            ><i class="fa fa-file-excel-o"></i
          ></a>
          <button
            type="button"
            data-dismiss="modal"
            aria-label="Close"
            class="close"
            @click="$emit('hideModal', '')"
          >
            <span aria-hidden="true">×</span>
          </button>
                    </div>
                    <div class="modal-body" style="padding-top: 40px;">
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
                        <div v-else class="row" style="overflow-x:scroll;">
                            <div class="col-sm-12 py-0">
                                <div class="panel-body py-0" id="printArea">
                                    <table class="table table-borderless mb-3">
                                        <tbody>
                                            <tr><td colspan="5" class="text-center"><b style="font-size:16px;">Shipment Schedule</b></td></tr>

                                            <tr>
                                                <td style="text-align: left;" colspan="3">
                                                <b>Sent By:</b>{{ getData.sent_by }}
                                                </td>
                                                <td style="text-align: right;" colspan="2">
                                                <b>Sent Date:</b>{{ getData.sent_date }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: left;">
                                                <b>Unit:</b>{{ getData.unit }}
                                                </td>
                                                <td style="text-align: center;">
                                                <b>Total PO Qty:</b>{{ getData.total_po_qty }}
                                                </td>
                                                <td style="text-align: center;">
                                                <b>Total CM:</b>{{ getData.total_cm > 0 ? parseFloat(getData.total_cm).toFixed(4) :'0' }}
                                                </td>
                                                <td style="text-align: center;">
                                                <b>Total Wash:</b>{{ getData.total_wash > 0 ? parseFloat(getData.total_wash).toFixed(4) : '0' }}
                                                </td>
                                                <td style="text-align: right;">
                                                <b>Total Fob:</b>{{ getData.total_fob > 0 ? parseFloat(getData.total_fob).toFixed(4) : '0' }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th class="capitalize cursor-pointer text-center">unit</th>
                                                <th class="capitalize cursor-pointer text-center">order no</th>
                                                <th class="capitalize cursor-pointer text-center">buyer</th>
                                                <th class="capitalize cursor-pointer text-center">brand</th>
                                                <th class="capitalize cursor-pointer text-center">style</th>
                                                <th class="capitalize cursor-pointer text-center">po no</th>
                                                <th class="capitalize cursor-pointer text-center">country</th>
                                                <th class="capitalize cursor-pointer text-center">po qty></th>
                                                <th class="capitalize cursor-pointer text-center">color name</th>
                                                <th class="capitalize cursor-pointer text-center">color qty</th>
                                                <th class="capitalize cursor-pointer text-center">final inspection date</th>
                                                <th class="capitalize cursor-pointer text-center">po ex fty</th>
                                                <th class="capitalize cursor-pointer text-center">tod</th>
                                                <th class="capitalize cursor-pointer text-center">cm</th>
                                                <th class="capitalize cursor-pointer text-center">wash cm</th>
                                                <th class="capitalize cursor-pointer text-center">fob</th>
                                                <th class="capitalize cursor-pointer text-center">smv</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="!resultData.length">
                                                <tr><td colspan="18" class="text-center">No Records</td></tr>
                                            </template>
                                            <template v-if="resultData.length">
                                                <tr v-for="(item,i) in sortedData" :key="i">
                                                     <td class="text-center">{{ item.unit }}</td>
                                                    <td class="text-center">{{ item.order_no }}</td>
                                                    <td class="text-center">{{ item.buyer }}</td>
                                                    <td class="text-center">{{ item.brand }}</td>
                                                    <td class="text-center">{{ item.style }}</td>
                                                    <td class="text-center">{{ item.po_no }}</td>
                                                    <td class="text-center">{{ item.country }}</td>
                                                    <td class="text-center">{{ item.po_qty }}</td>
                                                    <td class="text-center">{{ item.color_name }}</td>
                                                    <td class="text-center">{{ item.color_qty }}</td>
                                                    <td class="text-center">{{ item.final_inspection_date }}</td>
                                                    <td class="text-center">{{ item.po_ex_fty }}</td>
                                                    <td class="text-center">{{ item.tod }}</td>
                                                    <td class="text-center">{{ item.cm }}</td>
                                                    <td class="text-center">{{ item.wash }}</td>
                                                    <td class="text-center">{{ item.fob }}</td>
                                                    <td class="text-center">{{ item.smv }}</td>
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
</template>

<script>
export default {
    name:"ViewModal",
    props:['sent_date','sent_by'],
    data(){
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
            fields: {
                sent_date:"",
                sent_by:"",
                excel: "",
            },
            urldata: "",
        }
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
          console.log(this.searchValue);
          resultArray = resultArray.filter((item) => {
            return (
                item.unit
                    ?.toLowerCase()
                    .includes(
                        this.searchValue.toLowerCase().trim()
                    ) ||
                item.order_no
                    ?.toLowerCase()
                    .includes(
                        this.searchValue.toLowerCase().trim()
                    ) ||
                item.buyer
                    ?.toLowerCase()
                    .includes(
                        this.searchValue.toLowerCase().trim()
                    ) ||
                item.style
                    ?.toLowerCase()
                    .includes(
                        this.searchValue.toLowerCase().trim()
                    ) ||
                item.po_no
                    ?.toLowerCase()
                    .includes(
                        this.searchValue.toLowerCase().trim()
                    ) ||
                item.country
                    ?.toLowerCase()
                    .includes(
                        this.searchValue.toLowerCase().trim()
                    ) ||
                JSON.stringify(item.po_qty)
                    ?.toLowerCase()
                    .includes(
                        this.searchValue.toLowerCase().trim()
                    ) ||
                item.color_name
                    ?.toLowerCase()
                    .includes(
                        this.searchValue.toLowerCase().trim()
                    ) ||
                item.color_qty
                    ?.toLowerCase()
                    .includes(
                        this.searchValue.toLowerCase().trim()
                    ) ||
                item.final_inspection_date
                    ?.toLowerCase()
                    .includes(
                        this.searchValue.toLowerCase().trim()
                    ) ||
                item.tod
                    ?.toLowerCase()
                    .includes(
                        this.searchValue.toLowerCase().trim()
                    ) ||
                JSON.stringify(item.cm)
                    ?.toLowerCase()
                    .includes(
                        this.searchValue.toLowerCase().trim()
                    ) ||
                JSON.stringify(item.wash)
                    ?.toLowerCase()
                    .includes(
                        this.searchValue.toLowerCase().trim()
                    ) ||
                JSON.stringify(item.fob)
                    ?.toLowerCase()
                    .includes(
                        this.searchValue.toLowerCase().trim()
                    ) ||
                JSON.stringify(item.smv)
                    ?.toLowerCase()
                    .includes(
                        this.searchValue.toLowerCase().trim()
                    )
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
    report_preview() {
      let self = this;
      self.loader = true;
      axios
        .get("shipment_schedule_data", {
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
            this.fields.excel = "download";
            var query = $.param(self.fields);
            self.urldata =
                "shipment_schedule_data?" +
                query +
                "&global_search=" +
                encodeURIComponent(this.searchValue);
          } else {
            $.notify(response.data.message, response.data.type);
          }
        })
        .catch((error) => {
          console.log(error);
        });
    },

    printReport() {
      var base_url = window.location.origin;
      // console.log(base_url + "/assets/css/your.css");
      var print = new SimplePrint({
        styles: [
          base_url + "/assets/css/bootstrap-5-2-0.css",
          // base_url + "/assets/css/print/store/stock.css",
        ],
      });
      print.render(document.getElementById("printArea"));
    },
    setSearchBoxTextToUrlParam() {
      this.fields.excel = "";
      
      let self = this;
      var query = $.param(self.fields);
      self.urldata =
        "shipment_schedule_data?" +
        query +
        "&global_search=" +
        encodeURIComponent(this.searchValue);
        this.report_preview();
    },
  },
  created() {
    
    this.fields.sent_date = this.sent_date;
    this.fields.sent_by = this.sent_by;
    this.urldata =
      "shipment_schedule_data?" +
      $.param(this.fields);
    this.report_preview();
  },
    
}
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
  left: 574px;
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
</style>