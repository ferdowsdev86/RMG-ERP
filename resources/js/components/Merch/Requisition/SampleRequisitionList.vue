<template>
  <div>
    <div class="card">
      <div class="card-header">
        <h3 class="card-title mb-0 font-weight-bold">Sample Requisition</h3>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-lg-2">
            <div class="form-group mb-0 has-required has-float-label">
              <v-select
                id="unit_id"
                class="select-data"
                v-model="filter.unit_id"
                :options="units"
                label="hr_unit_short_name"
                :reduce="(unit) => unit.hr_unit_id"
                placeholder="Select Unit..."
              ></v-select>
              <label for="unit_id">Unit</label>
            </div>
          </div>
          <div class="col-lg-2">
            <div class="form-group mb-0 has-required has-float-label">
              <v-select
                id="buyer_id"
                class="select-data"
                v-model="filter.buyer_id"
                :options="buyers"
                label="b_shortname"
                :reduce="(buyer) => buyer.b_id"
                placeholder="Select Buyer..."
              ></v-select>
              <label for="buyer_id">Buyer</label>
            </div>
          </div>
          <div class="col-lg-1">
            <button
              class="btn btn-primary"
              @click="orderList"
              :disabled="orderListLoading"
            >
              <i class="fa fa-spin fa-spinner" v-if="orderListLoading"></i>
              <i class="fa fa-search" v-else></i>
            </button>
          </div>
        </div>
        <div class="row mt-2">
          <div class="col-lg-12">
            <div style="height: 600px; overflow-y: scroll">
              <table class="table table-bordered">
                <thead>
                  <tr class="text-center bg-primary">
                    <th class="py-1">Sl</th>
                    <th class="py-1">Sample No</th>
                    <th class="py-1">Order Code</th>
                    <th class="py-1">Unit</th>
                    <th class="py-1">Buyer</th>
                    <th class="py-1">Style</th>
                    <th class="py-1">Req. Qty</th>
                    <th class="py-1">Req. Date</th>
                    <th class="py-1">Delivery Qty</th>
                    <th class="py-1">Delivery Date</th>
                    <th class="py-1">Status</th>
                    <th class="py-1">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <template v-if="orderListLoading">
                    <tr>
                      <td colspan="12" class="text-center">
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
                      </td>
                    </tr>
                  </template>
                  <template v-else>
                    <tr v-for="(dt, i) in rspData" :key="i">
                      <td class="text-center">{{ i + 1 }}</td>
                      <td class="text-center">{{ dt.req_no }}</td>
                      <td class="text-center">{{ dt.order_code }}</td>
                      <td class="text-center">{{ dt.unit }}</td>
                      <td class="text-center">{{ dt.buyer }}</td>
                      <td>{{ dt.stl_no }}</td>
                      <td class="text-center">{{ dt.quantity }}</td>
                      <td class="text-center">{{ dt.requisition_date }}</td>
                      <td class="text-center">{{ dt.delivery_qty }}</td>
                      <td class="text-center">{{ dt.sample_delevary_date }}</td>
                      <td class="text-center">
                        <span v-if="dt.tracking_status == 0" class="badge badge-danger"
                          >Pending</span
                        >
                        <span v-if="dt.tracking_status == 1" class="badge badge-success"
                          >Completed</span
                        >
                        <span v-if="dt.tracking_status == 2" class="badge badge-warning"
                          >Not Completed</span
                        >
                      </td>
                      <td class="text-center">
                        <div class="btn-group">
                          <a
                            type="button"
                            data-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="true"
                            title="Action"
                          >
                            <i class="las la-cog icon-action action-icon-group"></i>
                          </a>
                          <div class="dropdown-menu">
                            <a
                              :href="
                                '/production/raw-material/foc-requisitions/create?rq=' +
                                dt.req_id
                              "
                              class="dropdown-item"
                              target="_blank"
                            >
                              <i class="fa fa-reply"></i> Good Requisition
                            </a>
                            <a @click="statusUpdate(dt)" class="dropdown-item">
                              <i class="fa fa-upload"></i> Status Update
                            </a>
                            <a @click="viewData(dt.req_no)" class="dropdown-item">
                              <i class="fa fa-eye"></i> View
                            </a>
                            <a
                              :href="`/merch/sample/sample_requisition/edit/${dt.req_no}`"
                              class="dropdown-item"
                            >
                              <i class="fa fa-edit"></i> Edit
                            </a>
                            <a @click="tnaData(dt)" class="dropdown-item">
                              <i class="fa fa-sitemap"></i> TNA
                            </a>
                          </div>
                        </div>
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
    <div
      v-if="modalView"
      class="modal fade show d-block"
      tabindex="-1"
      aria-labelledby="right_modal_item"
      aria-modal="true"
    >
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h3 class="font-weight-bold"><strong>Update Status</strong></h3>
            <i
              class="fa fa-times-circle text-danger fa-2x"
              @click="modalView = false"
            ></i>
          </div>
          <div class="modal-body">
            <div class="row mb-2">
              <div class="col-lg-12">
                <div class="form-group has-float-label">
                  <v-select
                    v-model="updateField.stage"
                    :options="stages"
                    placeholder="Select Stage..."
                  ></v-select>
                  <label>Select Stage</label>
                </div>
              </div>
            </div>
            <div class="row mb-2">
              <div class="col-lg-12">
                <div class="form-group has-float-label">
                  <input
                    type="text"
                    class="form-control"
                    v-model="updateField.delivery_qty"
                  />
                  <label for="delivery_qty">Delivery Qty</label>
                </div>
              </div>
            </div>
            <div class="row mb-2">
              <div class="col-lg-12">
                <div class="form-group has-float-label">
                  <input
                    type="date"
                    class="form-control"
                    v-model="updateField.delivery_date"
                  />
                  <label for="delivery_date">Delivery Date</label>
                </div>
              </div>
            </div>
            <div class="row mb-2">
              <div class="col-lg-12">
                <div class="form-group has-float-label">
                  <v-select
                    id="delivery_status"
                    v-model="updateField.delivery_status"
                    :options="delivery_status"
                    label="label"
                    :reduce="(dsts) => dsts.value"
                    placeholder="Select Status..."
                  ></v-select>
                  <label for="delivery_status">Status</label>
                </div>
              </div>
            </div>
            <div class="row mb-2">
              <div class="col-lg-12">
                <button
                  class="btn btn-primary"
                  @click="updateStatus"
                  :disabled="btnLoader"
                >
                  <i class="fa fa-spin fa-spinner" v-if="btnLoader"></i>
                  Update
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div v-if="viewModal" class="modal fade show d-block" tabindex="-1" aria-labelledby="right_modal_item"
        aria-modal="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="font-weight-bold">
                        <strong>Sample Requisition View <span v-html="req_no"></span> </strong>
                    </h3>
                    <i class="fa fa-times-circle text-danger fa-2x" @click="viewModal = false"></i>
                </div>
                <div class="modal-body">
                    <div v-if="viewModalLoader" class="panel">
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
                    <template v-else>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered nowrap">
                                        <thead>
                                            <tr class="bg-primary">
                                                <th>Sl</th>
                                                <th>Req No</th>
                                                <th>Order Code</th>
                                                <th>Unit</th>
                                                <th>Buyer</th>
                                                <th>Style</th>
                                                <th>Color</th>
                                                <th>Good Better</th>
                                                <th>Supplier</th>
                                                <th>FA Code</th>
                                                <th>Article</th>
                                                <th>Fabric Content</th>
                                                <th>Sample Type</th>
                                                <th>Size</th>
                                                <th>Qty</th>
                                                <th>Required Date</th>
                                                <th>Wash</th>
                                                <th>Season</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(dt, i) in viewModalData" :key="i">
                                                <td>{{ i + 1 }}</td>
                                                <td>{{ dt.req_no }}</td>
                                                <td>{{ dt.order_code }}</td>
                                                <td>{{ dt.unit }}</td>
                                                <td>{{ dt.buyer }}</td>
                                                <td>{{ dt.stl_no }}</td>
                                                <td>{{ dt.color_name }}</td>
                                                <td>{{ dt.good_better }}</td>
                                                <td>{{ dt.sup_name }}</td>
                                                <td>{{ dt.fa_code }}</td>
                                                <td>{{ dt.art_name }}</td>
                                                <td>{{ dt.composition }}</td>
                                                <td>{{ dt.sample_name }}</td>
                                                <td>{{ dt.size_name }}</td>
                                                <td>{{ dt.quantity }}</td>
                                                <td>{{ dt.required_date }}</td>
                                                <td>{{ dt.wash }}</td>
                                                <td>{{ dt.se_name }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
    <div id="right_modal_item" v-if="tnaModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="font-weight-bold">
                        <strong>TNA <span v-html="req_no"></span> </strong>
                    </h3>
                    <i class="fa fa-times-circle text-danger fa-2x" @click="tnaModal = false"></i>
                </div>
                <div class="modal-body">
                    <div v-if="tnaLoader" class="panel">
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
                    <template v-else>
                        <div class="row">
                            <div class="col-lg-12">
                               <div class="timeline-wrap" v-if="stagesArray.length">

                                <div class="timeline-line" aria-hidden="true"></div>

                                <div
                                  v-for="(stage, idx) in stagesArray"
                                  :key="stage.key"
                                  :class="['timeline-item', (idx % 2 === 0) ? 'left' : 'right', { completed: isCompleted(stage) }]"
                                  :style="{ '--idx': idx }"
                                >
                                  <div class="marker">
                                    <div class="dot">
                                      <svg v-if="isCompleted(stage)" class="check" viewBox="0 0 24 24" aria-hidden="true">
                                        <path fill="none" stroke="white" stroke-width="2" d="M4 12l4 4L20 4"></path>
                                      </svg>
                                      <span v-else class="num">{{ idx + 1 }}</span>
                                    </div>
                                    <div class="pulse" v-if="isCompleted(stage)"></div>
                                  </div>

                                  <div class="card card py-0 border-dashed">
                                    <div class="card-head card-head pt-2 pb-0">
                                      <h4 class="title">{{ stage.name }}</h4>
                                      <div class="badge" :title="statusLabel(stage)">{{ statusShort(stage) }}</div>
                                    </div>

                                    <div class="card-body">
                                      <div class="row">
                                        <small class="muted">Date</small>
                                        <div class="value">{{ stage.date || '-' }}</div>
                                      </div>
                                      <div class="row">
                                        <small class="muted">By</small>
                                        <div class="value">{{ stage.created_by || '-' }}</div>
                                      </div>
                                      <div v-if="stage.value !== null && stage.value !== undefined" class="row">
                                        <small class="muted">{{stage.name === 'Invoice' ? 'Invoice No.' :'Quantity'}}</small>
                                        <div class="value">{{ stage.value }}</div>
                                      </div>
                                    </div>

                                  </div>
                                </div>
                              </div>

                              <div v-else class="empty-state">
                                <p>No stages to display.</p>
                              </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "SampleRequisitionList",
  props: ["attributes"],
  data() {
    return {
      orderListLoading: false,
      modalView: false,
      viewModal: false,
      viewModalLoader: false,
      viewModalData: [],
      orderDataLoader: false,
      createNewOrderBtnLoader: false,
      btnLoader: false,
      saveBtnHtml: "Save",
      units: [],
      buyers: [],
      buyerStyles: [],
      orderList: [],
      rspData: [],
      tna_data:{},
      tnaModal:false,
      tnaLoader:false,
      isSmall: false,
      stages: [
        "Goods Collection",
        "Pattern Collection",
        "Sewing",
        "Send To Wash",
        "Receive From Wash",
        "Finishing",
        "Buyer Submission",
      ],
      delivery_status: [
        { label: "Pending", value: 0 },
        { label: "Completed", value: 1 },
        { label: "Not Completed", value: 2 },
      ],
      inputField: {
        selected_orders: [],
        new_orders: [],
        record_id: "",
      },
      updateField: {
        stage: "",
        delivery_qty: 0,
        delivery_date: "",
        delivery_status: "",
        req_id: "",
      },
      checkAll: false,
      dataUrl: "requisition",
      errorMsg: "",
      radioType: false,
      radioSelectedOrderId: null,
      rowIndex: 0,
      req_no: "",
      filter: {
        unit_id: "",
        buyer_id: "",
      },
    };
  },
  created() {
    this.units = Object.values(this.attributes.units);
    this.buyers = Object.values(this.attributes.buyers);
    this.getListData();
  },
  computed: {
    // convert log_history object to ordered array with key preserved
   stagesArray() {
      let obj = this.tna_data.log_history;
      if (typeof obj === 'string') {
        try { obj = JSON.parse(obj); } catch (e) { obj = {}; }
      }
      // if array already, map to objects preserving order/index
      if (Array.isArray(obj)) {
        return obj.map((s, i) => Object.assign({ key: s.key || i }, s));
      }
      // object: preserve insertion order of keys
      return Object.keys(obj || {}).map((k, i) => Object.assign({ key: k }, obj[k] || {}));
    }
  },

  methods: {
    viewData(req_no) {
      this.viewModal = this.viewModalLoader = true;
      this.viewModalData = [];
      this.req_no = "#" + req_no;
      axios.get(`/merch/sample/get-requisition-details/` + req_no).then((rsp) => {
        console.log(rsp);
        this.viewModalData = rsp.data;
        this.viewModalLoader = false;
      });
    },
    isCompleted(stage) {
      // completed if date exists (customize as needed)
      return !!(stage && stage.date && String(stage.date).trim() !== '');
    },
    statusShort(stage) {
      return this.isCompleted(stage) ? 'Done' : 'Pending';
    },
    statusLabel(stage) {
      return this.isCompleted(stage) ? 'Completed' : 'Not completed';
    },
    tnaData(req) {
      this.req_no = req.req_no;
      this.tnaModal = this.tnaLoader = true;
      this.tna_data = {};
      axios.get(`/merch/sample/tna_data/` + req.req_id).then((rsp) => {
        console.log(rsp);
        this.tna_data = rsp.data;
        this.tnaLoader = false;
      });
    },
    statusUpdate(dt) {
      this.modalView = true;
      this.updateField = {
        delivery_qty: dt.delivery_qty,
        delivery_date: dt.sample_delevary_date,
        delivery_status: parseInt(dt.tracking_status),
        req_id: dt.req_id,
      };
    },
    updateStatus() {
      this.btnLoader = true;
      console.log(this.updateField);
      axios
        .post(`/merch/sample/requisition/update-status`, this.updateField)
        .then((rsp) => {
          console.log(rsp);
          this.getListData();
          this.modalView = false;
          this.btnLoader = true;
          this.updateField = {
            stage: "",
            delivery_qty: 0,
            delivery_date: "",
            delivery_status: "",
            req_id: "",
          };
        });
    },
    getListData() {
      this.orderListLoading = true;
      this.rspData = [];
      axios
        .get(`/merch/sample/sample_requisition_listcollect`, {
          params: this.filter,
        })
        .then((rsp) => {
          console.log(rsp);
          this.rspData = rsp.data.data;
          this.orderListLoading = false;
        });
    },
    // newStyleBox(dt, flag) {
    //     dt.new_stl = flag === true;
    // },
    // async addMoreNewOrder(){
    //     console.log(this.inputField.new_orders.length);
    //     this.createNewOrderBtnLoader = true;
    //     await axios.get(`/merch/sample/requisition/get-order-code`, {
    //         params: {
    //             b_id: this.inputField.buyer_id,
    //         }
    //     })
    //     .then(rsp => {
    //         console.log(rsp);
    //         this.inputField.new_orders.push({
    //             'order_code': '',
    //             'ex_order_id': '',
    //             'new_order_code': rsp.data+this.inputField.new_orders.length,
    //             'new_stl': false,
    //             'style': ''
    //         });
    //         this.createNewOrderBtnLoader = false;
    //     })
    //     .catch(error => {
    //         console.log(error);
    //     })
    //     .finally(() => {

    //     });
    // },
    // createNewOrder(){
    //     this.inputField.selected_orders = [];
    //     if(this.inputField.unit_id && this.inputField.buyer_id){
    //         if(parseFloat(this.inputField.new_orders.length) === 0){
    //             axios.get(`${this.dataUrl}/get-buyer-styles/`+this.inputField.buyer_id)
    //             .then((rsp) => {
    //                 console.log(rsp);
    //                 this.buyerStyles = rsp.data;
    //             });
    //             this.addMoreNewOrder();
    //             this.errorMsg = "";
    //         }
    //     } else {
    //         this.errorMsg = 'Please select both Unit & Buyer';
    //     }
    // },
    // async save(val){
    //     try {
    //         this.btnLoader = true;
    //         this.inputField.with_new_order = val;
    //         await axios.post(`${this.dataUrl}/save`, this.inputField)
    //         .then((rsp) => {
    //             console.log(rsp);
    //             if(rsp.status == false){
    //                 this.errorMsg = rsp.message;
    //             } else {
    //                 this.btnLoader = false;
    //                 this.inputField = {
    //                     selected_orders: [],
    //                     new_orders: []
    //                 };
    //                 window.location = '/merch/sample/sample_requisition_list';
    //             }
    //         });
    //     } catch (e) {
    //         console.log(e);
    //         this.btnLoader = false;
    //     }
    // },
    // orderSelectionDone(){
    //     this.modalView = false;
    //     // console.log(this.radioType);
    //     // console.log(this.rowIndex);
    //     if(this.radioType){
    //         let selectedRadio = this.orderList.filter(order => order.selected);
    //         console.log(selectedRadio);
    //         // console.log(selectedRadio[0]['order_code']);
    //         // console.log(this.inputField.new_orders);
    //         this.inputField.new_orders[this.rowIndex]['order_code'] = selectedRadio[0]['order_code'];
    //         this.inputField.new_orders[this.rowIndex]['style'] = selectedRadio[0]['mr_style_stl_id'];
    //         this.inputField.new_orders[this.rowIndex]['ex_order_id'] = selectedRadio[0]['order_id'];
    //         // console.log(this.rowIndex, selectedRadio, selectedRadio[0]['order_code']);
    //     } else {
    //         this.inputField.selected_orders = this.orderList.filter(order => order.selected);
    //     }
    // },
    // existingOrderAlign(index){
    //     this.radioType = true;
    //     this.rowIndex = index;
    //     this.getExistingOrders();
    // },
    // async getExistingOrders(){
    //     this.orderList = [];
    //     this.inputField.selected_orders = [];
    //     if(this.radioType == false){
    //         this.inputField.new_orders = [];
    //     }

    //     if(this.inputField.unit_id && this.inputField.buyer_id){
    //         this.modalView = this.orderDataLoader = true;
    //         await axios.get(`/merch/sample/requisition/get-orders`, {
    //             params: {
    //                 unit_id: this.inputField.unit_id,
    //                 buyer_id: this.inputField.buyer_id,
    //             }
    //         })
    //         .then(rsp => {
    //             console.log(rsp);
    //             this.orderDataLoader = false;
    //             let orders = rsp.data;
    //             this.orderList = orders.map(item => ({
    //                 ...item,
    //                 selected: false,
    //             }));

    //             this.errorMsg = '';
    //         })
    //         .catch(error => {
    //             console.log(error);
    //         })
    //         .finally(() => {

    //         })
    //     } else {
    //         this.errorMsg = 'Please select both Unit & Buyer';
    //     }
    // },
    // toggleAll() {
    //     this.orderList.forEach(item => {
    //         item.selected = this.checkAll;
    //     });
    // },
    // onRadioChange(selectedItem) {
    //     // Clear all selections
    //     if(this.radioType){
    //         this.orderList.forEach(dt => dt.selected = false);
    //         // Mark only the selected one
    //         selectedItem.selected = true;
    //     }
    // }
  },
};
</script>

