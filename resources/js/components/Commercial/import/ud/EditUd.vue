<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel">

                <div class="panel-body">
                    <div class="modal-content-result content-result" id="body_result_section">
                        <div class="panel mb-0">
                            <div class="panel-body pb-0">
                                <div class="row">
                                    <div class="col-2">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="file_no" class="form-control"
                                                v-model="fields.file_no" autocomplete="off" readonly />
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
                                    <div class="col-4" style="display: flex;justify-content: space-between;">
                                        <div class="form-group">
                                            <button type="button" class="btn btn-success btn-sm" style="width:100px;"
                                            @click="showBTBListModal">
                                            <i class="fa fa-plus" aria-hidden="true"></i>PI
                                            </button>
                                        </div>
                                        <div class="form-group">
                                            <button type="button" class="btn btn-success btn-sm" style="width:100px;"
                                            @click="showFOCListModal">
                                            <i class="fa fa-plus" aria-hidden="true"></i>FOC
                                            </button>
                                        </div>
                                        <div class="form-group">
                                            <button type="button" class="btn btn-primary btn-sm" @click="saveUd()"> <i v-if="save_btn_loading" class="fa fa-spinner fa-spin"></i><i class="fa fa-floppy-o" aria-hidden="true"></i> Update</button>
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

                        <!-- Start :: UD Total Summary -->
                        <div class="panel-body p-0">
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
                                                    <table class="table table-bordered c-table table-sm" cellpadding="0" cellspacing="0" border="0">
                                                        <thead>

                                                            <th class="text-center">UOM</th>
                                                            <th class="text-center">Item</th>
                                                            <th class="text-center">Garment Qty</th>
                                                            <th class="text-center">Consumption</th>
                                                            <th class="text-center">Total Qty</th>
                                                            <th class="text-center">Total Value</th>
                                                        </thead>
                                                        <tbody>
                                                            <template v-if="fields.summary['Fabric']">
                                                                <template v-for="(item,i) in fields.summary['Fabric'].cat_items">
                                                                    <tr v-for="(uom,j) in item.item_uoms" :key="i+'_'+j">
                                                                        <td v-if="j===0" :rowspan="item.rowspan">{{ item.uom_name }}</td>
                                                                        <td class="text-center">{{ uom.item_name }}</td>
                                                                        <td class="text-center">{{ uom.garments_qty }}</td>
                                                                        <td class="text-center">{{ uom.consumption }}</td>
                                                                        <td class="text-center">{{ uom.imp_qty }}</td>
                                                                        <td class="text-right">{{ uom.imp_value }}</td>
                                                                    </tr>
                                                                    <tr :key="i+'_'+item.item_name">
                                                                        <td colspan="2" class="font-weight-bold">Total</td>
                                                                        <td class="text-center font-weight-bold">{{ item.garments_qty }}</td>
                                                                        <td class="text-center font-weight-bold">{{ item.consumption }}</td>
                                                                        <td class="text-center font-weight-bold">{{ item.imp_qty }}</td>
                                                                        <td class="text-right font-weight-bold">{{ item.imp_value }}</td>
                                                                    </tr>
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
                        <!-- End :: UD Total SUmmary -->

                        <!-- Start :: UD Amend -->
                        <div class="row">
                            <div class="col form-horizontal">
                                <div class="panel-heading">
                                    <h6>Amend List</h6>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-11">
                                        <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                                            <li v-for="(item, k) in fields.amends" :key="k" class="nav-item" style="position:relative;margin-right: 20px;">
                                                <a @click="amend_index = k" data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true"
                                                    :href="'#tab_' + item.amend_no" :class="k === amend_index ? 'active' : ''">
                                                    <i class="green ace-icon fa fa-list bigger-120"></i>
                                                    Amend:
                                                    <span style="font-weight: 600;">{{ item.amend_no }}</span>
                                                </a>
                                                <button v-if="k !== 0 && k === (fields.amends.length - 1)" type="button" class="btn btn-danger btn-sm" @click="removeAmend(k)" :title="`Remove Amend: ${item.amend_no}`" style="position: absolute;top: -10px; right: -10px;border-radius: 50%;padding: 0px;width: 25px;height: 25px;"><i class="fa fa-close"></i></button>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-1 text-right">
                                        <button type="button" class="btn btn-success btn-sm" @click="addMoreAmend" title="Add More Amend"><i class="fa fa-plus-circle"></i></button>
                                    </div>
                                    <hr />
                                    <div class="col-md-12">
                                        <div class="tabbable">
                                            <div class="tab-content no-border">
                                                <div v-for="(amend, k) in fields.amends" :key="k" :id="'tab_' + amend.amend_no" class="tab-pane" :class="k === amend_index ? ' in active' : ''">
                                                    <div class="panel-body p-0">
                                                        <div class="row">
                                                            <div class="col form-horizontal">
                                                                <ul class="nav nav-pills mb-2 mt-2 d-flex" id="pills-tab" role="tablist">
                                                                    <li class="nav-item">
                                                                        <a data-toggle="tab" class="amend-active-tav nav-link active" role="tab" aria-controls="home" aria-selected="true" :href="`#tab_fabric_${amend.amend_no}`">Amend: {{ amend.amend_no }} Fabric Summary</a>
                                                                    </li>
                                                                    <li class="nav-item">
                                                                        <a data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" :href="`#tab_accessories_${amend.amend_no}`">Amend: {{ amend.amend_no }} Accessories Summary</a>
                                                                    </li>
                                                                </ul>
                                                                <hr />
                                                                <div class="tabbable">
                                                                    <div class="tab-content no-border">
                                                                        <div :id="`tab_fabric_${amend.amend_no}`" class="tab-pane in active">
                                                                            <div class="col-md-12">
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
                                                                                        <template v-if="amend.summary['Fabric']">
                                                                                            <template v-for="(item,i) in amend.summary['Fabric'].cat_items">
                                                                                                <tr v-for="(uom,j) in item.item_uoms" :key="i+'_'+j">
                                                                                                    <td v-if="j===0" :rowspan="item.rowspan">{{ item.uom_name }}</td>
                                                                                                    <td class="text-center">{{ uom.item_name }}</td>
                                                                                                    <td class="text-center">{{ uom.garments_qty }}</td>
                                                                                                    <td class="text-center">{{ uom.consumption }}</td>
                                                                                                    <td class="text-center">{{ uom.imp_qty }}</td>
                                                                                                    <td class="text-right">{{ uom.imp_value }}</td>
                                                                                                </tr>
                                                                                                <tr :key="i+'_'+item.item_name">
                                                                                                    <td colspan="2" class="font-weight-bold">Total</td>
                                                                                                    <td class="text-center font-weight-bold">{{ item.garments_qty }}</td>
                                                                                                    <td class="text-center font-weight-bold">{{ item.consumption }}</td>
                                                                                                    <td class="text-center font-weight-bold">{{ item.imp_qty }}</td>
                                                                                                    <td class="text-right font-weight-bold">{{ item.imp_value }}</td>
                                                                                                </tr>
                                                                                            </template>

                                                                                        </template>

                                                                                    </tbody>
                                                                                </table>
                                                                            </div>

                                                                        </div>
                                                                        <div :id="`tab_accessories_${amend.amend_no}`" class="tab-pane">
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
                                                                                        <template v-if="amend.summary['Accessories']">
                                                                                            <template v-for="(item,i) in amend.summary['Accessories'].cat_items">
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
                                                    <div class="panel">
                                                        <div class="panel-heading">
                                                            <h6>PI Info</h6>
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
                                                                            </thead>
                                                                            <tbody>
                                                                                <template v-if="Object.values(amend.pi_items).length > 0">
                                                                                    <tr v-for="(item, k) in amend.pi_items" :key="k">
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
                                                                                    </tr>
                                                                                </template>
                                                                                <template v-else>
                                                                                    <tr><td colspan="12" class="text-center text-danger">No Data Found</td></tr>
                                                                                </template>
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
                                                                <table class="table custom-font-table detailTable table-bordered c-table table-sm" width="100%" cellpadding="0"
                                                                    cellspacing="0" border="0">
                                                                    <thead>
                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Invoice No</th>
                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Category</th>
                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Item</th>
                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">UOM</th>
                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Garment Qty</th>
                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Consumption</th>
                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Import Qty</th>
                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Import Value</th>
                                                                    </thead>
                                                                    <tbody>
                                                                    <template v-if="Object.values(amend.foc_items).length > 0">
                                                                        <tr v-for="(item, k) in amend.foc_items" :key="k">
                                                                            <td>{{ item.invoice_no }}</td>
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
                                                                        <tr><td colspan="8" class="text-center text-danger">No Data Found</td></tr>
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
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- End :: UD Amend -->

                    </div>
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
                                            <v-select v-model="lc_id" :options="btbMaster" label="lc_number"
                                            :reduce="(lc_number) => JSON.stringify(lc_number.id)" placeholder="Select L/C No" multiple>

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
                                            <v-select v-model="foc_id" :options="invoiceNo" label="invoice_no"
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
                            <!-- <div class="icon-input col-md-11 p-0 m-0 offset-md-8">
                                <input class="form-control float-right bg-white" style="width: 250px" type="text"
                                    v-model="searchValue" placeholder="Search..." />
                                <i class="fa fa-search"></i>
                            </div> -->
                            <div class="col-md-12 table-responsive" style="margin-bottom:100px;">
                                <table class="table table-bordered table-striped c-table table-sm" cellpadding="0"
                                    cellspacing="0" border="0">
                                    
                                    <tbody>
                                        
                                        <tr>
                                            <td style="vertical-align: middle" class="sticky-head text-center">
                                                <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                    <input :disabled="piData.length != 0 ? false : true" type="checkbox" class="custom-control-input" :id="'item-check-pi'"
                                                        v-model="pi_all_check" @click="checkPIAll()" />
                                                    <label class="custom-control-label" :for="'item-check-pi'"></label>
                                                </div>
                                            </td>
                                            <td style="vertical-align: middle" class="sticky-head text-center">ILC No.</td>
                                            <td style="vertical-align: middle" class="sticky-head text-center">Amend No.</td>
                                            <td style="vertical-align: middle" class="sticky-head text-center">Supplier</td>
                                            <td style="vertical-align: middle" class="sticky-head text-center">PI No</td>
                                            <td style="vertical-align: middle" class="sticky-head text-center">Order No</td>
                                            <td style="vertical-align: middle" class="sticky-head text-center">Category</td>
                                            <td style="vertical-align: middle" class="sticky-head text-center">Item</td>
                                            <td style="vertical-align: middle" class="sticky-head text-center">UOM</td>
                                            <td style="vertical-align: middle" class="sticky-head text-center">Garment Qty</td>
                                            <td style="vertical-align: middle" class="sticky-head text-center">Consumption</td>
                                            <td style="vertical-align: middle" class="sticky-head text-center">PI Qty</td>
                                            <td style="vertical-align: middle" class="sticky-head text-center">Value</td>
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
                                                <tr v-for="(item, k) in piList" :key="k">
                                                    <td class="text-center">
                                                        <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                            <input type="checkbox" class="custom-control-input" :id="'item-check-' + (k+1)" v-model="item.checked" @change="selectedPIItem()" />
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
                                                            <v-select v-model="item.mr_cat_item_id" :options="cat_items" label="item_name" style="width:200px;"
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
                        <div class="col-md-12 table-responsive" style="margin-bottom:100px;">
                            <table class="table table-bordered table-striped c-table table-sm" width="100%" cellpadding="0"
                            cellspacing="0" border="0">
                            <thead>
                                <tr>
                                <th style="vertical-align: middle" width="2%" class="sticky-head text-center">
                                    <div class="
                                    custom-control custom-checkbox custom-control-inline
                                    move-checkbox
                                ">
                                    <input :disabled="foc_data.length != 0 ? false : true" type="checkbox" class="custom-control-input"
                                        :id="'item-check-foc'" v-model="foc_all_check" @click="checkFocAll()" />
                                    <label class="custom-control-label" :for="'item-check-foc'"></label>
                                    </div>
                                </th>
                                <th style="vertical-align: middle" class="sticky-head text-center">Invoice No</th>
                                <th style="vertical-align: middle" class="sticky-head text-center">Category</th>
                                <th style="vertical-align: middle" class="sticky-head text-center">Item</th>
                                <th style="vertical-align: middle" class="sticky-head text-center">UOM</th>
                                <th style="vertical-align: middle" class="sticky-head text-center">Garment Qty</th>
                                <th style="vertical-align: middle" class="sticky-head text-center">Consumption</th>
                                <th style="vertical-align: middle" class="sticky-head text-center">Import Qty</th>
                                <th style="vertical-align: middle" class="sticky-head text-center">Import Value</th>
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
                                        <td>{{ item.invoice_no }}</td>
                                        <td class="text-center">{{ item.category }}</td>
                                        <td>
                                                <v-select v-model="item.mr_cat_item_id" :options="cat_items" label="item_name" style="width:200px;"
                                                :reduce="(cat_item) => cat_item.id" @input="setFocItemName(item)" placeholder="Select Item">

                                                </v-select>
                                            </td>
                                            <td>
                                                <v-select v-model="item.uom_id" :options="uoms" label="measurement_short_name" style="width:100px;"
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
name: "EditUd",
components: {},
data() {
    return {
        save_btn_loading: false,
        pi_search_loading: false,
        foc_search_loading: false,
        pi_select_dialog: false,
        foc_select_dialog: false,
        FocInfoModal: false,
        pi_dialog: false,
        foc_dialog: false,
        base_url: window.location.origin,
        fields: {
            id:"",
            file_id: "",
            file_no: "",
            ud_no: '',
            ud_date: '',
            remarks: '',
            summary: [],
            amends:[],
            pi_items: [],
            foc_items: [],
            sales_contracts: [],
            total_contract_value: 0
        },
        lc_id:[],
        foc_id:[],
        amend_index:0,
        pi_all_check: false,
        foc_all_check: false,
        file_id: "",
        filesUd: [],
        piData: [],
        foc_data: [],
        btbMaster: [],
        invoiceNo: [],
        checkedItems: [],
        consumption_total_pi: 0,
        pi_total: 0,
        consumption_total_foc: 0,
        foc_total: 0,
        searchValue: "",
        search_conditions: {
            pi_no:'',
            lc_number:'',
            sup_name:'',
            amend_no:'',
            order_code:'',
            item_name:'',
            category:''
        },
        total_gmt_qty:0,
        total_consumption:0,
        total_imp_qty:0,
        categories:['Fabric','Accessories']
    };
},

