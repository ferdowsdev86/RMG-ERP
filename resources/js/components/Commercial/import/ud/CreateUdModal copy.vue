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
            <div class="panel mb-0">
                <div class="panel-body pb-0">
                    <div class="row">
                        <div class="col-2">
                            <div class="form-group has-float-label">
                                <v-select v-model="fields.file_id" :options="filesUd" label="file_no" :reduce="(file_no) => file_no.id"
                                    placeholder="Select File No" @input="slectFileNo">
                                </v-select>
                                <label for="file_no"> File</label>
                            </div>
                        </div>
                        <div class="col-2">
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="ud_no" placeholder="Enter UD No" class="form-control"
                                    v-model="fields.ud_no" autocomplete="off" required />
                                <label for="ud_no"> UD NO </label>
                            </div>
                        </div>
                        <div class="col-2">
                            <div class="form-group has-required has-float-label">
                                <input type="date" id="ud_date" placeholder="Enter UD Date" class="form-control"
                                    v-model="fields.ud_date" autocomplete="off" required />
                                <label for="ud_date"> UD Date </label>
                            </div>
                        </div>
                        <div class="col-2">
                            <div class="form-group has-float-label">
                                <input type="text" id="ud_remarks" placeholder="Enter Remarks" class="form-control"
                                    v-model="fields.remarks" autocomplete="off" required />
                                <label for="ud_remarks"> Remarks </label>
                            </div>
                        </div>
                        <div class="col-2">
                            <div class="form-group">
                                <button type="button" class="btn btn-success btn-sm" style="width: 100%; border-radius: 5px"
                                @click="fields.file_id ? pi_dialog = true : pi_dialog = false">
                                <i class="fa fa-plus" aria-hidden="true"></i>PI
                                </button>
                            </div>
                        </div>
                        <div class="col-2">
                            <div class="form-group">
                                <button type="button" class="btn btn-success btn-sm" style="width: 100%; border-radius: 5px"
                                @click="fields.file_id ? foc_dialog = true : foc_dialog = false">
                                <i class="fa fa-plus" aria-hidden="true"></i>FOC
                                </button>
                            </div>
                        </div>

                    </div>
                    <div class="row" v-if="fields.sales_contracts.length">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <th class="font-weight-bold text-center">Unit</th>
                                <th class="font-weight-bold text-center">Buyer</th>
                                <th class="font-weight-bold text-center">Sales Contract NO.</th>
                                <th class="font-weight-bold text-center">Value</th>
                            </thead>
                            <tbody>
                                <template  v-if="Object.values(fields.sales_contracts).length > 0">
                                    <tr v-for="(sc,i) in fields.sales_contracts" :key="i">
                                        <td class="text-center">{{ sc.unit }}</td>
                                        <td class="text-center">{{ sc.buyer }}</td>
                                        <td class="text-center">{{ sc.sc_no }}</td>
                                        <td class="text-right">$ {{ sc.sc_value }}</td>
                                    </tr>
                                </template>
                                <template  v-else>
                                    <tr><td colspan="4" class="text-center text-danger">No Data Found</td></tr>
                                </template>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th class="font-weight-bold text-right" colspan="3">Total</th>
                                    <th class="font-weight-bold text-right">$ {{ fields.total_contract_value }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Start -->
            <div class="panel-body py-0">
                <div class="row">
                    <div class="col form-horizontal">
                        <ul class="nav nav-pills mb-2 mt-2 d-flex" id="pills-tab" role="tablist">
                            <li class="nav-item">
                                <a data-toggle="tab" class="amend-active-tav nav-link active" role="tab" aria-controls="home" aria-selected="true" href="#tab_fabric">Fabric Summary</a>
                            </li>
                            <li class="nav-item">
                                <a data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" href="#tab_accessories">Accessories Summary</a>
                            </li>
                        </ul>
                        <hr />
                        <div class="tabbable">
                            <div class="tab-content no-border">
                                <div id="tab_fabric" class="tab-pane in active">
                                    <div class="col-md-12">
                                        <table class="table table-bordered table-striped c-table table-sm" cellpadding="0" cellspacing="0" border="0">
                                            <thead>
                                                <th class="text-center">UOM</th>
                                                <th class="text-center">Item</th>
                                                <th class="text-center">Garment Qty</th>
                                                <th class="text-center">Consumption</th>
                                                <th class="text-center">Fabric Qty</th>
                                                <th class="text-center">Total Value</th>
                                            </thead>
                                            <tbody>
                                                <template v-if="fields.summary['Fabric']">
                                                    <template v-for="(item,i) in fields.summary['Fabric'].cat_items">
                                                        <tr v-for="(uom,j) in item.item_uoms" :key="i+'_'+j">
                                                            <td v-if="j===0" :rowspan="item.rowspan">{{ item.uom_name }}</td>
                                                            <td class="text-center">{{ uom.item_name }}</td>
                                                            <!-- <td class="text-center">{{ uom.garments_qty }}</td>
                                                            <td class="text-center">{{ uom.consumption }}</td>
                                                            <td class="text-center">{{ uom.imp_qty }}</td>
                                                            <td class="text-right">{{ uom.imp_value }}</td> -->
                                                            <td v-if="j===0" :rowspan="item.rowspan" class="text-center font-weight-bold">{{ item.garments_qty }}</td>
                                                            <td v-if="j===0" :rowspan="item.rowspan" class="text-center font-weight-bold">{{ item.consumption }}</td>
                                                            <td v-if="j===0" :rowspan="item.rowspan" class="text-center font-weight-bold">{{ item.imp_qty }}</td>
                                                            <td v-if="j===0" :rowspan="item.rowspan" class="text-right font-weight-bold">{{ item.imp_value }}</td>
                                                        </tr>
                                                        <!-- <tr :key="i+'_'+item.item_name">
                                                            <td colspan="2" class="font-weight-bold">Total</td>
                                                            <td class="text-center font-weight-bold">{{ item.garments_qty }}</td>
                                                            <td class="text-center font-weight-bold">{{ item.consumption }}</td>
                                                            <td class="text-center font-weight-bold">{{ item.imp_qty }}</td>
                                                            <td class="text-right font-weight-bold">{{ item.imp_value }}</td>
                                                        </tr> -->
                                                    </template>

                                                </template>

                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                                <div id="tab_accessories" class="tab-pane">
                                    <div class="col-md-12">
                                        <table class="table table-bordered c-table table-sm" cellpadding="0" cellspacing="0" border="0">
                                            <thead>
                                                <th class="text-center">Item</th>
                                                <th class="text-center">UOM</th>
                                                <th class="text-center">Garment Qty</th>
                                                <th class="text-center">Total Qty</th>
                                                <th class="text-center">Total Value</th>
                                            </thead>
                                            <tbody>
                                                <template v-if="fields.summary['Accessories']">
                                                    <template v-for="(item,i) in fields.summary['Accessories'].cat_items">
                                                        <tr v-for="(uom,j) in item.item_uoms" :key="i+'_'+j">
                                                            <td v-if="j === 0" :rowspan="item.rowspan">{{ item.item_name }}</td>
                                                            <td class="text-center">{{ uom.uom_name }}</td>
                                                            <td class="text-center">{{ uom.garments_qty }}</td>
                                                            <td class="text-center">{{ uom.imp_qty }}</td>
                                                            <td class="text-right">{{ uom.imp_value }}</td>
                                                        </tr>
                                                        <!-- <tr :key="i+'_'+'2'">
                                                            <td colspan="2" class="font-weight-bold">Total</td>
                                                            <td class="font-weight-bold text-center">{{ item.garments_qty }}</td>
                                                            <td class="font-weight-bold text-center">{{ item.imp_qty }}</td>
                                                            <td class="font-weight-bold text-right">{{ item.imp_value }}</td>
                                                        </tr>
                                                        <tr :key="i+'_'+'3'"><td colspan="5" style="height:20px;"></td></tr> -->
                                                    </template>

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
            <!-- End -->

            <div class="panel">
                <div class="panel-heading">

                    <div class="row">
                        <div class="col-md-6"><h6>Pi Info</h6></div>
                        <div class="col-md-6 text-right">
                            <!-- <button type="button" class="btn btn-sm btn-success"  v-if="Object.values(piData).length > 0" @click="pi_select_dialog = true"><i class="fa fa-th-list"></i></button> -->
                        </div>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table class="table table-bordered table-striped c-table table-sm" cellpadding="0"
                                    cellspacing="0" border="0">
                                    <thead>
                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">ILC No.</th>
                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Amend No.</th>
                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Supplier</th>
                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">PI No</th>
                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Order No</th>
                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Category</th>
                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Item</th>
                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">UOM</th>
                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Garment Qty</th>
                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Consumption</th>
                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">PI Qty</th>
                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Value</th>
                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary"><i class="ace-icon fa fa-trash"> </i></th>
                                    </thead>
                                    <tbody>
                                        <template v-if="Object.values(fields.pi_items).length > 0">
                                            <tr v-for="(item, k) in fields.pi_items" :key="k">
                                                <td>{{ item.lc_number }}</td>
                                                <td class="text-center">{{ item.amend_no }}</td>
                                                <td>{{ item.sup_name }}</td>
                                                <td>{{ item.pi_no }}</td>
                                                <td>{{ item.order_code }}</td>
                                                <td class="text-center">{{ item.category }}</td>
                                                <td>{{ item.item_name }}</td>
                                                <td class="text-center">{{ item.uom_name }}</td>
                                                <td class="text-center">{{item.garments_qty}}</td>
                                                <td class="text-center">{{item.consumption}}</td>
                                                <td class="text-center">{{item.imp_qty}}</td>
                                                <td class="text-right">{{item.imp_value}}</td>
                                                <td class="text-center">
                                                    <button type="button"  data-toggle="tooltip"
                                                data-placement="top"
                                                title="Remove"
                                                data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeAmendPi(k)">
                                                <i class="ace-icon fa fa-trash"> </i>
                                                </button>
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr><td colspan="13" class="text-center text-danger">No Data Found</td></tr>
                                        </template>
                                    </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel">
              <div class="panel-heading">
                <div class="row">
                        <div class="col-md-6"><h6>FOC Info</h6></div>
                        <div class="col-md-6 text-right">
                            <button type="button" class="btn btn-sm btn-success"  v-if="Object.values(foc_data).length > 0" @click="foc_select_dialog = true"><i class="fa fa-th-list"></i></button>
                        </div>
                    </div>
              </div>
              <div class="panel-body">
                <div class="row">
                  <div class="col table-responsive">
                    <table class="table custom-font-table detailTable table-bordered c-table table-sm" width="100%" cellpadding="0"
                      cellspacing="0" border="0">
                      <thead>
                            <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">FOC No</th>
                            <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Invoice No</th>
                            <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Supplier</th>
                            <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Order No.</th>
                            <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Category</th>
                            <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Item</th>
                            <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">UOM</th>
                            <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Garment Qty</th>
                            <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Consumption</th>
                            <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Import Qty</th>
                            <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Import Value</th>
                      </thead>
                      <tbody>
                        <template v-if="Object.values(fields.foc_items).length > 0">
                            <tr v-for="(item, k) in fields.foc_items" :key="k">
                                <td>{{ item.foc_no }}</td>
                                <td>{{ item.invoice_no }}</td>
                                <td>{{ item.sup_name }}</td>
                                <td>{{ item.order_code }}</td>
                                <td class="text-center">{{ item.category }}</td>
                                <td>{{ item.item_name }}</td>
                                <td class="text-center">{{ item.uom_name }}</td>
                                <td class="text-center">{{item.garments_qty}}</td>
                                <td class="text-center">{{item.consumption}}</td>
                                <td class="text-center">{{item.imp_qty}}</td>
                                <td class="text-right">{{item.imp_value}}</td>

                            </tr>
                        </template>
                        <template v-else>
                            <tr><td colspan="11" class="text-center text-danger">No Data Found</td></tr>
                        </template>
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
          <button type="button" class="btn btn-primary btn-sm" @click="saveUd()"> <i v-if="save_btn_loading" class="fa fa-spinner fa-spin"></i>Save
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
                        <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="searchPiItem()"><i v-if="pi_search_loading" class="fa fa-spinner fa-spin"></i> Search</button>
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
                                        :reduce="(invoice_no) => invoice_no.id" multiple placeholder="Select Foc Invoice No">
                                        </v-select>
                                        <label for="invoice_no">Foc Invoice</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div style="border-top: 1px solid #d7dbda;padding: 10px 30px;text-align: right;">
                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="foc_dialog = false">Close</button>
                        <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="sendFocId()"><i v-if="foc_search_loading" class="fa fa-spinner fa-spin"></i>Search</button>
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
                    <div class="row mt-2">
                        <div class="icon-input col-md-11 p-0 m-0 offset-md-8">
                            <input class="form-control float-right bg-white" style="width: 250px" type="text"
                                v-model="searchValue" placeholder="Search..." />
                            <i class="fa fa-search"></i>
                        </div>
                        <div class="col-md-12 table-responsive" style="margin-bottom:100px;">
                            <table class="table table-bordered table-striped c-table table-sm" cellpadding="0"
                                cellspacing="0" border="0">

                                <tbody>
                                    <tr>
                                        <td style="vertical-align: middle" class="sticky-head3 text-center" width="1%">
                                        <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                            <input :disabled="piData.length != 0 ? false : true" type="checkbox" class="custom-control-input" :id="'item-check-pi'"
                                                v-model="pi_all_check" @click="checkPIAll()" />
                                            <label class="custom-control-label" :for="'item-check-pi'"></label>
                                        </div>
                                        </td>
                                        <td style="vertical-align: middle" class="sticky-head3 text-center">ILC No.</td>
                                        <td style="vertical-align: middle" class="sticky-head3 text-center">Amend No.</td>
                                        <td style="vertical-align: middle" class="sticky-head3 text-center">Supplier</td>
                                        <td style="vertical-align: middle" class="sticky-head3 text-center">PI No</td>
                                        <td style="vertical-align: middle" class="sticky-head3 text-center">Order No</td>
                                        <td style="vertical-align: middle" class="sticky-head3 text-center">Category</td>
                                        <td style="vertical-align: middle" class="sticky-head3 text-center">Item</td>
                                        <td style="vertical-align: middle" class="sticky-head3 text-center">UOM</td>
                                        <td style="vertical-align: middle" class="sticky-head3 text-center">Garment Qty</td>
                                        <td style="vertical-align: middle" class="sticky-head3 text-center">Consumption</td>
                                        <td style="vertical-align: middle" class="sticky-head3 text-center">PI Qty</td>
                                        <td style="vertical-align: middle" class="sticky-head3 text-center">Value</td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td>
                                            <input class="form-control" type="text"  v-model="search_conditions.lc_number" />
                                        </td>
                                        <td>
                                            <input class="form-control" type="text"  v-model="search_conditions.amend_no" />
                                        </td>
                                        <td>
                                            <input class="form-control" type="text"  v-model="search_conditions.sup_name" />
                                        </td>
                                        <td>
                                            <input class="form-control" type="text"  v-model="search_conditions.pi_no" />
                                        </td>
                                        <td>
                                            <input class="form-control" type="text"  v-model="search_conditions.order_code" />
                                        </td>
                                        <td>
                                            <input class="form-control" type="text"  v-model="search_conditions.category" />
                                        </td>
                                        <td>
                                            <input class="form-control" type="text"  v-model="search_conditions.item_name" />
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <template v-if="Object.values(piList).length > 0">
                                        <tr v-for="(item, k) in piList" :key="k" :style="item.disabled ? 'background:#ffaba9;' : ''">
                                            <td class="text-center">
                                                <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                    <input :disabled="item.disabled" type="checkbox" class="custom-control-input" :id="'item-check-' + (k+1)" v-model="item.checked" @change="selectedPIItem()" />
                                                    <label class="custom-control-label" :for="'item-check-' + (k+1)"></label>
                                                </div>
                                            </td>
                                            <td>{{ item.lc_number }}</td>
                                            <td class="text-center">{{ item.amend_no }}</td>
                                            <td>{{ item.sup_name }}</td>
                                            <td>{{ item.pi_no }}</td>
                                            <td>{{ item.order_code }}</td>
                                            <!-- <td class="text-center">{{ item.category }}</td> -->
                                            <td>
                                                <v-select v-model="item.category" :options="categories" style="width:150px;"
                                                 @input="setItemCategory(item)" placeholder="Select Category">

                                                </v-select>
                                            </td>
                                            <td>
                                                <v-select v-model="item.mr_cat_item_id" :options="cat_items" label="item_name" style="width:250px;"
                                                :reduce="(cat_item) => cat_item.id" @input="setItemName(item)" placeholder="Select Item">

                                                </v-select>
                                            </td>
                                            <td>
                                                <v-select v-model="item.imp_uom_id" :options="uoms" label="measurement_short_name" style="width:100px;"
                                                :reduce="(uom) => uom.id"  @input="setUOMName(item)"  placeholder="Select UOM">

                                                </v-select>
                                            </td>
                                            <td><input type="text" v-model="item.garments_qty" :id="`garments_qty_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                            <td><input type="text" v-model="item.consumption" :id="`consumption_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                            <td><input type="text" v-model="item.imp_qty" :id="`imp_qty_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                            <td><input type="text" v-model="item.imp_value" :id="`imp_value_${k+1}`" class="form-control bg-white text-right" style="width:80px;margin:0 auto;"/></td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr><td colspan="12" class="text-center text-danger">No Data Found</td></tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="col-3">
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" id="total_gmt_qty" class="form-control"
                                                    v-model="total_gmt_qty" autocomplete="off" readonly />
                                                <label for="total_gmt_qty">Total Garments Qty</label>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" id="total_consumption" class="form-control"
                                                    v-model="total_consumption" autocomplete="off" readonly />
                                                <label for="total_consumption">Total Consumption</label>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" id="total_imp_qty" class="form-control"
                                                    v-model="total_imp_qty" autocomplete="off" readonly />
                                                <label for="total_imp_qty">Total PI Qty</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-right">
                                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                        @click="pi_select_dialog = false">
                                        <i class="las la-times"></i> Close
                                    </button>
                                    <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                        @click="selectItem()">
                                        <i v-if="pi_search_loading" class="fa fa-spinner fa-spin"></i> <i v-else class="las la-check"></i> Done
                                    </button>
                                </div>
                            </div>
                        </div>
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
                <div class="row mt-2">
                    <div class="icon-input col-md-11 p-0 m-0 offset-md-8">
                        <input class="form-control float-right bg-white" style="width: 250px" type="text"
                            v-model="searchValue" placeholder="Search..." />
                        <i class="fa fa-search"></i>
                    </div>
                    <div class="col-md-12 table-responsive"  style="margin-bottom:100px;">
                        <table class="table table-bordered table-striped c-table table-sm" width="100%" cellpadding="0"
                        cellspacing="0" border="0">
                        <thead>
                            <tr>
                            <th style="vertical-align: middle" width="2%" class="sticky-head4 text-center">
                                <div class="
                                custom-control custom-checkbox custom-control-inline
                                move-checkbox
                            ">
                                <input :disabled="foc_data.length != 0 ? false : true" type="checkbox" class="custom-control-input"
                                    :id="'item-check-foc'" v-model="foc_all_check" @click="checkFocAll()" />
                                <label class="custom-control-label" :for="'item-check-foc'"></label>
                                </div>
                            </th>
                            <th style="vertical-align: middle" class="sticky-head4 text-center">FOC No</th>
                            <th style="vertical-align: middle" class="sticky-head4 text-center">Invoice No</th>
                            <th style="vertical-align: middle" class="sticky-head4 text-center">Supplier</th>
                            <th style="vertical-align: middle" class="sticky-head4 text-center">Order No.</th>
                            <th style="vertical-align: middle" class="sticky-head4 text-center">Category</th>
                            <th style="vertical-align: middle" class="sticky-head4 text-center">Item</th>
                            <th style="vertical-align: middle" class="sticky-head4 text-center">UOM</th>
                            <th style="vertical-align: middle" class="sticky-head4 text-center">Garment Qty</th>
                            <th style="vertical-align: middle" class="sticky-head4 text-center">Consumption</th>
                            <th style="vertical-align: middle" class="sticky-head4 text-center">Import Qty</th>
                            <th style="vertical-align: middle" class="sticky-head4 text-center">Import Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="Object.values(focList).length > 0">
                                <tr v-for="(item, k) in focList" v-bind:key="k">
                                    <td class="text-center">
                                        <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                        <input type="checkbox" class="custom-control-input" :id="'item-check-' + item.id + k"
                                            v-model="item.checked" @change="selectedFocItem()" />
                                        <label class="custom-control-label" :for="'item-check-' + item.id + k"></label>
                                        </div>
                                    </td>
                                    <td>{{ item.foc_no }}</td>
                                    <td>{{ item.invoice_no }}</td>
                                    <td>{{ item.sup_name }}</td>
                                    <td>{{ item.order_code }}</td>
                                    <td>
                                            <v-select v-model="item.category" :options="categories" style="width:150px;"
                                            @input="setItemCategory(item)" placeholder="Select Category">

                                            </v-select>
                                        </td>
                                    <td>
                                        <v-select v-model="item.mr_cat_item_id" :options="cat_items" label="item_name" style="width:200px;"
                                        :reduce="(cat_item) => cat_item.id" @input="setFocItemName(item)" placeholder="Select Item">

                                        </v-select>
                                    </td>
                                    <td>
                                        <v-select v-model="item.imp_uom_id" :options="uoms" label="measurement_short_name" style="width:100px;"
                                        :reduce="(uom) => uom.id"  @input="setFocUOMName(item)"  placeholder="Select UOM">

                                        </v-select>
                                    </td>
                                    <td><input type="text" v-model="item.garments_qty" :id="`garments_qty_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                    <td><input type="text" v-model="item.consumption" :id="`consumption_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                    <td><input type="text" v-model="item.imp_qty" :id="`imp_qty_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                    <td><input type="text" v-model="item.imp_value" :id="`imp_value_${k+1}`" class="form-control bg-white text-right" style="width:80px;margin:0 auto;"/></td>
                                </tr>
                            </template>
                        </tbody>

                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                    @click="foc_select_dialog = false">
                    <i class="las la-times"></i> Close
                    </button>
                    <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                    @click="selectFocItem()">
                    <i v-if="foc_search_loading" class="fa fa-spinner fa-spin"></i> <i v-else class="las la-check"></i> Done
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
        save_btn_loading:false,
        pi_search_loading:false,
        foc_search_loading:false,
        pi_select_dialog: false,
        foc_select_dialog: false,
        FocInfoModal: false,
        pi_dialog: false,
        foc_dialog: false,
        base_url: window.location.origin,
        fields: {
            file_id:"",
            ud_no: '',
            ud_date: '',
            remarks: '',
            lc: [],
            foc_id: [],
            pi_items: [],
            summary:[],
            foc_items: [],
            sales_contracts:[],
            total_contract_value:0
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
      searchValue:"",
      total_gmt_qty:0,
      total_consumption:0,
      total_imp_qty:0,
      categories:['Fabric','Accessories'],
      search_conditions: {
            pi_no:'',
            lc_number:'',
            sup_name:'',
            amend_no:'',
            order_code:'',
            item_name:'',
            category:''
        },
    };
  },

  props: ["item","cat_items","uoms"],

  mounted() {
    this.filesUd = this.item;
  },

  created() { },
  computed: {
    piList() {
            let resultArray = this.piData;
            resultArray = resultArray.filter((item) => {
                return Object.keys(this.search_conditions).every(key => {
                    return item[key].toLowerCase().includes(this.search_conditions[key].toLowerCase().trim());
                });
            });
            return resultArray;
        },
    focList() {
            let resultArray = this.foc_data;
            if (this.searchValue != "" && this.searchValue) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.invoice_no?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                        item.item_name?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                        item.category?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                        item.uom_name?.toLowerCase().includes(this.searchValue.toLowerCase().trim())
                    );
                });
            }
            return resultArray;
        },
  },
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
    removeAmendPi(k)
    {
        this.fields.pi_items.splice(k, 1);
        this.summary();
    },
    selectItem() {
        let total_checked = 0;
        let pi_data = [];
        Object.values(this.piList).forEach((item) => {
            if(item.checked === true)
            {
                total_checked++;
                pi_data.push(item);
            }

        });
        if (total_checked > 0) {
            this.pi_search_loading = true;
            // this.fields.pi_items = [];
            this.fields.summary = [];
            Object.values(pi_data).forEach((item) => {
                this.fields.pi_items.push(item);
            });
            // this.fields.pi_items = pi_data;
            this.summary();
        }else{
            $.notify('Please checked at least one data','error');
        }
    },
    calculateTotalQty()
    {
        let gmt_qty = 0;
        let imp_qty = 0;

        this.total_gmt_qty = 0;
        this.total_consumption = 0;
        this.total_imp_qty = 0;

        let orders = [];

        Object.values(this.piList).forEach((item) => {
            if(item.checked === true)
            {

                if(orders.some(order => item.category === order.category && item.order_code === order.order_code && parseInt(item.imp_uom_id) === parseInt(order.imp_uom_id))){
                   console.log(item.order_code);
                }else{
                    orders.push(item);
                    gmt_qty += parseFloat(item.garments_qty);
                }
                imp_qty += parseFloat(item.imp_qty);
            }
        });
        this.total_gmt_qty = parseInt(gmt_qty);
        this.total_consumption = parseInt(gmt_qty) > 0 ? parseFloat(parseInt(imp_qty)/parseInt(gmt_qty)).toFixed(2) : 0;
        this.total_imp_qty = parseInt(imp_qty);
    },

    selectFocItem() {
        let total_checked = 0;
        let foc_data = [];
        Object.values(this.focList).forEach((item) => {
            if(item.checked === true)
            {
                total_checked++;
                foc_data.push(item);
            }
        });
        if (total_checked > 0) {
            this.foc_search_loading = true;
            this.fields.foc_items = [];
            this.fields.summary = [];
            this.fields.foc_items = foc_data;
            this.summary();
        }else{
            $.notify('Please checked at least one data','error');
        }

    },

    summary()
    {
        axios
            .post("/commercial/import/ud/get_ud_summary",{ pi_data:this.fields.pi_items,foc_data:this.fields.foc_items})
            .then((response) => {
                this.fields.summary = response.data;
                this.pi_search_loading = false;
                this.foc_search_loading = false;
                this.pi_select_dialog = false;
                this.pi_dialog = false;
                this.foc_dialog = false;
                this.foc_select_dialog = false;
            })
            .catch((err) => {
                console.log(err);
            });
    },
    sendFocId() {
      if (this.fields.foc_id) {
        this.foc_search_loading = true;
        this.saveButton = false;
        this.checkedItems = [];
        this.foc_data = [];
        this.foc_all_check = false;
        this.searchValue = "";
        axios
          .post("/commercial/import/ud/get_child_foc_info" ,{foc_id:this.fields.foc_id})
          .then((response) => {
            this.foc_data = response.data.foc_child_info;
            this.checkFocAll();
            this.foc_search_loading = false;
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
        this. search_conditions = {
                pi_no:'',
                lc_number:'',
                sup_name:'',
                amend_no:'',
                order_code:'',
                item_name:'',
                category:''
            };
        this.saveButton = false;
        this.piData = [];
        this.checkedItems = [];
        this.pi_all_check = false;
        this.pi_search_loading = true;
        this.searchValue = "";
        axios
          .post("/commercial/import/ud/get_pi_info", {file_id:this.fields.file_id,lc:this.fields.lc})
          .then((response) => {
            this.pi_search_loading = false;
            this.piData = Object.values(response.data.pi_data);
            this.checkPrevPIAll();
            this.pi_dialog = false;
            this.foc_dialog = false;
            this.pi_select_dialog = true;
            this.total_gmt_qty = 0;
            this.total_consumption = 0;
            this.total_pi_qty = 0;
          })
          .catch((err) => {
            console.log(err);
          });

      }
    },
    checkPrevPIAll() {
        this.pi_all_check = false;
        let count = 0;
        if (this.piList.length > 0) {

            if(this.fields.pi_items.length > 0)
            {
                Object.values(this.fields.pi_items).forEach((amend_item) => {
                    Object.values(this.piList).forEach((item) => {
                        if((parseInt(amend_item.amend_no) === parseInt(item.amend_no)) && (parseInt(amend_item.btb_master_id) === parseInt(item.btb_master_id)) && (parseInt(amend_item.cm_pi_master_id) === parseInt(item.cm_pi_master_id))
                        && (parseInt(amend_item.cm_pi_details_id) === parseInt(item.cm_pi_details_id)))
                        {
                            item.disabled = true;
                        }
                    });
                });
            }

            Object.values(this.piList).forEach((item) => {
                if(item.disabled)
                {
                    item.checked = false;
                    count++;
                }else{
                    item.checked = false;
                    item.disabled = false;
                }
            });

            if(this.piList.length === count)
            {
                this.pi_all_check = true;
            }
        } else {
            Object.values(this.piList).forEach((item) => {
                item.checked = false;
            });
        }

        // this.calculateTotalQty();
    },
    slectFileNo() {
        this.fields.lc= [];
        this.fields.foc_id= [];
        this.fields.pi_items= [];
        this.fields.summary=[];
        this.fields.foc_items= [];
        this.fields.sales_contracts=[];
        this.fields.total_contract_value=0;
        this.pi_all_check= false;
        this.foc_all_check= false;
        this.piData= [];
        this.foc_data= [];
        this.btbMaster= [];
        this.invoiceNo= [];
        this.btb_master_id= [];
        this.checkedItems= [];
        this.consumption_total_pi= 0;
        this.pi_total= 0;
        this.consumption_total_foc= 0;
        this.foc_total= 0;
      if (this.fields.file_id) {

        axios.get(`/commercial/import/ud/filter/${this.fields.file_id}`)
          .then((response) => {
            this.btbMaster = response.data.btbMaster;
            this.invoiceNo = response.data.invoiceNo;
            this.fields.sales_contracts = response.data.sales_contracts;
            this.fields.total_contract_value = response.data.total_sc_value;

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
        if(!this.fields.ud_no)
        {
            $.notify('Please Enter UD No.!','error');
        }else if(!this.fields.ud_date)
        {
            $.notify('Please Enter UD Date!','error');
        }else{
            try {
                this.save_btn_loading = true;
                axios
                .post("/commercial/import/ud", this.fields)

                .then((response) => {
                    $.notify(response.data.message, response.data.type);
                    this.save_btn_loading = false;
                    if (response.data.type === "success") {
                    this.$emit('hideCreateUdModal')
                    window.location.href = "/commercial/import/ud";
                    }
                });
            } catch (e) {
                $.notify(response.data.message, response.data.type);
                console.log(e);
            }
        }

    },
    calculatePiInformation() {
      let garment_qty = 0;
      Object.values(this.fields.items).forEach((val) => {
        garment_qty += val.req_garment_qty ? parseFloat(val.req_garment_qty) : 0;
      });
      this.fields.garment_qty = garment_qty;
    },



    hideUdInfoModal() {
      this.$emit('hideCreateUdModal');
      this.FocContent = false;
      this.UdContent = false;
      this.FocInfoModal = false;
      this.change_ud_to_foc = false;
      $("#addUdInfoModal").modal("hide");
    },

    checkPIAll() {
      this.pi_all_check = !this.pi_all_check;
      if (this.piList.length > 0 && this.pi_all_check === true) {
        Object.values(this.piList).forEach((item) => {
            if(!item.disabled)
            {
                item.checked = true;
            }
        });
      } else {
        Object.values(this.piList).forEach((item) => {
            if(!item.disabled)
            {
                item.checked = false;
            }
        });
      }
      this.calculateTotalQty();
    },

    checkFocAll() {
        this.foc_all_check = !this.foc_all_check;
        if (this.focList.length > 0 && this.foc_all_check === true) {
            Object.values(this.focList).forEach((item) => {
            item.checked = true;
            });
        } else {
            Object.values(this.focList).forEach((item) => {
            item.checked = false;
            });
        }
    },


    selectedPIItem() {
        let total_checked = 0;
        Object.values(this.piList).forEach((item) => {
            if(item.checked === true)
            {
                total_checked++;
            }

        });
        if (this.piList.length === total_checked) {
            this.pi_all_check = true;
        }else {
            this.pi_all_check = false;
        }
        this.calculateTotalQty();
    },

    selectedFocItem() {
        let total_checked = 0;
        Object.values(this.focList).forEach((item) => {
            if(item.checked === true)
            {
                total_checked++;
            }
        });
        if (this.focList.length === total_checked) {
            this.foc_all_check = true;
        }else {
            this.foc_all_check = false;
        }
    },
    setItemCategory(item)
    {
        item.category =  this.categories.filter((category) => {
                    return (
                        category == item.category
                    );
                })[0];
    },
    setItemName(item)
    {
        item.item_name =  this.cat_items.filter((cat_item) => {
                    return (
                        parseInt(cat_item.id) == parseInt(item.mr_cat_item_id)
                    );
                })[0].item_name;
    },
    setUOMName(item)
    {
        item.uom_name =  this.uoms.filter((uom) => {
                    return (
                        parseInt(uom.id) == parseInt(item.imp_uom_id)
                    );
                })[0].measurement_short_name;
    },
    setFocItemName(item)
    {
        item.item_name =  this.cat_items.filter((cat_item) => {
                    return (
                        parseInt(cat_item.id) == parseInt(item.mr_cat_item_id)
                    );
                })[0].item_name;
    },
    setFocUOMName(item)
    {
        item.uom_name =  this.uoms.filter((uom) => {
                    return (
                        parseInt(uom.id) == parseInt(item.imp_uom_id)
                    );
                })[0].measurement_short_name;
    },

  },


};
</script>

<style scoped>
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}
.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}
.modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}
.c-table{
    white-space: nowrap;
}
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
}
.sticky-head2{
    position:sticky;
    top:0;
    background: #fff;
}
.sticky-head3{
    position:sticky;
    top:0;
    background: #fff;
}
.sticky-head4{
    position:sticky;
    top:0;
    background: #fff;
}
</style>
