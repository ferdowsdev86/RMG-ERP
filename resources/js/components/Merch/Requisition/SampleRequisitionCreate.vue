<template>
  <div>
    <a  
      data-toggle="tooltip"
      data-placement="top"
      title=""
      data-original-title="Sample Requisition Manual"
      class="booking-manual btn btn-sm btn-success text-white top-nav-btn top-nav-adjust"
      @click="sampleManual"
      ><i class="las la-laptop-code"></i> Sample Requisition Guideline
    </a>
    <div class="card">
      <!-- <div class="card-header" style="position: relative">
        <h3 class="card-title mb-0 font-weight-bold">Sample Requisition</h3>
        
      </div> -->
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
                @input="onClickBuyer()"
              ></v-select>
              <label for="buyer_id">Buyer</label>
            </div>
          </div>
          <div class="col-sm-3">
            <div class="form-group mb-0 has-required has-float-label">
              <v-select v-model="inputField.requisition_type" :options="requistionType" placeholder="Choose..." label="key" :reduce="(type) => type.value" required id="requisition_type">
              </v-select>
              <label for="requisition_type">Sample Category</label>
            </div>
          </div>
          <div class="col-lg-5 text-right">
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
              <div class="table-responsive" style="height: calc(100vh - 270px);">
                <table class="table table-bordered mb-0 nowrap">
                  <thead>
                    <tr class="text-center fw-bold">
                      <th></th>
                      <th>Sl</th>
                      <th>Order Code</th>
                      <th>Buyer</th>
                      <th>Style</th>
                      <th>Description</th>
                      <th>SMV</th>
                      <th>Materials</th>
                      <th v-if="inputField.buyer_id == 68">Good/Better</th>
                      <th>Color</th>
                      <th>Size Qty</th>
                      <th>FA Code</th>
                      <th nowrap>Mill / Supplier</th>
                      <th>Article</th>
                      <th>Fabric Content</th>
                      <th>Sample Type</th>
                      <th>Season</th>
                      <th>Item</th>
                      <th v-if="inputField.buyer_id == 68">Gender</th>
                      
                      <!-- <th>Qty</th> -->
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
                        {{ dt.stl_description }}
                      </td>
                      <td>
                        {{ dt.smv }}
                      </td>
                      <td>
                        <a @click="itemBomModal(dt, i)" class="btn btn-sm btn-outline-primary" :class="dt.bom_status?'text-success':'text-yellow'"><i class="fa fa-file-text-o f-25"></i></a>
                      </td>
                      <td v-if="inputField.buyer_id == 68">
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
                      <td width="100">
                        <a class="text-primary" @click="onClickSizeQty(dt, i)">{{ dt.qty }}</a>
                      </td>
                      <td>
                        <input
                          type="text"
                          class="form-control"
                          v-model="dt.fa_code"
                          style="width: 100px"
                        />
                      </td>
                      <td nowrap>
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
                        <v-select
                          v-model="dt.article"
                          :options="dt.articles"
                          label="name"
                          :reduce="(ct) => ct.id"
                          placeholder="Select Article..."
                          @input="getFabricContent(dt)"
                          style="width: 100px"
                        ></v-select>
                      </td>
                      <td>
                        {{ dt.fabric_content }}
                        <!-- <v-select
                          v-model="dt.fabric_content"
                          :options="dt.fabric_contents"
                          label="composition"
                          :reduce="(e) => e.id"
                          placeholder="Select Fabric Content..."
                          style="width: 100px"
                        ></v-select> -->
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
                          v-model="dt.season"
                          :options="buyerSeasons"
                          label="name"
                          :reduce="(e) => e.id"
                          placeholder="Select Season..."
                          style="width: 100px"
                        ></v-select>
                      </td>
                      <td>{{ dt.item }}</td>
                      <td v-if="inputField.buyer_id == 68">{{ dt.gender }}</td>
                      <!-- <td>
                        <v-select
                          v-model="dt.size"
                          :options="sizes"
                          label="name"
                          :reduce="(e) => e.id"
                          placeholder="Select Size..."
                          style="width: 100px"
                        ></v-select>
                      </td> -->
                      <!-- <td width="100">
                        <input
                          type="text"
                          class="form-control"
                          v-model="dt.qty"
                          style="width: 100px"
                        />
                      </td> -->
                      <td>
                        <input
                          type="date"
                          class="form-control"
                          v-model="dt.required_date"
                          style="width: 100px"
                        />
                      </td>
                      <td style="min-width: 200px;">
                        <!-- <input
                          type="text"
                          class="form-control"
                          v-model="dt.wash"
                          style="width: 100px"
                        /> -->
                        <v-select
                          v-model="dt.wash"
                          :options="dt.wash_info"
                          label="wash_name"
                          multiple
                          :taggable="true"
                          @tag="addWashTag(dt, $event)"
                          placeholder="Add a new tag"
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
                          <i v-else class="fa fa-save"></i>
                          <span v-html="saveBtnHtml"></span>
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
                    <th>Order Code</th>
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
              <div style="height: calc(100vh - 170px); overflow-y: scroll">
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
                      <th>Order Code</th>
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
    <!-- po size breakdown -->
    <div class="modal fade apps-modal apps-data-modal" id="sizeQtyModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="height:auto;left:5%;width: 50%; border-radius: 10px;min-height: 400px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                <div class="content-area p-4">
                    <h4 class="font-weight-bold text-center"> Size Qty Breakdown - {{ size_modal.data.order_code }}</h4>
                    <hr>
                    <div class="item_section row">
                        <div class='col quick-bom-table table-custom-scrollbar' id="po-list-section">
                            <table class="table table-bordered table-hover table-fixed modal-table" id="itemList">
                                <tbody>
                                    <tr v-for="(size,k) in size_modal.data.sizes">
                                        <th style="" class="modal-th">
                                            <v-select v-if="size.id == null" v-model="size.name" :options="sizes" label="name" :reduce="(size) =>size.name" :id="'sizes'+k" placeholder="Search size ..." :disabled="size.id==null?false:true"></v-select>
                                            <input v-else type="text" v-model="size.name" class="form-control size-qty action-input text-left" readonly>
                                        </th>
                                        <td style="padding: 3px;" :class="size.size_qty>0?'highlight':''">
                                            <input type="text" v-model="size.size_qty" step="any" min="0" class="form-control size-qty action-input" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" onClick="this.select()" @input="onChangeSizeQty(size_modal.data)">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div> 
                    <hr>
                    <div class="row">
                        <div class="col">
                            <a class="add-new-item btn btn-sm btn-outline-success" @click="addMoreSize"><i class="las la-folder-plus"></i>  New Size</a>
                        </div>
                        <div class="col">
                            <div class="info-box1 has-float-text">
                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Qty"  class="number">{{ size_modal.data.qty }}</a>
                                <p>Total Qty</p>
                            </div>
                        </div>
                        <div class="col pl-0">
                            <div class="submit-invoice invoice-save-btn pull-right">
                                <button type="button" class="btn btn-outline-success" @click="okSizeModal"> <i class="fa fa-check"></i> OK &nbsp; </button> 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bom modal -->
    <div class="modal fade apps-modal" id="bomModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true"  data-backdrop="static" data-keyboard="false" >
      <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content" style="height:auto;width: 75%;left: 5%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 400px;">
              <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button> -->
              <div class="content-area p-4">
                  <h4 class="font-weight-bold text-center"> {{ bom_modal.data.order_code }} - BOM</h4>
                  <hr>
                  <div class="item_section quick-bom-table">
                    <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                      <thead>
                        <tr class="text-center active">
                          <th rowspan="2" width="15" class="vertical-align">&nbsp; &nbsp;</th>
                          <th rowspan="2" width="50" class="vertical-align">Item </th>
                          <th rowspan="2" width="150" class="vertical-align">Description </th>
                          <th rowspan="2" width="120" class="vertical-align">In House Status</th>
                          <th rowspan="2" width="80" class="vertical-align">Hand Over Date</th>
                        </tr>
                      </thead>
                      <tbody class="xyz-body">
                        <tr v-for="(item, k) in bom_modal.data.bom_info" :key="k" class="text-center active">
                          <td>
                            <input type="checkbox" v-model="item.status" class="check-box-size" @input="onChangeCheck(bom_modal.data)">
                          </td>
                          <td>
                            {{ item.item_name }}
                          </td>
                          <td>
                            {{ item.item_description }}
                          </td>
                          <td>
                            <v-select v-if="item.status" v-model="item.in_house_status" :options="in_house_data" label="value" :reduce="inhouse=>inhouse.key" placeholder="Choose..." >
                            </v-select>
                          </td>
                          <td><input v-if="item.status" type="date" class="form-control" v-model="item.hand_over_date"></td>
                        </tr>
                      </tbody>
                    </table>
                </div>
                <div class="row">
                  <div class="col-sm-8"></div>
                    
                  <div class="col-sm-4">
                    <div class="submit-invoice invoice-save-btn pull-right">
                        <button type="button" class="btn btn-outline-success" @click="closeModal(bom_modal.data)"> <i class="fa fa-check"></i> OK &nbsp; </button> 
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
export default {
  name: "SampleRequisitionCreate",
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
      sizes: [],
      sample_types: [],
      orderList: [],
      inputField: {
        selected_orders: [],
        new_orders: [],
        requisition_type: 'Development Sample',
      },
      size_modal:{
        key: null,
        data: [],
        qty: 0
      },
      bom_modal:{
        key: null,
        data: [],
      },
      checkAll: false,
      dataUrl: "requisition",
      errorMsg: "",
      radioType: false,
      radioSelectedOrderId: null,
      rowIndex: 0,
      requistionType: [
        { key: "Development Sample", value: "Development Sample" },
        { key: "Bulk Sample", value: "Bulk Sample" },
      ],
      in_house_data: [
        { key: "yes", value: "Yes" },
        { key: "no", value: "No" },
      ],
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
      const articleCon = Object.values(dt.fabric_contents);

      if (articleCon[0]?.id) {
        dt.fabric_content = articleCon[0].name;
      }else{
        dt.fabric_content = null;
      }
    },
    getSupplierInfo(dt) {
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
      console.log(this.inputField.new_orders.length);
      this.createNewOrderBtnLoader = true;
      await axios
        .get(`/merch/sample/requisition/get-order-code`, {
          params: {
            b_id: this.inputField.buyer_id,
          },
        })
        .then((rsp) => {
          console.log(rsp);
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
      axios.get(`${this.dataUrl}/get-buyer-styles/` + buyer_id).then((rsp) => {
        this.buyerStyles = rsp.data;
      });
    },

    onClickBuyer() {
      if(parseInt(this.inputField.buyer_id) > 0) {
        axios.get(`${this.dataUrl}/get-buyer-wise-size/` + this.inputField.buyer_id).then((rsp) => {
          this.sizes = rsp.data;
        });
      }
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
        let flag = 0;
        if(val == 0) {
          $.each(this.inputField.selected_orders, function(index, val) {
            if(parseInt(val.qty) == 0) {
              flag = 1;
              $.notify(val.order_code+' order qty can not be 0', 'error');
              return;
            }
          });
        }
        this.btnLoader = true;
        if(flag == 0) {
          this.inputField.with_new_order = val;
          await axios.post(`${this.dataUrl}/save`, this.inputField).then((rsp) => {
            // console.log(rsp);
            if (rsp.status === false) {
              this.errorMsg = rsp.message;
            } else {
              this.btnLoader = false;
              this.inputField = {
                selected_orders: [],
                new_orders: [],
              };
              window.location = "/merch/sample/sample_requisition_list";
            }
          });
        }
        
      } catch (e) {
        console.log(e);
        this.btnLoader = false;
        this.errorMsg = e.message;
      }
    },
    orderSelectionDone() {
      if (this.radioType) {
        let selectedRadio = this.orderList.filter((order) => order.selected);
        // console.log(selectedRadio);
        this.inputField.new_orders[this.rowIndex]["order_code"] =
          selectedRadio[0]["order_code"];
        this.inputField.new_orders[this.rowIndex]["style"] =
          selectedRadio[0]["mr_style_stl_id"];
        this.inputField.new_orders[this.rowIndex]["ex_order_id"] =
          selectedRadio[0]["order_id"];
        this.modalView = false;
      } else {
        $('.app-loader').show();
        let selected_orders_1 = this.orderList.filter((order) => order.selected);
        let orderId = [...new Set(selected_orders_1.map(o => o.order_id))];
        let stlId = [...new Set(selected_orders_1.map(o => o.mr_style_stl_id))];
        let order_style = selected_orders_1.map(o => ({
          order_id: o.order_id,
          style_id: o.mr_style_stl_id
        }));
        if(orderId.length > 0) {
          axios
          .get(`/merch/sample/requisition/get-order-wise-other-data`, {
            params: {
              order_ids: orderId,
              stl_ids: stlId,
              order_style: order_style
            },
          })
          .then((response) => {
            // console.log(response.data)
            if(response.data.type == 'success') {
              this.inputField.selected_orders = selected_orders_1.map(order => {
                const idKey = String(order.order_id);
                const details = response?.data?.values?.[idKey] ?? null;

                // safe parse for style_colors_json
                let styleColors;
                try {
                  styleColors = order.style_colors_json ? JSON.parse(order.style_colors_json) : this.colors;
                } catch (e) {
                  styleColors = this.colors;
                }

                const merged = {
                  ...order,
                  new_stl: false,
                  new_style_no: '',
                  new_sample: false,
                  new_sample_name: '',
                  sample_type_id: '',
                  fabric_content: '',
                  good_better: '',
                  fa_code: '',
                  required_date: '',
                  qty: 0,
                  style: order.mr_style_stl_id,
                  season: order.se_id,
                  style_colors_json: styleColors,

                  // order-wise merged fields (defaults if missing)
                  sizes: details?.sizes ?? [],
                  wash_info: details?.wash_info ?? [],
                  wash: details?.wash_info ?? [],
                  bom_info: details?.bom_info ?? [],
                  bom_status: false,
                  sup_info: details?.sup_info ?? {},
                  supplier: details?.sup_info?.sup_id ?? null,
                  article: details?.sup_info?.art_id ?? null,

                  // keep the original order_id as provided
                  order_id: order.order_id,

                  // articles available for this supplier (or empty array)
                  articles: details?.sup_info?.sup_id
                    ? (this.articles.filter(a => Number(a.supplier_id) === Number(details.sup_info.sup_id)) || [])
                    : []
                };

                // Find fabric_contents by article id (if any)
                merged.fabric_contents = Array.isArray(this.articles)
                  ? this.articles.filter(a => Number(a.id) === Number(merged.article))
                  : [];

                // take first matching fabric id or null
                const firstArticle = merged.fabric_contents[0];
                merged.fabric_content = firstArticle?.name ?? null;
                if (merged.style_colors_json?.length === 1) {
                  merged.color = merged.style_colors_json[0].id;
                }
                return merged;
              });

              this.modalView = false;
            }else{
              $.notify(response.data.message, response.data.type)
            }
            $('.app-loader').hide();
            /*this.inputField.selected_orders = selected_orders_1.map((item) => ({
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
              qty: 0,
              style: item.mr_style_stl_id,
              season: item.se_id,
              style_colors_json: item.style_colors_json
                ? JSON.parse(item.style_colors_json)
                : this.colors,
            }));

            console.log(this.inputField.selected_orders);*/
          })
          .catch((error) => {
            console.log(error);
          });
        }
        

        // this.getBuyerStyles(this.inputField.buyer_id);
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
            console.log(rsp);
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
    onClickSizeQty(row, key) {
      this.size_modal.key = key;
      /*this.size_modal.order_id = row.order_id;
      this.size_modal.order_code = row.order_code;
      this.size_modal.qty = row.qty;*/
      this.size_modal.data = row;
      $('#sizeQtyModal').modal('show');
    },
    okSizeModal(){
      $('#sizeQtyModal').modal('hide');
    },
    onChangeSizeQty(size_modal) {
      let total = 0;

      size_modal.sizes.forEach(val => {
        let sizeQty = Number(val.size_qty) || 0;
        if (sizeQty > 0) {
          
          total += sizeQty;
        }
      });

      size_modal.qty = total;
    },
    addMoreSize(){
      this.size_modal.data.sizes.push({stl_id:null, id: null, name: null, size_qty:0});
    },
    addWashTag(dt, newTag) {
      const newItem = {
        id: null,
        stl_id: null,
        wash_name: newTag
      };

      dt.wash_info.push(newItem);
      dt.wash = newItem; // auto-select newly created tag
    },
    itemBomModal(row, key){
      this.bom_modal.data = row
      this.bom_modal.key = key
      $("#bomModal").modal('show')
    },
    closeModal(bom){
      var flag = 0;
      var bomStatus = 0;
      $.each(bom.bom_info, function(index, val) {
        if(val.status){
          bomStatus = 1;
          if(val.in_house_status == null || val.in_house_status == '') {
            flag = 1;
            $.notify('Check Item In House status fields are required!', 'error');
            return;
          }
        }
      });
      if(bomStatus == 1) {
        bom.bom_status = true;
      }else{
        bom.bom_status = false;
      }
      if(flag == 0) {
        $("#bomModal").modal('hide')
      }
    },
    onChangeCheck(data) {
      data.bom_status = true;
    }
  },
};
</script>

<style scoped>
  .check-box-size{
    height: 25px;
    width: 20px;
  }

</style>