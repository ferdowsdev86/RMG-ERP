<template>
  <div>
    <div class="panel">
      <div class="panel-body">
        <div class="row">
          <div class="col-3">
            <div class="form-group has-required has-float-label">
              <input
                type="text"
                id="ud_no"
                placeholder="Enter UD No"
                class="form-control"
                v-model="fields.ud_no"
                autocomplete="off"
                required
                readonly
              />
              <label for="ud_no"> UD NO </label>
            </div>

            <div class="form-group has-required has-float-label">
              <input
                type="date"
                id="ud_date"
                placeholder="Enter UD Date"
                class="form-control"
                v-model="fields.ud_date"
                autocomplete="off"
                required
                readonly
              />
              <label for="ud_date"> UD Date </label>
            </div>
          </div>
          <div class="col-3">
            <div class="form-group has-float-label">
              <input
                type="text"
                id="ud_remarks"
                placeholder="Enter Remarks"
                class="form-control"
                v-model="fields.remarks"
                autocomplete="off"
                readonly
              />
              <label for="ud_remarks"> Remarks </label>
            </div>
            <div class="form-group has-float-label">
              <input
                type="text"
                id="ud_gmt_qty"
                
                class="form-control"
                v-model="fields.garment_qty"
                autocomplete="off"
                readonly
              />
              <label for="ud_gmt_qty"> Garment Qty </label>
            </div>
          </div>
          <div class="col-3">
            <div class="form-group has-float-label">
              <input
                type="text"
                id="lc_no"
                placeholder="Enter Lc No"
                class="form-control"
                v-model="fields.lc_no"
                autocomplete="off"
                required
                readonly
              />
              <label for="lc_no"> Lc NO </label>
            </div>
            <div class="form-group has-float-label">
              <input
                type="text"
                id="ud_file_no"
                class="form-control"
                v-model="fields.file_no"
                autocomplete="off"
                readonly
              />
              <label for="ud_file_no"> File No </label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="row">
              <div class="col-8" style="padding-bottom: 0px !important">
                <div class="form-group" style="margin-bottom: 0px !important">
                  <button
                    type="button"
                    class="btn btn-outline-success btn-md"
                    @click="searchItem()"
                    style="width: 100%; border-radius: 5px"
                  >
                    <i class="fa fa-refresh"></i> Search
                  </button>
                </div>
              </div>
              <div
                class="col-4"
                style="
                  padding-bottom: 0px !important;
                  margin-top: 7px !important;
                "
              >
                <div
                  class="
                    custom-control custom-checkbox custom-control-inline
                    move-checkbox
                  "
                >
                  <input
                    type="checkbox"
                    class="custom-control-input"
                    :id="'amend_checkBox'"
                    v-model="fields.isAmend"
                  />
                  <label
                    class="custom-control-label"
                    style="padding-left: 15px"
                    :for="'amend_checkBox'"
                    >Amendment</label
                  >
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col">
                <div class="form-group">
                  <button
                    type="button"
                    class="btn btn-primary btn-sm"
                    @click="save()"
                    style="width: 100%; border-radius: 5px"
                  >
                    Save
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- /.end panel body -->
    </div>

    <div class="panel">
      <div class="panel-heading">
        <h6>Pi Info</h6>
      </div>

      <div class="panel-body">
        <div class="row">
          <div class="col">
            <table
              class="table custom-font-table detailTable table-bordered"
              width="50%"
              cellpadding="0"
              cellspacing="0"
              border="0"
            >
              <thead>
                <tr>
                  <th style="vertical-align: middle" width="10%">PI No</th>
                    <th style="vertical-align: middle" width="10%">Category</th>
                    <th style="vertical-align: middle" width="10%">Item</th>
                    <th style="vertical-align: middle" width="10%">Supplier</th>
                    <th style="vertical-align: middle" width="10%">Delivery Date</th>
                    <th style="vertical-align: middle" width="10%">UOM</th>
                    <th style="vertical-align: middle" width="10%">Pi Qty</th>
                    <th style="vertical-align: middle" width="10%">Consumption</th>
                    <th style="vertical-align: middle" width="10%">Unit Price</th>
                    <th style="vertical-align: middle" width="10%">Value</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(item, k) in fields.items" v-bind:key="k">
                  <td>{{item.pi_no}}</td>
                  <td>
                    {{ item.mcat_name }}
                  </td>
                  <td>{{ item.item_name }}</td>
                  <td>{{ item.sup_name }}</td>
                  <td>{{item.order_delivery_date}}</td>
                  <td>{{item.measurement_name}}</td>
                  <td>{{ item.total_pi_qty }}</td>
                  <td>{{item.consumption}}</td>                  
                  <td>{{ item.pi_unit_price }}</td>
                  <td>{{ item.total_pi_value }}</td>
                </tr>
              </tbody>
              <tfoot>
                <th colspan="9"><b>Total :</b></th>
                <th>
                  {{ calculateTotalQty(fields.items) }}
                </th>
              </tfoot>
            </table>
          </div>
        </div>

        <br />
        <div class="row">
          <div class="col form-horizontal">
            <div class="p-3">
              <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                <li v-for="(item, k) in amendMentData.amend" class="nav-item">
                  <a
                    data-toggle="tab"
                    class="amend-active-tav nav-link"
                    role="tab"
                    @click="setAmendId(item)"
                    aria-controls="home"
                    aria-selected="true"
                    :href="'#tab_' + item.amend_no"
                    :class="[item.amend_no == 0 ? 'active' : '']"
                  >
                    <i class="green ace-icon fa fa-list bigger-120"></i>
                    Amend No:
                    <span style="font-weight: 600">{{ item.amend_no }}</span>
                  </a>
                </li>
              </ul>
              <hr />
              <div class="tabbable">
                <div class="tab-content no-border">
                  <div
                    v-for="(pi, key) in amendMentData.amendData"
                    :id="'tab_' + pi.amend_no"
                    class="tab-pane"
                    :class="[pi.amend_no == 0 ? ' in active' : '']"
                  >
                    <div class="col-sm-12 table-responsive p-0">
                      <table class="table table-bordered table-striped">
                        <thead>
                          <tr>
                            <th width="10%">PI</th>
                            <th width="10%">Category</th>
                            <th width="10%">Item</th>
                            <th width="10%">Supplier</th>
                            <th width="10%">Delivery Date</th>
                            <th width="10%">UOM</th>
                            <th width="10%">PI Qty</th>
                            <th width="10%">Consumption</th>
                            <th width="10%">Unit Price</th>
                            <th width="10%">Value</th>
                            
                            
                          </tr>
                        </thead>
                        <tbody>
                          <tr
                            v-for="(detailsData, detailsKey) in pi.details"
                            class="edit_rows"
                          >
                            <td width="10%">{{ detailsData.pi_no }}</td>
                            <td width="10%">{{ detailsData.mcat_name }}</td>
                            <td width="10%">{{ detailsData.item_name }}</td>
                            <td width="10%">{{ detailsData.sup_name }}</td>
                            <td width="10%">{{ detailsData.order_delivery_date }}</td>
                            <td width="10%">{{ detailsData.measurement_name }}</td>
                            <td width="10%">{{ detailsData.total_pi_qty }}</td>
                            <td width="10%">{{ detailsData.consumption }}</td>
                            <td width="10%">{{ detailsData.pi_unit_price }}</td>
                            <td width="10%">
                              {{ detailsData.total_pi_value }}
                            </td>
                          </tr>
                        </tbody>

                        <tfoot>
                          <th width="20%" align="right" colspan="9">
                            <b>Total :</b>
                          </th>
                          <th>
                            {{ calculateAmendQty(pi.details) }}
                          </th>
                        </tfoot>
                      </table>
                    </div>
                  </div>

                  <!-- /#home -->
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- /.end panel body -->
    </div>
    <!--New Modal End -->
    <div
      class="modal right fade"
      id="piItemInfoModal"
      tabindex="-1"
      role="dialog"
      aria-labelledby="right_modal_lg-group"
    >
      <div class="modal-dialog modal-lg right-modal-width" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <a
              class="view prev_btn"
              data-toggle="tooltip"
              data-dismiss="modal"
              data-placement="top"
              title=""
              data-original-title="Back to Report"
            >
              <i class="las la-chevron-left"></i>
            </a>
            <h5
              class="modal-title right-modal-title text-center"
              id="modal-title-right-group"
            ></h5>
            <div class="form-group has-float-label select-search-group">
              <input
                id="orderSearch"
                type="text"
                class="text form-control"
                placeholder="Search Order"
              />
              <label for="orderSearch">Search: </label>
            </div>

            <button
              type="button"
              class="close"
              data-dismiss="modal"
              aria-label="Close"
            >
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div
              class="modal-content-result content-result"
              id="body_result_section"
            >
              <table
                class="table table-responsive table-bordered table-striped"
                width="50%"
                cellpadding="0"
                cellspacing="0"
                border="0"
              >
                <thead>
                  <tr>
                    <th style="vertical-align: middle" width="10%">PI No</th>
                    <th style="vertical-align: middle" width="10%">Category</th>
                    <th style="vertical-align: middle" width="10%">Item</th>
                    <th style="vertical-align: middle" width="10%">Supplier</th>
                    <th style="vertical-align: middle" width="10%">Delivery Date</th>
                    <th style="vertical-align: middle" width="10%">UOM</th>
                    <th style="vertical-align: middle" width="10%">Pi Qty</th>
                    <th style="vertical-align: middle" width="10%">Consumption</th>
                    <th style="vertical-align: middle" width="10%">Unit Price</th>
                    <th style="vertical-align: middle" width="10%">Value</th>
                    <th style="vertical-align: middle" width="2%">
                      &nbsp; &nbsp;
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(item, k) in piData" v-bind:key="k">
                    <td>{{item.pi_no}}</td>
                  <td>
                    {{ item.mcat_name }}
                  </td>
                  <td>{{ item.item_name }}</td>
                  <td>{{ item.sup_name }}</td>
                  <td>{{item.order_delivery_date}}</td>
                  <td>{{item.measurement_name}}</td>
                  <td>{{ item.total_pi_qty }}</td>
                  <td>{{item.consumption}}</td>                  
                  <td>{{ item.pi_unit_price }}</td>
                  <td>{{ item.total_pi_value }}</td>
                    <td class="">
                      <div
                        class="
                          custom-control custom-checkbox custom-control-inline
                          move-checkbox
                        "
                      >
                        <input
                          type="checkbox"
                          class="custom-control-input"
                          :id="'item-check-' + item.item_id + item.pi_id + k"
                          v-model="checkedItems"
                          :value="item"
                        />
                        <label
                          class="custom-control-label"
                          :for="'item-check-' + item.item_id + item.pi_id + k"
                        ></label>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="modal-footer">
            <div class="inner_buttons">
              <button
                class="btn btn-sm btn-outline-success confirm-disbursed"
                @click="selectItem()"
                tabindex="0"
              >
                <i class="las la-check"></i> Done
              </button>
              <a
                class="prev_btn btn btn-outline-danger btn-sm"
                data-toggle="tooltip"
                data-dismiss="modal"
                ><i class="las la-times"></i> Cancel
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!--New Modal End -->
  </div>
  <!-- /.page-content -->
