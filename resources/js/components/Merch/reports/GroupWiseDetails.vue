<template>
  <div>
    <table  class="table table-bordered table-hover table-head"
        style=" width: 100%;border: 0 !important; margin-bottom: 0;font-size: 14px;text-align: left;" border="1" cellpadding="5">
        <tr>
          <td><h4>{{ keydata }}</h4></td>
        </tr>
    </table>
    <table class="table table-bordered table-hover table-head"
        style=" width: 100%;border: 0 !important; margin-bottom: 0;font-size: 14px;text-align: left;" border="1" cellpadding="5">
        <thead>
            <tr class="sticky-heading table-info">
                <th
                    v-for="(
                        col, key
                    ) in columnSequence"
                    :key="key"
                    class="capitalize cursor-pointer text-center"
                    @click="sortBy(col.name)">
                    <span
                        v-html="columnName(col)"
                    ></span>
                    <span class="dataTables_filter">
                        <i
                            :class="
                                sort.field ===
                                    col.name &&
                                sort.desc
                                    ? 'las la-sort-amount-down'
                                    : 'las la-sort-amount-up'
                            "
                        ></i>
                    </span>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="(d, key) in sortedData" :key="key">
                <td v-for="(col, key2) in columnSequence" :key="key2">

                      <p v-if="col.name === 'order_no'" @click="showOrderPoReportModal(d)" style="cursor:pointer;" class="text-primary">
                            {{ d[col.name] }}
                      </p>
                      <p v-else-if="col.name === 'wash_type'" @click="washTypeData(d)" style="cursor:pointer;" class="text-success">
                        {{ d[col.name] }}
                      </p>
                      <p v-else>
                          {{ d[col.name] }}
                      </p>
                    
                </td>
            </tr>
            <tr>
              <td class="fwb" colspan="6">Total : </td>
              <td class="fwb">{{ resultdata.summary.order_qty }}</td>
              <td></td>
              <td></td>
              <td class="fwb">{{ resultdata.summary.cm }}</td>
              <td class="fwb">{{ resultdata.summary.cm_smv }}</td>
              <td class="fwb">{{ resultdata.summary.wash_cm }}</td>
              <td></td>
              <td class="fwb">{{ resultdata.summary.sah }}</td>
              <td class="fwb">{{ resultdata.summary.total_fob }}</td>
              <td></td>
            </tr>
            <tr v-if="resultdata.data.length === 0">
                <td :colspan="fields.columns.length">
                    <p class="text-center">
                        No Data Found!
                    </p>
                </td>
            </tr>
        </tbody>
    </table>
    <br>
    <br>
    <OrderPODetailsModal v-if="orderPoListModal"
            :order_data="order_data"
            @hideModal="orderPoListModal = false" />
  </div>
</template>

