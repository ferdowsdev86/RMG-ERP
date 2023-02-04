<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
    aria-modal="true" style="display: block">
    <div class="modal-dialog modal-lg right-modal-width" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <a class="view prev_btn-job" @click="$emit('hideCreateUdModal')" data-toggle="tooltip" data-dismiss="modal"
            data-placement="top" title="" data-original-title="Back to List">
            <i class="las la-chevron-left"></i>
          </a>
          <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Create UD</h5>
          <button type="button" class="close" @click="$emit('hideCreateUdModal')" data-dismiss="modal"
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="modal-content-result content-result" id="body_result_section">
            <div class="panel">
              <div class="panel-body">
                <div class="row">
                  <div class="col-3">
                    <div class="form-group has-float-label">
                      <v-select v-model="file_id" :options="filesUd" label="file_no" :reduce="(file_no) => file_no.id"
                        placeholder="Select File No" @input="slectFileNo">
                      </v-select>
                      <label for="file_no"> File</label>
                    </div>
                    <div class="row">
                      <div class="col">
                        <div class="form-group">
                          <button type="button" class="btn btn-primary btn-sm" style="width: 100%; border-radius: 5px"
                            @click="pi_dialog = true">
                            <i class="fa fa-plus" aria-hidden="true"></i>PI
                          </button>
                        </div>
                      </div>
                      <div class="col">
                        <div class="form-group">
                          <button type="button" class="btn btn-primary btn-sm" style="width: 100%; border-radius: 5px"
                            @click="foc_dialog = true">
                            <i class="fa fa-plus" aria-hidden="true"></i>FOC
                          </button>
                        </div>
                      </div>
                    </div>

                  </div>
                  <div class="col-3">
                    <div class="form-group has-float-label">
                      <input type="text" id="contract_no" placeholder="Contract No" class="form-control"
                        v-model="fields.contract_no" autocomplete="off" readonly />
                      <label for="contract_no">Sales Contract No</label>
                    </div>
                    <div class="form-group has-float-label">
                      <input type="text" id="contract_value" placeholder="Contract Value" class="form-control"
                        v-model="fields.contract_value" autocomplete="off" readonly />
                      <label for="contract_value">Sales Contract Value</label>
                    </div>
                  </div>
                  <div class="col-2">
                    <div class="form-group has-required has-float-label">
                      <input type="text" id="ud_no" placeholder="Enter UD No" class="form-control"
                        v-model="fields.ud_no" autocomplete="off" required />
                      <label for="ud_no"> UD NO </label>
                    </div>

                    <div class="form-group has-required has-float-label">
                      <input type="date" id="ud_date" placeholder="Enter UD Date" class="form-control"
                        v-model="fields.ud_date" autocomplete="off" required />
                      <label for="ud_date"> UD Date </label>
                    </div>
                  </div>

                  <div class="col-2">
                    <div class="form-group has-float-label">
                      <input type="text" id="total_pi_qty" placeholder="Total Qty" class="form-control"
                        v-model="fields.pi_qty" autocomplete="off" required />
                      <label for="total_pi_qty">Total Qty</label>
                    </div>

                    <div class="form-group has-float-label">
                      <input type="text" id="consumption_avg" placeholder="Consumption Avg" class="form-control"
                        v-model="fields.consumption_avg" autocomplete="off" />
                      <label for="consumption_avg"> Consumption Avg</label>
                    </div>
                  </div>
                  <div class="col-2">
                    <div class="form-group has-float-label">
                      <input type="text" id="ud_remarks" placeholder="Enter Remarks" class="form-control"
                        v-model="fields.remarks" autocomplete="off" required />
                      <label for="ud_remarks"> Remarks </label>
                    </div>
                    <div class="form-group has-float-label">
                      <input type="text" id="ud_gmt_qty" class="form-control" v-model="fields.garment_qty"
                        autocomplete="off" />
                      <label for="ud_gmt_qty"> Garment Qty </label>
                    </div>
                  </div>

                  <!-- <div class="col-md-2"> -->
                  <!-- <div class="form-group">
                      <button type="button" class="btn btn-outline-success btn-md" @click="searchPiForUd()"
                        style="width: 100%; border-radius: 5px">
                        <i class="fa fa-refresh"></i> Search
                      </button>
                    </div> -->
                  <!-- <div class="form-group">
                      <button type="button" class="btn btn-primary btn-sm" @click="saveUd()"
                        style="width: 100%; border-radius: 5px">
                        Save
                      </button>
                    </div> -->
                  <!-- </div> -->
                </div>
              </div>
            </div>
            <div class="panel">
              <div class="panel-heading">
                <h6>Pi Info</h6>
              </div>
              <div class="panel-body">
                <div class="row">
                  <div class="col table-responsive">
                    <table class="table custom-font-table detailTable table-bordered" width="50%" cellpadding="0"
                      cellspacing="0" border="0">
                      <thead>
                        <tr>
                          <th style="vertical-align: middle" width="10%">Contact No</th>
                          <th style="vertical-align: middle" width="10%">Contact Value</th>
                          <th style="vertical-align: middle" width="10%">Order No</th>
                          <th style="vertical-align: middle" width="10%">PI No</th>
                          <th style="vertical-align: middle" width="10%">Item</th>
                          <th style="vertical-align: middle" width="10%">Supplier</th>
                          <th style="vertical-align: middle" width="10%">Delivery Date</th>
                          <th style="vertical-align: middle" width="10%">UOM</th>
                          <th style="vertical-align: middle" width="10%">Garment Qty</th>
                          <th style="vertical-align: middle" width="10%">Pi Qty</th>
                          <th style="vertical-align: middle" width="10%">Consumption</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="(item, k) in fields.items" v-bind:key="k">
                          <td>{{ item.contract_no }}</td>
                          <td>{{ item.contact_value }}</td>
                          <td>{{ item.order_code }}</td>
                          <td>{{ item.pi_no }}</td>
                          <td>{{ item.item_name }}</td>
                          <td>{{ item.sup_name }}</td>
                          <td>{{ item.order_delivery_date }}</td>
                          <td>{{ item.measurement_name }}</td>

                          <td>
                            <input type="number" v-model="item.req_garment_qty" class="form-control" autocomplete="off"
                              required @input="uniqueItemsOnChange()" />
                          </td>
                          <td>{{ item.total_pi_qty }}</td>
                          <td>
                            <input type="number" v-model="item.consumption" class="form-control" autocomplete="off"
                              @input="qtyAndConsumptionAvgCalculation()" required />
                          </td>
                          <td>
                            <button class="btn btn-xs btn-outline-danger" @click="removePiRow(k)">
                              <i class="ace-icon fa fa-trash">
                              </i>
                            </button>
                          </td>
                        </tr>
                      </tbody>

                    </table>
                  </div>
                </div>
              </div>
            </div>
            <div class="panel">
              <div class="panel-heading">
                <h6>FOC Info</h6>
              </div>
              <div class="panel-body">
                <div class="row">
                  <div class="col table-responsive">
                    <table class="table custom-font-table detailTable table-bordered" width="50%" cellpadding="0"
                      cellspacing="0" border="0">
                      <thead>
                        <tr>
                          <th style="vertical-align: middle;" width="10%">Contract No</th>
                          <th style="vertical-align: middle;" width="10%">Contract Value</th>
                          <th style="vertical-align: middle;" width="10%">Order No</th>
                          <th style="vertical-align: middle;" width="10%">Invoice No</th>
                          <th style="vertical-align: middle;" width="10%">Item</th>
                          <th style="vertical-align: middle;" width="10%">Supplier</th>
                          <th style="vertical-align: middle;" width="10%">Delivery Date</th>
                          <th style="vertical-align: middle;" width="10%">UOM</th>
                          <th style="vertical-align: middle;" width="10%">Garments Qty</th>

                          <th style="vertical-align: middle;" width="10%">Import Qty</th>
                          <th style="vertical-align: middle;" width="10%">Consumption</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>

                        <tr v-for="(item, k) in fields.foc_data" v-bind:key="k">

                          <td>{{ item.lc_contract_no }}</td>
                          <td>{{ item.contact_value }}</td>
                          <td>{{ item.order_code }}</td>
                          <td>{{ item.invoice_no }}</td>
                          <td>{{ item.item_name }}</td>
                          <td>{{ item.sup_name }}</td>
                          <td>{{ item.delivery_date }}</td>
                          <td>{{ item.uom }}</td>
                          <td>
                            <input type="text" v-model="item.garments_qty" class="form-control"
                              @input="uniqueItemsOnChange()" autocomplete="off" required />
                          </td>

                          <td>{{ item.import_qty }}</td>
                          <td>
                            <input type="text" v-model="item.consumption" class="form-control"
                              @input="qtyAndConsumptionAvgCalculation()" autocomplete="off" required />
                          </td>
                          <td>
                            <button class="btn btn-xs btn-outline-danger" @click="removeFocRow(k)">
                              <i class="ace-icon fa fa-trash">
                              </i>
                            </button>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"
            @click="$emit('hideCreateUdModal')"> Cancel
          </a>
          <button type="button" class="btn btn-primary btn-sm" @click="saveUd()"> Save
          </button>
        </div>
      </div>
    </div>

    <!-- Start :: BTB LC Select Modal For PI Search -->
    <div id="splTrack-modal" v-if="pi_dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
        <div role="document" class="modal-dialog modal-lg" style="width: 500px;margin: 50px auto;left: 0;">
            <div class="modal-content" style="height: auto !important;">
                <div class="modal-header bg-primary">
                    <h4 class="modal-title text-white">PI Search</h4>
                </div>
                <form id="sampleModal">
                    <div class="modal-body" style="padding: 0px 15px;min-height: 40vh;overflow-y: scroll;">
                        <div class="container">
                            <div class="row">
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="fields.lc" :options="btbMaster" label="lc_number"
                                        :reduce="(lc_number) => lc_number.id" placeholder="Select L/C No" @input="slectLcNo" multiple>

                                        </v-select>
                                        <label for="lc">BTB L/C No.</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div style="border-top: 1px solid #d7dbda;padding: 10px 30px;text-align: right;">
                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="pi_dialog = false">Close</button>
                        <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="searchPiItem()">Search</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End :: BTB LC Select Modal For PI Search -->

    <!-- Start :: Invoice Select Modal For FOC Search -->
    <div id="splTrack-modal" v-if="foc_dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
        <div role="document" class="modal-dialog modal-lg" style="width: 500px;margin: 50px auto;left: 0;">
            <div class="modal-content" style="height: auto !important;">
                <div class="modal-header bg-primary">
                    <h4 class="modal-title text-white">FOC Search</h4>
                </div>
                <form id="sampleModal">
                    <div class="modal-body" style="padding: 0px 15px;min-height: 40vh;overflow-y: scroll;">
                        <div class="container">
                            <div class="row">
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="fields.foc_id" :options="invoiceNo" label="invoice_no"
                                        :reduce="(invoice_no) => invoice_no.id" placeholder="Select Foc Invoice No">
                                        </v-select>
                                        <label for="invoice_no">Foc Invoice</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div style="border-top: 1px solid #d7dbda;padding: 10px 30px;text-align: right;">
                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="foc_dialog = false">Close</button>
                        <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="sendFocId()">Search</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End :: Invoice Select Modal For FOC Search -->

    <!-- Start :: PI Select Modal -->
    <div v-if="pi_select_dialog" id="right_modal_item" role="dialog" aria-labelledby="right_modal_item"
        class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="pi_select_dialog = false" data-toggle="tooltip"
                        data-dismiss="modal" data-placement="top" title="" data-original-title="Payment Planning">
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">PI List</h5>
                    <button type="button" class="close" @click="pi_select_dialog = false" data-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body py-2" style="padding-top: 20px">
                    <div class="container-fluid table-responsive">
                        <table class="table table-responsive table-bordered table-striped" width="50%" cellpadding="0"
                            cellspacing="0" border="0">
                            <thead>
                                <tr>
                                    <th style="vertical-align: middle" width="1%">
                                        <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                            <input v-if="piData.length != 0" type="checkbox"
                                                class="custom-control-input" :id="'item-check-pi'"
                                                v-model="pi_all_check" @change="checkPIAll()" />
                                            <label class="custom-control-label" :for="'item-check-pi'"></label>
                                        </div>
                                    </th>
                                    <th style="vertical-align: middle" width="10%">Order No</th>
                                    <th style="vertical-align: middle" width="10%">PI No</th>
                                    <th style="vertical-align: middle" width="10%">Category</th>
                                    <th style="vertical-align: middle" width="10%">Item</th>
                                    <th style="vertical-align: middle" width="10%">Supplier</th>
                                    <th style="vertical-align: middle" width="10%">Delivery Date</th>
                                    <th style="vertical-align: middle" width="10%">UOM</th>
                                    <th style="vertical-align: middle" width="10%">Garment Qty</th>
                                    <th style="vertical-align: middle" width="10%">Pi Qty</th>
                                    <th style="vertical-align: middle" width="10%">Consumption</th>
                                    <th style="vertical-align: middle" width="10%">Unit Price</th>
                                    <th style="vertical-align: middle" width="10%">Value</th>

                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, k) in piData" v-bind:key="k">
                                    <td class="">
                                        <div class="
                        custom-control custom-checkbox custom-control-inline
                        move-checkbox
                      ">
                                            <input type="checkbox" class="custom-control-input"
                                                :id="'item-check-' + item.item_id + item.pi_id + k"
                                                v-model="checkedItems" :value="item" @change="selectedPIItem()" />
                                            <label class="custom-control-label"
                                                :for="'item-check-' + item.item_id + item.pi_id + k"></label>
                                        </div>
                                    </td>
                                    <td>{{ item.order_code }}</td>
                                    <td>{{ item.pi_no }}</td>
                                    <td>
                                        {{ item.mcat_name }}
                                    </td>
                                    <td>{{ item.item_name }}</td>
                                    <td>{{ item.sup_name }}</td>
                                    <td>{{ item.order_delivery_date }}</td>
                                    <td>{{ item.measurement_name }}</td>
                                    <td>{{ item.req_garment_qty }}</td>
                                    <td>{{ item.total_pi_qty }}</td>
                                    <td>{{ item.consumption }}</td>
                                    <td>{{ item.pi_unit_price }}</td>
                                    <td>{{ item.total_pi_value }}</td>

                                </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="modal-footer">
                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                            @click="pi_select_dialog = false">
                            <i class="las la-times"></i> Close
                        </button>
                        <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                            @click="selectItem()">
                            <i class="las la-check"></i> Done
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End :: PI Select Modal -->

    <!-- Start :: foc Select Modal -->
    <div v-if="foc_select_dialog" id="right_modal_item" role="dialog" aria-labelledby="right_modal_item"
        class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <a class="view prev_btn-job" @click="foc_select_dialog = false" data-toggle="tooltip" data-dismiss="modal"
                data-placement="top" title="" data-original-title="Payment Planning">
                <i class="las la-chevron-left"></i>
              </a>
              <button type="button" class="close" @click="foc_select_dialog = false" data-dismiss="modal"
                aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body py-2" style="padding-top: 20px">
              <div class="container-fluid table-responsive">
                <table class="table table-responsive table-bordered table-striped" width="50%" cellpadding="0"
                  cellspacing="0" border="0">
                  <thead>
                    <tr>
                      <th style="vertical-align: middle" width="2%">
                        <div class="
                        custom-control custom-checkbox custom-control-inline
                        move-checkbox
                      ">
                          <input v-if="foc_data.length != 0" type="checkbox" class="custom-control-input"
                            :id="'item-check-foc'" v-model="foc_all_check" @change="checkFocAll()" />
                          <label class="custom-control-label" :for="'item-check-foc'"></label>
                        </div>
                      </th>
                      <th style="vertical-align: middle" width="10%">Contract No</th>
                      <th style="vertical-align: middle" width="10%">Contract Value</th>
                      <th style="vertical-align: middle" width="10%">Order No</th>
                      <th style="vertical-align: middle" width="10%">Invoice No</th>
                      <th style="vertical-align: middle" width="10%">Item</th>
                      <th style="vertical-align: middle" width="10%">Supplier</th>
                      <th style="vertical-align: middle" width="10%">Delivery Date</th>
                      <th style="vertical-align: middle" width="10%">UOM</th>
                      <th style="vertical-align: middle" width="10%">Garment Qty</th>
                      <th style="vertical-align: middle" width="10%">Import Qty</th>
                      <th style="vertical-align: middle" width="10%">Consumption</th>


                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(item, k) in foc_data" v-bind:key="k">
                      <td class="">
                        <div class="
                      custom-control custom-checkbox custom-control-inline
                      move-checkbox
                    ">
                          <input type="checkbox" class="custom-control-input" :id="'item-check-' + item.id + k"
                            v-model="checkedItems" :value="item" @change="selectedFocItem()" />
                          <label class="custom-control-label" :for="'item-check-' + item.id + k"></label>
                        </div>
                      </td>
                      <td>{{ item.lc_contract_no }}</td>
                      <td>{{ item.contact_value }}</td>
                      <td>{{ item.order_code }}</td>
                      <td>{{ item.invoice_no }}</td>
                      <td>{{ item.item_name }}</td>
                      <td>{{ item.sup_name }}</td>
                      <td>{{ item.delivery_date }}</td>
                      <td>{{ item.uom }}</td>
                      <td>{{ item.garments_qty }}</td>
                      <td>{{ item.import_qty }}</td>
                      <td>{{ item.consumption }}</td>
                    </tr>

                  </tbody>

                </table>
              </div>
              <div class="modal-footer">
                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                  @click="foc_select_dialog = false">
                  <i class="las la-times"></i> Close
                </button>
                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                  @click="selectFocItem()">
                  <i class="las la-check"></i> Done
                </button>
              </div>
            </div>
          </div>
        </div>
    </div>
    <!-- End :: foc Select Modal -->
  </div>
