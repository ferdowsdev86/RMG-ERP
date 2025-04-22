<template>
    <div>
        <div class="breadcrumbs ace-save-state  top-nav-btn top-nav-adjust" id="breadcrumbs">
            <button type="button" @click="addItem" class="btn btn-primary btn-sm text-white"><i class="las la-plus-circle"></i> Add New</button>
        </div>
        <div class="row">

            <div class="col-sm-12">
                <div class="panel panel-info">
                    <div class="panel-body color-list">
                        <DataTable
                            :dataUrl="dataUrl"
                            :columns="columns"
                            ref="inside"
                            :exports="exports"
                            @clicked="operationModal"
                        />
                </div>
                </div>
            </div>

            <div id="right_modal_item" v-if="entryModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:98% !important;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <a class="view prev_btn-job" @click="closeModal" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalType }} Operation Breakdown</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" style="padding-top: 0; padding: 5px 5px 5px;">
                            <form id="sampleModal">
                                <div class="modal-body" style="padding: 10px 0 0 0;">
                                    <div class="container-fluid pt-3 pl-10 pr-10">
                                        <div class="row" v-if="loader2">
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
                                        <div v-else class="row" >
                                            <!-- <div class="row"> -->
                                                <div class="col-2">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <v-select class="select-data" id="unit" v-model="fields.hr_unit_id"
                                                            :options="hr_units" label="hr_unit_short_name"
                                                            :reduce="(unit) => unit.hr_unit_id" @input="onUnitChange" placeholder="Select Unit Name">
                                                        </v-select>
                                                        <label for="unit">Unit Name</label>
                                                    </div>
                                                </div>
                                                <div class="col-2">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <v-select class="select-data" id="buyer" v-model="fields.buyer_id"
                                                            :options="buyers" label="b_name"
                                                            :reduce="(buyer) => buyer.b_id" placeholder="Select Buyer Name">
                                                        </v-select>
                                                        <label for="buyer">Buyer</label>
                                                    </div>
                                                </div>
                                                <div class="col-2">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <v-select class="select-data" id="style_id" v-model="fields.style_id"
                                                            :options="styles" label="stl_no"
                                                            :reduce="(style) => style.stl_id" placeholder="Select Style Name">
                                                        </v-select>
                                                        <label for="style_id">Style</label>
                                                    </div>
                                                </div>
                                                <div class="col-2">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <v-select class="select-data" id="line_id" v-model="fields.line_id"
                                                            :options="lines" label="line_name"
                                                            :reduce="(line) => line.line_id" placeholder="Select Line Name">
                                                        </v-select>
                                                        <label for="line_id">Line No</label>
                                                    </div>
                                                </div>
                                                <div class="col-1">
                                                    <div class="form-group has-required has-float-label mb-4">
                                                        <input type="number" v-model="fields.order_qty" class="form-control"
                                                            id="order_qty" placeholder="Order QTY" />
                                                        <label for="order_qty">Order QTY</label>
                                                    </div>
                                                </div>
                                                <div class="col-1">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <input type="number" v-model="fields.efficiency" class="form-control text-center"
                                                            id="efficiency" placeholder="Efficiency %" />
                                                        <label for="efficiency">Efficiency %</label>
                                                    </div>
                                                </div>
                                                <!-- <div class="col-1">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <input type="number" v-model="fields.manpower" class="form-control text-center"
                                                        id="total_manpower" placeholder="Total Manpower" />
                                                        <label for="total_manpower">Manpower</label>
                                                    </div>
                                                </div> -->
                                                <div class="col-1">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <input type="number" v-model="fields.planed_working_hour" class="form-control text-center"
                                                        id="planed_working_hour" placeholder="Planed Working Hour" />
                                                        <label for="planed_working_hour">P.Working Hour</label>
                                                    </div>
                                                </div>
                                                 <div class="col-1">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <!-- <input type="number" v-model="fields.manpower" class="form-control text-center"
                                                        id="total_manpower" placeholder="Total Manpower" />
                                                        <label for="total_manpower">Manpower</label> -->
                                                    </div>
                                                </div>


                                                <!-- First Line End and 2nd start  -->

                                                <div class="col-1" style="padding: 3px;margin: 0px;">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <input type="number" v-model="fields.target_100_ef_10_hrs" class="form-control text-center"
                                                        id="target_100_ef_10_hrs" readonly placeholder="T.100% Ef" title="TARGET 100% EFFICIENFY (10 HRS)"/>
                                                        <label for="target_100_ef_10_hrs" title="TARGET 100% EFFICIENFY (10 HRS)">T.100% Ef</label>
                                                    </div>
                                                </div>

                                                <div class="col-1" style="padding: 3px;margin: 0px;">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <input type="number" v-model="fields.target_75_ef_10_hrs" class="form-control text-center"
                                                        id="target_75_ef_10_hrs" readonly placeholder="T.75% Ef" title="TARGET 75% EFFICIENFY (10 HRS)"/>
                                                        <label for="target_75_ef_10_hrs" title="TARGET 75% EFFICIENFY (10 HRS)">T.75% Ef</label>
                                                    </div>
                                                </div>

                                                <div class="col-1" style="padding: 3px;margin: 0px;">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <input type="number" v-model="fields.target_75_ef_1_hrs" class="form-control text-center"
                                                        id="target_75_ef_1_hrs" readonly placeholder="T.75% Ef.1H" title="TARGET 75% EFFICIENFY (01 HRS)"/>
                                                        <label for="target_75_ef_1_hrs" title="TARGET 75% EFFICIENFY (01 HRS)">T.75% Ef. 1H</label>
                                                    </div>
                                                </div>
                                                <div class="col-1" style="padding: 3px;margin: 0px;">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <input type="number" v-model="fields.no_of_operator" class="form-control text-center"
                                                        id="no_of_operator" readonly placeholder="Operator(Planed)" title="NO OF OPERATOR (PLANED)"/>
                                                        <label for="no_of_operator" title="NO OF OPERATOR (PLANED)">Operator</label>
                                                    </div>
                                                </div>

                                                <div class="col-1" style="padding: 3px;margin: 0px;">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <input type="number" v-model="fields.no_of_helper" class="form-control text-center"
                                                        id="no_of_helper" readonly placeholder="Helper(Planed)" title="NO OF HELPER (PLANED)"/>
                                                        <label for="no_of_helper" title="NO OF HELPER (PLANED)">Helper</label>
                                                    </div>
                                                </div>
                                                <div class="col-1" style="padding: 3px;margin: 0px;">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <input type="number" v-model="fields.total_manpower" class="form-control text-center"
                                                        id="total_manpower" readonly placeholder="Total Manpower" title="TOTAL MANPOWER"/>
                                                        <label for="total_manpower" title="TOTAL MANPOWER">T Manpower</label>
                                                    </div>
                                                </div>
                                                <div class="col-1" style="padding: 3px;margin: 0px;">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <input type="number" v-model="fields.machine_smv" class="form-control text-center"
                                                        id="machine_smv" readonly placeholder="Machine SMV" title="MACHINE SMV"/>
                                                        <label for="machine_smv" title="MACHINE SMV">Machine SMV</label>
                                                    </div>
                                                </div>

                                                <div class="col-1" style="padding: 3px;margin: 0px;">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <input type="number" v-model="fields.manual_smv" class="form-control text-center"
                                                        id="manual_smv" readonly placeholder="Manual SMV" title="MANUAL SMV"/>
                                                        <label for="manual_smv" title="MACHINE SMV">MANUAL SMV</label>
                                                    </div>
                                                </div>

                                                <div class="col-1" style="padding: 3px;margin: 0px;">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <input type="number" v-model="fields.total_smv" class="form-control text-center"
                                                        id="total_smv" readonly placeholder="Manual SMV" title="TOTAL SMV"/>
                                                        <label for="total_smv" title="TOTAL SMV">Total SMV</label>
                                                    </div>
                                                </div>
                                                <div class="col-1" style="padding: 3px;margin: 0px;">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <input type="number" v-model="fields.planed_Target" class="form-control text-center"
                                                        id="planed_Target" readonly placeholder="P Target" title="PLANED TARGET"/>
                                                        <label for="planed_Target" title="PLANED TARGET">P Target </label>
                                                    </div>
                                                </div>
                                                <div class="col-1" style="padding: 3px;margin: 0px;">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <input type="number" v-model="fields.pitch_time" class="form-control text-center"
                                                        id="pitch_time" readonly placeholder="Pitch Time" title="PITCH TIME"/>
                                                        <label for="pitch_time" title="PITCH TIME">Pitch Time </label>
                                                    </div>
                                                </div>





                                                <div class="col-12 p-0 " style="margin-top: -6px;border-top: 1px solid #eee;">
                                                    <!-- <hr> -->
                                                </div>
                                                <div class="col-12">
                                                    <div class="col-4" style="padding: 5px;">
                                                        <div class="form-group has-required has-float-label d-flex align-items-center" style="padding: 0px;">
                                                            <v-select
                                                                class="select-data flex-grow-1"
                                                                id="part"
                                                                v-model="part_ids"
                                                                :options="operationPartList"
                                                                label="name"
                                                                :reduce="(operationPart) => operationPart.id"
                                                                placeholder="Select Part Name"
                                                                @input="onPartNameChange"
                                                            ></v-select>
                                                            <!-- Add Button -->
                                                            <!-- <button type="button" class="btn btn-primary btn-sm text-white"   @click="openModal">
                                                                <i data-v-918f0c9c="" class="las la-plus-circle"></i> Add
                                                            </button> -->
                                                            <label for="part" class="ml-2">Part Name</label>
                                                        </div>
                                                    </div>
                                                    <!-- <button type="button" class="btn btn-primary btn-sm text-white"   @click="addOperationLists">
                                                            <i data-v-918f0c9c="" class="las la-plus-circle"></i> Add
                                                    </button> -->
                                                    <table data-v-1ac5d90f="" class="table table-bordered">
                                                            <tbody data-v-1ac5d90f="">
                                                                <tr data-v-1ac5d90f="" class="bg-primary">
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">SL.NO</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">Attachment</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">Operation</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">MC</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">S.M.V</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">TGT./HR.</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">TML</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">AML</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">OP</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">HP</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 2%;">Pressure Foots</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 2%;">Folder</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 5%;">Remarks</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">Tack time</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">Action</td>
                                                                </tr>
                                                                <template v-for="(opPart, i) in fields.operationLists">
                                                                    <template v-for="(op, ii) in opPart.operation">
                                                                        <tr>
                                                                            <!-- <td v-if="ii === 0" :rowspan="opPart.operation.length" style="text-align:center;">
                                                                                {{ i1+1 }}
                                                                            </td> -->
                                                                            <td style="text-align:center;">
                                                                                {{ op.sl }}

                                                                            </td>
                                                                            <td v-if="ii === 0" :rowspan="opPart.operation.length" style="text-align:center;">
                                                                                {{ opPart.name }}
                                                                            </td>
                                                                            <td style="text-align:center;">
                                                                                {{ op.operation_name }}
                                                                            </td>
                                                                            <td style="text-align:center;">
                                                                                {{ op.machine_short_name }}
                                                                            </td>
                                                                            <td style="text-align:center;">
                                                                                {{ op.smv }}
                                                                                <input type="hidden" :id="`reason_for_updating_${i}`" class="form-control" style="width:100%;" v-model="op.smv"/>
                                                                            </td>

                                                                            <td style="text-align:center;">
                                                                                {{ op.tgt_hr || 0 }}
                                                                                <input type="hidden" :id="`reason_for_updating_${i}`" class="form-control" style="width:100%;" v-model="op.tgt_hr"/>
                                                                            </td>
                                                                            <td style="text-align:center;">
                                                                                {{ op.tml || 0 }}
                                                                                <input type="hidden" :id="`reason_for_updating_${i}`" class="form-control" style="width:100%;" v-model="op.tml"/>
                                                                            </td>
                                                                            <td style="text-align:center;">
                                                                                <input type="text" :id="`reason_for_updating_${i}`" class="form-control" style="width:100%;" v-model="op.aml"/>
                                                                            </td>
                                                                            <td style="text-align:center;">
                                                                                <input type="text" :id="`reason_for_updating_${i}`" class="form-control" @input="allcalcation()" style="width:100%;" v-model="op.op"/>
                                                                            </td>
                                                                            <td style="text-align:center;">
                                                                                <input type="text" :id="`reason_for_updating_${i}`" class="form-control" @input="allcalcation()" style="width:100%;" v-model="op.hp"/>
                                                                            </td>
                                                                            <td style="text-align:center;">
                                                                                <input type="text" :id="`reason_for_updating_${i}`" class="form-control" style="width:100%;" v-model="op.pressure_foots"/>
                                                                            </td>
                                                                            <td style="text-align:center;">
                                                                                <input type="text" :id="`reason_for_updating_${i}`" class="form-control" style="width:100%;" v-model="op.folder"/>
                                                                            </td>
                                                                            <td style="text-align:center;">
                                                                                <input type="text" :id="`reason_for_updating_${i}`" class="form-control" style="width:100%;" v-model="op.remarks"/>
                                                                            </td>
                                                                            <td style="text-align:center;">
                                                                                {{ op.tack_time }}
                                                                                <input type="hidden" :id="`reason_for_updating_${i}`" class="form-control" style="width:100%;" v-model="op.tack_time"/>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <button type="button" data-toggle="tooltip"
                                                                                    data-placement="top" title="Remove"
                                                                                    data-original-title="Remove"
                                                                                    class="btn btn-xs btn-danger text-white" @click="
                                                                                        removeRow(
                                                                                            ii
                                                                                        )
                                                                                    ">
                                                                                    <i class="ace-icon fa fa-trash">
                                                                                    </i>
                                                                                </button>
                                                                            </td>
                                                                        </tr>

                                                                    </template>
                                                                </template>
                                                                <tr>
                                                                    <th colspan="4" style="text-align:right;"> Total: </th>
                                                                    <th style="text-align:center;"> {{totalSmv(operationListsFilter).toFixed(2) }}</th>
                                                                    <th style="text-align:center;"> {{totalTGTHR(operationListsFilter).toFixed(2) }}</th>
                                                                    <th style="text-align:center;"> {{totalTML(operationListsFilter).toFixed(2) }} </th>
                                                                    <th style="text-align:center;"> {{totalAML(operationListsFilter).toFixed(2) }}</th>
                                                                    <th style="text-align:center;"> {{totalOP(operationListsFilter).toFixed(2) }}</th>
                                                                    <th style="text-align:center;"> {{totalHP(operationListsFilter).toFixed(2) }}</th>
                                                                    <th colspan="3" style="text-align:center;"> </th>
                                                                    <th style="text-align:center;"> {{totalTackTime(operationListsFilter).toFixed(2) }}</th>
                                                                </tr>

                                                                <tr v-show="!fields.operationLists.length">
                                                                    <td
                                                                        colspan="14"
                                                                        class="text-center"
                                                                    >
                                                                        No Records
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="closeModal"><i class="las la-times"></i> Close</button>
                                    <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="modalType === 'Add' ? save() : update()">
                                    <i class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}
                                </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>





            <div id="right_modal_item" v-if="entryModalPartName" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:50% !important;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <a class="view prev_btn-job" @click="closePartsModal" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalType }} Operation Breakdown</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" style="padding-top: 0;">
                            <form id="sampleModal">
                                <div class="modal-body" style="padding: 10px 0 0 0;">
                                    <div class="container-fluid pt-3 pl-10 pr-10">
                                        <div class="row" v-if="loader2">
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
                                        <div v-else class="row" >
                                            <div class="col-12">
                                                <div class="form-group has-required has-float-label ">
                                                    <input type="text" v-model="pFields.name" class="form-control" id="part_name" placeholder="Part Name" />
                                                    <label for="part_name">Part Name</label>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="closePartsModal"><i class="las la-times"></i> Close</button>
                                    <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="saveParts()">
                                    <i class="las la-check"></i> Save
                                </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <ViewModal v-if="viewModal" :item="viewData" @hideModal="viewModal = false" />
        </div><!-- /.page-content -->
    </div>