</template>

<script>
export default {
  name: "UdAmend",
  data() {
    return {
      fields: {
        file_id: "",
        btb_master_id: "",
        file_no: "",
        lc_no: "",
        ud_id: "",
        ud_no: "",
        garment_qty: "",
        remarks: "",
        ud_date: "",
        ud_amend_id: "",
        ud_amend_no: "",
        ud_amend_qty: 0,
        items: [],
        isAmend: "",
      },
      checkedItems: [],
      piData: [],
      amendMentData: [],
      files: [],
      btbMaster: [],
      saveButton: false,
    };
  },
  props: ["data"],
  mounted() {
    this.fields.file_no = this.files.filter((file) => {
      return file.id === parseInt(this.fields.file_id);
    })[0].file_no;
    this.fields.lc_no = this.btbMaster.filter((btb) => {
      return btb.id === parseInt(this.fields.btb_master_id);
    })[0].lc_number;
  },
  created() {
    this.fields.ud_no = this.data.ud.ud_no;
    this.fields.file_id = this.data.ud.cm_file_id;
    this.fields.btb_master_id = this.data.ud.btb_master_id;
    this.fields.remarks = this.data.ud.remarks;
    this.fields.ud_date = this.data.ud.ud_date;
    this.fields.garment_qty = this.data.ud.garment_qty;
    this.fields.ud_id = this.data.ud.id;
    this.fields.ud_amend_id = this.data.amend_0_id.id;
    this.files = this.data.file_no;
    this.btbMaster = this.data.btb_master;
    this.amendMentData = this.data;
    console.log(this.data);
  },
  computed: {},

  methods: {
    searchItem() {
      this.saveButton = false;
      axios
        .get(`/commercial/import/ud/get_pi_info/${this.fields.file_id}`)
        .then((response) => {
          this.piData = response.data.pi_data;
          // console.log(this.piData);
        })
        .catch((error) => {
          console.log(error);
          this.errors = true;
        });

      $("#piItemInfoModal").modal("show");
    },
    selectItem() {
      if (this.checkedItems.length > 0) {
        this.fields.items = this.checkedItems;
        $("#piItemInfoModal").modal("hide");
      }
    },
    save() {
      if(this.fields.items.length > 0){
          try {
          axios
            .post("/commercial/import/ud/amendment", this.fields)

            .then((response) => {
              if (response.data.type === "success") {
                this.fields.items = [];
                this.fields.checkedItems = [];
                this.amendMentData = response.data.updated_data;
              }

              $.notify(response.data.message, response.data.type);
            });
        } catch (e) {
          $.notify(response.data.message, response.data.type);
          console.log(e);
        }
      }else{
        $.notify('Please Select Items', 'error');
      }
      
    },

    calculateTotalQty: function (values) {
      var pi_qty = 0;
      if (typeof values !== "undefined") {
        pi_qty = values.reduce((acc, val) => {
          return acc + parseInt(val.total_pi_qty);
        }, 0);
      } else {
        pi_qty = parseInt(0);
      }

      this.fields.ud_amend_qty = pi_qty;
      return pi_qty;
    },
    calculateAmendQty: function (values) {
      var amend_qty = values.reduce((acc, val) => {
        return acc + parseInt(val.total_pi_qty);
      }, 0);

      return amend_qty;
    },
    setAmendId(item) {
      setInterval(() => {
        this.fields.ud_amend_id = item.id;
        this.fields.ud_amend_no = item.amend_no;
      }, 1500);
    },
  },
};
</script>

<style>
</style>