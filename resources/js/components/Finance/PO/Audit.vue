<template>
  <div>
    <div class="row">
      <div class="col-md-12">
        <div class="card card-info">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="font-weight-bold"><i class="fa fa-list"></i> TAX/VAT Audit</h4>
            <div class="card-tools">
              <a :href="`/accounting/audited-po-list`" class="btn btn-sm btn-primary"
                >Audited Tax/ Vat List</a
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
                    :options="po_created_by_ids"
                    label="name"
                    placeholder="Select Please"
                    id="po_created_by_id"
                    :reduce="(po) => po.id"
                    v-model="options.filter.po_created_by"
                    class="custom-height-select"
                  ></v-select>
                  <label for="po_created_by_id">PO Created By</label>
                </div>
              </div>
              <div class="col-md-2">
                <div class="form-group has-float-label">
                  <label>PO Number</label>
                  <input
                    class="form-control"
                    type="text"
                    placeholder="PO Number"
                    v-model.lazy="options.filter.po_ref_no"
                  />
                </div>
              </div>
              <div class="col-md-2">
                <div class="form-group has-float-label">
                  <label>Bill</label>
                  <input
                    class="form-control"
                    type="text"
                    placeholder="Bill Number"
                    v-model.lazy="options.filter.bill_no"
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
                        <th>PO Reference</th>
                        <th>Created By</th>
                        <th>Bill Audit Stage</th>
                        <th>Unit</th>
                        <th>Date</th>
                        <th>PO Amount</th>
                        <th>Vat D/ND</th>
                        <th>VAT %</th>
                        <th>VAT Amount</th>
                        <th>Tax %</th>
                        <th>Tax Amount</th>

                        <th>Bill Amount</th>
                        <th>Bill Exclude Vat</th>
                        <th>Bill VAT</th>
                        <th>Bill Tax</th>
                        <th>Payable</th>

                        <th style="width: 120px">Attachment</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="text-center" v-if="dataLoading">
                        <th colspan="19">Data Loading. Please wait...</th>
                      </tr>
                      <template v-else>
                        <tr>
                          <td colspan="8" class="text-right">Total</td>
                          <td class="text-right font-weight-bold">{{ total_amount }}</td>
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
                            <a class="text-primary" @click="getPoInfo(dt.id)">{{
                              dt.reference_no
                            }}</a>
                            <a
                              style="float: right"
                              target="_blank"
                              :href="
                                origin + '/pms/billing-audit/po-invoice-print/' + dt.id
                              "
                              ><i style="font-size: 20px" class="las la-file-invoice"></i
                            ></a>
                          </td>
                          <td>{{ dt.createdBy }}</td>
                          <td class="text-center">
                            <label
                              class="badge badge-danger mb-0"
                              v-if="dt.audit_stage == '0'"
                              >Not Audited</label
                            >
                            <label
                              class="badge badge-warning mb-0"
                              v-else-if="['1', '4'].includes(dt.audit_stage)"
                              >Audit Pending</label
                            >
                            <label
                              for=""
                              v-else
                              class="badge"
                              :class="
                                dt.bill_status == 1 ? 'badge-info' : 'badge-warning'
                              "
                            >
                              <template v-if="dt.bill_status == 1"
                                >Bill Submitted</template
                              >
                              <template v-if="dt.bill_status == 0"
                                >Bill Not Submitted</template
                              >
                            </label>
                          </td>
                          <td class="text-center">{{ dt.unit }}</td>
                          <td class="text-center">{{ dateFormat(dt.po_date) }}</td>
                          <td class="text-right">{{ numberFormat(dt.total_price) }}</td>
                          <td class="text-center">
                            <input type="checkbox" :value="dt" v-model="dt.vat_compliance"
                              :id="'vat-compliance-' + dt.id" @change="setVatData(dt)" :checked="parseInt(dt.vat_compliance) === 1" />
                            <label class="mb-0" :for="'vat-compliance-' + dt.id">Vat Deduct</label>
                          </td>
                          <td>
                            <input
                              type="text" :disabled="dt.vat_compliance === false"
                              v-model="dt.vat_percentage"
                              class="form-control text-right" style="width: 50px;"
                              @input="calc(dt)"
                            />
                          </td>
                          <td>
                            <input
                              type="text" :disabled="dt.vat_compliance === false"
                              v-model="dt.vat"
                              class="form-control text-right" style="width: 100px;"
                              @input="calc2(dt, 'vat')"
                            />
                          </td>
                          <td>
                            <input
                              type="text"
                              v-model="dt.tax_percentage"
                              class="form-control text-right" style="width: 50px;"
                              @input="calc(dt)"
                            />
                          </td>
                          <td>
                            <input
                              type="text"
                              v-model="dt.tax"
                              class="form-control text-right" style="width: 100px;"
                              @input="calc2(dt, 'tax')"
                            />
                          </td>

                          <td class="text-right">{{ dt.bill_amount }}</td>
                          <td class="text-right">{{ dt.bill_exclude_vat }}</td>
                          <td class="text-right">{{ dt.bill_vat_amount }}</td>
                          <td class="text-right">{{ dt.bill_tax_amount }}</td>
                          <td class="text-right">{{ dt.payable }}</td>                          
                          <td>
                            <!-- Check if any file exists -->
                            <template v-if="(Array.isArray(dt.g_invoice) && dt.g_invoice.length) || dt.g_challan || (Array.isArray(dt.g_vat) && dt.g_vat.length)">
                              <a
                                v-if="dt.g_challan"
                                class="text-primary"
                                @click="viewFile(dt.g_challan)"
                              >
                                <i class="las la-image"></i> Challan
                              </a><br>
                              
                              <!-- Invoices -->
                              <template v-if="Array.isArray(dt.g_invoice) && dt.g_invoice.length">
                                <label for="" v-for="(inv, i) in dt.g_invoice"
                                  :key="'inv-' + i"
                                  class="text-primary border-right pr-2"
                                  @click="viewFile(inv)">
                                  <a v-if="inv">
                                    <i class="las la-file-invoice"></i> INV-{{ i + 1 }}
                                  </a>
                                </label><br>
                              </template>
                              <!-- VAT files -->
                              <template v-if="Array.isArray(dt.g_vat) && dt.g_vat.length">
                                <label for="" v-for="(vat, i) in dt.g_vat"
                                  :key="'vat-' + i" @click="viewFile(vat)" class="text-primary border-right pr-2">
                                  <a v-if="vat">
                                    <i class="las la-file-alt"></i> VAT-{{ i + 1 }}
                                  </a>
                                </label>
                              </template>
                            </template>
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
              <i class="fa fa-edit"></i> PO Details View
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
              <div class="col-lg-12" v-if="parseFloat(invoice_fiels.length) > 0">   
                Invoices: <br />
                <div
                  v-for="(file, index) in invoice_fiels"
                  :key="index"
                  class="file-item"
                >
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
              <div class="col-lg-12" v-if="parseFloat(vat_files.length) > 0">
                VAT Files: </br>
                <div v-for="(file, index) in vat_files" :key="index" class="file-item">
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
              <div class="col-lg-12" v-if="parseFloat(challan_file.length) > 0">
                Challan File: <br>
                <div v-for="(file, index) in challan_file" :key="index" class="file-item">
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

              <div class="col-lg-12" v-html="modalBodyContent"></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div
      v-if="fileViewModal"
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
              <i class="fa fa-edit"></i> File View Modal
            </h5>
            <a @click="fileViewModal = false">
              <i class="fa fa-times-circle text-danger fa-2x"></i>
            </a>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-lg-12">
                <div class="file-item">
                  <!-- Image Preview -->
                  <img
                    v-if="imgViewFile"
                    :src="imgViewFileSrc"
                    alt="Image file"
                    class="preview-img w-50"
                  />
                  
                  <iframe
                    v-else-if="pdfViewFile"
                    :src="pdfViewFileSrc"
                    class="pdf-viewer"
                    frameborder="0"
                  ></iframe>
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
  name: "PoAudit",
  components: {},
  data() {
    const today = new Date().toISOString().split("T")[0];
    return {
      poViewModal: false,
      fileViewModal: false,
      imgViewFile: false,
      imgViewFileSrc: "",
      pdfViewFile: false,
      pdfViewFileSrc: "",
      poViewLoading: false,
      dataLoading: false,
      submitLoading: false,
      modalBodyContent: "",
      invoice_fiels: [],
      vat_files: [],
      challan_file: [],
      units: [],
      po_created_by_ids: [],
      rspData: [],
      checkPerPage: "",
      showPerPage: [500, 1000, 1500, 2000, 3000, "All"],
      options: {
        meta: {},
        links: {},
        request: {
          per_page: 500,
          search: "",
        },
        filter: {
          unit_id: [],
          from_date: "",
          to_date: "",
          po_ref_no: "",
          audited: 0,
          po_created_by: "",
          bill_no: "",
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
    this.po_created_by_ids = this.attrs.po_created_by_ids;
    this.getListData();
  },
  computed: {
    total_amount() {
      return this.rspData
        .reduce((sum, row) => {
          return sum + (parseFloat(row.total_price) || 0);
        }, 0)
        .toFixed(2);
    },

    total_payable_amount() {
      return this.rspData
        .reduce((sum, row) => {
          return (
            sum +
            (parseFloat(row.total_price) - parseFloat(row.vat) - parseFloat(row.tax) || 0)
          );
        }, 0)
        .toFixed(2);
    },

    total_vat_amount() {
      return this.rspData
        .reduce((sum, row) => {
          return sum + (parseFloat(row.vat) || 0);
        }, 0)
        .toFixed(2);
    },

    total_tax_amount() {
      return this.rspData
        .reduce((sum, row) => {
          return sum + (parseFloat(row.tax) || 0);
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
    "options.filter.po_created_by": function () {
      this.getListData();
    },
    "options.filter.from_date": function () {
      this.getListData();
    },
    "options.filter.to_date": function () {
      this.getListData();
    },
    "options.filter.po_ref_no": function () {
      this.getListData();
    },
    "options.filter.bill_no": function () {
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
    viewFile(dt){
      this.fileViewModal = true;
      this.imgViewFile = this.pdfViewFile = false;
      this.imgViewFileSrc = this.pdfViewFileSrc = "";
      if(this.isImage(dt)){
        this.imgViewFile = true;
        this.imgViewFileSrc = 'https://erp.mbm.group/'+ dt;
      }

      if(this.isPDF(dt)){
        this.pdfViewFile = true;
        this.pdfViewFileSrc = 'https://erp.mbm.group/'+ dt;
      }      
    },
    async fileView(invoice, vat, challan) {
      this.invoice_fiels = invoice ?? [];
      this.vat_files = vat ?? [];
      this.challan_file = challan ? [challan] : [];
      this.poViewModal = true;
      console.log(this.invoice_fiels);
      console.log(this.vat_files);
      console.log(this.challan_file);
    },
    isImage(file) {
      return /\.(jpg|jpeg|png|gif|webp)$/i.test(file);
    },
    isPDF(file) {
      return /\.pdf$/i.test(file);
    },
    async getPoInfo(po_id) {
      this.poViewModal = this.poViewLoading = true;
      this.modalBodyContent = "";
      this.bill_files = [];
      try {
        await axios.get(`/pms/purchase/order-list/${po_id}/show`).then((rsp) => {
          console.log(rsp);
          this.modalBodyContent = rsp.data.body;
          this.poViewLoading = false;
        });
      } catch (e) {
        console.log(e);
      }
    },
    async save() {
      try {
        this.inputField = this.rspData.filter((item) => item.selected);
        if (this.inputField.length === 0) {
          alert("Please select at least one item.");
          return;
        }
        this.submitLoading = true;
        await axios.post(`/accounting/save-audited-po`, this.inputField).then((rsp) => {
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
      dt.payable = parseFloat(dt.bill_amount - dt.tax - (dt.vat_compliance == 1 ? dt.vat : 0)).toFixed(2);
    },
    calc2(dt, type) {
      if(type == 'vat'){
        dt.vat_percentage = 0;
      } else if(type == 'tax') {
        dt.tax_percentage = 0;
      }
      this.calc(dt);
    },
    calc(dt) {
      //VAT Part      
      let vat_p = parseFloat(dt.vat_percentage);
      let net_amount = vat_p > 0 ? dt.bill_amount / (vat_p+100) : dt.bill_amount;
      let vat = vat_p > 0 ? (net_amount * 100) * (vat_p/100) : dt.vat;
      dt.vat = vat_p > 0 ? vat.toFixed(2) : vat;
      dt.bill_exclude_vat = Number(parseFloat(vat_p > 0 ? parseFloat(dt.bill_amount - dt.vat) : dt.sub_total_amount).toFixed(2));
      dt.bill_vat_amount = dt.vat;
      //Tax Part
      let tax_p = parseFloat(dt.tax_percentage);
      let tax = 0;
      if(tax_p == 0){
        tax = parseFloat(dt.tax).toFixed(2);
      } else if(tax_p > 0){
        tax = parseFloat(vat_p > 0 ? (net_amount * 100) * (tax_p/100) : dt.sub_total_amount * (tax_p/100)).toFixed(2);
      }
      dt.tax = dt.bill_tax_amount = tax;

      let payable_amount = 0;
      if(vat_p > 0){
        payable_amount = parseFloat(dt.bill_amount - dt.tax);
        if(dt.vat_compliance == 1){
          payable_amount = parseFloat(payable_amount - dt.vat);
        }
      } else {
        payable_amount = parseFloat(dt.bill_amount - dt.tax - (dt.vat_compliance == 1 ? dt.vat : 0)).toFixed(2);
      }
      console.log(payable_amount);
      dt.payable = Number(parseFloat(payable_amount).toFixed(2));
      dt.bill_amount = vat_p > 0 ? dt.bill_amount : dt.sub_total_amount;
    },
    async getListData(url) {
      this.dataLoading = true;
      this.rspData = [];
      await axios
        .get(url ? url : "/accounting/po-audit-data", {
          params: Object.assign(this.options.request, this.options.filter),
        })
        .then((rsp) => {
          // console.log(rsp);
          this.dataLoading = false;
          let rspData = rsp.data.data;
          this.rspData = rspData.map((item) => {
            this.calc(item);
            const billAmount = Number(item.bill_amount) || 0;
            const tax = Number(item.tax) || 0;
            const vat = Number(item.vat) || 0;
            const vatCompliance = Number(item.vat_compliance) || 0;
            const vatAmount = Number(item.bill_vat_amount) || 0;
            // const payableAmount = billAmount - tax - (vatCompliance === 1 ? vat : 0);
            return {
              ...item,
              selected: false,
              compliance_status_selected: false,
              tax: tax > 0 ? tax.toFixed(2) : 0,
              vat: vat > 0 ? vat.toFixed(2) : 0,
              bill_amount: parseFloat(billAmount).toFixed(2),
              bill_exclude_vat: parseFloat(item.bill_exclude_vat ?? 0).toFixed(2),
              bill_tax_amount: tax > 0 ? tax.toFixed(2) : 0,
              bill_vat_amount: vat > 0 ? vat.toFixed(2) : 0,
              payable: item.payable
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
        po_ref_no: "",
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
  max-height: 600px; /* Set your preferred height */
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
