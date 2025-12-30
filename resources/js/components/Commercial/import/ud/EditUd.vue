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
                                                                <div class="row">
                                                                    <div class="col-md-6 py-0">
                                                                        <ul class="nav nav-pills mb-2 mt-2 d-flex" id="pills-tab" role="tablist">
                                                                            <li class="nav-item">
                                                                                <a data-toggle="tab" class="amend-active-tav nav-link active" role="tab" aria-controls="home" aria-selected="true" :href="`#tab_fabric_${amend.amend_no}`">Amend: {{ amend.amend_no }} Fabric</a>
                                                                            </li>
                                                                            <li class="nav-item">
                                                                                <a data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" :href="`#tab_accessories_${amend.amend_no}`">Amend: {{ amend.amend_no }} Accessories</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                    <div class="col-md-2 pb-0 text-right" style="padding-top:20px;">
                                                                        <div class="form-group has-required has-float-label">
                                                                            <label>Data Type</label>
                                                                            <div class="custom-input-div">
                                                                                <input type="radio" v-model="amend.type" @change="setData(amend,1)" :id="`type_1_${k}`" :name="`type_${k}`" value="1"> Manual
                                                                                <input type="radio" v-model="amend.type" @change="setData(amend,2)" :id="`type_2_${k}`" class="ml-4" :name="`type_${k}`" value="2"> Auto
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                    <div class="col-md-2 pb-0 text-right" style="padding-top:20px;">
                                                                        <div class="form-group has-required has-float-label">
                                                                            <input type="date" v-model="amend.amend_date" :id="`amend_date_${k}`" class="form-control">
                                                                            <label :for="`amend_date_${k}`">Amend Date</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2 pb-0 text-left" style="padding-top:20px;">
                                                                        <div class="form-group has-required has-float-label">
                                                                            <label>Amend Type</label>
                                                                            <div class="custom-input-div">
                                                                                <input type="radio" v-model="amend.amend_type" :id="`amend_type_1_${k}`" :name="`amend_type_${k}`" value="1" @change="setAmendType('1',amend,k)"> Regular
                                                                                <input type="radio" v-model="amend.amend_type" :id="`amend_type_2_${k}`" class="ml-4" :name="`amend_type_${k}`" value="2" @change="setAmendType('2',amend,k)"> Others
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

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
                                                                                <div class="panel-body px-0">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12 table-responsive" v-if="parseInt(amend.type) === 2">
                                                                                            <table class="table table-bordered c-table table-sm" cellpadding="0"
                                                                                                    cellspacing="0" border="0">
                                                                                                    <thead>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">SC/LC No.</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Amend No.</th>
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary">BTB ILC No.</th>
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
                                                                                                        <th style="vertical-align: middle" class="sticky-head text-center bg-primary"><i class="ace-icon fa fa-trash"> </i></th>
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
                                                                                                                <td class="text-center">
                                                                                                                    <button type="button" class="btn btn-xs btn-danger" @click="removeAmendPi(amend,l,k,'Fabric')">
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
                                                                                            <table class="table custom-font-table detailTable table-bordered c-table table-sm" width="100%" cellpadding="0"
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
                                                                                                <template v-if="Object.values(amend.pi_items.Fabric).length > 0">
                                                                                                    <tr v-for="(item, l) in amend.pi_items.Fabric" :key="l">

                                                                                                        <td>
                                                                                                            <v-select style="width:220px;" v-model="item.sales_contract_id" :options="fields.sales_contracts" :id="`sc_id_${l}_${k}`" label="sc_no"
                                                                                                            :reduce="(sc) => (sc.sc_id).toString()" placeholder="Select L/C No">
                                                                                                            </v-select>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <v-select style="width:170px;" v-model="item.btb_master_id" :options="btbMaster" :id="`lc_number_${l}_${k}`" label="lc_number"
                                                                                                            :reduce="(lc_number) => (lc_number.id).toString()" @input="supplier(item)" placeholder="Select ILC No">
                                                                                                            </v-select>
                                                                                                        </td>
                                                                                                        <td>{{ item.sup_name }}</td>
                                                                                                        <td>
                                                                                                            <v-select style="width:220px;" v-model="item.mr_cat_item_id" @input="setItemName(item)" :options="cat_items" :id="`item_${l}_${k}`" label="item_name"
                                                                                                            :reduce="(cat_item) => cat_item.id" placeholder="Select Item">

                                                                                                            </v-select>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <v-select style="width:110px;" v-model="item.imp_uom_id" @input="setUomName(item)" :options="uoms" :id="`uom_${l}_${k}`" label="measurement_short_name"
                                                                                                            :reduce="(uom) => uom.id"  placeholder="Select UOM">

                                                                                                            </v-select>
                                                                                                        </td>
                                                                                                        <td><input type="text" @input="consumptionCalculation(item);amendFabricSummary(amend);"  v-model="item.garments_qty" :id="`garments_qty_${l}_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                                                        <td><input type="text" v-model="item.consumption" :id="`consumption_${l}_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                                                        <td><input type="text" @input="consumptionCalculation(item);amendFabricSummary(amend);"  v-model="item.imp_qty" :id="`imp_qty_${l}_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                                                        <td><input type="text"  @input="amendFabricSummary(amend)" v-model="item.imp_value" :id="`imp_value_${l}_${k}`" class="form-control bg-white text-right" style="width:80px;margin:0 auto;"/></td>
                                                                                                        <td class="text-center">
                                                                                                            <button type="button"  data-toggle="tooltip" data-placement="top" title="Remove"
                                                                                                                data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeAmendPi(amend,l,k,'Fabric')">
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
                                                                                                                data-original-title="Add" class="btn btn-xs btn-success" @click="addAmendPi(amend,'Fabric')">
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

                                                                            <div class="panel" v-if="parseInt(amend.amend_type) === 1">
                                                                                <div class="panel-heading">
                                                                                    <h6>FOC Info</h6>
                                                                                </div>
                                                                                <div class="panel-body px-0">
                                                                                    <div class="row">
                                                                                        <div class="col table-responsive"  v-if="parseInt(amend.type) === 2">
                                                                                            <table class="table table-bordered c-table table-sm" width="100%" cellpadding="0"
                                                                                                cellspacing="0" border="0">
                                                                                                <thead>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">SC No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">FOC No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Invoice No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Supplier</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Style No.</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Order No.</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Category</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Item</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">UOM</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Garment Qty</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Consumption</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Import Qty</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Import Value</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary"><i class="ace-icon fa fa-trash"> </i></th>
                                                                                                </thead>
                                                                                                <tbody>
                                                                                                <template v-if="Object.values(amend.foc_items.Fabric).length > 0">
                                                                                                    <tr v-for="(item, l) in amend.foc_items.Fabric" :key="l">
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
                                                                                                                        <button type="button" class="btn btn-xs btn-danger" @click="removeAmendFOC(amend,l,k,'Fabric')">
                                                                                                                    <i class="ace-icon fa fa-trash"> </i>
                                                                                                                    </button>
                                                                                                                    </td>
                                                                                                    </tr>
                                                                                                </template>
                                                                                                <template v-else>
                                                                                                    <tr><td colspan="12" class="text-center text-danger">No Data Found</td></tr>
                                                                                                </template>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </div>
                                                                                        <div class="col-md-12  py-0" v-else>
                                                                                            <table class="table custom-font-table detailTable table-bordered c-table table-sm" width="100%" cellpadding="0"
                                                                                            cellspacing="0" border="0">
                                                                                                <thead>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">SC No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">Invoice No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">Supplier</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">Item</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">UOM</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">Garment Qty</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">Consumption</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">Import Qty</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">Import Value</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center"><i class="ace-icon fa fa-trash"> </i></th>
                                                                                                </thead>
                                                                                            <tbody>
                                                                                                <template v-if="Object.values(amend.foc_items.Fabric).length > 0">
                                                                                                    <tr v-for="(item, l) in amend.foc_items.Fabric" :key="l">
                                                                                                        <td>
                                                                                                            <v-select style="width:220px;" v-model="item.sales_contract_id" :options="fields.sales_contracts" :id="`foc_sc_id_${l}_${k}`" label="sc_no"
                                                                                                                :reduce="(sc) => (sc.sc_id).toString()" placeholder="Select L/C No">
                                                                                                                </v-select>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <v-select style="width:200px;" v-model="item.import_foc_id" @input="focSupplier(item)" :options="invoiceNo" :id="`foc_id_${l}_${k}`" label="invoice_no"
                                                                                                            :reduce="(invoice_no) => invoice_no.id" placeholder="Select Foc Invoice No">
                                                                                                            </v-select>
                                                                                                        </td>
                                                                                                        <td>{{item.sup_name}}</td>
                                                                                                        <td>
                                                                                                            <v-select style="width:220px;" v-model="item.mr_cat_item_id" @input="setItemName(item)" :options="cat_items" :id="`foc_item_${l}_${k}`" label="item_name"
                                                                                                            :reduce="(cat_item) => cat_item.id" placeholder="Select Item">

                                                                                                            </v-select>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <v-select style="width:110px;" v-model="item.imp_uom_id" @input="setUomName(item)" :options="uoms" :id="`foc_uom_${l}_${k}`" label="measurement_short_name"
                                                                                                            :reduce="(uom) => uom.id"  placeholder="Select UOM">

                                                                                                            </v-select>
                                                                                                        </td>
                                                                                                        <td><input type="text" @input="consumptionCalculation(item);amendFabricSummary(amend);"  v-model="item.garments_qty" :id="`foc_garments_qty_${l}_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                                                        <td><input type="text" v-model="item.consumption" :id="`foc_consumption_${l}_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                                                        <td><input type="text" @input="consumptionCalculation(item);amendFabricSummary(amend);"  v-model="item.imp_qty" :id="`foc_imp_qty_${l}_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                                                        <td><input type="text"  @input="amendFabricSummary(amend)" v-model="item.imp_value" :id="`foc_imp_value_${l}_${k}`" class="form-control bg-white text-right" style="width:80px;margin:0 auto;"/></td>
                                                                                                        <td class="text-center">
                                                                                                            <button type="button"  data-toggle="tooltip"
                                                                                                            data-placement="top"
                                                                                                            title="Remove"
                                                                                                            data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeAmendFOC(amend,l,k,'Fabric')">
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
                                                                                                                data-original-title="Add" class="btn btn-xs btn-success" @click="addAmendFoc(amend,'Fabric')">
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
                                                                                <div class="panel-body px-0">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12 table-responsive" v-if="parseInt(amend.type) === 2">
                                                                                            <table class="table table-bordered c-table table-sm" cellpadding="0"
                                                                                                    cellspacing="0" border="0">
                                                                                                <thead>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">SC/LC No.</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">Amend No.</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary">BTB ILC No.</th>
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
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary"><i class="ace-icon fa fa-trash"> </i></th>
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
                                                                                                            <td class="text-center">
                                                                                                                <button type="button" class="btn btn-xs btn-danger" @click="removeAmendPi(amend,l,k,'Accessories')">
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
                                                                                                        <template v-if="Object.values(amend.pi_items.Accessories).length > 0">
                                                                                                            <tr v-for="(item, l) in amend.pi_items.Accessories" :key="l">

                                                                                                                <td>
                                                                                                                    <v-select style="width:220px;" v-model="item.sales_contract_id" :options="fields.sales_contracts" :id="`sc_id_${l}_${k}`" label="sc_no"
                                                                                                                    :reduce="(sc) => (sc.sc_id).toString()" placeholder="Select L/C No">
                                                                                                                    </v-select>
                                                                                                                </td>
                                                                                                                <td>
                                                                                                                    <v-select style="width:170px;" v-model="item.btb_master_id" :options="btbMaster" :id="`lc_number_${l}_${k}`" label="lc_number"
                                                                                                                    :reduce="(lc_number) => (lc_number.id).toString()" @input="supplier(item)" placeholder="Select ILC No">
                                                                                                                    </v-select>
                                                                                                                </td>
                                                                                                                <td>{{ item.sup_name }}</td>
                                                                                                                <td>
                                                                                                                    <v-select style="width:220px;" v-model="item.mr_cat_item_id" @input="setItemName(item)" :options="cat_items" :id="`item_${l}_${k}`" label="item_name"
                                                                                                                    :reduce="(cat_item) => cat_item.id" placeholder="Select Item">

                                                                                                                    </v-select>
                                                                                                                </td>
                                                                                                                <td>
                                                                                                                    <v-select style="width:110px;" v-model="item.imp_uom_id" @input="setUomName(item)" :options="uoms" :id="`uom_${l}_${k}`" label="measurement_short_name"
                                                                                                                    :reduce="(uom) => uom.id"  placeholder="Select UOM">

                                                                                                                    </v-select>
                                                                                                                </td>
                                                                                                                <td><input type="text"  @input="consumptionCalculation(item);amendAccessoriesSummary(amend);" v-model="item.garments_qty" :id="`garments_qty_${l}_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                                                                <td><input type="text" v-model="item.consumption" :id="`consumption_${l}_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                                                                <td><input type="text"  @input="consumptionCalculation(item);amendAccessoriesSummary(amend);" v-model="item.imp_qty" :id="`imp_qty_${l}_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                                                                <td><input type="text"  @input="amendAccessoriesSummary(amend)" v-model="item.imp_value" :id="`imp_value_${l}_${k}`" class="form-control bg-white text-right" style="width:80px;margin:0 auto;"/></td>
                                                                                                                <td class="text-center">
                                                                                                                    <button type="button"  data-toggle="tooltip" data-placement="top" title="Remove"
                                                                                                                        data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeAmendPi(amend,l,k,'Accessories')">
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
                                                                                                                        data-original-title="Add" class="btn btn-xs btn-success" @click="addAmendPi(amend,'Accessories')">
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
                                                                            <div class="panel"  v-if="parseInt(amend.amend_type) === 1">
                                                                                <div class="panel-heading">
                                                                                    <h6>FOC Info</h6>
                                                                                </div>
                                                                                <div class="panel-body px-0">
                                                                                    <div class="row">
                                                                                        <div class="col table-responsive" v-if="parseInt(amend.type) === 2">
                                                                                            <table class="table table-bordered c-table table-sm" width="100%" cellpadding="0"
                                                                                                cellspacing="0" border="0">
                                                                                                <thead>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">SC No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">FOC No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Invoice No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Supplier</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Style No.</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Order No.</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Category</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Item</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">UOM</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Garment Qty</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Consumption</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Import Qty</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head2 text-center bg-primary">Import Value</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center bg-primary"><i class="ace-icon fa fa-trash"> </i></th>
                                                                                                </thead>
                                                                                                <tbody>
                                                                                                <template v-if="Object.values(amend.foc_items.Accessories).length > 0">
                                                                                                    <tr v-for="(item, l) in amend.foc_items.Accessories" :key="l">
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
                                                                                                                        <button type="button" class="btn btn-xs btn-danger" @click="removeAmendFOC(amend,l,k,'Accessories')">
                                                                                                                    <i class="ace-icon fa fa-trash"> </i>
                                                                                                                    </button>
                                                                                                                    </td>
                                                                                                    </tr>
                                                                                                </template>
                                                                                                <template v-else>
                                                                                                    <tr><td colspan="12" class="text-center text-danger">No Data Found</td></tr>
                                                                                                </template>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </div>
                                                                                        <div class="col-md-12  py-0" v-else>
                                                                                            <table class="table custom-font-table detailTable table-bordered c-table table-sm" width="100%" cellpadding="0"
                                                                                            cellspacing="0" border="0">
                                                                                                <thead>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">SC No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">Invoice No</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">Supplier</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">Item</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">UOM</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">Garment Qty</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">Consumption</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">Import Qty</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center">Import Value</th>
                                                                                                    <th style="vertical-align: middle" class="sticky-head text-center"><i class="ace-icon fa fa-trash"> </i></th>
                                                                                                </thead>
                                                                                                <tbody>
                                                                                                    <template v-if="Object.values(amend.foc_items.Accessories).length > 0">
                                                                                                        <tr v-for="(item, l) in amend.foc_items.Accessories" :key="l">
                                                                                                            <td>
                                                                                                                <v-select style="width:220px;" v-model="item.sales_contract_id" :options="fields.sales_contracts" :id="`foc_sc_id_${l}_${k}`" label="sc_no"
                                                                                                                    :reduce="(sc) => (sc.sc_id).toString()" placeholder="Select L/C No">
                                                                                                                    </v-select>
                                                                                                            </td>
                                                                                                            <td>
                                                                                                                <v-select style="width:200px;" v-model="item.import_foc_id" @input="focSupplier(item)" :options="invoiceNo" :id="`foc_id_${l}_${k}`" label="invoice_no"
                                                                                                                :reduce="(invoice_no) => invoice_no.id" placeholder="Select Foc Invoice No">
                                                                                                                </v-select>
                                                                                                            </td>
                                                                                                            <td>{{ item.sup_name }}</td>
                                                                                                            <td>
                                                                                                                <v-select style="width:220px;" v-model="item.mr_cat_item_id" @input="setItemName(item)" :options="cat_items" :id="`foc_item_${l}_${k}`" label="item_name"
                                                                                                                :reduce="(cat_item) => cat_item.id" placeholder="Select Item">

                                                                                                                </v-select>
                                                                                                            </td>
                                                                                                            <td>
                                                                                                                <v-select style="width:110px;" v-model="item.imp_uom_id" @input="setUomName(item)" :options="uoms" :id="`foc_uom_${l}_${k}`" label="measurement_short_name"
                                                                                                                :reduce="(uom) => uom.id"  placeholder="Select UOM">

                                                                                                                </v-select>
                                                                                                            </td>
                                                                                                            <td><input type="text"   @input="consumptionCalculation(item);amendAccessoriesSummary(amend);" v-model="item.garments_qty" :id="`foc_garments_qty_${l}_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                                                            <td><input type="text" v-model="item.consumption" :id="`foc_consumption_${l}_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                                                            <td><input type="text"   @input="consumptionCalculation(item);amendAccessoriesSummary(amend);" v-model="item.imp_qty" :id="`foc_imp_qty_${l}_${k}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                                                                            <td><input type="text"   @input="amendAccessoriesSummary(amend)" v-model="item.imp_value" :id="`foc_imp_value_${l}_${k}`" class="form-control bg-white text-right" style="width:80px;margin:0 auto;"/></td>
                                                                                                            <td class="text-center">
                                                                                                                <button type="button"  data-toggle="tooltip"
                                                                                                                data-placement="top"
                                                                                                                title="Remove"
                                                                                                                data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeAmendFOC(amend,l,k,'Accessories')">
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
                                                                                                                            data-original-title="Add" class="btn btn-xs btn-success" @click="addAmendFoc(amend,'Accessories')">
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

                                                                        <div class="panel"  v-if="parseInt(amend.amend_type) === 2">
                                                                            <div class="col-md-12">
                                                                                <div class="form-group has-floating-label">
                                                                                    <label :for="`remarks_${k}`">Remarks</label>
                                                                                    <textarea v-model="amend.remarks" class="form-control" :id="`remarks_${k}`" cols="30" rows="3"></textarea>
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
                        </div>
                        <!-- End :: UD Amend -->

                    </div>
                </div>

            </div>
        </div>

        <!-- Start :: BTB LC Select Modal For PI Search -->
        <div id="splTrack-modal" v-if="pi_dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg" style="width: 900px !important;margin: 50px auto;left: 0;">
                <div class="modal-content" style="height: auto !important;">
                    <div class="modal-header bg-primary">
                        <h4 class="modal-title text-white">PI Search</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;min-height: 60vh;overflow-y: scroll;">
                            <div class="container">
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group has-float-label">
                                            <v-select v-model="lc_id" :options="btbMaster" label="lc_number"
                                            :reduce="(lc_number) => Number(lc_number.id)" placeholder="Select L/C No" multiple>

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
            <div role="document" class="modal-dialog modal-lg" style="width: 900px;margin: 50px auto;left: 0;">
                <div class="modal-content" style="height: auto !important;">
                    <div class="modal-header bg-primary">
                        <h4 class="modal-title text-white">FOC Search</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;min-height: 60vh;overflow-y: scroll;">
                            <div class="container">
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group has-float-label">
                                            <v-select v-model="foc_id" :options="invoiceNo" label="invoice_no"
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
                    <div class="modal-header d-flex py-0">
                        <div class="col-md-6 d-flex">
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
                        <div class="col-md-6 text-right">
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
                    <div class="modal-body py-0">
                        <div class="row mt-2">
                            <div class="col-md-12 my-scroll" style="height:90vh;">
                                <table class="table table-bordered c-table table-sm pi_child" cellpadding="0" cellspacing="0" border="0">
                                    <thead>
                                        <tr style="white-space: nowrap;text-align: center;">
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
                                        <tr class="sticky-head4">
                                            <td style="vertical-align: middle;" class="text-center">
                                                <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                    <input :disabled="piData.Fabric.length != 0 ? false : true" type="checkbox" class="custom-control-input" :id="'item-check-fabric'"
                                                        v-model="pi_all_check.Fabric" @click="checkPIAll('Fabric')" />
                                                    <label class="custom-control-label" :for="'item-check-fabric'"></label>
                                                </div>
                                            </td>
                                            <td colspan="15" style="vertical-align: middle;"><b>Fabric</b></td>
                                        </tr>
                                        <tr class="sticky-head5 table-success">
                                            <td></td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text" style="width: 100px;" v-model="fabric_search_conditions.lc_contract_no" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text" style="width: 80px;"  v-model="fabric_search_conditions.lc_amend_no" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text" style="width: 100px;" v-model="fabric_search_conditions.lc_number" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text" style="width: 60px;" v-model="fabric_search_conditions.amend_no" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text" style="width: 150px;" v-model="fabric_search_conditions.sup_name" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text"  style="width: 150px;" v-model="fabric_search_conditions.pi_no" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text"  style="width: 150px;" v-model="fabric_search_conditions.stl_no" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text"  style="width: 100px;" v-model="fabric_search_conditions.order_code" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text"  style="width: 100px;" v-model="fabric_search_conditions.category" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text"  style="width: 100px;" v-model="fabric_search_conditions.item_name" />
                                            </td>
                                            <td></td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text"  style="width: 100px;" v-model="fabric_search_conditions.garments_qty" />
                                            </td>
                                            <td></td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text"  style="width: 100px;" v-model="fabric_search_conditions.imp_qty" />
                                            </td>
                                            <td></td>
                                        </tr>
                                        <template v-if="Object.values(piList.Fabric).length > 0">
                                            <tr v-for="(item, k) in piList.Fabric" :key="k+'_F'" :style="item.disabled ? 'background:#ffaba9;' : ''" style="white-space: nowrap;" >
                                                <td class="text-center">
                                                    <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                        <input :disabled="item.disabled" type="checkbox" class="custom-control-input" :id="'fabric-item-check-' + (k+1)" v-model="item.checked" @change="selectedPIItem('Fabric')" />
                                                        <label class="custom-control-label" :for="'fabric-item-check-' + (k+1)"></label>
                                                    </div>
                                                </td>
                                                <td class="nowrap">{{ item.lc_contract_no }}</td>
                                                <td class="text-center nowrap"  style="width: 80px;">{{ item.lc_amend_no }}</td>
                                                <td class="text-center nowrap"  style="word-break: break-word;white-space: normal;">{{ item.lc_number }}</td>
                                                <td class="text-center nowrap"  style="width: 60px;">{{ item.amend_no }}</td>
                                                <td class="text-center nowrap"  style="width: 150px;">{{ item.sup_name }}</td>
                                                <td class="text-center nowrap">{{ item.pi_no }}</td>
                                                <td class="text-center nowrap">{{ item.stl_no }}</td>
                                                <td class="text-center nowrap">{{ item.order_code }}</td>
                                                <!-- <td class="text-center">{{ item.category }}</td> -->
                                                <td>
                                                    <v-select :disabled="item.disabled" v-model="item.category" :options="categories" style="width:100px;"
                                                    @input="setItemCategory(item)" placeholder="Select Category">

                                                    </v-select>
                                                </td>
                                                <td>
                                                    <v-select :disabled="item.disabled" v-model="item.mr_cat_item_id" :options="cat_items" label="item_name" style="width:100px;"
                                                    :reduce="(cat_item) => cat_item.id" @input="setItemName(item)" placeholder="Select Item">

                                                    </v-select>
                                                </td>
                                                <td>
                                                    <v-select :disabled="item.disabled" v-model="item.imp_uom_id" :options="uoms" label="measurement_short_name" style="width:100px;"
                                                    :reduce="(uom) => uom.id"  @input="setUOMName(item)"  placeholder="Select UOM">

                                                    </v-select>
                                                </td>
                                                <td><input :disabled="item.disabled" type="text" v-model="item.garments_qty" :id="`garments_qty_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                <td><input :disabled="item.disabled" type="text" v-model="item.consumption" :id="`consumption_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                <td><input :disabled="item.disabled" type="text" v-model="item.imp_qty" :id="`imp_qty_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                <td><input :disabled="item.disabled" type="text" v-model="item.imp_value" :id="`imp_value_${k+1}`" class="form-control bg-white text-right" style="width:80px;margin:0 auto;"/></td>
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
                                        <tr class="sticky-head4">
                                            <td style="vertical-align: middle;" class="text-center">
                                                <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                    <input :disabled="piData.Accessories.length != 0 ? false : true" type="checkbox" class="custom-control-input" :id="'item-check-accessories'"
                                                        v-model="pi_all_check.Accessories" @click="checkPIAll('Accessories')" />
                                                    <label class="custom-control-label" :for="'item-check-accessories'"></label>
                                                </div>
                                            </td>
                                            <td colspan="15" style="vertical-align: middle"><b>Accessories</b></td>
                                        </tr>
                                        <tr class="sticky-head5 table-success">
                                            <td></td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text" style="width: 100px;" v-model="accessories_search_conditions.lc_contract_no" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text"  style="width: 80px;" v-model="accessories_search_conditions.lc_amend_no" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text"  style="width: 100px;" v-model="accessories_search_conditions.lc_number" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text"  style="width: 60px;" v-model="accessories_search_conditions.amend_no" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text"  style="width: 150px;" v-model="accessories_search_conditions.sup_name" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text"  style="width: 150px;" v-model="accessories_search_conditions.pi_no" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text"  style="width: 150px;" v-model="accessories_search_conditions.stl_no" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text"  style="width: 100px;" v-model="accessories_search_conditions.order_code" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text"  style="width: 100px;" v-model="accessories_search_conditions.category" />
                                            </td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text"  style="width: 100px;" v-model="accessories_search_conditions.item_name" />
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td>
                                                <input class="form-control-sm bg-white" type="text"  style="width: 100px;" v-model="accessories_search_conditions.garments_qty" />
                                            </td>
                                            <td></td>
                                           <td>
                                            <input class="form-control-sm bg-white" type="text"  style="width: 100px;" v-model="accessories_search_conditions.imp_qty" />
                                           </td>
                                            <td></td>
                                        </tr>
                                        <template v-if="Object.values(piList.Accessories).length > 0">
                                            <tr v-for="(item, k) in piList.Accessories" :key="k+'_A'" :style="item.disabled ? 'background:#ffaba9;' : ''">
                                                <td class="text-center">
                                                    <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                        <input :disabled="item.disabled" type="checkbox" class="custom-control-input" :id="'accessories-item-check-' + (k+1)" v-model="item.checked" @change="selectedPIItem('Accessories')" />
                                                        <label class="custom-control-label" :for="'accessories-item-check-' + (k+1)"></label>
                                                    </div>
                                                </td>
                                                <td class="nowrap">{{ item.lc_contract_no }}</td>
                                                <td class="nowrap">{{ item.lc_amend_no }}</td>
                                                <td class="nowrap" style="word-break: break-word;white-space: normal;">{{ item.lc_number }}</td>
                                                <td class="text-center nowrap">{{ item.amend_no }}</td>
                                                <td class="nowrap">{{ item.sup_name }}</td>
                                                <td class="nowrap">{{ item.pi_no }}</td>
                                                <td class="nowrap">{{ item.stl_no }}</td>
                                                <td class="nowrap">{{ item.order_code }}</td>
                                                <!-- <td class="text-center">{{ item.category }}</td> -->
                                                <td>
                                                    <v-select :disabled="item.disabled" v-model="item.category" :options="categories" style="width:100px;"
                                                    @input="setItemCategory(item)" placeholder="Select Category">

                                                    </v-select>
                                                </td>
                                                <td>
                                                    <v-select :disabled="item.disabled" v-model="item.mr_cat_item_id" :options="cat_items" label="item_name" style="width:100px;"
                                                    :reduce="(cat_item) => cat_item.id" @input="setItemName(item)" placeholder="Select Item">

                                                    </v-select>
                                                </td>
                                                <td>
                                                    <v-select :disabled="item.disabled" v-model="item.imp_uom_id" :options="uoms" label="measurement_short_name" style="width:100px;"
                                                    :reduce="(uom) => uom.id"  @input="setUOMName(item)"  placeholder="Select UOM">

                                                    </v-select>
                                                </td>
                                                <td><input :disabled="item.disabled" type="text" v-model="item.garments_qty" :id="`garments_qty_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                <td><input :disabled="item.disabled" type="text" v-model="item.consumption" :id="`consumption_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                <td><input :disabled="item.disabled" type="text" v-model="item.imp_qty" :id="`imp_qty_${k+1}`" class="form-control bg-white text-center" style="width:80px;margin:0 auto;"/></td>
                                                <td><input :disabled="item.disabled" type="text" v-model="item.imp_value" :id="`imp_value_${k+1}`" class="form-control bg-white text-right" style="width:80px;margin:0 auto;"/></td>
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

                        <div class="col-md-12 table-responsive" style="margin-bottom:100px;height:80vh;">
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
                                        <td style="vertical-align: middle;z-index: 99999999 !important;" class="text-center sticky-head4">
                                            <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                <input :disabled="focData.Fabric.length != 0 ? false : true" type="checkbox" class="custom-control-input" :id="'item-check-fabric-foc'"
                                                    v-model="foc_all_check.Fabric" @click="checkFocAll('Fabric')" />
                                                <label class="custom-control-label" :for="'item-check-fabric-foc'"></label>
                                            </div>
                                        </td>
                                        <td colspan="13" style="vertical-align: middle" class="sticky-head4"><b>Fabric</b></td>
                                    </tr>
                                    <tr>
                                        <td class="sticky-head5" style="z-index: 99999 !important;"></td>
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
                                        <tr v-for="(item, k) in focList.Fabric" :key="k+'_F'"  :style="item.disabled ? 'background:#ffaba9;' : ''">
                                            <td class="text-center">
                                                <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                <input :disabled="item.disabled" type="checkbox" class="custom-control-input" :id="'fabric-item-check-foc-' + item.id + k"
                                                    v-model="item.checked" @change="selectedFocItem('Fabric')" />
                                                <label class="custom-control-label" :for="'fabric-item-check-foc-' + item.id + k"></label>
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
                                        <td style="vertical-align: middle;z-index: 99999999 !important;" class="text-center sticky-head4">
                                            <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                <input :disabled="focData.Accessories.length != 0 ? false : true" type="checkbox" class="custom-control-input" :id="'item-check-accessories'"
                                                    v-model="foc_all_check.Accessories" @click="checkFocAll('Accessories')" />
                                                <label class="custom-control-label" :for="'item-check-accessories'"></label>
                                            </div>
                                        </td>
                                        <td colspan="13" style="vertical-align: middle" class="sticky-head4"><b>Accessories</b></td>
                                    </tr>
                                    <tr>
                                        <td class="sticky-head5" style="z-index: 99999 !important;"></td>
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
                                                <input :disabled="item.disabled" type="checkbox" class="custom-control-input" :id="'accessories-item-check-foc-' + item.id + k"
                                                    v-model="item.checked" @change="selectedFocItem('Accessories')" />
                                                <label class="custom-control-label" :for="'accessories-item-check-foc-' + item.id + k"></label>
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
            summary: {Fabric:[],Accessories:[]},
            amends:[],
            pi_items: [],
            foc_items: [],
            sales_contracts: [],
            total_contract_value: 0
        },
        lc_id:[],
        foc_id:[],
        amend_index:0,
        pi_all_check: {Fabric:false,Accessories:false},
        foc_all_check: {Fabric:false,Accessories:false},
        file_id: "",
        filesUd: [],
        piData: {Fabric:[],Accessories:[]},
        focData: {Fabric:[],Accessories:[]},
        btbMaster: [],
        invoiceNo: [],
        checkedItems: {Fabric:[],Accessories:[]},
        consumption_total_pi: 0,
        pi_total: 0,
        consumption_total_foc: 0,
        foc_total: 0,
        searchValue: "",
        total_gmt_qty:{Fabric:0,Accessories:0},
        total_consumption:{Fabric:0,Accessories:0},
        total_imp_qty:{Fabric:0,Accessories:0},
        total_imp_value:{Fabric:0,Accessories:0},
        total_foc_gmt_qty:{Fabric:0,Accessories:0},
        total_foc_consumption:{Fabric:0,Accessories:0},
        total_foc_imp_qty:{Fabric:0,Accessories:0},
        total_foc_imp_value:{Fabric:0,Accessories:0},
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
    // this.fields.pi_items = [];
    // this.fields.foc_items = [];
    // if(Object.values(this.fields.amends).length > 0)
    // {
    //     Object.values(this.fields.amends).forEach(amend => {
    //         if(Object.values(amend.pi_items).length > 0){
    //             Object.values(amend.pi_items).forEach(pi => {
    //                 this.fields.pi_items.push(pi);
    //             });
    //         }
    //         if(Object.values(amend.foc_items).length > 0){
    //             Object.values(amend.foc_items).forEach(foc => {
    //                 this.fields.foc_items.push(foc);
    //             });
    //         }
    //     });
    // }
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
    setItemName(item)
    {
        item.item_name = this.cat_items.find(value => value.id === item.mr_cat_item_id)?.item_name;
    },
    setUomName(item)
    {
        item.uom_name = this.uoms.find(value => value.id === item.imp_uom_id)?.measurement_short_name;
    },
    addAmendPi(amend,type)
    {
        if(type === 'Fabric')
        {
            amend.pi_items.Fabric.push({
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
            amend.pi_items.Accessories.push({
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
    addAmendFoc(amend,type)
    {
        if(type === 'Fabric')
        {
            amend.foc_items.Fabric.push({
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
            amend.foc_items.Accessories.push({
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
    setData(amend,type)
    {
        amend.type = type;
        amend.pi_items.Fabric = [];
        amend.foc_items.Fabric = [];
        amend.pi_items.Accessories = [];
        amend.foc_items.Accessories = [];
        if(parseInt(amend.type) === 1)
        {
            amend.summary = {Fabric:[],Accessories:[]};
            // this.addAmendPi(amend,'Fabric');
            // this.addAmendPi(amend,'Accessories');
            // this.addAmendFoc(amend,'Fabric');
            // this.addAmendFoc(amend,'Accessories');
        }else{
            amend.summary = [];
        }
    },
    fabricSummary()
    {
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
        if(Object.values(summary).length > 0)
        {
            this.fields.summary['Fabric'] = Object.values(summary);
        }
    },
    accessoriesSummary()
    {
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
    amendFabricSummary(amend)
    {
        clearTimeout(this.delayTimeout);
        this.delayTimeout = setTimeout(() => {
            const pi_fabric = JSON.parse(JSON.stringify(amend.pi_items.Fabric));
            const foc_fabric = JSON.parse(JSON.stringify(amend.foc_items.Fabric)).filter(item => parseFloat(item.imp_qty) > 0).map(item => ({...item,imp_value:0}));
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
            amend.summary['Fabric'] = [];
            if(Object.values(summary).length > 0)
            {
                amend.summary['Fabric'] = Object.values(summary);
                console.log(amend.summary['Fabric']);
            }
            this.fabricSummary();
        }, 800);
    },
    amendAccessoriesSummary(amend)
    {
        clearTimeout(this.delayTimeout);
        this.delayTimeout = setTimeout(() => {
            const pi_accessories = JSON.parse(JSON.stringify(amend.pi_items.Accessories)).filter(item => parseFloat(item.imp_qty) > 0);
            const foc_accessories = JSON.parse(JSON.stringify(amend.foc_items.Accessories)).filter(item => parseFloat(item.imp_qty) > 0).map(item => ({...item,imp_value:0}));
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
            amend.summary['Accessories'] = [];
            if(Object.values(summary).length > 0)
            {
                amend.summary['Accessories'] = Object.values(summary);
            }
        }, 800);
    },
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
            amend_type:1,
            type:1,
            amend_date:'',
            remarks:'',
            summary:{Fabric:[],Accessories:[]},
            pi_items: {Fabric:[],Accessories:[]},
            lc_id:[],
            foc_items:{Fabric:[],Accessories:[]},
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
    removeAmendPi(amend,l,k,type)
    {
        amend.pi_items[type].splice(l, 1);
        if(type === 'Fabric')
        {
            this.amendFabricSummary(amend);
        }else{
            this.amendAccessoriesSummary(amend);
        }

    },
    removeAmendFOC(amend,l,k,type)
    {
        amend.foc_items[type].splice(l, 1);
        if(type === 'Fabric')
        {
            this.amendFabricSummary(amend);
        }else{
            this.amendAccessoriesSummary(amend);
        }
    },
    amend_pi_foc()
    {
        this.fields.pi_items = [];
        this.fields.foc_items = [];
        // if(Object.values(this.fields.amends).length > 0)
        // {
        //     Object.values(this.fields.amends).forEach(amend => {
        //         if(Object.values(amend.pi_items).length > 0){
        //             Object.values(amend.pi_items).forEach(pi => {
        //                 this.fields.pi_items.push(pi);
        //             });
        //         }
        //         if(Object.values(amend.foc_items).length > 0){
        //             Object.values(amend.foc_items).forEach(foc => {
        //                 this.fields.foc_items.push(foc);
        //             });
        //         }
        //     });
        //     this.ud_summary();
        // }
    },

    setAmendType(type,amend,index)
    {

        if(parseInt(amend.amend_no) !== 0 && parseInt(type) === 2)
        {
            if(amend.pi_items['Fabric'].length === 0 && amend.pi_items['Accessories'].length === 0)
            {
                amend.amend_type = type;
                amend.summary = this.fields.amends[index-1].summary;
            }
        }else if(parseInt(amend.amend_no) !== 0 && parseInt(type) === 1){
            amend.amend_type = '1';
            amend.summary    = [];
        }else{
            amend.amend_type = '1';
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
            .post("/commercial/import/ud/get_ud_amend_summary",{ pi_data:this.fields.amends[this.amend_index].pi_items,foc_data:this.fields.amends[this.amend_index].foc_items})
            .then((response) => {
                this.fields.amends[this.amend_index].summary = response.data;
                this.pi_search_loading = false;
                this.foc_search_loading = false;
                this.pi_select_dialog = false;
                this.pi_dialog = false;
                this.foc_dialog = false;
                this.foc_select_dialog = false;
                this.amend_pi_foc();
            })
            .catch((err) => {
                console.log(err);
            });
    },

    sendFocId() {
        if (this.foc_id.length > 0) {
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
            this.fields.amends[this.amend_index].foc_id = [];
            this.fields.amends[this.amend_index].foc_id = this.foc_id;
            this.foc_search_loading = true;
            this.saveButton = false;
            this.checkedItems = {Fabric:[],Accessories:[]};
            this.focData =  {Fabric:[],Accessories:[]};
            this.foc_all_check =  {Fabric:false,Accessories:false};
            this.searchValue = "";
            axios
            .post("/commercial/import/ud/get_child_foc_info" ,{foc_id:this.foc_id,amend_id:this.fields.amends[this.amend_index].id})
                .then((response) => {
                    this.foc_search_loading = false;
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
                }).catch((err) => {
                    console.log(err);
                });

        }
    },

    searchPiItem() {
        if (this.lc_id.length > 0) {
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
            this.fields.amends[this.amend_index].lc_id = [];
            this.fields.amends[this.amend_index].lc_id = this.lc_id;
            this.saveButton = false;
            this.piData = {Fabric:[],Accessories:[]};
            this.checkedItems = {Fabric:[],Accessories:[]};
            this.pi_all_check = {Fabric:false,Accessories:false};
            this.pi_search_loading = true;
            this.searchValue = "";
            axios
                .post("/commercial/import/ud/get_pi_info", {file_id:this.fields.file_id,lc:this.lc_id,amend_id:this.fields.amends[this.amend_index].id})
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
        let total_checked = 0,total_fabric = 0,total_accessories = 0;
        let pi_data = {Fabric:[],Accessories:[]};
        Object.values(this.piList['Fabric']).forEach((item) => {
            if(item.checked === true && item.disabled === false)
            {
                total_checked++;
                total_fabric++;
                pi_data['Fabric'].push(item);
            }
        });
        Object.values(this.piList['Accessories']).forEach((item) => {
            if(item.checked === true && item.disabled === false)
            {
                total_checked++;
                total_accessories++;
                pi_data['Accessories'].push(item);
            }
        });
        if (total_checked > 0) {
            this.pi_search_loading = true;
            this.fields.amends[this.amend_index].summary = [];
            if(total_fabric > 0)
            {
                Object.values(pi_data['Fabric']).forEach((item) => {
                    this.fields.amends[this.amend_index].pi_items['Fabric'].push(item);
                });
            }
            if(total_accessories > 0)
            {
                Object.values(pi_data['Accessories']).forEach((item) => {
                    this.fields.amends[this.amend_index].pi_items['Accessories'].push(item);
                });
            }
            this.amend_summary();
        }else{
            $.notify('Please checked at least one data','error');
        }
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
            this.fields.amends[this.amend_index].summary = [];
            if(total_fabric > 0)
            {
                Object.values(foc_data['Fabric']).forEach((item) => {
                    this.fields.amends[this.amend_index].foc_items['Fabric'].push(item);
                });
            }
            if(total_accessories > 0)
            {
                Object.values(foc_data['Accessories']).forEach((item) => {
                    this.fields.amends[this.amend_index].foc_items['Accessories'].push(item);
                });
            }
            this.amend_summary();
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
        this.total_foc_gmt_qty[type] = 0;
        this.total_foc_consumption[type] = 0;
        this.total_foc_imp_qty[type] = 0;
        this.total_foc_imp_value[type] = 0;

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
        this.total_foc_gmt_qty[type] = parseInt(gmt_qty);
        this.total_foc_consumption[type] = parseInt(gmt_qty) > 0 ? parseFloat(parseInt(imp_qty)/parseInt(gmt_qty)).toFixed(2) : 0;
        this.total_foc_imp_qty[type] = parseInt(imp_qty);
        this.total_foc_imp_value[type] = parseFloat(imp_value).toFixed(2);
    },
    checkPrevPIAll() {
        this.pi_all_check = {Fabric:false,Accessories:false};
        let fabric_count = 0;
        if (this.piData['Fabric'].length > 0) {
            if(Object.values(this.fields.amends[this.amend_index].pi_items['Fabric']).length > 0)
            {
                Object.values(this.fields.amends[this.amend_index].pi_items['Fabric']).forEach((amend_item) => {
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
            if(Object.values(this.fields.amends[this.amend_index].pi_items['Accessories']).length > 0)
            {
                Object.values(this.fields.amends[this.amend_index].pi_items['Accessories']).forEach((amend_item) => {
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
            if(Object.values(this.fields.amends[this.amend_index].foc_items['Fabric']).length > 0)
            {
                Object.values(this.fields.amends[this.amend_index].foc_items['Fabric']).forEach((amend_item) => {
                    Object.values(this.focData['Fabric']).forEach((item) => {
                        if((parseInt(amend_item.import_foc_id) === parseInt(item.import_foc_id))
                        && (parseInt(amend_item.import_foc_item_id) === parseInt(item.import_foc_item_id)))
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
            if(Object.values(this.fields.amends[this.amend_index].foc_items['Accessories']).length > 0)
            {
                Object.values(this.fields.amends[this.amend_index].foc_items['Accessories']).forEach((amend_item) => {
                    Object.values(this.focData['Accessories']).forEach((item) => {
                        if((parseInt(amend_item.import_foc_id) === parseInt(item.import_foc_id))
                        && (parseInt(amend_item.import_foc_item_id) === parseInt(item.import_foc_item_id)))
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
        this.calculateTotalFocQty(type);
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
}
.sticky-head1{
    position: sticky;
    top: 0;
    background: #0796a5;
    color: white;
    z-index: 999;
}
.sticky-head2{
    position: sticky;
    top: 0;
    background: #0796a5 !important;
    color: white;
    z-index: 99 !important;
}
.sticky-head3{
    position: sticky;
    top: 0;
    background: #0796a5 !important;
    color: white;
    z-index: 99 !important;
}
.custom-control-label {
    min-width: 10px !important;
}
/* .pi_child tr>th:first-child,.pi_child tr>td:first-child {
  position: sticky;
  left: -15px;
  z-index: 999;
  background: white;
}
.pi_child tr>th:first-child,
.foc_child tr>th:first-child
 {
  position: sticky;
  left: -15px;
  z-index: 999;
  background: white;
} */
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
/* .pi_child tr>th:first-child,.pi_child tr>td:first-child,
.foc_child tr>th:first-child,.foc_child tr>td:first-child
 {
  position: sticky;
  left: -15px;
  z-index: 9999;
  background: white;
} */
.custom-input-div{
    border: 1px solid #d7dbda;
    height: 35px;
    border-radius: 5px;
    display: flex;
    justify-content: flex-start;
    align-items: center;
    padding-left: 10px;
}
.nowrap{
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 180px !important;
    font-size: 10.5px !important;
}

::v-deep(.pi_child .vs__dropdown-toggle) {
  height: 30px !important;
  padding: 1px 0 4px !important;
}
::v-deep(.pi_child .vs__dropdown-toggle) {
  height: 30px !important;
  padding: 1px 0 4px !important;
}

::v-deep(.pi_child .vs__selected) {
  font-size: 10px !important;
}

::v-deep(.pi_child .vs__selected) {
    max-width: 150px !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: block;
}

/* dropdown toggle container */
::v-deep(.pi_child .vs__dropdown-toggle) {
    overflow: hidden;
}
.pi_child input{
    font-size: 10.5px !important;
    height: 25px !important;
    padding: 2px !important;
}
.my-scroll {
  overflow: auto;
  scrollbar-width: thin; /* Firefox */
  scrollbar-color: #eeeeee transparent;
}

.my-scroll::-webkit-scrollbar {
  width: 5px;
}
</style>