<style scoped>
.modal-header {
  align-items: center;
}
.timeline-wrap {
  position: relative;
  padding: 2rem 1rem;
  max-width: 1000px;
  margin: 0 auto;
}

/* vertical center line */
.timeline-line {
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
  width: 6px;
  height: 100%;
  background: linear-gradient(180deg, rgba(59,130,246,0.18), rgba(16,185,129,0.08));
  border-radius: 4px;
  box-shadow: 0 6px 18px rgba(59,130,246,0.05) inset;
  z-index: 1;
}

/* each timeline item */
.timeline-item {
  position: relative;
  width: calc(50% - 40px);
  padding: 0px 18px;
  z-index: 2;
  display: flex;
  align-items: flex-start;
  gap: 12px;
  transition: transform .18s ease, box-shadow .18s ease;
}

/* alternate left/right */
.timeline-item.left {
  left: 0;
  margin-left: 0;
  transform-origin: right center;
  margin-right: calc(50% + 20px);
}
.timeline-item.right {
  margin-left: calc(50% + 20px);
  transform-origin: left center;
}

/* marker (dot + pulse) */
.timeline-wrap .marker {
  width: 56px;
  display:flex;
  align-items:center;
  justify-content:center;
  flex-direction:column;
  position: relative;
}

.timeline-wrap .dot {
  height: 32px;
  width: 32px;
  border-radius: 50%;
  background: orange;
  display:flex;
  align-items:center;
  justify-content:center;
  box-shadow: 0 6px 18px rgba(8,145,178,0.12);
  color: white;
  font-weight:700;
  position: relative;
  transition: transform .18s ease;
}

