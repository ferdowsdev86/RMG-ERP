<template>
  <div>
    <!-- <div class="card">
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
    </div> -->
    <div class="panel">
      <div class="panel-body">
        <div class="extra-search-section">
          <div class="input-group mb-3">
            <input type="text" v-model="input.req_no" class="form-control" placeholder="Search Sample invoice" aria-label="Search Sample no" aria-describedby="basic-addon2">
            <div class="input-group-append">
              <a class="btn btn-sm btn-outline-primary pt-2" @click="viewData(input)"><i class="fa fa-file-text-o"></i> View</a>
            </div>
          </div>
        </div>
          
        <DataTable
            :dataUrl="dataUrl"
            :columns="columns"
            ref="inside"
            :exports="exports"
        />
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
                  <label for="delivery_qty"> Qty</label>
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
                  <label for="delivery_date"> Date</label>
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
                        <a @click="printRequisition()" class="btn btn-sm btn-primary"> <i class="fa fa-print"></i> Print</a>
                        &nbsp; &nbsp;
                        <a @click="excelDownload()" class="btn btn-sm btn-success"> <i class="fa fa-file-excel-o"></i> Excel</a>
                    </h3>
                    <i class="fa fa-times-circle text-danger fa-2x" @click="viewModal = false"></i>
                </div>
                <div class="modal-body modal-scroll-height w-100">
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
                      <div id="printArea">
                        <div v-if="viewModalData.b_id != 68" class="w-100" >
                          <div v-for="item in viewModalData.data">
                            <div class="row">
                              <div class="col-2">
                                <img :src="item.unit_logo" :alt="item.unit_name" style="height:50px;">
                              </div>
                              <div class="col-8">
                                <h2 class="text-center fwb">{{ item.unit_name }}</h2>
                              </div>
                              <div class="col-2"></div>
                            </div>
                            <table class="table table-bordered" border=1>
                              <tr>
                                <td><h4 class="text-center">SAMPLE REQUISITION - {{ item.req_no }}</h4></td>
                              </tr>
                            </table>
                            <div class="top-content">
                              <div class="row">
                                <div class="col-8">
                                  <table class="table table-bordered table-info-head">
                                      <tr>
                                          <th>ATTN</th>
                                          <td></td>
                                          <th>Requisition Date#</th>
                                          <td>{{ item.requisition_date }}</td>
                                      </tr>
                                      <tr>
                                          <th>FROM</th>
                                          <td>{{ item.prepared_by }}</td>
                                          <th>GMT Delivery Date#</th>
                                          <td>{{ item.required_date }}</td>
                                      </tr>
                                      <tr>
                                          <th>Buyer Name</th>
                                          <td>{{ item.buyer }}, {{ item.br_name }}</td>
                                          <th>SMV</th>
                                          <td>{{ item.stl_smv }}</td>
                                      </tr>
                                      
                                      <tr>
                                          <th>Style No</th>
                                          <td>{{ item.stl_no }}</td>
                                          <th>Season</th>
                                          <td>{{ item.se_name }}</td>
                                      </tr>
                                      
                                      <tr>
                                          <th>Category</th>
                                          <td>{{ item.requisition_type }}</td>
                                          <th>Type OF Sample</th>
                                          <td>{{ item.sample_name }}</td>
                                      </tr>
                                      <tr>
                                          <th>Order No</th>
                                          <td>{{ item.order_code }}</td>
                                          <th>Qty</th>
                                          <td>{{ item.quantity }}</td>
                                      </tr>
                                      <tr>
                                          <th>Gender</th>
                                          <td>{{ item.gender }}</td>
                                          <th>Delivery Qty</th>
                                          <td>{{ item.delivery_qty }}</td>
                                      </tr>
                                  </table>
                                </div>
                                <div class="col-4 pl-0">
                                  <table class="table table-bordered">
                                      <thead>
                                        <tr class="table-success">
                                          <th class="text-center">Size No</th>
                                          <th class="text-center">Quantity</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <tr v-if="Array.isArray(item.size_qty)" v-for="size in item.size_qty">
                                          <td class="text-center">{{ size.name }}</td>
                                          <td class="text-center">{{ size.size_qty }}</td>
                                        </tr>
                                        <tr v-else>
                                          <td colspan="2" class="text-center">No record found!</td>
                                        </tr>
                                      </tbody>
                                  </table>
                                </div>
                              </div>
                            </div>
                            <br>
                            <h4 class="text-center fwb">Fabric Details</h4>
                            <div class="table-responsive">
                              <table class="table table-hover table-bordered">
                                <thead>
                                  <tr class="table-active">
                                    <th>Item</th>
                                    <th width="20%">Fabric Mill</th>
                                    <th>Article</th>
                                    <th>Content</th>
                                    <th>Color</th>
                                    <th>Wash</th>
                                    <th>FA Code</th>
                                    <template v-if="item.b_id == 68">
                                      <th>Good/Better</th>
                                      <!-- <th>Gender</th> -->
                                    </template>
                                    <th>Remark</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <tr>
                                    <td>{{ item.item }}</td>
                                    <td>{{ item.sup_name }}</td>
                                    <td>{{ item.art_name }}</td>
                                    <td>{{ item.composition }}</td>
                                    <td>{{ item.color_name }}</td>
                                    <td>
                                      <span class="nowrap" v-if="Array.isArray(item.wash_names)" v-for="wash in item.wash_names">
                                        {{ wash.wash_name ? wash.wash_name : wash }},
                                      </span>
                                    </td>
                                    <td>{{ item.fa_code }}</td>
                                    <template v-if="item.b_id == 68">
                                      <td>{{ item.good_better }}</td>
                                      <!-- <td>{{ item.gender }}</td> -->
                                    </template>
                                    <td>{{ item.remark }}</td>
                                  </tr>
                                </tbody>
                              </table>
                            </div>
                            <br>
                            <h4 class="text-center fwb">BOM Details</h4>
                            
                            <div class="row">
                              <div class="col table-responsive">
                                <table class="table table-bordered w-100 table-head table-hover">
                                  <thead>
                                    <tr class="table-info">
                                      <th width="10%">SL</th>
                                      <th width="15%">Item</th>
                                      <th width="25%">Description</th>
                                      <th width="10%" nowrap="">In House Status</th>
                                      <th width="10%" nowrap="">Hand Over Date</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr v-if="item.bom_info.length > 0" v-for="(bom, k) in item.bom_info">
                                      <td>{{ k+1 }}</td>
                                      <td>{{ bom.item_name }}</td>
                                      <td>{{ bom.item_descrption }}</td>
                                      <td class="capitalize">{{ bom.in_house_status }}</td>
                                      <td>{{ bom.hand_over_date }}</td>
                                    </tr>
                                    <tr v-else>
                                      <td class="text-center">No record found!</td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                            <!-- footer -->
                            <div class="row text-center mt-4">
                                <div class="col-4">
                                    <strong>{{ item.prepared_by }}</strong><br>
                                    PREPARED BY
                                </div>
                                <div class="col-4">
                                  <strong>&nbsp;</strong><br>
                                    CHECKED BY
                                </div>
                                <div class="col-4">
                                  <strong>&nbsp;</strong><br>
                                    RECEIVED BY
                                </div>
                            </div>
                          </div>
                        </div>
                        <div v-else class="w-100">
                          <div class="row">
                            <div class="col-2">
                              <img :src="viewModalData.unit_logo" :alt="viewModalData.unit_name" style="height:50px;">
                            </div>
                            <div class="col-8">
                              <h2 class="text-center fwb">{{ viewModalData.unit_name }}</h2>
                            </div>
                            <div class="col-2">
                              <b>Buyer: Levi's</b>
                              <br>
                              <b>Quantity: {{ viewModalData.total_qty }}</b>
                            </div>
                          </div>
                          <!-- content -->
                          <div>
                            <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                              <thead>
                                <tr class="table-active">
                                  <th>Style</th>
                                  <th>Sample Type</th>
                                  <th>Brand</th>
                                  <th>SMV</th>
                                  <th>Order</th>
                                  <th>BOM</th>
                                  <th nowrap>Good/ Better</th>
                                  <th>COLOR</th>
                                  <th>MILL</th>
                                  <th nowrap>FA Code</th>
                                  <th>Article</th>
                                  <th nowrap>FABRIC CONTENT</th>
                                  <th>SIZE</th>
                                  <th>QTYS</th>
                                  <th>Wash</th>
                                  <th>Remark</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr v-for="item in viewModalData.data">
                                  <td>{{ item.stl_no }}</td>
                                  <td>{{ item.sample_name }}</td>
                                  <td>{{ item.br_name }}</td>
                                  <td>{{ item.stl_smv }}</td>
                                  <td>{{ item.order_code }}</td>
                                  <td>
                                    <a @click="onClickBomReport(item)" class="btn btn-sm btn-outline-primary"><i class="fa fa-file-text-o f-25"></i></a>
                                  </td>
                                  <td>{{ item.good_better }}</td>
                                  <td nowrap>{{ item.color_name }}</td>
                                  <td nowrap>{{ item.sup_name }}</td>
                                  <td nowrap>{{ item.fa_code }}</td>
                                  <td nowrap>{{ item.art_name }}</td>
                                  <td nowrap>{{ item.composition }}</td>
                                  <td nowrap>{{ item.size }}</td>
                                  <td nowrap>{{ item.qty }}</td>
                                  <td>
                                    <span class="nowrap" v-if="Array.isArray(item.wash_names)" v-for="wash in item.wash_names">
                                      {{ wash.wash_name ? wash.wash_name : wash }},
                                    </span>
                                  </td>
                                  
                                  <td nowrap="">{{ item.remark }}</td>
                                </tr>
                              </tbody>
                            </table>
                          </div>
                          </div>
                          <!-- footer -->
                          <div class="row text-center mt-4">
                              <div class="col-4">
                                  <strong>{{ viewModalData.prepared_by }}</strong><br>
                                  PREPARED BY
                              </div>
                              <div class="col-4">
                                <strong>&nbsp;</strong><br>
                                  CHECKED BY
                              </div>
                              <div class="col-4">
                                <strong>&nbsp;</strong><br>
                                  RECEIVED BY
                              </div>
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
                            <div class="col-lg-12 text-center" v-if="stagesArray.length">
                              
                                <h3  class="font-weight-bold text-center">{{ req_no }} - TNA</h3>
                               
                                <table class="table table-bordered table-sm w-100">
                                  <thead>
                                    <tr class="text-center">
                                      <!-- <th>SL</th> -->
                                      <th>Stage</th>
                                      <th>Status</th>
                                      <th>Date</th>
                                      <th>Action By</th>
                                      <th>Details</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <template  v-for="(stage, idx) in stagesArray">
                                    <tr :key="stage.key"  class="text-center" v-if="['Material Collection','Goods Collection','Pattern Collection', 'Sewing','Buyer Submission'].includes(stage.name)">
                                      <!-- <td class="font-weight-bold text-center">{{ idx+1 }}</td> -->
                                      <td class="font-weight-bold text-center">{{ stage.name === 'Goods Collection' ? 'Material Collection' : stage.name }}</td>
                                      <td class="font-weight-bold text-center"><div class="badge" :class="stage.date ? 'badge-success' : 'badge-danger'">{{ statusShort(stage) }}</div></td>
                                      <td class="font-weight-bold text-center">{{ stage.date || '-' }}</td>
                                      <td class="font-weight-bold text-center">{{ stage.created_by || '-' }}</td>
                                      <td class="font-weight-bold text-center">
                                        <template v-if="stage.value !== null && stage.value !== undefined" class="row">
                                          {{stage.name === 'Invoice' ? 'Invoice No.' :'Quantity'}}:{{ stage.value }}
                                        </template>
                                      </td>
                                    </tr>
                                    </template>
                                  </tbody>
                                </table>
                          </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
    <!-- bom modal -->
    <div class="modal fade apps-modal" id="bomListModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true"  data-backdrop="static" data-keyboard="false" >
      <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content" style="height:auto;width: 55%;left: 5%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 400px;">
              <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button> -->
              <div class="content-area p-4">
                  <h4 class="font-weight-bold text-center"> {{ bom_modal.data.order_code }} - BOM</h4>
                  <hr>
                  <div class="item_section quick-bom-table">
                    <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                      <thead>
                        <tr class="text-center active">
                          <th rowspan="2" width="50" class="vertical-align">SL </th>
                          <th rowspan="2" width="50" class="vertical-align">Item </th>
                          <th rowspan="2" width="150" class="vertical-align">Description </th>
                          <th rowspan="2" width="120" class="vertical-align" nowrap>In House Status</th>
                          <th rowspan="2" width="80" class="vertical-align" nowrap>Hand Over Date</th>
                        </tr>
                      </thead>
                      <tbody class="xyz-body">
                        <tr v-for="(item, k) in bom_modal.data.bom_info" :key="k" class="text-center active">
                          <td>{{ k+1 }}</td>
                          <td nowrap>
                            {{ item.item_name }}
                          </td>
                          <td nowrap>
                            {{ item.item_description }}
                          </td>
                          <td class="capitalize">
                            {{ item.in_house_status }}
                          </td>
                          <td nowrap>
                            {{ item.hand_over_date }}
                          </td>
                        </tr>
                      </tbody>
                    </table>
                </div>
                <div class="row">
                  <div class="col-sm-8">
                    
                  </div>
                    
                  <div class="col-sm-4">
                    <div class="submit-invoice invoice-save-btn pull-right">
                        <button type="button" class="btn btn-outline-success" @click="closeModal()"> <i class="fa fa-check"></i> OK &nbsp; </button> 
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
import * as XLSX from "xlsx-js-style";
import DataTable from '../../DataTable.vue';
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
      input: {
        req_no: null,
      },
      stages: [
        // "Goods Collection",
        "Pattern Collection",
        "Sewing",
        // "Send To Wash",
        // "Receive From Wash",
        // "Finishing",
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
      bom_modal:{
        key: null,
        data: [],
      },
      updateField: {
        stage: "",
        delivery_qty: 0,
        delivery_date: "",
        delivery_status: "",
        req_id: "",
      },
      checkAll: false,
      // dataUrl: "requisition",
      errorMsg: "",
      radioType: false,
      radioSelectedOrderId: null,
      rowIndex: 0,
      req_no: "",
      filter: {
        unit_id: "",
        buyer_id: "",
      },
      dataUrl: "/merch/sample/sample_requisition_listcollect",
      columns: [
        {
            title: "SL",
            type: "sl",
            key: "sl",
            isVisible: true,
            orderable: true,
            textAlign: 'center'
        },
        {
            title: "Sample No",
            type: "text",
            key: "req_no",
            isVisible: true,
            isFilter: true,
            orderable: true,
            textAlign: 'center',
            width: '120px',
        },
        {
            title: "Sample Category",
            type: "text",
            key: "requisition_type",
            isVisible: true,
            isFilter: true,
            orderable: true,
            textAlign: 'center',
            width: '120px',
        },
        {
            title: "Sample Type",
            type: "text",
            key: "sample_name",
            isVisible: true,
            isFilter: true,
            orderable: true,
            textAlign: 'center',
            width: '120px',
        },
        {
            title: "Order No",
            type: "text",
            key: "order_code",
            isVisible: true,
            isFilter: true,
            orderable: true,
            textAlign: 'center',
            // render: this.renderOrderNo,
            stickyLeft: true,
        },
        {
            title: "Unit",
            type: "select",
            options: [],
            key: "hr_unit_id",
            isVisible: true,
            isFilter: true,
            orderable: true,
            textAlign: 'center',
            width: '80px',
            render: row => this.attributes.units[row.hr_unit_id]
        },
        {
            title: "Buyer",
            type: "select",
            options: [],
            key: "buyer",
            isVisible: true,
            isFilter: true,
            orderable: true,
            textAlign: 'center',
            width: '80px',
            render: row => this.attributes.buyers[row.buyer]
        },
        {
            title: "Style",
            type: "text",
            key: "stl_no",
            isVisible: true,
            isFilter: true,
            orderable: true,
            textAlign: 'center',
        },
        {
            title: "Color",
            type: "text",
            key: "color",
            isVisible: true,
            isFilter: false,
            orderable: true,
            textAlign: 'center',
        },
        {
            title: "Req. Qty",
            type: "text",
            key: "quantity",
            isVisible: true,
            isFilter: true,
            orderable: true,
            textAlign: 'center',
            width: '60px',
        },
        {
            title: "Req. Date",
            type: "text",
            key: "requisition_date",
            isVisible: true,
            isFilter: true,
            orderable: true,
            textAlign: 'center',
            width: '90px',
        },
        {
            title: "Delivery Qty",
            type: "text",
            key: "delivery_qty",
            isVisible: true,
            isFilter: false,
            orderable: true,
            textAlign: 'center',
            width: '90px',
        },
        {
            title: "Delivery Date",
            type: "text",
            key: "sample_delevary_date",
            isVisible: true,
            isFilter: true,
            orderable: true,
            textAlign: 'center',
            width: '90px',
        },
        {
            title: "Status",
            type: "custom-html",
            key: "tracking_status",
            isVisible: true,
            isFilter: false,
            orderable: false,
            textAlign: 'center',
            render: this.renderSampleStatus
        },
        {
            title: "Action",
            type: "action",
            key: "actions",
            isVisible: true,
            orderable: false,
            componentName: "action-button",
            textAlign: 'center',
            actions: [
              {
                  label: "Good Requisition",
                  icon: "fa fa-reply",
                  url: row => `production/raw-material/foc-requisitions/create?rq=${row.req_id}`,
                  target: "_blank",
                  disabled: row => {
                    return false;
                  }
              },
              {
                  label: "Status Update",
                  icon: "fa fa-upload",
                  action: this.statusUpdate,
                  disabled: row => {
                      if (row.tracking_status == 1) {
                          return true;
                      } else {
                          return false;
                      }
                  }
              },
              {
                  label: "View",
                  icon: "fa fa-eye",
                  action: this.viewData,
                  disabled: row => {
                    return false;
                  }
              },
              {
                  label: "TNA",
                  icon: "fa fa-sitemap",
                  action: this.tnaData,
                  disabled: row => {
                    return false;
                  }
              },
              
            ],
        },
      ],
      exports: {
        csv: "",
        excel: true,
        pdf: "",
        print: true,
      },
    };
  },
  components: {
    DataTable,
  },
  created() {
    this.units = this.attributes.units;
    this.buyers = this.attributes.buyers;
    this.loadHeaderItem()
    // this.getListData();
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
    loadHeaderItem(){
      const unitOptions = Object.keys(this.attributes.units).map(key => ({ value: key, label: this.attributes.units[key] }));
      const unitColumn = this.columns.find(column => column.key === 'hr_unit_id');
      if (unitColumn) {
          unitColumn.options = unitOptions;
      }
      const buyerOptions = Object.keys(this.attributes.buyers).map(key => ({ value: key, label: this.attributes.buyers[key] }));
      const buyerColumn = this.columns.find(column => column.key === 'buyer');
      if (buyerColumn) {
          buyerColumn.options = buyerOptions;
      }
    },
    renderSampleStatus(row) {
      if (parseInt(row.tracking_status) == 1) {
        return `<span class="badge badge-success">Completed</span>`;
      }  else if (parseInt(row.tracking_status) == 2) {
        return `<span class="badge badge-danger">Not Completed</span>`;
      } else {
        return `<span class="badge badge-warning">Pending</span>`;
      }
    },
    viewData(row) {
      if(row.req_no == null || row.req_no == '') {
        return ;
      }
      this.viewModal = this.viewModalLoader = true;
      this.viewModalData = [];
      this.req_no = "#" + row.req_no;
      axios.get(`/merch/sample/get-requisition-details/` + row.req_no).then((rsp) => {
        // console.log(rsp);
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
        // console.log(rsp);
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
      // console.log(this.updateField);
      axios
        .post(`/merch/sample/requisition/update-status`, this.updateField)
        .then((rsp) => {
          // console.log(rsp);
          // this.getListData();
          this.modalView = false;
          this.btnLoader = false;
          this.$refs.inside.refreshTable();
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
          // console.log(rsp);
          this.rspData = rsp.data.data;
          this.orderListLoading = false;
        });
    },
    printRequisition() {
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
    
    excelDownload() {
      const table = document.getElementById("printArea");
      const worksheet = XLSX.utils.table_to_sheet(table);
      const workbook = XLSX.utils.book_new();

      const range = XLSX.utils.decode_range(worksheet["!ref"]);

      for (let R = range.s.r; R <= range.e.r; ++R) {
        for (let C = range.s.c; C <= range.e.c; ++C) {
          const cellRef = XLSX.utils.encode_cell({ r: R, c: C });
          const cell = worksheet[cellRef];
          if (!cell) continue;

          // ===== STYLE SETTINGS =====
          const baseBorder = {
            top: { style: "thin", color: { rgb: "000000" } },
            bottom: { style: "thin", color: { rgb: "000000" } },
            left: { style: "thin", color: { rgb: "000000" } },
            right: { style: "thin", color: { rgb: "000000" } },
          };

          // Summary header (first row)
          if (R === 0) {
            cell.s = {
              fill: { fgColor: { rgb: "C6EFCE" } }, // light green
              font: { bold: true, color: { rgb: "000000" } },
              alignment: { horizontal: "center", vertical: "center", wrapText: true },
              border: baseBorder,
            };
          }
          // Body rows
          else {
            cell.s = {
              border: baseBorder,
              alignment: { horizontal: "left", vertical: "center" },
            };
          }
        }
      }

      // Optional: Auto column width
      const colCount = range.e.c - range.s.c + 1;
      worksheet["!cols"] = Array.from({ length: colCount }, () => ({ wch: 15 }));

      XLSX.utils.book_append_sheet(workbook, worksheet, "Sheet1");
      XLSX.writeFile(workbook, "Sample-Requisition.xlsx");
    },
    onClickBomReport(item) {
      this.bom_modal.data = item;
      $("#bomListModal").modal('show')
      // console.log(this.bom_modal)
    },
    closeModal(bom){
      $("#bomListModal").modal('hide')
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
.table-info-head th {
    background-color: rgba(0, 0, 0, 0.075);
    padding-top: 2px;
    padding-bottom: 2px;
}
.modal-scroll-height{
    overflow: auto;
    padding: 15px;
    height: calc(100vh - 100px);
}
.extra-search-section {
    position: absolute;
    right: 35%;
    z-index: 1;
}
</style>