</template>



<script>
export default {
  name: "CreateUdModal",
  components: {},
  data() {
    return {
      pi_select_dialog: false,
      foc_select_dialog: false,
      FocInfoModal: false,
      pi_dialog: false,
      foc_dialog: false,
      base_url: window.location.origin,
      fields: {
        ud_no: '',
        ud_date: '',
        remarks: '',
        garment_qty: '',
        lc: '',
        foc_id: null,
        items: [],
        foc_data: [],
        contract_no: '',
        contract_value: '',
        pi_qty: '',
        consumption_avg: ''
      },
      pi_all_check: false,
      foc_all_check: false,
      file_id: "",
      filesUd: [],
      piData: [],
      foc_data: [],
      btbMaster: [],
      invoiceNo: [],
      btb_master_id: [],
      checkedItems: [],
      consumption_total_pi: 0,
      pi_total: 0,
      consumption_total_foc: 0,
      foc_total: 0,

    };
  },

  props: ["item", "detailsInfo", 'gmt_qty'],

  mounted() {
    this.filesUd = this.item;
    this.UdData = this.item;
  },

  created() { },
  computed: {},
  methods: {
    removeFocRow(index) {
      this.fields.foc_data.splice(index, 1);
      this.qtyAndConsumptionAvgCalculation();
      this.uniqueItemsOnChange();

    },
    removePiRow(index) {
      this.fields.items.splice(index, 1);
      this.qtyAndConsumptionAvgCalculation();
      this.uniqueItemsOnChange();
    },
    selectItem() {
      // document.getElementById('item-check-pi').checked = false;
      if (this.checkedItems.length > 0) {
        this.fields.items = [];
        if (this.fields.items.length == 0) {
          this.fields.items = this.checkedItems;

        } else {
          this.checkedItems.forEach((val) => {
            this.fields.items.push(val);
          });
        }

        this.qtyAndConsumptionAvgCalculation();
        this.uniqueItemsOnChange();
        this.pi_select_dialog = false;
        this.pi_dialog = false;
        this.foc_dialog = false;
        this.foc_select_dialog = false;

      }
    },
    qtyAndConsumptionAvgCalculation() {
      ///pi
      this.consumption_total_pi = 0;
      this.pi_total = 0;
      Object.values(this.fields.items).forEach((item) => {
        this.consumption_total_pi = parseFloat(parseFloat(this.consumption_total_pi) + parseFloat(item.consumption));
        this.pi_total = parseFloat(parseFloat(this.pi_total) + parseFloat(item.total_pi_qty));
      });

      ///foc
      this.consumption_total_foc = 0;
      this.foc_total = 0;
      Object.values(this.fields.foc_data).forEach((item) => {
        this.consumption_total_foc = parseFloat(parseFloat(this.consumption_total_foc) + parseFloat(item.consumption));
        this.foc_total = parseFloat(parseFloat(this.foc_total) + parseFloat(item.import_qty));
      });

      this.fields.pi_qty = parseFloat(this.pi_total) + parseFloat(this.foc_total) != 0 ? parseFloat(this.pi_total) + parseFloat(this.foc_total) : 0;
      this.fields.consumption_avg = (parseInt(this.fields.foc_data.length) + parseInt(this.fields.items.length)) != 0 ? ((parseFloat(this.consumption_total_pi) + parseFloat(this.consumption_total_foc)) / (parseInt(this.fields.foc_data.length) + parseInt(this.fields.items.length))).toFixed(2) : 0;

    },
    selectFocItem() {
      // document.getElementById('item-check-foc').checked = false;
      if (this.checkedItems.length > 0) {
        this.fields.foc_data = [];
        if (this.fields.foc_data.length == 0) {
          this.fields.foc_data = this.checkedItems;

        } else {
          this.checkedItems.forEach((val) => {
            this.fields.foc_data.push(val);
          });
        }


        this.qtyAndConsumptionAvgCalculation();
        this.uniqueItemsOnChange();
        this.pi_select_dialog = false;
        this.pi_dialog = false;
        this.foc_dialog = false;
        this.foc_select_dialog = false;


      }
    },
    sendFocId() {
      if (this.fields.foc_id) {
        this.saveButton = false;
        this.checkedItems = [];
        this.foc_data = [];
        this.foc_all_check = false;
        axios
          .get("/commercial/import/ud/get_child_foc_info/" + this.fields.foc_id)
          .then((response) => {
            this.foc_data = Object.values(response.data.foc_child_info);
            this.pi_select_dialog = false;
            this.pi_dialog = false;
            this.foc_dialog = false;
            this.foc_select_dialog = true;
          })
          .catch((err) => {
            console.log(err);
          });

      }
    },
    searchPiItem() {
      if (this.fields.lc.length > 0) {
        this.saveButton = false;
        let self = this;
        this.piData = [];
        this.checkedItems = [];
        this.pi_all_check = false;
        axios
          .post("/commercial/import/ud/get_pi_info", this.fields.lc)
          .then((response) => {
            self.piData = Object.values(response.data.pi_data);
            this.pi_dialog = false;
            this.foc_dialog = false;
            this.pi_select_dialog = true;
          })
          .catch((err) => {
            console.log(err);
          });

      }
    },
    slectFileNo() {
      if (this.file_id) {
        axios.get(`/commercial/import/ud/filter/${this.file_id}`)
          .then((response) => {

            this.btbMaster = response.data.btbMaster;
            this.invoiceNo = response.data.invoiceNo;
            this.fields.file_no = this.file_id;
            this.fields.contract_no = response.data.contract_no;
            this.fields.contract_value = response.data.contract_value;

          })
          .catch((error) => {
            console.log(error);
            this.errors = true;
          });
      }

    },
    slectLcNo() {
      this.btb_master_id = this.fields.lc;
    },
    searchPiForUd() {
      this.$emit('sendBtbId', this.btb_master_id)
    },
    uniqueItemsOnChange() {
      let Order_wise_item = Object.values(this.fields.items).reduce((group, item) => {
        const { order_id } = item;
        group[order_id] = group[order_id] ?? [];
        group[order_id].push(item);
        return group;
      }, {});
      let totalGarmentQty = 0;
      Object.values(Order_wise_item).forEach((val) => {
        totalGarmentQty += val.reduce((total, next) => total + (next.req_garment_qty ? parseFloat(next.req_garment_qty) : 0), 0) ?? 0;
        // totalGarmentQty += val.reduce((total, next) => total + parseFloat(next.req_garment_qty), 0) / val.length ?? 0;

      });

      Object.values(this.fields.foc_data).forEach((val) => {
        totalGarmentQty += val.garments_qty ? parseFloat(val.garments_qty) : 0;
      });
      this.fields.garment_qty = totalGarmentQty;


    },
    calculateGarmentQty(unique_items) {
      var totalGermentQty = unique_items.reduce((acc, ele) => {
        return acc + parseInt(ele.order_qty);
      }, 0);

      this.fields.garment_qty = totalGermentQty;
    },
    saveUd() {
      try {
        axios
          .post("/commercial/import/ud", this.fields)

          .then((response) => {
            //    console.log(response.data);
            if (response.data.type === "success") {
              this.fields = {
                ud_no: '',
                ud_date: '',
                remarks: '',
                garment_qty: '',
                lc: '',
                contract_no: '',
                contract_value: '',
                pi_qty: '',
                consumption_avg: ''
              };
              this.fields.items = [];
              this.file_id = "";
              this.piData = [];
              this.btbMaster = [];
              this.btb_master_id = [];
              this.$emit('hideCreateUdModal')
              window.location.href = "/commercial/import/ud";
            }

            $.notify(response.data.message, response.data.type);
          });
      } catch (e) {
        $.notify(response.data.message, response.data.type);
        console.log(e);
      }
    },
    calculatePiInformation() {
      let garment_qty = 0;
      Object.values(this.fields.items).forEach((val) => {
        garment_qty += val.req_garment_qty ? parseFloat(val.req_garment_qty) : 0;
      });
      this.fields.garment_qty = garment_qty;
    },


    // switchContentUdToFoc() {
    //   if (this.change_ud_to_foc) {
    //     this.fields.change_ud_to_foc_label = 'Foc';
    //     this.FocContent = true;
    //     this.UdContent = false;

    //     axios({
    //       url: '/commercial/import/ud/get_foc_info',
    //       method: 'post',

    //     })
    //       .then((response) => {

    //         this.invoiceNo = response.data.foc_info;
    //         this.itemData = response.data.item_info;
    //         this.uomData = response.data.uom;

    //       })
    //       .catch((error) => {
    //         console.log(error);
    //         this.errors = true;
    //       });

    //   } else {
    //     this.fields.change_ud_to_foc_label = 'Ud';
    //     this.UdContent = true;
    //     this.FocContent = false;
    //     this.UdData = this.item;
    //   }
    // },
    // sendBtbIdToUdlist(btbMasterId) {
    //   this.$emit('getBtbId', btbMasterId)
    // },

    // searchFoc(focId) {
    //   this.FocInfoModal = true;
    //   axios.get(`/commercial/import/ud/get_child_foc_info/${focId}`)
    //     .then((response) => {
    //       this.focData = response.data.foc_child_info;
    //     })
    //     .catch((error) => {
    //       console.log(error);
    //       this.errors = true;
    //     });


    // },

    // setFocItems(foc_info) {
    //   this.checkedFocInfo = foc_info;
    // },
    // setFocQty(foc_qty) {
    // foc_qty;
    // },
    hideUdInfoModal() {
      this.$emit('hideCreateUdModal');
      this.FocContent = false;
      this.UdContent = false;
      this.FocInfoModal = false;
      this.change_ud_to_foc = false;
      $("#addUdInfoModal").modal("hide");
    },

    checkPIAll() {
      this.checkedItems = [];
      if (this.pi_all_check) {
        Object.values(this.piData).forEach((item) => {
          item.checked = "1";
          this.checkedItems.push(item);
        });
      } else {
        Object.values(this.piData).forEach((item) => {
          item.checked = "0";
        });

        this.checkedItems = [];

      }
    },

    checkFocAll() {
      this.checkedItems = [];
      if (this.foc_all_check) {
        Object.values(this.foc_data).forEach((item) => {
          item.checked = "1";
          this.checkedItems.push(item);
        });
      } else {
        Object.values(this.foc_data).forEach((item) => {
          item.checked = "0";
        });
        this.checkedItems = [];

      }
    },


    selectedPIItem() {
      if (this.checkedItems.length == this.piData.length) {
        this.pi_all_check = true;
      }
      else {
        this.pi_all_check = false;
      }
    },

    selectedFocItem() {
      if (this.checkedItems.length == this.foc_data.length) {
        this.foc_all_check = true;
      }
      else {
        this.foc_all_check = false;
      }
    },

  },


};
</script>

<style scoped>
.modal-footer {
  position: sticky;
  bottom: 0;
  background-color: inherit;
  /* [1] */
  z-index: 1055;
  /* [2] */
}
</style>