<script>
import moment from "moment";
import OrderPODetailsModal from "./OrderPODetailsModal";
export default {
  name: "GroupOrderDetailsModal",
  components: {
    OrderPODetailsModal
  },
  props: ["serach_params", "resultdata", "keydata"],
  data() {
    return {
      base_url: window.location.origin,
      loader: true,
      availableColumnSection: false,
      washTypeModal: false,
      washTypeModalTitle: false,
      orderPoListModal: false,
      resultdata: [],
      getData: [],
      sort: {
        field: "",
        format: "text",
        desc: false,
      },
      searchValue: "",
      fields: {
        buyer: [],
        unit: "",
        month_year: "",
        excel: "",
        columns: []
      },
      urldata: "",
      order_data:{},
      total_order_qty:0,
      total_cm:0,
      total_wash:0,
      total_fob:0,
      total_sah:0,
      availcolumn:[{ sl: 1, name: "unit" },
            { sl: 2, name: "order_no" },
            { sl: 3, name: "file_no" },
            // { sl: 4, name: "month" },
            // { sl: 5, name: "year" },
            // { sl: 6, name: "buyer" },
            { sl: 7, name: "brand" },
            { sl: 8, name: "style" },
            { sl: 9, name: "season" },
            { sl: 10, name: "order_qty" },
            { sl: 12, name: "ex_factory_date" },
            { sl: 18, name: "sah" },
            { sl: 13, name: "smv" },
            { sl: 14, name: "cm" },
            { sl: 15, name: "cm_smv" },
            { sl: 16, name: "wash_cm" },
            { sl: 17, name: "wash_type" },
            { sl: 18, name: "total_fob" },
            { sl: 19, name: "pcd_date" }]
    };
  },
  computed: {
    columnSequence() {
        $(".app-loader").hide();
        return _.orderBy(this.fields.columns, "sl", "asc");
    },
    sortedData: function () {
      let self = this;
      let field = self.sort.field;
      $(".app-loader").hide();
      this.$nextTick(() => {
        $('[data-toggle="tooltip"]').tooltip();
      });
      try {
        let resultArray = $.map(self.resultdata.data, function (value, index) {
          return [value];
        });
        if (this.searchValue != "" && this.searchValue) {
          // console.log(this.searchValue);
          resultArray = resultArray.filter((item) => {
            return (
              item.order_no
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
              item.brand
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim()) ||
                item.buyer
                  ?.toLowerCase()
                  .includes(
                      this.searchValue.toLowerCase().trim()) ||
              item.style
                ?.toLowerCase()
                .includes(this.searchValue.toLowerCase().trim())
            );
          });
        }
        $(".app-loader").hide();
        let total_order_qty = 0;
        let total_cm = 0;
        let total_wash = 0;
        let total_sah = 0;
        let total_fob = 0;
        Object.values(resultArray).forEach((item) => {
            total_order_qty += item.order_qty ? parseFloat(item.order_qty) : 0;
            total_cm += item.cm ? parseFloat(item.cm * item.order_qty) : 0;
            total_wash += item.wash ? parseFloat(item.wash * item.order_qty) : 0;
            total_sah += item.sah ? parseFloat(item.sah) : 0;
            total_fob += item.total_fob ? parseFloat(item.total_fob) : 0;
        });
        this.total_order_qty = total_order_qty;
        this.total_cm = total_cm;
        this.total_wash = total_wash;
        this.total_sah = total_sah;
        this.total_fob = total_fob;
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
    sortBy: function (field) {
        $(".app-loader").show();

          if (
              [
                  "year",
                  "order_qty",
                  "pcd_date",
                  "ex_factory_date",
                  "smv",
                  "cm",
                  "wash_cm",
                  "total_fob",
                  "sah",
              ].includes(field)
          ) {
              this.sort.format = "digit";
          } else {
              this.sort.format = "text";
          }
        
        if (field == this.sort.field) {
            this.sort.desc = !this.sort.desc;
        } else {
            this.sort.field = field;
            this.sort.desc = true;
        }
    },
    columnName(text) {
      if(text.name === 'cm_smv'){
        return 'CM/SMV';
      }else{
        return text.name.replace(/(?:_)/g, " ");
      }
    },
    
    availableColumnChange() {
        $(".app-loader").show();
        let self = this;
        var query = $.param(self.fields);
        self.urldata =
            "/merch/reports/builder/capacity_utilization_order_details_report_data?" +
            query +
            "&global_search=" +
            encodeURIComponent(this.searchValue) +
            "&excel=download";
    },
    download_excel() {
      this.fields.excel = "download";
      // this.report_preview();
      let self = this;
      var query = $.param(self.fields);
      self.urldata =
        "/merch/reports/builder/capacity_utilization_order_details_report_data?" +
        query;
    },
    printReport() {
      var base_url = window.location.origin;
      // console.log(base_url + "/assets/css/your.css");
      var print = new SimplePrint({
        styles: [
          base_url + "/assets/css/bootstrap-5-2-0.css",
          base_url + "/assets/css/print/merch/order-details-report.css",
        ],
      });
      print.render(document.getElementById("printArea"));
    },
    setSearchBoxTextToUrlParam() {
      this.fields.excel = "download";
      // this.report_preview();
      let self = this;
      var query = $.param(self.fields);
      self.urldata =
        "/merch/reports/builder/capacity_utilization_order_details_report_data?" +
        query +
        "&global_search=" +
        encodeURIComponent(this.searchValue);
    },
    washTypeData(wash)
        {
            if(wash.wash_type_data.length)
            {
                this.washTypeModalTitle = `${wash.style}, ${wash.order_no} Wash Type`;
                this.washType = [];
                this.washType = wash.wash_type_data;
                this.washTypeModal = true;
            }
        },
    showOrderPoReportModal(order){
        this.order_data = order;
        this.orderPoListModal = true;

    },
  },
  created() {
    this.fields.buyer = this.serach_params.buyer;
    this.fields.unit = this.serach_params.unit;
    this.fields.month_year = this.serach_params.month_year;
    this.fields.columns = this.availcolumn;
    this.fields.excel = "download";
    this.urldata =
      "/merch/reports/builder/capacity_utilization_order_details_report_data?" +
      $.param(this.fields);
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
</style>