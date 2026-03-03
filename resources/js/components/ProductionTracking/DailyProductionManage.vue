<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="accordion-title">
                        <div class="row">
                            <div class="col-2 pb-0 pr-0">
                                <span class="header-title"> Daily Production </span>
                            </div>
                            <div class="col-8"></div>
                            <div class="col-2 pb-0 pr-0">
                                <button type="button" class="btn btn-sm btn-outline-danger" v-if="errorBag.length > 0" @click="displayErrorBag = true">Error Bag</button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-2 pb-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select v-model="fields.unit_id" label="hr_unit_short_name"
                                        :reduce="hr_unit_short_name => hr_unit_short_name.hr_unit_id"
                                        :filterable="false" :options="attributes.units" @input="onSearch" id="unit"
                                        placeholder="Type to search unit ...">
                                    </v-select>
                                    <label for="unit"> Unit</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0 pr-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select v-model="fields.opr_id" label="label"
                                        :reduce="item => item.value" :filterable="false"
                                        :options="allowedoperations" @input="onSearch" id="operation-type"
                                        placeholder="Type to search operation ...">
                                    </v-select>
                                    <label for="operation-type"> Operation Type</label>
                                </div>
                            </div>
                            <div class="col-3 pb-0 pr-0">
                                <div class="form-group my-auto pt-2">
                                    <!-- <label>Status : </label> -->
                                    <div class="ml-3 d-flex">
                                        <div class="form-check form-check-inline">
                                            <input v-model="fields.status" @input="onSearch" class="form-check-input"
                                                type="radio" id="In" :value="'In'" :disabled="in_disable">
                                            <label class="form-check-label" for="In">
                                                <strong v-if="fields.opr_id === '1'">Cutting </strong>
                                                <strong v-else-if="fields.opr_id === '2'">Sewing </strong>
                                                <strong v-else-if="fields.opr_id === '3'">Finishing </strong>

                                                <!-- <strong v-else-if="fields.opr_id === '9'">Wash </strong> -->
                                                <template v-if="fields.opr_id == '9'">
                                                    <strong>Send</strong>
                                                </template>
                                                <template v-else>
                                                    <strong>In</strong>
                                                </template>
                                            </label>
                                        </div>
                                        <div v-if="attributes.save_flag == 1" class="form-check form-check-inline">
                                            <input v-model="fields.status" @input="onSearch" class="form-check-input"
                                                type="radio" id="Out" :value="'Out'">
                                            <label class="form-check-label" for="Out">
                                                <strong v-if="fields.opr_id === '1'">Cutting </strong>
                                                <strong v-else-if="fields.opr_id === '2'">Sewing </strong>
                                                <strong v-else-if="fields.opr_id === '3'">Finishing </strong>
                                                <!-- <strong v-else-if="fields.opr_id === '9'">Wash </strong> -->
                                                <template v-if="fields.opr_id == '9'">
                                                    <strong>Receive</strong>
                                                </template>
                                                <template v-else>
                                                    <strong>Production</strong>
                                                </template>
                                            </label>
                                        </div>
                                        <div v-if="fields.opr_id == '3' || fields.opr_id == '2'" class="form-check form-check-inline">
                                            <input v-model="fields.status" @input="onSearch" class="form-check-input"
                                                type="radio" id="outside_Out" :value="'outside_Out'">
                                            <label class="form-check-label" for="outside_Out">
                                                <strong>Outside</strong>
                                            </label>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="col-2 pb-0 pr-0">
                                <div class="form-group has-float-label" v-if="fields.opr_id == '2' || fields.opr_id == '3'">
                                    <v-select
                                        v-model="fields.floors" multiple
                                        :options="floors"
                                        label="label"
                                        :reduce="(item) => item.value"
                                        placeholder="Choose Floor"
                                    ></v-select>
                                </div>
                            </div>

                            <div class="col-2 pb-0 pr-0">
                                <div class="form-group has-float-label has-required">
                                    <input type="date" @input="onSearchDate" v-model="fields.production_date"
                                        class="form-control" id="incentive-date" required>
                                    <label for="incentive-date">Date</label>
                                </div>
                            </div>
                            <div class="col-1 pb-0 pl-0">
                                <div class="form-group text-center pull-right">
                                    <button type="button" class="btn btn-success" @click="dailyProductionLoad()"><i
                                            class="fa fa-search"></i> </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="accordion-details">
                <form>
                    <div class="panel">
                        <div class="panel-body">
                            <div v-if="fields.opr_id === null || fields.unit_id === null">
                                <h4 v-if="fields.unit_id === null" class="text-center text-red">Please Select Unit</h4>
                                <h4 v-else-if="fields.opr_id === null" class="text-center text-red">Please Select Operation Type
                                </h4>
                            </div>
                            <div v-else>
                                <div v-if="loading" class="animationLoading">
                                    <div id="container-loader">
                                        <div id="one"></div>
                                        <div id="two"></div>
                                        <div id="three"></div>
                                    </div>
                                    <div id="four"></div>
                                    <div id="five"></div>
                                    <div id="six"></div>
                                    <div id="seven"></div>
                                </div>
                                <div v-else class="">

                                    <div class="cost_making">
                                        <template v-if="fields.status === 'outside_Out'">
                                            <table
                                                class="table table-bordered table-hover table-fixed table-head table-sm item-table-head table-quick">
                                                <thead>
                                                    <tr>
                                                        <th class="bg-primary text-white" style="text-align: center;"></th>
                                                        <th class="bg-primary text-white" style="text-align: center;">Sl</th>
                                                        <th class="bg-primary text-white" style="text-align: center;">Style</th>
                                                        <th class="bg-primary text-white" style="text-align: center;">Order No</th>
                                                        <th class="bg-primary text-white" style="text-align: center;">PO No</th>
                                                        <th class="bg-primary text-white" style="text-align: center;">Clr Code</th>
                                                        <th class="bg-primary text-white" style="text-align: center;">Clr Qty</th>
                                                        <th colspan="2" class="bg-primary text-white" style="text-align: center;">Out Qty</th>
                                                        <!-- <th class="bg-primary text-white" style="text-align: center;">Status</th> -->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr class="sticky-head2">
                                                        <td colspan="4"><b>OUTSIDE LINE</b></td>
                                                        <td colspan="3" class="text-right"><b>TOTAL</b></td>
                                                        <td colspan="2" class="text-center"><b>{{ outside_production.reduce((total,po) => parseInt(total) + parseInt(po.out_qty||0),0) }}</b></td>
                                                        <!-- <td></td> -->
                                                    </tr>
                                                    <tr v-for="(production,i) in outside_production" :key="i">
                                                        <td class="text-center">
                                                            <div class="custom-control custom-checkbox custom-control-inline move-checkbox" style="margin-left: 10px;">
                                                                <input type="checkbox" class="custom-control-input" :id="`po_no_${production.po_id}`" v-model="removedDp"
                                                                :value="production.dp_id" />
                                                                <label class="custom-control-label" :for="`po_no_${production.po_id}`"></label>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">{{ ++i }}</td>
                                                        <td class="text-center">{{ production.stl_no }}</td>
                                                        <td class="text-center">{{ production.order_code }}</td>
                                                        <td class="text-center">{{ production.po_no }}</td>
                                                        <td class="text-center">{{ production.clr_name }}</td>
                                                        <td class="text-center">{{ production.clr_qty }}</td>
                                                        <td colspan="2"><input type="text" v-model.trim="production.out_qty"  @keydown.enter="focusNext($event)" class="form-control text-center" /></td>
                                                        <!-- <td><button type="button" class="btn btn-sm" :class="production.out_status === 1 ? 'btn-danger' : 'btn-success'">{{production.out_status === 1 ? 'Closed' : 'Open'}}</button></td> -->
                                                    </tr>
                                                </tbody>
                                                <tfoot class="sticky-footer">
                                                    <td class="text-center">
                                                        <button type="button"  v-if="removedDp.length > 0" @click="removeDpAction()" class="btn btn-sm btn-danger mr-3" title="Remove All Selected PO"><i class="las la-trash-alt"></i></button>
                                                        <button type="button" @click="showPOList" class="btn btn-sm btn-success" title="Add More PO"><i class="fa fa-plus-square"></i></button>
                                                    </td>
                                                    <td colspan="7"></td>
                                                </tfoot>
                                            </table>
                                        </template>
                                        <template v-else>


                                            <table
                                                class="table table-bordered table-hover table-fixed table-head item-table-head table-quick">
                                                <thead>
                                                    <tr>
                                                        <th style="vertical-align: middle; z-index: 2;" width="5%" colspan="2">Line
                                                        </th>
                                                        <th style="vertical-align: middle;" width="15%">Style</th>
                                                        <th style="vertical-align: middle;" width="10%">Order No</th>
                                                        <th style="vertical-align: middle;" width="10%">PO No</th>
                                                        <th style="vertical-align: middle;" width="10%">Clr Code</th>
                                                        <th style="vertical-align: middle;" width="10%">Clr Qty</th>
                                                        <th v-if="fields.status == 'Out' && fields.opr_id == 2"
                                                            style="vertical-align: middle;" width="8%">Floor Target</th>
                                                        <th v-if="fields.status == 'Out' && fields.opr_id == 2"
                                                            style="vertical-align: middle;" width="8%">Plan Target</th>
                                                        <th v-if="fields.status == 'Out' && fields.opr_id == 1"
                                                            style="vertical-align: middle;" width="15%">Total Output Qty</th>
                                                        <th v-else style="vertical-align: middle;" width="15%">IN Qty</th>
                                                        <th style="vertical-align: middle;" width="15%">OUT Qty</th>
                                                        <template v-if="fields.opr_id == '2'">
                                                            <th style="vertical-align: middle; text-align: center;" width="2%"
                                                                v-if="fields.status == 'In'">Status</th>
                                                        </template>
                                                        <th style="vertical-align: middle; text-align: center;" width="2%"
                                                                v-if="fields.status == 'Out'">Status</th>
                                                        <th style="vertical-align: middle;" width="8%"
                                                            v-if="fields.status == 'In' && fields.opr_id != 1">Total In Qty</th>
                                                        <th style="vertical-align: middle;" width="8%"
                                                            v-if="fields.status == 'Out' && fields.opr_id != 1">Total Out Qty</th>
                                                        <th v-if="fields.opr_id == 1" style="vertical-align: middle;" width="8%">
                                                            Balance</th>
                                                        <th v-else style="vertical-align: middle;" width="8%">WP</th>
                                                        <th v-if="fields.opr_id == 3 && fields.status == 'In'" style="vertical-align: middle;" width="8%">Action</th>
                                                    </tr>
                                                </thead>

                                                <template v-for="(tar_data, fk) in result_data">
                                                    <tbody class="auto_fixed_sec">
                                                        <tr class="type-active">
                                                            <td colspan="2">&nbsp;</td>
                                                            <td colspan="3">
                                                                <h4 class="capilize">Floor: {{ tar_data[0].floor_name }}</h4>
                                                                <!-- <h4 class="capilize">Floor: {{ fk }}</h4> -->
                                                            </td>
                                                            <td :colspan="(fields.status == 'In' && fields.opr_id == 2) ? '2' : '4'">
                                                            </td>
                                                            <td v-if="show_out" colspan="3" class="text-left fwb">
                                                                {{ floorWiseTotalIn(tar_data) }}
                                                            </td>
                                                            <td v-if="show_in">
                                                            </td>
                                                            <td v-if="show_in" colspan="2" class="text-left fwb"
                                                                :ref="'floorTotal_' + fk"
                                                                :data-ref-value="floorWiseTotalOut(tar_data)">
                                                                {{ floorWiseTotalOut(tar_data) }}
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                    <tbody>
                                                        <template v-for="(prd_data, lk) in tar_data">
                                                            <tr class="type-active">
                                                                <td :rowspan="prd_data.row_count" class="pt-2 pb-2">

                                                                    {{ prd_data.line_name }}
                                                                </td>
                                                                <td :colspan="(fields.status == 'In' && fields.opr_id == 2) ? '11' : '10'"
                                                                    v-if="prd_data.value.length === 0" class="prod-relative1">
                                                                    <button type="button" class="btn btn-xs add-new-line"
                                                                        @click="addNewPo(prd_data, fk, lk)"><i
                                                                            class="fa fa-circle f-8" aria-hidden="true"></i><i
                                                                            class="fa fa-circle f-7" aria-hidden="true"></i><i
                                                                            class="fa fa-circle f-6"
                                                                            aria-hidden="true"></i></button>

                                                                </td>
                                                            </tr>
                                                            <tr v-for="(pro, key) in prd_data.value" class="type-active"
                                                                :key="`pro_${lk}_${key}`">
                                                                <td>
                                                                    <!-- {{ prd_data.deletable }} -->

                                                                    <template v-if="!pro.deletable">
                                                                        <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline disabled-tooltip"
                                                                            data-toggle="tooltip" data-placement="top" title=""
                                                                            data-original-title="Total Booking Quantity"
                                                                            @click="notDeletable">
                                                                            <input type="checkbox"
                                                                                class="custom-control-input bg-danger"
                                                                                :disabled="true">
                                                                            <label class="custom-control-label">&nbsp;</label>
                                                                        </div>
                                                                    </template>
                                                                    <template v-else>
                                                                        <div
                                                                            class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
                                                                            <input type="checkbox"
                                                                                :name="`customCheck_${lk}_${key}`"
                                                                                class="custom-control-input bg-danger"
                                                                                :id="`customCheck_${lk}_${key}`"
                                                                                :disabled="!pro.deletable"
                                                                                @change="syncDeletablePo(pro)">
                                                                            <label class="custom-control-label"
                                                                                :for="`customCheck_${lk}_${key}`">&nbsp;</label>
                                                                        </div>
                                                                    </template>

                                                                </td>
                                                                <td class="prod-relative1">

                                                                    {{ pro.stl_no }}
                                                                    <a v-if="key === prd_data.value.length - 1">
                                                                        <button type="button" class="btn btn-xs add-new-line"
                                                                            @click="addNewPo(prd_data, fk, lk)"><i
                                                                                class="fa fa-circle f-8" aria-hidden="true"></i><i
                                                                                class="fa fa-circle f-7" aria-hidden="true"></i><i
                                                                                class="fa fa-circle f-6"
                                                                                aria-hidden="true"></i></button>

                                                                    </a>
                                                                </td>
                                                                <td>{{ pro.order_code }}</td>
                                                                <td>
                                                                    <a v-if="fields.status == 'In' && fields.opr_id == 2"
                                                                        class="add-new-line text-primary" data-toggle="tooltip"
                                                                        data-placement="top" title=""
                                                                        data-original-title="On click print QR code"
                                                                        @click="printPo(pro, prd_data.line_name)"> {{ pro.po_no
                                                                        }}</a>
                                                                    <p v-else>{{ pro.po_no }}</p>

                                                                </td>
                                                                <td>{{ pro.clr_name }}</td>
                                                                <td>{{ pro.clr_qty }}</td>

                                                                <td v-if="fields.status == 'Out' && fields.opr_id == 2">
                                                                    {{ prd_data.target_qty }}
                                                                </td>
                                                                <td v-if="fields.status == 'Out' && fields.opr_id == 2">
                                                                    <!-- <a v-if="pro.line_plan_id !== ''" @click="checkLineLoading(pro, pro.po_id, pro.id, fk, lk, key)" style="color: #089bab; font-weight:bold">{{ pro.total_plan_target }}</a>
                                                                    <a v-else> - </a> -->
                                                                    -
                                                                </td>

                                                                <td v-if="!show_in && attributes.save_flag == 1">
                                                                    <!-- <div class="row"
                                                                        style="margin-top: 0px !important; margin-bottom: 0px !important;"
                                                                        v-if="pro.po_status === '2'">
                                                                        <div class="col-11" style="padding-right: 0px !important;">
                                                                            <input type="number" v-model="pro.in_qty"
                                                                                class="form-control" step="any"
                                                                                @input="sizeQtyStatus(prd_data, pro)">
                                                                        </div>

                                                                        <div class="col-1" style="padding-left: 0px !important;">
                                                                            <button type="button"
                                                                                style="margin-left: -41px !important;  border: none !important; font-size: 13px !important;"
                                                                                class="btn btn-outline-primary"
                                                                                @click="sizeQtyCalculation(prd_data, pro)"
                                                                                disabled>888<i
                                                                                    style=" margin: 3px 1px !important; font-size: 16px !important;"
                                                                                    class="fa fa-plus-square"
                                                                                    aria-hidden="true"></i></button>
                                                                        </div>

                                                                    </div> -->

                                                                    <div class="input-group mb-3" v-if="pro.po_status === '2'">
                                                                        <button 
                                                                            v-if="fields.opr_id == 3 && fields.status == 'In'"
                                                                            type="button"
                                                                            style="padding: 4px 10px; border: none; border-radius: none;"
                                                                            class="btn btn-outline-primary" @click="openExchangeModal(pro)"><i
                                                                            style=" margin: 3px 1px !important; font-size: 16px !important;"
                                                                            class="las la-exchange-alt"
                                                                            aria-hidden="true"></i></button>
                                                                        <input type="number" v-model="pro.in_qty"
                                                                            class="form-control" step="any" placeholder="0"
                                                                            aria-label="0" aria-describedby="out-qty2"
                                                                            @input="sizeQtyStatus(prd_data, pro)">
                                                                        <!-- <span class="input-group-text" id="out-qty2">
                                                                            <button type="button"
                                                                                style="padding: 0px; border: none; border-radius: none;"
                                                                                class="btn btn-outline-primary"
                                                                                @click="sizeQtyCalculation(prd_data, pro)"
                                                                                disabled><i
                                                                                    style=" margin: 3px 1px !important; font-size: 16px !important;"
                                                                                    class="fa fa-plus-square"
                                                                                    aria-hidden="true"></i></button>
                                                                        </span> -->
                                                                    </div>

                                                                    <!-- <div class="row"
                                                                        style="margin-top: 0px !important; margin-bottom: 0px !important;"
                                                                        v-if="pro.po_status === '1'">
                                                                        <div class="col-11" style="padding-right: 0px !important;">
                                                                            <input type="number" v-model="pro.in_qty"
                                                                                class="form-control" step="any"
                                                                                @input="sizeQtyStatus(prd_data, pro)" disabled>
                                                                        </div>

                                                                        <div class="col-1" style="padding-left: 0px !important;">
                                                                            <button type="button"
                                                                                style="margin-left: -41px !important;  border: none !important; font-size: 13px !important;"
                                                                                class="btn btn-outline-primary"
                                                                                @click="sizeQtyCalculation(prd_data, pro)">666<i
                                                                                    style=" margin: 3px 1px !important; font-size: 16px !important;"
                                                                                    class="fa fa-plus-square"
                                                                                    aria-hidden="true"></i></button>
                                                                        </div>
                                                                    </div> -->

                                                                    <div class="input-group mb-3" v-if="pro.po_status === '1'">
                                                                        <input type="number" v-model="pro.in_qty"
                                                                            class="form-control" step="any" placeholder="0"
                                                                            aria-label="0" aria-describedby="out-qty2"
                                                                            @input="sizeQtyStatus(prd_data, pro)" disabled>
                                                                        <span class="input-group-text" id="out-qty2">
                                                                            <button type="button"
                                                                                style="padding: 0px; border: none; border-radius: none;"
                                                                                class="btn btn-outline-primary"
                                                                                @click="sizeQtyCalculation(prd_data, pro)"><i
                                                                                    style=" margin: 3px 1px !important; font-size: 16px !important;"
                                                                                    class="fa fa-plus-square"
                                                                                    aria-hidden="true"></i></button>
                                                                        </span>
                                                                    </div>

                                                                    <!-- <div class="row"
                                                                        style="margin-top: 0px !important; margin-bottom: 0px !important;"
                                                                        v-if="pro.po_status === '0'">
                                                                        <div class="col-11" style="padding-right: 0px !important;">
                                                                            <input type="number" v-model="pro.in_qty"
                                                                                class="form-control" step="any"
                                                                                @input="sizeQtyStatus(prd_data, pro)">
                                                                        </div>

                                                                        <div class="col-1" style="padding-left: 0px !important;">
                                                                            <button type="button"
                                                                                style="margin-left: -41px !important;  border: none !important; font-size: 13px !important;"
                                                                                class="btn btn-outline-primary"
                                                                                @click="sizeQtyCalculation(prd_data, pro)">777<i
                                                                                    style=" margin: 3px 1px !important; font-size: 16px !important;"
                                                                                    class="fa fa-plus-square"
                                                                                    aria-hidden="true"></i></button>
                                                                        </div>
                                                                    </div> -->

                                                                    <div class="input-group mb-3" v-if="pro.po_status === '0'">
                                                                        <button 
                                                                            v-if="fields.opr_id == 3 && fields.status == 'In'"
                                                                            type="button"
                                                                            style="padding: 4px 10px; border: none; border-radius: none;"
                                                                            class="btn btn-outline-primary" @click="openExchangeModal(pro)"><i
                                                                            style=" margin: 3px 1px !important; font-size: 16px !important;"
                                                                            class="las la-exchange-alt"
                                                                            aria-hidden="true"></i></button>
                                                                        <!-- <input v-if="pro.line_plan_id !== '' && fields.status == 'Out' && fields.opr_id == 2 && pro.line_loading_plan_target.length === 0" type="number" v-model="pro.in_qty" class="form-control" step="any" placeholder="0" aria-label="0" aria-describedby="out-qty1" readonly style="background:#f4f213;"> -->
                                                                        <input type="number" v-model="pro.in_qty"
                                                                            class="form-control" step="any" placeholder="0"
                                                                            aria-label="0" aria-describedby="out-qty1"
                                                                            @input="sizeQtyStatus(prd_data, pro)">
                                                                        <!-- <span class="input-group-text" id="out-qty1">
                                                                            <button type="button"
                                                                                style="padding: 0px; border: none; border-radius: none;"
                                                                                class="btn btn-outline-primary"
                                                                                @click="sizeQtyCalculation(prd_data, pro)"><i
                                                                                    style=" margin: 3px 1px !important; font-size: 16px !important;"
                                                                                    class="fa fa-plus-square"
                                                                                    aria-hidden="true"></i></button>
                                                                        </span> -->
                                                                    </div>
                                                                </td>
                                                                <td v-else>
                                                                    <input type="number" v-model="pro.in_qty" class="form-control"
                                                                        step="any" @input="calculateTotal(prd_data, pro)" disabled>
                                                                </td>
                                                                <td v-if="show_in" class="flex-space-between">
                                                                    <template v-if="fields.opr_id == 2 || fields.opr_id == 3">
                                                                        <input type="text" v-model="pro.out_qty" @input="updateLineTotal(prd_data)" class="form-control" style="width:80px;" />
                                                                        <!-- <span v-text="pro.out_qty"></span> -->
                                                                        <!-- <a v-if="!isNaN(parseInt(pro.line_plan_id)) && fields.status == 'Out' && fields.opr_id == 2 && pro.line_loading_plan_target.length === 0 && isNaN(parseInt(pro.id))" data-toggle="tooltip" data-placement="top" title="" data-original-title="Please set Plan Target" class="text-danger"> Set Plan Target </a>
                                                                        <a v-else @click="showHourlyOutput(pro, attributes.floors[fk], {id: prd_data.hr_line_id, name: prd_data.line_name}, key === prd_data.value.length - 1, {floor_key: parseInt(fk), line_key: parseInt(lk), daily_production_key: key}, pro.out_qty)" href="javascript:void(0)" title="Hourly Output" class="btn btn-sm btn-primary">
                                                                            <i class="fa fa-plus"></i> Hourly
                                                                        </a> -->
                                                                        <!-- <a @click="showHourlyOutput(pro, attributes.floors[fk], { id: prd_data.hr_line_id, name: prd_data.line_name }, key === prd_data.value.length - 1, { floor_key: parseInt(fk), line_key: parseInt(lk), daily_production_key: key }, pro.out_qty)"
                                                                            href="javascript:void(0)" title="Hourly Output"
                                                                            class="btn btn-sm btn-primary">
                                                                            <i class="fa fa-plus"></i> Hourly
                                                                        </a> -->
                                                                    </template>

                                                                    <template v-else>
                                                                        <!-- <div class="row"
                                                                            style="margin-top: 0px !important; margin-bottom: 0px !important;"
                                                                            v-if="pro.po_status === '2'">
                                                                            <div class="col-11" style="padding-right: 0px !important;">
                                                                                <input type="number" v-model="pro.out_qty"
                                                                                    class="form-control" step="any"
                                                                                    @input="sizeQtyStatus(prd_data, pro)">
                                                                            </div>

                                                                            <div class="col-1" style="padding-left: 0px !important;">
                                                                                <button type="button"
                                                                                    style="margin-left: -41px !important;  border: none !important; font-size: 13px !important;"
                                                                                    class="btn btn-outline-primary"
                                                                                    @click="sizeQtyCalculation(prd_data, pro)"
                                                                                    disabled><i
                                                                                        style=" margin: 3px 1px !important; font-size: 16px !important;"
                                                                                        class="fa fa-plus-square"
                                                                                        aria-hidden="true"></i></button>
                                                                            </div>
                                                                        </div> -->

                                                                        <div class="input-group mb-3" v-if="pro.po_status === '2'">
                                                                            <input type="number" v-model="pro.out_qty"
                                                                                class="form-control" step="any" placeholder="0"
                                                                                aria-label="0" aria-describedby="out-qty2"
                                                                                @input="sizeQtyStatus(prd_data, pro)">
                                                                            <span class="input-group-text" id="out-qty2">
                                                                                <button type="button"
                                                                                    style="padding: 0px; border: none; border-radius: none;"
                                                                                    class="btn btn-outline-primary"
                                                                                    @click="sizeQtyCalculation(prd_data, pro)"
                                                                                    disabled><i
                                                                                        style=" margin: 3px 1px !important; font-size: 16px !important;"
                                                                                        class="fa fa-plus-square"
                                                                                        aria-hidden="true"></i></button>
                                                                            </span>
                                                                        </div>
                                                                        <!-- <div class="row"
                                                                            style="margin-top: 0px !important; margin-bottom: 0px !important;"
                                                                            v-if="pro.po_status === '1'">
                                                                            <div class="col-11" style="padding-right: 0px !important;">
                                                                                <input type="number" v-model="pro.out_qty"
                                                                                    class="form-control" step="any"
                                                                                    @input="sizeQtyStatus(prd_data, pro)" disabled>
                                                                            </div>

                                                                            <div class="col-1" style="padding-left: 0px !important;">
                                                                                <button type="button"
                                                                                    style="margin-left: -41px !important;  border: none !important; font-size: 13px !important;"
                                                                                    class="btn btn-outline-primary"
                                                                                    @click="sizeQtyCalculation(prd_data, pro)"><i
                                                                                        style=" margin: 3px 1px !important; font-size: 16px !important;"
                                                                                        class="fa fa-plus-square"
                                                                                        aria-hidden="true"></i></button>
                                                                            </div>

                                                                        </div> -->


                                                                        <div class="input-group mb-3" v-if="pro.po_status === '1'">
                                                                            <input type="number" v-model="pro.out_qty"
                                                                                class="form-control" step="any" placeholder="0"
                                                                                aria-label="0" aria-describedby="out_qty1"
                                                                                @input="sizeQtyStatus(prd_data, pro)" disabled>
                                                                            <span class="input-group-text" id="out_qty1">
                                                                                <button type="button"
                                                                                    style="padding: 0px; border: none; border-radius: none;"
                                                                                    class="btn btn-outline-primary"
                                                                                    @click="sizeQtyCalculation(prd_data, pro)"><i
                                                                                        style=" margin: 3px 1px !important; font-size: 16px !important;"
                                                                                        class="fa fa-plus-square"
                                                                                        aria-hidden="true"></i></button>
                                                                            </span>
                                                                        </div>
                                                                        <!-- <div class="row"
                                                                            style="margin-top: 0px !important; margin-bottom: 0px !important;"
                                                                            v-if="pro.po_status === '0'">
                                                                            <div class="col-11" style="padding-right: 0px !important;">
                                                                                <input type="number" v-model="pro.out_qty"
                                                                                    class="form-control" step="any"
                                                                                    @input="sizeQtyStatus(prd_data, pro)">
                                                                            </div>

                                                                            <div class="col-1" style="padding-left: 0px !important;">
                                                                                <button type="button"
                                                                                    style="margin-left: -41px !important; border: none !important; font-size: 13px !important;"
                                                                                    class="btn btn-outline-primary"
                                                                                    @click="sizeQtyCalculation(prd_data, pro)">666<i
                                                                                        style=" margin: 3px 1px !important; font-size: 16px !important;"
                                                                                        class="fa fa-plus-square"
                                                                                        aria-hidden="true"></i></button>
                                                                            </div>
                                                                        </div> -->
                                                                        <!-- {{ pro.po_status }} -->
                                                                        <div class="input-group mb-3" v-if="pro.po_status === '0'">
                                                                            <input type="number" v-model="pro.out_qty"
                                                                                class="form-control" step="any" placeholder="0"
                                                                                aria-label="0" aria-describedby="out_qty3"
                                                                                @input="sizeQtyStatus(prd_data, pro)">
                                                                            <span class="input-group-text" id="out_qty3">
                                                                                <button type="button"
                                                                                    style="padding: 0px; border: none; border-radius: none;"
                                                                                    class="btn btn-outline-primary"
                                                                                    @click="sizeQtyCalculation(prd_data, pro)"><i
                                                                                        style=" margin: 3px 1px !important; font-size: 16px !important;"
                                                                                        class="fa fa-plus-square"
                                                                                        aria-hidden="true"></i></button>
                                                                            </span>
                                                                        </div>
                                                                    </template>
                                                                    <!-- <div class="row"
                                                                        style="margin-top: 0px !important; margin-bottom: 0px !important;"
                                                                        v-if="pro.po_status === '2'">
                                                                        <div class="col-11" style="padding-right: 0px !important;">
                                                                            <input type="number" v-model="pro.out_qty"
                                                                                class="form-control" step="any"
                                                                                @input="sizeQtyStatus(prd_data, pro)">
                                                                        </div>

                                                                        <div class="col-1" style="padding-left: 0px !important;">
                                                                            <button type="button"
                                                                                style="margin-left: -41px !important;  border: none !important; font-size: 13px !important;"
                                                                                class="btn btn-outline-primary"
                                                                                @click="sizeQtyCalculation(prd_data, pro)"
                                                                                disabled><i
                                                                                    style=" margin: 3px 1px !important; font-size: 16px !important;"
                                                                                    class="fa fa-plus-square"
                                                                                    aria-hidden="true"></i></button>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row"
                                                                        style="margin-top: 0px !important; margin-bottom: 0px !important;"
                                                                        v-if="pro.po_status === '1'">
                                                                        <div class="col-11" style="padding-right: 0px !important;">
                                                                            <input type="number" v-model="pro.out_qty"
                                                                                class="form-control" step="any"
                                                                                @input="sizeQtyStatus(prd_data, pro)" disabled>
                                                                        </div>

                                                                        <div class="col-1" style="padding-left: 0px !important;">
                                                                            <button type="button"
                                                                                style="margin-left: -41px !important;  border: none !important; font-size: 13px !important;"
                                                                                class="btn btn-outline-primary"
                                                                                @click="sizeQtyCalculation(prd_data, pro)"><i
                                                                                    style=" margin: 3px 1px !important; font-size: 16px !important;"
                                                                                    class="fa fa-plus-square"
                                                                                    aria-hidden="true"></i></button>
                                                                        </div>

                                                                    </div>
                                                                    <div class="row"
                                                                        style="margin-top: 0px !important; margin-bottom: 0px !important;"
                                                                        v-if="pro.po_status === '0'">
                                                                        <div class="col-11" style="padding-right: 0px !important;">
                                                                            <input type="number" v-model="pro.out_qty"
                                                                                class="form-control" step="any"
                                                                                @input="sizeQtyStatus(prd_data, pro)">
                                                                        </div>

                                                                        <div class="col-1" style="padding-left: 0px !important;">
                                                                            <button type="button"
                                                                                style="margin-left: -41px !important; border: none !important; font-size: 13px !important;"
                                                                                class="btn btn-outline-primary"
                                                                                @click="sizeQtyCalculation(prd_data, pro)"><i
                                                                                    style=" margin: 3px 1px !important; font-size: 16px !important;"
                                                                                    class="fa fa-plus-square"
                                                                                    aria-hidden="true"></i></button>
                                                                        </div>
                                                                    </div> -->
                                                                </td>
                                                                <td v-else>
                                                                    <input type="number" v-model="pro.out_qty" class="form-control"
                                                                        step="any" disabled>
                                                                </td>
                                                                <template v-if="fields.opr_id == '2'">
                                                                    <!-- <td v-if="fields.status == 'In' && pro.id == ''">
                                                                        {{ pro.selection_status}}
                                                                    </td>
                                                                    <td v-if="fields.status == 'In' && (pro.id && pro.id.length > 0)">
                                                                        <span class="badge badge-info"
                                                                            v-if="pro.lock_status == false">Regular</span>
                                                                        <span class="badge badge-danger" v-if="pro.lock_status != false">closed on {{
                                                                            pro.lock_status }}</span>
                                                                    </td> -->
                                                                    <!-- <td v-if="fields.status == 'In' && (pro.id != '' || pro.id != null)">
                                                                        <span class="badge badge-info"
                                                                            v-if="pro.lock_status == false">Regular</span>
                                                                        <span class="badge badge-danger" v-else>closed on {{
                                                                            pro.lock_status }}</span>
                                                                    </td> -->
                                                                    <td v-if="fields.status == 'In'">
                                                                        <span class="badge badge-info"
                                                                            v-if="pro.lock_status == false">Regular</span>
                                                                        <span class="badge badge-danger" v-else>closed on {{
                                                                            pro.lock_status }}</span>
                                                                    </td>
                                                                </template>

                                                                <td v-if="fields.status == 'Out'">
                                                                    <!-- <template v-if="pro.closable"> -->
                                                                        <template v-if="pro.out_status == 1">
                                                                            <button type="button" class="btn btn-danger btn-sm"
                                                                                @click="outStatus(0, pro, prd_data.hr_line_id)">Closed</button>
                                                                        </template>

                                                                        <button type="button" class="btn btn-success btn-sm"
                                                                            v-else @click="outStatus(1, pro, prd_data.hr_line_id)">Open</button>
                                                                    <!-- </template> -->
                                                                    <!-- <template v-else>
                                                                        <span
                                                                            :title="`Last production on ${pro.last_production_date}`"
                                                                            class="text-info">
                                                                            <i style="font-size: 30px;"
                                                                                class="las la-exclamation-triangle"></i>
                                                                        </span>
                                                                    </template>
                                                                    <template v-if="pro.lock_status && !pro.closable">
                                                                        <span class="text-warning"
                                                                            :title="`Closed on ${pro.lock_status}`">
                                                                            <i style="font-size: 30px;"
                                                                                class="las la-exclamation-circle"></i>
                                                                        </span>
                                                                    </template> -->
                                                                </td>

                                                                <td v-if="fields.status == 'In' && fields.opr_id != 1">
                                                                    {{ pro.totalQty }}</td>
                                                                <td v-if="fields.status == 'Out' && fields.opr_id != 1">
                                                                    {{ pro.totalQty }}</td>
                                                                <!-- <td v-if="fields.opr_id == 1">{{ pro.totalOutBalance }}</td> -->
                                                                <!-- <td v-else>{{ pro.wp }}</td> -->
                                                                <td>{{ pro.wp }}</td>
                                                                <td><button type="button" class="btn btn-sm btn-success" @click="individualProd(prd_data, key)">Save</button></td>
                                                            </tr>

                                                            <tr v-if="prd_data.value.length > 1" class="type-active">
                                                                <td colspan="2">&nbsp;</td>
                                                                <td>
                                                                    <h5>Total</h5>
                                                                </td>
                                                                <td>
                                                                    <h5>Line Target:</h5>
                                                                </td>
                                                                <td>
                                                                    <h5>{{ prd_data.target_qty }}</h5>
                                                                </td>
                                                                <td></td>
                                                                <!-- <td v-if="fields.status == 'In' && fields.opr_id == 2"></td> -->
                                                                <td>
                                                                    <h5 v-if="show_out">{{ prd_data.in_qty }}</h5>
                                                                </td>
                                                                <td v-if="fields.status == 'Out' && fields.opr_id == 2" colspan="2">
                                                                </td>
                                                                <td>
                                                                    <h5 :ref="'lineTotal_' + lk" :data-ref-value="prd_data.out_qty"
                                                                        v-if="show_in">{{ prd_data.out_qty }}</h5>
                                                                </td>
                                                                <td v-if="fields.status == 'In' && fields.opr_id != 1"></td>
                                                                <td v-if="fields.status == 'Out' && fields.opr_id != 1"></td>
                                                                <td></td>
                                                            </tr>

                                                        </template>
                                                    </tbody>
                                                </template>
                                                <!-- <template v-else>
                                                <tr>
                                                    <td colspan="8">
                                                        <h4 class="text-center"> No Target Found!</h4>
                                                    </td>
                                                </tr>
                                                </template> -->
                                            </table>
                                        </template>


                                    </div>
                                    <hr>
                                    <div class="action_but_section">
                                        <div v-if="attributes.save_flag == 1">
                                            <button v-if="deletable.length > 0" @click="deletePos" type="button"
                                                class="btn btn-outline-danger">
                                                <i class="las la-trash-alt"></i> Delete
                                            </button>
                                            
                                            <button v-if="attributes.cutting_out_production == true && fields.opr_id == 1" type="button" class="btn btn-outline-primary pull-right" @click="saveProd">
                                                <i class="fa fa-save"></i> Save
                                            </button>
                                            <button v-if="fields.opr_id != 1" type="button" class="btn btn-outline-primary pull-right" @click="saveProd">
                                                <i class="fa fa-save"></i> Save
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Error Bag Modal -->
        <div class="modal fade bd-example-modal-xl show" v-if="displayErrorBag" tabindex="-1" aria-modal="true" role="dialog" style="display: block;">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Production Errors</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="displayErrorBag = false">
                    </button>
                </div>
                <div class="modal-body" style="height: 80vh; overflow-y: scroll;">
                    <p>Following are the production count error: </p>
                    <div class="list-group" v-for="(err, e) in errorBag">
                        <li class="list-group-item" :key="e" v-html="err"></li>
                    </div>
                </div>
                <div class="modal-footer" style="position: relative;">
                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal" @click="displayErrorBag = false">Close</button>
                </div>
                </div>
            </div>
        </div>

        <!-- Delete Consent -->

        <div class="modal fade" id="delete-concent-modal" tabindex="-1" aria-labelledby="deleteConcentModal"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteConcentModal">Delete Consent!</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <span v-html="deleteConcentMessage"></span>
                    </div>
                    <div class="modal-footer" style="position: inherit;">
                        <button type="button" class="btn btn-danger" data-dismiss="modal" @click="cancelDelete">No</button>
                        <button type="button" class="btn btn-success" @click="confirmDelete">Yes</button>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="delete-daily-production-concent-modal" tabindex="-1" aria-labelledby="deleteDailyProductionConcentModal"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteDailyProductionConcentModal">Delete Consent!</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <span>Are you sure you want to delete the selected POs.</span>
                    </div>
                    <div class="modal-footer" style="position: inherit;">
                        <button type="button" class="btn btn-danger" data-dismiss="modal" @click="removeDpCancel()">No</button>
                        <button type="button" class="btn btn-success" @click="removeDpConfirm()">Yes</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="modal fade apps-modal" id="delete-concent-modal" tabindex="-1" role="dialog" aria-labelledby="deleteConcentModal"
            aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content"
                    style="height:auto; width: 75%; left: 8%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 400px;">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteConcentModal">Delete Consent!</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <span>Are you sure you want to Delete?</span>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal" @click="cancelDelete">No</button>
                        <button type="button" class="btn btn-success" @click="confirmDelete">Yes</button>
                    </div>
                </div>
            </div>
        </div> -->

        <!-- Show Hourly Output Modal -->
        <div class="modal fade apps-modal" id="hourlyOutputModal" tabindex="-1" role="dialog"
            aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content"
                    style="height:auto; width: 75%; left: 8%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 400px;">
                    <button @click="closeHourlyOutputModal" type="button" class="close" data-dismiss="modal"
                        aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <div v-if="hourlyOutputLoading" class="animationLoading">
                            <div id="container-loader">
                                <div id="one"></div>
                                <div id="two"></div>
                                <div id="three"></div>
                            </div>
                            <div id="four"></div>
                            <div id="five"></div>
                            <div id="six"></div>
                            <div id="seven"></div>
                        </div>
                        <template v-else>
                            <houly-output-table v-if="displayHourlyOutputTable" :hourlyOutputData="hourlyOutputData"
                                :heading="hourlyOutputHeadingData" :hourlyModalData="hourlyModalData"
                                :hourOutputTotal="hourOutputTotal"></houly-output-table>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <div id="splTrack-modal" v-if="poModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;z-index: 999999999;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content text-center">

                </div>
            </div>
        </div>

        <!-- show po modal -->
        <div class="modal fade apps-modal" id="poModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel"
            aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content"
                    style="height:auto; width: 90%; left: 0; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 400px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" data-title="close the modal" @click="lineData = null"><i
                            class="fa fa-times"></i></button>
                    <div class="content-area p-4">

                        <h4 class="font-weight-bold text-center"> List of PO</h4>
                        <div class="form-group" style="width: 200px; position: absolute; top: 20px; right: 50px;">
                            <label for="outside_po">Outside PO</label>
                            <input type="checkbox" v-model="fields.outside" id="outside_po">
                        </div>
                        <hr>
                        <!-- <div class="col form-horizontal">
                            <ul class="nav nav-pills mb-2 mt-2 d-flex" id="pills-tab" role="tablist">
                                <li class="nav-item">
                                    <a data-toggle="tab" class="amend-active-tav nav-link active" role="tab"
                                        aria-controls="available" aria-selected="true" href="#available">Available PO</a>
                                </li>
                                <li class="nav-item">
                                    <a data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="closed"
                                        aria-selected="true" href="#closed">Closed PO</a>
                                </li>
                                <li class="nav-item">
                                    <a data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="closed"
                                        aria-selected="true" href="#exported">Exported PO</a>
                                </li>
                            </ul>
                            <hr />
                            <div class="tabbable">
                                <div class="tab-content no-border">
                                    <div id="available" class="tab-pane in active"> -->
                                        <div class="item_section quick-bom-table">
                                            <div v-if="po_loading" class="animationLoading">
                                                <div id="container-loader">
                                                    <div id="one"></div>
                                                    <div id="two"></div>
                                                    <div id="three"></div>
                                                </div>
                                                <div id="four"></div>
                                                <div id="five"></div>
                                                <div id="six"></div>
                                                <div id="seven"></div>
                                            </div>
                                            <div v-else>
                                                <table class="table table-borderless mt-1" style="width:100%;">
                                                    <tr>
                                                        <td>
                                                            <div class="form-group has-float-label select-search-group "
                                                                style="margin-bottom:0 !important;">
                                                                <input id="searchStyle" type="text" class="text form-control "
                                                                    placeholder="Style" v-model="searchStyle" @keyup.enter="searchOnServer" autocomplete="off">
                                                                <label for="searchStyle">Style: </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-group has-float-label select-search-group "
                                                                style="margin-bottom:0 !important;">
                                                                <input id="searchColor" type="text" class="text form-control "
                                                                    placeholder="Color" v-model="searchColor" @keyup.enter="searchOnServer" autocomplete="off">
                                                                <label for="searchColor">Color: </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-group has-float-label select-search-group "
                                                                style="margin-bottom:0 !important;">
                                                                <input id="orderSearch" type="text" class="text form-control "
                                                                    placeholder="Order" v-model="searchOrder" @keyup.enter="searchOnServer" autocomplete="off">
                                                                <label for="orderSearch">Order: </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-group has-float-label select-search-group "
                                                                style="margin-bottom:0 !important;">
                                                                <input id="poSearch" type="text" class="text form-control" @keyup.enter="searchOnServer" placeholder="PO"
                                                                    v-model="searchPo" autocomplete="off">
                                                                <label for="poSearch">PO: </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-group has-float-label select-search-group "
                                                                style="margin-bottom:0 !important;">
                                                                <input id="pddSearch" type="text" class="text form-control"
                                                                    placeholder="PO Ex-factory" v-model="searchPDD" @keyup.enter="searchOnServer" autocomplete="off">
                                                                <label for="pddSearch">PO Ex-factory: </label>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>

                                                <table class="table table-bordered table-hover table-fixed table-head table-quick"
                                                    id="itemList" style="width:100%;">
                                                    <thead>
                                                        <tr class="text-center active">
                                                            <th width="250" class="vertical-align">Style</th>
                                                            <th width="150" class="vertical-align">Order </th>
                                                            <th width="100" class="vertical-align">PO </th>
                                                            <template v-if="parseInt(fields.opr_id) == 2">
                                                                <th width="80" class="vertical-align">Cutt Qty.</th>
                                                                <th width="80" class="vertical-align">Ref Cutt Qty.</th>
                                                            </template>
                                                            <th width="120" class="vertical-align">Color</th>
                                                            <th width="120" class="vertical-align">Country</th>
                                                            <th width="300" class="vertical-align">PDD</th>
                                                            <th width="80" class="vertical-align">Clr Qty</th>
                                                            <template v-if="parseInt(fields.opr_id) == 2">
                                                            <th width="80" class="vertical-align">Cutt Qty</th>
                                                            </template>
                                                            <template v-if="parseInt(fields.opr_id) == 3">
                                                            <th width="80" class="vertical-align">Sewing Qty</th>
                                                            </template>
                                                            <th width="80" class="vertical-align">Prod Qty</th>
                                                            <th width="80" class="vertical-align">Total Prod Qty</th>
                                                            <th width="100" class="vertical-align">Status</th>
                                                            <th style="width:2% !important">
                                                                <!-- <div class="custom-control custom-checkbox custom-control-inline move-checkbox" >
                                                                    <input type="checkbox" class="custom-control-input">
                                                                    <label class="custom-control-label control-labelbox"></label>
                                                                </div> -->
                                                            </th>
                                                        </tr>
                                                    </thead>

                                                    <tbody class="xyz-body">
                                                        <tr v-if="po_loading_in_table">
                                                            <div class="animationLoading">
                                                                <div id="container-loader">
                                                                    <div id="one"></div>
                                                                    <div id="two"></div>
                                                                    <div id="three"></div>
                                                                </div>
                                                                <div id="four"></div>
                                                                <div id="five"></div>
                                                                <div id="six"></div>
                                                                <div id="seven"></div>
                                                            </div>
                                                        </tr>
                                                        <tr v-else class="text-center" :class="po.selection_status == 'exported' ? 'bg-danger' : po.selection_status == 'closed' ? 'bg-warning' : ''" v-for="po in poList">
                                                            <td>{{ po.stl_no }}</td>
                                                            <td>{{ po.order_code }}</td>
                                                            <td v-html="poNoWithRef(po)"></td>
                                                            <template v-if="parseInt(fields.opr_id) == 2">
                                                                <td>{{ po.total_cutting_out }}</td>
                                                                <td style="color: #f66d9b">{{ po.total_cutting_out_on_ref_po }}</td>
                                                            </template>
                                                            <td>{{ po.clr_name }}</td>
                                                            <td>{{ po.country_name }}</td>
                                                            <td>{{ po.po_ex_fty }}</td>
                                                            <td>{{ po.clr_qty }}</td>
                                                            <template v-if="parseInt(fields.opr_id) == 2 || parseInt(fields.opr_id) == 3">
                                                            <td>
                                                                {{ po.prevOprProdQty ?? 0 }}
                                                                <!-- in_qty -->
                                                            </td>
                                                            </template>
                                                            <template v-if="po.prevOprProdQty > po.totalProdQty">
                                                            <td>
                                                                <input type="text" v-model.trim="po.in_qty" class="form-control text-center" />
                                                            </td>
                                                            </template>
                                                            <template v-else>
                                                            <td>
                                                                <input type="text" readonly v-model.trim="po.in_qty" class="form-control text-center" />
                                                            </td>
                                                            </template>

                                                            <td>{{ po.totalProdQty ?? 0 }}</td>
                                                            <td>{{ po.selection_status }}</td>

                                                            <td>
                                                                <div
                                                                    class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                                    <input :disabled="po.is_disable" type="checkbox" class="custom-control-input"
                                                                        :id="'item-' + po.po_id" v-model="selected_po" :value="po"
                                                                        @change="itemOnChange(po, $event)">
                                                                    <label class="custom-control-label control-labelbox"
                                                                        :for="'item-' + po.po_id"></label>
                                                                </div>
                                                            </td>
                                                        </tr>

                                                        <template v-if="po_data_error_message.length > 0">
                                                            <tr v-for="(msg, m) in po_data_error_message" :key="m">
                                                                <td colspan="14" style="text-align: center; color: crimson;" v-html="msg"></td>
                                                            </tr>
                                                        </template>
                                                        <tr v-if="poList.length > 0 && this.reqType == null">
                                                            <td colspan="14" class="text-center">
                                                                <div class="alert alert-primary" role="alert">
                                                                    <div class="iq-alert-text">Please use search option followed by <strong>`Enter`</strong> Key for more.</div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>

                                    <!-- </div> -->
                                    <!-- <div id="closed" class="tab-pane">
                                        <div class="item_section quick-bom-table">
                                            <div v-if="po_loading" class="animationLoading">
                                                <div id="container-loader">
                                                    <div id="one"></div>
                                                    <div id="two"></div>
                                                    <div id="three"></div>
                                                </div>
                                                <div id="four"></div>
                                                <div id="five"></div>
                                                <div id="six"></div>
                                                <div id="seven"></div>
                                            </div>
                                            <div v-else>
                                                <table class="table table-bordered table-hover table-fixed table-head table-quick"
                                                    id="itemList" style="width:100%;">
                                                    <thead>
                                                        <tr class="text-center active">
                                                            <th width="250" class="vertical-align">Style</th>
                                                            <th width="150" class="vertical-align">Order </th>
                                                            <th width="100" class="vertical-align">PO NO</th>
                                                            <th width="120" class="vertical-align">PO QTY</th>
                                                            <th width="120" class="vertical-align">COLOR NO</th>
                                                            <th width="300" class="vertical-align">CLOSED ON</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody class="xyz-body">
                                                        <template v-if="closed_po.length > 0">
                                                            <tr class="text-center" v-for="po in closed_po">
                                                                <td>{{ po.stl_no }}</td>
                                                                <td>{{ po.order_code }}</td>
                                                                <td>{{ po.po_no }}</td>
                                                                <td>{{ po.po_qty }}</td>
                                                                <td>{{ po.clr_name }}</td>
                                                                <td>{{ po.prod_date }}</td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td colspan="6" class="text-center">No Closed PO Found!</td>
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>
                                    </div>

                                    <div id="exported" class="tab-pane">
                                        <div class="item_section quick-bom-table">
                                            <div v-if="po_loading" class="animationLoading">
                                                <div id="container-loader">
                                                    <div id="one"></div>
                                                    <div id="two"></div>
                                                    <div id="three"></div>
                                                </div>
                                                <div id="four"></div>
                                                <div id="five"></div>
                                                <div id="six"></div>
                                                <div id="seven"></div>
                                            </div>
                                            <div v-else>
                                                <table class="table table-bordered table-hover table-fixed table-head table-quick"
                                                    id="itemList" style="width:100%;">
                                                    <thead>
                                                        <tr class="text-center active">
                                                            <th width="100" class="vertical-align">PO NO</th>
                                                            <th width="120" class="vertical-align">PO QTY</th>
                                                            <th width="120" class="vertical-align">COLOR NO</th>
                                                            <th width="300" class="vertical-align">EXPORTED ON</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody class="xyz-body">
                                                        <template v-if="exported_po.length > 0">
                                                            <tr class="text-center" v-for="po in exported_po">
                                                                <td>{{ po.po_no }}</td>
                                                                <td>{{ po.po_qty }}</td>
                                                                <td>{{ po.clr_name }}</td>
                                                                <td>{{ po.ex_factory_date }}</td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td colspan="4" class="text-center">No Exported Found!</td>
                                                            </tr>
                                                        </template>

                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                        <div class="row" style="margin-top: 20px !important;">
                            <div class="col-sm-8">

                            </div>
                            <div class="col-sm-2">

                            </div>
                            <div class="col-sm-2">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success" @click="okModal()"> <i
                                            class="fa fa-check"></i> OK &nbsp; </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- print po modal -->

        <!-- print po modal -->

        <div class="modal fade apps-modal" id="poPrintModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel"
            aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content"
                    style="height:100%; width: 90%; left: 0; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 400px;">
                    <div class="modal-header">
                        <a v-if="panelFlag === 2" data-toggle="tooltip" data-placement="top" title=""
                            data-original-title="Back to Panel" class="view" @click="onBackPanel"><i
                                class="las la-chevron-left"></i></a>
                        <a v-else> Purchase Order </a>
                        <button type="button" v-if="panelFlag === 2" class="btn btn-md btn-success" onclick="printMe('print-po-scan')"
                            style="margin-right: 100px;"><i class="fa fa-print"></i> QR Code</button>
                        <!-- <h4 id="modal-title-right-extra" class="modal-title right-modal-title text-center"> Purchase Order</h4>  -->
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i
                                class="fa fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        <div class="panel-area" v-if="panelFlag === 1">
                            <div class="row justify-content-center">
                                <div class="col-5">
                                    <div class="to_header">
                                        <table class="table table-bordered">
                                            <tr>
                                                <td>Style: {{ print_po.stl_no }}</td>
                                                <td>Order No: {{ print_po.order_code }}</td>
                                                <td>Line: {{ print_po.line_name }}</td>
                                            </tr>
                                            <tr>
                                                <td>PO: {{ print_po.po_no }}</td>
                                                <td>Color: {{ print_po.clr_name }}</td>
                                                <td>Cut Qty: {{ print_po.in_qty }}</td>
                                            </tr>
                                        </table>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Shade</th>
                                                    <th>Qty</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(sh, k) in shade_info">
                                                    <td>
                                                        <input type="text" class="form-control" v-model="sh.shade"
                                                            placeholder="Type Shade" style="text-transform:uppercase">
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control" v-model="sh.qty"
                                                            placeholder="Type Qty" :readonly="sh.shade == ''">
                                                    </td>
                                                    <td>
                                                        <button v-if="k == 0" type="button" class="btn btn-sm btn-success"
                                                            @click="shadeAdd()"><i class="fa fa-plus-circle"></i>
                                                        </button>
                                                        <button v-else type="button" class="btn btn-sm btn-danger"
                                                            @click="shadeDelete(sh)"><i class="fa fa-minus-circle"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <div class="process-btn">
                                            <div class="row">
                                                <div class="col-7">
                                                    <input type="text" class="form-control" v-model="shrinkage"
                                                        placeholder="Type Shrinkage" style="text-transform:uppercase">
                                                </div>
                                                <div class="col-5">
                                                    <div class="form-group pull-right">
                                                        <button type="button" class="btn btn-primary"
                                                            @click="printPreviewPo(print_po)"><i
                                                                class="fa fa-angle-right"></i> Next
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="content-area p-4">
                            <div class="item_section quick-bom-table row justify-content-center" id="print-po-scan">

                                <div v-for="p in po_info" class="col-2 p-0 border-1"
                                    style="margin-top:15px;page-break-after: always;">
                                    <div class="text-center" style="width:120px">
                                        <p
                                            style="font-size:14px; font-weight:bold;letter-spacing: 2px; letter-space padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;text-align:center">
                                            {{ p.po_no }}</p>
                                        <p
                                            style="font-size:14px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;text-align:center">
                                            {{ p.clr_name }}</p>
                                        <!-- <p style="font-size:13px; letter-spacing: 2px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;text-align:center">Qty: {{ p.clr_qty }}</p> -->
                                        <p
                                            style="font-size:12px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;margin-left:0px;text-align:center">
                                            {{ p.stl_no.length >= 13 ? p.stl_no.substring(0, 13) + ".." : p.stl_no }}
                                        </p>
                                        <p
                                            style="font-size:13px; letter-spacing: 2px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;text-align:center">
                                            Line: {{ p.line_name }}</p>
                                        <img :src="p.url" rel="nofollow" alt="qr code"
                                            style=" height: 115px;text-align:center">
                                        <p
                                            style="font-size:23px; font-weight:bold; padding-bottom: 0; padding-top:0; margin-bottom: 0; margin-top:0; font-weight:bold;margin-left:0px;text-align:center;text-transform:uppercase">
                                            {{ p.shade }}-SG{{ p.shrinkage }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>

        <!--Start ::  size Qty Edit Modal -->
        <div class="modal fade" id="sizeQtyDialog" tabindex="-1" role="dialog" aria-labelledby="sizeQtyDialog"
            aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="sizeQtyDialog">Size</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class='col-sm-12 table-wrapper-scroll-y table-custom-scrollbar'>
                                <div class="table-responsive" style="height: 400px;">
                                    <table class="table table-bordered table-hover table-fixed">
                                        <thead>
                                            <tr>
                                                <th scope="col" class="text-center">Size</th>
                                                <th scope="col" class="text-center">PO Qty</th>
                                                <th scope="col">QTY</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(size, i) in po_size" :key="`size_${i}`">
                                                <th width="50">{{ size.size_name }}</th>
                                                <th width="80" class="text-center">{{ size.po_qty }}</th>
                                                <td style="padding: 3px;">
                                                    <div class="form-group has-float-label select-search-group "
                                                        style="margin-bottom:0 !important;">
                                                        <input id="searchStyle" type="text" class="text form-control "
                                                            v-model="size.output_qty" @input="totalQtyCalculate()"
                                                            autocomplete="off">
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-6"></div>
                            <div class="col-sm-5">
                                <div class="form-group has-float-label has-required">
                                    <input type="text" class="form-control" style="margin-left: -11px;" id="totalQty"
                                        autocomplete="off" v-model="totalOutputQty" readonly>
                                    <label for="totalQty">Total Qty</label>
                                </div>
                            </div>
                            <div class="col-sm-1">
                                <div class="pull-right">
                                    <button type="button" data-dismiss="modal" class="btn btn-primary">OK</button>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
        <!--END ::  size Qty Edit modal -->
        <!-- line loading modal -->
        <div class="modal fade apps-modal apps-data-modal" id="addNewItemModal" tabindex="-1" role="dialog"
            aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content"
                    style="height:auto;width: 70%; left: 10%; border-radius: 10px;min-height: 400px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i
                            class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center"> Show Line Loading Plan</h4>
                        <hr>
                        <div v-if="lineLoadingLoader">
                            <div id="container-loader">
                                <div id="one"></div>
                                <div id="two"></div>
                                <div id="three"></div>
                            </div>
                            <div id="four"></div>
                            <div id="five"></div>
                            <div id="six"></div>
                            <div id="seven"></div>
                        </div>
                        <div v-else>
                            <div class="item_section">
                                <div class="row">
                                    <div class="col pt-0" style="height:380px; overflow:auto;">
                                        <table
                                            class="table table-bordered table-hover table-fixed table-head item-table-head table-quick">
                                            <thead>
                                                <tr>
                                                    <th>Line</th>
                                                    <th>Order NO</th>
                                                    <th>PO No</th>
                                                    <th>Plan Date</th>
                                                    <th>Plan Target</th>
                                                    <th> &nbsp; </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="plan in line_loading">
                                                    <td> {{ plan.line }} </td>
                                                    <td> {{ plan.order_no }} </td>
                                                    <td> {{ plan.po_no }} </td>
                                                    <td> {{ plan.plan_date }} </td>
                                                    <td> {{ plan.plan_target }} </td>
                                                    <td>
                                                        <div
                                                            class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                            <input type="checkbox" class="custom-control-input"
                                                                :id="'line_loading-' + plan.target_id"
                                                                v-model="selected_target" :value="plan">
                                                            <label class="custom-control-label control-labelbox"
                                                                :for="'line_loading-' + plan.target_id"></label>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col">
                                    <div class="submit-invoice invoice-save-btn pull-right">
                                        <button type="button" class="btn btn-md btn-outline-success" @click="targetOkModal">
                                            <i class="fa fa-check"></i> OK &nbsp; </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

         <!-- show outside po modal -->
         <div id="right_modal_item" v-if="outSidePoModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
          <div class="modal-dialog modal-lg right-modal-width" role="document" >
              <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-6 d-flex p-0">
                            <a class="view prev_btn-job" @click="outSidePoModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h4 class="modal-title text-primary ml-3">List Of PO</h4>
                        </div>
                        <div class="col-md-6 p-0 text-right">
                            <div class="form-group">
                                <label for="outside">Outside PO</label>
                                <input type="checkbox" v-model="fields.outside" class="form-control">
                            </div>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                @click="confirmSelectedPo">
                                <i class="fa fa-check-circle"></i> Done
                            </button>
                        </div>
                    </div>
                    <div class="modal-body" style="padding: 0px 5px;">
                        <div class="container-fluid">
                            <div class="col-md-12 pt-3">
                                <div class="row">
                                    <div class="col-md-12 p-0">
                                        <table class="table table-borderless mt-1" style="width:100%;">
                                            <tr>
                                                <td>
                                                    <div class="form-group has-float-label select-search-group "
                                                        style="margin-bottom:0 !important;">
                                                        <input id="searchStyle" type="text" class="text form-control "
                                                            placeholder="Style" v-model="searchParams.style"
                                                            @keyup.enter="searchPO" autocomplete="off">
                                                        <label for="searchStyle">Style: </label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group has-float-label select-search-group "
                                                        style="margin-bottom:0 !important;">
                                                        <input id="orderSearch" type="text" class="text form-control "
                                                            placeholder="Order" v-model="searchParams.order"
                                                            @keyup.enter="searchPO" autocomplete="off">
                                                        <label for="orderSearch">Order: </label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group has-float-label select-search-group "
                                                        style="margin-bottom:0 !important;">
                                                        <input id="poSearch" type="text" class="text form-control"
                                                            @keyup.enter="searchPO" placeholder="PO" v-model="searchParams.po"
                                                            autocomplete="off">
                                                        <label for="poSearch">PO: </label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group has-float-label select-search-group "
                                                        style="margin-bottom:0 !important;">
                                                        <input id="pddSearch" type="text" class="text form-control"
                                                            placeholder="PO Ex-factory" v-model="searchParams.date"
                                                            @keyup.enter="searchPO" autocomplete="off">
                                                        <label for="pddSearch">PO Ex-factory: </label>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-12 p-0" style="height:550px;overflow: scroll;">
                                        <table class="table table-bordered table-hover table-fixed table-head table-sm table-quick"
                                            id="itemList" style="width:100%;">
                                            <thead>
                                                <tr class="text-center active">
                                                    <th class="bg-primary text-white" style="width:5% !important">
                                                        <div
                                                            class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="checkAll" @click="checkAll" v-model="checkAllPo" />
                                                            <label class="custom-control-label control-labelbox" for="checkAll"></label>
                                                        </div>
                                                    </th>
                                                    <th class="bg-primary text-white">Style</th>
                                                    <th class="bg-primary text-white">Order </th>
                                                    <th class="bg-primary text-white">PO </th>
                                                    <th class="bg-primary text-white">Color</th>
                                                    <th class="bg-primary text-white">Country</th>
                                                    <th class="bg-primary text-white">PDD</th>
                                                    <th class="bg-primary text-white">Qty</th>

                                                </tr>
                                            </thead>

                                            <tbody class="xyz-body">
                                                <tr v-if="outSidePoLoader" colspan="7">
                                                    <div class="animationLoading">
                                                        <div id="container-loader">
                                                            <div id="one"></div>
                                                            <div id="two"></div>
                                                            <div id="three"></div>
                                                        </div>
                                                        <div id="four"></div>
                                                        <div id="five"></div>
                                                        <div id="six"></div>
                                                        <div id="seven"></div>
                                                    </div>
                                                </tr>
                                                <template v-else>
                                                    <template v-if="outSidePoList.length > 0">
                                                            <tr class="text-center" v-for="(po,i) in outSidePoList" :key="i">
                                                                <td>
                                                                    <div
                                                                        class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                                        <input type="checkbox" class="custom-control-input"
                                                                            :id="'item-' + po.po_id" v-model="outSideSelectedPo" :value="po"
                                                                           >
                                                                        <label class="custom-control-label control-labelbox"
                                                                            :for="'item-' + po.po_id"></label>
                                                                    </div>
                                                                </td>
                                                                <td>{{ po.stl_no }}</td>
                                                                <td>{{ po.order_code }}</td>
                                                                <td>{{ po.po_no }}</td>
                                                                <td>{{ po.clr_name }}</td>
                                                                <td>{{ po.cnt_name }}</td>
                                                                <td>{{ po.po_ex_fty }}</td>
                                                                <td>{{ po.clr_qty }}</td>

                                                            </tr>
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
        </div>
        <!-- print outside po modal -->
        <ExchangeModal v-if="displayExchangeModal" @closeModal="displayExchangeModal = false" :data="exchangeData" @closeModalWithSuccess="dailyProductionLoad()"></ExchangeModal>
    </div>
</template>
<!-- <script>
$(function () {
    $('[data-toggle="tooltip"]').tooltip()
})
</script> -->

<script>
import HoulyOutputTable from './components/HourlyOutputTable.vue';
import ExchangeModal from './ExchangeModal.vue';

export default {
    name: "DailyProductionManage",
    props: ['attributes'],
    components: { HoulyOutputTable, ExchangeModal },
    data() {
        return {
            exchangeData: null,
            displayExchangeModal: false,
            url: window.location.origin,
            lineLoadingLoader: false,
            poModal: false,
            selected_target: [],
            line_loading: [],
            show_line_target: {},
            loading: false,
            po_loading: false,
            fields: {
                unit_id: null,
                opr_id: null,
                status: 'In',
                production_date: '',
                floors: [],
                outside: false,
            },
            floors: [],
            in_disable: false,
            out_disable: false,
            show_in: false,
            show_out: false,
            result_data: [],
            //exported_po: [],
            outside_production: [],
            po_data: [],
            prev_item: [],
            selected_po: [],
            searchPo: "",
            searchPDD: "",
            searchStyle: "",
            searchOrder: "",
            searchColor:"",
            po_id: "",
            po_size: [],
            currentIndex: '',
            productionData: '',
            totalOutputQty: '',
            displayHourlyOutputTable: false,
            hourlyOutputHeadingData: [],
            hourlyOutputData: [],
            hourlyModalData: {},
            hourOutputTotal: 0,
            hourlyTarget: 0,
            outputUpdateKeyMap: {},
            isLast: false,
            hourlyOutputLoading: false,
            autoSaveFlag: false, // on hourly modal close
            po_info: [],
            shade: '',
            shrinkage: '',
            targetFloorKey: null,
            targetLineKey: null,
            firstOperandQty: null,
            deletable: [],
            deleteConcentMessage: '',
            panelFlag: 1,
            print_po: {},
            shade_info: [],
            empty_shade: { shade: '', qty: '' },
            lineData: null,
            reqType: null,
            po_loading_in_table: false,
            outSidePoModal:false,
            outSidePoList:[],
            checkAllPo:false,
            outSidePoLoader:false,
            outSideSelectedPo:[],
            removedPo:[],
            removedDp:[],
            searchParams:{
                po:'',
                order:'',
                style:'',
                date:'',
                color:'',
            },
            errorBag: [],
            displayErrorBag: false,
            po_data_error_message: [],
        }
    },
    computed: {
        poList() {
            let resultArray = $.map(
                this.po_data,
                function (value, index) {
                    return [value];
                }
            );

            // if ((this.searchOrder && this.searchOrder.lenght != 0) ||
            //     (this.searchStyle && this.searchStyle.lenght != 0) || (this.searchPo && this.searchPo.lenght != 0) || (this.searchPDD && this.searchPDD.lenght != 0)) {
            //     resultArray = resultArray.filter((item) => {
            //         return ((item.order_code?.toLowerCase().includes(this.searchOrder.toLowerCase().trim())) && (item.stl_no?.toLowerCase().includes(this.searchStyle.toLowerCase().trim())) && (item.po_no?.toLowerCase().includes(this.searchPo.toLowerCase().trim())) && (item.po_ex_fty?.toLowerCase().includes(this.searchPDD.toLowerCase().trim()))
            //         );
            //     });
            // }
            return resultArray;
        },
        allowedoperations() {
            if (this.fields.unit_id != undefined && this.fields.unit_id == 1 && !this.attributes.special_entry) {
                return [{'label': 'Sewing', 'value': 2}, {'label': 'Finishing', 'value': 3}]
            }

            return [{'label': 'Cutting', 'value': 1}, {'label': 'Sewing', 'value': 2}, {'label': 'Finishing', 'value': 3}]
        }
        // displayHourlyOutputTable() {
        //     return this.hourlyOutputData.length > 0;
        // }
    },
    watch: {
        'fields.unit_id': function () {
            this.fields.opr_id = null
        }
    },
    created() {
        this.fields.production_date = this.attributes.current_date;
    },
    methods: {
        individualProd(data, key) {
            axios.post('/production-tracking/individual-prod-save', { data: data, key: key, fields: this.fields })
                .then(response => {
                    $('.app-loader').hide();
                    $.notify(response.data.message, 'success');
                    if (response.data.type === 'success') {
                        this.dailyProductionLoad();
                    }
                })
                .catch(error => {
                    $('.app-loader').hide();
                    if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                        $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                        setTimeout(() => {
                            window.location.replace(`${window.location.origin}/login`);
                        }, 3000);
                    }

                    if (error && error.response && error.response.data && error.response.data.message) {
                        $.notify(error.response.data.message, error.response.data.status ?? "error");
                    }

                    if (error && error.response && error.response.status == 400 && error.response.data.data && error.response.data.data.length > 0) {
                        this.errorBag = error.response.data.data;
                        $.notify(error.response.data.message, "error");
                    }

                    if (error && error.response && error.response.status == 422) {
                        let x = error.response.data.messages;

                        x.forEach(function (y) {
                            $.notify(y, "error");
                        });
                        // console.log(error.response.data.messages);
                    }
                });
        },
        openExchangeModal(data) {
            console.log(data.po_id, data.hr_line_id, data.in_qty, data.prod_unit_id, data.prod_date)
            axios.get('/production-tracking/get-exchange-data', { 
                params: {
                    'po_id': data.po_id,
                    'hr_line_id': data.hr_line_id,
                    'in_qty': data.in_qty,
                    'prod_unit_id': data.prod_unit_id,
                    'prod_date': data.prod_date
                } 
            })
                .then(response => {
                    if (response.data.status == 'success') {
                        this.exchangeData = response.data.data;
                        this.displayExchangeModal = true;
                    }
                })
                .catch(error => {
                    console.warn(error)
                })
                .finally(() => {
                    console.info("Request resolved")
                });
        },
        poNoWithRef(po) {
            let poNo = po.po_no;
            // console.log(po.po_no, po.ref_po_no)

            if (po.ref_po_no != null) {
                poNo += '<span style="color: #f66d9b">';
                poNo += '<i class="las la-angle-double-left"></i>';
                poNo += po.ref_po_no;
                poNo += '</span>';
            }

            // let refPo=
            // poNo += po.ref_po_no != null || po.ref_po_no != '' ? '<i class="las la-angle-double-left"></i>' + po.ref_no_no : '';

            return poNo;
        },
        searchOnServer() {

            let searchParams = {
                po: this.searchPo.length > 2 || this.searchPo.length == 0 ? this.searchPo : null,
                order: this.searchOrder.length > 2 || this.searchOrder.length == 0  ? this.searchOrder : null,
                style: this.searchStyle.length > 2 || this.searchStyle.length == 0  ? this.searchStyle : null,
                color: this.searchColor.length > 2 || this.searchColor.length == 0  ? this.searchColor : null,
                date: this.searchPDD.length > 2 || this.searchPDD.length == 0  ? this.searchPDD : null
            }
            this.reqType = null;
            if (this.searchPo.length > 2 || this.searchOrder.length > 2 || this.searchColor.length > 2 || this.searchStyle.length > 2 || this.searchPDD.length > 0) { this.reqType = 'search'; }
            searchParams.req_type = this.reqType;

            this.po_loading_in_table = true;

            axios
                .post(this.url + '/production-tracking/daily-production-po', { data: this.lineData, input: this.fields, search: searchParams })
                .then(response => {
                    if (response.data.type === 'success') {
                        this.po_loading = false;
                        this.po_loading_in_table = false;
                        // console.log(response.data.value);
                        this.po_data = response.data.value;
                        this.po_data_error_message = response.data.error_message;
                        // this.closed_po = response.data.closed;
                        // this.exported_po = response.data.exported;
                        this.po_loading = false;
                    } else {
                        this.po_loading = false;
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {

                    this.po_loading_in_table = false;
                    if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                        $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                        setTimeout(() => {
                            window.location.replace(`${window.location.origin}/login`);
                        }, 3000);
                    }
                });
        },

        notDeletable() {
            $.notify("Not delete-able", "warning");
        },
        syncDeletablePo(po) {
            let index = this.deletable.findIndex(del => {
                // console.log('inside findindex')
                // console.log(del.po_id == po.po_id)
                // console.log(del.line_id == po.pt_daily_line_target_id)
                return del.po_id == po.po_id && del.line_id == po.pt_daily_line_target_id
            })
            // console.log(index);
            if (index != -1) {
                this.deletable.splice(index, 1);
            } else {
                this.deletable.push({
                    'po_no': po.po_no,
                    'po_id': po.po_id,
                    'line_id': po.pt_daily_line_target_id
                });


            }

            let pos = "";
            this.deletable.map(del => {
                pos += "<br />" + del.po_no + ", ";
            });

            this.deleteConcentMessage = "Are you sure you want to delete the following PO: <br />" + pos.trimEnd();
            // console.log(this.deletable);
        },

        deletePos() {
            $("#delete-concent-modal").modal('show');
        },

        removeDpAction() {
            $("#delete-daily-production-concent-modal").modal('show');
        },


        removeDpCancel() {
            $("#delete-daily-production-concent-modal").modal('hide');
        },

        removeDpConfirm() {
            $("#delete-daily-production-concent-modal").modal('hide');

            this.loading = true;
            axios
                .post(this.url + '/production-tracking/daily-production/dps', {
                    daily_production_ids: this.removedDp
                })
                .then(response => {
                    this.loading = false;
                    // if (response.data.type === 'success') {
                        this.removedDp = [];
                        this.dailyProductionLoad();
                        $.notify(response.data.message, "success");
                        // this.result_data = response.data.value;
                        // // console.log(response.data.value);

                        // this.loadDisable();
                    // } else {
                        // $.notify(response.data.message, response.data.type);
                    // }
                })
                .catch(error => {
                    if (error.response && error.response.data && error.response.data.message) {
                        $.notify(error.response.data.message, "error");
                    }
                });
        },

        cancelDelete() {
            $("#delete-concent-modal").modal('hide');
        },

        confirmDelete() {
            $("#delete-concent-modal").modal('hide');

            this.loading = true;
            axios
                .post(this.url + '/production-tracking/daily-production/delete-pos', {
                    pos: this.deletable,
                    unit_id: this.fields.unit_id,
                    opr_id: this.fields.opr_id,
                    status: this.fields.status,
                    production_date: this.fields.production_date
                })
                .then(response => {
                    if (response.data.type === 'success') {
                        this.deletable = [];
                        this.dailyProductionLoad();
                        $.notify(response.data.message, response.data.type);
                        // this.result_data = response.data.value;
                        // // console.log(response.data.value);
                        // this.loading = false;
                        // this.loadDisable();
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                });
        },
        onLoad() {
            //this.fields.status = 'In';
            this.in_disable = false;
            this.out_disable = false;
        },
        onSearch() {
            this.result_data = [];
            setTimeout(() => {
                if (this.fields.opr_id !== null) {
                    if (this.fields.opr_id === '1') {
                        this.fields.status = 'Out';
                        this.in_disable = true;
                    } else {
                        this.in_disable = false;
                        this.out_disable = false;
                    }
                    // this.dailyProductionLoad();
                }
            }, 800);
            if (this.fields.unit_id != null && this.fields.opr_id == '2' || this.fields.opr_id == '3') {
                axios.post('/xhr-get-lines-by-unit-n-operation', { unit_id: this.fields.unit_id, opr_id: this.fields.opr_id })
                    .then(res => {
                        let data = Object.values(res.data);
                        data.unshift({'label': 'All Floor', 'value': 'all'})
                        this.floors = data;
                        if (this.fields.unit_id == 1 || this.fields.unit_id == 3) {
                            this.fields.floors = ['all']
                        }
                    })
                    .catch(err => {
                        console.log(err)
                    });
            }
        },
        onSearchDate() {
            this.result_data = [];
            // this.dailyProductionLoad();
        },
        loadDisable() {
            if (this.fields.status === 'In') {
                this.show_in = false;
                this.show_out = true;
            } else {
                this.show_in = true;
                this.show_out = false;
            }
        },
        dailyProductionLoad() {
            this.errorBag = [];
            this.displayErrorBag = false;
            let flag = 0;
            let self = this;
            if (this.fields.unit_id === null) {
                flag = 1;
            }
            if (this.fields.opr_id === null) {
                flag = 1;
            }
            if (this.fields.production_date === null) {
                flag = 1;
            }
            if (flag === 0) {
                this.result_data = [];
                this.closed_po = [];
                this.exported_po = [];
                this.outside_production = [];
                if (this.fields.opr_id != 1 && this.fields.unit_id != 1) {
                    this.loading = true;
                }

                axios
                    .get(this.url + '/production-tracking/daily-production/create', {
                        params: self.fields
                    })
                    .then(response => {
                        if (response.data.type === 'success') {
                            if(this.fields.status === 'outside_Out')
                            {
                                this.outside_production = response.data.value;

                            }else{
                                this.result_data = response.data.value;
                            }

                            // console.log(response.data.value);
                            this.loading = false;
                            this.loadDisable();
                        } else {
                            $.notify(response.data.message, response.data.type);
                        }
                    })
                    .catch(error => {
                        if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                            $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                            setTimeout(() => {
                                window.location.replace(`${window.location.origin}/login`);
                            }, 3000);
                        }
                    });
            } else {
                $.notify('Please select required fields', 'error');
            }

        },
        addNewPo(data, fk, lk) {
            // console.log(data)
            this.lineData = data;
            // console.log(this.lineData);
            if (this.attributes.save_flag == 0) {
                $.notify('You are not authorized for this operation');
                return;
            }
            this.prev_item = {
                fk: fk,
                lk: lk
            };
            // console.log(this.prev_item)
            this.po_data = [];
            this.selected_po = [];
            // if (parseInt(this.fields.opr_id) != 1 && parseInt(this.fields.unit_id) != 1) {
            this.po_loading = true;
            $("#poModal").modal('show');
            // }

            axios
                .post(this.url + '/production-tracking/daily-production-po', { data: data, input: this.fields })
                .then(response => {
                    if (response.data.type === 'success') {
                        // console.log(response.data.value);
                        this.po_data = response.data.value;
                        // this.closed_po = response.data.closed;
                        // this.exported_po = response.data.exported;
                        this.po_loading = false;
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {
                    if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                        $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                        setTimeout(() => {
                            window.location.replace(`${window.location.origin}/login`);
                        }, 3000);
                    }
                });
        },
        onBackPanel() {
            this.panelFlag = 1;
        },
        async printPo(po, line_name) {
            this.print_po = {};
            this.shade_info = [];
            this.panelFlag = 1;
            if (parseInt(po.in_qty) == 0) {
                $.notify('In Quantity less than 1!', 'error');
                return;
            }
            if (typeof po.hr_line_id === 'undefined') {
                $.notify('This line is not sewing-in, please save and try again!', 'error');
                return;
            }
            $("#poPrintModal").modal('show');
            let emptySh = JSON.parse(JSON.stringify(this.empty_shade));
            emptySh.qty = po.in_qty;
            this.shade_info.push(emptySh)
            this.print_po = po;
            this.print_po.line_name = line_name;
            // console.log(this.print_po)
            /*this.shade = '';
            this.shrinkage = '';
            // let po = JSON.parse(JSON.stringify(poData));
            this.po_info = [];
            let noRange = _.range(parseInt(po.in_qty));
            // console.log(noRange);
            var data = '';
            noRange.forEach(i=>{
                let d = [];
                d['po_no'] = po.po_no;
                d['clr_name'] = po.clr_name;
                d['clr_qty'] = po.clr_qty;
                d['stl_no'] = po.stl_no;
                d['line_name'] = line_name;
                // data = 'ID%3A'+po.po_id+'%0APO%3A%20'+po.po_no+'%0AOrder%3A'+po.order_code+'%0Astyle%3A'+po.stl_no+'%0Astlid%3A'+po.stl_id+'%0Asl%3A'+i;
                data = 'ID%3A'+po.po_id+'%0Asl%3A'+i+'%0Ali%3A'+po.hr_line_id;
                d['url'] = "https://chart.googleapis.com/chart?cht=qr&chl="+data+"&chs=100x100&choe=UTF-8&chld=L|2";
                this.po_info.push(d)
            });
            // console.log(this.po_info)
            if(parseInt(po.in_qty) > 0){
               $("#poPrintModal").modal('show');
            }*/
        },
        async printPreviewPo(poData) {
            let flag = 0;

            if (this.shrinkage === '' || this.shrinkage === null) {
                $.notify('Shrinkage Group not found!', 'error');
                return;
            }
            let cutQty = 0;
            $.each(this.shade_info, function (index, value) {
                if (value.shade != '' && parseInt(value.qty) > 0) {
                    cutQty += parseInt(value.qty);
                }
            });
            if (poData.in_qty < cutQty) {
                $.notify('The Quantity of cutting does not match the Quantity of shade!', 'error');
                return;
            }
            $('.app-loader').show();
            let po = JSON.parse(JSON.stringify(poData));

            this.po_info = [];
            let count = 0;
            const today = new Date();
            let timekey = today.getHours() + '' + today.getMinutes() + '' + today.getSeconds();
            // console.log(timekey)
            this.shade_info.forEach(value => {
                if (value.shade != '' && parseInt(value.qty) > 0) {
                    let noRange = _.range(parseInt(value.qty));
                    count = value.qty;
                    var data = '';
                    noRange.forEach(i => {
                        let d = [];
                        d['po_no'] = po.po_no;
                        // d['sl'] = value.shade+i;
                        // let serial = timekey+''+i;
                        d['clr_name'] = po.clr_name;
                        d['clr_qty'] = po.clr_qty;
                        d['stl_no'] = po.stl_no;
                        d['line_name'] = po.line_name;
                        d['shade'] = value.shade;
                        d['shrinkage'] = this.shrinkage;
                        // data = 'ID%3A'+po.po_id+'%0APO%3A%20'+po.po_no+'%0AOrder%3A'+po.order_code+'%0Astyle%3A'+po.stl_no+'%0Astlid%3A'+po.stl_id+'%0Asl%3A'+i;
                        data = 'ID%3A' + po.po_id + '%0Asl%3A' + timekey + '' + i + '%0Ali%3A' + po.hr_line_id;
                        d['url'] = "https://chart.googleapis.com/chart?cht=qr&chl=" + data + "&chs=100x100&choe=UTF-8&chld=L|2";
                        this.po_info.push(d)
                    });
                }
            });

            if (this.po_info.length > 0) {
                this.panelFlag = 2;
            } else {
                $.notify('No data found!', 'error');
            }
            $('.app-loader').hide();
        },
        shadeAdd() {
            let emptySh = JSON.parse(JSON.stringify(this.empty_shade));
            this.shade_info.push(emptySh)
        },
        shadeDelete(shade) {
            var idx = this.shade_info.indexOf(shade);
            if (idx > -1) {
                this.shade_info.splice(idx, 1);
            }
        },
        itemOnChange(item, event) {
            // console.log(item)
        },
        okModal() {
            this.lineData = null;
            let self = this;
            let fk = this.prev_item.fk;
            let lk = this.prev_item.lk;
            let totalLength = this.selected_po.length;
            let prevRowCount = self.result_data[fk][lk].row_count;
            let totalRow = totalLength;

            if (prevRowCount === 2) {
                if (totalRow === 1) {
                    totalRow = totalLength + 3;
                } else {
                    totalRow = totalLength + 2;
                }
            } else if (prevRowCount === 1) {
                if (totalLength === 1) {
                    totalRow = totalLength + 1;
                } else {
                    totalRow = totalLength + 2;
                }
            } else {
                totalRow = totalLength + prevRowCount + 1;
            }
            if (totalLength > 0) {
                $.each(this.selected_po, function (index, val) {
                    if (val.pt_daily_line_target_id === null) {
                        val.pt_daily_line_target_id = self.result_data[fk][lk].id;
                    }
                    if(parseInt(self.fields.opr_id) !== 3)
                    {
                        val.wpInQty = val.wp = parseFloat(val.clr_qty) - (parseFloat(val.in_qty) + parseFloat(val.out_qty));
                    }

                    self.result_data[fk][lk].value.push(val)
                });
                self.result_data[fk][lk].row_count = totalRow
            }
            $("#poModal").modal('hide');
        },
        calculateTotal(prd_data, pro) {
            let opr_id = this.fields.opr_id;
            let po_id = pro.po_id;
            let error = 0;
            let total_qty = 0;
            let col = 'in_qty'
            if (this.fields.status === 'Out') {
                col = 'out_qty'
            }

            let flag = 0; // 0 = cut
            if (this.fields.opr_id !== '1' && this.fields.status === 'Out') {
                flag = 1;
            }

            if (flag === 1 && pro.in_qty === 0) {
                $.notify("You can't exists In Quantity!", 'error');
                pro.out_qty = 0;
                return;
            }

            let po_qty = 0;
            if (flag === 1) {
                po_qty = this.poCalculation(po_id, col);
            }
            /*if(po_qty > pro.clr_qty){
                pro[col] = 0;
                po_qty = this.poCalculation(po_id, col);
                $.notify("You can't exists Color Quantity!", 'error');
            }*/
            $.each(this.result_data, function (index, floor_data) {
                $.each(floor_data, function (index, lineWise) {
                    $.each(lineWise.value, function (index, val) {
                        if (flag === 1 && (val.in_qty === 0)) {
                            val.out_qty = 0;
                            error = 1;
                        }
                        if (flag === 1) {
                            if (val.po_id === po_id) {
                                val.remaining_qty = val.clr_qty - po_qty;
                            }
                        } else if (opr_id === '1') {
                            val.remaining_qty = val.clr_qty - val[col];
                        }
                        if (val[col] !== '') {
                            total_qty += parseFloat(val[col]);
                        }

                    });
                });
            });

            prd_data[col] = total_qty;

        },
        poCalculation(po_id, col) {
            let po_qty = 0;
            $.each(this.result_data, function (index, floor_data) {
                $.each(floor_data, function (index, lineWise) {
                    $.each(lineWise.value, function (index, val) {
                        if (val.po_id === po_id) {
                            if (val[col] !== '') {
                                po_qty += parseFloat(val[col]);
                            }
                        }
                    });
                });
            });
            return po_qty;
        },
        saveProd() {
            this.errorBag = [];
            this.displayErrorBag = false;

            $('.app-loader').show();
            if(this.fields.status === 'outside_Out')
            {
                axios.post(this.url + '/production-tracking/daily-outside-production', { data: this.outside_production, input: this.fields })
                .then(response => {
                    $('.app-loader').hide();
                    $.notify(response.data.message, response.data.status);
                    if (response.data.status === 'success') {
                        this.dailyProductionLoad();
                    }
                })
                .catch(error => {
                    $('.app-loader').hide();
                    if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                        $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                        setTimeout(() => {
                            window.location.replace(`${window.location.origin}/login`);
                        }, 3000);
                    }

                    if (error && error.response && error.response.status == 422) {
                        let x = error.response.data.messages;

                        x.forEach(function (y) {
                            $.notify(y, "error");
                        });
                        // console.log(error.response.data.messages);
                    }
                });
            }else{
                axios.post(this.url + '/production-tracking/daily-production', { data: this.result_data, input: this.fields })
                .then(response => {
                    $('.app-loader').hide();
                    $.notify(response.data.message, response.data.type);
                    if (response.data.type === 'success') {
                        this.dailyProductionLoad();
                    }
                })
                .catch(error => {
                    $('.app-loader').hide();
                    if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                        $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                        setTimeout(() => {
                            window.location.replace(`${window.location.origin}/login`);
                        }, 3000);
                    }

                    if (error && error.response && error.response.data && error.response.data.message) {
                        $.notify(error.response.data.message, error.response.data.status ?? "error");
                    }

                    if (error && error.response && error.response.status == 400 && error.response.data.data && error.response.data.data.length > 0) {
                        this.errorBag = error.response.data.data;
                        $.notify(error.response.data.message, "error");
                    }

                    if (error && error.response && error.response.status == 422) {
                        let x = error.response.data.messages;

                        x.forEach(function (y) {
                            $.notify(y, "error");
                        });
                        // console.log(error.response.data.messages);
                    }
                });
            }

        },
        checkLineLoading(prd_data, po_id, production_id, fkey, lkey, pokey) {
            this.show_line_target = {
                'fkey': fkey,
                'lkey': lkey,
                'pokey': pokey,
            };
            this.lineLoadingLoader = true;
            this.line_loading = [];
            // console.log(prd_data.line_loading_plan_target);
            this.selected_target = prd_data.line_loading_plan_target;
            $("#addNewItemModal").modal('show');
            axios.get(this.url + '/production-tracking/production-line-loading-check', {
                params: {
                    po_id: po_id,
                    production_id: production_id
                }
            })
                .then(response => {
                    if (response.data.type === 'success') {
                        this.line_loading = response.data.value;
                        this.lineLoadingLoader = false;
                    } else {
                        $.notify(response.data.message, response.data.type)
                    }

                })

        },
        targetOkModal() {
            let total = 0;
            $.each(this.selected_target, function (index, val) {
                total += parseInt(val.plan_target);
            });
            let d = this.show_line_target;
            this.result_data[d.fkey][d.lkey].value[d.pokey].total_plan_target = total;
            this.result_data[d.fkey][d.lkey].value[d.pokey].line_loading_plan_target = this.selected_target;
            $("#addNewItemModal").modal('hide');
        },
        sizeQtyCalculation(prd_data, pro) {
            // console.log(this.fields.status);
            this.currentIndex = pro;
            this.po_size = pro.po_size;
            this.productionData = prd_data;

            this.totalQtyCalculate();
            $("#sizeQtyDialog").modal("show");
            // axios.post(this.url+'/production-tracking/daily-production-size-qty', {po_id:pro.po_id})
            //     .then(response => {
            //          console.log(response.data);
            //          this.po_size = response.data.poSizeKey;
            //         $("#sizeQtyDialog").modal("show");
            //     });
        },
        totalQtyCalculate() {
            this.totalOutputQty = Object.values(this.po_size).reduce((total, size) => parseInt(total) + parseInt(size.output_qty ? size.output_qty : 0), 0);
            this.fields.status == 'Out' ? this.currentIndex.out_qty = this.totalOutputQty : this.currentIndex.in_qty = this.totalOutputQty;
            // this.calculateTotal(this.productionData,this.currentIndex);
            this.currentIndex.po_status = this.fields.status == 'Out' ? this.currentIndex.out_qty > 0 ? '1' : '0' : this.currentIndex.in_qty > 0 ? '1' : '0';
            this.fields.status == 'Out' ? this.currentIndex.wp = this.currentIndex.wpInQty - this.totalOutputQty : this.currentIndex.wp = this.totalOutputQty - this.currentIndex.out_qty;
            this.productionData['in_qty'] = Object.values(this.productionData.value).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.in_qty) && value.in_qty != null && value.in_qty != "" ? value.in_qty : 0), 0);
            this.productionData['out_qty'] = Object.values(this.productionData.value).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.out_qty) && value.out_qty != null && value.out_qty != "" ? value.out_qty : 0), 0);

        },
        sizeQtyStatus(prd_data, pro) {
            // console.log(prd_data, pro)
            this.currentIndex = pro;
            this.productionData = prd_data;
            // this.calculateTotal(this.productionData,this.currentIndex);
            pro.po_status = this.fields.status == 'Out' ? pro.out_qty > 0 ? '2' : '0' : pro.in_qty > 0 ? '2' : '0';
            this.fields.status == 'Out' ? pro.wp = pro.wpInQty - pro.out_qty : pro.wp = pro.in_qty - pro.out_qty;
            this.productionData['in_qty'] = Object.values(this.productionData.value).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.in_qty) && value.in_qty != null && value.in_qty != "" ? value.in_qty : 0), 0);
            this.productionData['out_qty'] = Object.values(this.productionData.value).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.out_qty) && value.out_qty != null && value.out_qty != "" ? value.out_qty : 0), 0);

        },
        outStatus(status, data, lineId) {
            // console.log(status, data, lineId);
            if (confirm("Are you sure?")) {
                var statusMode = this.fields.status;
                var opr_id = this.fields.opr_id;
                var productionDate = this.fields.production_date;

                axios.post(this.url + '/production-tracking/out-status-change', { productionDate: productionDate, statusMode: statusMode, opr_id: opr_id, po_id: data.po_id, clr_id: data.clr_id, clr_qty: data.clr_qty, stl_id: data.stl_id, order_id: data.order_id, hr_unit_id: data.hr_unit_id, prod_unit_id: data.prod_unit_id, status: status, line_id: lineId })
                    .then(response => {
                        data.out_status = parseInt(status);
                    })
                    .catch(error => {
                        // console.log(error.response.status)
                        if (error && error.response && (error.response.status == 400)) {
                            $.notify(error.response.data, "error");
                        }
                        if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                            $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                            setTimeout(() => {
                                window.location.replace(`${window.location.origin}/login`);
                            }, 3000);
                        }
                    });
            }
        },
        floorWiseTotalIn(tar_data) {
            return Object.values(tar_data).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.in_qty) && value.in_qty != null && value.in_qty != "" ? value.in_qty : 0), 0);
        },
        floorWiseTotalOut(tar_data) {
            return Object.values(tar_data).reduce((total, value) => parseInt(total) + parseInt(!isNaN(value.out_qty) && value.out_qty != null && value.out_qty != "" ? value.out_qty : 0), 0);
        },
        showHourlyOutput(data, floor, line, isLast, outputUpdateKeyMap, prevQty) {
            // console.log(data);
            // console.log(outputUpdateKeyMap)
            this.targetFloorKey = outputUpdateKeyMap.floor_key
            this.targetLineKey = outputUpdateKeyMap.line_key
            this.firstOperandQty = prevQty

            this.autoSaveFlag = false;
            if (data.id === '') {
                this.autoSaveFlag = true;
            }
            this.hourlyOutputLoading = true;
            // let obj = { data: this.result_data, input: this.fields };
            // console.log(data, floor, line, isLast)
            this.hourlyModalData.daily_production_id = data.id;
            this.hourlyModalData.production_date = this.fields.production_date;
            this.hourlyModalData.hr_line_id = line.id;

            this.floor = null;
            this.line = {};
            this.displayHourlyOutputTable = false;
            this.hourlyOutputData = [];
            this.isLast = isLast;
            let dailyProduction = {};
            let resultDataValues = Object.values(this.result_data);
            let mapTreminator = false;
            resultDataValues.map(resultData => {
                if (mapTreminator) {
                    return;
                }
                let resDataVal = Object.values(resultData);
                resDataVal.map((res, keys) => {
                    if (mapTreminator) {
                        return;
                    }
                    if (res.value.length > 0) {
                        let value = Object.values(res.value)
                        let index = value.findIndex(v => {
                            // console.log(v);
                            // console.log(data);
                            return v.po_id == data.po_id && v.pt_daily_line_target_id == data.pt_daily_line_target_id;
                        })

                        if (index != -1) {
                            dailyProduction = {
                                ...value[index],
                                prod_qty: resDataVal[keys].out_qty,
                                pt_daily_line_target_id: resDataVal[keys].id,
                                status: this.fields.status,
                                prod_date: resDataVal[keys].production_date,
                                prod_unit_id: resDataVal[keys].hr_unit_id,
                            }
                            mapTreminator = true;
                        }
                    }
                });
            })

            // console.log(dailyProduction);
            let dataToBeSent = { daily_production_id: data.id }
            if (data.id == null || data.id == "") {
                dataToBeSent = {
                    ...dataToBeSent,
                    daily_production: dailyProduction,
                    input: this.fields
                }
            }
            axios
                .post(this.url + '/production-tracking/hourly-production-outputs', dataToBeSent)
                .then(response => {
                    this.displayHourlyOutputTable = true;
                    if (response.data.type == 'success') {
                        this.hourlyModalData.daily_production_id = response.data.data.daily_production_id;
                        this.hourlyOutputData = response.data.value.hourly_outputs;
                        let hour = parseFloat(response.data.value.target.hour);
                        let targetQty = parseFloat(response.data.value.target.target_qty);
                        let targetPerHour = targetQty / hour;
                        this.hourlyTarget = Math.ceil(targetPerHour);
                        this.hourOutputTotal = response.data.data.daily_production.prod_qty;

                        // console.log('dfasdf');
                        // find selected unit index
                        let unitIndex = this.attributes.units.findIndex(unit => {
                            return unit.hr_unit_id == this.fields.unit_id
                        });
                        // console.log("unit index: " + unitIndex);

                        let operationIndex = this.attributes.operation_types.findIndex(operation => {
                            return operation.opr_id == this.fields.opr_id;
                        });

                        // console.log("operation index: " + operationIndex);
                        if (unitIndex != -1) {
                            this.hourlyOutputHeadingData.unit = this.attributes.units[unitIndex].hr_unit_name;
                        }

                        if (operationIndex != -1) {
                            this.hourlyOutputHeadingData.operation = this.attributes.operation_types[operationIndex].opr_name;
                        }

                        this.hourlyOutputHeadingData.current_date = this.attributes.current_date;
                        this.hourlyOutputHeadingData.production_date = this.fields.production_date;
                        this.hourlyOutputHeadingData.floor = this.attributes.floors[parseInt(response.data.value.target.hr_floor_id)];
                        this.hourlyOutputHeadingData.line = line.name;
                        this.hourlyOutputHeadingData.per_hour_target = this.hourlyTarget;
                        this.hourlyOutputHeadingData.stl_no = data.stl_no;
                        this.hourlyOutputHeadingData.order_code = data.order_code;
                        this.hourlyOutputHeadingData.po_no = data.po_no;
                        this.hourlyOutputHeadingData.clr_name = data.clr_name;
                        this.hourlyOutputHeadingData.clr_qty = data.clr_qty;
                        this.hourlyOutputHeadingData.in_qty = data.in_qty;
                        // console.log(this.hourlyOutputHeadingData);
                        // this.po_loading = false;
                        this.outputUpdateKeyMap = outputUpdateKeyMap;
                        this.hourlyOutputLoading = false;
                        $("#hourlyOutputModal").modal('show');
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {
                    this.hourlyOutputLoading = false;
                    $("#hourlyOutputModal").modal('hide');
                    // console.log(error);
                    if (error && error.response && error.response.status == 500) {
                        $.notify(error.response.data.message);
                    }

                    if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                        $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                        setTimeout(() => {
                            window.location.replace(`${window.location.origin}/login`);
                        }, 3000);
                    }
                });
        },
        closeHourlyOutputModal() {

            this.displayHourlyOutputTable = false;
            let daily_production_id = this.hourlyModalData.daily_production_id;
            this.hourlyOutputData = [];
            this.hourlyTarget = 0;
            this.isLast = false;
            this.hourlyModalData = {}
            this.floor = null;
            this.line = {};
            this.hourlyOutputHeadingData = {};

            axios
                .get(`/production-tracking/daily-production/${daily_production_id}`)
                .then(response => {

                    // console.log("floor:"+this.targetFloorKey);
                    // console.log("line:" + this.targetLineKey);
                    // console.log("--------------");

                    let firstOperandQty = this.firstOperandQty;

                    let floor = parseInt(this.targetFloorKey);
                    let line = parseInt(this.targetLineKey);

                    let floorTotalRef = this.$refs[`floorTotal_${floor}`];
                    let lineTotalRef = this.$refs[`lineTotal_${line}`];

                    if (floorTotalRef != undefined && floorTotalRef.length > 0) {
                        let floorTotalValue = parseInt(floorTotalRef[0].getAttribute('data-ref-value'));
                        let floorTotalNewValue = floorTotalValue - firstOperandQty + parseInt(response.data.prod_qty);

                        floorTotalRef[0].innerHTML = floorTotalNewValue;
                        floorTotalRef[0].setAttribute('data-ref-value', floorTotalNewValue);
                    }

                    if (lineTotalRef != undefined && lineTotalRef.length > 0) {
                        let lineTotalValue = parseInt(lineTotalRef[0].getAttribute('data-ref-value'));
                        let lineTotalNewValue = lineTotalValue - firstOperandQty + parseInt(response.data.prod_qty);

                        lineTotalRef[0].innerHTML = lineTotalNewValue
                        lineTotalRef[0].setAttribute('data-ref-value', lineTotalNewValue)
                    }

                    // console.log(floorTotalRef[0].getAttribute('data-ref-value'));
                    // console.log(lineTotalRef[0].getAttribute('data-ref-value'));
                    // console.log(this.firstOperandQty)
                    // console.log("--------------");
                    // console.log(floorTotalNewValue);
                    // console.log(lineTotalNewValue);

                    this.result_data[this.outputUpdateKeyMap.floor_key][this.outputUpdateKeyMap.line_key].value[this.outputUpdateKeyMap.daily_production_key].out_qty = response.data.prod_qty;
                    if (this.autoSaveFlag === true) {
                        this.result_data[this.outputUpdateKeyMap.floor_key][this.outputUpdateKeyMap.line_key].value[this.outputUpdateKeyMap.daily_production_key].id = daily_production_id;
                    }

                    this.outputUpdateKeyMap = {};
                })
                .catch(error => {
                    if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                        $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                        setTimeout(() => {
                            window.location.replace(`${window.location.origin}/login`);
                        }, 3000);
                    }
                });

            /*if(this.autoSaveFlag === true){
                this.dailyProductionLoad();
            }else{
                this.displayHourlyOutputTable = false;
                let daily_production_id = this.hourlyModalData.daily_production_id;
                this.hourlyOutputData = [];
                this.hourlyTarget = 0;
                this.isLast = false;
                this.hourlyModalData = {}
                this.floor = null;
                this.line = {};
                this.hourlyOutputHeadingData = {};

                axios.get(`/production-tracking/daily-production/${daily_production_id}`)
                    .then(response => {
                        this.result_data[this.outputUpdateKeyMap.floor_key][this.outputUpdateKeyMap.line_key].value[this.outputUpdateKeyMap.daily_production_key].out_qty = response.data.prod_qty;
                        this.result_data[this.outputUpdateKeyMap.floor_key][this.outputUpdateKeyMap.line_key].value[this.outputUpdateKeyMap.daily_production_key].id = daily_production_id;

                        this.outputUpdateKeyMap = {};
                    });
            }*/


        },
        updateLineTotal(prd_data)
        {
            prd_data.out_qty = prd_data.value.reduce((total,val) => parseInt(total) + parseInt(val.out_qty||0),0);
        },
        checkAll()
        {
            this.checkAllPo = !this.checkAllPo;
            if(this.checkAllPo)
            {
                this.outSideSelectedPo = [...this.outSidePoList];
            }else{
                this.outSideSelectedPo = [];
            }
        },
        confirmSelectedPo()
        {
            if(this.outSideSelectedPo.length > 0)
            {
                this.outside_production = [...this.outside_production,...this.outSideSelectedPo];
                this.outSidePoModal = false;
            }else{
                $.notify('Please select at least one PO','error');
            }
        },
        showPOList()
        {
            this.checkAllPo = false;
            this.outSidePoLoader = false;
            this.outSidePoModal = true;
            this.outSidePoList = [];
            this.outSideSelectedPo = [];
            this.searchParams = {
                po:'',
                order:'',
                style:'',
                date:''
            };
        },
        focusNext(event) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);
            if (index < inputs.length) {
                    inputs[index + 1].focus();
            }
        },

        searchPO()
        {

            if(this.searchParams.po.length > 0 || this.searchParams.order.length > 0 || this.searchParams.style.length > 0)
            {
                this.outSidePoLoader = true;
                axios
                .post(this.url + '/production-tracking/daily-production-po', { input: this.fields, search: this.searchParams })
                .then(response => {
                    if (response.data.type === 'success') {
                        this.outSidePoList = response.data.value;
                        if(this.outside_production.length > 0)
                        {
                            const poIds = this.outside_production.map(item => parseInt(item.po_id));
                            this.outSidePoList = this.outSidePoList.filter(item => !poIds.includes(parseInt(item.po_id)));
                        }
                        this.outSidePoLoader = false;
                    } else {
                        this.outSidePoLoader = false;
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {

                    this.outSidePoLoader = false;
                    if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                        $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                        setTimeout(() => {
                            window.location.replace(`${window.location.origin}/login`);
                        }, 3000);
                    }
                });
            }
        }

    }
}
</script>
<style scoped>
.modal-open .apps-modal .modal-dialog {
    max-width: 89%;
    left: 140px;
}

.add-new-line {
    padding-top: 4px !important;
}

.prod-relative {
    position: relative;
}

.prod-relative button {
    position: absolute;
    left: -8px;
    top: 7px;
    color: #089bab;
    cursor: pointer;
}

.table-quick thead tr th {
    position: sticky;
    top: 0;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
}

.auto_fixed_sec {
    position: sticky;
    top: 45px;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
    background: #f9f9f9;
    z-index: 2;
    border-bottom: 1px solid #ccc;
}

.cost_making {
    height: calc(100vh - 305px);
    overflow: auto;
}

th {
    white-space: nowrap !important;
}

td {
    white-space: nowrap !important;
}

.flex-space-between {
    display: flex;
    justify-content: space-between;
}

.flex-space-between>span {
    line-height: 31px;
}
.sticky-head2{
    position: sticky;
    top: 30px;
    background: white;
    z-index: 999;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    background: white;
    z-index: 999;
}
@media print {
    .pagebreak {
        page-break-before: always !important;
    }
}</style>

