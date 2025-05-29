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
                            
                        />
                </div>
                </div>
            </div>

            <div id="right_modal_item" v-if="entryModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:98% !important;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="row">
                                <div class="col-md-7 d-flex">
                                    <a class="view prev_btn-job" @click="entryModal=false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                        <i class="las la-chevron-left"></i>
                                    </a>
                                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalType }} Operation Breakdown</h5>
                                </div>
                                <div class="col-md-5 text-right">
                                    <button type="button" :disabled="btnDisable" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="modalType === 'Add' ? save() : update()">
                                        <i class="fa" :class="btnLoader ? 'fa-spinner fa-spin' : 'fa-save'"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}
                                    </button>
                                </div>
                            </div>
                            
     
                        </div>
                        <div class="modal-body" style="padding-top: 0; padding: 0;">
                            <form id="sampleModal">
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
                                            

                                            <div class="col-md-12 pb-0">
                                                <table class="table table-bordered table-sm" style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td><b>Unit</b></td>
                                                            <td> 
                                                                <v-select class="select-data" id="unit" :disabled="fields.id ? true : false" v-model="fields.hr_unit_id"
                                                                    :options="hr_units" label="hr_unit_short_name"
                                                                    :reduce="(unit) => unit.hr_unit_id" placeholder="Select Unit Name">
                                                                </v-select>
                                                            </td>
                                                            <td><b>Buyer</b></td>
                                                            <td> 
                                                                <v-select class="select-data" id="buyer" :disabled="fields.id ? true : false" v-model="fields.buyer_id"
                                                                    :options="buyers" label="b_name"
                                                                    :reduce="(buyer) => buyer.b_id" placeholder="Select Buyer Name">
                                                                </v-select>
                                                            </td>
                                                            <td><b>Style</b></td>
                                                            <td> 
                                                                <v-select class="select-data" id="style_id" :disabled="fields.id ? true : false" v-model="fields.style_id"
                                                                    :options="styles" label="stl_no" @search="onStyleSearch" @input="fetchStyleTotalQty()" :filterable="true"
                                                                    :reduce="(style) => style.stl_id"  placeholder="Select Style Name">
                                                                </v-select>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Order Qty</b></td>
                                                            <td> 
                                                                <input type="text" v-model="fields.style_qty" class="form-control" id="order_qty" readonly />
                                                            </td>
                                                            <td><b>Line No</b></td>
                                                            <td> 
                                                                <v-select class="select-data" id="line_id" :disabled="fields.id ? true : false" v-model="fields.line_id"
                                                                    :options="fields.hr_unit_id ? Object.values(lines[fields.hr_unit_id]) : []" label="line_name"
                                                                    :reduce="(line) => line.line_id" placeholder="Select Line Name">
                                                                </v-select>
                                                            </td>
                                                            <td><b>Planed Working Hr</b></td>
                                                            <td> 
                                                                <input type="text" v-model="fields.planed_working_hour" class="form-control text-center" id="planed_working_hour" />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Efficiency %</b></td>
                                                            <td><input type="text" v-model="fields.efficiency" class="form-control text-center" id="efficiency" /></td>
                                                            <td><b>No Of Operator (Planed)</b></td>
                                                            <td><input type="text" v-model="fields.no_of_operator" @input="totalManpowerSum()" class="form-control text-center" id="no_of_operator" readonly /></td>
                                                            <td><b>Machine SMV</b></td>
                                                            <td><input type="text" v-model="fields.machine_smv" class="form-control text-center" id="machine_smv" readonly /></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Target 100% Efficiency ({{ fields.planed_working_hour }} Hrs)</b></td>
                                                            <td><input type="text" v-model="fields.target_hndrd_eff_ten_hrs" class="form-control text-center" id="target_100_ef_10_hrs" readonly /></td>
                                                            <td><b>No Of Helper (Planed)</b></td>
                                                            <td><input type="text" v-model="fields.no_of_helper" @input="totalManpowerSum()" class="form-control text-center" id="no_of_helper" readonly /></td>
                                                            <td><b>Manual SMV</b></td>
                                                            <td><input type="text" v-model="fields.manual_smv" class="form-control text-center" id="manual_smv" readonly /></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Target {{fields.efficiency}}% Efficiency ({{ fields.planed_working_hour }} Hrs)</b></td>
                                                            <td><input type="text" v-model="fields.target_given_eff_ten_hrs" class="form-control text-center" id="target_75_ef_10_hrs" readonly /></td>
                                                            <td><b>Total Manpower</b></td>
                                                            <td><input type="text" v-model="fields.total_manpower" class="form-control text-center" id="total_manpower" /></td>
                                                            <td><b>Total SMV</b></td>
                                                            <td><input type="text" v-model="fields.total_smv" @input="pitchTimeCalculation()" class="form-control text-center" id="total_smv" readonly /></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Target {{fields.efficiency}}% Efficiency (01 Hrs)</b></td>
                                                            <td><input type="text" v-model="fields.target_given_eff_one_hrs" class="form-control text-center" id="target_75_ef_1_hrs" readonly /></td>
                                                            <td><b>Plan Target</b></td>
                                                            <td><input type="text" v-model="fields.planed_target" class="form-control text-center" id="planed_Target" /></td>
                                                            <td><b>Pitch Time</b></td>
                                                            <td><input type="text" v-model="fields.pitch_time" readonly class="form-control text-center"  id="pitch_time" /></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            
                                           
                                            <div class="col-md-12 mb-2 pt-0">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <v-select
                                                            class="select-data flex-grow-1"
                                                            v-model="part_id"
                                                            :options="operationPartList"
                                                            label="name"
                                                            :reduce="(operationPart) => operationPart.id"
                                                            placeholder="Select Part Name" style="width: 100%;"
                                                            @input="addMorePart()"
                                                        ></v-select>
                                                    </div>
                                                     <!-- <div class="col-md-1 text-left">
                                                        <button type="button" class="btn btn-sm btn-success text-white" title="Add More Part" @click="addMorePart()"><i class="fa fa-plus-circle"></i></button>
                                                    </div> -->
                                                    <div class="col-md-9 text-right">
                                                        <button type="button" class="btn btn-sm btn-primary text-white" @click="confirmSMV()"><i class="fa fa-check-circle"></i> Confirm SMV</button>
                                                    </div>
                                                </div>
                                               
                                                
                                                
                                            </div>
                                            <div class="col-md-12 table-responsive py-0" style="height:500px;z-index: 99;">
                                                <table class="table table-bordered table-sm" style="width: 100%;">
                                                    <thead>
                                                        <tr class="text-center sticky-head">
                                                            <th>Action</th>
                                                            <th>Sl.</th>
                                                            <!-- <th>Part</th> -->
                                                            <th>Operation</th>
                                                            <th>MC</th>
                                                            <th>S.M.V</th>
                                                            <th>TGT./HR.</th>
                                                            <th>TML</th>
                                                            <th>AML</th>
                                                            <th>OP</th>
                                                            <th>HP</th>
                                                            <th>Pressure Foots</th>
                                                            <th>Folder</th>
                                                            <th>Attachment & Gauge</th>
                                                            <th>Remarks</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template v-if="tableLoader">
                                                            <tr>
                                                                <td colspan="14" class="text-center">
                                                                    <i class="fa fa-spinner fa-spin fa-2x text-primary"></i>
                                                                </td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr class="sticky-head-search">
                                                                <td colspan="2"></td>
                                                                <td>
                                                                    <input type="text" class="form-control" v-model="filter.operation_name" placeholder="Search Operation" />
                                                                </td>
                                                                <td>
                                                                     <v-select
                                                                        class="select-data flex-grow-1"
                                                                        id="mc_id" 
                                                                        v-model="filter.mc_id"
                                                                        :options="machineList"
                                                                        label="name" 
                                                                        :reduce="(mc) => mc.id"
                                                                        placeholder="Select" style="min-width: 100px;"
                                                                    ></v-select>
                                                                </td>
                                                                 <td colspan="6"></td>
                                                                <td>
                                                                     <v-select
                                                                        class="select-data flex-grow-1"
                                                                        id="pf_id" 
                                                                        v-model="filter.pf_id"
                                                                        :options="pressureFoots"
                                                                        label="name" 
                                                                        :reduce="(pf) => pf.id"
                                                                        placeholder="Select" style="min-width: 100px;"
                                                                    ></v-select>
                                                                </td>
                                                                <td>
                                                                     <v-select
                                                                        class="select-data flex-grow-1"
                                                                        id="folder_id" 
                                                                        v-model="filter.folder_id"
                                                                        :options="folders"
                                                                        label="name" 
                                                                        :reduce="(f) => f.id"
                                                                        placeholder="Select" style="min-width: 100px;"
                                                                    ></v-select>
                                                                </td>
                                                                <td>
                                                                     <v-select
                                                                        class="select-data flex-grow-1"
                                                                        id="guide_id" 
                                                                        v-model="filter.guide_id"
                                                                        :options="guides"
                                                                        label="name" 
                                                                        :reduce="(g) => g.id"
                                                                        placeholder="Select" style="min-width: 100px;"
                                                                    ></v-select>
                                                                </td>
                                                                <td><button type="button" class="btn btn-sm btn-danger text-white" title="Reset Filter" @click="resetFilter()"><i class="fa fa-undo"></i></button></td>
                                                            </tr>
                                                            <template v-if="Object.keys(fields.operationLists).length">
                                                                <template v-for="(part,i) in operation_list">
                                                                    <tr :key="`${i}`" class="table-success">
                                                                        <td class="text-center">
                                                                            <button type="button" class="btn btn-sm btn-danger text-white" @click="removePart(i)"><i class="fa fa-trash"></i></button>
                                                                        </td>
                                                                        <td colspan="3">{{ part.part_name }} </td>
                                                                        <td colspan="10" class="text-left">
                                                                            <button v-if="part.part_id" type="button" class="btn btn-sm btn-warning text-white" @click="fetchPartOperations(part,i)"><i class="fa fa-th-list"></i></button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr v-for="(op,j) in part.operations" :key="`${i}_${j}`">
                                                                        <td class="text-center">
                                                                            <button type="button" class="btn btn-xs btn-danger text-white" @click="removeOperation(part,j)"><i class="fa fa-trash"></i></button>
                                                                        </td>
                                                                        <td class="text-center">{{ op.sl }}</td>
                                                                        <td style="white-space:nowrap;" >{{ op.operation_name }}</td>
                                                                        <td style="white-space:nowrap;">{{ op.machine_name }}</td>
                                                                        <td><input type="text" readonly @input="total_smv()" style="width:80px;text-align: center;" :name="`smv_${op.sl}`" v-model="op.smv" @keydown.enter="focusNext($event,1)" @keydown.down="focusNext($event,1)"  @keydown.up="focusPrevious($event,1)" @keydown.right="focusRight($event,1)"  @keydown.left="focusLeft($event)" /></td>
                                                                        <td><input type="text" readonly style="width:80px;text-align: center;" v-model="op.tgt_per_hr"  :name="`smv_${op.sl}`" @keydown.enter="focusNext($event,2)" @keydown.down="focusNext($event,2)"  @keydown.up="focusPrevious($event,2)" @keydown.right="focusRight($event,2)"  @keydown.left="focusLeft($event,2)" /></td>
                                                                        <td><input type="text" readonly style="width:80px;text-align: center;" v-model="op.tml"  :name="`tml_${op.sl}`" @keydown.enter="focusNext($event,3)" @keydown.down="focusNext($event,3)"  @keydown.up="focusPrevious($event,3)" @keydown.right="focusRight($event,3)"  @keydown.left="focusLeft($event,3)" /></td>
                                                                        <td><input type="text" @input="total_aml()"  style="width:80px;text-align: center;" v-model="op.aml" :name="`aml_${op.sl}`"  @keydown.enter="focusNext($event,4)" @keydown.down="focusNext($event,4)"  @keydown.up="focusPrevious($event,4)" @keydown.right="focusRight($event,4)"  @keydown.left="focusLeft($event,4)" /></td>
                                                                        <td><input type="text" @input="total_op()"  style="width:80px;text-align: center;" v-model="op.op" :name="`op_${op.sl}`"  @keydown.enter="focusNext($event,5)" @keydown.down="focusNext($event,5)"  @keydown.up="focusPrevious($event,5)" @keydown.right="focusRight($event,5)"  @keydown.left="focusLeft($event,5)" /></td>
                                                                        <td><input type="text" @input="total_hp()"  style="width:80px;text-align: center;" v-model="op.hp" :name="`hp_${op.sl}`"  @keydown.enter="focusNext($event,6)" @keydown.down="focusNext($event,6)"  @keydown.up="focusPrevious($event,6)" @keydown.right="focusRight($event,6)"  @keydown.left="focusLeft($event,6)" /></td>
                                                                        <td class="text-center">
                                                                            <v-select id="pf_id" class="select-data" v-model="op.pf_id"
                                                                                :options="pressureFoots"
                                                                                label="name" :reduce="(pressureFoot) => pressureFoot.id"
                                                                                placeholder="Choose Pressure Foot ..." style="min-width: 100px;"
                                                                            ></v-select>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <v-select id="folder_id" class="select-data" v-model="op.folder_id"
                                                                                :options="folders"
                                                                                label="name" :reduce="(folder) => folder.id"
                                                                                placeholder="Choose Folder ..." style="min-width: 100px;"
                                                                            ></v-select>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <v-select id="guide_id" class="select-data" v-model="op.guide_id"
                                                                                :options="guides"
                                                                                label="name" :reduce="(guide) => guide.id"
                                                                                placeholder="Choose Guide ..." style="min-width: 100px;"
                                                                            ></v-select>
                                                                        </td>
                                                                        <td><input type="text" style="width:100px;" v-model="op.remarks" :name="`remarks_${op.sl}`"  @keydown.enter="focusNext($event,10)" @keydown.down="focusNext($event,10)"  @keydown.up="focusPrevious($event,10)" @keydown.right="focusRight($event,10)"  @keydown.left="focusLeft($event,10)" /></td>
                                                                    </tr>
                                                                </template>
                                                                <tr class="sticky-footer">
                                                                    <td colspan="4"><b>Total</b></td>
                                                                    <td class="text-center"><b>{{ total_smv }}</b></td>
                                                                    <td></td>
                                                                    <td class="text-center"><b>{{ total_tml }}</b></td>
                                                                    <td class="text-center"><b>{{ total_aml }}</b></td>
                                                                    <td class="text-center"><b>{{ total_op }}</b></td>
                                                                    <td class="text-center"><b>{{ total_hp }}</b></td>
                                                                    <td colspan="4"></td>
                                                                </tr>
                                                            </template>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="col-md-12">
                                                <table v-if="machine_summary.summary?.length" class="table table-sm table-bordered" style="width: 300px;">
                                                    <thead>
                                                        <tr><th colspan="6" class="text-center"><b>MACHINE REQUIREMENT</b></th></tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(row, rowIndex) in maxRowCount" :key="'row_' + rowIndex">
                                                            <template v-for="(chunk, colIndex) in machine_summary.summary">
                                                                <td  :key="'name_' + colIndex">{{ chunk[rowIndex]?.name || '' }}</td>
                                                                <td class="text-cetner"  :key="'total_' + colIndex">{{ chunk[rowIndex]?.total ?? '' }}</td>
                                                            </template>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <td colspan="2" class="text-center"><b>Total Op/Hp</b></td>
                                                            <td class="text-center"><b>{{ machine_summary.op_machine_total }}</b></td>
                                                            <td class="text-center"><b>{{ machine_summary.hp_machine_total }}</b></td>
                                                            <td colspan="2"  class="text-center"><b>{{ parseFloat(machine_summary.op_machine_total||0) + parseFloat(machine_summary.hp_machine_total||0) }}</b></td>
                                                        </tr>
                                                    </tfoot>
                                                </table>

                                            </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


            <div id="right_modal_item" v-if="operationModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:98% !important;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="row">
                                <div class="col-md-7 d-flex">
                                    <a class="view prev_btn-job" @click="operationModal=false" >
                                        <i class="las la-chevron-left"></i>
                                    </a>
                                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ operationModalTitle }} Operation List</h5>
                                </div>
                                <div class="col-md-5 text-right">
                                    <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="confirmOperation()">
                                        <i class="fa fa-check-circle"></i> Confirm
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="modal-body" style="padding-top: 0; padding: 0;">
                            <div class="col-md-12">
                                <table class="table table-bordered table-sm" style="width: 100%;">
                                    <thead>
                                        <tr class="bg-primary text-center sticky-head">
                                             <th >
                                                <input type="checkbox" :checked="checkAll"
                                                    @change="checkAllOperation()" />
                                            </th>
                                            <th>Sl.</th>
                                            <th>Operation</th>
                                            <th>MC</th>
                                            <th>S.M.V</th>
                                            <th>TGT./HR.</th>
                                            <th>Pressure Foots</th>
                                            <th>Folder</th>
                                            <th>Attachment & Gauge</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="operationModalLoader">
                                            <tr>
                                                <td colspan="9" class="text-center">
                                                    <i class="fa fa-spinner fa-spin fa-2x text-primary"></i>
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr class="sticky-head2">
                                                    <td colspan="2"></td>
                                                    <td class="sticky-head2">
                                                        <input type="text" class="form-control bg-white" style="width:100%;" 
                                                            v-model="searchOperation.operation_name" autocomplete="off" />
                                                    </td>
                                                    <td class="sticky-head2">
                                                        <input type="text" class="form-control bg-white" style="width:100%;" 
                                                            v-model="searchOperation.machine_name" autocomplete="off" />
                                                    </td>
                                                    <td colspan="5"></td>
                                                </tr>
                                            <template v-if="partOperations.length">
                                                
                                                <tr v-for="(opr,i) in partOperations" :key="`${i}`">
                                                    <td class="text-center">
                                                        <input type="checkbox" :id="`opr_id_${opr.oc_id}`"
                                                        :name="`opr_id_${opr.oc_id}`" v-model="checked_operations"
                                                        @change="selectOperation()" :value="opr.oc_id" />
                                                    </td>
                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td style="white-space:nowrap;" >{{ opr.operation_name }}</td>
                                                    <td style="white-space:nowrap;text-align: center;">{{ opr.machine_name }}</td>
                                                    <td style="white-space:nowrap;text-align: center;">{{ opr.smv }}</td>
                                                    <td style="white-space:nowrap;text-align: center;">{{ opr.tgt_per_hr }}</td>
                                                    <td style="white-space:nowrap;text-align: center;">{{ opr.pf_name }}</td>
                                                    <td style="white-space:nowrap;text-align: center;">{{ opr.folder_name }}</td>
                                                    <td style="white-space:nowrap;text-align: center;">{{ opr.guide_name }}</td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr><td colspan="9" class="text-center text-danger"><b>No Records Found</b></td></tr>
                                            </template>
                                         </template>
                                    </tbody>
                                </table>
                            </div>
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
import { parse } from 'dotenv';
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
        btnDisable:false,
        btnLoader:false,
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
        part_ids:[],
        PartLists:[],
        lines:[],
        unit_id:'',
        operationListsFilter:[],

        operations:[],
        designations:[],
        proposedDesignations:[],
        employees:[],
        new_employees:[],
        edits:true,
        hr_units:[],
        viewData:{},
        loader:false,
        loader2:false,
        pFields:{
            name:'',
        },
        fields:{},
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
                textAlign: 'center',
            },
            {
                title: "Buyer",
                type: "text",
                key: "b_name",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },
            {
                title: "Style",
                type: "text",
                key: "stl_no",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },
            {
                title: "Line",
                type: "text",
                key: "line_name",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },
            {
                title: "Manpower",
                type: "text",
                key: "total_manpower",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },
            {
                title: "SMV",
                type: "text",
                key: "total_smv",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },
            {
                title: "Pitch Time",
                type: "text",
                key: "pitch_time",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },
            {
                title: "Effeiciency",
                type: "text",
                key: "efficiency",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },
            {
                title: "Plan. Working Hr.",
                type: "text",
                key: "planed_working_hour",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },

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
                            label: "Edit",
                            icon: "fa-edit",
                            action: this.editData,
                            disabled: row => false
                        },
                        {
                            label: "View",
                            icon: "fa-eye",
                            action: this.viewDetails,
                            disabled: row => false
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

        errors:{},
        tableLoader:false,
        delayTimeout:null,
        pressureFoots:[],
        folders:[],
        guides:[],
        operationIndex: null,
        operationModal: false,
        operationModalTitle: '',
        operationModalLoader: false,
        part_operations: [],
        part_selected_operations: [],
        checked_operations: [],
        searchOperation:{
            operation_name: '',
            machine_name: '',
        },
        checkAll:false,
        op_machine_total:null,
        hp_machine_total:null,
        summary:[],
        filter: {
            operation_name: null,
            mc_id: null,
            pf_id: null,
            folder_id: null,
            guide_id: null,
        },
        part_id:null
    };
},

