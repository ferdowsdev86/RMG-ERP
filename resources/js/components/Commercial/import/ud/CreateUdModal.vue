<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
    aria-modal="true" style="display: block">
    <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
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
                                <button type="button" :disabled="parseInt(fields.type) === 1 ? true : false" class="btn btn-success btn-sm" style="width: 100%; border-radius: 5px"
                                @click="fields.file_id ? pi_dialog = true : pi_dialog = false">
                                <i class="fa fa-plus" aria-hidden="true"></i>PI
                                </button>
                            </div>
                        </div>
                        <div class="col-2">
                            <div class="form-group">
                                <button type="button" :disabled="parseInt(fields.type) === 1 ? true : false" class="btn btn-success btn-sm" style="width: 100%; border-radius: 5px"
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
                                <th class="font-weight-bold text-center">Shipment Date</th>
                                <th class="font-weight-bold text-center">Expiry Date</th>
                            </thead>
                            <tbody>
                                <template  v-if="Object.values(fields.sales_contracts).length > 0">
                                    <tr v-for="(sc,i) in fields.sales_contracts" :key="i">
                                        <td class="text-center">{{ sc.unit }}</td>
                                        <td class="text-center">{{ sc.buyer }}</td>
                                        <td class="text-center">{{ sc.sc_no }}</td>
                                        <td class="text-right">${{ sc.sc_value }}</td>
                                        <td class="text-center">{{ sc.lsd }}</td>
                                        <td class="text-center">{{ sc.close_date }}</td>
                                    </tr>
                                </template>
                                <template  v-else>
                                    <tr><td colspan="6" class="text-center text-danger">No Data Found</td></tr>
                                </template>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th class="font-weight-bold text-right" colspan="3">Total</th>
                                    <th class="font-weight-bold text-right">$ {{ fields.total_contract_value }}</th>
                                    <th colspan="2"></th>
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
                        <div class="row">
                            <div class="col-md-6 py-0">
                                <ul class="nav nav-pills mb-2 mt-2 d-flex" id="pills-tab" role="tablist">
                                    <li class="nav-item">
                                        <a data-toggle="tab" class="amend-active-tav nav-link active" role="tab" aria-controls="home" aria-selected="true" href="#tab_fabric">Fabric</a>
                                    </li>
                                    <li class="nav-item">
                                        <a data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" href="#tab_accessories">Accessories</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-2 pb-0 text-right" style="padding-top:20px;">
                                <div class="form-group has-required has-float-label">
                                    <input type="date" v-model="fields.amend_date" id="amend_date" class="form-control">
                                    <label for="amend_date">Amend Date</label>
                                </div>
                            </div>
                            <div class="col-md-4 pb-0 text-right" style="padding-top:20px;">
                                <input type="radio" v-model="fields.type" @change="setData(1)" id="type_1" name="amend_type" value="1"> Manual
                                <input type="radio" v-model="fields.type" @change="setData(2)" id="type_2" class="ml-4" name="amend_type" value="2"> Auto
                            </div>
                        </div>
                        <hr />
                        <div class="tabbable">
                            <div class="tab-content no-border">
                                <!-- Start Tab :: Fabric -->
                                <div id="tab_fabric" class="tab-pane in active">
                                    <div class="col-md-12" v-if="parseInt(fields.type) === 2">
                                        <table class="table table-bordered c-table table-sm" cellpadding="0" cellspacing="0" border="0">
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
                                                    <template v-for="(item,i) in Object.values(fields.summary['Fabric']['items'])">
                                                        <tr v-for="(uom,j) in item.item_uoms" :key="i+'_'+j">
                                                            <td v-if="j===0" :rowspan="item.rowspan">{{ item.uom_name }}</td>
                                                            <td class="text-center">{{ uom.item_name }}</td>
                                                            <td v-if="j===0" :rowspan="item.rowspan" class="text-center font-weight-bold">{{ item.garments_qty }}</td>
                                                            <td v-if="j===0" :rowspan="item.rowspan" class="text-center font-weight-bold">{{ item.consumption }}</td>
                                                            <td v-if="j===0" :rowspan="item.rowspan" class="text-center font-weight-bold">{{ item.imp_qty }}</td>
                                                            <td v-if="j===0" :rowspan="item.rowspan" class="text-right font-weight-bold">${{ item.imp_value }}</td>
                                                        </tr>

                                                    </template>
                                                    <tr>
                                                        <td colspan="2" class="font-weight-bold">Total</td>
                                                        <td class="text-center font-weight-bold">{{ fields.summary['Fabric']['garments_qty'] }}</td>
                                                        <td class="text-center font-weight-bold">{{ fields.summary['Fabric']['consumption'] }}</td>
                                                        <td class="text-center font-weight-bold">{{ fields.summary['Fabric']['imp_qty'] }}</td>
                                                        <td class="text-right font-weight-bold">${{ fields.summary['Fabric']['imp_value'] }}</td>
                                                    </tr>
                                                </template>

                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-md-12" v-if="parseInt(fields.type) === 1">
                                        <table class="table table-bordered c-table table-sm" cellpadding="0" cellspacing="0" border="0">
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
                                                    <template v-for="(uom,i) in Object.values(fields.summary['Fabric'])">
                                                        <tr v-for="(item,j) in Object.values(uom.items)" :key="i+'_'+j">
                                                            <td v-if="j===0" :rowspan="Object.values(uom.items).length">{{ uom.uom_name }}</td>
                                                            <td class="text-center">{{ item.item_name }}</td>
                                                            <td class="text-center">{{ item.garments_qty }}</td>
                                                            <td class="text-center">{{ item.consumption }}</td>
                                                            <td class="text-center">{{ item.imp_qty }}</td>
                                                            <td class="text-right">${{ parseFloat(item.imp_value).toFixed(2) }}</td>
                                                        </tr>
                                                        <tr :key="i+'_total'">
                                                            <td colspan="2"><b>{{ uom.uom_name }} Total</b></td>
                                                            <td class="text-center font-weight-bold">{{ uom.garments_qty }}</td>
                                                            <td class="text-center font-weight-bold">{{ uom.consumption }}</td>
                                                            <td class="text-center font-weight-bold">{{ uom.imp_qty }}</td>
                                                            <td class="text-right font-weight-bold">${{ parseFloat(uom.imp_value).toFixed(2) }}</td>
                                                        </tr>
                                                    </template>

                                                </template>

                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="panel">
                                        <div class="panel-heading">

                                            <div class="row">
                                                <div class="col-md-6"><h6>PI Info</h6></div>
                                                <div class="col-md-6 text-right">
                                                    <!-- <button type="button" class="btn btn-sm btn-success"  v-if="Object.values(piData).length > 0" @click="pi_select_dialog = true"><i class="fa fa-th-list"></i></button> -->
                                                </div>
                                            </div>
                                        </div>
                                        <div class="panel-body px-0">
                                            <div class="row">
                                                <div class="col-md-12  py-0" v-if="fields.type === 2">
                                                    <table class="table table-bordered c-table table-sm" cellpadding="0"
                                                            cellspacing="0" border="0">
                                                            <thead>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">SC/LC No.</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Amend No.</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">BTB ILC No.</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Amend No.</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Supplier</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">PI No</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Style No</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Order No</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Item</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">UOM</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Garment Qty</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Consumption</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">PI Qty</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Value</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center"><i class="ace-icon fa fa-trash"> </i></th>
                                                            </thead>
                                                            <tbody>
                                                                <template v-if="Object.values(fields.pi_items.Fabric).length > 0">
                                                                    <tr v-for="(item, k) in fields.pi_items.Fabric" :key="k">
                                                                        <td>{{ item.lc_contract_no }}</td>
                                                                        <td>{{ item.sc_amend_no }}</td>
                                                                        <td>{{ item.lc_number }}</td>
                                                                        <td class="text-center">{{ item.amend_no }}</td>
                                                                        <td>{{ item.sup_name }}</td>
                                                                        <td>{{ item.pi_no }}</td>
                                                                        <td>{{ item.stl_no }}</td>
                                                                        <td>{{ item.order_code }}</td>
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
                                                                        data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeAmendPi(k,'Fabric')">
                                                                        <i class="ace-icon fa fa-trash"> </i>
                                                                        </button>
                                                                        </td>
                                                                    </tr>
                                                                </template>
                                                                <template v-else>
                                                                    <tr><td colspan="15" class="text-center text-danger">No Data Found</td></tr>
                                                                </template>
                                                            </tbody>
                                                    </table>
                                                </div>
                                                <div class="col-md-12  py-0" v-else>
                                                    <table class="table table-bordered table-striped c-table table-sm" cellpadding="0"
                                                            cellspacing="0" border="0">
                                                            <thead>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">SC/LC No.</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">BTB ILC No.</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Supplier</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Item</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">UOM</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Garment Qty</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Consumption</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">PI Qty</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Value</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center"><i class="ace-icon fa fa-trash"> </i></th>
                                                            </thead>
                                                            <tbody>
                                                                <template v-if="Object.values(fields.pi_items.Fabric).length > 0">
                                                                    <tr v-for="(item, k) in fields.pi_items.Fabric" :key="k">

                                                                        <td>
                                                                            <v-select style="width:220px;" v-model="item.sales_contract_id" :options="fields.sales_contracts" :id="`sc_id_${k}`" label="sc_no"
                                                                            :reduce="(sc) => sc.sc_id" placeholder="Select L/C No">
                                                                            </v-select>
                                                                        </td>
                                                                        <td>
                                                                            <v-select style="width:170px;" v-model="item.btb_master_id" :options="btbMaster" :id="`lc_number_${k}`" label="lc_number"
                                                                            :reduce="(lc_number) => lc_number.id" @input="supplier(item)" placeholder="Select ILC No">
                                                                            </v-select>
                                                                        </td>
                                                                        <td>{{ item.sup_name }}</td>
                                                                        <td>
                                                                            <v-select style="width:220px;" v-model="item.mr_cat_item_id" @input="setItemName(item)" :options="cat_items" :id="`item_${k}`" label="item_name"
                                                                            :reduce="(cat_item) => cat_item.id" placeholder="Select Item">

                                                                            </v-select>
                                                                        </td>
                                                                        <td>
                                                                            <v-select style="width:110px;" v-model="item.imp_uom_id" @input="setUomName(item)" :options="uoms" :id="`uom_${k}`" label="measurement_short_name"
                                                                            :reduce="(uom) => uom.id"  placeholder="Select UOM">

                                                                            </v-select>
                                                                        </td>
                                                                        <td><input type="text" @input="consumptionCalculation(item);fabricSummary();"  v-model="item.garments_qty" :id="`garments_qty_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                        <td><input type="text" v-model="item.consumption" :id="`consumption_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                        <td><input type="text" @input="consumptionCalculation(item);fabricSummary();"  v-model="item.imp_qty" :id="`imp_qty_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                        <td><input type="text"  @input="fabricSummary" v-model="item.imp_value" :id="`imp_value_${k}`" class="form-control bg-white text-right" style="width:80px;margin:0 auto;"/></td>
                                                                        <td class="text-center">
                                                                            <button type="button"  data-toggle="tooltip" data-placement="top" title="Remove"
                                                                                data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeAmendPi(k,'Fabric')">
                                                                                <i class="ace-icon fa fa-trash"> </i>
                                                                            </button>
                                                                        </td>
                                                                    </tr>
                                                                </template>
                                                                <template v-else>
                                                                    <tr><td colspan="10" class="text-center text-danger">No Data Found</td></tr>
                                                                </template>
                                                                <tr>
                                                                    <td colspan="9" class="text-center"></td>
                                                                    <td class="text-center">
                                                                        <button type="button"  data-toggle="tooltip" data-placement="top" title="Add"
                                                                                data-original-title="Add" class="btn btn-xs btn-success" @click="addAmendPi('Fabric')">
                                                                                <i class="ace-icon fa fa-plus-circle"> </i>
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
                                            <div class="row">
                                                    <div class="col-md-6"><h6>FOC Info</h6></div>
                                                    <div class="col-md-6 text-right">
                                                        <!-- <button type="button" class="btn btn-sm btn-success"  v-if="Object.values(foc_data).length > 0" @click="foc_select_dialog = true"><i class="fa fa-th-list"></i></button> -->
                                                    </div>
                                                </div>
                                        </div>
                                        <div class="panel-body px-0">
                                            <div class="row">
                                                <div class="col-md-12  py-0" v-if="fields.type === 2">
                                                    <table class="table custom-font-table detailTable table-bordered c-table table-sm" width="100%" cellpadding="0"
                                                    cellspacing="0" border="0">
                                                    <thead>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">SC No</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">FOC No</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Invoice No</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Supplier</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Style No.</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Order No.</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Category</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Item</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">UOM</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Garment Qty</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Consumption</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Import Qty</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Import Value</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center"><i class="ace-icon fa fa-trash"> </i></th>

                                                    </thead>
                                                    <tbody>
                                                        <template v-if="Object.values(fields.foc_items.Fabric).length > 0">
                                                            <tr v-for="(item, k) in fields.foc_items.Fabric" :key="k">
                                                                <td>{{ item.lc_contract_no }}</td>
                                                                <td>{{ item.foc_no }}</td>
                                                                <td>{{ item.invoice_no }}</td>
                                                                <td>{{ item.sup_name }}</td>
                                                                <td>{{ item.stl_no }}</td>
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
                                                                    data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeAmendFoc(k,'Fabric')">
                                                                    <i class="ace-icon fa fa-trash"> </i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr><td colspan="14" class="text-center text-danger">No Data Found</td></tr>
                                                        </template>
                                                    </tbody>
                                                    </table>
                                                </div>
                                                <div class="col-md-12  py-0" v-else>
                                                    <table class="table custom-font-table detailTable table-bordered c-table table-sm" width="100%" cellpadding="0"
                                                    cellspacing="0" border="0">
                                                        <thead>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">SC No</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Invoice No</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Supplier</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Item</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">UOM</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Garment Qty</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Consumption</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Import Qty</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Import Value</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center"><i class="ace-icon fa fa-trash"> </i></th>
                                                        </thead>
                                                    <tbody>
                                                        <template v-if="Object.values(fields.foc_items.Fabric).length > 0">
                                                            <tr v-for="(item, k) in fields.foc_items.Fabric" :key="k">
                                                                <td>
                                                                    <v-select style="width:220px;" v-model="item.sales_contract_id" :options="fields.sales_contracts" :id="`foc_sc_id_${k}`" label="sc_no"
                                                                        :reduce="(sc) => sc.sc_id" placeholder="Select L/C No">
                                                                        </v-select>
                                                                </td>
                                                                <td>
                                                                    <v-select style="width:200px;" v-model="item.import_foc_id" @input="focSupplier(item)" :options="invoiceNo" :id="`foc_id_${k}`" label="invoice_no"
                                                                    :reduce="(invoice_no) => invoice_no.id" placeholder="Select Foc Invoice No">
                                                                    </v-select>
                                                                </td>
                                                                <td>{{item.sup_name}}</td>
                                                                <td>
                                                                    <v-select style="width:220px;" v-model="item.mr_cat_item_id" @input="setItemName(item)" :options="cat_items" :id="`foc_item_${k}`" label="item_name"
                                                                    :reduce="(cat_item) => cat_item.id" placeholder="Select Item">

                                                                    </v-select>
                                                                </td>
                                                                <td>
                                                                    <v-select style="width:110px;" v-model="item.imp_uom_id" @input="setUomName(item)" :options="uoms" :id="`foc_uom_${k}`" label="measurement_short_name"
                                                                    :reduce="(uom) => uom.id"  placeholder="Select UOM">

                                                                    </v-select>
                                                                </td>
                                                                <td><input type="text" @input="consumptionCalculation(item);fabricSummary();"  v-model="item.garments_qty" :id="`foc_garments_qty_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                <td><input type="text" v-model="item.consumption" :id="`foc_consumption_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                <td><input type="text" @input="consumptionCalculation(item);fabricSummary();"  v-model="item.imp_qty" :id="`foc_imp_qty_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                <td><input type="text"  @input="fabricSummary();" v-model="item.imp_value" :id="`foc_imp_value_${k}`" class="form-control bg-white text-right" style="width:80px;margin:0 auto;"/></td>
                                                                <td class="text-center">
                                                                    <button type="button"  data-toggle="tooltip"
                                                                    data-placement="top"
                                                                    title="Remove"
                                                                    data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeAmendFoc(k,'Fabric')">
                                                                    <i class="ace-icon fa fa-trash"> </i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr><td colspan="10" class="text-center text-danger">No Data Found</td></tr>
                                                        </template>
                                                        <tr>
                                                            <td colspan="9" class="text-center"></td>
                                                            <td class="text-center">
                                                                <button type="button"  data-toggle="tooltip" data-placement="top" title="Add"
                                                                        data-original-title="Add" class="btn btn-xs btn-success" @click="addAmendFoc('Fabric')">
                                                                        <i class="ace-icon fa fa-plus-circle"> </i>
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
                                <!-- End Tab :: Fabric -->

                                <!-- Start Tab :: Accessories -->
                                <div id="tab_accessories" class="tab-pane">
                                    <div class="col-md-12"  v-if="parseInt(fields.type) === 2">
                                        <table class="table table-bordered c-table table-sm" cellpadding="0" cellspacing="0" border="0">
                                            <thead>
                                                <th class=" text-center">Item</th>
                                                <th class=" text-center">UOM</th>
                                                <!-- <th class=" text-center">Garment Qty</th> -->
                                                <th class=" text-center">Total Qty</th>
                                                <th class=" text-center">Total Value</th>
                                            </thead>
                                            <tbody>
                                                <template v-if="fields.summary['Accessories']">
                                                    <template v-for="(item,i) in Object.values(fields.summary['Accessories']['items'])">
                                                        <tr v-for="(uom,j) in item.item_uoms" :key="i+'_'+j">
                                                            <td v-if="j === 0" :rowspan="item.rowspan">{{ item.item_name }}</td>
                                                            <td class="text-center">{{ uom.uom_name }}</td>
                                                            <!-- <td class="text-center">{{ uom.garments_qty }}</td> -->
                                                            <td class="text-center">{{ uom.imp_qty }}</td>
                                                            <td class="text-right">${{ uom.imp_value }}</td>
                                                        </tr>
                                                        <!-- <tr :key="i+'_'+'2'">
                                                            <td colspan="2" class="font-weight-bold">Total</td>
                                                            <td class="font-weight-bold text-center">{{ item.garments_qty }}</td>
                                                            <td class="font-weight-bold text-center">{{ item.imp_qty }}</td>
                                                            <td class="font-weight-bold text-right">{{ item.imp_value }}</td>
                                                        </tr>
                                                        <tr :key="i+'_'+'3'"><td colspan="5" style="height:20px;"></td></tr> -->
                                                    </template>
                                                    <tr>
                                                        <td colspan="2" class="font-weight-bold">Total</td>
                                                        <!-- <td class="text-center font-weight-bold">{{ fields.summary['Fabric']['garments_qty'] }}</td> -->
                                                        <!-- <td class="text-center font-weight-bold">{{ fields.summary['Fabric']['consumption'] }}</td> -->
                                                        <td class="text-center font-weight-bold">{{ fields.summary['Accessories']['imp_qty'] }}</td>
                                                        <td class="text-right font-weight-bold">${{ fields.summary['Accessories']['imp_value'] }}</td>
                                                    </tr>
                                                </template>

                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-md-12" v-if="parseInt(fields.type) === 1">
                                        <table class="table table-bordered c-table table-sm" cellpadding="0" cellspacing="0" border="0">
                                            <thead>

                                                <th class="text-center">Item</th>
                                                <th class="text-center">UOM</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-center">Value</th>
                                            </thead>
                                            <tbody>
                                                <template v-if="fields.summary['Accessories']">
                                                    <template v-for="(item,i) in Object.values(fields.summary['Accessories'])">
                                                        <tr v-for="(uom,j) in Object.values(item.items)" :key="i+'_'+j">
                                                            <td v-if="j===0" :rowspan="Object.values(item.items).length">{{ item.item_name }}</td>
                                                            <td class="text-center">{{ uom.uom_name }}</td>
                                                            <!-- <td class="text-center">{{ uom.garments_qty }}</td>
                                                            <td class="text-center">{{ uom.consumption }}</td> -->
                                                            <td class="text-center">{{ uom.imp_qty }}</td>
                                                            <td class="text-right">${{ parseFloat(uom.imp_value).toFixed(2) }}</td>
                                                        </tr>
                                                        <!-- <tr :key="i+'_total'">
                                                            <td colspan="2"><b>{{ uom.uom_name }} Total</b></td>
                                                            <td class="text-center font-weight-bold">{{ uom.garments_qty }}</td>
                                                            <td class="text-center font-weight-bold">{{ uom.consumption }}</td>
                                                            <td class="text-center font-weight-bold">{{ uom.imp_qty }}</td>
                                                            <td class="text-right font-weight-bold">${{ parseFloat(uom.imp_value).toFixed(2) }}</td>
                                                        </tr> -->
                                                    </template>

                                                </template>

                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="panel">
                                        <div class="panel-heading">

                                            <div class="row">
                                                <div class="col-md-6"><h6>Pi Info</h6></div>
                                                <div class="col-md-6 text-right">
                                                    <!-- <button type="button" class="btn btn-sm btn-success"  v-if="Object.values(piData).length > 0" @click="pi_select_dialog = true"><i class="fa fa-th-list"></i></button> -->
                                                </div>
                                            </div>
                                        </div>
                                        <div class="panel-body px-0">
                                            <div class="row">
                                                <div class="col-md-12  py-0" v-if="fields.type === 2">
                                                    <table class="table table-bordered c-table table-sm" cellpadding="0"
                                                            cellspacing="0" border="0">
                                                        <thead>
                                                            <th style="vertical-align: middle" class="sticky-head text-center ">SC/LC No.</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center ">Amend No.</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center ">BTB ILC No.</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center ">Amend No.</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center ">Supplier</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center ">PI No</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center ">Style No</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center ">Order No</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center ">Item</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center ">UOM</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center ">Garment Qty</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center ">Consumption</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center ">PI Qty</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center ">Value</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center "><i class="ace-icon fa fa-trash"> </i></th>
                                                        </thead>
                                                        <tbody>
                                                            <template v-if="Object.values(fields.pi_items.Accessories).length > 0">
                                                                <tr v-for="(item, k) in fields.pi_items.Accessories" :key="k">
                                                                    <td>{{ item.lc_contract_no }}</td>
                                                                    <td>{{ item.sc_amend_no }}</td>
                                                                    <td>{{ item.lc_number }}</td>
                                                                    <td class="text-center">{{ item.amend_no }}</td>
                                                                    <td>{{ item.sup_name }}</td>
                                                                    <td>{{ item.pi_no }}</td>
                                                                    <td>{{ item.stl_no }}</td>
                                                                    <td>{{ item.order_code }}</td>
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
                                                                    data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeAmendPi(k,'Accessories')">
                                                                    <i class="ace-icon fa fa-trash"> </i>
                                                                    </button>
                                                                    </td>
                                                                </tr>
                                                            </template>
                                                            <template v-else>
                                                                <tr><td colspan="15" class="text-center text-danger">No Data Found</td></tr>
                                                            </template>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="col-md-12  py-0" v-else>
                                                    <table class="table table-bordered c-table table-sm" cellpadding="0"
                                                            cellspacing="0" border="0">
                                                            <thead>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">SC/LC No.</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">BTB ILC No.</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Supplier.</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Item</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">UOM</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Garment Qty</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Consumption</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">PI Qty</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center">Value</th>
                                                                <th style="vertical-align: middle" class="sticky-head text-center"><i class="ace-icon fa fa-trash"> </i></th>
                                                            </thead>
                                                            <tbody>
                                                                <template v-if="Object.values(fields.pi_items.Accessories).length > 0">
                                                                    <tr v-for="(item, k) in fields.pi_items.Accessories" :key="k">

                                                                        <td>
                                                                            <v-select style="width:220px;" v-model="item.sales_contract_id" :options="fields.sales_contracts" :id="`sc_id_${k}`" label="sc_no"
                                                                            :reduce="(sc) => sc.sc_id" placeholder="Select L/C No">
                                                                            </v-select>
                                                                        </td>
                                                                        <td>
                                                                            <v-select style="width:170px;" v-model="item.btb_master_id" :options="btbMaster" :id="`lc_number_${k}`" label="lc_number"
                                                                            :reduce="(lc_number) => lc_number.id" @input="supplier(item)" placeholder="Select ILC No">
                                                                            </v-select>
                                                                        </td>
                                                                        <td>{{ item.sup_name }}</td>
                                                                        <td>
                                                                            <v-select style="width:220px;" v-model="item.mr_cat_item_id" @input="setItemName(item)" :options="cat_items" :id="`item_${k}`" label="item_name"
                                                                            :reduce="(cat_item) => cat_item.id" placeholder="Select Item">

                                                                            </v-select>
                                                                        </td>
                                                                        <td>
                                                                            <v-select style="width:110px;" v-model="item.imp_uom_id" @input="setUomName(item)" :options="uoms" :id="`uom_${k}`" label="measurement_short_name"
                                                                            :reduce="(uom) => uom.id"  placeholder="Select UOM">

                                                                            </v-select>
                                                                        </td>
                                                                        <td><input type="text"  @input="consumptionCalculation(item);accessoriesSummary();" v-model="item.garments_qty" :id="`garments_qty_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                        <td><input type="text" v-model="item.consumption" :id="`consumption_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                        <td><input type="text"  @input="consumptionCalculation(item);accessoriesSummary();" v-model="item.imp_qty" :id="`imp_qty_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                        <td><input type="text"  @input="accessoriesSummary()" v-model="item.imp_value" :id="`imp_value_${k}`" class="form-control bg-white text-right" style="width:80px;margin:0 auto;"/></td>
                                                                        <td class="text-center">
                                                                            <button type="button"  data-toggle="tooltip" data-placement="top" title="Remove"
                                                                                data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeAmendPi(k,'Fabric')">
                                                                                <i class="ace-icon fa fa-trash"> </i>
                                                                            </button>
                                                                        </td>
                                                                    </tr>
                                                                </template>
                                                                <template v-else>
                                                                    <tr><td colspan="10" class="text-center text-danger">No Data Found</td></tr>
                                                                </template>
                                                                <tr>
                                                                    <td colspan="9" class="text-center"></td>
                                                                    <td class="text-center">
                                                                        <button type="button"  data-toggle="tooltip" data-placement="top" title="Add"
                                                                                data-original-title="Add" class="btn btn-xs btn-success" @click="addAmendPi('Accessories')">
                                                                                <i class="ace-icon fa fa-plus-circle"> </i>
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
                                            <div class="row">
                                                <div class="col-md-6"><h6>FOC Info</h6></div>
                                                <div class="col-md-6 text-right">
                                                    <!-- <button type="button" class="btn btn-sm btn-success"><i class="fa fa-th-list"></i></button> -->
                                                </div>
                                            </div>
                                        </div>
                                        <div class="panel-body px-0">
                                            <div class="row">
                                                <div class="col-md-12  py-0" v-if="fields.type === 2">
                                                    <table class="table custom-font-table detailTable table-bordered c-table table-sm" width="100%" cellpadding="0"
                                                        cellspacing="0" border="0">
                                                        <thead>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">SC No</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">FOC No</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Invoice No</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Supplier</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Style No.</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Order No.</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Category</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Item</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">UOM</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Garment Qty</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Consumption</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Import Qty</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Import Value</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center"><i class="ace-icon fa fa-trash"> </i></th>
                                                        </thead>
                                                        <tbody>
                                                            <template v-if="Object.values(fields.foc_items.Accessories).length > 0">
                                                                <tr v-for="(item, k) in fields.foc_items.Accessories" :key="k">
                                                                    <td>{{ item.lc_contract_no }}</td>
                                                                    <td>{{ item.foc_no }}</td>
                                                                    <td>{{ item.invoice_no }}</td>
                                                                    <td>{{ item.sup_name }}</td>
                                                                    <td>{{ item.stl_no }}</td>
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
                                                                    data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeAmendFoc(k,'Accessories')">
                                                                    <i class="ace-icon fa fa-trash"> </i>
                                                                    </button>
                                                                    </td>
                                                                </tr>
                                                            </template>
                                                            <template v-else>
                                                                <tr><td colspan="14" class="text-center text-danger">No Data Found</td></tr>
                                                            </template>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="col-md-12  py-0" v-else>
                                                    <table class="table custom-font-table detailTable table-bordered c-table table-sm" width="100%" cellpadding="0"
                                                    cellspacing="0" border="0">
                                                        <thead>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">SC No</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Invoice No</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Supplier</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Item</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">UOM</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Garment Qty</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Consumption</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Import Qty</th>
                                                            <th style="vertical-align: middle" class="sticky-head2 text-center">Import Value</th>
                                                            <th style="vertical-align: middle" class="sticky-head text-center"><i class="ace-icon fa fa-trash"> </i></th>
                                                        </thead>
                                                    <tbody>
                                                        <template v-if="Object.values(fields.foc_items.Accessories).length > 0">
                                                            <tr v-for="(item, k) in fields.foc_items.Accessories" :key="k">
                                                                <td>
                                                                    <v-select style="width:220px;" v-model="item.sales_contract_id" :options="fields.sales_contracts" :id="`foc_sc_id_${k}`" label="sc_no"
                                                                        :reduce="(sc) => sc.sc_id" placeholder="Select L/C No">
                                                                        </v-select>
                                                                </td>
                                                                <td>
                                                                    <v-select style="width:200px;" v-model="item.import_foc_id" @input="focSupplier(item)" :options="invoiceNo" :id="`foc_id_${k}`" label="invoice_no"
                                                                    :reduce="(invoice_no) => invoice_no.id" placeholder="Select Foc Invoice No">
                                                                    </v-select>
                                                                </td>
                                                                <td>{{item.sup_name}}</td>
                                                                <td>
                                                                    <v-select style="width:220px;" v-model="item.mr_cat_item_id" @input="setItemName(item)" :options="cat_items" :id="`foc_item_${k}`" label="item_name"
                                                                    :reduce="(cat_item) => cat_item.id" placeholder="Select Item">

                                                                    </v-select>
                                                                </td>
                                                                <td>
                                                                    <v-select style="width:110px;" v-model="item.imp_uom_id" @input="setUomName(item)" :options="uoms" :id="`foc_uom_${k}`" label="measurement_short_name"
                                                                    :reduce="(uom) => uom.id"  placeholder="Select UOM">

                                                                    </v-select>
                                                                </td>
                                                                <td><input type="text"   @input="consumptionCalculation(item);accessoriesSummary();" v-model="item.garments_qty" :id="`foc_garments_qty_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                <td><input type="text" v-model="item.consumption" :id="`foc_consumption_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                <td><input type="text"   @input="consumptionCalculation(item);accessoriesSummary();" v-model="item.imp_qty" :id="`foc_imp_qty_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                <td><input type="text"   @input="accessoriesSummary()" v-model="item.imp_value" :id="`foc_imp_value_${k}`" class="form-control bg-white text-right" style="width:80px;margin:0 auto;"/></td>
                                                                <td class="text-center">
                                                                    <button type="button"  data-toggle="tooltip"
                                                                    data-placement="top"
                                                                    title="Remove"
                                                                    data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeAmendFoc(k,'Accessories')">
                                                                    <i class="ace-icon fa fa-trash"> </i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr><td colspan="10" class="text-center text-danger">No Data Found</td></tr>
                                                        </template>
                                                        <tr>
                                                                    <td colspan="9" class="text-center"></td>
                                                                    <td class="text-center">
                                                                        <button type="button"  data-toggle="tooltip" data-placement="top" title="Add"
                                                                                data-original-title="Add" class="btn btn-xs btn-success" @click="addAmendFoc('Accessories')">
                                                                                <i class="ace-icon fa fa-plus-circle"> </i>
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
                                <!-- End Tab :: Accessories -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End -->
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
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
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
                        <div class="col-md-12 " style="margin-bottom:100px;height:80vh;">
                            <table class="table table-bordered c-table table-sm pi_child" cellpadding="0"
                                cellspacing="0" border="0">
                                <thead>
                                    <tr>
                                        <th style="vertical-align: middle" class="sticky-head3 bg-primary text-white" width="1%"></th>
                                        <th style="vertical-align: middle" class="sticky-head3 bg-primary text-white">SC No.</th>
                                        <th style="vertical-align: middle" class="sticky-head3 bg-primary text-white">SC Amend No.</th>
                                        <th style="vertical-align: middle" class="sticky-head3 bg-primary text-white">BTB ILC No.</th>
                                        <th style="vertical-align: middle" class="sticky-head3 bg-primary text-white">Amend No.</th>
                                        <th style="vertical-align: middle" class="sticky-head3 bg-primary text-white">Supplier</th>
                                        <th style="vertical-align: middle" class="sticky-head3 bg-primary text-white">PI No</th>
                                        <th style="vertical-align: middle" class="sticky-head3 bg-primary text-white">Style No</th>
                                        <th style="vertical-align: middle" class="sticky-head3 bg-primary text-white">Order No</th>
                                        <th style="vertical-align: middle" class="sticky-head3 bg-primary text-white">Category</th>
                                        <th style="vertical-align: middle" class="sticky-head3 bg-primary text-white">Item</th>
                                        <th style="vertical-align: middle" class="sticky-head3 bg-primary text-white">UOM</th>
                                        <th style="vertical-align: middle" class="sticky-head3 bg-primary text-white">Garment Qty</th>
                                        <th style="vertical-align: middle" class="sticky-head3 bg-primary text-white">Consumption</th>
                                        <th style="vertical-align: middle" class="sticky-head3 bg-primary text-white">PI Qty</th>
                                        <th style="vertical-align: middle" class="sticky-head3 bg-primary text-white">Value</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <!-- Start :: Fabric PI List-->
                                    <tr>
                                        <td style="vertical-align: middle;z-index: 99999999 !important;" class="text-center sticky-head4">
                                            <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                <input :disabled="piData.Fabric.length != 0 ? false : true" type="checkbox" class="custom-control-input" :id="'item-check-fabric'"
                                                    v-model="pi_all_check.Fabric" @click="checkPIAll('Fabric')" />
                                                <label class="custom-control-label" :for="'item-check-fabric'"></label>
                                            </div>
                                        </td>
                                        <td colspan="15" class="sticky-head4" style="vertical-align: middle"><b>Fabric</b></td>
                                    </tr>
                                    <tr>
                                        <td class="sticky-head5" style="z-index: 999999 !important;"></td>
                                        <td  class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="fabric_search_conditions.lc_contract_no" />
                                        </td>
                                        <td  class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="fabric_search_conditions.lc_amend_no" />
                                        </td>
                                        <td  class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="fabric_search_conditions.lc_number" />
                                        </td>
                                        <td  class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="fabric_search_conditions.amend_no" />
                                        </td>
                                        <td  class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="fabric_search_conditions.sup_name" />
                                        </td>
                                        <td  class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="fabric_search_conditions.pi_no" />
                                        </td>
                                        <td  class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="fabric_search_conditions.stl_no" />
                                        </td>
                                        <td  class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="fabric_search_conditions.order_code" />
                                        </td>
                                        <td  class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="fabric_search_conditions.category" />
                                        </td>
                                        <td  class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="fabric_search_conditions.item_name" />
                                        </td>
                                        <td  class="sticky-head5"></td>
                                        <td  class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="fabric_search_conditions.garments_qty" />
                                        </td>
                                        <td  class="sticky-head5"></td>
                                        <td  class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="fabric_search_conditions.imp_qty" />
                                        </td>
                                        <td  class="sticky-head5"></td>
                                    </tr>
                                    <template v-if="Object.values(piList.Fabric).length > 0">
                                        <tr v-for="(item, k) in piList.Fabric" :key="k+'+_F'" :style="item.disabled ? 'background:#ffaba9;' : ''">
                                            <td class="text-center">
                                                <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                    <input :disabled="item.disabled" type="checkbox" class="custom-control-input" :id="'fabric-item-check-' + (k+1)" v-model="item.checked" @change="selectedPIItem('Fabric')" />
                                                    <label class="custom-control-label" :for="'fabric-item-check-' + (k+1)"></label>
                                                </div>
                                            </td>
                                            <td class="text-center">{{ item.lc_contract_no }}</td>
                                            <td class="text-center">{{ item.lc_amend_no }}</td>
                                            <td class="text-center">{{ item.lc_number }}</td>
                                            <td class="text-center">{{ item.amend_no }}</td>
                                            <td class="text-center">{{ item.sup_name }}</td>
                                            <td class="text-center">{{ item.pi_no }}</td>
                                            <td class="text-center">{{ item.stl_no }}</td>
                                            <td class="text-center">{{ item.order_code }}</td>
                                            <!-- <td class="text-center">{{ item.category }}</td> -->
                                            <td>
                                                <v-select :disabled="item.disabled" v-model="item.category" :options="categories" style="width:150px;"
                                                 @input="setItemCategory(item)" placeholder="Select Category">

                                                </v-select>
                                            </td>
                                            <td>
                                                <v-select :disabled="item.disabled" v-model="item.mr_cat_item_id" :options="cat_items" label="item_name" style="width:250px;"
                                                :reduce="(cat_item) => cat_item.id" @input="setItemName(item)" placeholder="Select Item">

                                                </v-select>
                                            </td>
                                            <td>
                                                <v-select :disabled="item.disabled" v-model="item.imp_uom_id" :options="uoms" label="measurement_short_name" style="width:100px;"
                                                :reduce="(uom) => uom.id"  @input="setUOMName(item)"  placeholder="Select UOM">

                                                </v-select>
                                            </td>
                                            <td><input type="text" :disabled="item.disabled" @input="setItemData(item,'Fabric')" v-model="item.garments_qty" :id="`garments_qty_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                            <td><input type="text" :disabled="item.disabled" v-model="item.consumption" :id="`consumption_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                            <td><input type="text" :disabled="item.disabled" @input="setItemData(item,'Fabric')" v-model="item.imp_qty" :id="`imp_qty_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                            <td><input type="text" :disabled="item.disabled" @input="setItemData(item,'Fabric')" v-model="item.imp_value" :id="`imp_value_${k+1}`" class="form-control bg-white text-right" style="width:80px;margin:0 auto;"/></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td colspan="11"><b>Total</b></td>
                                            <td class="text-center"><b>{{ total_gmt_qty.Fabric }}</b></td>
                                            <td class="text-center"><b>{{ total_consumption.Fabric }}</b></td>
                                            <td class="text-center"><b>{{ total_imp_qty.Fabric }}</b></td>
                                            <td class="text-center"><b>{{ total_imp_value.Fabric }}</b></td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr><td colspan="16" class="text-center text-danger">No Data Found</td></tr>
                                    </template>
                                    <!-- End :: Fabric PI List-->

                                    <!-- Start :: Accessories PI List-->
                                    <tr>
                                        <td style="vertical-align: middle; z-index: 99999999 !important;" class="text-center sticky-head4">
                                            <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                <input :disabled="piData.Accessories.length != 0 ? false : true" type="checkbox" class="custom-control-input" :id="'item-check-accessories'"
                                                    v-model="pi_all_check.Accessories" @click="checkPIAll('Accessories')" />
                                                <label class="custom-control-label" :for="'item-check-accessories'"></label>
                                            </div>
                                        </td>
                                        <td colspan="15" class="sticky-head4" style="vertical-align: middle"><b>Accessories</b></td>
                                    </tr>
                                    <tr>
                                        <td class="sticky-head5" style="z-index: 99999 !important;"></td>
                                        <td class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="accessories_search_conditions.lc_contract_no" />
                                        </td>
                                        <td class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="accessories_search_conditions.lc_amend_no" />
                                        </td>
                                        <td class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="accessories_search_conditions.lc_number" />
                                        </td>
                                        <td class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="accessories_search_conditions.amend_no" />
                                        </td>
                                        <td class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="accessories_search_conditions.sup_name" />
                                        </td>
                                        <td class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="accessories_search_conditions.pi_no" />
                                        </td>
                                        <td class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="accessories_search_conditions.stl_no" />
                                        </td>
                                        <td class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="accessories_search_conditions.order_code" />
                                        </td>
                                        <td class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="accessories_search_conditions.category" />
                                        </td>
                                        <td class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="accessories_search_conditions.item_name" />
                                        </td>
                                        <td class="sticky-head5"></td>
                                        <td class="sticky-head5">
                                            <input class="form-control" type="text"  v-model="accessories_search_conditions.garments_qty" />
                                        </td>
                                        <td class="sticky-head5"></td>
                                        <td class="sticky-head5">
                                        <input class="form-control" type="text"  v-model="accessories_search_conditions.imp_qty" />
                                        </td>
                                        <td class="sticky-head5"></td>
                                    </tr>
                                    <template v-if="Object.values(piList.Accessories).length > 0">
                                        <tr v-for="(item, k) in piList.Accessories" :key="k+'_A'" :style="item.disabled ? 'background:#ffaba9;' : ''">
                                            <td class="text-center">
                                                <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                    <input :disabled="item.disabled" type="checkbox" class="custom-control-input" :id="'accessories-item-check-' + (k+1)" v-model="item.checked" @change="selectedPIItem('Accessories')" />
                                                    <label class="custom-control-label" :for="'accessories-item-check-' + (k+1)"></label>
                                                </div>
                                            </td>
                                            <td>{{ item.lc_contract_no }}</td>
                                            <td>{{ item.lc_amend_no }}</td>
                                            <td>{{ item.lc_number }}</td>
                                            <td class="text-center">{{ item.amend_no }}</td>
                                            <td>{{ item.sup_name }}</td>
                                            <td>{{ item.pi_no }}</td>
                                            <td>{{ item.stl_no }}</td>
                                            <td>{{ item.order_code }}</td>
                                            <!-- <td class="text-center">{{ item.category }}</td> -->
                                            <td>
                                                <v-select :disabled="item.disabled" v-model="item.category" :options="categories" style="width:150px;"
                                                 @input="setItemCategory(item)" placeholder="Select Category">

                                                </v-select>
                                            </td>
                                            <td>
                                                <v-select :disabled="item.disabled" v-model="item.mr_cat_item_id" :options="cat_items" label="item_name" style="width:250px;"
                                                :reduce="(cat_item) => cat_item.id" @input="setItemName(item)" placeholder="Select Item">

                                                </v-select>
                                            </td>
                                            <td>
                                                <v-select :disabled="item.disabled" v-model="item.imp_uom_id" :options="uoms" label="measurement_short_name" style="width:100px;"
                                                :reduce="(uom) => uom.id"  @input="setUOMName(item)"  placeholder="Select UOM">

                                                </v-select>
                                            </td>
                                            <td><input :disabled="item.disabled" type="text" @input="setItemData(item,'Accessories')" v-model="item.garments_qty" :id="`garments_qty_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                            <td><input :disabled="item.disabled" type="text" v-model="item.consumption" :id="`consumption_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                            <td><input :disabled="item.disabled" type="text" @input="setItemData(item,'Accessories')" v-model="item.imp_qty" :id="`imp_qty_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                            <td><input :disabled="item.disabled" type="text" @input="setItemData(item,'Accessories')" v-model="item.imp_value" :id="`imp_value_${k+1}`" class="form-control bg-white text-right" style="width:80px;margin:0 auto;"/></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td colspan="11"><b>Total</b></td>
                                            <td class="text-center"><b>{{ total_gmt_qty.Accessories }}</b></td>
                                            <td class="text-center"><b>{{ total_consumption.Accessories }}</b></td>
                                            <td class="text-center"><b>{{ total_imp_qty.Accessories }}</b></td>
                                            <td class="text-center"><b>{{ total_imp_value.Accessories }}</b></td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr><td colspan="16" class="text-center text-danger">No Data Found</td></tr>
                                    </template>
                                    <!-- End :: Accessories PI List-->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12 text-right">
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
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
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

                    <div class="col-md-12 "  style="margin-bottom:100px;height:80vh;">
                        <table class="table table-bordered table-striped c-table table-sm foc_child" width="100%" cellpadding="0"
                        cellspacing="0" border="0">
                        <thead>
                            <tr>
                                <th style="vertical-align: middle" class="sticky-head3 bg-primary text-white" width="1%"></th>
                                <th style="vertical-align: middle" class="sticky-head3 text-center bg-primary text-white">SC No</th>
                                <th style="vertical-align: middle" class="sticky-head3 text-center bg-primary text-white">FOC No</th>
                                <th style="vertical-align: middle" class="sticky-head3 text-center bg-primary text-white">Invoice No</th>
                                <th style="vertical-align: middle" class="sticky-head3 text-center bg-primary text-white">Supplier</th>
                                <th style="vertical-align: middle" class="sticky-head3 text-center bg-primary text-white">Style No.</th>
                                <th style="vertical-align: middle" class="sticky-head3 text-center bg-primary text-white">Order No.</th>
                                <th style="vertical-align: middle" class="sticky-head3 text-center bg-primary text-white">Category</th>
                                <th style="vertical-align: middle" class="sticky-head3 text-center bg-primary text-white">Item</th>
                                <th style="vertical-align: middle" class="sticky-head3 text-center bg-primary text-white">UOM</th>
                                <th style="vertical-align: middle" class="sticky-head3 text-center bg-primary text-white">Garment Qty</th>
                                <th style="vertical-align: middle" class="sticky-head3 text-center bg-primary text-white">Consumption</th>
                                <th style="vertical-align: middle" class="sticky-head3 text-center bg-primary text-white">Import Qty</th>
                                <th style="vertical-align: middle" class="sticky-head3 text-center bg-primary text-white">Import Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="vertical-align: middle; z-index: 99999999 !important;" class="text-center sticky-head4">
                                    <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                        <input :disabled="focData.Fabric.length != 0 ? false : true" type="checkbox" class="custom-control-input" :id="'item-check-fabric'"
                                            v-model="foc_all_check.Fabric" @click="checkFocAll('Fabric')" />
                                        <label class="custom-control-label" :for="'item-check-fabric'"></label>
                                    </div>
                                </td>
                                <td colspan="13" style="vertical-align: middle;" class="sticky-head4"><b>Fabric</b></td>
                            </tr>
                            <tr>
                                <td class="sticky-head5" style=" z-index: 99999 !important;"></td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_fabric_search_conditions.lc_contract_no" />
                                </td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_fabric_search_conditions.foc_no" />
                                </td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_fabric_search_conditions.invoice_no" />
                                </td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_fabric_search_conditions.sup_name" />
                                </td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_fabric_search_conditions.stl_no" />
                                </td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_fabric_search_conditions.order_code" />
                                </td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_fabric_search_conditions.category" />
                                </td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_fabric_search_conditions.item_name" />
                                </td>
                                <td class="sticky-head5"></td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_fabric_search_conditions.garments_qty" />
                                </td>
                                <td class="sticky-head5"></td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_fabric_search_conditions.imp_qty" />
                                </td>
                                <td class="sticky-head5"></td>
                            </tr>
                            <template v-if="Object.values(focList.Fabric).length > 0">
                                <tr v-for="(item, k) in focList.Fabric" :key="k+'_F'"   :style="item.disabled ? 'background:#ffaba9;' : ''">
                                    <td class="text-center">
                                        <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                        <input :disabled="item.disabled" type="checkbox" class="custom-control-input" :id="'fabric-item-check-' + item.id + k"
                                            v-model="item.checked" @change="selectedFocItem('Fabric')" />
                                        <label class="custom-control-label" :for="'fabric-item-check-' + item.id + k"></label>
                                        </div>
                                    </td>
                                    <td>{{ item.lc_contract_no }}</td>
                                    <td>{{ item.foc_no }}</td>
                                    <td>{{ item.invoice_no }}</td>
                                    <td>{{ item.sup_name }}</td>
                                    <td>{{ item.stl_no }}</td>
                                    <td>{{ item.order_code }}</td>
                                    <td>
                                            <v-select :disabled="item.disabled" v-model="item.category" :options="categories" style="width:150px;"
                                            @input="setItemCategory(item)" placeholder="Select Category">

                                            </v-select>
                                        </td>
                                    <td>
                                        <v-select :disabled="item.disabled" v-model="item.mr_cat_item_id" :options="cat_items" label="item_name" style="width:200px;"
                                        :reduce="(cat_item) => cat_item.id" @input="setFocItemName(item)" placeholder="Select Item">

                                        </v-select>
                                    </td>
                                    <td>
                                        <v-select :disabled="item.disabled" v-model="item.imp_uom_id" :options="uoms" label="measurement_short_name" style="width:100px;"
                                        :reduce="(uom) => uom.id"  @input="setFocUOMName(item)"  placeholder="Select UOM">

                                        </v-select>
                                    </td>
                                    <td><input :disabled="item.disabled" @input="setFocItemData(item,'Fabric')" type="text" v-model="item.garments_qty" :id="`garments_qty_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                    <td><input :disabled="item.disabled" type="text" v-model="item.consumption" :id="`consumption_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                    <td><input :disabled="item.disabled" @input="setFocItemData(item,'Fabric')" type="text" v-model="item.imp_qty" :id="`imp_qty_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                    <td><input :disabled="item.disabled" @input="setFocItemData(item,'Fabric')" type="text" v-model="item.imp_value" :id="`imp_value_${k+1}`" class="form-control bg-white text-right" style="width:80px;margin:0 auto;"/></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td colspan="9"><b>Total</b></td>
                                    <td class="text-center"><b>{{ total_foc_gmt_qty.Fabric }}</b></td>
                                    <td class="text-center"><b>{{ total_foc_consumption.Fabric }}</b></td>
                                    <td class="text-center"><b>{{ total_foc_imp_qty.Fabric }}</b></td>
                                    <td class="text-center"><b>{{ total_foc_imp_value.Fabric }}</b></td>
                                </tr>
                            </template>
                            <tr>
                                <td style="vertical-align: middle; z-index: 99999999 !important;" class="text-center sticky-head4">
                                    <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                        <input :disabled="focData.Accessories.length != 0 ? false : true" type="checkbox" class="custom-control-input" :id="'item-check-accessories'"
                                            v-model="foc_all_check.Accessories" @click="checkFocAll('Accessories')" />
                                        <label class="custom-control-label" :for="'item-check-accessories'"></label>
                                    </div>
                                </td>
                                <td colspan="13" style="vertical-align: middle;" class="sticky-head4"><b>Accessories</b></td>
                            </tr>
                            <tr>
                                <td class="sticky-head5" style=" z-index: 99999 !important;"></td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_accessories_search_conditions.lc_contract_no" />
                                </td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_accessories_search_conditions.foc_no" />
                                </td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_accessories_search_conditions.invoice_no" />
                                </td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_accessories_search_conditions.sup_name" />
                                </td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_accessories_search_conditions.stl_no" />
                                </td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_accessories_search_conditions.order_code" />
                                </td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_accessories_search_conditions.category" />
                                </td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_accessories_search_conditions.item_name" />
                                </td>
                                <td class="sticky-head5"></td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_accessories_search_conditions.garments_qty" />
                                </td>
                                <td class="sticky-head5"></td>
                                <td class="sticky-head5">
                                    <input class="form-control" type="text"  v-model="foc_accessories_search_conditions.imp_qty" />
                                </td>
                                <td class="sticky-head5"></td>
                            </tr>
                            <template v-if="Object.values(focList.Accessories).length > 0">
                                <tr v-for="(item, k) in focList.Accessories" :key="k+'_A'"  :style="item.disabled ? 'background:#ffaba9;' : ''">
                                    <td class="text-center">
                                        <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                        <input :disabled="item.disabled" type="checkbox" class="custom-control-input" :id="'accessories-item-check-' + item.id + k"
                                            v-model="item.checked" @change="selectedFocItem('Accessories')" />
                                        <label class="custom-control-label" :for="'accessories-item-check-' + item.id + k"></label>
                                        </div>
                                    </td>
                                    <td>{{ item.lc_contract_no }}</td>
                                    <td>{{ item.foc_no }}</td>
                                    <td>{{ item.invoice_no }}</td>
                                    <td>{{ item.sup_name }}</td>
                                    <td>{{ item.stl_no }}</td>
                                    <td>{{ item.order_code }}</td>
                                    <td>
                                            <v-select :disabled="item.disabled" v-model="item.category" :options="categories" style="width:150px;"
                                            @input="setItemCategory(item)" placeholder="Select Category">

                                            </v-select>
                                        </td>
                                    <td>
                                        <v-select :disabled="item.disabled" v-model="item.mr_cat_item_id" :options="cat_items" label="item_name" style="width:200px;"
                                        :reduce="(cat_item) => cat_item.id" @input="setFocItemName(item)" placeholder="Select Item">

                                        </v-select>
                                    </td>
                                    <td>
                                        <v-select :disabled="item.disabled" v-model="item.imp_uom_id" :options="uoms" label="measurement_short_name" style="width:100px;"
                                        :reduce="(uom) => uom.id"  @input="setFocUOMName(item)"  placeholder="Select UOM">

                                        </v-select>
                                    </td>
                                    <td><input :disabled="item.disabled" @input="setFocItemData(item,'Accessories')" type="text" v-model="item.garments_qty" :id="`garments_qty_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                    <td><input :disabled="item.disabled" type="text" v-model="item.consumption" :id="`consumption_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                    <td><input :disabled="item.disabled" @input="setFocItemData(item,'Accessories')" type="text" v-model="item.imp_qty" :id="`imp_qty_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                    <td><input :disabled="item.disabled" @input="setFocItemData(item,'Accessories')" type="text" v-model="item.imp_value" :id="`imp_value_${k+1}`" class="form-control bg-white text-right" style="width:80px;margin:0 auto;"/></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td colspan="9"><b>Total</b></td>
                                    <td class="text-center"><b>{{ total_foc_gmt_qty.Accessories }}</b></td>
                                    <td class="text-center"><b>{{ total_foc_consumption.Accessories }}</b></td>
                                    <td class="text-center"><b>{{ total_foc_imp_qty.Accessories }}</b></td>
                                    <td class="text-center"><b>{{ total_foc_imp_value.Accessories }}</b></td>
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
            pi_items: {Fabric:[],Accessories:[]},
            summary:[],
            foc_items: {Fabric:[],Accessories:[]},
            sales_contracts:[],
            total_contract_value:0,
            amend_date:'',
            type:1,
        },
      pi_all_check: {Fabric:false,Accessories:false},
      foc_all_check: {Fabric:false,Accessories:false},
      file_id: "",
      filesUd: [],
      piData: {Fabric:[],Accessories:[]},
      focData: {Fabric:[],Accessories:[]},
      btbMaster: [],
      invoiceNo: [],
      btb_master_id: [],
      checkedItems: {Fabric:[],Accessories:[]},
      consumption_total_pi: 0,
      pi_total: 0,
      consumption_total_foc: 0,
      foc_total: 0,
      searchValue:"",
      total_gmt_qty:{Fabric:0,Accessories:0},
      total_consumption:{Fabric:0,Accessories:0},
      total_imp_qty:{Fabric:0,Accessories:0},
      total_imp_value:{Fabric:0,Accessories:0},
      foc_total_gmt_qty:{Fabric:0,Accessories:0},
      foc_total_consumption:{Fabric:0,Accessories:0},
      foc_total_imp_qty:{Fabric:0,Accessories:0},
      foc_total_imp_value:{Fabric:0,Accessories:0},
      categories:['Fabric','Accessories'],
      delayTimeout:null,
      fabric_search_conditions: {
            pi_no:'',
            lc_contract_no:'',
            // lc_amend_no:'',
            lc_number:'',
            sup_name:'',
            amend_no:'',
            stl_no:'',
            order_code:'',
            item_name:'',
            category:'',
            garments_qty:'',
            imp_qty:'',
        },
        accessories_search_conditions:{
            pi_no:'',
            lc_contract_no:'',
            // lc_amend_no:'',
            lc_number:'',
            sup_name:'',
            amend_no:'',
            stl_no:'',
            order_code:'',
            item_name:'',
            category:'',
            garments_qty:'',
            imp_qty:'',
        },
      foc_fabric_search_conditions: {
            foc_no:'',
            invoice_no:'',
            lc_contract_no:'',
            item_name:'',
            sup_name:'',
            stl_no:'',
            order_code:'',
            category:'',
            garments_qty:'',
            imp_qty:'',
        },
        foc_accessories_search_conditions:{
            foc_no:'',
            invoice_no:'',
            lc_contract_no:'',
            item_name:'',
            sup_name:'',
            stl_no:'',
            order_code:'',
            category:'',
            garments_qty:'',
            imp_qty:'',
        },
    };
  },

  props: ["item","cat_items","uoms"],

  mounted() {
    this.filesUd = this.item;
  },

  created() {
        this.fields.type = 1;
        this.setData(1);
   },
  computed: {
    piList() {
        let resultArray = {Fabric:[],Accessories:[]};
        resultArray['Fabric'] = Array.from(this.piData['Fabric']).filter((item) => {
            const anyConditionNonEmpty = Object.values(this.fabric_search_conditions).some(value => value.trim() !== '');

            if (!anyConditionNonEmpty) {
                // If all conditions are empty, return true for all items
                return true;
            }

            return Object.entries(this.fabric_search_conditions).every(([key, conditionValue]) => {
                const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string

                // Check if condition is non-empty before filtering
                if (conditionValue.trim() === '') {
                return true;
                }

                return itemValue.includes(conditionValue.toLowerCase().trim());
            });
        });
        resultArray['Accessories'] = Array.from(this.piData['Accessories']).filter((item) => {
            const anyConditionNonEmpty = Object.values(this.accessories_search_conditions).some(value => value.trim() !== '');

            if (!anyConditionNonEmpty) {
                // If all conditions are empty, return true for all items
                return true;
            }

            return Object.entries(this.accessories_search_conditions).every(([key, conditionValue]) => {
                const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string

                // Check if condition is non-empty before filtering
                if (conditionValue.trim() === '') {
                return true;
                }

                return itemValue.includes(conditionValue.toLowerCase().trim());
            });
        });
        return resultArray;
    },
    focList() {
        let resultArray = {Fabric:[],Accessories:[]};
        resultArray['Fabric'] = Array.from(this.focData['Fabric']).filter((item) => {
            const anyConditionNonEmpty = Object.values(this.foc_fabric_search_conditions).some(value => value.trim() !== '');

            if (!anyConditionNonEmpty) {
                // If all conditions are empty, return true for all items
                return true;
            }

            return Object.entries(this.foc_fabric_search_conditions).every(([key, conditionValue]) => {
                const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string

                // Check if condition is non-empty before filtering
                if (conditionValue.trim() === '') {
                return true;
                }

                return itemValue.includes(conditionValue.toLowerCase().trim());
            });
        });
        resultArray['Accessories'] = Array.from(this.focData['Accessories']).filter((item) => {
            const anyConditionNonEmpty = Object.values(this.foc_accessories_search_conditions).some(value => value.trim() !== '');

            if (!anyConditionNonEmpty) {
                // If all conditions are empty, return true for all items
                return true;
            }

            return Object.entries(this.foc_accessories_search_conditions).every(([key, conditionValue]) => {
                const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string

                // Check if condition is non-empty before filtering
                if (conditionValue.trim() === '') {
                return true;
                }

                return itemValue.includes(conditionValue.toLowerCase().trim());
            });
        });
        return resultArray;
    },
  },
  methods: {
    supplier(item)
    {
        item.sup_name =  item.btb_master_id ? this.btbMaster.find(btb => parseInt(btb.id) === parseInt(item.btb_master_id))?.sup_name : '';
    },
    focSupplier(item)
    {
        item.sup_name =  item.import_foc_id ? this.invoiceNo.find(invoice => parseInt(invoice.id) === parseInt(item.import_foc_id))?.sup_name : '';
    },
    consumptionCalculation(item)
    {
        item.consumption = parseFloat(item.imp_qty) > 0 && parseFloat(item.garments_qty) > 0 ? parseFloat(parseFloat(item.imp_qty) / parseFloat(item.garments_qty)).toFixed(2) : 0;
    },
    fabricSummary()
    {
        clearTimeout(this.delayTimeout);
        this.delayTimeout = setTimeout(() => {
            const pi_fabric = JSON.parse(JSON.stringify(this.fields.pi_items.Fabric));
            const foc_fabric = JSON.parse(JSON.stringify(this.fields.foc_items.Fabric)).filter(item => parseFloat(item.imp_qty) > 0).map(item => ({...item,imp_value:0}));
            let data = pi_fabric.concat(foc_fabric);

            const summary = data.reduce((acc, item) => {
                acc[item.uom_name] = acc[item.uom_name] || { uom_name:'',garments_qty: 0,consumption:0,imp_qty:0,imp_value:0, items: {} };
                acc[item.uom_name].uom_name = item.uom_name;
                acc[item.uom_name].garments_qty += parseFloat(item.garments_qty) || 0;
                acc[item.uom_name].imp_qty += parseFloat(item.imp_qty) || 0;
                acc[item.uom_name].imp_value += parseFloat(item.imp_value) || 0;
                acc[item.uom_name].consumption = parseFloat(acc[item.uom_name].garments_qty) > 0 && parseFloat(acc[item.uom_name].imp_qty) > 0 ? parseFloat(parseFloat(acc[item.uom_name].imp_qty)/parseFloat(acc[item.uom_name].garments_qty)).toFixed(2) : 0;

                acc[item.uom_name].items[item.item_name] = acc[item.uom_name].items[item.item_name] || { item_name:'',garments_qty: 0,consumption:0,imp_qty:0,imp_value:0, details: [] };
                acc[item.uom_name].items[item.item_name].item_name = item.item_name;
                acc[item.uom_name].items[item.item_name].garments_qty += parseInt(item.garments_qty) || 0;
                acc[item.uom_name].items[item.item_name].imp_qty += parseInt(item.imp_qty) || 0;
                acc[item.uom_name].items[item.item_name].imp_value += parseInt(item.imp_value) || 0;
                acc[item.uom_name].items[item.item_name].consumption = parseFloat(acc[item.uom_name].items[item.item_name].garments_qty) > 0 && parseFloat(acc[item.uom_name].items[item.item_name].imp_qty) > 0 ? parseFloat(parseFloat(acc[item.uom_name].items[item.item_name].imp_qty)/parseFloat(acc[item.uom_name].items[item.item_name].garments_qty)).toFixed(2) : 0;;
                acc[item.uom_name].items[item.item_name].details.push(item);
                return acc;
            }, {});
            this.fields.summary['Fabric'] = [];
            if(Object.values(summary).length > 0)
            {
                this.fields.summary['Fabric'] = Object.values(summary);
            }
        }, 800);
    },
    accessoriesSummary()
    {
        clearTimeout(this.delayTimeout);
        this.delayTimeout = setTimeout(() => {
            const pi_accessories = JSON.parse(JSON.stringify(this.fields.pi_items.Accessories)).filter(item => parseFloat(item.imp_qty) > 0);
            const foc_accessories = JSON.parse(JSON.stringify(this.fields.foc_items.Accessories)).filter(item => parseFloat(item.imp_qty) > 0).map(item => ({...item,imp_value:0}));
            const data = pi_accessories.concat(foc_accessories);
            const summary = data.reduce((acc, item) => {

                acc[item.item_name] = acc[item.item_name] || { item_name:'',garments_qty: 0,consumption:0,imp_qty:0,imp_value:0, items: {} };
                acc[item.item_name].item_name = item.item_name;
                acc[item.item_name].garments_qty += parseFloat(item.garments_qty) || 0;
                acc[item.item_name].imp_qty += parseFloat(item.imp_qty) || 0;
                acc[item.item_name].imp_value += parseFloat(item.imp_value) || 0;
                acc[item.item_name].consumption = parseFloat(acc[item.item_name].garments_qty) > 0 && parseFloat(acc[item.item_name].imp_qty) > 0 ? parseFloat(parseFloat(acc[item.item_name].imp_qty)/parseFloat(acc[item.item_name].garments_qty)).toFixed(2) : 0;

                acc[item.item_name].items[item.uom_name] = acc[item.item_name].items[item.uom_name] || { uom_name:'',garments_qty: 0,consumption:0,imp_qty:0,imp_value:0, details: [] };
                acc[item.item_name].items[item.uom_name].uom_name = item.uom_name;
                acc[item.item_name].items[item.uom_name].garments_qty += parseInt(item.garments_qty) || 0;
                acc[item.item_name].items[item.uom_name].imp_qty += parseInt(item.imp_qty) || 0;
                acc[item.item_name].items[item.uom_name].imp_value += parseInt(item.imp_value) || 0;
                acc[item.item_name].items[item.uom_name].consumption = parseFloat(acc[item.item_name].items[item.uom_name].garments_qty) > 0 && parseFloat(acc[item.item_name].items[item.uom_name].imp_qty) > 0 ? parseFloat(parseFloat(acc[item.item_name].items[item.uom_name].sumImpQty)/parseFloat(acc[item.item_name].items[item.uom_name].garments_qty)).toFixed(2) : 0;;
                acc[item.item_name].items[item.uom_name].details.push(item);
                return acc;
            }, {});
            this.fields.summary['Accessories'] = [];
            if(Object.values(summary).length > 0)
            {
                this.fields.summary['Accessories'] = Object.values(summary);
            }
        }, 800);
    },
    setItemName(item)
    {
        item.item_name = this.cat_items.find(value => value.id === item.mr_cat_item_id)?.item_name;
    },
    setUomName(item)
    {
        item.uom_name = this.uoms.find(value => value.id === item.imp_uom_id)?.measurement_short_name;
    },
    addAmendPi(type)
    {
        if(type === 'Fabric')
        {
            this.fields.pi_items.Fabric.push({
                sales_contract_id:'',
                btb_master_id:'',
                mr_cat_item_mcat_id:1,
                mr_cat_item_id:'',
                imp_uom_id:'',
                garments_qty:'',
                consumption:'',
                imp_qty:'',
                imp_value:'',
                item_name:'',
                uom_name:'',
                sup_name:''
            });
        }else{
            this.fields.pi_items.Accessories.push({
                sales_contract_id:'',
                btb_master_id:'',
                mr_cat_item_mcat_id:2,
                mr_cat_item_id:'',
                imp_uom_id:'',
                garments_qty:'',
                consumption:'',
                imp_qty:'',
                imp_value:'',
                item_name:'',
                uom_name:'',
                sup_name:''
            });
        }
    },
    addAmendFoc(type)
    {
        if(type === 'Fabric')
        {
            this.fields.foc_items.Fabric.push({
                sales_contract_id:'',
                import_foc_id:'',
                mr_cat_item_mcat_id:1,
                mr_cat_item_id:'',
                imp_uom_id:'',
                garments_qty:'',
                consumption:'',
                imp_qty:'',
                imp_value:'',
                item_name:'',
                uom_name:'',
                sup_name:''
            });
        }else{
            this.fields.foc_items.Accessories.push({
                sales_contract_id:'',
                import_foc_id:'',
                mr_cat_item_mcat_id:2,
                mr_cat_item_id:'',
                imp_uom_id:'',
                garments_qty:'',
                consumption:'',
                imp_qty:'',
                imp_value:'',
                item_name:'',
                uom_name:'',
                sup_name:''
            });
        }
    },
    setData(type)
    {
        this.fields.type = type;
        this.fields.pi_items.Fabric = [];
        this.fields.foc_items.Fabric = [];
        this.fields.pi_items.Accessories = [];
        this.fields.foc_items.Accessories = [];
        if(parseInt(this.fields.type) === 1)
        {
            this.fields.summary = {Fabric:[],Accessories:[]};
            this.addAmendPi('Fabric');
            this.addAmendPi('Accessories');
            this.addAmendFoc('Fabric');
            this.addAmendFoc('Accessories');
        }else{
            this.fields.summary = [];
        }
    },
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
    removeAmendPi(k,type)
    {
        this.fields.pi_items[type].splice(k, 1);
        // this.summary();
        if(type === 'Fabric')
        {
            this.fabricSummary();
        }else{
            this.accessoriesSummary();
        }

    },
    removeAmendFoc(k,type)
    {
        this.fields.foc_items[type].splice(k, 1);
        // this.summary();
        if(type === 'Fabric')
        {
            this.fabricSummary();
        }else{
            this.accessoriesSummary();
        }
    },
    selectItem() {
        let total_checked = 0,total_fabric = 0,total_accessories = 0;
        let pi_data = {Fabric:[],Accessories:[]};
        Object.values(this.piList['Fabric']).forEach((item) => {
            if(item.checked === true)
            {
                total_checked++;
                total_fabric++;
                pi_data['Fabric'].push(item);
            }
        });
        Object.values(this.piList['Accessories']).forEach((item) => {
            if(item.checked === true)
            {
                total_checked++;
                total_accessories++;
                pi_data['Accessories'].push(item);
            }
        });
        if (total_checked > 0) {
            this.pi_search_loading = true;
            this.fields.summary = [];
            // this.fields.pi_items = pi_data;
            if(total_fabric > 0)
            {
                Object.values(pi_data['Fabric']).forEach((item) => {
                    this.fields.pi_items['Fabric'].push(item);
                });
            }
            if(total_accessories > 0)
            {
                Object.values(pi_data['Accessories']).forEach((item) => {
                    this.fields.pi_items['Accessories'].push(item);
                });
            }
            this.summary();
        }else{
            $.notify('Please checked at least one data','error');
        }
    },
    calculateTotalQty(type)
    {
        let gmt_qty=0,imp_qty=0,imp_value = 0;
        this.total_gmt_qty[type] = 0;
        this.total_consumption[type] = 0;
        this.total_imp_qty[type] = 0;
        this.total_imp_value[type] = 0;

        Object.values(this.piList[type]).forEach((item) => {
            if(item.checked === true)
            {
                gmt_qty += parseFloat(item.garments_qty);
                imp_qty += parseFloat(item.imp_qty);
                imp_value += parseFloat(item.imp_value);
            }
            if(item.disabled === true)
            {
                gmt_qty += parseFloat(item.garments_qty);
                imp_qty += parseFloat(item.imp_qty);
                imp_value += parseFloat(item.imp_value);
            }
        });
        this.total_gmt_qty[type] = parseInt(gmt_qty);
        this.total_consumption[type] = parseInt(gmt_qty) > 0 ? parseFloat(parseInt(imp_qty)/parseInt(gmt_qty)).toFixed(2) : 0;
        this.total_imp_qty[type] = parseInt(imp_qty);
        this.total_imp_value[type] = parseFloat(imp_value).toFixed(2);
    },

    calculateTotalFocQty(type)
    {
        let gmt_qty=0,imp_qty=0,imp_value = 0;
        this.foc_total_gmt_qty[type] = 0;
        this.foc_total_consumption[type] = 0;
        this.foc_total_imp_qty[type] = 0;
        this.foc_total_imp_value[type] = 0;

        Object.values(this.focList[type]).forEach((item) => {
            if(item.checked === true)
            {
                gmt_qty += parseFloat(item.garments_qty);
                imp_qty += parseFloat(item.imp_qty);
                imp_value += parseFloat(item.imp_value);
            }
            if(item.disabled === true)
            {
                gmt_qty += parseFloat(item.garments_qty);
                imp_qty += parseFloat(item.imp_qty);
                imp_value += parseFloat(item.imp_value);
            }
        });
        this.foc_total_gmt_qty[type] = parseInt(gmt_qty);
        this.foc_total_consumption[type] = parseInt(gmt_qty) > 0 ? parseFloat(parseInt(imp_qty)/parseInt(gmt_qty)).toFixed(2) : 0;
        this.foc_total_imp_qty[type] = parseInt(imp_qty);
        this.foc_total_imp_value[type] = parseFloat(imp_value).toFixed(2);
    },

    selectFocItem() {
        let total_checked = 0,total_fabric = 0,total_accessories = 0;
        let foc_data = {Fabric:[],Accessories:[]};
        Object.values(this.focList['Fabric']).forEach((item) => {
            if(item.checked === true)
            {
                total_checked++;
                total_fabric++;
                foc_data['Fabric'].push(item);
            }
        });
        Object.values(this.focList['Accessories']).forEach((item) => {
            if(item.checked === true)
            {
                total_checked++;
                total_accessories++;
                foc_data['Accessories'].push(item);
            }
        });
        if (total_checked > 0) {
            this.foc_search_loading = true;
            this.fields.summary = [];
            if(total_fabric > 0)
            {
                Object.values(foc_data['Fabric']).forEach((item) => {
                    this.fields.foc_items['Fabric'].push(item);
                });
            }
            if(total_accessories > 0)
            {
                Object.values(foc_data['Accessories']).forEach((item) => {
                    this.fields.foc_items['Accessories'].push(item);
                });
            }
            this.summary();
        }else{
            $.notify('Please checked at least one data','error');
        }

    },

    summary()
    {
        axios
            .post("/commercial/import/ud/get_ud_amend_summary",{ pi_data:this.fields.pi_items,foc_data:this.fields.foc_items})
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
        this.foc_fabric_search_conditions={
            foc_no:'',
            invoice_no:'',
            lc_contract_no:'',
            item_name:'',
            sup_name:'',
            stl_no:'',
            order_code:'',
            category:'',
            garments_qty:'',
            imp_qty:'',
        };
        this.foc_accessories_search_conditions={
            foc_no:'',
            invoice_no:'',
            lc_contract_no:'',
            item_name:'',
            sup_name:'',
            stl_no:'',
            order_code:'',
            category:'',
            garments_qty:'',
            imp_qty:'',
        };
        this.foc_search_loading = true;
        this.saveButton = false;
        this.checkedItems = {Fabric:[],Accessories:[]};
        this.focData =  {Fabric:[],Accessories:[]};
        this.foc_all_check =  {Fabric:false,Accessories:false};
        this.searchValue = "";
        axios
          .post("/commercial/import/ud/get_child_foc_info" ,{foc_id:this.fields.foc_id})
          .then((response) => {
            this.foc_search_loading = false;
            this.foc_data = response.data.foc_child_info;
            if(response.data.foc_child_info?.Fabric !== undefined)
            {
                this.focData.Fabric = Object.values(response.data.foc_child_info.Fabric);
            }
            if(response.data.foc_child_info?.Accessories !== undefined)
            {
                this.focData.Accessories = Object.values(response.data.foc_child_info.Accessories);
            }
            this.checkPrevFocAll();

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
        this.fabric_search_conditions={
            pi_no:'',
            lc_contract_no:'',
            lc_amend_no:'',
            lc_number:'',
            sup_name:'',
            amend_no:'',
            stl_no:'',
            order_code:'',
            item_name:'',
            category:'',
            garments_qty:'',
            imp_qty:'',
        };
        this.accessories_search_conditions={
            pi_no:'',
            lc_contract_no:'',
            lc_amend_no:'',
            lc_number:'',
            sup_name:'',
            amend_no:'',
            stl_no:'',
            order_code:'',
            item_name:'',
            category:'',
            garments_qty:'',
            imp_qty:'',
        };
        this.saveButton = false;
        this.piData = {Fabric:[],Accessories:[]};
        this.checkedItems = {Fabric:[],Accessories:[]};
        this.pi_all_check = {Fabric:false,Accessories:false};
        this.pi_search_loading = true;
        this.searchValue = "";
        axios
          .post("/commercial/import/ud/get_pi_info", {file_id:this.fields.file_id,lc:this.fields.lc})
          .then((response) => {
            this.pi_search_loading = false;
            if(response.data.pi_data?.Fabric !== undefined)
            {
                this.piData.Fabric = Object.values(response.data.pi_data.Fabric);
            }
            if(response.data.pi_data?.Accessories !== undefined)
            {
                this.piData.Accessories = Object.values(response.data.pi_data.Accessories);
            }

            this.checkPrevPIAll();
            this.pi_dialog = false;
            this.foc_dialog = false;
            this.pi_select_dialog = true;
            // this.total_gmt_qty={Fabric:0,Accessories:0};
            // this.total_consumption={Fabric:0,Accessories:0};
            // this.total_imp_qty={Fabric:0,Accessories:0};
            // this.total_imp_value={Fabric:0,Accessories:0};
          })
          .catch((err) => {
            console.log(err);
          });

      }
    },
    checkPrevPIAll() {

        this.pi_all_check = {Fabric:false,Accessories:false};
        let fabric_count = 0;
        if (this.piData['Fabric'].length > 0) {
            if(Object.values(this.fields.pi_items['Fabric']).length > 0)
            {
                Object.values(this.fields.pi_items['Fabric']).forEach((amend_item) => {
                    Object.values(this.piData['Fabric']).forEach((item) => {
                        if((parseInt(amend_item.amend_no) === parseInt(item.amend_no)) && (parseInt(amend_item.btb_master_id) === parseInt(item.btb_master_id)) && (parseInt(amend_item.cm_pi_master_id) === parseInt(item.cm_pi_master_id))
                        && (parseInt(amend_item.cm_pi_details_id) === parseInt(item.cm_pi_details_id)))
                        {
                            item.disabled = true;
                        }
                    });
                });
            }
            Object.values(this.piData['Fabric']).forEach((item) => {
                if(item.disabled)
                {
                    item.checked = false;
                    fabric_count++;
                }else{
                    item.checked = false;
                    item.disabled = false;
                }
            });
            if(this.piData['Fabric'].length === fabric_count)
            {
                this.pi_all_check['Fabric'] = true;
            }
        } else {
            Object.values(this.piData['Fabric']).forEach((item) => {
                item.checked = false;
            });
        }
        this.calculateTotalQty('Fabric');
        let accessories_count = 0;
        if (this.piData['Accessories'].length > 0) {
            if(Object.values(this.fields.pi_items['Accessories']).length > 0)
            {
                Object.values(this.fields.pi_items['Accessories']).forEach((amend_item) => {
                    Object.values(this.piData['Accessories']).forEach((item) => {
                        if((parseInt(amend_item.amend_no) === parseInt(item.amend_no)) && (parseInt(amend_item.btb_master_id) === parseInt(item.btb_master_id)) && (parseInt(amend_item.cm_pi_master_id) === parseInt(item.cm_pi_master_id))
                        && (parseInt(amend_item.cm_pi_details_id) === parseInt(item.cm_pi_details_id)))
                        {
                            item.disabled = true;
                        }
                    });
                });
            }
            Object.values(this.piData['Accessories']).forEach((item) => {
                if(item.disabled)
                {
                    item.checked = false;
                    fabric_count++;
                }else{
                    item.checked = false;
                    item.disabled = false;
                }
            });
            if(this.piData['Accessories'].length === accessories_count)
            {
                this.pi_all_check['Accessories'] = true;
            }
        } else {
            Object.values(this.piData['Accessories']).forEach((item) => {
                item.checked = false;
            });
        }
        this.calculateTotalQty('Accessories');
    },
    checkPrevFocAll() {
        this.foc_all_check = {Fabric:false,Accessories:false};
        let fabric_count = 0;
        if (this.focData['Fabric'].length > 0) {
            if(Object.values(this.fields.foc_items['Fabric']).length > 0)
            {
                Object.values(this.fields.foc_items['Fabric']).forEach((amend_item) => {
                    Object.values(this.focData['Fabric']).forEach((item) => {
                        if((parseInt(amend_item.amend_no) === parseInt(item.amend_no)) && (parseInt(amend_item.btb_master_id) === parseInt(item.btb_master_id)) && (parseInt(amend_item.cm_pi_master_id) === parseInt(item.cm_pi_master_id))
                        && (parseInt(amend_item.cm_pi_details_id) === parseInt(item.cm_pi_details_id)))
                        {
                            item.disabled = true;
                        }
                    });
                });
            }
            Object.values(this.focData['Fabric']).forEach((item) => {
                if(item.disabled)
                {
                    item.checked = false;
                    fabric_count++;
                }else{
                    item.checked = false;
                    item.disabled = false;
                }
            });
            if(this.focData['Fabric'].length === fabric_count)
            {
                this.foc_all_check['Fabric'] = true;
            }
        } else {
            Object.values(this.focData['Fabric']).forEach((item) => {
                item.checked = false;
            });
        }
        this.calculateTotalFocQty('Fabric');
        let accessories_count = 0;
        if (this.focData['Accessories'].length > 0) {
            if(Object.values(this.fields.foc_items['Accessories']).length > 0)
            {
                Object.values(this.fields.foc_items['Accessories']).forEach((amend_item) => {
                    Object.values(this.focData['Accessories']).forEach((item) => {
                        if((parseInt(amend_item.amend_no) === parseInt(item.amend_no)) && (parseInt(amend_item.btb_master_id) === parseInt(item.btb_master_id)) && (parseInt(amend_item.cm_pi_master_id) === parseInt(item.cm_pi_master_id))
                        && (parseInt(amend_item.cm_pi_details_id) === parseInt(item.cm_pi_details_id)))
                        {
                            item.disabled = true;
                        }
                    });
                });
            }
            Object.values(this.focData['Accessories']).forEach((item) => {
                if(item.disabled)
                {
                    item.checked = false;
                    fabric_count++;
                }else{
                    item.checked = false;
                    item.disabled = false;
                }
            });
            if(this.focData['Accessories'].length === accessories_count)
            {
                this.pi_all_check['Accessories'] = true;
            }
        } else {
            Object.values(this.focData['Accessories']).forEach((item) => {
                item.checked = false;
            });
        }
        this.calculateTotalFocQty('Accessories');
    },
    slectFileNo() {
        this.fields.lc= [];
        this.fields.foc_id= [];
        this.fields.pi_items= {Fabric:[],Accessories:[]};
        this.fields.summary=[];
        this.fields.foc_items= {Fabric:[],Accessories:[]};
        this.fields.sales_contracts=[];
        this.fields.total_contract_value=0;
        this.pi_all_check= {Fabric:false,Accessories:false};
        this.foc_all_check= {Fabric:false,Accessories:false};
        this.piData= {};
        this.focData= {};
        this.btbMaster= [];
        this.invoiceNo= [];
        this.btb_master_id= [];
        this.checkedItems= {Fabric:[],Accessories:[]};
        this.consumption_total_pi= 0;
        this.pi_total= 0;
        this.consumption_total_foc= 0;
        this.foc_total= 0;
        this.setData(1);
        if(this.fields.file_id) {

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

    checkPIAll(type) {

      this.pi_all_check[type] = !this.pi_all_check[type];
      if (this.piList[type].length > 0 && this.pi_all_check[type] === true) {
        Object.values(this.piList[type]).forEach((item) => {
            if(!item.disabled)
            {
                item.checked = true;
            }
        });
      } else {
        Object.values(this.piList[type]).forEach((item) => {
            if(!item.disabled)
            {
                item.checked = false;
            }
        });
      }
      this.calculateTotalQty(type);
    },

    checkFocAll(type) {
        this.foc_all_check[type] = !this.foc_all_check[type];
        if (this.focList[type].length > 0 && this.foc_all_check[type] === true) {
            Object.values(this.focList[type]).forEach((item) => {
                if(!item.disabled)
                {
                    item.checked = true;
                }
            });
        } else {
            Object.values(this.focList[type]).forEach((item) => {
                if(!item.disabled)
                {
                    item.checked = true;
                }
            });
        }
        this.calculateTotalFocQty(type);
    },


    selectedPIItem(type) {
        let total_checked = 0;
        Object.values(this.piList[type]).forEach((item) => {
            if(item.checked === true)
            {
                total_checked++;
            }

        });
        if (this.piList[type].length === total_checked) {
            this.pi_all_check[type] = true;
        }else {
            this.pi_all_check[type] = false;
        }
        this.calculateTotalQty(type);
    },

    selectedFocItem(type) {
        let total_checked = 0;
        Object.values(this.focList[type]).forEach((item) => {
            if(item.checked === true)
            {
                total_checked++;
            }
        });
        if (this.focList[type].length === total_checked) {
            this.foc_all_check[type] = true;
        }else {
            this.foc_all_check[type] = false;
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
    setItemData(item,type)
    {
        item.consumption = parseFloat(item.garments_qty) > 0 ? parseFloat(item.imp_qty/item.garments_qty).toFixed(2) : 0;
        this.calculateTotalQty(type);
    },
    setFocItemData(item,type)
    {
        item.consumption = parseFloat(item.garments_qty) > 0 ? parseFloat(item.imp_qty/item.garments_qty).toFixed(2) : 0;
        this.calculateTotalFocQty(type);
    }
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
/*
.c-table{
    white-space: nowrap;
}*/
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
    z-index:999;
}
.sticky-head2{
    position:sticky;
    top:0;
    background: #fff;
}
.sticky-head3{
    position: sticky;
    top: -15px;
    background: #0796a5 !important;
    color: white;
    z-index: 999999 !important;
}
.sticky-head4{
    position:sticky;
    top:17px;
    background: #fff;
    z-index: 99999 !important;
}
.sticky-head5{
    position:sticky;
    top:45px;
    background: #fff;
    z-index: 999 !important;
}
.pi_child tr>th:first-child,.pi_child tr>td:first-child,
.foc_child tr>th:first-child,.foc_child tr>td:first-child
 {
  position: sticky;
  left: -15px;
  z-index: 9999;
  background: white;
}

</style>
