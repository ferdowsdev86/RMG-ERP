<template>
  <div>
    <div class="row">
      <div class="col-md-12">
        <div class="card card-info">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="font-weight-bold">
              <i class="fa fa-list"></i> Bill Audit TAX/VAT
            </h4>
            <div class="card-tools">
              <a :href="`/accounting/service-bill-audited`" class="btn btn-sm btn-primary"
                >Bill Audited Tax/Vat List</a
              >
            </div>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-2">
                <div class="form-group has-float-label">
                  <v-select
                    multiple
                    :options="units"
                    label="name"
                    placeholder="Select Please"
                    id="unit_id"
                    :reduce="(unit) => unit.id"
                    v-model="options.filter.unit_id"
                    class="custom-height-select"
                  ></v-select>
                  <label for="unit_id">Unit</label>
                </div>
              </div>
              <div class="col-md-2">
                <div class="form-group has-float-label">
                  <v-select
                    :options="bill_created_by_ids"
                    label="name"
                    placeholder="Select Please"
                    id="bill_created_by_id"
                    :reduce="(po) => po.id"
                    v-model="options.filter.bill_created_by"
                    class="custom-height-select"
                  ></v-select>
                  <label for="bill_created_by_id">Bill Created By</label>
                </div>
              </div>
              <div class="col-md-2">
                <div class="form-group has-float-label">
                  <label>Invoice Number</label>
                  <input
                    class="form-control"
                    type="text"
                    placeholder="Invoice Number"
                    v-model.lazy="options.filter.invoice_no"
                  />
                </div>
              </div>
              <div class="col-md-1">
                <div class="form-group has-float-label">
                  <label>From Date</label>
                  <input
                    class="form-control"
                    placeholder="From Date"
                    type="date"
                    v-model="options.filter.from_date"
                  />
                </div>
              </div>
              <div class="col-md-1">
                <div class="form-group has-float-label">
                  <label>To Date</label>
                  <input
                    class="form-control"
                    placeholder="To Date"
                    type="date"
                    v-model="options.filter.to_date"
                  />
                </div>
              </div>
              <div class="col-md-2">
                <div class="btn-group" role="group">
                  <button
                    id="per-page-dropdown"
                    type="button"
                    class="btn btn-outline-primary dropdown-toggle"
                    data-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="false"
                  >
                    {{ checkPerPage !== "" ? checkPerPage : options.request.per_page }}
                  </button>
                  <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                    <a
                      v-for="(show_per_page, show_per_page_index) in showPerPage"
                      :key="show_per_page_index"
                      class="dropdown-item"
                      @click.prevent="loadPerPageData(show_per_page)"
                      >{{ show_per_page }}</a
                    >
                  </div>
                  <div id="filter-button-div"></div>
                </div>
                <a
                  href="javascript:void(0)"
                  @click.prevent="refreshTable"
                  class="btn btn-danger ml-2"
                >
                  <i class="la la-refresh"></i>
                </a>
                <button
                  class="btn btn-success float-right"
                  :disabled="submitLoading"
                  @click="save"
                >
                  <i class="fa fa-spin fa-spinner" v-if="submitLoading"></i> Submit
                </button>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-12">
                <div class="table-container">
                  <table class="table table-bordered mb-0 nowrap">
                    <thead>
                      <tr class="text-center bg-primary">
                        <th>Sl</th>
                        <th>
                          <input type="checkbox" v-model="checkAll" @change="toggleAll" />
                          <label :for="'itemAll'"></label>
                        </th>
                        <th>Compliance</th>
                        <th>Invoice</th>
                        <th>Created By</th>
                        <th>Bill Audit Stage</th>
                        <th>Unit</th>
                        <th>Date</th>
                        <th>Bill Amount</th>
                        <th>Vat D/ND</th>
                        <th>VAT %</th>
                        <th>VAT Amount</th>
                        <th>Tax %</th>
                        <th>Tax Amount</th>
                        <th>Payable</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="text-center" v-if="dataLoading">
                        <th colspan="15">Data Loading. Please wait...</th>
                      </tr>
                      <template v-else>
                        <tr>
                          <td colspan="8" class="text-right">Total</td>
                          <td class="text-right font-weight-bold">{{ total_amount }}</td>
                          <td></td>
                          <td></td>
                          <td class="text-right font-weight-bold">
                            {{ total_vat_amount }}
                          </td>
                          <td></td>
                          <td class="text-right font-weight-bold">
                            {{ total_tax_amount }}
                          </td>
                        </tr>
                        <tr
                          v-for="(dt, i) in rspData"
                          :key="i"
                          :class="{ 'highlight-row': dt.selected }"
                        >
                          <td class="text-center">{{ i + 1 }}</td>
                          <td class="text-center">
                            <input
                              type="checkbox"
                              :value="dt"
                              v-model="dt.selected"
                              :id="'item-' + dt.id"
                            />
                          </td>
                          <td class="text-center">
                            <input
                              type="checkbox"
                              :value="dt"
                              v-model="dt.compliance_status_selected"
                              :id="'compliance-' + dt.id"
                            />
                            <label class="mb-0" :for="'compliance-' + dt.id"
                              >Compliance</label
                            >
                          </td>
                          <td class="text-center">
                            <a
                              class="text-primary"
                              v-if="
                                parseFloat(dt.files.length) > 0 &&
                                !['22', '23'].includes(dt.bill_receive_type)
                              "
                              @click="fileView(dt.files)"
                              >{{ dt.invoice_no }}</a
                            >
                            <a
                              class="text-primary"
                              v-else-if="['22', '23'].includes(dt.bill_receive_type)"
                              @click="viewbillReceive(dt)"
                              >{{ dt.invoice_no }}</a
                            >
                            <span v-else>{{ dt.invoice_no }}</span>
                          </td>
                          <td>{{ dt.bill_author }}</td>
                          <td class="text-center">
                            <label
                              class="badge badge-danger mb-0"
                              v-if="![5, 9, 13, 16].includes(dt.status)"
                              >Not Audited</label
                            >
                            <label
                              class="badge badge-warning mb-0"
                              v-else-if="[5, 13].includes(dt.status)"
                              >Audit Pending</label
                            >
                          </td>
                          <td class="text-center">{{ dt.bill_unit }}</td>
                          <td class="text-center">{{ dateFormat(dt.created_at) }}</td>
                          <td class="text-right">{{ numberFormat(dt.amount) }}</td>
                          <td class="text-center">
                            <input
                              type="checkbox"
                              :value="dt"
                              v-model="dt.vat_compliance"
                              :id="'vat-compliance-' + dt.id" @change="setVatData(dt)"
                              :checked="parseInt(dt.vat_compliance) === 1"
                            />
                            <label class="mb-0" :for="'vat-compliance-' + dt.id"
                              >Vat Deduct</label
                            >
                          </td>
                          <td>
                            <input
                              type="text"
                              v-model="dt.vat_percentage"
                              class="form-control text-right" style="width: 50px;"
                              @input="calc(dt)"
                            />
                          </td>
                          <td>
                            <input
                              type="text"
                              v-model="dt.vat_amount"
                              class="form-control text-right" style="width: 100px;"
                              @input="calc2(dt)"
                            />
                          </td>
                          <td>
                            <input
                              type="text"
                              v-model="dt.tax_pct"
                              class="form-control text-right" style="width: 50px;"
                              @input="calc(dt)"
                            />
                          </td>
                          <td>
                            <input
                              type="text"
                              v-model="dt.tax_amount"
                              class="form-control text-right" style="width: 100px;"
                              @input="calc2(dt)"
                            />
                          </td>
                          <td class="text-right">
                            {{ numberFormat(dt.payable) }}
                          </td>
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

    <div
      v-if="poViewModal"
      id="right_modal_item"
      role="dialog"
      aria-labelledby="right_modal_item"
      class="modal right fade show"
      aria-modal="true"
      style="display: block; background: rgba(0, 0, 0, 0.5)"
    >
      <div class="modal-dialog modal-lg right-modal-width" role="document">
        <div class="modal-content">
          <div class="modal-header align-items-center">
            <h5 class="modal-title capitalize" id="modal-title-right">
              <i class="fa fa-edit"></i> Bill Details View
            </h5>
            <a @click="poViewModal = false">
              <i class="fa fa-times-circle text-danger fa-2x"></i>
            </a>
          </div>
          <div class="modal-body">
            <div class="row" v-if="poViewLoading">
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
            <div class="row">
              <div class="col-lg-12">
                <div v-for="(file, index) in bill_files" :key="index" class="file-item">
                  <!-- Image Preview -->
                  <img
                    v-if="isImage(file)"
                    :src="`/` + file"
                    alt="Image file"
                    class="preview-img"
                  />

                  <!-- PDF Preview -->
                  <iframe
                    v-else-if="isPDF(file)"
                    :src="`/` + file"
                    class="pdf-viewer"
                    frameborder="0"
                  ></iframe>

                  <!-- Unsupported -->
                  <div v-else class="unsupported">
                    File type not supported: {{ file }}
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <CNFChargeExportReport
      v-if="CNFChargeExportView"
      :item="viewData"
      @hideModal="CNFChargeExportView = false"
    />
    <CNFChargeImportReport
      v-if="CNFChargeImportView"
      :item="viewData"
      @hideModal="CNFChargeImportView = false"
    />
  </div>