mounted() {
    // console.log('hi');
},

created() {
    this.loadAttributes();
},

computed: {
    operation_list() {
    const op_data = Array.isArray(this.fields.operationLists) ? this.fields.operationLists : [];

    const hasFilter =
      this.filter.operation_name ||
      this.filter.mc_id ||
      this.filter.pf_id ||
      this.filter.folder_id ||
      this.filter.guide_id;

    if (!op_data.length) return [];

    return op_data.map(part => {
      // Always use original ops safely
      const originalOps = Object.values(part.operations || {});

      const filteredOps = hasFilter
        ? originalOps.filter(op =>
            (!this.filter.operation_name || op.operation_name?.includes(this.filter.operation_name)) &&
            (!this.filter.mc_id || op.mc_id?.includes(this.filter.mc_id)) &&
            (!this.filter.pf_id || op.pf_id?.includes(this.filter.pf_id)) &&
            (!this.filter.folder_id || op.folder_id?.includes(this.filter.folder_id)) &&
            (!this.filter.guide_id || op.guide_id?.includes(this.filter.guide_id))
          )
        : originalOps;

      return {
        ...part,
        operations: filteredOps
      };
    }).filter(part => {
      // Only filter parts out if filter is active and ops are empty
      return hasFilter ? part.operations.length > 0 : true;
    });
  },
    // operation_list()
    // {
    //    const op_data =  Object.keys(this.fields.operationLists).length ? this.fields.operationLists : [];
    //    if(op_data.length) {
    //         return op_data.filter(part => {
    //            if(this.filter.operation_name || this.filter.mc_id || this.filter.pf_id || this.filter.folder_id || this.filter.guide_id)
    //             {
    //                 part.operations =  Object.values(part.operations).filter(op => (
    //                     (!this.filter.operation_name || op.operation_name.includes(this.filter.operation_name)) &&
    //                     (!this.filter.mc_id || op.mc_id.includes(this.filter.mc_id)) &&
    //                     (!this.filter.pf_id || op.pf_id.includes(this.filter.pf_id)) &&
    //                     (!this.filter.folder_id || op.folder_id.includes(this.filter.folder_id)) &&
    //                     (!this.filter.guide_id || op.guide_id.includes(this.filter.guide_id))
    //                 ));
    //                 return part.operations.length > 0;
    //             }
    //             return true;
    //         });
    //     }
    //     return [];
    // },
    // operation_list() {
    //         const parts = Array.isArray(this.fields.operationLists) ? this.fields.operationLists : [];

    //         const hasFilter = Boolean(
    //         this.filter.operation_name ||
    //         this.filter.mc_id ||
    //         this.filter.pf_id ||
    //         this.filter.folder_id ||
    //         this.filter.guide_id
    //         );

    //         return parts.map(part => {
    //         const originalOperations = Object.values(part.operations || {});

    //         const filteredOperations = hasFilter
    //             ? originalOperations.filter(op => (
    //                 (!this.filter.operation_name || op.operation_name?.includes(this.filter.operation_name)) &&
    //                 (!this.filter.mc_id || op.mc_id?.includes(this.filter.mc_id)) &&
    //                 (!this.filter.pf_id || op.pf_id?.includes(this.filter.pf_id)) &&
    //                 (!this.filter.folder_id || op.folder_id?.includes(this.filter.folder_id)) &&
    //                 (!this.filter.guide_id || op.guide_id?.includes(this.filter.guide_id))
    //             ))
    //             : originalOperations;

    //         // Return a clean copy
    //         return {
    //             part_id: part.part_id || "", // fallbacks just in case
    //             ...part,
    //             operations: filteredOperations
    //         };
    //         }).filter(part => hasFilter ? part.operations.length > 0 : true);
    //     },
    total_smv() {
        if (!this.operation_list || !this.operation_list.length) return 0;
        return (this.operation_list
        .flatMap(part => part.operations || [])
        .reduce((total, { smv }) => total + parseFloat(smv || 0), 0)).toFixed(2);
    },

    total_tml() {
        if (!this.operation_list || !this.operation_list.length) return 0;
        return (this.operation_list
        .flatMap(part => part.operations || [])
        .reduce((total, { tml }) => total + parseFloat(tml || 0), 0)).toFixed(2);
    },
    total_aml() {
        if (!this.operation_list || !this.operation_list.length) return 0;
        return (this.operation_list
        .flatMap(part => part.operations || [])
        .reduce((total, { aml }) => total + parseFloat(aml || 0), 0)).toFixed(2);
    },

    total_op() {
        if (!this.operation_list || !this.operation_list.length) return 0;
        return (this.operation_list
        .flatMap(part => part.operations || [])
        .reduce((total, { op }) => total + parseFloat(op || 0), 0)).toFixed(2);
    },

    total_hp() {
        if (!this.operation_list || !this.operation_list.length) return 0;
        const total_hp =  (this.operation_list
        .flatMap(part => part.operations || [])
        .reduce((total, { hp }) => total + parseFloat(hp || 0), 0)).toFixed(2);
        this.fields.no_of_helper = parseInt(total_hp);
        return total_hp;
    },
    // total_operator()
    // {
    //     this.fields.no_of_operator = parseFloat(this.fields.total_manpower||0) - parseFloat(this.fields.total_hp||0);
    // },
    partOperations()
    {
        if (!this.part_operations.length) return [];
        const hasSearch = this.searchOperation.operation_name || this.searchOperation.machine_name;
        if (!hasSearch) return this.part_operations;
        return this.part_operations.filter(op => {
            const opName = String(op.operation_name || '').toLowerCase();
            const mcName = String(op.machine_name || '').toLowerCase();
            const searchOp = String(this.searchOperation.operation_name || '').toLowerCase();
            const searchMc = String(this.searchOperation.machine_name || '').toLowerCase();

            return (
                (!searchOp || opName.includes(searchOp)) &&
                (!searchMc || mcName.includes(searchMc))
            );
        });
    },
    maxRowCount() {
        return Math.max(...this.machine_summary.summary.map(chunk => chunk.length));
    },
    machine_summary()
    {
        const opMachines = this.fields.operationLists.flatMap(part => part.operations || [])
        .filter(op => parseInt(op.mc_id) !== 59 && parseInt(op.mc_id) !== 60)
        .reduce((acc, curr) => {
            if (!acc[curr.mc_id]) acc[curr.mc_id] = [];
            acc[curr.mc_id].push(curr);
            return acc;
        }, {});

        const hpMachines = this.fields.operationLists.flatMap(part => part.operations || [])
            .filter(op => parseInt(op.mc_id) === 59 || parseInt(op.mc_id) === 60)
            .reduce((acc, curr) => {
                if (!acc[curr.mc_id]) acc[curr.mc_id] = [];
                acc[curr.mc_id].push(curr);
                return acc;
            }, {});

        const opMachineData = Object.keys(opMachines).map(mc_id => {
            const group = opMachines[mc_id];
            return {
                name: group[0].machine_name,
                total: Math.round(group.reduce((sum, item) => parseFloat(sum) + parseFloat(item.op || 0), 0)),
                mc_id: Number(mc_id)
            };
        }).sort((a, b) => a.mc_id - b.mc_id);

        const hpMachineData = Object.keys(hpMachines).map(mc_id => {
            const group = hpMachines[mc_id];
            return {
                name: group[0].machine_name,
                total: Math.round(group.reduce((sum, item) => parseFloat(sum) + parseFloat(item.hp || 0), 0)),
                mc_id: Number(mc_id)
            };
        }).sort((a, b) => a.mc_id - b.mc_id);

        // Merge op and hp machine data
        const merged = [...opMachineData, ...hpMachineData];

        // Split into 3 columns
        const chunks = [[], [], []];
        merged.forEach((item, index) => {
            chunks[index % 3].push(item);
        });

        // Pad each column to match the longest one
        const maxCount = Math.max(...chunks.map(c => c.length));
        chunks.forEach(col => {
            while (col.length < maxCount) {
                col.push(null);  // or { name: '', total: 0 }
            }
        });

       
        this.op_machine_total =  opMachineData.reduce((sum, item) => parseFloat(sum) + parseFloat(item.total||0), 0);
        this.hp_machine_total =  hpMachineData.reduce((sum, item) => parseFloat(sum) + parseFloat(item.total||0), 0);
        this.summary = chunks;
        return {
            op_machine_total: this.op_machine_total,
            hp_machine_total: this.hp_machine_total,
            summary: this.summary
        }
        
    }
    
},
watch: {
    'fields.total_smv': 'effeciency_calculation',
    'fields.total_manpower': 'effeciency_calculation',
    'fields.planed_working_hour': 'effeciency_calculation',
    'fields.efficiency': 'effeciency_calculation',
    'fields.total_manpower': 'total_operator',
    'fields.total_hp': 'total_operator',
  },
