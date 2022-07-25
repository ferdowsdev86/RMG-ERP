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
              />
              <label for="ud_date"> UD Date </label>
            </div>
          </div>
          <div class="col-3">
            <div class="form-group has-required has-float-label">
              <input
                type="text"
                id="ud_remarks"
                placeholder="Enter Remarks"
                class="form-control"
                v-model="fields.remarks"
                autocomplete="off"
                required
              />
              <label for="ud_remarks"> Remarks </label>
            </div>
            <div class="form-group has-required has-float-label">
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
            <div class="form-group has-required has-float-label">
              <v-select
                v-model="fields.file_id"
                :options="btbMaster"
                label="lc_number"
                :reduce="(lc_number) => lc_number.file_id"
                placeholder="Select Lc No"
                @input="slectFileNo"
              >
                
              </v-select>
              <label for="lc"> Lc No </label>
            </div>
            <div class="form-group has-required has-float-label">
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
            <div class="form-group">
              <button
                type="button"
                class="btn btn-outline-success btn-md"
                @click="searchItem()"
                style="width: 100%; border-radius: 5px"
              >
                <i class="fa fa-refresh"></i> Search
              </button>
            </div>
            <div class="form-group">
              <!-- <button type="button" class="btn btn-primary btn-sm" id="add_order_button" data-toggle="modal" data-target="#right_modal_lg-group" style="width:100%;border-radius: 5px;">Add Order</button> -->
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
                    <th style="vertical-align: middle" width="10%">Pi Qty</th>
                    <th style="vertical-align: middle" width="10%">
                      Unit Price
                    </th>
                    <th style="vertical-align: middle" width="10%">UOM</th>
                    <th style="vertical-align: middle" width="10%">Value</th>
                    <th style="vertical-align: middle" width="10%">Garment Qty</th>
                    <th style="vertical-align: middle" width="10%">Delivery Date</th>
                    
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
                  <td>{{ item.total_pi_qty }}</td>
                  <td>{{ item.pi_unit_price }}</td>
                  <td>{{item.measurement_name}}</td>
                  <td>{{ item.total_pi_value }}</td>
                  <td>{{item.booking_qty}}</td>
                  <td>{{item.delivery_date}}</td>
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
                    <th style="vertical-align: middle" width="10%">Pi Qty</th>
                    <th style="vertical-align: middle" width="10%">
                      Unit Price
                    </th>
                    <th style="vertical-align: middle" width="10%">UOM</th>
                    <th style="vertical-align: middle" width="10%">Value</th>
                    <th style="vertical-align: middle" width="10%">Garment Qty</th>
                    <th style="vertical-align: middle" width="10%">Delivery Date</th>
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
                  <td>{{ item.total_pi_qty }}</td>
                  <td>{{ item.pi_unit_price }}</td>
                  <td>{{item.measurement_name}}</td>
                  <td>{{ item.total_pi_value }}</td>
                  <td>{{item.booking_qty}}</td>
                  <td>{{item.delivery_date}}</td>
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
  name: "CreateUD",
  data() {
    return {
      fields: {
        file_id: "",
        file_no: "",
        lc_no: "",
        btb_master_id: "",
        garment_qty: "",
        ud_no: "",
        remarks: "",
        ud_date: "",
        ud_amend_qty: 0,
        items: []
        
      },
      checkedItems: [],
      piData: [],
      btbMaster: [],
      files: [],

      saveButton: false,
    };
  },
  props: ["data"],
  mounted() {},
  created() {
    console.log(this.data.btb_master)
    this.btbMaster = this.data.btb_master;
    this.files = this.data.file_no;
  },
  computed: {},

  methods: {
    searchItem() {
      this.saveButton = false;
      axios
        .get(`/commercial/import/ud/get_pi_info/${this.fields.file_id}`)
        .then((response) => {
          this.piData = response.data;
          console.log(this.piData);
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
    slectFileNo() {
        this.fields.file_no = this.files.filter((file) => {
        return file.id === parseInt(this.fields.file_id);
      })[0].file_no;
    },
    save() {
      try {
        axios
          .post("/commercial/import/ud", this.fields)

          .then((response) => {
            //    console.log(response.data);
            if (response.data.type === "success") {
              this.fields = {
                file_id: "",
                ud_no: "",
                ud_amend_no: "",
                checkedItems: [],
              };
              this.piData = [];
            }

            window.location.href = "/commercial/import/ud/amendment/"+response.data.id;
            $.notify(response.data.message, response.data.type);
          });
      } catch (e) {
        $.notify(response.data.message, response.data.type);
        console.log(e);
      }
    },
    calculateTotalQty: function (values) { 
      var pi_qty =  values.reduce((acc, val) => {
        return acc + parseInt(val.total_pi_qty);
      }, 0);
      this.fields.ud_amend_qty = pi_qty;
      return pi_qty;   
    }
  },
};
</script>

<style>

</style>