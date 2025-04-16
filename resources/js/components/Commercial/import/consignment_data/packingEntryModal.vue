<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="col-md-5 d-flex p-0">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to Consignment List">
                            <i class="las la-chevron-right"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ data.inv_no
                        }}</h5>
                    </div>
                    <div class="col-md-7 d-flex p-0" style="justify-content: end;">
                        <div class="form-group has-required has-float-label mb-0 mr-3" v-if="parseInt(data.packing_status) !== 2">
                            <input type="radio" id="po_color" v-model="color_source" value="1" @change="get_packing_data"> PO Color
                            <input type="radio" id="all_color" v-model="color_source" value="2" @change="get_packing_data"> All Color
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
                        <button type="button" class="btb btn-sm btn-success mr-2" v-if="parseInt(data.packing_status) !== 2" :disabled="btnDisable" @click="saveRoll(2)">
                            <i v-if="draftBtnLoader" class="fa fa-spinner fa-spin"></i> <i v-else
                                class="fa fa-folder" aria-hidden="true"></i> Draft
                        </button>
                        <button type="button" class="btb btn-sm btn-primary" v-if="parseInt(data.packing_status) !== 2" :disabled="btnDisable" @click="saveRoll(1)">
                            <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-floppy-o" aria-hidden="true"></i>
                            Save
                        </button>
                        <button type="button" class="btb btn-sm btn-primary" v-if="parseInt(data.packing_status) === 2" @click="updatePackingStatus()">
                            <i class="fa fa-undo" aria-hidden="true"></i>
                            Back To Draft
                        </button>

                    </div>
                </div>
                <div class="modal-body">
                    <div class="modal-content-result content-result" id="body_result_section">
                        <form>
                            <div class="panel p-0">
                                <div class="panel-body p-0">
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
                                    <div class="container-fluid" v-else>

                                        <div class="row">
                                            <div class="col-md-12 pb-0">
                                                <div  class="panel border-1 p-1 m-0 mb-1">
                                                    <div class="panel-heading p-1"><b>
                                                        <i @click="pishow = !pishow" :class="pishow ? 'fa fa-minus-square text-danger' : 'fa fa-plus-square text-success'"  style="font-size: 18px; margin-right: 20px; background: rgb(236, 236, 236);"></i>
                                                        PI Info</b></div>
                                                    <div class="panel-body p-2" v-if="pishow" style="position: relative;">
                                                        <table class="table table-sm table-bordered" style="width:auto;">
                                                            <thead>
                                                                <tr class="text-center">
                                                                    <th>PI NO</th>
                                                                    <th>Style</th>
                                                                    <th>Order</th>
                                                                    <th>Color</th>
                                                                    <th>Gmt Qty</th>
                                                                    <th>Cons.</th>
                                                                    <th>PI Qty (<span style="color: red;">{{ pi_info[0].uom_name }}</span>)</th>
                                                                    <th>Challan Qty (<span style="color: red;">{{ pi_info[0].uom_name }}</span>)</th>
                                                                    <th v-if="pi_info[0].uom_name != 'Yds'"><span style="color: green;">PI Quantity In Yds</span></th>
                                                                    <th v-if="pi_info[0].uom_name == 'Kg'"><span style="color: green;">C/W</span></th>
                                                                    <th v-if="pi_info[0].uom_name == 'Kg'"><span style="color: green;">GSM</span></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <template v-if="pi_info.length > 0">
                                                                    <tr v-for="(pi,i) in pi_info" :key="i" class="text-center">
                                                                        <td>{{ pi.pi_no }}</td>
                                                                        <td>{{ pi.stl_no }}</td>
                                                                        <td>{{ pi.order_code }}</td>
                                                                        <td>{{ pi.clr_combine_name }}</td>
                                                                        <td>{{ pi.garment_qty }}</td>
                                                                        <td>{{ pi.consumption }}</td>
                                                                        <td>{{ pi.pi_qty }}</td>
                                                                        <td>{{ pi.qty }}</td>
                                                                        <td class="text-right" v-if="pi_info[0].uom_name != 'Yds'"><span style="color: green; font-weight: 700;">{{ pi.pi_qty_in_yds }}</span></td>
                                                                        <template v-if="pi.uom_name == 'Kg'">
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
                                                                    <tr v-if="pi_info[0].uom_name != 'Yds'">
                                                                        <td colspan="8">&nbsp;</td>
                                                                        <td class="text-right" style="color: green; font-weight: 700;">{{ totalYds }}</td>
                                                                    </tr>
                                                                </template>
                                                            </tbody>
                                                        </table>
                                                        <img
                                                            v-if="pi_info[0].uom_name != 'Yds'"
                                                            @click="openFormula()"
                                                            style="cursor: pointer; width: 350px; position: absolute; top: 0; right: 0;"
                                                            src="/assets/images/kg-to-yds-formula.png"
                                                            alt="Kg to yds formula"
                                                            />
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-md-11 px-0 pb-0 sticky-top1">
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
                                                        <button v-if="k !== 0 && k === (colors.length - 1)" type="button"
                                                            class="btn btn-danger btn-sm" @click="removeColor(k)"
                                                            :title="`Remove Color: ${k}`"
                                                            style="position: absolute;top: -10px; right: -10px;border-radius: 50%;padding: 0px;width: 25px;height: 25px;"><i
                                                                class="fa fa-close"></i></button>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="col-md-1 text-right sticky-top1 px-0 pb-0">
                                                <button v-if="parseInt(data.packing_status) != 2" type="button" class="btn btn-success btn-sm mt-3"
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
                                                                    <div class="col-md-3 col-sm-4 px-1 py-0 pb-3">
                                                                        <div
                                                                            class="form-group has-required has-float-label">
                                                                            <v-select v-model="color.clr_id"
                                                                                @input="setColorName" :id="`clr_id_${k}`"
                                                                                :options="data_colors" label="clr_combine_name"
                                                                                :reduce="color => color.clr_id"
                                                                                placeholder="Select Color" :disabled="parseInt(data.packing_status) != 2 ? false : true">

                                                                            </v-select>
                                                                            <label :for="`clr_id_${k}`">Color</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3 col-sm-4 px-1 py-0 pb-3">
                                                                        <div
                                                                            class="form-group has-required has-float-label">
                                                                            <v-select v-model="color.article_id"
                                                                                :id="`article_id_${k}`"
                                                                                :options="articles" label="art_name"
                                                                                :reduce="art => art.id"
                                                                                placeholder="Select Please" :disabled="parseInt(data.packing_status) != 2 ? false : true">

                                                                            </v-select>
                                                                            <label :for="`article_id_${k}`">Article</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3 col-sm-4 px-1 py-0 pb-3">
                                                                        <div
                                                                            class="form-group has-required has-float-label">
                                                                            <input v-model="color.total_roll"
                                                                                :disabled="color.clr_id && parseInt(data.packing_status) != 2 ? false : true"
                                                                                @input="addTotalRoll" :id="`clr_id_${k}`"
                                                                                class="form-control"
                                                                                placeholder="Enter Total Roll">
                                                                            <label :for="`clr_id_${k}`">Total Roll</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3 col-sm-4 px-1 py-0 pb-3">
                                                                        <div
                                                                            class="form-group has-required has-float-label">
                                                                            <input v-model="color.width" @input="setWidth"
                                                                                :id="`clr_id_${k}`" class="form-control" :disabled="parseInt(data.packing_status) != 2 ? false : true"
                                                                                placeholder="Enter Width">
                                                                            <label :for="`width_${k}`">Width</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <table class="table table-bordered table-sm" style="width:auto;margin: 0 auto;">
                                                                            <thead>
                                                                                <tr class="font-weight-bold text-center">
                                                                                    <th colspan="5">Color</th>
                                                                                    <th colspan="7">Order</th>
                                                                                </tr>
                                                                                <tr class="font-weight-bold text-center">
                                                                                    <td>Check</td>
                                                                                    <td>Import Qty</td>
                                                                                    <td>Prev. Rcvd. Qty</td>
                                                                                    <td>Remaining Qty</td>
                                                                                    <td>Color</td>
                                                                                    <td>PI No</td>
                                                                                    <td>Style</td>
                                                                                    <td>Order</td>
                                                                                    <td>PI Qty</td>
                                                                                    <td>Import Qty</td>
                                                                                    <td>Prev. Rcvd. Qty</td>
                                                                                    <td>Remaining Qty</td>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <template v-if="pi_colors.length > 0">
                                                                                    <template v-for="(pi_clr,i) in pi_colors">
                                                                                        <tr v-for="(order,j) in Object.values(pi_clr.orders)" :key="i+'_'+j">
                                                                                            <td v-if="j === 0" :rowspan="Object.values(pi_clr.orders).length">
                                                                                                <input type="checkbox" :id="`bci_id_${pi_clr.clr_id}`"
                                                                                                    :name="`inv_id_${pi_clr.clr_id}`" v-model="color.pi_colors" class="mx-3"
                                                                                                :value="pi_clr" />
                                                                                                </td>
                                                                                                <td style="vertical-align: top;" v-if="j === 0" :rowspan="Object.values(pi_clr.orders).length">{{ pi_clr.import_qty }}</td>
                                                                                                <td style="vertical-align: top;" v-if="j === 0" :rowspan="Object.values(pi_clr.orders).length">{{ pi_clr.received_qty }}</td>
                                                                                                <td style="vertical-align: top;" v-if="j === 0" :rowspan="Object.values(pi_clr.orders).length">{{ pi_clr.remaining_qty }}</td>
                                                                                                <td style="vertical-align: top;" v-if="j === 0" :rowspan="Object.values(pi_clr.orders).length">{{ pi_clr.clr_name }}</td>
                                                                                                <td style="vertical-align: top;" class="text-center">{{ order.pi_no }}</td>
                                                                                                <td style="vertical-align: top;" class="text-center">{{ order.stl_no }}</td>
                                                                                                <td style="vertical-align: top;" class="text-center">{{ order.order_code }}</td>
                                                                                                <td style="vertical-align: top;" class="text-center">{{ order.pi_qty }}</td>
                                                                                                <td style="vertical-align: top;" class="text-center">{{ order.import_qty }}</td>
                                                                                                <td style="vertical-align: top;" class="text-center">{{ order.received_qty }}</td>
                                                                                                <td style="vertical-align: top;" class="text-center">{{ order.remaining_qty }}</td>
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
                                                                                    <textarea v-model="supplier_roll" rows="1" style="height: 30px;" :disabled="parseInt(data.packing_status) !== 2 ? false : true" @keydown.enter="setSupplierRoll(color)" name="filter"
                                                                                                                id="setSupplierRoll" class="form-control bg-white styled-textarea" placeholder="Paste Excel Roll Column Data" autocomplete="off" ></textarea>

                                                                                </th>
                                                                                <th colspan="2" class="text-center vam">
                                                                                    <textarea v-model="roll_yards" rows="1" style="height: 30px;" :disabled="parseInt(data.packing_status) !== 2 ? false : true" @keydown.enter="setSupplierRollQty(color)" name="filter"
                                                                                    id="setSupplierRoll" class="form-control bg-white styled-textarea" placeholder="Paste Excel Yards Column Data" autocomplete="off" ></textarea>
                                                                                </th>
                                                                                <th class="text-center vam">
                                                                                    <textarea v-model="roll_lot" rows="1" style="height: 30px;" :disabled="parseInt(data.packing_status) !== 2 ? false : true" @keydown.enter="setSupplierRollLotNo(color)" name="filter"
                                                                                    id="setSupplierRoll" class="form-control bg-white styled-textarea" placeholder="Paste Excel Lot Column Data" autocomplete="off" ></textarea>
                                                                                </th>
                                                                                <th v-if="parseInt(data.packing_status) !== 2" class="text-center vam"><button type="button" class="btn btn-outline-warning btn-sm" @click="supplier_roll = '';roll_yards = '';roll_lot='';"><i class="fa fa-undo"></i></button></th>

                                                                            </tr>
                                                                            <tr style="position: sticky;top: 232px;background: white;z-index: 1;">
                                                                                <th scope="col"
                                                                                    class="text-center vam"
                                                                                    style="width:20px;">
                                                                                    Sl&nbsp;NO
                                                                                </th>
                                                                                <th scope="col"
                                                                                    class="text-center vam">
                                                                                    Cutable Witdh
                                                                                </th>

                                                                                <th scope="col"
                                                                                    class="text-center vam">
                                                                                    Supplier Width
                                                                                </th>
                                                                                <th scope="col"
                                                                                    class="text-center vam">
                                                                                    <input v-model="filter_supplier_roll_no[k]" type="text" name="filter"
                                                                                                                id="filter_supplier_roll_no" class="form-control bg-white" placeholder="Search Roll No" autocomplete="off" />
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
                                                                                <!-- <th scope="col"
                                                                                    class="text-center vam">
                                                                                    Barcode
                                                                                </th> -->
                                                                                <th scope="col" v-if="parseInt(data.packing_status) !== 2"
                                                                                    class="text-center vam">
                                                                                    <i class="ace-icon fa fa-trash"> </i>
                                                                                </th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr v-for="(roll, i) in get_roll_item"
                                                                                :key="color.clr_name + '_' + i">
                                                                                <td class="text-center">
                                                                                    {{ i + 1 }}
                                                                                </td>
                                                                                <!-- <td class="text-center">
                                                                                    {{ roll.roll_no ?? '' }}
                                                                                </td> -->
                                                                                <td
                                                                                    :class="roll.cutable_width ? 'table-warning' : 'table-danger'">
                                                                                    <input type="text" :disabled="parseInt(data.packing_status) != 2 ? false : true"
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
                                                                                    :class="roll.inv_width ? 'table-warning' : 'table-danger'">
                                                                                    <input type="text" :disabled="parseInt(data.packing_status) != 2 ? false : true"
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
                                                                                    :class="roll.sup_roll_no ? 'table-warning' : 'table-danger'">
                                                                                    <input type="text" :disabled="parseInt(data.packing_status) != 2 ? false : true"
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
                                                                                    :class="roll.inv_yds ? 'table-warning' : 'table-danger'">
                                                                                    <input type="text" :disabled="parseInt(data.packing_status) != 2 ? false : true"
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
                                                                                    :class="roll.inv_mtr ? 'table-warning' : 'table-danger'">
                                                                                    <input type="text" :disabled="parseInt(data.packing_status) != 2 ? false : true"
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
                                                                                    :class="roll.lot_no ? 'table-warning' : 'table-danger'">
                                                                                    <input type="text" :disabled="parseInt(data.packing_status) != 2 ? false : true"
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
                                                                                <td style="text-align: center;" v-if="parseInt(data.packing_status) != 2">
                                                                                    <a type="button"
                                                                                        class="btn btn-xs btn-outline-danger"
                                                                                        @click="removeRoll(i)">
                                                                                        <i class="ace-icon fa fa-trash">
                                                                                        </i>
                                                                                    </a>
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
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>



    </div>