methods: {
    resetFilter(){
        this.filter = {
            operation_name: null,
            mc_id: null,
            pf_id: null,
            folder_id: null,
            guide_id: null,
        };
    },
    total_operator()
    {
        this.fields.no_of_operator = parseFloat(this.fields.total_manpower||0) - parseFloat(this.fields.no_of_helper||0);
    },
    checkAllOperation()
    {
        this.checkAll = !this.checkAll;
        this.checked_operations = this.checkAll ? this.partOperations.map(op => op.oc_id) : [];
    },
    selectOperation()
    {
        this.checkAll = this.partOperations.length === this.checked_operations.length ? true : false;
    },
    confirmOperation()
    {
        if(this.operationIndex === null) return;
        const selectedOperations = this.partOperations.filter(op => this.checked_operations.includes(op.oc_id));
        if(selectedOperations.length > 0) {
            const existingOps = this.fields.operationLists[this.operationIndex].operations || [];

            // Create a Set of existing operation IDs
            const existingOpIds = new Set(existingOps.map(op => op.oc_id));

            // Filter only new operations
            const newOps = selectedOperations.filter(op => !existingOpIds.has(op.oc_id));

            // Add new operations to the existing list
            this.fields.operationLists[this.operationIndex].operations = existingOps.concat(
                newOps.map(op => ({ ...op }))
            );
            this.operationSerialSet();
            this.operationModal = false;
            this.operationIndex = null;
        } else {
            $.notify('Please select at least one operation!', 'error');
        }
    },
    operationSerialSet()
    {
        let sl = 0;
            this.fields.operationLists.forEach((part) => {
                part.operations.forEach((op) => {
                    sl++;
                    op.sl = sl;
                });
            });

        this.machineList = Object.values(
            this.fields.operationLists
                .flatMap(part => Object.values(part.operations || {}))
                .reduce((acc, op) => {
                if (!acc[op.mc_id]) {
                    acc[op.mc_id] = { id: op.mc_id, name: op.machine_name };
                }
                return acc;
                }, {})
            );
    },
    effeciency_calculation() {
        const smv = parseFloat(this.fields.total_smv || 0);
        const manpower = parseFloat(this.fields.total_manpower || 0);
        const hours = parseFloat(this.fields.planed_working_hour || 0);
        const efficiency = parseFloat(this.fields.efficiency) > 0 ? (parseFloat(this.fields.efficiency)/100) : 0;

        if (smv > 0 && manpower > 0 && hours > 0) {
            this.fields.target_hndrd_eff_ten_hrs = Math.round(manpower * 60 * hours / smv);
            this.fields.target_given_eff_ten_hrs = efficiency > 0 ? Math.round(this.fields.target_hndrd_eff_ten_hrs * efficiency) : 0;
            this.fields.target_given_eff_one_hrs = this.fields.target_given_eff_ten_hrs > 0 ? Math.round(this.fields.target_given_eff_ten_hrs / hours) : 0;

            const extra_pct = 0.1;
            // const total_per_hour_pcs = this.fields.target_given_eff_one_hrs + (this.fields.target_given_eff_one_hrs * extra_pct);
            const total_per_hour_pcs = this.fields.target_given_eff_one_hrs;
            if( this.fields.operationLists.length > 0) {
                this.fields.operationLists.forEach((part, i) => {
                    part.operations.forEach((op, j) => {
                        op.tml = parseFloat(op.smv) > 0 && parseFloat(this.fields.pitch_time) > 0 ? (parseFloat(op.smv)/parseFloat(this.fields.pitch_time)).toFixed(3) : '';
                        op.aml = parseFloat(op.smv) > 0 && parseFloat(total_per_hour_pcs) > 0 ? (parseFloat(op.smv) * parseFloat(total_per_hour_pcs)/60).toFixed(2) : '';
                    });
                });
            } 
        } else {
            this.fields.target_hndrd_eff_ten_hrs = 0;
            this.fields.target_given_eff_ten_hrs = 0;
            this.fields.target_given_eff_one_hrs = 0;
        }
    },

 
    pitchTimeCalculation()
    {
        this.fields.pitch_time = parseFloat(this.fields.total_smv) > 0 && parseFloat(this.fields.total_manpower) > 0 ? ( parseFloat(this.fields.total_smv)/parseFloat(this.fields.total_manpower)).toFixed(3) : 0;
    },
    totalManpowerSum()
    {
        this.fields.total_manpower = parseFloat(this.fields.no_of_operator||0) + parseFloat(this.fields.no_of_helper||0);
    },
    focusPrevious(event, column) {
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
    focusNext(event, column) {
        const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
        const index = inputs.indexOf(event.target);

        if (index < inputs.length) {
            const current_input = event.target.name
            const current_input_prefix = current_input.split('_')[0]
            const current_input_sl = current_input.split('_')[1]
            const new_input_sl = (parseInt(current_input_sl) + 1)
            const new_input = current_input_prefix + '_' + new_input_sl
            let focusInput = document.getElementsByName(new_input)[0];

            if (focusInput) {
                focusInput.focus()
            } else {
                $.notify('No more roll are exist !', 'error');
            }

        }
    },
    focusRight(event, column) {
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
    focusLeft(event, column) {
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
    removePart(index) {
        if(confirm("Are you sure you want to remove this part?")) {
            this.fields.operationLists.splice(index, 1);
            this.operationSerialSet();
        }
    },
    removeOperation(part,index) {
        if(confirm("Are you sure you want to remove this operation?")) {
            part.operations.splice(index, 1);
            this.operationSerialSet();
        }
    },
    addMorePart()
    {
        const exists = this.fields.operationLists.some(part => part.part_id === this.part_id);

        if (!exists) {
            const selectedPart = this.operationPartList.find(p => parseInt(p.id) === parseInt(this.part_id));
            
            if (selectedPart) {
                this.fields.operationLists.push({
                    part_id: this.part_id,
                    part_name: selectedPart.name,
                    operations: []
                });
                this.part_id = null;
                const index = this.fields.operationLists.length - 1;
                const part = this.fields.operationLists[index];
                this.fetchPartOperations(part, index);
            }
        }else {
            $.notify('This part already exists!', 'error');
        }
        
    },
    confirmSMV()
    {
        this.fields.total_smv = this.total_smv;
        this.fields.manual_smv = this.operation_list.flatMap(part => part.operations || []).filter(op => [59,60].includes(parseInt(op.mc_id)))
            .reduce((total, { smv }) => total + parseFloat(smv || 0), 0).toFixed(2);
        this.fields.machine_smv = (parseFloat(this.fields.total_smv || 0) - parseFloat(this.fields.manual_smv || 0)).toFixed(2);
        this.pitchTimeCalculation();
        this.effeciency_calculation();

    },
    loadAttributes() {
        this.pageLoader = true;
        axios.get(`/industrial_engineering/operation-breakdown-attributes`)
        .then((response) => {
            if(response.data.type == 'success'){
                const attributes = response.data.values;
                this.operationPartList = attributes.operationPartList;
                this.hr_units = attributes.hr_units;
                this.buyers = attributes.buyers;
                this.lines = attributes.lines;
                this.pressureFoots = attributes.pressure_foots;
                this.folders = attributes.folders;
                this.guides = attributes.guides;
                // this.machineList = attributes.machineList;
                this.pageLoader = false;
            }else{
                $.notify(response.data.message, response.data.type);
            }
        })
        .catch((error) => {
            console.log(error);
        })
    },

    onStyleSearch(search, loading) {
        if (search.length && this.fields.buyer_id) {
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                loading(true);
                this.styles = [];
                axios.get(`/production/ind-style-list?search_text=${search}&buyer_id=${this.fields.buyer_id}`)
                    .then((response) => {
                        this.styles = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
                    .finally(() => {
                        loading(false);
                    });
            }, 1000);
        }
    },

    fetchStyleTotalQty()
    {
        this.fields.style_qty = 0;
        axios.get(`/industrial_engineering/operation-breakdown-style-qty/${this.fields.style_id}`)
                    .then((response) => {
                        this.fields.style_qty = response.data.qty;
                    })
                    .catch((error) => {
                        console.log(error);
                    });
    },

    fetchPartOperations(part,index) {
        if(!part.part_id) {
            this.operationIndex = null;
            this.operationModal = false;
            return;
        }
        this.checkAll = false;
        this.operationIndex = index;
        this.operationModal = true;
        this.operationModalTitle = this.operationPartList.find(p => parseInt(p.id) === parseInt(part.part_id)).name;
        this.operationModalLoader = true;
        this.part_operations = [];
        this.checked_operations = this.fields.operationLists[index].operations.length ? this.fields.operationLists[index].operations.map(op => op.oc_id) : [];
        axios
            .post(`/industrial_engineering/operation-breakdown-part-operations`,{
                unit_id: this.fields.hr_unit_id,
                part_id: part.part_id
            })
            .then((response) => {
                this.operationModalLoader = false;
                let operations = response.data;
                if(operations.length > 0) {
                    operations.forEach((op, i) => {
                        op.sl = null;
                        op.smv = parseFloat(op.smv).toFixed(2);
                        op.tgt_per_hr = parseFloat(op.tgt_per_hr).toFixed(2);
                        op.tml = null;
                        op.aml = null;
                        op.op = null;
                        op.hp = null;
                        op.remarks = null;
                    });
                }
                // this.fields.total_smv = response.data.total_smv;
                // this.fields.manual_smv = response.data.manual_smv;
                // this.fields.machine_smv = response.data.machine_smv;
                // this.fields.pitch_time = response.data.pitch_time;
                this.part_operations = operations;
                
            });
    },

    addItem()
    {
        this.errors={};
        this.editIndex= '';
        this.fields = {
            hr_unit_id:'',
            buyer_id:'',
            style_id:'',
            line_id:'',
            style_qty: null,
            efficiency: null,
            planed_working_hour: null,
            target_hndrd_eff_ten_hrs:null,
            target_given_eff_ten_hrs:null,
            target_given_eff_one_hrs:null,
            no_of_operator:null,
            no_of_helper:null,
            total_manpower:null,
            machine_smv:null,
            manual_smv:null,
            total_smv:null,
            planed_Target:null,
            pitch_time:null,
            total_aml: null,
            total_op: null,
            total_hp: null,
            operationLists:[],
        };
        this.styles = [];
        this.part_ids = [];
        this.errors={};
        this.editIndex = '';
        this.machineList = [];
        this.resetFilter();
        this.modalType = 'Add';
        this.entryModal = true;
        this.modalTitle = 'Operation Breakdown';
    },

    save() {
        if(this.btnDisable) return;
        if (this.fields.operationLists.length > 0)
        {
            this.btnDisable = this.btnLoader = true;
            this.fields.total_aml = this.total_aml;
            this.fields.total_op = this.total_op;
            this.fields.total_hp = this.total_hp;
            axios
            .post("/industrial_engineering/operation-breakdown", this.fields)
            .then(res => {
                this.btnDisable = this.btnLoader = false;
                $.notify(res.data.message,res.data.status);
                if(res.data.status === 'success')
                {
                    this.entryModal=false;
                    this.fields = {
                        hr_unit_id:'',
                        buyer_id:'',
                        style_id:'',
                        line_id:'',
                        style_qty: null,
                        efficiency: null,
                        planed_working_hour: null,
                        target_hndrd_eff_ten_hrs:null,
                        target_given_eff_ten_hrs:null,
                        target_given_eff_one_hrs:null,
                        no_of_operator:null,
                        no_of_helper:null,
                        total_manpower:null,
                        machine_smv:null,
                        manual_smv:null,
                        total_smv:null,
                        planed_target:null,
                        pitch_time:null,
                        operationLists:[],
                    };
                    this.$refs.inside.getListData();
                }

            })
            .catch(err=>{
                console.log(err);
            });
        }else{
            $.notify('Please add at least one row into table!','error');
        }
    },
    update() {
        if(this.btnDisable) return;
        if (this.fields.operationLists.length > 0)
        {
            this.btnDisable = this.btnLoader = true;
            this.fields.total_aml = this.total_aml;
            this.fields.total_op = this.total_op;
            this.fields.total_hp = this.total_hp;
            axios
            .put("/industrial_engineering/operation-breakdown/"+this.fields.id, this.fields)
            .then(res => {
                this.btnDisable = this.btnLoader = false;
                $.notify(res.data.message,res.data.status);
                if(res.data.status === 'success')
                {
                    this.entryModal=false;
                    this.fields = {};
                    this.getData();
                }

            })
            .catch(err=>{
                console.log(err);
            });
        }else{
            $.notify('Please add at least one row into table!','error');
        }
    },

    editData(row)
    {
        this.fields = {
            id:row.id,
            hr_unit_id:row.hr_unit_id,
            buyer_id:row.buyer_id,
            style_id:row.style_id,
            line_id:row.line_id,
            style_qty: null,
            efficiency: row.efficiency,
            planed_working_hour: row.planed_working_hour,
            target_hndrd_eff_ten_hrs:row.target_hndrd_eff_ten_hrs,
            target_given_eff_ten_hrs:row.target_given_eff_ten_hrs,
            target_given_eff_one_hrs:row.target_given_eff_one_hrs,
            no_of_operator:row.no_of_operator,
            no_of_helper:row.no_of_helper,
            total_manpower:row.total_manpower,
            machine_smv:row.machine_smv,
            manual_smv:row.manual_smv,
            total_smv:row.total_smv,
            planed_target:row.planed_target,
            pitch_time:row.pitch_time,
            total_aml: row.total_aml,
            total_op: row.total_op,
            total_hp:row.total_hp,
            operationLists:[],
        };
        this.fetchStyleTotalQty();
        this.styles = [{buyer_id:row.buyer_id,stl_id:row.style_id,stl_no:row.stl_no+(row.se_name ? ' '+row.se_name : '')}];
        this.modalType = 'Edit';
        this.entryModal = true;
        this.modalTitle = 'Operation Breakdown Edit';
        this.tableLoader = true;
        this.machineList = [];
        this.resetFilter();
        axios
            .get(`/industrial_engineering/operation-breakdown/${row.id}`)
            .then((response) => {
                this.tableLoader = false;
                this.fields.operationLists = response.data.operations;
                this.op_machine_total = response.data.machine_data.op_machine_total;
                this.hp_machine_total = response.data.machine_data.hp_machine_total;
                this.summary = response.data.machine_data.summary;
                this.machineList = Object.values(
                    this.fields.operationLists
                        .flatMap(part => Object.values(part.operations || {}))
                        .reduce((acc, op) => {
                        if (!acc[op.mc_id]) {
                            acc[op.mc_id] = { id: op.mc_id, name: op.machine_name };
                        }
                        return acc;
                        }, {})
                    );
            });
      
    },
    viewDetails(row)
    {
        this.viewData = row;
        this.viewModal = true;
    },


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
.sticky-head{
    position: sticky;
    top: 0;
    background: #0796a5;
    color: white;
    z-index: 9999;
}
.sticky-head2{
    position: sticky;
    top: 50px;
    background: #fff;
    z-index: 9999;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    background: #0796a5;
    color: white;
    z-index: 99;
}
.sticky-head-search{
    position: sticky;
    top: 30px;
    background: #fff;
    z-index: 9999;
}
</style>
