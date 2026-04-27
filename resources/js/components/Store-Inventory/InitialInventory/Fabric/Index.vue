<template>
    <div>
        <div v-if="pageLoader">
            <div class="panel">
                <div class="panel-body">
                    <div class="pageload report-section-fixed">
                        <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else class="row">
            <div class="col-sm-12">
                <div class="panel panel-info">
                    <div class="col-12">
                        <app-datatable :options="options" :dataUrl="dataUrl" :pagination="false" />
                        <pagination v-if="options.responseData.length > 0" v-model="options.request.page" :records="options.meta.total" :per-page="options.meta.per_page" @paginate="getListData(dataUrl)"/>
                    </div>
                </div>
            </div>

            <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
                class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
                <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
                    <div class="modal-content" style="position: relative;">

                        <div class="modal-header" style="z-index: 3000;">
                            <div class="col-md-5 d-flex p-0">
                                <a class="view prev_btn-job" @click="dialog = false; closeModal()" data-toggle="tooltip"
                                    data-dismiss="modal" data-placement="top" title=""
                                    data-original-title="Freight Certificate">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title capitalize" id="modal-title-right">
                                    Initial Inventory
                                    <span class="badge bg-primary" v-if="fields.pi_type_label != undefined && fields.pi_type_label != null">{{ fields.pi_type_label }}</span>
                                </h5>
                            </div>
                            <div class="col-md-7 d-flex p-0" style="justify-content: end;">
                                <a target="_blank" :href="`/store_inventory/initial-inventory-fabric-head-cut-excel-with-gate-in-code/${fields.gate_in_code}?format=1`" title="MBM Excel" class="btn btn-warning btn-sm text-white mr-2">
                                    <i style="font-size: 22px;" class="fa fa-file-excel-o" aria-hidden="true"></i>
                                </a>
                                <a target="_blank" :href="`/store_inventory/initial-inventory-fabric-head-cut-excel-with-gate-in-code/${fields.gate_in_code}`" title="General Excel" class="btn btn-danger btn-sm text-white mr-2">
                                    <i style="font-size: 22px;" class="fa fa-file-excel-o" aria-hidden="true"></i>
                                </a>
                                <button type="button" class="btb btn-sm btn-success mr-2" v-if="parseInt(fields.packing_status) == 2 && attributes.packing_draft_status === true" :disabled="btnDisable" @click="rollBackToDraft">
                                    <i class="fa fa-angle-double-left" aria-hidden="true"></i> Back To Draft
                                </button>
                                <div class="form-group has-required has-float-label mb-0 mr-3" v-if="active_tab === 'package' && parseInt(fields.packing_status) !== 2">
                                    <input type="radio" id="po_color" v-model="fields.color_source" value="1" @change="get_packing_color_data"> PO Color
                                    <input type="radio" id="all_color" v-model="fields.color_source" value="2" @change="get_packing_color_data"> All Color
                                </div>
                                <div class="form-group has-required has-float-label mb-0 mr-3">
                                    <input type="text" v-model="total_yds" id="total_inv_yds" style="width:100px;"
                                        class="form-control text-center" readonly placeholder="0.00">
                                    <label for="total_inv_yds">Total Qty Yds</label>
                                </div>
                                <div class="form-group has-required has-float-label mb-0 mr-3">
                                    <input type="text" v-model="total_mtr" id="total_inv_mtr" style="width:100px;"
                                        class="form-control text-center" readonly placeholder="0.00">
                                    <label for="total_inv_mtr">Total Qty Mtr</label>
                                </div>
                                <template v-if="active_tab === 'package'">
                                    <button type="button" class="btb btn-sm btn-success mr-2" v-if="parseInt(fields.packing_status) !== 2" :disabled="btnDisable" @click="saveRoll(2)">
                                        <i v-if="draftBtnLoader" class="fa fa-spinner fa-spin"></i> <i v-else
                                            class="fa fa-folder" aria-hidden="true"></i> Draft
                                    </button>
                                    <button type="button" class="btb btn-sm btn-primary" v-if="parseInt(fields.packing_status) !== 2" :disabled="btnDisable" @click="saveRoll(1)">
                                        <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-floppy-o" aria-hidden="true"></i>
                                        Save
                                    </button>
                                </template>
                                <template v-else>
                                    <button type="button" class="btb btn-sm btn-primary" :disabled="btnDisable" @click="updateRollData">
                                        <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-floppy-o" aria-hidden="true"></i>
                                        Save
                                    </button>
                                </template>
                            </div>
                        </div>
                        <form style="position: relative;">
                            <div class="modal-body">
                                <div class="modal-content-result content-result" id="body_result_section">
                                    <div class="panel">
                                        <div class="row" v-if="loader">
                                            <div class="col">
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
                                            </div>
                                        </div>
                                        <div class="panel-body p-0" v-else>
                                            <div class="row">
                                                <div class="col-12">
                                                    <table class="table table-sm table-bordered table-hover"
                                                        style="display: table; margin-bottom: 0rem;">
                                                        <thead></thead>
                                                        <tbody>
                                                            <tr>
                                                                <th scope="col">Invoice No</th>
                                                                <td>{{ fields.inv_no }}</td>
                                                                <th scope="col">Gate In No</th>
                                                                <td>{{ fields.gate_in_code }}</td>
                                                                <th scope="col">Challan No</th>
                                                                <td>{{ fields.challan_no }}</td>
                                                                <th scope="col">PKG Qty</th>
                                                                <td>
                                                                    <template v-if="parseInt(fields.packing_status) !== 2">
                                                                        <input type="text" class="form-control" v-model="fields.package"/>
                                                                    </template>
                                                                    <template v-else>
                                                                        {{ fields.package }}
                                                                    </template>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="col">PKG Uom</th>
                                                                <td>
                                                                    <template v-if="parseInt(fields.packing_status) !== 2">
                                                                        <v-select class="select-data" id="pkg_uom" v-model="fields.pkg_uom_id" :options="Object.entries(uoms).map(([key, value]) => ({ id: key, name: value }))" label="name"
                                                                        :reduce="(uom) => uom.id" >
                                                                        </v-select>
                                                                    </template>
                                                                    <template v-else>
                                                                        {{uoms[fields.pkg_uom_id] ?? null}}
                                                                    </template>
                                                                </td>
                                                                <th scope="col">Value</th>
                                                                <td>{{ fields.pkg_value }}</td>
                                                                <th scope="col">Ship Mode</th>
                                                                <td>{{ fields.shipping_mode_name }}</td>
                                                                <th scope="col">BL No</th>
                                                                <td>{{ fields.transp_doc_no1 }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="col-md-12 pb-0">
                                                    <div  class="panel border-1 p-1 m-0 mb-1">
                                                        <div class="panel-heading p-1"><b>
                                                            <i @click="pishow = !pishow" :class="pishow ? 'fa fa-minus-square text-danger' : 'fa fa-plus-square text-success'"  style="font-size: 18px; margin-right: 20px; background: rgb(236, 236, 236);"></i>
                                                            PI Info</b></div>
                                                        <div class="panel-body p-2 table-responsive" v-if="pishow" style="position: relative;">
                                                            <table class="table table-sm table-bordered mb-0" style="width:auto;">
                                                                <thead class="table-info">
                                                                    <tr class="text-center">
                                                                        <th>Source</th>
                                                                        <th>Ref NO</th>
                                                                        <th>Style</th>
                                                                        <th>Order</th>
                                                                        <th>Group Qty</th>
                                                                        <th>Item</th>
                                                                        <th>Color</th>
                                                                        <th>Article</th>
                                                                        <th>Gmt Qty</th>
                                                                        <th>Cons.</th>
                                                                        <th>PI Qty (<span style="color: red;">{{ pi_info[0]?.uom_name }}</span>)</th>
                                                                        <th>Challan Qty (<span style="color: red;">{{ pi_info[0]?.uom_name }}</span>)</th>
                                                                        <th v-if="pi_info[0]?.uom_name != 'Yds'"><span style="color: green;">PI Quantity In Yds</span></th>
                                                                        <th v-if="pi_info[0]?.uom_name == 'Kg'"><span style="color: green;">C/W</span></th>
                                                                        <th v-if="pi_info[0]?.uom_name == 'Kg'"><span style="color: green;">GSM</span></th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <template v-if="pi_info.length > 0">
                                                                        <tr v-for="(pi,i) in pi_info" :key="i" class="text-center">
                                                                            <td>{{ pi.source_point }}</td>
                                                                            <td>{{ pi.ref_no }}</td>
                                                                            <td>{{ pi.stl_no }}</td>
                                                                            <td>{{ pi.order_code }}</td>
                                                                            <td>{{ pi.order_qty }}</td>
                                                                            <td>{{ pi.item_name }}</td>
                                                                            <td>{{ pi.clr_combine_name }}</td>
                                                                            <td>{{ pi.art_name }}</td>
                                                                            <td>{{ pi.garment_qty }}</td>
                                                                            <td>{{ pi.consumption }}</td>
                                                                            <td>{{ pi.pi_qty }}</td>
                                                                            <td>{{ pi.qty }}</td>
                                                                            <td class="text-right" v-if="pi_info[0]?.uom_name != 'Yds'"><span style="color: green; font-weight: 700;">{{ numberFormat(pi.pi_qty_in_yds, 2, '.', '') }}</span></td>
                                                                            <template v-if="pi?.uom_name == 'Kg'">
                                                                                <td style="vertical-align: top; font-weight: 700; color: green;" class="text-center">
                                                                                    <template v-if="pi.cw_edit_mode == 0">
                                                                                        {{ pi.cw ?? 0 }}
                                                                                        <button type="button" v-if="canAny(['Store  CW Update'])" class="btn btn-sm btn-warning" @click="pi.cw_edit_mode = 1"><i class="las la-edit"></i></button>
                                                                                    </template>
                                                                                    <template v-else>
                                                                                        <input type="text" :name="`${pi.id}_pi.cw`" :id="`${pi.id}_pi.cw`" v-model="pi.cw">
                                                                                        <button type="button" v-if="canAny(['Store CW Update'])" class="btn btn-sm btn-success" @click="updateCW(pi)"><i class="las la-save"></i></button>
                                                                                    </template>
                                                                                </td>
                                                                                <td style="vertical-align: top; font-weight: 700; color: green;" class="text-center">
                                                                                    <template v-if="pi.gsm_edit_mode == 0">
                                                                                        {{ pi.gsm ?? 0 }}
                                                                                        <button type="button" v-if="canAny(['Store GSM Update'])" class="btn btn-sm btn-warning" @click="pi.gsm_edit_mode = 1"><i class="las la-edit"></i></button>
                                                                                    </template>
                                                                                    <template v-else>
                                                                                        <input type="text" :name="`${pi.id}_pi.gsm`" :id="`${pi.id}_pi.gsm`" v-model="pi.gsm">
                                                                                        <button type="button" v-if="canAny(['Store GSM Update'])" class="btn btn-sm btn-success" @click="updateGSM(pi)"><i class="las la-save"></i></button>
                                                                                    </template>
                                                                                </td>
                                                                            </template>
                                                                        </tr>
                                                                        <tr v-if="pi_info[0]?.uom_name != 'Yds'">
                                                                            <td colspan="12">&nbsp;</td>
                                                                            <td class="text-right" style="color: green; font-weight: 700;">{{ numberFormat(totalYds, 2, '.', '') }}</td>
                                                                        </tr>
                                                                    </template>
                                                                </tbody>
                                                            </table>
                                                            <img
                                                                v-if="pi_info[0]?.uom_name != 'Yds'"
                                                                @click="openFormula()"
                                                                style="cursor: pointer; width: 350px; position: absolute; top: 0; right: 0;"
                                                                src="/assets/images/kg-to-yds-formula.png"
                                                                alt="Kg to yds formula"
                                                                />
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="col-12 py-0">
                                                    <div class="row">
                                                        <div class="col-3">
                                                            <ul class="nav nav-pills mb-1 pl-0" id="pills-tab" role="tablist">
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link"
                                                                        :class="active_tab === 'package' ? 'active' : ''"
                                                                        id="pills-package-tab" data-toggle="pill"
                                                                        data-target="#pills-package" type="button" role="tab"
                                                                        aria-controls="pills-pi" aria-selected="true"
                                                                        @click="active_tab = 'package';package_rolls(fields.id)"><i
                                                                            class="las la-box"></i> Package</button>
                                                                </li>
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link"
                                                                        :class="active_tab === 'head_cut' ? 'active' : ''"
                                                                        id="pills-package-tab" data-toggle="pill"
                                                                        data-target="#pills-head_cut" type="button" role="tab"
                                                                        aria-controls="pills-pi" aria-selected="true"
                                                                        @click="active_tab = 'head_cut';package_rolls(fields.id)"><i
                                                                            class="las la-cut"></i> Head Cut</button>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                        <div class="col-9">
                                                            <div class="row m-1" v-if="parseInt(fields.packing_status) == 2 && active_tab == 'head_cut'">
                                                                <template v-if="canAny(['Add Dispo No'])">
                                                                    <div class="col-sm-2 p-1">
                                                                        <div class="form-group has-float-label">
                                                                            <input
                                                                                type="text"
                                                                                class="form-control"
                                                                                v-model="colors[color_index].dispo_no"
                                                                                style="padding: 5px 10px; height: 30px; border-radius: 4px;"
                                                                                name="dispo_no"
                                                                                id="dispo_no"
                                                                                placeholder="Dispo no.">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-1 p-1">
                                                                        <button :disabled="dispoBtnLoader" type="button" class="btn btn-sm btn-outline-success" @click="setDispoNo(color_index)">
                                                                            <i v-if="dispoBtnLoader" class="fa fa-spinner fa-spin"></i>
                                                                            Save
                                                                        </button>
                                                                    </div>
                                                                </template>
                                                                <template v-if="warehouse_n_bin && canAny(['Bin Assign From Headcut'])">
                                                                    <div class="col-sm-2 p-1">
                                                                        <div class="form-group has-float-label">
                                                                            <v-select
                                                                                v-if="warehouse_n_bin.warehouses != undefined"
                                                                                v-model="w_fields.warehouse_id"
                                                                                :options="warehouse_n_bin.warehouses"
                                                                                label="label"
                                                                                :reduce="(item) => item.value"
                                                                                placeholder="Choose a Warehouse"
                                                                            ></v-select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-2 p-1">
                                                                        <div class="form-group has-float-label">
                                                                            <v-select
                                                                                v-if="warehouse_n_bin.bins != undefined && warehouse_n_bin.bins[w_fields.warehouse_id] != undefined"
                                                                                v-model="w_fields.bin_id"
                                                                                :options="warehouse_n_bin.bins[w_fields.warehouse_id]"
                                                                                label="label"
                                                                                :reduce="(item) => item.value"
                                                                                placeholder="Choose a Bin"
                                                                            ></v-select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-2 p-1">
                                                                        <button :disabled="binBtnLoader" type="button" class="btn btn-sm btn-success" @click="setBin(color_index)">
                                                                            <i v-if="binBtnLoader" class="fa fa-spinner fa-spin"></i>
                                                                            Set Bin
                                                                        </button>
                                                                    </div>
                                                                </template>
                                                            </div>  
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-12 pb-0" style="border-top: 1px solid #eee;"></div>

                                                <div class="col-12 pt-0 px-0">
                                                    <div class="tab-content" id="pills-tabContent">

                                                        <!--Start :: Package Tab -->
                                                        <div class="tab-pane fade" :class="active_tab === 'package' ? 'show active' : ''" id="pills-package" role="tabpanel" aria-labelledby="pills-package-tab">
                                                            <div class="row" v-if="colorLoader">
                                                                <div class="col">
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
                                                                </div>
                                                            </div>
                                                            <div class="row mt-0 mx-3" v-else>

                                                                <div class="col-md-11 pt-0 px-0 pb-0 sticky-top1">
                                                                    <ul class="nav nav-pills mb-2 mt-2 px-0" id="pills-tab" role="tablist">
                                                                        <li v-for="(color, k) in colors" :key="k" class="nav-item"
                                                                            style="position:relative;margin-right: 20px;margin-bottom:10px;">
                                                                            <a @click="color_index = k; calculateTotalYds()" data-toggle="tab"
                                                                                class="color-active-tav nav-link" role="tab"
                                                                                aria-controls="home" aria-selected="true" :href="'#tab_' + k"
                                                                                :class="k === color_index ? 'active' : ''">
                                                                                <i class="green ace-icon fa fa-list bigger-120"></i>
                                                                                Color:
                                                                                <span style="font-weight: 600;">{{ color.clr_combine_name ?
                                                                                    color.clr_combine_name :
                                                                                    k }}</span>
                                                                            </a>
                                                                            <button v-if="k !== 0 && k === (colors.length - 1) && parseInt(fields.packing_status) !== 2 && color.deletable === true" type="button"
                                                                                class="btn btn-danger btn-sm" @click="removeColor(k)"
                                                                                :title="`Remove Color: ${k}`"
                                                                                style="position: absolute;top: -10px; right: -10px;border-radius: 50%;padding: 0px;width: 25px;height: 25px;"><i
                                                                                    class="fa fa-close"></i></button>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                                <div class="col-md-1 text-right sticky-top1 px-0 pb-0 pt-0">
                                                                    <button v-if="parseInt(fields.packing_status) !== 2" type="button" class="btn btn-outline-success btn-sm mt-3"
                                                                        @click="addMoreColor" title="Add More Amend"><i
                                                                            class="fa fa-plus-circle"></i></button>
                                                                </div>

                                                                <div class="col-md-12">
                                                                    <div class="tabbable">
                                                                        <div class="tab-content no-border">
                                                                            <div v-for="(color, k) in colors" :key="k" :id="'tab_' + k"
                                                                                class="tab-pane" :class="k === color_index ? ' in active' : ''">
                                                                                <div class="panel-body p-0">
                                                                                    <div class="row sticky-top2" style="padding-top:10px;">
                                                                                        <div class="col-md-3 col-sm-4 px-1 py-0">
                                                                                            <div
                                                                                                class="form-group has-required has-float-label">
                                                                                                <v-select v-model="color.clr_id"
                                                                                                    @input="setColorName" :id="`clr_id_${k}`"
                                                                                                    :options="Object.values(data_colors)" label="clr_combine_name"
                                                                                                    :reduce="color => color.clr_id"
                                                                                                    placeholder="Select Color" :disabled="parseInt(fields.packing_status) !== 2 ? false : true">

                                                                                                </v-select>
                                                                                                <label :for="`clr_id_${k}`">Color</label>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-3 col-sm-4 px-1 py-0">
                                                                                            <div
                                                                                                class="form-group has-required has-float-label">
                                                                                                <v-select v-model="color.art_id"
                                                                                                    :id="`art_id_${k}`"
                                                                                                    :options="articles" label="art_name"
                                                                                                    :reduce="art => art.id"
                                                                                                    placeholder="Select Please" :disabled="parseInt(fields.packing_status) !== 2 ? false : true">

                                                                                                </v-select>
                                                                                                <label :for="`art_id_${k}`">Article</label>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-3 col-sm-4 px-1 py-0">
                                                                                            <div
                                                                                                class="form-group  has-float-label">
                                                                                                <input v-model="color.total_roll"
                                                                                                    :disabled="color.clr_id && parseInt(fields.packing_status) !== 2 ? false : true"
                                                                                                    @input="addTotalRoll" :id="`total_roll_${k}`"
                                                                                                    class="form-control"
                                                                                                    placeholder="Enter Total Roll">
                                                                                                <label :for="`total_roll_${k}`">Total Roll</label>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-1 col-sm-2 px-1 py-0">
                                                                                            <div
                                                                                                class="form-group has-float-label">
                                                                                                <input v-model="color.width" @input="setWidth"
                                                                                                    :id="`width_${k}`" class="form-control" :disabled="parseInt(fields.packing_status) !== 2 ? false : true"
                                                                                                    placeholder="Enter Width">
                                                                                                <label :for="`width_${k}`">Width</label>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-1 col-sm-1 px-1 py-0" v-if="color.claimed_roll_count > 0">
                                                                                            <span class="badge border border-danger text-danger" style="line-height: 25px;"><b>Claimed Roll Count: {{ color.claimed_roll_count }}</b></span>
                                                                                        </div>
                                                                                        <div class="col-md-1 col-sm-1 px-1 py-0" v-if="color.deleted_roll_count > 0">
                                                                                            <span class="badge border border-danger text-danger" style="line-height: 25px;"><b>Deleted Roll Count: {{ color.deleted_roll_count }}</b></span>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row" v-if="parseInt(fields.packing_status) !== 2">
                                                                                        <div class="col-md-12 table-responsive">
                                                                                            <table class="table table-bordered table-sm" style="width:auto;margin: 0 auto;">
                                                                                                <thead class="table-primary">
                                                                                                    <tr class="font-weight-bold text-center">
                                                                                                        <th colspan="5">Color</th>
                                                                                                        <th colspan="9">Order</th>
                                                                                                    </tr>
                                                                                                    <tr class="font-weight-bold text-center table-success">
                                                                                                        <td>Check</td>
                                                                                                        <td>Import Qty</td>
                                                                                                        <td>Prev. Rcvd. Qty</td>
                                                                                                        <td>Remaining Qty <span v-if="pi_info[0]?.uom_name != 'Yds'" style="color: red;">({{ pi_info[0]?.uom_name }})</span></td>
                                                                                                        <td v-if="pi_info[0]?.uom_name != 'Yds'"><span style="color: green;">Remaining Quantity In Yds</span></td>
                                                                                                        <td>Color</td>
                                                                                                        <td>Source</td>
                                                                                                        <td>Ref No</td>
                                                                                                        <td>Style</td>
                                                                                                        <td>Order</td>
                                                                                                        <td>Item</td>
                                                                                                        <td>PI Qty</td>
                                                                                                        <td>Import Qty</td>
                                                                                                        <td>Prev. Rcvd. Qty</td>
                                                                                                        <td>Remaining Qty <span v-if="pi_info[0]?.uom_name != 'Yds'" style="color: red;">({{ pi_info[0]?.uom_name }})</span></td>
                                                                                                        <td v-if="pi_info[0]?.uom_name != 'Yds'"><span style="color: green;">Remaining Quantity In Yds</span></td>
                                                                                                        <td v-if="pi_info[0]?.uom_name == 'Kg'"><span style="color: green;">Size</span></td>
                                                                                                        <td v-if="pi_info[0]?.uom_name == 'Kg'"><span style="color: green;">GSM</span></td>
                                                                                                    </tr>
                                                                                                </thead>
                                                                                                <tbody>
                                                                                                    <template v-if="pi_colors.length > 0">
                                                                                                        <template v-for="(pi_clr,i) in pi_colors">
                                                                                                            <tr v-for="(order,j) in Object.values(pi_clr.orders)" :key="i+'_'+j">
                                                                                                                <td v-if="j === 0" :rowspan="Object.values(pi_clr.orders).length">
                                                                                                                    <input type="checkbox" :id="`bci_id_${pi_clr.clr_id}`"
                                                                                                                        :name="`inv_id_${pi_clr.clr_id}`" class="w-20"
                                                                                                                    :checked="isChecked(pi_clr,color)" @change="toggleColor(pi_clr,color)" />
                                                                                                                    </td>
                                                                                                                <td style="vertical-align: top;" v-if="j === 0" :rowspan="Object.values(pi_clr.orders).length">{{ pi_clr.import_qty }}</td>
                                                                                                                <td style="vertical-align: top;" v-if="j === 0" :rowspan="Object.values(pi_clr.orders).length">{{ pi_clr.received_qty }}</td>
                                                                                                                <td style="vertical-align: top;" v-if="j === 0" :rowspan="Object.values(pi_clr.orders).length">{{ pi_clr.remaining_qty }}</td>
                                                                                                                <template v-if="pi_info[0]?.uom_name != 'Yds'">
                                                                                                                    <td style="vertical-align: top; font-weight: 700; color: green;" v-if="j === 0" :rowspan="Object.values(pi_clr.orders).length">{{ numberFormat(pi_clr.pi_qty_in_yds, 2, '.', '') }}</td>
                                                                                                                </template>
                                                                                                                <td style="vertical-align: top;" v-if="j === 0" :rowspan="Object.values(pi_clr.orders).length">{{ pi_clr.clr_name }}</td>
                                                                                                                <td style="vertical-align: top;" class="text-center">{{ order.source_point }}</td>
                                                                                                                <td style="vertical-align: top;" class="text-center">{{ order.pi_no }}</td>
                                                                                                                <td style="vertical-align: top;" class="text-center">{{ order.stl_no }}</td>
                                                                                                                <td style="vertical-align: top;" class="text-center">{{ order.order_code }}</td>
                                                                                                                <td style="vertical-align: top;" class="text-center">{{ order.item_name }}</td>
                                                                                                                <td style="vertical-align: top;" class="text-center">{{ order.pi_qty }}</td>
                                                                                                                <td style="vertical-align: top;" class="text-center">{{ order.import_qty }}</td>
                                                                                                                <td style="vertical-align: top;" class="text-center">{{ order.received_qty }}</td>
                                                                                                                <td style="vertical-align: top;" class="text-center">{{ order.remaining_qty }}</td>
                                                                                                                <template v-if="pi_info[0]?.uom_name != 'Yds'">
                                                                                                                    <td style="vertical-align: top; font-weight: 700; color: green;" v-if="pi_info[0]?.uom_name != 'Yds'" class="text-center">{{ order.pi_qty_in_yds }}</td>
                                                                                                                </template>
                                                                                                                <template v-if="pi_info[0]?.uom_name == 'Kg'">
                                                                                                                    <td style="vertical-align: top; font-weight: 700; color: green;" v-if="pi_info[0]?.uom_name != 'Yds'" class="text-center">{{ order.size }}</td>
                                                                                                                    <td style="vertical-align: top; font-weight: 700; color: green;" v-if="pi_info[0]?.uom_name != 'Yds'" class="text-center">{{ order.gsm }}</td>
                                                                                                                </template>
                                                                                                            </tr>
                                                                                                        </template>
                                                                                                    </template>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <table
                                                                                            class="table table-bordered table-sm table-hovered">
                                                                                            <thead>
                                                                                                <tr class="sticky-top3">
                                                                                                    <th colspan="4" class="text-center vam">
                                                                                                        <textarea rows="1" style="height: 30px;" v-model="supplier_roll" :disabled="parseInt(fields.packing_status) !== 2 ? false : true" @keydown.enter="setSupplierRoll(color)" type="text" name="filter" id="setSupplierRoll" class="form-control styled-textarea bg-white" placeholder="Paste Excel Roll Column Data" autocomplete="off" ></textarea>

                                                                                                    </th>
                                                                                                    <th colspan="2" class="text-center vam">
                                                                                                        <textarea rows="1" style="height: 30px;" v-model="roll_yards" :disabled="parseInt(fields.packing_status) !== 2 ? false : true" @keydown.enter="setSupplierRollQty(color)" type="text" name="filter"
                                                                                                        id="setSupplierRoll" class="form-control styled-textarea bg-white" placeholder="Paste Excel Yards Column Data" autocomplete="off" ></textarea>
                                                                                                    </th>
                                                                                                    <th class="text-center vam">
                                                                                                        <textarea rows="1" style="height: 30px;" v-model="roll_lot" :disabled="parseInt(fields.packing_status) !== 2 ? false : true" @keydown.enter="setSupplierRollLotNo(color)" type="text" name="filter"
                                                                                                        id="setSupplierRoll" class="form-control styled-textarea bg-white" placeholder="Paste Excel Lot Column Data" autocomplete="off" ></textarea>
                                                                                                    </th>
                                                                                                    <th v-if="parseInt(fields.packing_status) !== 2" class="text-center vam"><button type="button" class="btn btn-outline-warning btn-sm" @click="supplier_roll = '';roll_yards = '';roll_lot='';"><i class="fa fa-undo"></i></button></th>

                                                                                                </tr>
                                                                                                <tr style="position: sticky;top: 232px;background: white;z-index: 1;">
                                                                                                    <th scope="col"
                                                                                                        class="text-center vam"
                                                                                                        style="width:20px;">
                                                                                                        Sl&nbsp;NO
                                                                                                    </th>
                                                                                                    <th scope="col"
                                                                                                        class="text-center vam">
                                                                                                        Cutable Width
                                                                                                    </th>

                                                                                                    <th scope="col"
                                                                                                        class="text-center vam">
                                                                                                        Supplier Width
                                                                                                    </th>
                                                                                                    <th scope="col"
                                                                                                        class="text-center vam">
                                                                                                        <input v-model="filter_supplier_roll_no[k]" type="text" name="filter" id="filter_supplier_roll_no" class="form-control bg-white" placeholder="Search Roll No" autocomplete="off" />
                                                                                                    </th>
                                                                                                    <th scope="col"
                                                                                                        class="text-center vam">
                                                                                                        <input v-model="filter_supplier_length_yds[k]" type="text" name="filter"
                                                                                                            id="filter_supplier_length_yds" class="form-control bg-white" autocomplete="off" placeholder="Search Yards" />
                                                                                                    </th>
                                                                                                    <th scope="col"
                                                                                                        class="text-center vam">
                                                                                                        <input v-model="filter_supplier_length_mtr[k]" type="text" name="filter"
                                                                                                        id="filter_supplier_length_mtr" placeholder="Search Meter" class="form-control bg-white" autocomplete="off" />
                                                                                                    </th>
                                                                                                    <th scope="col"
                                                                                                        class="text-center vam">
                                                                                                        Lot No.
                                                                                                    </th>
                                                                                                    <th scope="col"
                                                                                                        class="text-center vam">
                                                                                                        Roll Type
                                                                                                    </th>
                                                                                                    <!-- <th scope="col"
                                                                                                        class="text-center vam">
                                                                                                        Barcode
                                                                                                    </th> -->
                                                                                                    <th scope="col" v-if="parseInt(fields.packing_status) !== 2"
                                                                                                        class="text-center vam">
                                                                                                        <i class="ace-icon fa fa-trash"> </i>
                                                                                                    </th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                                <template v-for="(roll, i) in get_roll_item">
                                                                                                    <tr v-if="roll.roll_type != 2 || roll.roll_type != 4"
                                                                                                        :key="color.clr_name + '_' + i">
                                                                                                        <td class="text-center" :class="roll.roll_type == 2 ? 'bg-danger' : ''">
                                                                                                            {{ i + 1 }}
                                                                                                        </td>
                                                                                                        <!-- <td class="text-center">
                                                                                                            {{ roll.roll_no ?? '' }}
                                                                                                        </td> -->
                                                                                                        <td
                                                                                                            :class="roll.cutable_width ? '' : 'table-danger'">
                                                                                                            <input type="text" :disabled="parseInt(fields.packing_status) !== 2 ? false : true"
                                                                                                                :id="`cut-width_${parseInt((k+1)+'000')+i}`"
                                                                                                                :name="`cutWidth${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                class="form-control text-center bg-white"
                                                                                                                v-model.trim="roll.cutable_width"
                                                                                                                @keydown.enter="focusNext($event, roll, 1)"
                                                                                                                @keydown.down="focusNext($event, roll, 1)"
                                                                                                                @keydown.up="focusPrevious($event, roll, 1)"
                                                                                                                @keydown.right="focusRight($event, roll, 1)"
                                                                                                                @keydown.left="focusLeft($event, roll, 1)">
                                                                                                        </td>
                                                                                                        <td
                                                                                                            :class="roll.inv_width ? '' : 'table-danger'">
                                                                                                            <input type="text" :disabled="parseInt(fields.packing_status) !== 2 ? false : true"
                                                                                                                :id="`inv-width_${parseInt((k+1)+'000')+i}`"
                                                                                                                :name="`invWidth${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                class="form-control text-center bg-white"
                                                                                                                v-model.trim="roll.inv_width"
                                                                                                                @keydown.enter="focusNext($event, roll, 2)"
                                                                                                                @keydown.down="focusNext($event, roll, 2)"
                                                                                                                @keydown.up="focusPrevious($event, roll, 2)"
                                                                                                                @keydown.right="focusRight($event, roll, 2)"
                                                                                                                @keydown.left="focusLeft($event, roll, 2)">
                                                                                                        </td>

                                                                                                        <td
                                                                                                            :class="roll.sup_roll_no ? '' : 'table-danger'">
                                                                                                            <input type="text" :disabled="parseInt(fields.packing_status) !== 2 ? false : true"
                                                                                                                :id="`sup-roll_${parseInt((k+1)+'000')+i}`"
                                                                                                                :name="`supRoll${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                class="form-control text-center bg-white"
                                                                                                                v-model.trim="roll.sup_roll_no"
                                                                                                                @keydown.enter="focusNext($event, roll, 3)"
                                                                                                                @keydown.down="focusNext($event, roll, 3)"
                                                                                                                @keydown.up="focusPrevious($event, roll, 3)"
                                                                                                                @keydown.right="focusRight($event, roll, 3)"
                                                                                                                @keydown.left="focusLeft($event, roll, 3)">
                                                                                                        </td>
                                                                                                        <td
                                                                                                            :class="roll.inv_yds ? '' : 'table-danger'">
                                                                                                            <input type="text" :disabled="parseInt(fields.packing_status) !== 2 ? false : true"
                                                                                                                :id="`inv-yds_${parseInt((k+1)+'000')+i}`"
                                                                                                                :name="`invYds${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                class="form-control text-center bg-white"
                                                                                                                v-model.trim="roll.inv_yds"
                                                                                                                @input="convertYdsToMtr(roll)"
                                                                                                                @keydown.enter="focusNext($event, roll, 4)"
                                                                                                                @keydown.down="focusNext($event, roll, 4)"
                                                                                                                @keydown.up="focusPrevious($event, roll, 4)"
                                                                                                                @keydown.right="focusRight($event, roll, 4)"
                                                                                                                @keydown.left="focusLeft($event, roll, 4)">
                                                                                                        </td>
                                                                                                        <td
                                                                                                            :class="roll.inv_mtr ? '' : 'table-danger'">
                                                                                                            <input type="text" :disabled="parseInt(fields.packing_status) !== 2 ? false : true"
                                                                                                                :id="`inv-mtr_${parseInt((k+1)+'000')+i}`"
                                                                                                                :name="`invMtr${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                class="form-control text-center bg-white"
                                                                                                                v-model.trim="roll.inv_mtr"
                                                                                                                @input="convertMtrToYds(roll)"
                                                                                                                @keydown.enter="focusNext($event, roll, 5)"
                                                                                                                @keydown.down="focusNext($event, roll, 5)"
                                                                                                                @keydown.up="focusPrevious($event, roll, 5)"
                                                                                                                @keydown.right="focusRight($event, roll, 5)"
                                                                                                                @keydown.left="focusLeft($event, roll, 5)">
                                                                                                        </td>
                                                                                                        <td
                                                                                                            :class="roll.lot_no ? '' : 'table-danger'">
                                                                                                            <input type="text" :disabled="parseInt(fields.packing_status) !== 2 ? false : true"
                                                                                                                :id="`lot-no_${parseInt((k+1)+'000')+i}`"
                                                                                                                :name="`lotNo${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                                class="form-control text-center bg-white"
                                                                                                                v-model.trim="roll.lot_no"
                                                                                                                @keydown.enter="focusNext($event, roll, 6)"
                                                                                                                @keydown.down="focusNext($event, roll, 6)"
                                                                                                                @keydown.up="focusPrevious($event, roll, 6)"
                                                                                                                @keydown.right="focusRight($event, roll, 6)"
                                                                                                                @keydown.left="focusLeft($event, roll, 6)">
                                                                                                        </td>

                                                                                                        <td style="text-align: center;">
                                                                                                            <span class="badge badge-sm" :class="roll.roll_type_badge_color">{{ roll.roll_type_name }}</span>
                                                                                                        </td>
                                                                                                        <!-- <td v-if="roll.roll_no"
                                                                                                            @click="printSlip(roll.roll_no)"
                                                                                                            class="text-center">
                                                                                                            <barcode :value="roll.roll_no" tag="svg"
                                                                                                                :options="{ height: 25, width: 0.8, displayValue: false, }">
                                                                                                            </barcode>
                                                                                                        </td>
                                                                                                        <td v-else></td> -->

                                                                                                        <td style="text-align: center;" v-if="parseInt(fields.packing_status) !== 2">
                                                                                                            <a v-if="!roll.order_id && !roll.shrinkage_group && !roll.shade" type="button"
                                                                                                                class="btn btn-xs btn-outline-danger"
                                                                                                                @click="removeRoll(i)">
                                                                                                                <i class="ace-icon fa fa-trash">
                                                                                                                </i>
                                                                                                            </a>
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
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--End :: Package Tab -->

                                                        <!--Start :: Head Cut Tab -->
                                                        <div class="tab-pane fade" :class="active_tab === 'head_cut' ? 'show active' : ''" id="pills-package" role="tabpanel" aria-labelledby="pills-package-tab">
                                                            <div class="row" v-if="colorLoader">
                                                                <div class="col">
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
                                                                </div>
                                                            </div>
                                                            <div class="row mt-0 mx-3" v-else>
                                                                <div class="col-md-11 pt-0 px-0 pb-0 sticky-top1">
                                                                    <ul class="nav nav-pills mb-2 mt-2 px-0" id="pills-tab"
                                                                        role="tablist">
                                                                        <li v-for="(color, k) in colors" :key="k"
                                                                            class="nav-item m-0"
                                                                            style="position:relative;margin-right: 20px;margin-bottom:10px;">
                                                                            <a @click="color_index = k;calculateTotalYds()" data-toggle="tab" class="color-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" :href="'#tab_' + k" :class="k === color_index ? 'active' : ''">
                                                                                <i class="green ace-icon fa fa-list bigger-120"></i> Color:
                                                                                <span style="font-weight: 600;">{{ color.clr_combine_name ? color.clr_combine_name : k }}</span>
                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                                <!-- <div
                                                                    v-if="color_index !== undefined && checkedRollSummaryByColor[color_index]?.checkedCount"
                                                                    class="col-md-2 pt-2 pull-right"
                                                                    style="position: absolute; top: -25px; right: 60px; z-index: 100; background: white; color: red;"
                                                                    >
                                                                    <span>
                                                                        Checked Roll: {{ checkedRollSummaryByColor[color_index].checkedCount }} and Total Yds:
                                                                        {{ checkedRollSummaryByColor[color_index].totalInvYds.toFixed(2) }}
                                                                    </span>
                                                                </div> -->

                                                                <div class="col-md-1 px-0 pb-0 sticky-top1 text-right" style="padding-top: 12px !important;">
                                                                    <a :href="'/store_inventory/initial-inventory-fabric-head-cut-excel/' + fields.id + '/' + colors[color_index].id" class="btn btn-success btn-sm text-white">
                                                                        <i class="fa fa-file-excel-o" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                                <hr />
                                                                <div class="col-md-12 pt-2">
                                                                    <div class="tabbable">
                                                                        <div class="tab-content no-border">
                                                                            <div v-for="(color, k) in colors" :key="k"
                                                                                :id="'tab_' + k" class="tab-pane"
                                                                                :class="k === color_index ? ' in active' : ''">
                                                                                <div class="panel-body p-0">
                                                                                    <div class="row mt-2 mx-0">
                                                                                        <table
                                                                                            class="table table-bordered table-sm table-hovered">
                                                                                            <thead>
                                                                                                <tr class="sticky-top4">
                                                                                                    <th v-if="canAny(['Bin Assign From Headcut'])">&nbsp;</th>
                                                                                                    <th scope="col" class="text-center vam" style="width:20px;"> Sl&nbsp;NO</th>
                                                                                                    <th scope="col" class="text-center vam" style="white-space: nowrap;">Factory Roll No.</th>
                                                                                                    <th scope="col" class="text-center vam" style="white-space: nowrap;">Article</th>
                                                                                                    <th scope="col" class="text-center vam">Cutable Width</th>
                                                                                                    <th scope="col" class="text-center vam">Supplier Width</th>
                                                                                                    <th scope="col" class="text-center vam">Actual Width</th>
                                                                                                    <th scope="col" class="text-center vam">
                                                                                                        <input v-model="filter_supplier_roll_no[k]" type="text"  name="filter" id="filter_supplier_roll_no" placeholder="Supplier Roll No." class="form-control bg-white" autocomplete="off" />
                                                                                                    </th>
                                                                                                    <th scope="col" class="text-center vam">
                                                                                                        <input v-model="filter_supplier_length_yds[k]" type="text" name="filter" id="filter_supplier_length_yds" placeholder="Supplier Length Yards" class="form-control bg-white" autocomplete="off" />
                                                                                                    </th>
                                                                                                    <th scope="col" class="text-center vam">
                                                                                                        <input v-model="filter_supplier_length_mtr[k]" type="text" name="filter" id="filter_supplier_length_mtr" placeholder="Supplier Length Mtr" class="form-control bg-white" autocomplete="off" />
                                                                                                    </th>
                                                                                                    <th scope="col" class="text-center vam">Lot No.</th>
                                                                                                    <th scope="col" class="text-center vam">Role Type</th>
                                                                                                    <th scope="col" class="text-center vam"  v-if="canAny(['Warehouse Shown on Headcut'])">Warehouse</th>
                                                                                                    <th scope="col" class="text-center vam">Bin</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                                <tr v-for="(roll, i) in get_roll_item" :key="color.clr_name + '_' + i">
                                                                                                    <td v-if="canAny(['Bin Assign From Headcut'])">
                                                                                                        <input type="checkbox" :name="`roll_chk_${i}`" :id="`roll_chk_${i}`" v-model="roll.checked">
                                                                                                    </td>
                                                                                                    <td class="text-center" :class="roll.roll_type == 2 ? 'bg-danger' : ''">{{ i + 1 }}</td>
                                                                                                    <td class="text-center" style="white-space: nowrap;" :style="roll.roll_type == 2 ? 'text-decoration: line-through' : ''">{{ roll.roll_no ?? '' }}</td>
                                                                                                    <td class="text-center" style="white-space: nowrap;">{{ roll.art_id && parseInt(roll.art_id) !== 0 ? Object.values(articles).find((art) => parseInt(art.id) === parseInt(roll.art_id))?.art_name : null  }}</td>
                                                                                                    <td
                                                                                                        :class="roll.cutable_width ? 'table-warning' : 'table-danger'">
                                                                                                        <input type="text"
                                                                                                            :id="`cut-width_${parseInt((k+1)+'000')+i}`"
                                                                                                            :name="`cutWidth${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                            class="form-control text-center bg-white"
                                                                                                            v-model.trim="roll.cutable_width"
                                                                                                            :disabled="(roll.shrinkage_group && roll.shade) ? true : false"
                                                                                                            @keydown.enter="focusNext($event, roll, 1)"
                                                                                                            @keydown.down="focusNext($event, roll, 1)"
                                                                                                            @keydown.up="focusPrevious($event, roll, 1)"
                                                                                                            @keydown.right="focusRight($event, roll, 1)"
                                                                                                            @keydown.left="focusLeft($event, roll, 1)">
                                                                                                    </td>
                                                                                                    <td
                                                                                                        :class="roll.inv_width ? 'table-warning' : 'table-danger'">
                                                                                                        <input type="text"
                                                                                                            :id="`inv-width_${parseInt((k+1)+'000')+i}`"
                                                                                                            :name="`invWidth${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                            class="form-control text-center bg-white"
                                                                                                            v-model.trim="roll.inv_width"
                                                                                                            :disabled="(roll.shrinkage_group && roll.shade) ? true : false"
                                                                                                            @keydown.enter="focusNext($event, roll, 2)"
                                                                                                            @keydown.down="focusNext($event, roll, 2)"
                                                                                                            @keydown.up="focusPrevious($event, roll, 2)"
                                                                                                            @keydown.right="focusRight($event, roll, 2)"
                                                                                                            @keydown.left="focusLeft($event, roll, 2)">
                                                                                                    </td>

                                                                                                    <td
                                                                                                        :class="roll.act_width ? 'table-warning' : 'table-danger'">
                                                                                                        <input type="text"
                                                                                                            :id="`act-width_${parseInt((k+1)+'000')+i}`"
                                                                                                            :name="`actWidth${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                            class="form-control text-center bg-white"
                                                                                                            v-model.trim="roll.act_width"
                                                                                                            :disabled="((roll.shrinkage_group && roll.shade) || roll.roll_type == 2) ? true : false"
                                                                                                            @keydown.enter="focusNext($event, roll, 3)"
                                                                                                            @keydown.down="focusNext($event, roll, 3)"
                                                                                                            @keydown.up="focusPrevious($event, roll, 3)"
                                                                                                            @keydown.right="focusRight($event, roll, 3)"
                                                                                                            @keydown.left="focusLeft($event, roll, 3)">
                                                                                                    </td>
                                                                                                    <td
                                                                                                        :class="roll.sup_roll_no ? 'table-warning' : 'table-danger'">
                                                                                                        <input type="text"
                                                                                                            :id="`sup-roll_${parseInt((k+1)+'000')+i}`"
                                                                                                            :name="`supRoll${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                            class="form-control text-center bg-white"
                                                                                                            v-model.trim="roll.sup_roll_no"
                                                                                                            :disabled="(roll.shrinkage_group && roll.shade) ? true : false"
                                                                                                            @keydown.enter="focusNext($event, roll, 4)"
                                                                                                            @keydown.down="focusNext($event, roll, 4)"
                                                                                                            @keydown.up="focusPrevious($event, roll, 4)"
                                                                                                            @keydown.right="focusRight($event, roll, 4)"
                                                                                                            @keydown.left="focusLeft($event, roll, 4)">
                                                                                                    </td>
                                                                                                    <td
                                                                                                        :class="roll.inv_yds ? 'table-warning' : 'table-danger'">
                                                                                                        <input type="text"
                                                                                                            :id="`inv-yds_${parseInt((k+1)+'000')+i}`"
                                                                                                            :name="`invYds${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                            class="form-control text-center bg-white"
                                                                                                            :disabled="(roll.shrinkage_group && roll.shade) ? true : false"
                                                                                                            v-model.trim="roll.inv_yds"
                                                                                                            @input="convertYdsToMtr(roll)"
                                                                                                            @keydown.enter="focusNext($event, roll, 5)"
                                                                                                            @keydown.down="focusNext($event, roll, 5)"
                                                                                                            @keydown.up="focusPrevious($event, roll, 5)"
                                                                                                            @keydown.right="focusRight($event, roll, 5)"
                                                                                                            @keydown.left="focusLeft($event, roll, 5)">
                                                                                                    </td>
                                                                                                    <td
                                                                                                        :class="roll.inv_mtr ? 'table-warning' : 'table-danger'">
                                                                                                        <input type="text"
                                                                                                            :id="`inv-mtr_${parseInt((k+1)+'000')+i}`"
                                                                                                            :name="`invMtr${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                            class="form-control text-center bg-white"
                                                                                                            :disabled="(roll.shrinkage_group && roll.shade) ? true : false"
                                                                                                            v-model.trim="roll.inv_mtr"
                                                                                                            @input="convertMtrToYds(roll)"
                                                                                                            @keydown.enter="focusNext($event, roll, 6)"
                                                                                                            @keydown.down="focusNext($event, roll, 6)"
                                                                                                            @keydown.up="focusPrevious($event, roll, 6)"
                                                                                                            @keydown.right="focusRight($event, roll, 6)"
                                                                                                            @keydown.left="focusLeft($event, roll, 6)">
                                                                                                    </td>
                                                                                                    <td
                                                                                                        :class="roll.lot_no ? 'table-warning' : 'table-danger'">
                                                                                                        <input type="text"
                                                                                                            :id="`lot-no_${parseInt((k+1)+'000')+i}`"
                                                                                                            :name="`lotNo${color.clr_id}_${parseInt((k+1)+'000')+i}`"
                                                                                                            :disabled="((roll.shrinkage_group && roll.shade) || roll.roll_type == 2) ? true : false"
                                                                                                            class="form-control text-center bg-white"
                                                                                                            v-model.trim="roll.lot_no"
                                                                                                            @keydown.enter="focusNext($event, roll, 7)"
                                                                                                            @keydown.down="focusNext($event, roll, 7)"
                                                                                                            @keydown.up="focusPrevious($event, roll, 7)"
                                                                                                            @keydown.right="focusRight($event, roll, 7)"
                                                                                                            @keydown.left="focusLeft($event, roll, 7)">
                                                                                                    </td>

                                                                                                    <td style="text-align: center;">
                                                                                                        <span class="badge badge-sm" :class="roll.roll_type_badge_color">{{ roll.roll_type_name }}</span>
                                                                                                    </td>
                                                                                                    <td v-if="canAny(['Warehouse Shown on Headcut'])" style="text-align: center;">
                                                                                                        <span>{{ roll.warehouse_name }}</span>
                                                                                                    </td>
                                                                                                    <td style="text-align: center;">
                                                                                                        <span>{{ roll.bin_name }}</span>
                                                                                                    </td>
                                                                                                </tr>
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
                                                        <!--End :: Head Cut Tab -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="warehouseModalOpen" class="modal fade show" id="warehouseModal" tabindex="-1" aria-modal="true" role="dialog" style="display: block; padding-left: 0px; background-color: #00000080;">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="warehouseModal">Warehouse Setting Form</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <v-select
                        v-model="gate_in_warehouse"
                        :options="attributes.warehouse[dataForWarehouseSetting.receiver_unit_id]"
                        label="name"
                        :reduce="(item) => item.id"
                        placeholder="Choose a Warehouse"
                    ></v-select>
                    <!-- {{ attributes.warehouse[dataForWarehouseSetting.receiver_unit_id] }} -->
                    <button type="button" class="btn btn-sm btn-danger mt-5" data-bs-dismiss="modal" @click="closeWarehouseModal">Close</button>
                    <button type="button" class="btn btn-sm btn-success mt-5" @click="saveWarehouseOnGateIn">Save</button>
                </div>
                <div class="modal-footer">
                </div>
                </div>
            </div>
        </div>

    </div>

</template>

<script>
import Pagination from 'vue-pagination-2';
export default {
    name: "FabricInitialInventoryLatest",
    components: {
        Pagination
    },
    data() {
        return {
            warehouse_n_bin: null,
            w_fields: {
                warehouse_id: null,
                bin_id: null,
            },
            warehouse_name: null,
            bin_name: null,
            grn_btn_loader: false,
            grn_btn_disable: false,
            grn_id:null,
            binBtnLoader: false,
            dispoBtnLoader: false,
            url: window.location.origin,
            attributes:[],
            pageLoader: true,
            loader: false,
            totalDesserts: 0,
            dialog: false,
            saveRollModal:false,
            draftBtnLoader: false,
            btnLoader:false,
            btnDisable: false,
            nextBtnLoader: false,
            fields: {},
            color_index:0,
            colors: [{ id:'',clr_id: '', clr_name: '',clr_addt_name:'',clr_combine_name:'',art_id:'', width: '', total_roll: 0, rolls: [],pi_colors:[],deletable:true}],
            total_yds:0,
            total_mtr:0,
            errors: {},
            dataUrl: "/store_inventory/initial-inventory-fabric-list",
            options: {
                loader: false,
                title: 'Custom Datatable',
                responseData: [],
                columns: [
                    {
                        title: 'SL',
                        type: 'sl',
                        isVisible: false,
                        orderable: false
                    },
                    {
                        title: "Unit",
                        type: "select",
                        options: [],
                        key: "unit",
                        isVisible: true,
                        isFilter: true,
                        orderable: false
                    },
                    {
                        title: 'Buyer',
                        type: 'text',
                        key: 'b_shortname',
                        isVisible: true,
                        isFilter: true,
                        orderable: false
                    },
                    {
                        title: 'Invoice No',
                        type: 'text',
                        key: 'inv_no',
                        isFilter: true,
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Gate In No',
                        type: 'component',
                        key: 'gate_in_code',
                        isVisible: true,
                        orderable: false,
                        isFilter: true,
                        rowValues: true,
                        componentName: 'gate-in-action'
                    },
                    {
                        title: 'Receive Date',
                        type: 'date',
                        key: 'receive_date',
                        isVisible: true,
                        isFilter: true,
                        orderable: false
                    },
                    {
                        title: 'Challan No',
                        type: 'component',
                        key: 'challan_no',
                        isVisible: true,
                        orderable: false,
                        isFilter: true,
                        rowValues: true,
                        componentName: 'set-warehouse'
                    },
                    // {
                    //     title: 'Challan No',
                    //     type: 'text',
                    //     key: 'challan_no',
                    //     isVisible: true,
                    //     isFilter: true,
                    //     orderable: false,
                    //     rowValues: true,
                    //     componentName: 'set-warehouse'
                    // },
                    {
                        title: 'Packing Status',
                        type: 'select',
                        key: 'packing_status',
                        options: [
                            { value: 2, label: 'Complete' },
                            { value: 1, label: 'Draft' },
                            { value: 0, label: 'No' }
                        ],
                        isVisible: true,
                        isFilter: true,
                        orderable: false
                    },
                    {
                        title: 'Bin Status',
                        type: 'select',
                        key: 'bin_status',
                        options: [
                            { value: 2, label: 'Yes' },
                            { value: 1, label: 'No' }
                        ],
                        isVisible: true,
                        isFilter: true,
                        orderable: false
                    },
                    {
                        title: 'Roll Qty',
                        type: 'text',
                        key: 'roll_count',
                        isVisible: true,
                        isFilter: false,
                        orderable: false,
                    },
                    {
                        title: 'PKG Uom',
                        type: 'custom-html',
                        key: 'pkg_uom',
                        isVisible: true,
                        orderable: false,
                        render: row => this.attributes.uom[row.pkg_uom_id],
                    },
                    {
                        title: 'PKG Qty',
                        type: 'text',
                        key: 'package',
                        isVisible: true,
                        isFilter: true,
                        orderable: true
                    },
                    {
                        title: 'Supplier',
                        type: 'custom-html',
                        key: 'mr_supplier_id',
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        render: row => this.attributes.supplier[row.mr_supplier_id]
                    },
                    {
                        title: 'Value',
                        type: 'text',
                        key: 'fab_value',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'BL No',
                        type: 'text',
                        key: 'transp_doc_no1',
                        isVisible: true,
                        isFilter: true,
                        orderable: true
                    },
                    {
                        title: 'BL Date',
                        type: 'text',
                        key: 'transp_doc_date',
                        isVisible: true,
                        orderable: true
                    },
                    // {
                    //     title: "Received Qty",
                    //     type: "custom-html",
                    //     key: "gate_in_id",
                    //     isVisible: true,
                    //     isFilter: false,
                    //     orderable: false,
                    //     render: row => row.mr_cat_id == 1 ? this.data.received_by_gate_in_id[row.gate_in_id] : this.data.acc_received_by_gate_in_id[row.gate_in_id]
                    // },
                    // {
                    //     title: 'Transfered',
                    //     type: 'text',
                    //     key: 'transfered',
                    //     isFilter: false,
                    //     isVisible: true,
                    //     orderable: false
                    // },
                    {
                        title: 'Warehouse',
                        type: 'text',
                        key: 'warehouse',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Action',
                        type: 'action',
                        key: 'action',
                        isVisible: true,
                        componentName: 'roll-action'
                    },
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 30,
                    search: "",
                    orderBy: "",
                    orderDir: "",
                    page: 1
                },
                exports: {
                    csv: window.location.origin + '/store_inventory/initial-inventory-fabric-list/export-csv',
                    excel: window.location.origin + '/store_inventory/initial-inventory-fabric-list/export-excel',
                    pdf: window.location.origin + '/store_inventory/initial-inventory-fabric-list/pdf',
                    print: window.location.origin + '/store_inventory/initial-inventory-fabric-list/print',
                },
                filter: {},
            },
            tableData: [
                {
                    column: 0,
                    input_id_prefix: null,
                },
                {
                    column: 1,
                    input_id_prefix: 'cut-width',
                },
                {
                    column: 2,
                    input_id_prefix: 'inv-width',
                },
                {
                    column: 3,
                    input_id_prefix: 'act-width',
                },
                {
                    column: 4,
                    input_id_prefix: 'sup-roll',
                },
                {
                    column: 5,
                    input_id_prefix: 'inv-yds',
                },
                {
                    column: 6,
                    input_id_prefix: 'inv-mtr',
                },
                {
                    column: 7,
                    input_id_prefix: 'lot-no',
                },
            ],
            uoms: [],
            color_rolls:[],
            data_colors: [],
            filter_supplier_roll_no: [],
            filter_supplier_length_yds: [],
            filter_supplier_length_mtr: [],
            articles:[],
            supplier_roll:'',
            roll_yards:'',
            roll_lot:'',
            active_tab:'package',
            pi_colors:[],
            pi_info:[],
            pishow:false,
            warehouseModalOpen: false,
            dataForWarehouseSetting: null,
            gate_in_warehouse: null,
        };
    },
    // props: ['attributes'],
    created() {
        this.loadAttributes();
        // this.data_colors = this.attributes.colors;
        // this.uoms = this.attributes.uom;
    },
    watch: {
        'options.request.per_page': function () {
            this.getListData()
        },
        'options.request.search': function () {
            this.getListData()
        },
    },
    mounted() {
        this.$nextTick(() => {
            $(document).on("click.bs.dropdown", ".column-hide-show",
                function (e) {
                    e.stopPropagation();
                }
            );
        });
        this.getListData();
    },
    computed:{
        totalYds() {
            let total = 0;
            total = this.pi_info.length > 0 ? this.pi_info.reduce((sum, item) => sum + parseFloat(item.pi_qty_in_yds), 0) : 0

            return total;
        },

        totalMtr() {
            return this.totalYds * 0.9144
        },

        get_roll_item() {
            let filtered_rolls = this.colors[this.color_index].rolls;
            // filtered_rolls = filtered_rolls.map(item => {
            //     item.checked = false;
            //     return item;
            // });
            if(filtered_rolls.length > 0)
            {
                if (this.filter_supplier_roll_no[this.color_index] && this.filter_supplier_roll_no[this.color_index].trim().lenght != 0) {
                    filtered_rolls = filtered_rolls.filter((value) => {
                        return value.sup_roll_no
                            ?.toLowerCase()
                            .includes(
                                this.filter_supplier_roll_no[this.color_index].trim().toLowerCase().trim()
                            );
                    });
                }
                if (this.filter_supplier_length_yds[this.color_index] && this.filter_supplier_length_yds[this.color_index].trim().lenght != 0) {
                    filtered_rolls = filtered_rolls.filter((value) => {
                        return value.inv_yds
                            ?.toLowerCase()
                            .includes(
                                this.filter_supplier_length_yds[this.color_index].trim().toLowerCase().trim()
                            );
                    });
                }
                if (this.filter_supplier_length_mtr[this.color_index] && this.filter_supplier_length_mtr[this.color_index].trim().lenght != 0) {
                    filtered_rolls = filtered_rolls.filter((value) => {
                        return value.inv_mtr
                            ?.toLowerCase()
                            .includes(
                                this.filter_supplier_length_mtr[this.color_index].trim().toLowerCase().trim()
                            );
                    });
                }

            }
            this.calculateTotalYds();
            return filtered_rolls;

        },

        // checkedRollSummaryByColor() {
        //     return this.colors.map(color => {
        //     let checkedCount = 0;
        //     let totalInvYds = 0;

        //     for (const roll of color.rolls || []) {
        //         // This ensures Vue tracks changes to roll.checked and roll.inv_yds
        //         if (roll.checked) {
        //         checkedCount++;
        //         totalInvYds += parseFloat(roll.inv_yds) || 0;
        //         }
        //     }

        //     return {
        //         checkedCount,
        //         totalInvYds,
        //     };
        //     });
        // }

    },
    methods: {
        isChecked(item,color) {
            return color.pi_colors.some(c => c.grp_key === item.grp_key);
        },

        toggleColor(item,color) {
            const index = color.pi_colors.findIndex(c => c.grp_key === item.grp_key);

            if (index > -1) {
            color.pi_colors.splice(index, 1);
            } else {
            color.pi_colors.push(item);
            }
        },
        openWarehouseModal(item) {
            this.warehouseModalOpen = true;
            this.dataForWarehouseSetting = item;
            this.gate_in_warehouse = item.warehouse_id

            // console.log("Trigger warehouse modal: ", item);
        },
        async saveWarehouseOnGateIn() {
            await axios.post(`/store_inventory/set-warehouse-to-gate-in/${this.dataForWarehouseSetting.gi_id}`, { 
                    warehouse_id: this.gate_in_warehouse
                })
                .then(res => {
                    if (res.status == 200) {
                        $.notify(res.data.message, res.data.status);
                    }
                    let idx = this.options.responseData.findIndex(item => item.gi_id == this.dataForWarehouseSetting.gi_id);

                    if (idx != -1) {
                        this.options.responseData[idx].warehouse_id = this.gate_in_warehouse;
                    }

                    this.closeWarehouseModal();
                })
                .catch(err => {
                    if (err.response.status == 400) {
                        $.notify(err.response.data.message, err.response.data.status);
                    }
                    
                    this.closeWarehouseModal();
                });
        },
        closeWarehouseModal() {
            this.warehouseModalOpen = false;
            this.dataForWarehouseSetting = null;
            this.gate_in_warehouse = null;
        },
        setDispoNo(colorIndex) {
            this.dispoBtnLoader = true;
            let selectedColor = this.colors[colorIndex];
            axios.patch(`/store_inventory/set-dispo-no/${selectedColor.id}`, { dispo_no: selectedColor.dispo_no })
                .then(res => {
                    this.dispoBtnLoader = false;

                    if (res.status == 200) {
                        $.notify(res.data.message, 'success');
                    }
                })
                .catch(err => {
                    this.dispoBtnLoader = false;

                    if (err && err.response && err.response.status == 400) {
                        $.notify(err.response.data.message, 'error');
                    }
                })
            this.colors[colorIndex]
        },
        setBin(colorIndex) {
            this.binBtnLoader = true;
            // console.log(colorIndex)
            // console.log(this.colors[colorIndex], this.colors[colorIndex].rolls)
            // console.log(checkedRolls);

            let checkedRolls = this.colors[colorIndex].rolls.filter(item => item.checked).map(item => item.roll_no);

            axios.patch('/store_inventory/save-bin-to-rolls', {
                rolls: checkedRolls,
                fields: this.w_fields,
            }).then(res => {
                this.binBtnLoader = false;

                if (res.status == 200) {
                    // stuffing the new bin no against the rolls and clear out the checked status
                    this.colors[colorIndex].rolls.map(item => {
                        if (checkedRolls.includes(item.roll_no)) {
                            item.checked = false;
                            item.bin_id = this.w_fields.bin_id
                            let binIndex = this.warehouse_n_bin.bins[this.w_fields.warehouse_id].findIndex(item => item.value == this.w_fields.bin_id);
                            item.bin_name = '-';
                            if (binIndex != -1) {
                                item.bin_name = this.warehouse_n_bin.bins[this.w_fields.warehouse_id][binIndex].label;
                            }
                        }

                        return item;
                    })

                    // clear the selected warehouse and bin
                    this.w_fields = {
                        bin_id: null,
                        warehouse_id: null,
                    }

                    // display success message
                    $.notify(res.data.message, 'success')
                }
                // console.log(res.data);
            }).catch(err => {
                this.binBtnLoader = false;

                if (err && err.response && err.response.data && err.response.data.status == 'error') {
                    $.notify(err.response.data.message, 'error')
                }
                // console.log(err, err.response)
            })


        },
        closeModal() {
            this.warehouse_name = null;
            this.bin_name = null;
            this.w_fields.warehouse_id = null;
            this.w_fields.bin_id = null;
            this.warehouse_n_bin = null;
        },
        openFormula() {
            window.open('/assets/images/kg-to-yds-formula.png', '_blank');
        },
        updateGSM(pi) {
            // console.log(pi.id, pi.pi_id)
            axios.post('/store_inventory/update-gsm-on-pi', {
                pi_details_id: pi.id == undefined ? pi.details_id : pi.id,
                gsm: pi.gsm,
            })
            .then(response => {
                $.notify(response.data.message, response.data.status);
                pi.gsm_edit_mode = 0;

                // recalculate pi_qty_in_yds
                pi.pi_qty_in_yds = ((parseFloat(pi.pi_qty) * 1000) / parseFloat(pi.gsm) * (1 / parseFloat(pi.cw * 0.0254)) * 1.196).toFixed(2);
            })
            .catch(error => {
                $.notify(error.response.data.message, error.response.data.status);
                // console.error('Error updating GSM:', error);
            });
        },
        updateCW(pi) {
            axios.post('/store_inventory/update-cw-on-pi', {
                pi_details_id: pi.id == undefined ? pi.details_id : pi.id,
                cw: pi.cw,
            })
            .then(response => {
                $.notify(response.data.message, response.data.status);
                pi.cw_edit_mode = 0;

                // recalculate pi_qty_in_yds
                pi.pi_qty_in_yds = ((parseFloat(pi.pi_qty) * 1000) / parseFloat(pi.gsm) * (1 / parseFloat(pi.cw * 0.0254)) * 1.196).toFixed(2);
            })
            .catch(error => {
                $.notify(error.response.data.message, error.response.data.status);
                // console.error('Error updating GSM:', error);
            });
        },
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/store_inventory/initial-inventory-fabric-attributes`)
            .then((response) => {
                if(response.data.type == 'success'){
                    this.attributes = response.data.values;
                    this.uoms = this.attributes.uom;
                    this.pageLoader = false;
                    //unit in column head drop down
                    const unitColumn = this.options.columns.find(column => column.key === 'unit');
                    if(unitColumn){
                        unitColumn.options = Object.keys(this.attributes.units).map(key => ({ value: key, label: this.attributes.units[key] }));
                        console.log(unitColumn.options);
                    }
                    // this.getListData();
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },
        setOrderable(orderBy, orderDir) {
            this.options.request.orderBy = orderBy;
            this.options.request.orderDir = orderDir;
            this.getListData();
        },
        async getListData(url) {
            this.options.loader = true
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios.get(url ?? this.url + "/store_inventory/initial-inventory-fabric-list", { params: Object.assign(this.options.request, this.options.filter) })
                .then(res => {
                    this.options.responseData = Object.values(res.data.data || {})
                    this.options.links = res.data.links || {}
                    this.options.meta = res.data.meta || {}
                    this.options.loader = false
                })
                .catch(err => {
                    console.log(err)
                })
        },
        setSupplierRoll(color)
        {
            const rolls = this.supplier_roll.split(/\r?\n/).filter(line => line.trim() !== '');
            let color_rolls = [];
            if(rolls.length > 0)
            {
                color.rolls = [];
                for (let index = 0; index < rolls.length; index++) {
                    color_rolls.push({id:'', cutable_width: '', inv_width: '',  sup_roll_no: rolls[index], inv_yds: '',inv_mtr:'', lot_no: '' });
                }
                color.rolls.push(...color_rolls.filter(item => !color.rolls.some(roll => roll.sup_roll_no === item.sup_roll_no)));
                this.supplier_roll = '';
            }
        },
        setSupplierRollQty(color)
        {
            const yards = this.roll_yards.split(/\r?\n/).filter(line => line.trim() !== '');
            if(yards.length > 0 && color.rolls.length > 0)
            {
                for (let index = 0; index < yards.length; index++) {
                    color.rolls[index].inv_yds = yards[index];
                    color.rolls[index].inv_mtr = (parseFloat(yards[index]||0)  * 0.9144).toFixed(2);
                    this.roll_yards = '';
                }

            }
        },
        setSupplierRollLotNo(color)
        {
            const lots = this.roll_lot.split(/\r?\n/).filter(line => line.trim() !== '');
            if(lots.length > 0 && color.rolls.length > 0)
            {
                for (let index = 0; index < lots.length; index++) {
                    color.rolls[index].lot_no = lots[index];
                    this.roll_lot = '';
                }
            }
        },
        async get_supplier_article_list(supplier_id) {
            await axios
                .get(`/commercial/import/local_chalan/supplier-articles/${supplier_id}`)
                .then((response) => {
                    this.articles = response.data;
                });
        },
        color_wise_insertion(item) {
            if (item.warehouse_id == null && item.receiver_unit_id == 2) {
                $.notify("Specify warehouse before proceeding initial inventory!", "error");

                return;
            }
            this.btnLoader = false;
            this.fields = {};
            this.filter_supplier_roll_no = [];
            this.filter_supplier_length_yds = [];
            this.filter_supplier_length_mtr = [];

            this.total_yds= 0;
            this.total_mtr= 0;
            this.loader = true;
            axios
                .get(`${this.url}/store_inventory/initial-inventory-fabric-gate-in-data/${item.gate_in_id}`)
                .then((response) => {
                    this.loader = false;
                    this.fields = response.data;
                    if (response.data.pi_type == 1) {
                        this.fields.pi_type_label = "Sample";
                    }
                    this.active_tab = parseInt(this.fields.packing_status) === 2 ? 'head_cut' : 'package';
                    this.dialog = true;
                    this.get_packing_color_data();
                    this.get_supplier_article_list(item.mr_supplier_id);
                    this.package_rolls(item.gate_in_id);
                });
        },
        get_packing_color_data() {
            this.data_colors = [];
            this.loader = true;
            axios
                .post(`${this.url}/store_inventory/initial-inventory-fabric-color-list`,{
                    id:this.fields.id,
                    color_source: this.fields.color_source
                })
                .then((response) => {
                    this.loader = false;
                    this.data_colors = response.data.colors;
                    this.pi_colors = response.data.pi_clr_order;
                    this.pi_info = response.data.pi_info;
                    this.warehouse_n_bin = response.data.attributes
                    // this.warehouse_n_bin = response.data.attributes
                });
        },
        saveRoll(type) {

            if(this.btnDisable)
            {
                return;
            }
            if(confirm(`Are you sure to ${type === 2 ? 'draft' : 'save'} roll information?`))
            {
                const formData = {type:type,gi_id:this.fields.id,color_source:this.fields.color_source,colors:this.colors,package:this.fields.package,pkg_uom_id:this.fields.pkg_uom_id};
                let flag = false;
                if(formData.colors.length === 0)
                {
                    flag = true;
                    $.notify('Color is required','error');
                }else{
                    let clr_missing = 0;
                    let clr_article_missing = 0;
                    let pi_color = 0;
                    let counter = 0;
                    let roll_no_missing = 0;
                    let inv_qty_missing = 0;
                    formData.colors.forEach(clr => {
                        if(!clr.clr_id)
                        {
                            clr_missing++;
                        }
                        if(!clr.art_id)
                        {
                            clr_article_missing++;
                        }
                        if(clr.pi_colors.length === 0)
                        {
                            pi_color++;
                        }
                        if(clr.rolls.length === 0)
                        {
                            counter++;
                        }
                        clr.rolls.forEach(roll => {
                            if(!roll.sup_roll_no)
                            {
                                roll_no_missing++;
                                $.notify(`${clr.clr_combine_name} supplier roll number is blank please fill up it`,'error');
                            }
                            if(!roll.inv_yds)
                            {
                                inv_qty_missing++;
                                $.notify(`${clr.clr_combine_name} inv yds is blank please fill up it`,'error');
                            }
                        })
                    });
                    if(clr_missing > 0)
                    {
                        flag = true;
                        $.notify('Color name is required','error');
                    }
                    if(clr_article_missing > 0)
                    {
                        flag = true;
                        $.notify('Color article is required','error');
                    }
                    if(pi_color > 0)
                    {
                        flag = true;
                        $.notify('Please select PI Color','error');
                    }
                    if(counter > 0)
                    {
                        flag = true;
                        $.notify('Color rolls is required','error');
                    }
                    if(roll_no_missing > 0)
                    {
                        flag = true;
                        $.notify('Color supplier roll no is required','error');
                    }
                    if(inv_qty_missing > 0)
                    {
                        flag = true;
                        $.notify('Color roll inv yds is required','error');
                    }
                    // if (parseInt(this.w_fields.bin_id) <= 0) {
                    //     flag = true;

                    //     $.notify('You must select warehouse and bin','error');
                    // }
                }
                if (!flag) {
                    this.btnDisable = true;
                    if(type === 2)
                    {
                        this.draftBtnLoader = true;
                    }else{
                        this.btnLoader = true;
                    }
                    formData.warehouse_id = this.w_fields.warehouse_id;
                    formData.bin_id = this.w_fields.bin_id;
                    formData.pi_color_data = this.pi_colors;
                    if (this.fields.pi_type_label == 'Sample') {
                        formData.auto_bin = true;
                    }
                    console.log(formData)
                    axios
                        .post("/store_inventory/initial-inventory-fabric-packing-data-store", formData)
                        .then((response) => {
                            this.btnDisable = false;
                            if(type === 2)
                            {
                                this.draftBtnLoader = false;
                            }else{
                                this.btnLoader = false;
                            }
                            $.notify(response.data.message, response.data.status);
                            if (response.data.status === "success") {
                                if(type === 2)
                                {
                                    this.fields.packing_status = 1;
                                }else{
                                    this.fields.packing_status = 2;
                                }
                                this.package_rolls(this.fields.id);
                            }
                        })
                        .catch((err) => {
                            console.log(err);
                        });
                }
            }

        },
        updateRollData(){
            if(this.btnDisable)
            {
                return;
            }
            this.btnLoader = this.btnDisable = true;
            axios
                .post("/store_inventory/initial-inventory-fabric-head-cut-update", this.colors)
                .then((response) => {
                    this.btnLoader = this.btnDisable = false;
                    $.notify(response.data.message, response.data.status);
                    if (response.data.status === "success") {
                        this.package_rolls(this.fields.id);
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        async package_rolls(id) {
            this.filter_supplier_roll_no = [];
            this.filter_supplier_length_yds = [];
            this.filter_supplier_length_mtr = [];
            this.colors = [];
            this.total_yds= 0;
            this.total_mtr= 0;

            if(this.active_tab === 'head_cut' && parseInt(this.fields.packing_status) !== 2)
            {
                this.colors = [{ id:'',clr_id: '', clr_name: '',clr_addt_name:'',clr_combine_name:'',art_id:'', width: '', total_roll: 0, rolls: []}];
                this.color_index = 0;
                return;
            }
            this.colorLoader = true;
            await axios
                .get(`/store_inventory/initial-inventory-fabric-package-roll-list/${id}`)
                .then((response) => {
                    this.colorLoader = false;
                    if (response.data.length > 0) {
                        this.colors = response.data;
                        this.setAllRollsUnchecked();

                        this.warehouse_name = response.data[0]?.warehouse_name;
                        this.bin_name = response.data[0]?.bin_name;
                        // this.w_fields.warehouse_id = response.data[0]?.warehouse_id;
                        // this.w_fields.bin_id = response.data[0]?.bin_id;
                        if(this.colors.length === 0)
                        {
                            this.colors = [{ id:'',clr_id: '', clr_name: '',clr_addt_name:'',clr_combine_name:'',art_id:'', width: '', total_roll: 0, rolls: [],pi_colors:[],deletable:true}];
                        }
                    }else{
                        this.colors = [{ id:'',clr_id: '', clr_name: '',clr_addt_name:'',clr_combine_name:'',art_id:'', width: '', total_roll: 0, rolls: [],pi_colors:[],deletable:true}];
                    }
                    this.color_index = 0;
                    this.calculateTotalYds();
                });
        },

        setAllRollsUnchecked() {
            for (const color of this.colors) {
                if (Array.isArray(color.rolls)) {
                for (const roll of color.rolls) {
                    roll.checked = false;
                }
                }
            }
        },

        addMoreColor() {
            this.color_index = this.colors.length;
            this.supplier_roll = '';
            this.roll_yards = '';
            this.roll_lot = '';
            this.colors.push({id:'', clr_id: '', clr_name: '',clr_addt_name:'',clr_combine_name:'',art_id:'', width: '', total_roll: 0, rolls: [],pi_colors:[] ,deletable:true});
        },
        removeColor(index) {
            this.colors.splice(index, 1);
            this.color_index = 0;
        },
        setColorName() {
            const color = Object.values(this.data_colors).find(clr => parseInt(clr.clr_id) == parseInt(this.colors[this.color_index].clr_id));
            this.colors[this.color_index].clr_name = color.clr_name;
            this.colors[this.color_index].clr_addt_name = color.clr_addt_name;
            this.colors[this.color_index].clr_combine_name = color.clr_combine_name;
        },
        setWidth() {
            Object.values(this.colors[this.color_index].rolls).forEach((roll) => {
                roll.cutable_width = this.colors[this.color_index].width;
                roll.inv_width = this.colors[this.color_index].width;
                // roll.act_width = this.colors[this.color_index].width;
            });
        },
        addTotalRoll() {
            if (parseInt(this.colors[this.color_index].total_roll) > 0) {
                if (this.colors[this.color_index].rolls.length > 0) {
                    let total_roll = 0;
                    if (parseInt(this.colors[this.color_index].total_roll) > parseInt(this.colors[this.color_index].rolls.length)) {
                        total_roll = parseInt(this.colors[this.color_index].total_roll) - parseInt(this.colors[this.color_index].rolls.length);
                        for (let i = 1; i <= total_roll; i++) {
                            this.colors[this.color_index].rolls.push({id:'', cutable_width: '', inv_width: '',  sup_roll_no: '', inv_yds: '',inv_mtr:'', lot_no: '' });
                        }
                    }

                } else {

                    for (let i = 1; i <= parseInt(this.colors[this.color_index].total_roll); i++) {
                        this.colors[this.color_index].rolls.push({id:'',  cutable_width: '', inv_width: '',  sup_roll_no: '', inv_yds: '',inv_mtr:'', lot_no: '' });
                    }
                }
            } else {
                $.notify('Total Roll Qty Must Be Greater Than 0', 'error');
            }
        },
        removeRoll(index) {
            this.colors[this.color_index].rolls.splice(index, 1);
            this.colors[this.color_index].total_roll = parseInt(this.colors[this.color_index].total_roll) - 1;
            this.calculateTotalYds();
        },
        convertYdsToMtr(roll){
            roll.inv_mtr = roll.inv_yds > 0 ? parseFloat(roll.inv_yds  * 0.9144).toFixed(2) : 0;
            this.calculateTotalYds();
        },
        convertMtrToYds(roll){
            roll.inv_yds = roll.inv_mtr > 0 ? parseFloat(roll.inv_mtr * 1.093613).toFixed(2) : 0;
            this.calculateTotalYds();
        },
        calculateTotalYds() {
            let total_yds = 0;
            let total_mtr = 0;
            Object.values(this.colors[this.color_index].rolls).forEach((roll) => {
                // roll.inv_mtr = !roll.inv_mtr || roll.inv_mtr < 0 ? (roll.inv_yds > 0 ? parseFloat(roll.inv_yds  * 0.9144).toFixed(2) : 0) : 0;
                total_yds += roll.inv_yds ? parseFloat(roll.inv_yds) : 0;
                total_mtr += roll.inv_mtr ? parseFloat(roll.inv_mtr) : 0;
            });
            this.total_yds = parseFloat(total_yds).toFixed(2);
            this.total_mtr = parseFloat(total_mtr).toFixed(2);

        },
        focusPrevious(event, roll, column) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);

            if (index < inputs.length) {

                const current_input = event.target.name
                const current_input_prefix = current_input.split('_')[0]
                const current_input_sl = current_input.split('_')[1]
                const new_input_sl = (parseInt(current_input_sl) - 1)
                const new_input = current_input_prefix + '_' + new_input_sl
                let focusInput = document.getElementsByName(new_input)[0];
                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more row are exist !', 'error');
                }
            }
        },
        focusNext(event, roll, column) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);

            if (index < inputs.length) {
                const current_input = event.target.name
                const current_input_prefix = current_input.split('_')[0]
                const current_input_sl = current_input.split('_')[1]
                const new_input_sl = (parseInt(current_input_sl) + 1)
                const new_input = current_input_prefix + '_' + new_input_sl
                let focusInput = document.getElementsByName(new_input)[0];

                console.log(`inputs_length=${inputs.length}\nindex=${index}\ncurrent_input=${current_input}\ncurrent_input_prefix=${current_input_prefix}\ncurrent_input_sl=${current_input_sl}\nnew_input_sl=${new_input_sl}\nnew_input=${new_input}`);
                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more roll are exist !', 'error');
                }

            }
        },
        focusRight(event, roll, column) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));

            const index = inputs.indexOf(event.target);

            if (index < inputs.length) {
                const current_input = event.target.id
                const current_input_prefix = current_input.split('_')[0];
                let new_input = ''
                this.tableData.forEach((val) => {
                    if (val.column == column + 1) {
                        new_input = val.input_id_prefix;
                    }
                });

                const current_input_sl = current_input.split('_')[1]
                new_input += '_' + current_input_sl;
                let focusInput = document.getElementById(new_input);
                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more column are exist !', 'error');
                }
            }
        },
        focusLeft(event, roll, column) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);


            if (index < inputs.length) {

                const current_input = event.target.id

                const current_input_prefix = current_input.split('_')[0];

                let new_input = ''
                this.tableData.forEach((val) => {
                    if (val.column == column - 1) {
                        new_input = val.input_id_prefix;
                    }
                });

                const current_input_sl = current_input.split('_')[1]
                new_input += '_' + current_input_sl;
                let focusInput = document.getElementById(new_input);
                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more column are exist !', 'error');
                }
            }
        },
        async rollBackToDraft(){
            let concent = confirm("Are you sure you want to back to draft mode?");
                if (concent) {
                    $('.app-loader').show();
                    let data = {
                        id: this.fields.id,
                        rolls:this.colors.flatMap(color => color.rolls).map(roll => roll.id)
                    };
                    await axios.post('/store_inventory/back-to-the-draft-mode', data)
                    .then(response => {
                        $('.app-loader').hide();
                        $.notify(response.data.message, response.data.type);
                        if(response.data.type == 'success'){
                            let d = {
                                gate_in_id: this.fields.id,
                                mr_supplier_id: this.fields.mr_supplier_id,
                            }
                            this.color_wise_insertion(d);
                        }
                    })
                    .finally(error => {
                        $('.app-loader').hide();
                    })
                }
        },
        grn_modal(gate_in_id,challan_no)
        {
            if(this.grn_btn_disable) return;
            if (confirm(`Are you sure for Challan No. ${challan_no} GRN?`)) {
                this.grn_btn_disable = this.grn_btn_loader = true;
                this.grn_id = gate_in_id;
                axios
                .get(`/store_inventory/fabric-grn/${gate_in_id}`)
                .then((response) => {
                    this.grn_btn_disable = this.grn_btn_loader = false;
                    $.notify(response.data.message,response.data.status);
                    if (response.data.status == "success") {
                        this.grn_id = null;
                        this.getListData();
                    }
                });
            }
        },
    },
};
</script>
<style scoped>
.v-tag-custom-style .vue-tags-input .ti-input {
    width: 102% !important;
    border-radius: 6px !important;
    height: auto !important;
}

.vs__search,
.vs__search:focus {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background: none;
    border: 1px solid transparent;
    border-left: none;
    box-shadow: none;
    color: var(--vs-search-input-color);
    flex-grow: 1;
    font-size: var(--vs-font-size);
    line-height: var(--vs-line-height);
    margin: 4px 0 0;
    max-width: 100%;
    outline: none;
    padding: 0 7px;
    width: 0;
    z-index: 1;
    height: 20px;
}
.add-more-icon {
    position: absolute;
    top: 35%;
    left: 3px;
    font-size: 20px;
}

.sticky-top1 {
    position: -webkit-sticky;
    position: sticky;
    top: 55px;
    z-index: 4;
    background: white;
}

.sticky-top2 {
    position: -webkit-sticky;
    position: sticky;
    top: 119px;
    z-index: 3;
    background: white;
}

.sticky-top3 {
    position: -webkit-sticky;
    position: sticky;
    top: 192px;
    z-index: 1;
    background: white;
}

.sticky-top4 {
    position: sticky;
    bottom: 0;
    left: 0;
    background: white;
    width: 100%;
    z-index: 2;
}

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
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
}
.vam{
    vertical-align: middle !important;
}
.table-danger{background: #ffcfce !important;}
.delete-btn{
    height: 25px;
    width: 25px;
    box-sizing: border-box;
    padding: 3px !important;
}
table tbody td{
    height: 28px !important;
}
table tbody td .form-control{
    height: 25px !important;
    line-height: 35px !important;
    font-size: 12px;
    color: #000;
    border-radius: 0;
    margin: 0;
}
.styled-textarea {
    width: 100%;
    padding: 8px;
    border: 1px solid #ced4da; /* Match input field border */
    border-radius: 4px;
    font-size: 16px;
    line-height: 1.5;
    background-color: #fff; /* Same background as input */
    resize: none; /* Prevents resizing */
    outline: none;
    box-shadow: none;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    overflow-y: hidden;
}

.styled-textarea:focus {
    border-color: #80bdff;
    outline: none;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25); /* Match input focus style */
}
.w-20{
    width: 20px;
    height: 20px;
}
</style>