</template>

<script>
import Pagination from '../../Pagination.vue';
import DataTable from '@/components/DataTable.vue';
import ViewModal from './ViewModal.vue';
import { forEach } from 'lodash';
export default {
name: "OperationsBreakdown",
components: { ViewModal,Pagination,DataTable },
data() {
    return {
        url: window.location.origin,
        loading: true,
        viewModal: false,
        entryModal: false,
        operation: false,
        po_loading: false,
        isModalVisible: false,
        entryModalPartName: false,
        modalType:'Add',
        modalTitle:'',
        tableData:[],
        operationData:[],
        select_employee:[],
        urldata:"",
        query: {
            employee_id: "",
            name: "",
            contact_no: "",
            designation_id:"",
            unit_id:"",
            from_date: "",
            to_date: "",
            line_no:"",
            grade_id: "",
            pg_id:'',
            line_id:''
        },
        pagination: {
            current_page: 1
        },
        limit:25,
        per_page_data:[5, 10, 15, 25, 50, 100, 1000, 10000, "All"],
        machineList:[],
        operationList:[],
        operationPartList:[],
        hr_units:[],
        lines:[],
        styles:[],
        buyers:[],
        part_ids:'',
        PartLists:[],
        unit_id:'',
        operationListsFilter:[],

        operations:[],
        designations:[],
        proposedDesignations:[],
        employees:[],
        new_employees:[],
        views:true,
        edits:true,
        hr_units:[],
        viewData:{},
        loader:false,
        loader2:false,
        pFields:{
            name:'',
        },
        fields:{
            hr_unit_id:'',
            buyer_id:'',
            style_id:'',
            line_id:'',
            order_qty: 0,
            efficiency: 0,
            manpower: 0,
            planed_working_hour: 0,
            target_100_ef_10_hrs:0,
            target_75_ef_10_hrs:0,
            target_75_ef_1_hrs:0,
            no_of_operator:0,
            no_of_helper:0,
            total_manpower:0,
            machine_smv:0,
            manual_smv:0,
            total_smv:0,
            planed_Target:0,
            pitch_time:0,
            operationLists:[{
                operation_id:'',
                part_id:'',
                mc: '',
                smv: 0,
                tgt_hr: 0,
                tml: 0,
                aml: 0,
                op: 0,
                hp: 0,
                pressure_foots: '',
                folder: '',
                tack_time: 0,
                remarks:'',
            }]
        },
        dataUrl: "/industrial_engineering/operation-breakdown-list",
        columns: [
            {
                title: "SL",
                type: "sl",
                key: "sl",
                isVisible: true,
                orderable: true,
                textAlign: 'center',
                width: '2%',

            },
            {
                title: "Unit",
                type: "text",
                key: "unit_name",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'left',
                width: '230px',
            },
            {
                title: "Operation Name",
                type: "text",
                key: "name",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'left',
                width: '90%',
            },
            // {
            //     title: "Sub Operation Name",
            //     type: "text",
            //     key: "operation_id",
            //     isVisible: true,
            //     isFilter: true,
            //     orderable: true,
            //     textAlign: 'left',
            //     width: '200px',
            // },
            // {
            //     title: "Code",
            //     type: "text",
            //     key: "code",
            //     isVisible: true,
            //     isFilter: true,
            //     orderable: true,
            //     textAlign: 'center',
            //     width: '100px',
            // },
            // {
            //     title: "Machine Name",
            //     type: "text",
            //     key: "mc",
            //     isVisible: true,
            //     isFilter: true,
            //     orderable: true,
            //     textAlign: 'left',
            //     width: '100px',
            // },
            // {
            //     title: "SMV",
            //     type: "text",
            //     key: "smv",
            //     isVisible: true,
            //     isFilter: false,
            //     orderable: true,
            //     textAlign: 'center',
            //     width: '100px',
            // },
            // {
            //     title: "P/RATE",
            //     type: "text",
            //     key: "per_rate",
            //     isVisible: true,
            //     isFilter: false,
            //     orderable: true,
            //     textAlign: 'center',
            //     width: '50px',
            // },
            // {
            //     title: "Capacity",
            //     type: "text",
            //     key: "capacity",
            //     isVisible: true,
            //     isFilter: false,
            //     orderable: true,
            //     textAlign: 'center',
            //     width: '50px',
            // },
            // {
            //     title: "SMV WS TIME",
            //     type: "text",
            //     key: "smv_ws_time",
            //     isVisible: true,
            //     isFilter: false,
            //     orderable: true,
            //     textAlign: 'center',
            //     width: '50px',
            // },
            // {
            //     title: "AVG Cycle Time",
            //     type: "text",
            //     key: "avg_cycle_time",
            //     isVisible: true,
            //     isFilter: false,
            //     orderable: true,
            //     textAlign: 'center',
            //     width: '50px',
            // },

            // {
            //     title: "NIT SMV",
            //     type: "text",
            //     key: "nit_smv",
            //     isVisible: true,
            //     isFilter: false,
            //     orderable: true,
            //     textAlign: 'center',
            //     width: '50px',
            // },
            // {
            //     title: "Req",
            //     type: "text",
            //     key: "req_qty",
            //     isVisible: true,
            //     isFilter: false,
            //     orderable: true,
            //     textAlign: 'center',
            //     width: '200px',
            // },

            {
                title: "Action",
                type: "action",
                key: "actions",
                isVisible: true,
                isFilter: false,
                orderable: false,
                textAlign: 'center',
                width: '5%',
                render: row => '<button type="button" class="action-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Action"><i class="las la-cog action-icon-group"></i></button>',
                icon: row => 'ace-icon fa fa-pencil bigger-120',
                actions: [

                        {
                            label: "View",
                            icon: "fa-eye",
                            action: this.views,
                            disabled: row => !this.views
                        }
                    ],
            },
        ],


        exports: {
                csv: "",
                excel: false,
                pdf: "",
                print: false,
            },

        errors:{}
    };
},

mounted() {
    // console.log('hi');
},

created() {
    this.loadAttributes();
},

computed: {

},
methods: {
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/industrial_engineering/operation-breakdown-attributes`)
            .then((response) => {
                if(response.data.type == 'success'){
                    this.attributes = response.data.values;
                    this.machineList = this.attributes.machineList;
                    this.operationList = this.attributes.operationList;
                    this.operationPartList = this.attributes.operationPartList;
                    this.hr_units = this.attributes.hr_units;
                    this.buyers = this.attributes.buyers;
                    // this.lines = this.attributes.lines;
                    this.styles = this.attributes.styles;
                    this.PartLists = this.attributes.PartLists;
                    this.pageLoader = false;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },

        onUnitChange(){
            let unit = this.fields.hr_unit_id;
            this.unit_id = unit;
            this.lines = this.attributes.lines[unit];
        },
        target_100_ef_10_hrs(){
            // =R5*60*R9/R8  =  TOTAL MANPOWER*60*PLANED WORKING HOUR/TOTAL SMV
            let per_smv = (this.fields.planed_working_hour / this.fields.total_smv);
            this.fields.target_100_ef_10_hrs = parseFloat(this.fields.total_manpower * 60 * per_smv).toFixed(2);
        },
        target_75_ef_10_hrs(){
            this.fields.target_75_ef_10_hrs = parseFloat((this.fields.target_100_ef_10_hrs * 75)/100).toFixed(2);
        },
        target_75_ef_1_hrs(){
            this.fields.target_75_ef_1_hrs = parseFloat((this.fields.target_75_ef_10_hrs)/10).toFixed(2);
        },
        total_manpower(){
            this.fields.total_manpower = 0;
            this.fields.total_manpower = parseFloat(this.fields.no_of_operator + this.fields.no_of_helper).toFixed(2);
        },
        pitch_time(){
            this.fields.pitch_time = 0;
            this.fields.pitch_time = parseFloat(this.fields.total_smv/this.fields.total_manpower).toFixed(2);
        },

        onPartNameChange() {
            if (!this.unit_id === undefined || this.unit_id === null) {
                this.fields.operationLists = this.fields.operationLists;
                $.notify('The Unit field is required!', 'error');
                return; // Stop execution
            }

            let unitPartLists = this.PartLists[this.unit_id];
            // this.fields.operationLists = [];
            this.fields.operationLists.push(unitPartLists.parts[this.part_ids]);

            this.fields.operationLists = this.fields.operationLists.filter(op => op.name !== null && op.name !== undefined && op.name !== '');

            // console.log();
            this.fields.operationLists.forEach((operation, index) => {
                operation.id = index + 1;
                operation.name = operation.name;
                // console.log(this.fields.operationLists);
                // console.log(operation);
                operation.operation.forEach((single, index1) => {
                    single.sl = index1 + 1;
                    let tgt_hr = (single.smv > 0) ? (60 / single.smv) : 0;
                    single.tgt_hr = parseFloat(tgt_hr).toFixed(2);
                    let pitchTime = (this.fields.pitch_time > 0) ? this.fields.pitch_time : 0;
                    single.tml = parseFloat((single.smv > 0) ? (single.smv / pitchTime) : 0).toFixed(2);
                    single.op = 0;
                    single.hp = 0;
                    single.aml = 0;
                    let manpower =  parseFloat(single.hp + single.op).toFixed(2);
                    single.tack_time =  parseFloat((manpower > 0) ? (single.smv / manpower) : 0).toFixed(2);
                    this.operationListsFilter.push(single);
                })


            });
        },
        // totalSmv: function (data) {
        //     this.fields.total_smv = 0;
        //     return this.fields.total_smv = data.reduce((i, val) => {
        //         return i + parseFloat(val.smv);
        //     }, 0);
        // },
        totalSmv: function (data) {
            const sum = data.reduce((i, val) => {
                return i + parseFloat(val.smv || 0);
            }, 0);

            this.fields.total_smv = sum;
            return sum;
        },
        totalTGTHR: function (data) {
            return data.reduce((i, val) => {
                return i + parseFloat(val.tgt_hr || 0);
            }, 0);
        },
        totalTML: function (data) {
            return data.reduce((i, val) => {
                return i + parseFloat(val.tml || 0);
            }, 0);
        },
        totalAML: function (data) {
            return data.reduce((i, val) => {
                return i + parseFloat(val.aml || 0);
            }, 0);
        },
        totalOP: function (data) {
            this.fields.op = this.fields.no_of_operator = 0;
            return this.fields.op = this.fields.no_of_operator = data.reduce((i, val) => {
                return i + parseFloat(val.op || 0);
            }, 0);
        },
        totalHP: function (data) {
            this.fields.hp = this.fields.no_of_helper = 0;
            return this.fields.hp = this.fields.no_of_helper = data.reduce((i, val) => {
                return i + parseFloat(val.hp || 0);
            }, 0);
        },
        totalTackTime: function (data) {
            return data.reduce((i, val) => {
                return i + parseFloat(val.tack_time || 0);
            }, 0);
        },

        callAllDataFilter() {
            this.operationListsFilter = [];
            this.fields.operationLists.forEach((operation, index) => {
                operation.id = index + 1;
                operation.name = operation.name;
                operation.operation.forEach((single, index1) => {
                    single.sl = index1 + 1;
                    let tgt_hr = (single.smv > 0) ? (60 / single.smv) : 0;
                    single.tgt_hr = parseFloat(tgt_hr).toFixed(2);
                    let pitchTime = (this.fields.pitch_time > 0) ? this.fields.pitch_time : 1;
                    single.tml = parseFloat((single.smv > 0) ? (single.smv / pitchTime) : 0).toFixed(2);
                    single.op = single.op ?? 0;
                    single.hp = single.hp ?? 0;
                    single.aml = single.aml ?? 0;
                    let manpower =  parseFloat(single.hp + single.op).toFixed(2);
                    single.tack_time =  parseFloat((manpower > 0) ? (single.smv / manpower) : 0).toFixed(2);
                    this.operationListsFilter.push(single);
                })
            });
        },

        allcalcation(){
            console.log();
            this.callAllDataFilter();
            // this.totalSmv(this.operationListsFilter);
            this.totalHP(this.operationListsFilter);
            this.totalOP(this.operationListsFilter);
            this.totalTackTime(this.operationListsFilter);
            this.total_manpower();
            this.pitch_time();
            this.target_100_ef_10_hrs();
            this.target_75_ef_10_hrs();
            this.target_75_ef_1_hrs();

        },






        // <!-- operation_id:'',
        //                                                                 part_id:'',
        //                                                                 mc: '',
        //                                                                 smv: 0,
        //                                                                 tgt_hr: 0,
        //                                                                 tml: 0,
        //                                                                 aml: 0,
        //                                                                 op: 0,
        //                                                                 hp: 0,
        //                                                                 pressure_foots: '',
        //                                                                 folder: '',
        //                                                                 tack_time: 0,
        //                                                                 remarks:'', -->

        // onPartNameChange(){
        //      let findParts = [];
        //     if (this.files.hr_unit_id === undefined || this.files.hr_unit_id === null) {
        //         $.notify('The Unit field is required!', 'error');
        //     } else {
        //          // Unit ID
        //         let unit = this.files.hr_unit_id;
        //         // Get Part List by unit
        //         let unitPartLists = this.PartLists[unit];
        //         // Check if unitPartLists exists
        //         if (unitPartLists && this.part_ids in unitPartLists) {
        //             findParts = unitPartLists[this.part_ids];
        //         } else {
        //             $.notify('No parts found for this unit and part ID.', 'warn');
        //         }
        //     }
        //     console.log(findParts);
        //     alert('s');

        // //    part_ids

        // },
        // target_100_ef_10_hrs:0,
        //     target_75_ef_10_hrs:0,
        //     target_75_ef_1_hrs:0,
        // order_qty: 0,
        //     efficiency: 0,
        //     manpower: 0,
        //     planed_working_hour: 0,
        //     target_100_ef_10_hrs:0,
        //     target_75_ef_10_hrs:0,
        //     target_75_ef_1_hrs:0,
        //     no_of_operator:0,
        //     no_of_helper:0,
        //     total_manpower:0,
        //     machine_smv:0,
        //     manual_smv:0,
        //     total_smv:0,
        //     planed_Target:0,
        //     pitch_time:0,

        handleFileChange(event) {
        this.videoFile = event.target.files[0];
        },
        addNewPart() {
            this.showPartModal = false;
        },
        openModal() {
            this.entryModalPartName = true;
        },
        closePartsModal() {
            this.entryModalPartName = false;
        },

        addOperationLists(){
                this.fields.operationLists.push({
                    operation_id:'',
                    mc: '',
                    smv: '',
                    per_rate: '',
                    capacity: '',
                    smv_ws_time: '',
                    avg_cycle_time: '',
                    reference_style_name: '',
                    nit_smv: '',
                    reference_style_name: '',
                    reason_for_updating: '',
                    remarks:'',
                });
        },
        removeRow(index) {
            if (this.fields.operationLists.length > 1) {
                this.fields.operationLists.splice(index, 1);
                // this.calculateTotalAvgCycle();
                // this. total_machine();
            }
        },
        smvWstime(row){
            // =60*(E14-0.05)
            row.smv_ws_time = 0;
            let smvs = row.smv ? parseFloat(row.smv) : 0;
            row.smv_ws_time = Math.round(60 *(smvs-0.05));
            console.log(smvs);
        },
        calculateAvgCycleTime(row){
            // =M14/60+0.05*100%
            row.nit_smv = 0;
            let avg_cycle_time = row.avg_cycle_time ? parseFloat(row.avg_cycle_time) : 0;
            row.nit_smv = parseFloat((avg_cycle_time / 60) + ((0.05*100)/100)).toFixed(2);


        },
        views(row){
            console.log(row);
            this.viewData = {};
            try {
                axios
                    .get(`operation-breakdown/by-part/${row.part}`)
                    .then((response) => {
                        this.viewData = response.data;
                        this.viewModal = true;
                    });
            } catch (e) {
                console.log(e);
            }
        },


       async exportData() {
        $(".app-loader").show();
        const query = $.param(this.query);
        const limit = this.limit ? this.limit : "All"
        const dataUrl = "/operation-breakdown-list-data?limit="+limit+"&"+ query+'&excel=download';
        await axios
            .get(dataUrl)
            .then((res) => {
                // console.log("res.data.download", res.data.download);
                window.open(res.data.download, '_blank');
                $(".app-loader").hide();
            })
            .catch((err) => {
                console.log(err);
                $(".app-loader").hide();
            });
        },

        getData() {
            this.$refs.inside.filter('', this.query);
        },
        // renderSentCommercial(row) {
        //         return `<a class="text-success" data-type="Order View"
        //              data-toggle="tooltip" data-placement="top" title="Operation Details">
        //                  ${row.noop}
        //             </a>`;
        // },
        operationModal(row){
            axios
                .get("/operation-breakdown-get/" + row.master_id)
                .then((res) => {
                this.operationData = res.data.operationList;
                this.operation = true;
            })
            .catch(err=>{
                console.log(err);
                this.operation = true;
            });

            console.log(row.operation_name)
            // this.buttonType = 'Edit';
        },


        reload() {
            this.query = {
                unit_id:"",
                from_date: "",
                to_date: "",
                line_no:"",
                grade_id: ""

            };
            this.pagination = {
                current_page: 1
            },
            this.limit = 25;
            this.getData();
        },
        setFromDate() {
            if (this.query.from_date) {
                this.query.to_date = this.query.from_date;
            }
        },
        setToDate() {
            if (this.query.from_date === "") {
                $.notify("From date is required", "error");
            } else if (this.query.from_date && this.query.to_date) {
                if (
                    Date.parse(this.query.to_date) <
                    Date.parse(this.query.from_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },





    addItem()
    {
        this.employees = [];
        this.errors={};
        this.editIndex= '';
        this.fields = {
            hr_unit_id:'',
            buyer_id:'',
            style_id:'',
            line_id:'',
            order_qty: 0,
            efficiency: 0,
            manpower: 0,
            planed_working_hour: 0,
            target_100_ef_10_hrs:0,
            target_75_ef_10_hrs:0,
            target_75_ef_1_hrs:0,
            no_of_operator:0,
            no_of_helper:0,
            total_manpower:0,
            machine_smv:0,
            manual_smv:0,
            total_smv:0,
            planed_Target:0,
            pitch_time:0,
            operationLists:[{
                operation_id:'',
                part_id:'',
                mc: '',
                smv: 0,
                tgt_hr: 0,
                tml: 0,
                aml: 0,
                op: 0,
                hp: 0,
                pressure_foots: '',
                folder: '',
                tack_time: 0,
                remarks:'',
            }],

        };

        this.getPointData={
            operationLists:'',
            employee_type:'',
            },
        this.modalType = 'Add';
        this.entryModal = true;
        this.modalTitle = '';
        this.errors={};
        this.editIndex = '';
    },
    saveParts() {
            if(!this.pFields.name)
            {
                $.notify('The Unit field is required!','error');
            }else{
                axios
                .post("part-name-add", this.pFields)
                .then(res => {
                    console.log(res.data.operationPartList);
                    $.notify(res.data.message,res.data.status);
                    this.operationPartList = res.data.operationPartList;
                    this.fields.part = res.data.id;
                    this.closePartsModal();
                    this.pFields.name = '';
                })
                .catch(err=>{
                    console.log(err);
                });
            }
    },



    save() {
        if (this.fields.operationLists.length > 0)
        {
            if(!this.fields.part)
            {
                $.notify('The Part Name field is required!','error');
            }
            else{
                axios
                .post("/industrial_engineering/operation-breakdown", this.fields)
                .then(res => {
                    $.notify(res.data.message,res.data.status);
                    this.entryModal=false;
                    this.getData();
                })
                .catch(err=>{
                    console.log(err);
                });

            }


        }else{
            $.notify('Please add at least one row into table!','error');
        }
    },
    edit(item,index)
    {
        this.errors={};
        this.editIndex= index;
        this.fields = {
            id:'',
            as_name:'',
            contact:'',
            employee_id:'',
            hr_unit_short_name:'',
            designation:'',
            new_emp_designation_id:'',
            hr_section_name:'',
            hr_subsec_name:'',
            doj:'',
            total_experience:'',
            last_update_date: '',
            noom:'',
            noop:'',
            line_no:'',
            line_id:'',
            present_salary:'',
            new_employee_salary:'',
            proposed_increment:0,
            proposed_grade_id:'',
            proposed_gross_salary:'',
            average_efficiency:'',
            total_earn_point:'',
            employee_type:false,
            skills:[]
        };
        try {
            axios
                .get("/skill-matrix/" + item.id+"/edit")
                .then((response) => {
                    if(response.data.type == 'success')
                    {
                        let master = response.data.master;
                        let details = response.data.details;
                        this.fields.id=master.id;
                        this.fields.hr_unit_short_name = master.hr_unit_short_name;
                        this.fields.as_name=master.as_name;
                        this.fields.contact=master.contact;
                        this.fields.employee_id=master.employee_id;
                        this.fields.designation=master.hr_designation_name;
                        this.fields.new_emp_designation_id = master.new_emp_designation_id;
                        this.fields.new_employee_salary = master.new_employee_salary;
                        this.fields.doj=master.as_doj;
                        this.fields.last_update_date=master.last_update_date;
                        this.fields.noom=master.noom;
                        this.fields.noop=master.noop;
                        this.fields.line_no=master.line_no;
                        this.fields.line_id=master.line_id;
                        this.fields.associate_id = master.associate_id;
                        this.fields.process_grade = master.process_grade;


                        this.fields.average_efficiency = master.average_efficiency;
                        this.fields.total_earn_point = master.total_earn_point;
                        if(this.fields.employee_id)
                        {
                            this.fields.total_experience=master.emp_adv_info_work_exp;
                            this.fields.present_salary=master.ben_current_salary;
                            this.fields.proposed_increment=master.proposed_increment;
                            this.fields.proposed_grade_id= master.proposed_grade_id;
                            this.fields.proposed_gross_salary=master.proposed_gross_salary;
                            this.fields.old_grade = master.hr_designation_grade;
                            this.designationWiseGradeOld();
                        }else{
                            this.fields.employee_type = true;
                            this.fields.hr_section_name = master.hr_section_name;
                            this.fields.hr_subsec_name = master.hr_subsec_name;
                            this.designationWiseGradeNew();
                        }

                        this.fields.skills=details;
                        //this.calculateTotalAvgCycle();
                        this.modalType = 'Edit';
                        this.entryModal = true;
                        this.modalTitle = `Edit ${this.fields.as_name} Skill Matrix`;
                    }else{
                        $.notify(response.data.message,response.data.type);
                    }

                });
        } catch (e) {
            console.log(e);
        }


    },
    update() {
        if (this.fields.skills.length > 0)
        {
            if(!this.fields.last_update_date)
            {
                $.notify('The last update date is required!','error');
            }else if(!this.fields.noom)
            {
                $.notify('The number of operating machine is required!','error');
            }else if(!this.fields.noop)
            {
                $.notify('The number of operation is required!','error');
            }else if(!this.fields.line_id)
            {
                $.notify('The line no is required!','error');
            }else{
                axios
                    .put(
                        "/skill-matrix/"+this.fields.id,
                        this.fields
                    )
                    .then((res) => {
                        if (res.data.type == 'success') {
                            this.getData();
                            this.entryModal = false;
                            this.fields.employee_type = false;
                        } else {
                            this.errors = res.data.errors;
                        }
                        $.notify(
                            res.data.message,
                            res.data.type
                        );
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }
        }else{
            $.notify('Please add at least one row into table!','error');
        }
    },
    // view(item)
    // {
    //     this.viewData = {};
    //     try {
    //         axios
    //             .get(`/skill-matrix/${item.id}`)
    //             .then((response) => {
    //                 this.viewData = response.data;
    //                 this.viewModal = true;
    //             });
    //     } catch (e) {
    //         console.log(e);
    //     }
    // },

    closeModal(){
        this.entryModal = false;
        this.employees = [];
    },
//     designationWiseGradeNew()
//     {
//                if(this.fields.new_emp_designation_id == '374')
//                 {
//                  this.fields.grade = 3;
//                 }
//                 else if (this.fields.new_emp_designation_id == '298')
//                 {
//                  this.fields.grade = 4;
//                 }
//                 else if (this.fields.new_emp_designation_id == '398')
//                 {
//                  this.fields.grade = 5;
//                 }
//                 else if (this.fields.new_emp_designation_id == '414')
//                 {
//                  this.fields.grade = 6;
//                 }
//                else
//                {}

//     },
//     designationWiseGradeOld()
//     {

//             if(this.fields.proposed_grade_id == '374')
//             {
//             this.fields.grade = 3;
//             }
//             else if (this.fields.proposed_grade_id == '298')
//             {
//             this.fields.grade = 4;
//             }
//             else if (this.fields.proposed_grade_id == '398')
//             {
//             this.fields.grade = 5;
//             }
//             else if (this.fields.proposed_grade_id == '414')
//             {
//             this.fields.grade = 6;
//             }
//             else
//             {}

// },
    //   itemOnChange(item,event){

    //     if(event.target.checked==true)
    //     {
    //         this.fields.employee_id =  item.associate_id;
    //     }
    //     else
    //     {
    //         this.fields.employee_id = "";
    //     }

    //     },
    //     recruitmentList(){
    //         $("#poModal").modal('show');
    //      },



}
};
</script>

<style scoped>
td.text-center {
    text-wrap: nowrap;
}
.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
}
.bordered {
    border: 1px #ccc solid;
}
.sticky-head{
    position: sticky;
    top: 0;
    background: #0796a5;
    color: white;
    z-index: 1055;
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
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 25px;
}

.switch input {
  display: none;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color:  #101010;
  -webkit-transition: 0.4s;
  transition: 0.4s;
}
.table td {
    padding: 3px 3px !important;
}

.slider:before {
  position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.4s;
}

input:checked + .slider {
  background-color: #089bab;
}

input:focus + .slider {
  box-shadow: 0 0 1px #101010;
}

input:checked + .slider:before {
  -webkit-transform: translateX(24px);
  -ms-transform: translateX(24px);
  transform: translateX(24px);
}

.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}


</style>