.timeline-wrap .num { font-size: 16px; }

.timeline-wrap .pulse {
  position: absolute;
  height: 52px;
  width: 52px;
  border-radius: 50%;
  top: 0;
  left: 0;
  animation: pulse 1.8s infinite;
  filter: blur(6px);
  z-index: 0;
  background: radial-gradient(circle at center, rgba(16,185,129,0.35), rgba(16,185,129,0));
  pointer-events: none;
}

@keyframes pulse {
  0% { transform: scale(1); opacity: 0.9; }
  60% { transform: scale(1.8); opacity: 0.18; }
  100% { transform: scale(2.4); opacity: 0; }
}

/* card */
.timeline-wrap .card {
  background: linear-gradient(180deg, #ffffff, #fbfdff);
  border-radius: 10px;
  padding: 12px 14px;
  box-shadow: 0 8px 18px rgba(15,23,42,0.06);
  border: 1px solid rgba(15,23,42,0.04);
  width: 100%;
  transform-origin: center;
}

.timeline-item:hover .card { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(15,23,42,0.08); }

.timeline-wrap .card-head { display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:8px; }
.timeline-wrap .title { font-size: 13px; font-weight: 700; color: #0f172a; text-transform: capitalize; margin:0; }
.timeline-wrap .badge {
    background: red;
    color: white;
    font-weight: 700;
    padding: 4px 8px;
    border-radius: 999px;
    font-size: 10px;
    border: 1px solid rgba(6, 78, 59, 0.06);
}

/* body rows */
.timeline-wrap .card-body { display:flex; flex-direction:column; gap:6px; padding: 0 15px; }
.timeline-wrap .row { display:flex; gap:8px; align-items:center; }
.timeline-wrap .muted { color: #6b7280; font-size: 12px; min-width:48px; }
.timeline-wrap .value { font-weight:600; color:#111827; }

/* footer */
.timeline-wrap .card-foot { display:flex; gap:8px; justify-content:flex-end; align-items:center; }
.timeline-wrap .btn-link { background:none; border:none; color:#3b82f6; cursor:pointer; font-weight:600; padding:6px 8px; border-radius:6px; }
.timeline-wrap .btn-primary { background: linear-gradient(90deg,#10b981,#06b6d4); color: #fff; border:none; padding:6px 10px; border-radius:6px; cursor:pointer; font-weight:700; }

/* completed state - card accent and dot color */
.timeline-item.completed .card {
  border: 1px solid rgba(16,185,129,0.12);
  box-shadow: 0 12px 30px rgba(6,95,70,0.06);
  background: linear-gradient(180deg,#f8fffb,#ffffff);
}
.timeline-item.completed .dot {
  background: #31c02c;
}
.timeline-item.completed .badge { background: #31c02c; color:white; }

/* responsive: collapse to single column under 820px */
@media (max-width: 820px) {
  .timeline-line { left: 20px; transform: none; width:4px; height: calc(100% - 40px); top: 20px; }
  .timeline-item { width: 100%; margin-left: 56px !important; margin-bottom: 18px; }
  .timeline-item.right { margin-left: 56px !important; }
  .timeline-wrap .marker { position: absolute; left: 0; top: 6px; }
}

/* small tweaks */
.timeline-wrap .empty-state { padding: 22px; text-align: center; color: #6b7280; }
.timeline-wrap .check { width: 22px; height: 22px; }
.border-dashed {
  border: 1px dashed #d8d8d8 !important;
}
</style>
