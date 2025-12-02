<template>
  <div>
    <div class="card">
      <div class="card-header" style="position: relative">
        <h3 class="card-title mb-0 font-weight-bold">Sample Requisition</h3>
        <a
          style="position: absolute; top: 12px; right: 15px"
          data-toggle="tooltip"
          data-placement="top"
          title=""
          data-original-title="Sample Requisition Manual"
          class="booking-manual btn btn-sm btn-success text-white"
          @click="sampleManual"
          ><i class="las la-laptop-code"></i> Sample Requisition Guideline</a
        >
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-lg-2">
            <div class="form-group mb-0 has-required has-float-label">
              <v-select
                id="unit_id"
                class="select-data"
                v-model="inputField.unit_id"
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
                v-model="inputField.buyer_id"
                :options="buyers"
                label="buyer_short_name"
                :reduce="(buyer) => buyer.id"
                placeholder="Select Buyer..."
              ></v-select>
              <label for="buyer_id">Buyer</label>
            </div>
          </div>
          <div class="col-lg-8 text-right">
            <button class="btn btn-primary" @click="getExistingOrders()">
              Existing Orders
            </button>
            <button
              class="btn btn-primary"
              @click="createNewOrder"
              :disabled="createNewOrderBtnLoader"
            >
              <i class="fa fa-spin fa-spinner" v-if="createNewOrderBtnLoader"></i>
              Create New Order
            </button>
          </div>
        </div>
        <div class="row" v-if="errorMsg != null">
          <div class="col-lg-12 text-danger" v-html="errorMsg"></div>
        </div>
        <template v-if="parseFloat(inputField.selected_orders.length)">
          <div class="row mt-3">
            <div class="col-lg-12">
              <div class="table-responsive">
                <table class="table table-bordered mb-0 nowrap">
                  <thead>
                    <tr class="text-center fw-bold">
                      <th></th>
                      <th>Sl</th>
                      <th>Order Code</th>
                      <th>Buyer</th>
                      <th>Style</th>
                      <th>Good/Better</th>
                      <th>Color</th>
                      <th>Mill</th>
                      <th>FA Code</th>
                      <th>Article</th>
                      <th>Fabric Content</th>
                      <th>Sample Type</th>
                      <th>Size</th>
                      <th>Season</th>
                      <th>Item</th>
                      <th>Qty</th>
                      <th>Required Date</th>
                      <th>Wash</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(dt, i) in inputField.selected_orders" :key="i">
                      <td>
                        <a class="btn btn-primary btn-sm" @click="cloneRow(i)"
                          ><i class="fa fa-copy"></i
                        ></a>
                        <a class="btn btn-danger btn-sm" @click="deleteRow(i)"
                          ><i class="fa fa-trash"></i
                        ></a>
                      </td>
                      <td class="text-center">{{ i + 1 }}</td>
                      <td class="text-center">{{ dt.order_code }}</td>
                      <td class="text-center">{{ dt.buyer }}</td>
                      <td>
                        <input
                          v-if="dt.new_stl"
                          type="text"
                          class="form-control"
                          v-model="dt.stl_no"
                          placeholder="Style Name"
                        />
                        <span v-else>{{ dt.stl_no }}</span
                        ><br />

                        <a
                          v-if="dt.new_stl"
                          class="text-primary"
                          @click="newStyleBox(dt, false)"
                        >
                          <i class="fa fa-plus-circle"></i> Existing Style
                        </a>
                        <a v-else class="text-primary" @click="newStyleBox(dt, true)">
                          <i class="fa fa-plus-circle"></i> Update Style
                        </a>
                      </td>
                      <td>
                        <input
                          type="text"
                          class="form-control"
                          v-model="dt.good_better"
                        />
                      </td>
                      <td>
                        <v-select
                          v-if="parseInt(dt.style_colors_json.length) > 0"
                          v-model="dt.color"
                          :options="dt.style_colors_json"
                          label="name"
                          :reduce="(e) => e.id"
                          placeholder="Select Color..."
                          multiple
                          style="width: 100px"
                        ></v-select>
                      </td>
                      <td>
                        <v-select
                          v-model="dt.supplier"
                          :options="suppliers"
                          label="name"
                          :reduce="(e) => e.id"
                          placeholder="Select Supplier..."
                          @input="getSupplierInfo(dt)"
                          style="width: 100px"
                        ></v-select>
                      </td>
                      <td>
                        <input
                          type="text"
                          class="form-control"
                          v-model="dt.fa_code"
                          style="width: 100px"
                        />
                      </td>
                      <td>
                        <v-select
                          v-model="dt.artical"
                          :options="dt.articles"
                          label="name"
                          :reduce="(ct) => ct.id"
                          placeholder="Select Article..."
                          @input="getFabricContent(dt)"
                          style="width: 100px"
                        ></v-select>
                      </td>
                      <td>
                        <v-select
                          v-model="dt.fabric_content"
                          :options="dt.fabric_contents"
                          label="composition"
                          :reduce="(e) => e.id"
                          placeholder="Select Fabric Content..."
                          style="width: 100px"
                        ></v-select>
                      </td>
                      <td>
                        <input
                          v-if="dt.new_sample"
                          type="text"
                          class="form-control"
                          v-model="dt.new_sample_name"
                          placeholder="Sample Name"
                          style="width: 100px"
                        />
                        <v-select
                          v-else
                          v-model="dt.sample_type_id"
                          :options="buyerSampleTypes"
                          label="name"
                          :reduce="(e) => e.id"
                          placeholder="Select Sample..."
                          style="width: 100px"
                        ></v-select>
                        <a
                          v-if="dt.new_sample"
                          class="text-primary"
                          @click="newSampleBox(dt, false)"
                        >
                          <i class="fa fa-plus-circle"></i> Existing Sample
                        </a>
                        <a v-else class="text-primary" @click="newSampleBox(dt, true)">
                          <i class="fa fa-plus-circle"></i> New Sample
                        </a>
                      </td>
                      <td>
                        <v-select
                          v-model="dt.size"
                          :options="sizes"
                          label="name"
                          :reduce="(e) => e.id"
                          placeholder="Select Size..."
                          style="width: 100px"
                        ></v-select>
                      </td>
                      <td>
                        <v-select
                          v-model="dt.season"
                          :options="buyerSeasons"
                          label="name"
                          :reduce="(e) => e.id"
                          placeholder="Select Season..."
                          style="width: 100px"
                        ></v-select>
                      </td>
                      <td>{{ dt.item }}</td>
                      <td width="100">
                        <input
                          type="text"
                          class="form-control"
                          v-model="dt.quantity"
                          style="width: 100px"
                        />
                      </td>
                      <td>
                        <input
                          type="date"
                          class="form-control"
                          v-model="dt.required_date"
                          style="width: 100px"
                        />
                      </td>
                      <td>
                        <input
                          type="text"
                          class="form-control"
                          v-model="dt.wash"
                          style="width: 100px"
                        />
                      </td>
                    </tr>
                    <tr>
                      <td colspan="2">
                        <a
                          class="btn btn-success btn-sm btn-block"
                          @click="addMoreSelectedOrder"
                        >
                          <i class="fa fa-plus-circle"></i>
                        </a>
                      </td>
                      <td colspan="16">
                        <button
                          type="button"
                          class="btn btn-primary btn-sm"
                          @click="save(0)"
                          :disabled="btnLoader"
                        >
                          <i v-if="btnLoader" class="fa fa-spin fa-spinner"></i>
                          <span v-else v-html="saveBtnHtml"></span>
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </template>

        <template v-if="parseFloat(inputField.new_orders.length)">
          <div class="row mt-3">
            <div class="col-lg-12">
              <table class="table table-bordered mb-0">
                <thead>
                  <tr class="text-center fw-bold">
                    <th>Sl</th>
                    <th>Ordre Code</th>
                    <th>Style</th>
                    <th>Qty</th>
                    <th>Goods Issue Order No</th>
                    <th>Existing Order</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(dt, i) in inputField.new_orders" :key="i">
                    <td width="100" class="text-center">{{ i + 1 }}</td>
                    <td width="200">
                      <input
                        type="text"
                        class="form-control text-center"
                        v-model="dt.new_order_code"
                        :disabled="true"
                      />
                    </td>
                    <td width="300">
                      <input
                        v-if="dt.new_stl"
                        type="text"
                        class="form-control"
                        v-model="dt.new_style_no"
                        placeholder="New Style Name"
                      />
                      <v-select
                        v-else
                        v-model="dt.style"
                        :options="buyerStyles"
                        label="stl_no"
                        :reduce="(stl) => stl.stl_id"
                        placeholder="Select Style..."
                      ></v-select>

                      <a
                        v-if="dt.new_stl"
                        class="text-primary"
                        @click="newStyleBox(dt, false)"
                      >
                        <i class="fa fa-plus-circle"></i> Existing Orders
                      </a>
                      <a v-else class="text-primary" @click="newStyleBox(dt, true)">
                        <i class="fa fa-plus-circle"></i> Create New Style
                      </a>
                    </td>
                    <td width="125">
                      <input
                        type="text"
                        class="form-control text-center"
                        v-model="dt.qty"
                      />
                    </td>
                    <td width="200">
                      <input
                        type="text"
                        class="form-control text-center"
                        v-model="dt.order_code"
                        :disabled="true"
                      />
                    </td>
                    <td width="200" class="text-center">
                      <button
                        class="btn btn-primary btn-sm"
                        @click="existingOrderAlign(i)"
                      >
                        Select Order
                      </button>
                    </td>
                  </tr>
                  <tr>
                    <td class="text-center">
                      <a class="btn btn-success btn-sm" @click="addMoreNewOrder">
                        <i
                          class="fa fa-spin fa-spinner"
                          v-if="createNewOrderBtnLoader"
                        ></i>
                        <i class="fa fa-plus-circle" v-else></i>
                      </a>
                    </td>
                    <td colspan="5">
                      <button
                        type="button"
                        class="btn btn-primary btn-sm"
                        @click="save(1)"
                        :disabled="btnLoader"
                      >
                        <i v-if="btnLoader" class="fa fa-spin fa-spinner"></i>
                        <span v-else v-html="saveBtnHtml"></span>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </template>
      </div>
    </div>

    <div
      class="modal fade show"
      id="supplier-aging-report-modal"
      tabindex="-1"
      role="dialog"
      aria-labelledby="exampleModalLabel"
      aria-hidden="true"
      v-if="modalView"
      style="
        display: block;
        padding-left: 0px;
        background: rgba(0, 0, 0, 0.5);
        overflow: scroll;
      "
    >
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header bg-aliceblue">
            <h4 class="modal-title font-weight-bold" id="exampleModalLabel">
              <i class="fa fa-book"></i> Available Orders
            </h4>
            <button
              type="button"
              @click="modalView = false"
              class="close"
              data-dismiss="modal"
              aria-label="Close"
            >
              <i class="fa fa-times-circle"></i>
            </button>
          </div>
          <div class="modal-body p-4">
            <div v-if="orderDataLoader" class="modal-content-loader">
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
            <template v-else-if="parseFloat(orderList.length)">
              <div style="height: 700px; overflow-y: scroll">
                <table class="table table-bordered mb-0 table-striped table-hover">
                  <thead>
                    <tr class="text-center">
                      <th>Sl</th>
                      <td>
                        <template v-if="radioType == false">
                          <input type="checkbox" v-model="checkAll" @change="toggleAll" />
                          <label :for="'itemAll'"></label>
                        </template>
                      </td>
                      <th>Ordre Code</th>
                      <th>Buyer</th>
                      <th>Style</th>
                      <th>Item</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(dt, i) in orderList" :key="i">
                      <td class="text-center">{{ i + 1 }}</td>
                      <td class="text-center">
                        <input
                          type="checkbox"
                          :value="dt"
                          v-model="dt.selected"
                          :id="'item-' + dt.id"
                          @change="onRadioChange(dt)"
                        />
                        <label :for="'item-' + dt.id"></label>
                      </td>
                      <td class="text-center">{{ dt.order_code }}</td>
                      <td class="text-center">{{ dt.buyer }}</td>
                      <td>{{ dt.stl_no }}</td>
                      <td class="text-center">{{ dt.item }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div>
                <button
                  type="button"
                  class="btn btn-primary btn-sm float-end me-2 mt-3"
                  @click="orderSelectionDone"
                >
                  Done
                </button>
              </div>
            </template>
            <template v-else>
              <div class="alert text-danger text-center">No Records Found!</div>
            </template>
          </div>
        </div>
      </div>
    </div>

    <!-- guideline modal -->
    <div
      class="modal right fade"
      id="guideline_modal"
      tabindex="-1"
      role="dialog"
      aria-labelledby="guideline_modal"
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
              data-original-title="Back"
            >
              <i class="las la-chevron-left"></i>
            </a>
            <h5
              class="modal-title right-modal-title text-center"
              id="guideline_modal_title"
            >
              &nbsp;Sample Requisition Guideline
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="modal-content-result" id="content-result">
              <iframe
                src="/assets/files/manual/sample-courier-documentation.pdf"
                width="100%"
                height="100%"
                style="height: calc(98vh)"
              ></iframe>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- end of guideline modal -->
  </div>
</template>

<script>
export default {
  name: "SampleRequisitionEdit",
  props: ["attributes"],
  data() {
    return {
      modalView: false,
      orderDataLoader: false,
      createNewOrderBtnLoader: false,
      btnLoader: false,
      saveBtnHtml: "Save",
      units: [],
      buyers: [],
      suppliers: [],
      seasons: [],
      buyerStyles: [],
      buyerSeasons: [],
      colors: [],
      buyerSampleTypes: [],
      articles: [],
      sample_types: [],
      orderList: [],
      inputField: {
        selected_orders: [],
        new_orders: [],
      },
      checkAll: false,
      dataUrl: "requisition",
      errorMsg: "",
      radioType: false,
      radioSelectedOrderId: null,
      rowIndex: 0,
      info: {},
      exData: [],
    };
  },
  created() {
    this.units = Object.values(this.attributes.units);
    this.buyers = Object.values(this.attributes.buyers);
    this.suppliers = Object.values(this.attributes.suppliers);
    this.seasons = Object.values(this.attributes.seasons);
    this.articles = Object.values(this.attributes.articles);
    this.sample_types = Object.values(this.attributes.sample_types);
    this.sizes = Object.values(this.attributes.sizes);
    this.colors = Object.values(this.attributes.colors);
    this.info = this.attributes.info;
    this.exData = this.attributes.data;
    this.inputField.unit_id = parseInt(this.info.hr_unit_id);
    this.inputField.buyer_id = this.info.buyer;
    console.log(this.exData);
    if (this.info.new_order == 1) {
      if (this.exData.length > 0) {
        this.exData.forEach((el) => {
          this.inputField.new_orders.push({
            id: el.req_id,
            order_code: "",
            ex_order_id: "",
            new_order_code: el.order_code,
            new_stl: false,
            style: el.style,
            qty: el.quantity,
          });
        });
      }
      this.getBuyerStyles(this.inputField.buyer_id);
      this.createNewOrder();
    } else {
      this.inputField.selected_orders = this.exData.map((item) => {
        let articles = this.articles.filter((el) => el.supplier_id == item.supplier);
        let fabric_contents = this.articles.filter((el) => el.id == item.artical);

        return {
          ...item,
          new_stl: false,
          new_style_no: "",
          new_sample: false,
          style_colors_json: item.style_colors_json
            ? JSON.parse(item.style_colors_json)
            : this.colors,
          articles: articles,
          fabric_contents: fabric_contents,
        };
      });
      this.getBuyerStyles(this.inputField.buyer_id);
      this.buyerSeasons = this.seasons.filter(
        (item) => parseInt(item.buyer_id) === parseInt(this.inputField.buyer_id)
      );
      this.buyerSampleTypes = this.sample_types.filter(
        (item) => parseInt(item.buyer_id) === parseInt(this.inputField.buyer_id)
      );
    }
  },
  watch: {
    radioType(newVal) {
      if (newVal) {
        // Switch to radio mode: uncheck all
        this.orderList.forEach((dt) => (dt.selected = false));
      }
    },
    orderList: {
      handler() {
        //Check if all items are selected
        this.checkAll = this.orderList.every((item) => item.selected);
      },
      deep: true, //Watch deeply for changes in nested properties
    },
  },
  methods: {
    deleteRow(index) {
      const conf = confirm("Are you sure to remove selected row?");
      if (conf === false) {
        return;
      }
      this.inputField.selected_orders.splice(index, 1);
    },
    cloneRow(index) {
      const rowToClone = this.inputField.selected_orders[index];
      const clonedRow = { ...rowToClone };
      this.inputField.selected_orders.splice(index + 1, 0, clonedRow);
    },
    getFabricContent(dt) {
      dt.fabric_contents = this.articles.filter(
        (item) => parseInt(item.id) === parseInt(dt.article)
      );
    },
    getSupplierInfo(dt) {
      console.log(dt);
      dt.articles = this.articles.filter(
        (item) => parseInt(item.supplier_id) === parseInt(dt.supplier)
      );
    },
    sampleManual() {
      $("#guideline_modal").modal("show");
      $("#guideline_modal_title").html();
    },
    newStyleBox(dt, flag) {
      dt.new_stl = flag === true;
    },
    newSampleBox(dt, flag) {
      dt.new_sample = flag === true;
    },
    async addMoreNewOrder() {
      //   console.log(this.inputField.new_orders.length);
      this.createNewOrderBtnLoader = true;
      await axios
        .get(`/merch/sample/requisition/get-order-code`, {
          params: {
            b_id: this.inputField.buyer_id,
          },
        })
        .then((rsp) => {
          //   console.log(rsp);
          this.inputField.new_orders.push({
            order_code: "",
            ex_order_id: "",
            new_order_code: rsp.data + this.inputField.new_orders.length,
            new_stl: false,
            style: "",
          });
          this.createNewOrderBtnLoader = false;
        })
        .catch((error) => {
          console.log(error);
        })
        .finally(() => {});
    },
    getBuyerStyles(buyer_id) {
      axios.get(`/merch/sample/requisition/get-buyer-styles/` + buyer_id).then((rsp) => {
        this.buyerStyles = rsp.data;
      });
    },
    createNewOrder() {
      this.inputField.selected_orders = [];
      if (this.inputField.unit_id && this.inputField.buyer_id) {
        if (parseFloat(this.inputField.new_orders.length) === 0) {
          //   axios
          //     .get(`${this.dataUrl}/get-buyer-styles/` + this.inputField.buyer_id)
          //     .then((rsp) => {
          //       console.log(rsp);
          //       this.buyerStyles = rsp.data;
          //     });
          this.getBuyerStyles(this.inputField.buyer_id);
          this.addMoreNewOrder();
          this.errorMsg = "";
        }
      } else {
        this.errorMsg = "Please select both Unit & Buyer";
      }
    },
    async save(val) {
      try {
        this.btnLoader = true;
        this.inputField.with_new_order = val;
        await axios
          .post(`/merch/sample/requisition/update`, this.inputField)
          .then((rsp) => {
            console.log(rsp);
            // if (rsp.status == false) {
            //   this.errorMsg = rsp.message;
            // } else {
            //   this.btnLoader = false;
            //   this.inputField = {
            //     selected_orders: [],
            //     new_orders: [],
            //   };
            //   window.location = "/merch/sample/sample_requisition_list";
            // }
          });
      } catch (e) {
        console.log(e);
        this.btnLoader = false;
        this.errorMsg = e.message;
      }
    },
    orderSelectionDone() {
      this.modalView = false;
      if (this.radioType) {
        let selectedRadio = this.orderList.filter((order) => order.selected);
        // console.log(selectedRadio);
        this.inputField.new_orders[this.rowIndex]["order_code"] =
          selectedRadio[0]["order_code"];
        this.inputField.new_orders[this.rowIndex]["style"] =
          selectedRadio[0]["mr_style_stl_id"];
        this.inputField.new_orders[this.rowIndex]["ex_order_id"] =
          selectedRadio[0]["order_id"];
      } else {
        let selected_orders_1 = this.orderList.filter((order) => order.selected);
        this.inputField.selected_orders = selected_orders_1.map((item) => ({
          ...item,
          new_stl: false,
          new_style_no: "",
          new_sample: false,
          new_sample_name: "",
          sample_type_id: "",
          fabric_content: "",
          good_better: "",
          fa_code: "",
          required_date: "",
          qty: "",
          style: item.mr_style_stl_id,
          season: item.se_id,
          style_colors_json: item.style_colors_json
            ? JSON.parse(item.style_colors_json)
            : this.colors,
        }));

        console.log(this.inputField.selected_orders);

        this.getBuyerStyles(this.inputField.buyer_id);
      }

      this.buyerSeasons = this.seasons.filter(
        (item) => parseInt(item.buyer_id) === parseInt(this.inputField.buyer_id)
      );
      this.buyerSampleTypes = this.sample_types.filter(
        (item) => parseInt(item.buyer_id) === parseInt(this.inputField.buyer_id)
      );
    },
    existingOrderAlign(index) {
      this.radioType = true;
      this.rowIndex = index;
      this.getExistingOrders();
    },
    addMoreSelectedOrder() {
      this.modalView = true;
    },
    async getExistingOrders() {
      this.orderList = [];
      this.inputField.selected_orders = [];
      if (this.radioType == false) {
        this.inputField.new_orders = [];
      }

      if (this.inputField.unit_id && this.inputField.buyer_id) {
        this.modalView = this.orderDataLoader = true;
        await axios
          .get(`/merch/sample/requisition/get-orders`, {
            params: {
              unit_id: this.inputField.unit_id,
              buyer_id: this.inputField.buyer_id,
            },
          })
          .then((rsp) => {
            // console.log(rsp);
            this.orderDataLoader = false;
            let orders = rsp.data;
            this.orderList = orders.map((item) => ({
              ...item,
              selected: false,
            }));

            this.errorMsg = "";
          })
          .catch((error) => {
            console.log(error);
          })
          .finally(() => {});
      } else {
        this.errorMsg = "Please select both Unit & Buyer";
      }
    },
    toggleAll() {
      this.orderList.forEach((item) => {
        item.selected = this.checkAll;
      });
    },
    onRadioChange(selectedItem) {
      // Clear all selections
      if (this.radioType) {
        this.orderList.forEach((dt) => (dt.selected = false));
        // Mark only the selected one
        selectedItem.selected = true;
      }
    },
  },
};
</script>