</template>
<script>
import moment from "moment";
import CNFChargeExportReport from "../../Bill-Booking/CNFChargeExportReport.vue";
import CNFChargeImportReport from "../../Bill-Booking/CNFChargeImportReport.vue";
export default {
  name: "ServiceBillAudit",
  components: { CNFChargeExportReport, CNFChargeImportReport },
  data() {
    const today = new Date().toISOString().split("T")[0];
    return {
      poViewModal: false,
      poViewLoading: false,
      CNFChargeImportView: false,
      CNFChargeExportView: false,
      dataLoading: false,
      submitLoading: false,
      modalBodyContent: "",
      bill_files: [],
      units: [],
      viewData: {},
      bill_created_by_ids: [],
      rspData: [],
      checkPerPage: "",
      showPerPage: [100, 300, 700, 1500, 2000, "All"],
      options: {
        meta: {},
        links: {},
        request: {
          per_page: 100,
          search: "",
        },
        filter: {
          unit_id: [],
          from_date: "",
          to_date: "",
          invoice_no: "",
          audited: 0,
          bill_created_by: "",
        },
      },
      checkAll: false,
      inputField: [],
      origin: null,
    };
  },
  props: ["attrs"],
  mounted() {
    this.origin = window.location.origin;
    this.units = this.attrs.units;
    this.bill_created_by_ids = this.attrs.bill_created_by_ids;
    this.getListData();
  },
  computed: {
    total_amount() {
      return this.rspData
        .reduce((sum, row) => {
          return sum + (parseFloat(row.amount) || 0);
        }, 0)
        .toFixed(2);
    },

    total_payable_amount() {
      return this.rspData
        .reduce((sum, row) => {
          return (
            sum +
            (parseFloat(row.amount) -
              parseFloat(row.vat_amount) -
              parseFloat(row.tax_amount) || 0)
          );
        }, 0)
        .toFixed(2);
    },

    total_vat_amount() {
      return this.rspData
        .reduce((sum, row) => {
          return sum + (parseFloat(row.vat_amount) || 0);
        }, 0)
        .toFixed(2);
    },

    total_tax_amount() {
      return this.rspData
        .reduce((sum, row) => {
          return sum + (parseFloat(row.tax_amount) || 0);
        }, 0)
        .toFixed(2);
    },
  },
  watch: {
    "options.request.per_page": function () {
      this.getListData();
    },
    "options.filter.unit_id": function () {
      this.getListData();
    },
    "options.filter.bill_created_by": function () {
      this.getListData();
    },
    "options.filter.from_date": function () {
      this.getListData();
    },
    "options.filter.to_date": function () {
      this.getListData();
    },
    "options.filter.invoice_no": function () {
      this.getListData();
    },

    rspData: {
      handler() {
        //Check if all items are selected
        this.checkAll = this.rspData.every((item) => item.selected);
      },
      deep: true, //Watch deeply for changes in nested properties
    },
  },
  methods: {
    async fileView(files) {
      this.poViewModal = true;
      this.bill_files = files;
      console.log(this.bill_files);
    },

    viewbillReceive(df) {
      this.viewData = { ...df, billData: {} };
      if (parseInt(df.bill_receive_type) == 22) {
        axios
          .get("/commercial/import/cf_import_bill_show/" + df.subject_id)
          .then((response) => {
            console.log(response);
            this.viewData.billData = response.data.bill;
            this.CNFChargeImportView = true;
          });
      } else if (parseInt(df.bill_receive_type) == 23) {
        axios
          .get("/commercial/export/cf_export_bill_show/" + df.subject_id)
          .then((response) => {
            this.viewData.billData = response.data.bill;
            this.CNFChargeExportView = true;
          });
      } else {
        this.viewDialog = true;
      }
    },

    isImage(file) {
      return /\.(jpg|jpeg|png|gif|webp)$/i.test(file);
    },
    isPDF(file) {
      return /\.pdf$/i.test(file);
    },
    async save() {
      try {
        this.inputField = this.rspData.filter((item) => item.selected);
        if (this.inputField.length === 0) {
          alert("Please select at least one item.");
          return;
        }
        this.submitLoading = true;
        await axios
          .post(`/accounting/service-bill-audit`, this.inputField)
          .then((rsp) => {
            console.log(rsp);
            if (rsp.data.status == "success") {
              this.inputField = [];
              this.getListData();
            } else {
            }
            this.submitLoading = false;
          });
      } catch (e) {
        console.log(e);
        this.submitLoading = false;
      }
    },
    setVatData(dt){
      dt.payable = Number(parseFloat(dt.amount - dt.tax_amount - (dt.vat_compliance == 1 ? dt.vat_amount : 0)).toFixed(2));
    },
    calc2(dt) {
      dt.vat_percentage = dt.tax_pct = 0;
      dt.payable = Number(parseFloat(dt.amount - dt.tax_amount - (dt.vat_compliance == 1 ? dt.vat_amount : 0)).toFixed(2));
    },
    calc(dt) {
      console.log(dt.vat_compliance);
      let vat_p = parseFloat(dt.vat_percentage);
      let net_amount = dt.amount / (vat_p+100);
      let vat = (net_amount * 100) * (vat_p/100);
      dt.vat_amount = vat.toFixed(2);
      //Tax Part
      let tax_p = dt.tax_pct;
      let tax = (net_amount * 100) * (tax_p/100);
      dt.tax_amount = tax.toFixed(2);      
      dt.payable = Number(parseFloat(dt.amount - dt.tax_amount - (dt.vat_compliance == 1 ? dt.vat_amount : 0)).toFixed(2));
    },
    async getListData(url) {
      this.dataLoading = true;
      this.rspData = [];
      await axios
        .get(url ? url : "/accounting/service-bill-audit-data", {
          params: Object.assign(this.options.request, this.options.filter),
        })
        .then((rsp) => {
          console.log(rsp);
          this.dataLoading = false;
          let rspData = rsp.data.data;

          this.rspData = rspData.map((item) => {
            this.calc(item);
            const billAmount = Number(item.amount) || 0;
            const tax = Number(item.tax_amount) || 0;
            const vat = Number(item.vat_amount) || 0;
            const vatCompliance = Number(item.vat_compliance) || 0;
            const payableAmount = billAmount - tax - (vatCompliance === 1 ? vat : 0);

            return {
              ...item,
              selected: false,
              compliance_status_selected: false,
              tax: tax > 0 ? tax.toFixed(2) : 0,
              vat: vat > 0 ? vat.toFixed(2) : 0,
              bill_amount: billAmount,
              payable: payableAmount > 0 ? payableAmount.toFixed(2) : 0
            };
          });
          this.options.links = rsp.data.links;
          this.options.meta = rsp.data.meta;
          console.log(this.rspData);
        });
    },
    refreshTable() {
      this.options.request.search = "";
      (this.options.filter = {
        unit_id: [],
        from_date: "",
        to_date: "",
        invoice_no: "",
      }),
        this.getListData();
    },
    dateFormat(date) {
      return moment(date).format("DD-MMM-YYYY");
    },
    numberFormat(value) {
      return new Intl.NumberFormat("en-IN").format(parseFloat(value).toFixed(2));
    },
    toggleAll() {
      this.rspData.forEach((item) => {
        item.selected = this.checkAll;
      });
    },
  },
};
</script>
<style scoped>
.table-container {
  max-height: 600px;
  /* Set your preferred height */
  overflow-y: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
}

thead th {
  position: sticky;
  top: 0;
  z-index: 2;
  background: #0796a6;
  vertical-align: middle !important;
  padding: 0;
}

.highlight-row {
  background: #cbebcb;
}

.form-control {
  border-radius: 5px;
}

.custom-height-select >>> input {
  height: 25px !important;
}

.file-list {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.file-item {
  text-align: center;
}

.preview-img {
  max-width: 100%;
  border-radius: 8px;
}

.pdf-viewer {
  width: 100%;
  height: 800px;
  border: 1px solid #ccc;
  border-radius: 8px;
}

.unsupported {
  color: red;
  font-weight: bold;
}
</style>
