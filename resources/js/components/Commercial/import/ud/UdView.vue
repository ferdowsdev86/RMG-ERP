<template>
    <div class="row">
        <div class="col-sm-8" style="position: absolute; top: 67px; right: 90px; width: 780px;">
            <button type="button"
                class="btn btn-sm btn-outline-primary hidden-print mr-2" @click="downloadDocs('forwarding')">
                <i class="ace-icon la la-file-word bigger-120"></i>
                UD Forwarding
            </button>
            <button type="button"
                class="btn btn-sm btn-outline-danger hidden-print mr-2" @click="generatePdf('forwarding')">
                <i class="ace-icon la la-file-pdf bigger-120"></i>
                UD Forwarding
            </button>
            <button type="button"
                class="btn btn-sm btn-outline-primary hidden-print mr-2" @click="downloadDocs('amendment')">
                <i class="ace-icon la la-file-word bigger-120"></i>
                Amendment Certificate
            </button>
            <button type="button"
                class="btn btn-sm btn-outline-danger hidden-print mr-2" @click="generatePdf('amendment')">
                <i class="ace-icon la la-file-pdf bigger-120"></i>
                Amendment Certificate
            </button>
        </div>
        
        <div class="col-sm-12">
            <div class="panel">

                <div class="panel-body">
                    <div class="modal-content-result content-result" id="body_result_section">
                        <div class="panel mb-0">
                            <div class="panel-body pb-0">
                                <div class="row">
                                    <table class="table table-sm table-bordered">
                                        <tbody>
                                            <tr>
                                                <td width="10%" style="border-right:1px solid white;"><b>File No.</b> </td><td width="40%" style="border-left:1px solid white;"><b>: </b>{{ fields.file_no }}</td>
                                                <td width="40%" style="border-right:1px solid white;text-align:right;"><b>UD No.:</b> </td><td width="20%" style="border-left:1px solid white;text-align:right;">{{ fields.ud_no }}</td>
                                            </tr>
                                            <tr>
                                                <td style="border-right:1px solid white;"><b>Remarks</b> </td><td style="border-left:1px solid white;"><b>:</b>{{ fields.remarks}}</td>
                                                <td style="border-right:1px solid white;text-align:right;"><b>UD Date:</b></td><td style="border-left:1px solid white;text-align:right;"> {{ fields.ud_date }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row" v-if="fields.sales_contracts.length">
                                    <div class="col px-0">
                                        <div class="panel-heading">
                                            <h6>Sales Contract List</h6>
                                        </div>
                                    </div>
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <th class="bg-primary font-weight-bold text-center">Unit</th>
                                            <th class="bg-primary font-weight-bold text-center">Buyer</th>
                                            <th class="bg-primary font-weight-bold text-center">Sales Contract NO.</th>
                                            <th class="bg-primary font-weight-bold text-center">Value</th>
                                            <th class="bg-primary font-weight-bold text-center">Shipment Date</th>
                                            <th class="bg-primary font-weight-bold text-center">Expiry Date</th>
                                        </thead>
                                        <tbody>
                                            <template  v-if="Object.values(fields.sales_contracts).length > 0">
                                                <tr v-for="(sc,i) in fields.sales_contracts" :key="i">
                                                    <td class="text-center">{{ sc.unit }}</td>
                                                    <td class="text-center">{{ sc.buyer }}</td>
                                                    <td class="text-center">{{ sc.sc_no }}</td>
                                                    <td class="text-right">$ {{ sc.sc_value }}</td>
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

                                <div class="row">
                                    <div class="col px-0">
                                        <div class="panel-heading">
                                            <h6>ILC List</h6>
                                        </div>
                                    </div>
                                    <table class="table table-bordered table-sm mt-2">
                                        <thead>
                                            <th class="bg-primary font-weight-bold text-center">BBK Ref. NO.</th>
                                            <th class="bg-primary font-weight-bold text-center">Value</th>
                                        </thead>
                                        <tbody>
                                            <template  v-if="Object.values(item.btb_lcs).length > 0">
                                                <tr v-for="(lc,i) in item.btb_lcs" :key="i">
                                                    <td class="text-center">{{ lc.lc_number }}</td>
                                                    <td class="text-right">$ {{ parseFloat(lc.lc_value).toFixed(2) }}</td>
                                                </tr>
                                            </template>
                                            <template  v-else>
                                                <tr><td colspan="2" class="text-center text-danger">No Data Found</td></tr>
                                            </template>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th class="font-weight-bold text-right">Total</th>
                                                <th class="font-weight-bold text-right">$ {{ parseFloat(item.btb_lc_value).toFixed(2) }}</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                         <!-- Start :: UD Total Summary -->
                         <div class="panel-body p-0">
                            <div class="col px-0">
                                <div class="panel-heading">
                                    <h6>Summary</h6>
                                </div>
                            </div>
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
                                                            <th class="text-center">Fabric Qty</th>
                                                            <th class="text-center">Total Value</th>
                                                        </thead>
                                                        <tbody>
                                                            <template v-if="fields.summary?.Fabric">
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

                                            </div>
                                            <div id="tab_accessories" class="tab-pane">
                                                <div class="col-md-12">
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
                                    <div class="col-md-12">
                                        <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                                            <li v-for="(item, k) in fields.amends" :key="k" class="nav-item" style="position:relative;margin-right: 20px;">
                                                <a @click="amend_index = k" data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true"
                                                    :href="'#tab_' + item.amend_no" :class="k === amend_index ? 'active' : ''">
                                                    <i class="green ace-icon fa fa-list bigger-120"></i>
                                                    Amend:
                                                    <span style="font-weight: 600;">{{ item.amend_no }}</span>
                                                </a>

                                            </li>
                                        </ul>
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
                                                                        <!-- Start Tab :: Fabric -->
                                                                        <div :id="`tab_fabric_${amend.amend_no}`" class="tab-pane in active">
                                                                            <div class="col-md-12" v-if="parseInt(amend.type) === 2">
                                                                                <table class="table table-bordered c-table table-sm" cellpadding="0" cellspacing="0" border="0">
                                                                                    <thead>

                                                                                        <th class="text-center bg-primary">UOM</th>
                                                                                        <th class="text-center bg-primary">Item</th>
                                                                                        <th class="text-center bg-primary">Garment Qty</th>
                                                                                        <th class="text-center bg-primary">Consumption</th>
                                                                                        <th class="text-center bg-primary">Fabric Qty</th>
                                                                                        <th class="text-center bg-primary">Total Value</th>
                                                                                    </thead>
                                                                                    <tbody>

                                                                                        <template v-if="amend.summary?.Fabric">
                                                                                            <template v-if="amend.summary.Fabric?.items === undefined">

                                                                                                <template v-for="(item,i) in amend.summary['Fabric'].cat_items">
                                                                                                    <tr v-for="(uom,j) in item.item_uoms" :key="i+'_'+j">
                                                                                                        <td v-if="j===0" :rowspan="item.rowspan">{{ item.uom_name }}</td>
                                                                                                        <td class="text-center">{{ uom.item_name }}</td>
                                                                                                        <!-- <td class="text-center">{{ uom.garments_qty }}</td>
                                                                                                        <td class="text-center">{{ uom.consumption }}</td>
                                                                                                        <td class="text-center">{{ uom.imp_qty }}</td>
                                                                                                        <td class="text-right">{{ uom.imp_value }}</td>-->
                                                                                                        <td v-if="j===0" :rowspan="item.rowspan" class="text-center">{{ item.garments_qty }}</td>
                                                                                                        <td v-if="j===0" :rowspan="item.rowspan" class="text-center">{{ item.consumption }}</td>
                                                                                                        <td v-if="j===0" :rowspan="item.rowspan" class="text-center">{{ item.imp_qty }}</td>
                                                                                                        <td v-if="j===0" :rowspan="item.rowspan" class="text-right">{{ item.imp_value }}</td>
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
                                                                                            <template v-else>

                                                                                                <template v-for="(item,i) in Object.values(amend.summary['Fabric']['items'])">
                                                                                                    <tr v-for="(uom,j) in item.item_uoms" :key="i+'_'+j">
                                                                                                        <td v-if="j===0" :rowspan="item.rowspan">{{ item.uom_name }}</td>
                                                                                                        <td class="text-center">{{ uom.item_name }}</td>
                                                                                                        <td v-if="j===0" :rowspan="item.rowspan" class="text-center font-weight-bold">{{ item.garments_qty }}</td>
                                                                                                        <td v-if="j===0" :rowspan="item.rowspan" class="text-center font-weight-bold">{{ item.consumption }}</td>
                                                                                                        <td v-if="j===0" :rowspan="item.rowspan" class="text-center font-weight-bold">{{ item.imp_qty }}</td>
                                                                                                        <td v-if="j===0" :rowspan="item.rowspan" class="text-right font-weight-bold">{{ item.imp_value }}</td>
                                                                                                    </tr>
                                                                                                </template>
                                                                                                <tr>
                                                                                                    <td colspan="2" class="font-weight-bold">Total</td>
                                                                                                    <td class="text-center font-weight-bold">{{ amend.summary['Fabric']['garments_qty'] }}</td>
                                                                                                    <td class="text-center font-weight-bold">{{ amend.summary['Fabric']['consumption'] }}</td>
                                                                                                    <td class="text-center font-weight-bold">{{ amend.summary['Fabric']['imp_qty'] }}</td>
                                                                                                    <td class="text-right font-weight-bold">{{ amend.summary['Fabric']['imp_value'] }}</td>
                                                                                                </tr>
                                                                                            </template>

                                                                                        </template>

                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                            <div class="col-md-12" v-if="parseInt(amend.type) === 1">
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
                                                                                        <template v-if="amend.summary?.Fabric">
                                                                                            <template v-for="(uom,i) in Object.values(amend.summary['Fabric'])">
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


                                                                            <div class="panel" v-if="parseInt(amend.amend_type) === 1">
                                                                                <div class="panel-heading">
                                                                                    <h6>PI Info</h6>
                                                                                </div>
                                                                                <div class="panel-body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12 table-responsive" v-if="parseInt(amend.type) === 2">
                                                                                            <table class="table table-bordered c-table table-sm" cellpadding="0"
                                                                                                    cellspacing="0" border="0">
                                                                                                    <thead>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">SC/LC No.</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Amend No.</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">BBK Ref. No.</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Amend No.</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Supplier</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">PI No</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Style No</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Order No</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Item</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">UOM</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Garment Qty</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Consumption</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">PI Qty</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Value</th>
                                                                                                    </thead>
                                                                                                    <tbody>
                                                                                                        <template v-if="Object.values(amend.pi_items.Fabric).length > 0">
                                                                                                            <tr v-for="(item, l) in amend.pi_items.Fabric" :key="l">
                                                                                                                <td>{{ item.lc_contract_no }}</td>
                                                                                                                <td>{{ item.sc_amend_no }}</td>
                                                                                                                <td>{{ item.lc_number }}</td>
                                                                                                                <td class="text-center">{{ item.amend_no }}</td>
                                                                                                                <td>{{ item.sup_name }}</td>
                                                                                                                <td>{{ item.pi_no }}</td>
                                                                                                                <td>{{ item.stl_no }}</td>
                                                                                                                <td>{{ item.order_code }}</td>
                                                                                                                <!-- <td class="text-center">{{ item.category }}</td> -->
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
                                                                                        <div class="col-md-12 table-responsive" v-else>
                                                                                            <table class="table table-bordered c-table table-sm" cellpadding="0"
                                                                                                    cellspacing="0" border="0">
                                                                                                    <thead>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">SC/LC No.</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">BBK Ref. No.</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Item</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">UOM</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Garment Qty</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Consumption</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">PI Qty</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Value</th>
                                                                                                    </thead>
                                                                                                    <tbody>
                                                                                                        <template v-if="Object.values(amend.pi_items.Fabric).length > 0">
                                                                                                            <tr v-for="(item, l) in amend.pi_items.Fabric" :key="l">
                                                                                                                <td>{{ item.lc_contract_no }}</td>
                                                                                                                <td>{{ item.lc_number }}</td>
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
                                                                            <div class="panel" v-if="parseInt(amend.amend_type) === 1">
                                                                                <div class="panel-heading">
                                                                                    <h6>FOC Info</h6>
                                                                                </div>
                                                                                <div class="panel-body">
                                                                                    <div class="row">
                                                                                        <div class="col table-responsive" v-if="parseInt(amend.type) === 2">
                                                                                            <table class="table table-bordered c-table table-sm" width="100%" cellpadding="0"
                                                                                                cellspacing="0" border="0">
                                                                                                <thead>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">FOC No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Invoice No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Supplier</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Order No.</th>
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
                                                                                                    <tr v-for="(item, l) in amend.foc_items" :key="l">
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
                                                                                                    <tr><td colspan="10" class="text-center text-danger">No Data Found</td></tr>
                                                                                                </template>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </div>
                                                                                        <div class="col table-responsive" v-else>
                                                                                            <table class="table table-bordered c-table table-sm" width="100%" cellpadding="0"
                                                                                                cellspacing="0" border="0">
                                                                                                <thead>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">SC No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Invoice No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Supplier</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Item</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">UOM</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Garment Qty</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Consumption</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Import Qty</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Import Value</th>
                                                                                                </thead>
                                                                                                <tbody>
                                                                                                <template v-if="Object.values(amend.foc_items).length > 0">
                                                                                                    <tr v-for="(item, l) in amend.foc_items" :key="l">
                                                                                                        <td>{{ item.lc_contract_no }}</td>
                                                                                                        <td>{{ item.invoice_no }}</td>
                                                                                                        <td>{{ item.sup_name }}</td>
                                                                                                        <td>{{ item.item_name }}</td>
                                                                                                        <td class="text-center">{{ item.uom_name }}</td>
                                                                                                        <td class="text-center">{{item.garments_qty}}</td>
                                                                                                        <td class="text-center">{{item.consumption}}</td>
                                                                                                        <td class="text-center">{{item.imp_qty}}</td>
                                                                                                        <td class="text-right">{{item.imp_value}}</td>

                                                                                                    </tr>
                                                                                                </template>
                                                                                                <template v-else>
                                                                                                    <tr><td colspan="9" class="text-center text-danger">No Data Found</td></tr>
                                                                                                </template>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                        <!-- End Tab :: Fabric -->

                                                                        <!-- Start Tab :: Accessories -->
                                                                        <div :id="`tab_accessories_${amend.amend_no}`" class="tab-pane">
                                                                            <div class="col-md-12" v-if="parseInt(amend.type) === 2">
                                                                                <table class="table table-bordered c-table table-sm" cellpadding="0" cellspacing="0" border="0">
                                                                                    <thead>
                                                                                        <th class="text-center bg-primary">Item</th>
                                                                                        <th class="text-center bg-primary">UOM</th>
                                                                                        <!-- <th class="text-center bg-primary">Garment Qty</th> -->
                                                                                        <th class="text-center bg-primary">Total Qty</th>
                                                                                        <th class="text-center bg-primary">Total Value</th>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        <template v-if="amend.summary['Accessories']">
                                                                                            <template v-if="amend.summary.Accessories?.items === undefined">
                                                                                                <template v-for="(item,i) in amend.summary['Accessories'].cat_items">
                                                                                                    <tr v-for="(uom,j) in item.item_uoms" :key="i+'_'+j">
                                                                                                        <td v-if="j === 0" :rowspan="item.rowspan">{{ item.item_name }}</td>
                                                                                                        <td class="text-center">{{ uom.uom_name }}</td>
                                                                                                        <!-- <td class="text-center">{{ uom.garments_qty }}</td> -->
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
                                                                                            <template v-else>
                                                                                                <template v-for="(item,i) in Object.values(amend.summary['Accessories']['items'])">
                                                                                                    <tr v-for="(uom,j) in item.item_uoms" :key="i+'_'+j">
                                                                                                        <td v-if="j === 0" :rowspan="item.rowspan">{{ item.item_name }}</td>
                                                                                                        <td class="text-center">{{ uom.uom_name }}</td>
                                                                                                        <!-- <td class="text-center">{{ uom.garments_qty }}</td> -->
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
                                                                                                <tr>
                                                                                                    <td colspan="2" class="font-weight-bold">Total</td>
                                                                                                    <!-- <td class="text-center font-weight-bold">{{ amend.summary['Fabric']['garments_qty'] }}</td>
                                                                                                    <td class="text-center font-weight-bold">{{ amend.summary['Fabric']['consumption'] }}</td> -->
                                                                                                    <td class="text-center font-weight-bold">{{ amend.summary['Accessories']['imp_qty'] }}</td>
                                                                                                    <td class="text-right font-weight-bold">{{ amend.summary['Accessories']['imp_value'] }}</td>
                                                                                                </tr>
                                                                                            </template>

                                                                                        </template>

                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                            <div class="col-md-12" v-if="parseInt(amend.type) === 1">
                                                                                <table class="table table-bordered c-table table-sm" cellpadding="0" cellspacing="0" border="0">
                                                                                    <thead>

                                                                                        <th class="text-center">Item</th>
                                                                                        <th class="text-center">UOM</th>
                                                                                        <th class="text-center">Qty</th>
                                                                                        <th class="text-center">Value</th>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        <template v-if="amend.summary['Accessories']">
                                                                                            <template v-for="(item,i) in Object.values(amend.summary['Accessories'])">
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

                                                                            <div class="panel"  v-if="parseInt(amend.amend_type) === 1">
                                                                                <div class="panel-heading">
                                                                                    <h6>PI Info</h6>
                                                                                </div>
                                                                                <div class="panel-body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12 table-responsive" v-if="parseInt(amend.type) === 2">
                                                                                            <table class="table table-bordered c-table table-sm" cellpadding="0"
                                                                                                    cellspacing="0" border="0">
                                                                                                <thead>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">SC/LC No.</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Amend No.</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">BBK Ref. No.</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Amend No.</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Supplier</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">PI No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Style No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Order No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Item</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">UOM</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Garment Qty</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Consumption</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">PI Qty</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Value</th>
                                                                                                </thead>
                                                                                                <tbody>
                                                                                                    <template v-if="Object.values(amend.pi_items.Accessories).length > 0">
                                                                                                        <tr v-for="(item, l) in amend.pi_items.Accessories" :key="l">
                                                                                                            <td>{{ item.lc_contract_no }}</td>
                                                                                                            <td>{{ item.sc_amend_no }}</td>
                                                                                                            <td>{{ item.lc_number }}</td>
                                                                                                            <td class="text-center">{{ item.amend_no }}</td>
                                                                                                            <td>{{ item.sup_name }}</td>
                                                                                                            <td>{{ item.pi_no }}</td>
                                                                                                            <td>{{ item.stl_no }}</td>
                                                                                                            <td>{{ item.order_code }}</td>
                                                                                                            <!-- <td class="text-center">{{ item.category }}</td> -->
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
                                                                                        <div class="col-md-12 table-responsive" v-else>
                                                                                            <table class="table table-bordered c-table table-sm" cellpadding="0"
                                                                                                    cellspacing="0" border="0">
                                                                                                <thead>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">SC/LC No.</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">BBK Ref. No.</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Item</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">UOM</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Garment Qty</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Consumption</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">PI Qty</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Value</th>
                                                                                                </thead>
                                                                                                <tbody>
                                                                                                    <template v-if="Object.values(amend.pi_items.Accessories).length > 0">
                                                                                                        <tr v-for="(item, l) in amend.pi_items.Accessories" :key="l">
                                                                                                            <td>{{ item.lc_contract_no }}</td>
                                                                                                            <td>{{ item.lc_number }}</td>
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
                                                                            <div class="panel"  v-if="parseInt(amend.amend_type) === 1">
                                                                                <div class="panel-heading">
                                                                                    <h6>FOC Info</h6>
                                                                                </div>
                                                                                <div class="panel-body">
                                                                                    <div class="row">
                                                                                        <div class="col table-responsive" v-if="parseInt(amend.type) === 2">
                                                                                            <table class="table table-bordered c-table table-sm" width="100%" cellpadding="0"
                                                                                                cellspacing="0" border="0">
                                                                                                <thead>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">FOC No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Invoice No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Supplier</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Order No.</th>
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
                                                                                                    <tr v-for="(item, l) in amend.foc_items" :key="l">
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
                                                                                                    <tr><td colspan="10" class="text-center text-danger">No Data Found</td></tr>
                                                                                                </template>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </div>
                                                                                        <div class="col table-responsive" v-else>
                                                                                            <table class="table table-bordered c-table table-sm" width="100%" cellpadding="0"
                                                                                                cellspacing="0" border="0">
                                                                                                <thead>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">SC No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Invoice No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Supplier</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Item</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">UOM</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Garment Qty</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Consumption</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Import Qty</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Import Value</th>
                                                                                                </thead>
                                                                                                <tbody>
                                                                                                <template v-if="Object.values(amend.foc_items).length > 0">
                                                                                                    <tr v-for="(item, l) in amend.foc_items" :key="l">
                                                                                                        <td>{{ item.lc_contract_no }}</td>
                                                                                                        <td>{{ item.invoice_no }}</td>
                                                                                                        <td>{{ item.sup_name }}</td>
                                                                                                        <td>{{ item.item_name }}</td>
                                                                                                        <td class="text-center">{{ item.uom_name }}</td>
                                                                                                        <td class="text-center">{{item.garments_qty}}</td>
                                                                                                        <td class="text-center">{{item.consumption}}</td>
                                                                                                        <td class="text-center">{{item.imp_qty}}</td>
                                                                                                        <td class="text-right">{{item.imp_value}}</td>
                                                                                                    </tr>
                                                                                                </template>
                                                                                                <template v-else>
                                                                                                    <tr><td colspan="9" class="text-center text-danger">No Data Found</td></tr>
                                                                                                </template>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <!-- End Tab :: Accessories -->

                                                                        <div class="panel"  v-if="parseInt(amend.amend_type) === 2">
                                                                            <div class="col-md-12">
                                                                                <p><b>Remarks:</b><br>{{ amend.remarks }}</p>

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

                                </div>
                            </div>
                        </div>
                        <!-- End :: UD Amend -->

                    </div>
                </div>

            </div>

            <div class="modal fade bd-example-modal-lg show" v-if="showTmpContent" tabindex="-1" aria-modal="true" role="dialog" style="display: block; padding-left: 0px;">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Modal Title</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        </button>
                    </div>
                    <div class="modal-body" id="udMasterContainer">
                        
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-subtle" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary-subtle">Save Changes</button>
                    </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
  </template>



  <script>
  export default {
    name: "UdView",
    components: {},
    data() {
        return {
            showTmpContent: false,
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
            searchValue: ""
        };
    },

    props: ["item"],

    mounted() {

    },

    created() {
        this.fields.id        = this.item.id;
        this.fields.file_id   = this.item.file_id;
        this.fields.file_no   = this.item.file_no;
        this.fields.ud_no     = this.item.ud_no;
        this.fields.ud_date   = this.item.ud_date;
        this.fields.remarks   = this.item.remarks;
        this.fields.summary   = {Fabric:[],Accessories:[]};
        this.fields.amends    = this.item.amends;
        this.slectFileNo();
        this.fabricSummary();
        this.accessoriesSummary();


    },

    methods: {
        downloadDocs(type, format) {
            let filename = `${type == 'forwarding' ? 'main-ud-forwarding' : 'ud-ammendment-certificate'}.docx`;

            let formData = new FormData();
            // formData.append('bank', bank);
            // formData.append('filename', filename);
            // formData.append('data', JSON.stringify(this.data)); // Convert object to JSON string

            axios.post(`/commercial/import/ud/report/${this.item.id}?wants=stream&type=${type}`, formData, { responseType: 'blob' })
            .then(response => {
                // Create a download link
                const url = window.URL.createObjectURL(new Blob([response.data]));
                const link = document.createElement('a');
                link.href = url;

                // Extract filename if available
                const contentDisposition = response.headers['content-disposition'];
                if (contentDisposition) {
                    const matches = contentDisposition.match(/filename="(.+)"/);
                    if (matches && matches.length > 1) {
                        filename = matches[1];
                    }
                }

                link.setAttribute('download', filename);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            })
            .catch(error => {
                console.error('Error generating Word file:', error);
            });
        },
        generatePdf(type) {
            axios.post(`/commercial/import/ud/report/${this.item.id}?wants=json&type=${type}`)
            .then(response => {
                let data = response.data;
                this.showTmpContent = true;

                if (type == 'forwarding') {
                    // Create wrapper div
                    const wrapper = document.createElement('div');
                    wrapper.className = 'certificate-wrapper p-4 rounded';

                    // Certificate Header
                    wrapper.innerHTML = `
                        <div style="margin-top: 40mm;">
                            <p style="font-size: 12px;">${data.file.file_no} / ${data.buyer_shortname} / ${data.btb_masters[0]?.bank_short_code || ''} / ${new Date().getFullYear()}</p>
                            <br />
                            <p style="font-size: 12px;">Date: ${new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
                            <br />
                        </div>

                        <!-- Body Content -->
                        <div style="font-size: 12px;">
                            <p>To</p>
                            <p>The Chairman</p>
                            <p>Utilization Declaration Committee</p>
                            <p>BGMEA Complex, 7/7 A, Sector-17</p>
                            <p>Block-H1, Uttara, Dhaka</p>
                            <br>

                            <p>Dear Sir,</p>
                            <br />


                            <p>Subject: <span style="text-decoration: underline; font-size: 12px;">Issuance of Utilization Declaration against Special Bonded Warehouse License No. ${this.getLicenseNo(data.file.hr_unit)}.</span></p>
                            <br />
                            <p>We would like to inform you that we have received an export order of <strong style="font-size: 12px;">${this.numberFormat(data.total_invoice_qty, 0, '.', ',')} Pcs ${data.unique_items}</strong> for export to Canada against Contract No. <strong style="font-size: 12px;">${data.sales_contracts[0].lc_contract_no}</strong> dated <strong style="font-size: 12px;">${data.sales_contracts[0].contract_issue_date}</strong>, valued at <strong style="font-size: 12px;">${data.currency}${this.numberFormat(data.sales_contracts[0].initial_value, 2, '.', '.')}</strong>.</p>

                            <p>We have opened the following Back-to-Back L/Cs for the procurement of raw materials:</p>
                        </div>
                        <br />
                    `;

                    // Create BTB Table
                    const table = document.createElement('table');
                    table.className = 'table table-bordered mt-3';
                    table.innerHTML = `
                        <thead>
                            <tr>
                                <th>SL. NO</th>
                                <th>BANK DC NO.</th>
                                <th>DATE</th>
                                <th>VALUE</th>
                                <th>SUPPLIER</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${
                                data.btb_masters.length > 0
                                    ? data.btb_masters.map((item, index) => `
                                        <tr>
                                            <td>${index + 1}</td>
                                            <td>${item.lc_number}</td>
                                            <td>${item.lc_date}</td>
                                            <td>${data.currency}${this.numberFormat(item.total_amend_amount, 2, '.', ',')}</td>
                                            <td>${item.sup_name}</td>
                                        </tr>
                                    `).join('')
                                    : '<tr><td colspan="5" class="text-center">No BTB found.</td></tr>'
                            }
                        </tbody>
                    `;

                    wrapper.appendChild(table);

                    // Footer
                    const footer = document.createElement('div');
                    footer.className = 'mt-4';
                    footer.innerHTML = `
                        <p>We request you to issue the Utilization Declaration against the mentioned Special Bonded Warehouse License.</p>
                        <p>Thanking you,</p>
                        <br>
                        <p>Yours truly,</p>
                    `;

                    wrapper.appendChild(footer);

                    // Base URL and CSS paths
                    const base_url = window.location.origin;
                    let unitSpecificLetterheadCss = `${base_url}/assets/css/print/commercial/ud-forwarding-report-${data.file.unit.hr_unit_short_name.toLowerCase()}.css`;

                    // Open new window
                    let newWindow = window.open("", "_blank", "width=800,height=600");

                    newWindow.document.write(`
                        <!DOCTYPE html>
                        <html>
                        <head>
                            <title>UD Forwarding Certificate</title>
                            <link rel="stylesheet" href="${base_url}/assets/css/bootstrap-5-2-0.css">
                            <link rel="stylesheet" href="${unitSpecificLetterheadCss}">
                            <style>
                                body {
                                    background: url('https://erp.mbm.group/assets/letterheads/${data.file.unit.hr_unit_short_name.toLowerCase()}-letterhead.svg') no-repeat center top;
                                    background-size: cover;
                                }
                            </style>
                        </head>
                        <body>
                            <div style="width: 210mm; line-height: 15px; margin: 0 auto; page-break-after: always; padding: 0 13.2mm 0 19mm;">
                                ${wrapper.innerHTML}
                            </div>
                        </body>
                        </html>
                    `);

                    newWindow.document.title = `main-ud-forwarding-${data.file.file_no}-${data.btb_masters[0]?.bank_short_code || ''}-${data.buyer_shortname}-${new Date().getFullYear()}`;

                    newWindow.document.close();

                    // Ensure printing after all resources are loaded
                    newWindow.onload = () => {
                        newWindow.print();
                        newWindow.close();  // Optional: Close after printing
                    };

                }

                if (type == 'amendment') {
                    // Create wrapper div
                    const wrapper = document.createElement('div');
                    wrapper.className = 'certificate-wrapper p-4 rounded';

                    const currentYear = new Date().getFullYear();
                    const formattedDate = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });

                    // Certificate Header
                    wrapper.innerHTML = `
                        <div style="margin-top: 40mm;">
                            <p style="font-size: 12px;">${data.file.file_no} / ${data.buyer_shortname} / ${data.btb_masters[0]?.bank_short_code || ''} / ${currentYear.toString().slice(-2)}</p>
                            <br />
                            <p style="font-size: 12px;">Date: ${formattedDate}</p>
                            <br />
                        </div>

                        <!-- Address Block -->
                        <div style="font-size: 12px;">
                            <p>To</p>
                            <p>The Chairman</p>
                            <p>Utilization Declaration Committee</p>
                            <p>BGMEA Complex, 7/7 A, Sector-17</p>
                            <p>Block-H1, Uttara, Dhaka</p>
                            <br />

                            <p>Dear Sir,</p>
                            <br />

                            <!-- Subject Line -->
                            <p><strong style="font-size: 12px;">Subject:</strong> <span style="text-decoration: underline; font-size: 12px;">Amendment of UD NO. ${data.ud_no} dated ${data.ud_date} against Contract No. ${data.lc_info_in_string} Value ${data.currency}${this.numberFormat(data.sales_contract_value, 2, '.', ',')} of ${data.buyer ? data.buyer.b_name : ''}${data.buyer && data.buyer.b_country ? ', ' + data.buyer.b_country : ''}</span>.</p>
                            <br />

                            <!-- Body Content -->
                            <p>Back-to-back ${data.btb_info_in_string}.</p>
                            <br />

                            <p>These L/Cs are against form contract No. ${data.lc_info_in_string}, valued at ${data.currency}${this.numberFormat(data.sales_contract_value, 2, '.', ',')} of ${data.buyer ? data.buyer.b_name : ''}${data.buyer && data.buyer.b_country ? ', ' + data.buyer.b_country : ''}. We request you to incorporate the aforesaid change in the subject UD.</p>
                        </div>
                    `;

                    // Footer
                    const footer = document.createElement('div');
                    footer.className = 'mt-4';
                    footer.innerHTML = `
                        <p>Thanking you,</p>
                        <br>
                        <p>Truly yours,</p>
                    `;

                    wrapper.appendChild(footer);

                    // Base URL and CSS paths
                    const base_url = window.location.origin;
                    let unitSpecificLetterheadCss = `${base_url}/assets/css/print/commercial/ud-forwarding-report-${data.file.unit.hr_unit_short_name.toLowerCase()}.css`;

                    // Open new window
                    let newWindow = window.open("", "_blank", "width=800,height=600");

                    newWindow.document.write(`
                        <!DOCTYPE html>
                        <html>
                        <head>
                            <title>UD Amendment Certificate</title>
                            <link rel="stylesheet" href="${base_url}/assets/css/bootstrap-5-2-0.css">
                            <link rel="stylesheet" href="${unitSpecificLetterheadCss}">
                            <style>
                                body {
                                    background: url('https://erp.mbm.group/assets/letterheads/${data.file.unit.hr_unit_short_name.toLowerCase()}-letterhead.svg') no-repeat center top;
                                    background-size: cover;
                                }
                            </style>
                        </head>
                        <body>
                            <div style="width: 210mm; line-height: 15px; margin: 0 auto; page-break-after: always; padding: 0 13.2mm 0 19mm;">
                                ${wrapper.innerHTML}
                            </div>
                        </body>
                        </html>
                    `);

                    newWindow.document.title = `ud-amendment-certificate-${data.file.file_no}-${data.btb_masters[0]?.bank_short_code || ''}-${data.buyer_shortname}-${new Date().getFullYear()}`;

                    newWindow.document.close();

                    // Ensure printing after all resources are loaded
                    newWindow.onload = () => {
                        newWindow.print();
                        newWindow.close();  // Optional: Close after printing
                    };

                }
            })
            .catch(error => {
                console.error('Error generating PDF:', error);
            });
        },

        getLicenseNo(hrUnit) {
            switch (parseInt(hrUnit)) {
                case 1: return '11/CUS-SBW/83 dated 1983-05-30';
                case 2: return '806/CUS-SBW/2007 dated 14-11-2007';
                case 3: return '2230/CUS-SBW/97 dated 1997-05-04';
                default: return 'N/A';
            }
        },
        fabricSummary() {
            const mergedPiFabricItems = this.fields.amends.reduce((result, entry) => {
                if (entry.pi_items && entry.pi_items.Fabric) {
                    entry.pi_items.Fabric.forEach(fabricItem => {
                    const itemName = fabricItem.item_name;
                    result[itemName] = [...(result[itemName] || []), fabricItem];
                    });
                }
                return result;
            }, {});
            const mergedFocFabricItems = this.fields.amends.reduce((result, entry) => {
                if (entry.foc_items && entry.foc_items.Fabric) {
                    entry.foc_items.Fabric.forEach(fabricItem => {
                    const itemName = fabricItem.item_name;
                    result[itemName] = [...(result[itemName] || []), fabricItem];
                    });
                }
                return result;
            }, {});
            const pi_fabric = JSON.parse(JSON.stringify({ "Fabric": [].concat(...Object.values(mergedPiFabricItems)) }, null, 2))['Fabric'];
            const foc_fabric = JSON.parse(JSON.stringify({ "Fabric": [].concat(...Object.values(mergedFocFabricItems)) }, null, 2))['Fabric'];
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
            if(Object.values(summary).length > 0) {
                this.fields.summary['Fabric'] = Object.values(summary);
            }
        },
        accessoriesSummary() {
            const mergedPiAccessoriesItems = this.fields.amends.reduce((result, entry) => {
                if (entry.pi_items && entry.pi_items.Accessories) {
                    entry.pi_items.Accessories.forEach(accessoriesItem => {
                    const itemName = accessoriesItem.item_name;
                    result[itemName] = [...(result[itemName] || []), accessoriesItem];
                    });
                }
                return result;
            }, {});
            const mergedFocAccessoriesItems = this.fields.amends.reduce((result, entry) => {
                if (entry.foc_items && entry.foc_items.Accessories) {
                    entry.foc_items.Accessories.forEach(accessoriesItem => {
                    const itemName = accessoriesItem.item_name;
                    result[itemName] = [...(result[itemName] || []), accessoriesItem];
                    });
                }
                return result;
            }, {});
            const pi_accessories = JSON.parse(JSON.stringify({ "Accessories": [].concat(...Object.values(mergedPiAccessoriesItems)) }, null, 2))['Accessories'];
            const foc_accessories = JSON.parse(JSON.stringify({ "Accessories": [].concat(...Object.values(mergedFocAccessoriesItems)) }, null, 2))['Accessories'];
            let data = pi_accessories.concat(foc_accessories);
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

    },


  };
  </script>

  <style scoped>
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
    width:100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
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
    z-index: 99999;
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