props: ["item","cat_items","uoms"],

mounted() {

},

created() {
    this.fields.id        = this.item.id;
    this.fields.file_id   = this.item.file_id;
    this.fields.file_no   = this.item.file_no;
    this.fields.ud_no     = this.item.ud_no;
    this.fields.ud_date   = this.item.ud_date;
    this.fields.remarks   = this.item.remarks;
    this.fields.summary   = JSON.parse(this.item.summary);
    this.fields.amends    = this.item.amends;
    this.slectFileNo();
    this.fields.pi_items = [];
    this.fields.foc_items = [];
    if(Object.values(this.fields.amends).length > 0)
    {
        Object.values(this.fields.amends).forEach(amend => {
            if(Object.values(amend.pi_items).length > 0){
                Object.values(amend.pi_items).forEach(pi => {
                    this.fields.pi_items.push(pi);
                });
            }
            if(Object.values(amend.foc_items).length > 0){
                Object.values(amend.foc_items).forEach(foc => {
                    this.fields.foc_items.push(foc);
                });
            }
        });
    }
},
computed: {
    piList() {
            let resultArray = this.piData;
            // if (this.searchValue != "" && this.searchValue) {
            //     resultArray = resultArray.filter((item) => {
            //         return (
            //             item.pi_no?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
            //             item.bl_no?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
            //             item.lc_number?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
            //             item.amend_no?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
            //             item.order_code?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
            //             item.item_name?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
            //             item.category?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
            //             item.uom_name?.toLowerCase().includes(this.searchValue.toLowerCase().trim())
            //         );
            //     });
            // }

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
    addMoreAmend(){
        let amend = 0;
        if(this.fields.amends.length > 0)
        {
            amend = parseInt(this.fields.amends[this.fields.amends.length - 1].amend_no) + 1;
        }
        this.amend_index = this.fields.amends.length;
        this.fields.amends.push({
            id:"",
            amend_no:amend,
            summary:[],
            pi_items:[],
            lc_id:[],
            foc_items:[],
            foc_id:[],
        });
    },
    removeAmend(index){
        this.fields.amends.splice(index, 1);
        this.amend_index = 0;
        this.amend_pi_foc();
    },
    showBTBListModal(){
        this.lc_id = [];
        this.lc_id = this.fields.amends[this.amend_index].lc_id;
        this.pi_dialog = true;
    },
    showFOCListModal(){
        this.foc_id = [];
        this.foc_id = this.fields.amends[this.amend_index].foc_id;
        this.foc_dialog = true;
    },
    amend_pi_foc()
    {
        this.fields.pi_items = [];
        this.fields.foc_items = [];
        if(Object.values(this.fields.amends).length > 0)
        {
            Object.values(this.fields.amends).forEach(amend => {
                if(Object.values(amend.pi_items).length > 0){
                    Object.values(amend.pi_items).forEach(pi => {
                        this.fields.pi_items.push(pi);
                    });
                }
                if(Object.values(amend.foc_items).length > 0){
                    Object.values(amend.foc_items).forEach(foc => {
                        this.fields.foc_items.push(foc);
                    });
                }
            });
            this.ud_summary();
        }
    },

    ud_summary()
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
    amend_summary()
    {
        axios
            .post("/commercial/import/ud/get_ud_summary",{ pi_data:this.fields.amends[this.amend_index].pi_items,foc_data:this.fields.amends[this.amend_index].foc_items})
            .then((response) => {
                this.fields.amends[this.amend_index].summary = response.data;
                // this.pi_search_loading = false;
                // this.foc_search_loading = false;
                // this.pi_select_dialog = false;
                // this.pi_dialog = false;
                // this.foc_dialog = false;
                // this.foc_select_dialog = false;
                this.amend_pi_foc();
            })
            .catch((err) => {
                console.log(err);
            });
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
    sendFocId() {
        if (this.foc_id.length > 0) {
            this.fields.amends[this.amend_index].foc_id = [];
            this.fields.amends[this.amend_index].foc_id = this.foc_id;
            this.foc_search_loading = true;
            this.saveButton = false;
            this.checkedItems = [];
            this.foc_data = [];
            this.foc_all_check = false;
            this.searchValue = "";
            axios
            .post("/commercial/import/ud/get_child_foc_info" ,{foc_id:this.foc_id,amend_id:this.fields.amends[this.amend_index].id})
                .then((response) => {
                    this.foc_data = response.data.foc_child_info;
                    this.checkPrevFocAll();
                    this.foc_search_loading = false;
                    this.pi_select_dialog = false;
                    this.pi_dialog = false;
                    this.foc_dialog = false;
                    this.foc_select_dialog = true;
                }).catch((err) => {
                    console.log(err);
                });

        }
    },

    searchPiItem() {
        if (this.lc_id.length > 0) {
            this. search_conditions = {
                pi_no:'',
                lc_number:'',
                sup_name:'',
                amend_no:'',
                order_code:'',
                item_name:'',
                category:''
            };
            this.fields.amends[this.amend_index].lc_id = [];
            this.fields.amends[this.amend_index].lc_id = this.lc_id;
            this.saveButton = false;
            this.piData = [];
            this.checkedItems = [];
            this.pi_all_check = false;
            this.pi_search_loading = true;
            this.searchValue = "";
            axios
                .post("/commercial/import/ud/get_pi_info", {file_id:this.fields.file_id,lc:this.lc_id,amend_id:this.fields.amends[this.amend_index].id})
                .then((response) => {
                    this.pi_search_loading = false;
                    this.piData = Object.values(response.data.pi_data);
                    this.checkPrevPIAll();
                    this.pi_dialog = false;
                    this.foc_dialog = false;
                    this.pi_select_dialog = true;
                }).catch((err) => {
                    console.log(err);
                });

        }
    },

    slectFileNo() {
        if (this.fields.file_id) {

        axios.get(`/commercial/import/ud/filter/${this.fields.file_id}`)
            .then((response) => {
            this.btbMaster = response.data.btbMaster;
            this.invoiceNo = response.data.invoiceNo;
            this.fields.sales_contracts = response.data.sales_contracts;
            this.fields.total_contract_value = response.data.total_sc_value;
            }).catch((error) => {
                console.log(error);
                this.errors = true;
            });
        }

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
                .post("/commercial/import/ud-update", this.fields)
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
            this.fields.amends[this.amend_index].pi_items = [];
            this.fields.amends[this.amend_index].summary = [];
            this.fields.amends[this.amend_index].pi_items = pi_data;
            this.amend_summary();
        }else{
            $.notify('Please checked at least one data','error');
        }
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
            this.fields.amends[this.amend_index].foc_items = [];
            this.fields.amends[this.amend_index].summary = [];
            this.fields.amends[this.amend_index].foc_items = foc_data;
            this.amend_summary();
        }else{
            $.notify('Please checked at least one data','error');
        }

    },

    checkPrevPIAll() {
        this.pi_all_check = false;
        let count = 0;
        if (this.piList.length > 0) {
            Object.values(this.piList).forEach((item) => {
                if(parseInt(item.checked) === 1)
                {
                    item.checked = true;
                    count++;
                }else{
                    item.checked = false;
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
        this.calculateTotalQty();
    },

    checkPrevFocAll() {
        this.foc_all_check = false;
        let count = 0;
        if (this.focList.length > 0) {
            Object.values(this.focList).forEach((item) => {
                if(parseInt(item.checked) === 1)
                {
                    item.checked = true;
                    count++;
                }else{
                    item.checked = false;
                }
            });
            if(this.focList.length === count)
            {
                this.foc_all_check = true;
            }
        } else {
            Object.values(this.focList).forEach((item) => {
            item.checked = false;
            });
        }
    },
    checkPIAll() {
        this.pi_all_check = !this.pi_all_check;
        if (this.piList.length > 0 && this.pi_all_check === true) {
            Object.values(this.piList).forEach((item) => {
                item.checked = true;
            });
        } else {
            Object.values(this.piList).forEach((item) => {
                item.checked = false;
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
                        parseInt(uom.id) == parseInt(item.uom_id)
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
</style>