</template>

<script>
export default {
    name: "packing_entry",
    data() {
        return {
            data: null,
            loader:false,
            package_color: false,
            btnLoader: false,
            draftBtnLoader: false,
            nextBtnLoader: false,
            saveRollModal: false,
            savePkgModal: false,
            packageTabDisabled: false,
            btnDisable:false,
            package_data: [],
            data_colors: [],
            fields: {},
            color_index: 0,
            colors: [{ id:'',clr_id: '', clr_name: '',clr_addt_name:'',clr_combine_name:'',article_id:'', width: '', total_roll: 0, rolls: [],pi_colors:[]}],
            total_yds: 0,
            total_mtr:0,
            filter_supplier_roll_no: [],
            filter_supplier_length_yds: [],
            filter_supplier_length_mtr: [],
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
                    input_id_prefix: 'sup-roll',
                },
                {
                    column: 4,
                    input_id_prefix: 'inv-yds',
                },
                {
                    column: 5,
                    input_id_prefix: 'inv-mtr',
                },
                {
                    column: 6,
                    input_id_prefix: 'lot-no',
                },
            ],
            articles:[],
            supplier_roll:'',
            roll_yards:'',
            roll_lot:'',
            color_source:1,
            pi_colors:[],
            pi_info:[],
            pishow:false,
            checkAll:false,
        };
    },

    props: ["row_data"],

    mounted() {
    },
    created() {
        this.data = this.row_data;
        this.color_source = this.row_data.color_source ? parseInt(this.row_data.color_source) : 1;
        this.get_packing_data();
        if(parseInt(this.data.gi_type) == 1)
        {
            this.package_color = true;
            this.packageTabDisabled = true;
        }


    },
    computed: {
        totalYds() {
            let total = 0;
            total = this.pi_info.length > 0 ? this.pi_info.reduce((sum, item) => sum + parseFloat(item.pi_qty_in_yds), 0) : 0
            return total;
        },

        totalMtr() {
            return (this.totalYds * 0.9144).toFixed
        },
        colorsList() {
            let item_colors = this.fields.item_color_article_data;
            let select_colors = [];
            Object.values(this.colors).forEach((color) => {
                Object.values(color.colors).forEach((roll_color) => {
                    if (roll_color.itcp) {
                        select_colors.push(roll_color.itcp);
                    }
                });
            });

            return Object.values(item_colors).length > 0 ? item_colors.filter(item => !select_colors.includes(item.itcp)) : [];
        },
        get_roll_item() {
            let filtered_rolls = this.colors[this.color_index].rolls;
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
    },
    methods: {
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
        async get_packing_data() {
            this.loader = true;
            await axios
                .get(
                    "/commercial/import/local_chalan/packing/create",
                    {
                        params: {
                            import_id: this.data.id,
                            color_source:this.color_source
                        },
                    }
                )
                .then((response) => {
                    if (response.data.type === "success") {
                        this.fields = response.data;
                        this.data_colors = Object.values(response.data.colors);
                        this.data = response.data.import_master;
                        this.pi_colors = response.data.pi_clr_order;
                        this.pi_info = response.data.pi_info;
                        this.get_supplier_article_list(this.row_data.mr_supplier_id);
                        this.package_roll_list();
                    } else {
                        this.fields = {};
                    }
                });
        },
        async package_roll_list() {
            this.colors = [];
            await axios
                .get(
                    "/commercial/import/local_chalan/package_roll_list",
                    {
                        params: {
                            import_id: this.data.id,
                        },
                    }
                )
                .then((response) => {
                    this.loader = false;
                    if (response.data.length > 0) {

                        this.colors = response.data;
                    }else{
                        this.colors = [{ id:'',clr_id: '', clr_name: '',clr_addt_name:'',clr_combine_name:'',article_id:'', width: '', total_roll: 0, rolls: [],pi_colors:[]}];
                    }
                    this.color_index = 0;
                    this.package_color = parseInt(this.data.packing_status) === 2 ? true : false;
                    this.calculateTotalYds();

                });
        },

        addMoreColor() {
            this.color_index = this.colors.length;
            this.colors.push({ id:'',clr_id: '', clr_name: '',clr_addt_name:'',clr_combine_name:'',article_id:'', width: '', total_roll: 0, rolls: [],pi_colors:[]});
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
                            this.colors[this.color_index].rolls.push({id:'', cutable_width: '', inv_width: '',  sup_roll_no: '', inv_yds: '',inv_mtr:'', lot_no: ''});
                        }
                    }

                } else {

                    for (let i = 1; i <= parseInt(this.colors[this.color_index].total_roll); i++) {
                        this.colors[this.color_index].rolls.push({id:'', cutable_width: '', inv_width: '',  sup_roll_no: '', inv_yds: '',inv_mtr:'', lot_no: ''});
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
        saveRoll(type) {
            if(this.btnDisable)
            {
                return;
            }
            if(confirm(`Are you sure to ${type === 2 ? 'save' : 'draft'} roll information?`))
            {
                let flag = false;
                let clr_counter = 0;
                let art_counter = 0;
                let pi_color = 0;
                let sup_roll_counter = 0;
                let sup_roll_qty = 0;
                this.colors.forEach(color => {
                    if(!color.clr_id)
                    {
                        clr_counter++;
                    }
                    if(!color.article_id)
                    {
                        art_counter++;
                        $.notify('Please select article','error');
                    }
                    if(color.pi_colors.length === 0)
                    {
                        pi_color++;
                    }
                    if(color.rolls.filter(roll => !roll.sup_roll_no).length > 0)
                    {
                        sup_roll_counter++;
                    }
                    if(color.rolls.filter(roll => !roll.inv_yds).length > 0)
                    {
                        sup_roll_qty++;
                    }
                });
                if(clr_counter > 0)
                {
                    flag = true;
                    $.notify('Please select color','error');
                }
                if(art_counter > 0)
                {
                    flag = true;
                    $.notify('Please select article','error');
                }
                if(pi_color > 0)
                {
                    flag = true;
                    $.notify('Please select PI Color','error');
                }
                if(sup_roll_counter > 0)
                {
                    flag = true;
                    $.notify('Please provide roll supplier no','error');
                }
                if(sup_roll_qty > 0)
                {
                    flag = true;
                    $.notify('Please provide roll inv yds','error');
                }
                if(!flag)
                {
                    let formData = {
                        import_master_id:this.data.id,type:type,colors:this.colors,color_source:this.color_source
                    };
                    this.btnDisable = true;
                    if (type === 2) {
                        this.draftBtnLoader = true;
                    }else{
                        this.btnLoader = true;
                    }
                    axios
                        .post("/commercial/import/local_chalan/package_roll_store", formData)
                        .then((response) => {
                            this.btnDisable = false;
                            if (type === 2) {
                                this.draftBtnLoader = false;
                            }else{
                                this.btnLoader = false;
                            }
                            $.notify(response.data.message, response.data.status);
                            if (response.data.status === "success") {
                                this.package_roll_list();
                                this.package_color = parseInt(type) === 2 ? true : false;
                                this.packageTabDisabled = parseInt(type) === 2 ? true : false;
                                if(type === 1)
                                {
                                    this.data.packing_status = 2;
                                }
                            }
                        })
                        .catch((err) => {
                            console.log(err);
                        });
                }
            }



        },

        updatePackingStatus()
        {
            axios.get("/commercial/import/local_chalan/packing-back-to-draft/"+this.data.id)
                .then((response) => {
                    $.notify(response.data.message,response.data.status);
                    if(response.data.status === 'success')
                    {
                        this.data.packing_status = 1;
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        }


    },
};
</script>

<style scoped>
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

</style>
