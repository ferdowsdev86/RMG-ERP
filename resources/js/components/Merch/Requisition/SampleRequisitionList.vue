<template>
  <div>
    <div class="panel">
      <div class="panel-body">
        <div class="extra-search-section">
          <div class="input-group mb-3">
            <input type="text" v-model="input.req_no" class="form-control" placeholder="Search Sample invoice" aria-label="Search Sample no" aria-describedby="basic-addon2">
            <div class="input-group-append">
              <a class="btn btn-sm btn-outline-primary pt-2" @click="viewData(input, 'all')"><i class="fa fa-file-text-o"></i> View</a>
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
      <div class="modal-dialog" style="max-width: 700px;">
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
              <div class="col-6">
                <div class="form-group has-float-label">
                  <input
                    type="date"
                    class="form-control"
                    v-model="updateField.delivery_date"
                    @input="onChangeDateGetData(updateField)"
                  />
                  <label for="delivery_date"> Date</label>
                </div>
              </div>
              <!-- <div v-if="updateField.delivery_date != null" class="col-6">
                <div v-if="updateField.sample_start_date != null">
                  Sample Date: {{ updateField.sample_start_date }}
                </div>
                <div v-else class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
                  <input type="checkbox" class="custom-control-input bg-success me-1" id="sample-start"
                    v-model="updateField.sample_start" />
                  <label class="custom-control-label" for="sample-start">Sample Start</label>
                </div>
                <div v-if="updateField.sample_start_date == null" class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
                  <input type="checkbox" class="custom-control-input bg-success me-1" id="pcd-failed"
                    v-model="updateField.pcd_failed" />
                  <label class="custom-control-label" for="pcd-failed">PCD Failed</label>
                </div>

              </div> -->
            </div>
            <template v-if="updateField.delivery_date != null">
              <div class="item_section quick-bom-table">
                <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                  <thead>
                    <tr class="text-center active">
                      <th class="vertical-align">Stage </th>
                      <th class="vertical-align" nowrap>Prod Qty </th>
                      <th class="vertical-align" nowrap>Reject Qty </th>
                      <th class="vertical-align">Remarks </th>
                      <th class="vertical-align" nowrap>Total Prod Qty</th>
                      <th class="vertical-align" nowrap>Total Reject Qty</th>
                      <th class="vertical-align" nowrap>Status</th>
                    </tr>
                  </thead>
                  <tbody class="xyz-body">
                    <template v-for="(item, k) in updateField.stages">
                      <tr v-if="item.stage == 'PCD Failed'">
                        <td colspan="2">
                          <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline nowrap">
                            <input type="checkbox" class="custom-control-input bg-success me-1" id="pcd-failed"
                              v-model="updateField.pcd_failed" />
                            <label class="custom-control-label" for="pcd-failed">{{ item.stage }}</label>
                          </div>
                        </td>
                        <td colspan="4">
                          <input :disabled="!updateField.pcd_failed" type="text" v-model="item.remarks" class="form-control">
                        </td>
                      </tr>
                      <tr v-else class="text-center active">
                        <td>
                          {{ item.stage }}
                        </td>
                        <td>
                          <input type="number" v-model="item.qty" class="form-control">
                        </td>
                        <td>
                          <input type="number" v-model="item.reject_qty" class="form-control">
                        </td>
                        <td class="capitalize">
                          <input type="text" v-model="item.remarks" class="form-control">
                        </td>
                        <td nowrap>
                          {{ item.total_qty }}
                        </td>
                        <td nowrap>
                          {{ item.total_reject_qty }}
                        </td>
                        <td nowrap>
                          <template v-if="item.stage == 'Sewing Completed'">
                            <input type="checkbox" class="bg-success" v-model="item.exclude_status" style="width: 20px; height: 20px;" />
                          </template>
                          <template v-else></template>
                        </td>
                      </tr>
                    </template>
                  </tbody>
                </table>
              </div>
            </template>
            <template v-if="updateField.delivery_date != null">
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
            </template>

            <!-- <div class="row mb-2">
              <div class="col-lg-12">
                <div class="form-group has-float-label">
                  <v-select
                    v-model="updateField.stage"
                    :options="stages"
                    placeholder="Select Stage..."
                    @input="updateField.delivery_date = null"
                  ></v-select>
                  <label>Select Stage</label>
                </div>
              </div>
            </div>
            <div v-if="updateField.stage != null" class="row mb-2">
              <div class="col-lg-12">
                <div class="form-group has-float-label">
                  <input
                    type="date"
                    class="form-control"
                    v-model="updateField.delivery_date"
                    @input="onChangeDateQty(updateField)"
                  />
                  <label for="delivery_date"> Date</label>
                </div>
              </div>
            </div>
            <template v-if="updateField.stage != null && updateField.delivery_date != null">
              <div v-if="['Sewing Completed', 'Buyer Submission'].includes(updateField.stage)" class="row mb-2">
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
                      type="text"
                      class="form-control"
                      v-model="updateField.remarks"
                    />
                    <label for="remarks"> Remarks</label>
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
            </template>
            
            <div v-if="updateField.stage != null && updateField.delivery_status != null" class="row mb-2">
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
            </div> -->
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
                                <td>
                                  <h4 class="text-center">
                                    SAMPLE REQUISITION - {{ item.req_no }}
                                    <a target="_blank" :href="url+'/'+item.techpack" v-if="item.techpack" class="text-success d-block">
                                      <i class="fa fa-file-pdf-o"></i> Techpack File
                                    </a>
                                  </h4></td>
                              </tr>
                            </table>
                            <div class="top-content">
                              <div class="row">
                                <div class="col-8">
                                  <table class="table table-bordered table-info-head">
                                      <tr>
                                          <!-- <th>ATTN</th>
                                          <td></td> -->
                                          <th>FROM</th>
                                          <td>{{ item.prepared_by }}</td>
                                          <th>SRF Date#</th>
                                          <td>{{ item.requisition_date }}</td>
                                      </tr>
                                      <tr>
                                          <th>Buyer Name</th>
                                          <td>{{ item.buyer }}, {{ item.br_name }}</td>
                                          <th>PCD</th>
                                          <td>{{ item.pcd }}</td>
                                      </tr>
                                      <tr>
                                          <th>Style No</th>
                                          <td>{{ item.stl_no }}</td>
                                          <th>Submission Date#</th>
                                          <td>{{ item.required_date }}</td>
                                      </tr>
                                      <tr>
                                          <th>Season</th>
                                          <td>{{ item.se_name }}</td>
                                          <th>SMV</th>
                                          <td>{{ item.stl_smv }}</td>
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
                                      <td>{{ bom.item_description }}</td>
                                      <td class="capitalize">{{ bom.in_house_status }}</td>
                                      <td>{{ bom.hand_over_date != '0000-00-00'?bom.hand_over_date:null }}</td>
                                    </tr>
                                    <tr v-if="item.bom_info.length === 0">
                                      <td colspan="5" class="text-center">No record found!</td>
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
                                  <th nowrap>Sample Type</th>
                                  <th>Brand</th>
                                  <th>SMV</th>
                                  <th>Season</th>
                                  <th>Order</th>
                                  <th nowrap>Fabric Pulling Order</th>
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
                                  <th>Techpack</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr v-for="item in viewModalData.data">
                                  <td nowrap>{{ item.stl_no }}</td>
                                  <td>{{ item.sample_name }}</td>
                                  <td>{{ item.br_name }}</td>
                                  <td>{{ item.stl_smv }}</td>
                                  <td>{{ item.season_name }}</td>
                                  <td>{{ item.order_code }}</td>
                                  <td>{{ item.issue_order || null }}</td>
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
                                  <td nowrap="">
                                    <a target="_blank" :href="url+'/'+item.techpack" v-if="item.techpack" class="text-success d-block">
                                      <i class="fa fa-file-pdf-o"></i> Techpack File
                                    </a>
                                  </td>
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
                        <div class="col-2"></div>
                        <div class="col-8">
                          <div class="row">
                            <div class="col-lg-12 text-center" v-if="stagesArray.length">
                                
                              <h3  class="font-weight-bold text-center">{{ req_no }} - TNA</h3>
                              <h4 class="font-weight-bold text-center">Quantity - {{ tna_data?.quantity }}</h4>
                              <table class="table table-bordered table-sm w-100">
                                <thead class="bg-primary">
                                  <tr class="text-center">
                                    <!-- <th>SL</th> -->
                                    <th>Stage</th>
                                    <th>Last Updated</th>
                                    <th>Prod Qty</th>
                                    <th>Reject Qty</th>
                                    <th>Action By</th>
                                    <th>Details</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <template  v-for="(stage, idx) in stagesArray">
                                  <tr :key="stage.key"  class="text-center">
                                    <!-- <td class="font-weight-bold text-center">{{ idx+1 }}</td> -->
                                    <td class="font-weight-bold text-left">{{ stage.name === 'Goods Collection' ? 'Material Collection' : stage.name }}</td>
                                    <td class="font-weight-bold text-center">{{ stage.date || '-' }}</td>
                                    <td class="font-weight-bold text-center">
                                      <a class="text-primary" v-if="parseInt(stage.qty) > 0 && stage.name != 'Invoice'" @click="showHistory(stage)">{{ stage.qty || 0 }}</a>
                                      <span v-else>{{ stage.qty || 0 }}</span>
                                    </td>
                                    <td class="font-weight-bold text-center">
                                      <a class="text-primary" v-if="parseInt(stage.reject_qty) > 0 && stage.name != 'Invoice'" @click="showHistory(stage)">{{ stage.reject_qty || 0 }}</a>
                                      <span v-else>{{ stage.reject_qty || null }}</span>
                                    </td>
                                    <td class="font-weight-bold text-center">{{ stage.created_by ? stage.created_by : (stage?.created_by || '-') }}</td>
                                    <td class="font-weight-bold text-center">
                                      <template v-if="stage.value !== null && stage.value !== undefined" class="row">
                                        {{stage.name === 'Invoice' ? 'Invoice No.'+':'+stage.value : (stage.qty > 0 ? 'Quantity:'+stage.qty : '-')}}
                                      </template>
                                    </td>
                                  </tr>
                                  </template>
                                </tbody>
                              </table>
                            </div>
                            
                            <div class="timeline">
                              <div
                                v-for="(row,i) in tna_data.logs"
                                :key="i"
                                class="timeline-item"
                                :class="i % 2 === 0 ? 'left' : 'right'"
                              >

                                <div class="card-box">

                                  <div class="top">
                                    <h4>{{ row.name }}</h4>

                                    <span
                                      class="badge"
                                      :class="getStatusClass(row)"
                                    >
                                      {{ (row.created_at) }}
                                    </span>
                                  </div>
                                  <div class="row">
                                    <div v-if="row.remarks" class="col mt-1 br-1">
                                      <p v-if="row.name !== 'Sample Start' && row.remarks != null">
                                        <!-- <b>Remark:</b> {{ row.remarks || null }} -->
                                        <q class="remark text-red fwb"
                                          :class="i % 2 === 0 ? 'remark-left' : 'remark-right'"
                                        >
                                          {{ row.remarks }}
                                        </q>
                                      </p>
                                    </div>
                                    <div class="col">
                                      <p><b>Date:</b> {{ formatDate(row.date) }}</p>

                                      <p v-if="row.name !== 'Sample Start' && row.name !== 'PCD Failed'">
                                        <b>Production Qty:</b> {{ row.qty || 0 }}
                                      </p>
                                      <p v-if="row.name !== 'Sample Start' && row.name !== 'PCD Failed'">
                                        <b>Reject Qty:</b> {{ row.reject_qty || 0 }}
                                      </p>
                                      
                                      <p><b>By:</b> {{ row.created_by || '-' }}</p>

                                      <p v-if="row.value">
                                        <b>Invoice:</b> {{ row.value }}
                                      </p>
                                    </div>
                                  </div>

                                </div>

                              </div>
                            </div>

                          </div>
                        </div>
                        <div class="col-2"></div>
                      </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
    <!-- tna history -->
    <div
      v-if="logModalView"
      class="modal fade show d-block"
      tabindex="-1"
      aria-labelledby="right_modal_item"
      aria-modal="true"
    >
      <div class="modal-dialog" style="max-width: 550px;">
        <div class="modal-content">
          <div class="modal-header">
            <h3 class="font-weight-bold"><strong> {{ log_history.label }} Logs</strong></h3>
            <i
              class="fa fa-times-circle text-danger fa-2x"
              @click="logModalView = false"
            ></i>
          </div>
          <div class="modal-body">
            <table class="table table-bordered table-sm w-100">
              <thead class="bg-success">
                <tr class="text-center">
                  <th>Stage</th>
                  <th>Date</th>
                  <th nowrap>Prod Qty</th>
                  <th nowrap>Reject Qty</th>
                  <th>Remark</th>
                  <th>Action By</th>
                </tr>
              </thead>
              <tbody>
                <template  v-for="(stage, idx) in log_history.data">
                <tr :key="stage.key"  class="text-center">
                  <!-- <td class="font-weight-bold text-center">{{ idx+1 }}</td> -->
                  <td class="font-weight-bold text-left">{{ stage.name }}</td>
                  <td class="font-weight-bold text-center" nowrap>{{ stage.date || '-' }}</td>
                  <td class="font-weight-bold text-center">
                    <span >{{ stage.qty || 0 }}</span>
                  </td>
                  <td class="font-weight-bold text-center">
                    <span >{{ stage.reject_qty || null }}</span>
                  </td>
                  <td class="font-weight-bold text-left">{{ stage.remarks }}</td>
                  <td class="font-weight-bold text-center" nowrap>{{ stage.created_by ? stage.created_by : (stage?.created_by || '-') }}</td>
                </tr>
                </template>
              </tbody>
            </table>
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
                          <th width="50" class="vertical-align">SL </th>
                          <th width="50" class="vertical-align">Item </th>
                          <th width="150" class="vertical-align">Description </th>
                          <th width="120" class="vertical-align" nowrap>In House Status</th>
                          <th width="80" class="vertical-align" nowrap>Hand Over Date</th>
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
      url: window.location.origin,
      orderListLoading: false,
      modalView: false,
      viewModal: false,
      viewModalLoader: false,
      logModalView: false,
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
      log_history:{
        label: null,
        data: []
      },
      stages: [
        // "Goods Collection",
        "Pattern Collection",
        "Sewing Start",
        "Sewing Completed",
        // "Send To Wash",
        // "Receive From Wash",
        // "Finishing",
        "Buyer Submission",
      ],
      /*stage_status: {
        "Pending" : 'Pending',
        "Sample Start" : 'Sample Start',
        "Cutting" : 'Cutting',
        "Sewing In" : 'Sewing In',
        "Sewing Completed" : 'Sewing Completed',
        "Wash Send" : 'Wash Send',
        "Wash Receive" : 'Wash Receive',
        "Finishing" : 'Finishing',
        "Buyer Submission" : 'Buyer Submission',
      },*/
      stage_status: {
        "Pending" : 'Pending',
        "Sample_Start" : 'Sample Start',
        "Cutting" : 'Cutting',
        "Sewing_In" : 'Sewing In',
        "Sewing_Completed" : 'Sewing Completed',
        "Wash_Send" : 'Wash Send',
        "Wash_Receive" : 'Wash Receive',
        "Finishing" : 'Finishing',
        "Buyer_Submission" : 'Buyer Submission',
      },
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
        // stage: null,
        // delivery_qty: 0,
        // delivery_date: null,
        // delivery_status: null,
        // remarks: null,
        sample_start: 0,
        pcd_failed: 0,
        sample_start_date: null,
        delivery_date: null,
        stages: [],
        req_id: null,
        exclude_status: null,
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
            title: "Issue Order No",
            type: "text",
            key: "goods_issue_order",
            isVisible: true,
            isFilter: false,
            orderable: false,
            textAlign: 'center',
            // render: this.renderOrderNo,
            // stickyLeft: true,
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
            title: "Brand",
            type: "text",
            key: "brand",
            isVisible: true,
            isFilter: false,
            orderable: false,
            textAlign: 'center',
            width: '80px',
            render: row => this.attributes.brands[row.brand_id]
        },
        {
            title: "Style",
            type: "text",
            key: "stl_no",
            isVisible: true,
            isFilter: true,
            orderable: true,
            textAlign: 'center',
            limit: 20
        },
        {
            title: "SMV",
            type: "text",
            key: "stl_smv",
            isVisible: true,
            isFilter: false,
            orderable: false,
            textAlign: 'center'
        },
        {
            title: "Season",
            type: "text",
            key: "season",
            isVisible: true,
            isFilter: false,
            orderable: false,
            textAlign: 'center'
        },
        {
            title: "Color",
            type: "text",
            key: "color",
            isVisible: true,
            isFilter: false,
            orderable: true,
            textAlign: 'center',
            limit: 20
        },
        {
            title: "Item",
            type: "text",
            key: "item_name",
            isVisible: true,
            isFilter: false,
            orderable: true,
            textAlign: 'center',
        },
        {
            title: "SRF Date",
            type: "column-daterange",
            key: "requisition_date",
            isVisible: true,
            isFilter: true,
            orderable: true,
            textAlign: 'center',
            width: '90px',
        },
        {
            title: "PCD",
            type: "column-daterange",
            key: "pcd",
            isVisible: true,
            isFilter: true,
            orderable: true,
            textAlign: 'center',
            width: '90px',
        },
        
        {
            title: "Submission Date",
            type: "column-daterange",
            key: "required_date",
            isVisible: true,
            isFilter: true,
            orderable: true,
            textAlign: 'center',
            width: '90px',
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
            title: "Prod. Qty",
            type: "text",
            key: "production_qty",
            isVisible: true,
            isFilter: false,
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
            title: "Creator",
            type: "text",
            key: "users",
            isVisible: true,
            isFilter: true,
            orderable: true,
            textAlign: 'center',
            width: '90px',
        },
        {
          title: "Update",
          type: "custom-clickable",
          isVisible: this.attributes.sample_update_flag,
          orderable: false,
          render: row => ({
            icon: 'fa-pencil-square-o',
            tooltip: 'Update Status',
            class: 'text-success',
            action: () => this.statusUpdate(row),
            disabled: () => !this.attributes.sample_update_flag
          })
        },
        {
            title: "Status",
            type: "custom-clickable-checkbox",
            key: "tracking_status",
            isVisible: true,
            isFilter: true,
            orderable: false,
            textAlign: 'center',
            width: '100px',
            // render: this.renderSampleStatus
            render: row => ({
              icon: '',
              tooltip: row.req_no+' Status',
              title_class: row.last_status_class,
              title: row.last_stage,
              action: () => this.tnaData(row),
              disabled: row => {
                return false;
              }
            })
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
                  label: "Edit",
                  icon: "fa fa-edit",
                  url: row => `merch/sample/sample_requisition/edit/${row.req_no}`,
                  target: "_blank",
                  disabled: row => !this.attributes.sample_edit_flag
                  /*disabled: row => {
                    return false;
                  }*/
              },
              {
                  label: "Split",
                  icon: "fa fa-random",
                  url: row => `merch/sample/sample_requisition/split/${row.req_no}`,
                  target: "_blank",
                  disabled: row => !this.attributes.sample_edit_flag
                  /*disabled: row => {
                    return false;
                  }*/
              },
              {
                  label: "Status Update",
                  icon: "fa fa-upload",
                  action: this.statusUpdate,
                  disabled: row => !this.attributes.sample_update_flag
                  /*disabled: row => {
                    return false;
                  }*/
                  /*disabled: row => {
                      if (row.tracking_status == 1) {
                          return true;
                      } else {
                          return false;
                      }
                  }*/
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
              {
                  label: "Delete",
                  icon: "fa fa-trash",
                  action: this.deleteData,
                  disabled: row => !this.attributes.sample_delete_flag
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
    // convert  object to ordered array with key preserved
   stagesArray() {
      let obj = this.tna_data.history;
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
    requiredQty() {
      return Number(this.tna_data?.quantity || 0);
    },

    getStatusClass(row){
      if(row.name === 'Sample Start') return 'success';

      return Number(row.qty) >= this.requiredQty()
        ? 'success'
        : 'pending';
    },

    getStatusLabel(row){
      if(row.name === 'Sample Start') return 'Completed';

      return Number(row.qty) >= this.requiredQty()
        ? 'Completed'
        : 'Pending';
    },

    formatDate(date){
      if(!date) return '-';
      return new Date(date).toLocaleDateString();
    },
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

      const statusOptions = Object.keys(this.stage_status).map(key => ({ value: key, label: this.stage_status[key] }));
      const statusColumn = this.columns.find(column => column.key === 'tracking_status');
      if (statusColumn) {
          statusColumn.options = statusOptions;
      }
    },
    renderSampleStatus(row) {
      if (row.last_stage == 'Pending') {
        return `<span class="badge badge-warning">Pending</span>`;
      } else {
        return `<span class="badge badge-success">`+row.last_stage+`</span>`;
      }
      /*if (parseInt(row.tracking_status) == 1) {
        return `<span class="badge badge-success">Completed</span>`;
      }  else if (parseInt(row.tracking_status) == 2) {
        return `<span class="badge badge-danger">Not Completed</span>`;
      } else {
        return `<span class="badge badge-warning">Pending</span>`;
      }*/
    },
    viewData(row, viewType = null) {
      if (!row?.req_no) return;

      this.viewModal = this.viewModalLoader = true;
      this.viewModalData = [];
      this.req_no = `#${row.req_no}`;

      let request;

      if (viewType === 'all') {
        request = axios.get(`/merch/sample/get-requisition-details/${row.req_no}`);
      } else {
        request = axios.get(`/merch/sample/requisition-id-wise-details/${row.req_id}`);
      }

      request
        .then(rsp => {
          this.viewModalData = rsp.data;
        })
        .catch(() => {
          $.notify('Failed to load requisition data', 'error');
        })
        .finally(() => {
          this.viewModalLoader = false;
        });
    },

    deleteData(row) {
      if (confirm(`Are you sure you want to delete '${row.req_no}'?`)) {
        $('.app-loader').show();
        axios.get(`/merch/sample/requisition/sample-delete/${row.req_id}`)
          .then(response => {
            $('.app-loader').hide();
            $.notify(response.data.message, response.data.type);
            if(response.data.type == 'success') {
              this.$refs.inside.reset();
            }
          })
          .catch(err => {
            $('.app-loader').hide();
            console.log(err)
            $.notify('Something went wrong', 'error');
          });
      }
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
      /*this.updateField = {
        delivery_qty: dt.delivery_qty,
        delivery_date: dt.sample_delevary_date,
        delivery_status: parseInt(dt.tracking_status),
        req_id: dt.req_id,
      };*/
      this.updateField = {
        sample_start: 0,
        pcd_failed: 0,
        sample_start_date: null,
        delivery_date: null,
        stages: [],
        req_id: dt.req_id,
        exclude_status: 0
      };
      // this.updateField.req_id = dt.req_id;
    },
    updateStatus() {
      this.btnLoader = true;
      // console.log(this.updateField);
      axios
        .post(`/merch/sample/requisition/update-status`, this.updateField)
        .then((response) => {
          $.notify(response.data.message, response.data.type);
          if(response.data.type == 'success') {
            this.modalView = false;
            this.btnLoader = false;
            this.$refs.inside.updateInside(this.updateField.req_id, response.data.value);
            this.updateField = {
              pcd_failed: 0,
              sample_start: 0,
              sample_start_date: null,
              delivery_date: null,
              stages: [],
              req_id: null,
              exclude_status: 0
            };
          }
          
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
    onChangeDateGetData(updateField) {
      $('.app-loader').show();
        axios
        .get(`/merch/sample/sample-date-wise-status-history`, {
          params: updateField,
        })
        .then((rsp) => {
          // console.log(rsp);
          if(rsp.data.type == 'success') {
            updateField.stages = rsp.data.stages
            // updateField.sample_start = rsp.data.sample_start
            updateField.sample_start_date = rsp.data.sample_start_date
          }else {
            $.notify(rsp.data.message, rsp.data.type);
          }
          $('.app-loader').hide();
        });
    },
    showHistory(stage) {
      this.log_history.label = stage.name;
      this.log_history.data = stage.history;
      this.logModalView = true;
    }
    /*onChangeDateQty(updateField) {
      if(['Sewing Completed', 'Buyer Submission'].includes(updateField.stage)) {
        $('.app-loader').show();
        axios
        .get(`/merch/sample/sample-requisition-date-history`, {
          params: updateField,
        })
        .then((rsp) => {
          // console.log(rsp);
          if(rsp.data.type == 'success') {
            updateField.delivery_qty = rsp.data.value
          }else {
            $.notify(rsp.data.message, rsp.data.type);
          }
          $('.app-loader').hide();
        });
      }
    }*/
  },
};
</script>

<style scoped>
.modal-header {
  align-items: center;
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
.timeline{
  position:relative;
  width:900px;
  margin:40px auto;
}

/* Center Line */
.timeline::before{
  content:"";
  position:absolute;
  left:50%;
  top:0;
  bottom:0;
  width:3px;
  background:#ddd;
  transform:translateX(-50%);
}

/* Item Block */
.timeline-item{
  position:relative;
  width:50%;
  padding:5px 0;
}

/* Left Side */
.timeline-item.left{
  left:0;
  text-align:right;
}

/* Right Side */
.timeline-item.right{
  left:50%;
}

/* Dot */
.timeline-item::before{
  content:"";
  position:absolute;
  top:38px;
  width:14px;
  height:14px;
  border-radius:50%;
  background:#28a745;
  border:3px solid white;
  box-shadow:0 0 0 3px #28a745;
}

.timeline-item.left::before{ right:-9px; }
.timeline-item.right::before{ left:-9px; }

/* Card */
.card-box{
  width:340px;
  background:white;
  border:1px solid #ddd;
  border-radius:10px;
  padding:12px 16px;
  box-shadow:0 5px 18px rgba(0,0,0,0.12);
}

.timeline-item.left .card-box{
  margin-left:auto;
}

/* Header row */
.top{
  display:flex;
  justify-content:space-between;
  align-items:center;
}

.badge{
  padding:4px 10px;
  border-radius:20px;
  font-size:11px;
}

.success{background:#28a745;color:#fff;}
.pending{background:#ffc107;color:#000;}
</style>
