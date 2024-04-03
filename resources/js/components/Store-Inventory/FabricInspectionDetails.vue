<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">
        <div class="modal-dialog modal-lg right-modal-width w-100" role="document" style="width:100% !important;">
            <div class="modal-content" style="overflow-y: hidden; overflow-x: hidden;">
                <div class="modal-header" style="position: sticky; top: 0; background-color: inherit; z-index: 1055;">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6 pr-0" style="display: flex;align-items: start;">
                                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                                        data-placement="top" title="" data-original-title="Back to BTB List">
                                        <i class="las la-chevron-right"></i>
                                    </a>
                                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ invoice_no }}
                                        - {{ clr_name }} -
                                        <span style="font-size: 1.2em;" v-if="(typeof pi_list[0]) !== 'undefined'">
                                            {{ pi_list[0].art_name }}
                                        </span>
                                    </h5>                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2" style="padding-right:0px;padding-left:5px;">
                                              
                        </div>
                        <div class="col-md-2 text-right">
                            <a class="prev_btn btn btn-danger btn-sm mr-3" data-toggle="tooltip" data-dismiss="modal"
                                @click="$emit('hideModal')"><i class="las la-times"></i> Close
                            </a>
                            <button type="button" class="btn btn-primary btn-sm" :disabled="loader" @click="save" tabindex="0">
                                <i v-if="btnLoader === true" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i>
                                Save
                            </button>
                        </div>
                    </div>


                </div>
                <div class="modal-body p-0">
                    <div v-if="loader">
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
                    <div v-else class="w-100 table-responsive" style="max-height: calc(100vh - 150px);">
                        <form>
                            <table class="table table-sm table-bordered table-hover roll_table" style="display: table;">
                                <thead class="sticky-top">
                                    <tr>
                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width:20px;">
                                            Sl&nbsp;NO
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Roll&nbsp;No.
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Sup&nbsp;Roll&nbsp;No.
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Supplier Length (Yds.)
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary">
                                            Style | Order
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary">
                                            PO No
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary">
                                            PI No
                                        </th>


                                        <!-- <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Style No
                                        </th> -->

                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Actual Width
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Shrinkage Group
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Shade
                                        </th>
                                        
                                        <th scope="col" rowspan="2" class="text-center" style="width: 110px; position: relative; background-color: #0cb1c4;">
                                            After Color
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Avg. Shrinkage Length
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Avg. Shrinkage Width
                                        </th>
                                        
                                        <template v-for="(wash_index,m) in number_of_wash">
                                            
                                            <th scope="col" class="text-center" :key="m+'_9'"
                                                :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                style="width: 110px;">
                                                Avg Length
                                            </th>
                                            <th scope="col" class="text-center" :key="m+'_10'"
                                                :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                style="width: 110px;">
                                                Avg Width
                                            </th>
                                            <th scope="col" class="text-center" :key="m+'_11'"
                                                :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                style="width: 110px;">
                                                Shrinkage Length
                                            </th>
                                            <th scope="col" class="text-center" :key="m+'_12'"
                                                :style="(wash_index % 2) == 0 ? 'background: #fc9e5b!important;' : 'background:  #6cb2eb !important;'"
                                                style="width: 110px;">
                                                Shrinkage Width
                                            </th>
                                        </template>
                                        <th>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input bg-success" id="checkall" v-model="checkAllStatus" @click="checkAll()">
                                                <label class="custom-control-label" for="checkall">Check all</label>
                                            </div>
                                        </th>
                                    </tr>
                                    
                                </thead>
                                <tbody>

                                    <tr v-for="(row, index) in filteredInspectionData" :key="index">
                                        <td class="text-center">
                                            {{ index + 1 }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.roll_no ?? '' }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.sup_roll_no ?? '' }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.inv_yds }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.order_id.length > 0 && Object.values(order_list)[Object.values(order_list).findIndex(r => r.order_id = row.order_id)] ? Object.values(order_list)[Object.values(order_list).findIndex(r => r.order_id = row.order_id)].style_order : '-' }}
                                        </td>

                                        <td class="text-center">
                                            {{ row.po_id.length > 0 && Object.values(po_list)[Object.values(po_list).findIndex(r => r.po_id = row.po_id)] ? Object.values(po_list)[Object.values(po_list).findIndex(r => r.po_id = row.po_id)].po_no : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.gi_child_id.length > 0 && Object.values(pi_list)[Object.values(pi_list).findIndex(r => r.po_id = row.gi_child_id)] ? Object.values(pi_list)[Object.values(pi_list).findIndex(r => r.po_id = row.gi_child_id)].pi_no : '-' }}
                                        </td>
                                        <!-- <td class="text-center">
                                            {{ row.stl_no }}
                                        </td> -->

                                        <td class="text-center">
                                            {{ row.act_width }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.shrinkage_group }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.shade }}
                                        </td>
                                        <template v-for="(wash, w_i) in row.wash_data">
                                            
                                            <td :key="index+'_'+w_i+'_9'" class="text-center">
                                                {{ wash.avg_length }}
                                            </td>
                                            <td :key="index+'_'+w_i+'_10'" class="text-center">
                                                {{ wash.avg_width }}
                                            </td>
                                            <td :key="index+'_'+w_i+'_11'" class="text-center">
                                                {{ wash.shrinkage_length }}
                                            </td>
                                            <td :key="index+'_'+w_i+'_12'" class="text-center">
                                                {{ wash.shrinkage_width }}
                                            </td>
                                        </template>
                                        <td class="text-center">
                                            {{ row.after_clr_id && row.after_clr_id.length > 0 && Object.values(color)[Object.values(color).findIndex(r => r.clr_id = row.after_clr_id)] ? Object.values(color)[Object.values(color).findIndex(r => r.clr_id = row.after_clr_id)].clr_name : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.avg_shrinkage_length }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.avg_shrinkage_width }}
                                        </td>
                                        <td>
                                            <input type="checkbox" :id="`check_${index}`" :name="`check_${index}`" style="margin-right: 5px;" v-model="row.checked" />
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <!-- <span>Total Page {{ total_page }}</span>
                    <span>Showing Page {{ parseInt(current_page) + 1 }}</span>
                    <button class="btn btn-sm" :class="current_page === 0 ? 'btn-secondary' : 'btn-info'"  @click="current_page--" :disabled="current_page === 0">Prev</button>
                    <button class="btn btn-sm" :class="current_page === (parseInt(total_page) - 1) ? 'btn-secondary' : 'btn-info'" @click="current_page++" :disabled="current_page === (parseInt(total_page) - 1)">Next</button> -->
                </div>
            </div>
        </div>
        
    </div>
</template>

<script>

import { http } from "@/http";

export default {
    name: "FabricInspectionDetails",
    data() {
        return {
            printDialog: false,
            allPrint: false,
            additionalInfoBtnLoader: false,
            additional_info_dialog: false,
            additional_info_input: {
                garments_qty: null,
                group_qty: null,
                ex_factory_dt: null,
                season: null,
                pc9_or_style: null,
                wash_detail: null,
                fabric_content: null,
                fabric_stretchability: null,
                fabric_weight: null,
                measurement_complete_dt: null,
            },
            number_of_wash: 1,
            // shrinkage_sheet: 0,
            shrinkage_sheets:[
                // {'id':'0','name':'100%Cotton'},
                // {'id':'1','name':'Spandex'},
                {'id':'0','name':'All Cotton & Spandex'},
                {'id':'1','name':'Bi-stretch'},
            ],
            loader: true,
            btnLoader: false,
            inspection_data: null,
            invoice_no: null,
            clr_name: null,
            color: [],
            order_list: [],
            po_list: [],
            pi_list: [],
            tableData: [
                {
                    column: 0,
                    input_name_prefix: null,
                },
                {
                    column: 1,
                    input_name_prefix: 'actual-width',
                },
                {
                    column: 2,
                    input_name_prefix: 'shrinkage-group',
                },
                {
                    column: 3,
                    input_name_prefix: 'shade',
                },
                {
                    column: 4,
                    input_name_prefix: 'before-wash-length',
                },
                {
                    column: 5,
                    input_name_prefix: 'length-1',
                },
                {
                    column: 6,
                    input_name_prefix: 'length-2',
                },
                {
                    column: 7,
                    input_name_prefix: 'length-3',
                },
                {
                    column: 8,
                    input_name_prefix: 'before-wash-width',
                },
                {
                    column: 9,
                    input_name_prefix: 'width-1',
                },
                {
                    column: 10,
                    input_name_prefix: 'width-2',
                },
                {
                    column: 11,
                    input_name_prefix: 'width-3',
                },
            ],
            common_before_wash_length: [],
            common_before_wash_width: [],
            shrinkage_group: [],
            shrinkage_group_data: [],
            filter_roll_no: null,
            filter_sup_roll_no: null,
            filter_inv_yds: null,
            filter_shrinkage_group: null,
            filter_shade: null,
            total_page:0,
            current_page:0,
            slip_data: {},
            gate_in_data: {},
            checkedRolesForBulkAssignColor: [],
            blukColor: null,
            checkAllStatus: false,
        };
    },
    props: ["item", "unit"],

    mounted() {
    },
    created() {
        this.invoice_no = this.item.inv_no;
        this.clr_name = this.item.ref_clr_name;
        this.item.shrinkage_sheet = this.item.shrinkage_sheet == ''?'0':this.item.shrinkage_sheet;
        this.getFabricRollData();
    },
    computed: {
        filteredInspectionData: function () {
            let filteredInspection = this.inspection_data;

            return filteredInspection;
        },
    },
    methods: {
        checkAll() {
            setTimeout(() => {
                this.inspection_data = Object.values(this.inspection_data).map(r => {
                    r.checked = this.checkAllStatus;

                    return r;
                });
            }, 200);
            
        },
        changeBulkColor() {
            let inspectionData = Object.values(this.inspection_data);
            this.checkedRolesForBulkAssignColor.forEach(rollId => {
                let index = inspectionData.findIndex(data => {
                    return data.id == rollId
                })

                if (index != -1) {
                    inspectionData[index].after_clr_id = this.blukColor
                }
            })
            this.inspection_data = inspectionData;
        },
        checkAllForBulkColorAssign() {
            this.isCheckAll = !this.isCheckAll;
            this.checkedRolesForBulkAssignColor = [];
            if(this.isCheckAll)
            {
                Object.values(this.inspection_data).forEach((roll) => {
                    if(!(this.checkedRolesForBulkAssignColor).includes(roll.id)) {
                        this.checkedRolesForBulkAssignColor.push(roll.id);
                    }
                });
            }
        },
        additional_info_modal() {
            this.additionalInfoBtnLoader = false;

            this.additional_info_input.garments_qty = null;
            this.additional_info_input.group_qty = null;
            this.additional_info_input.ex_factory_dt = null;
            this.additional_info_input.season = null;
            this.additional_info_input.pc9_or_style = null;
            this.additional_info_input.wash_detail = null;
            this.additional_info_input.fabric_content = null;
            this.additional_info_input.fabric_stretchability = null;
            this.additional_info_input.fabric_weight = null;
            this.additional_info_input.measurement_complete_dt = null;
            axios
                .get(
                    "/store_inventory/inspection/fabric-inspection-additional-info-get",
                    {
                        params: {
                            gate_in_id: this.item.gate_in_id,
                            ref_clr_name: this.item.ref_clr_name,
                            reference_clr_id: this.item.reference_clr_id,
                            reference_clr_code: this.item.reference_clr_code,
                            stl_id: this.item.stl_id,
                        },
                    }
                )
                .then((response) => {
                    if (response.data.type === "success" && response.data.value) {
                        this.additional_info_input.garments_qty = response.data.value.garments_qty;
                        this.additional_info_input.group_qty = response.data.value.group_qty;
                        this.additional_info_input.ex_factory_dt = response.data.value.ex_factory_dt;
                        this.additional_info_input.season = response.data.value.season;
                        this.additional_info_input.pc9_or_style = response.data.value.pc9_or_style;
                        this.additional_info_input.wash_detail = response.data.value.wash_detail;
                        this.additional_info_input.fabric_content = response.data.value.fabric_content;
                        this.additional_info_input.fabric_stretchability = response.data.value.fabric_stretchability;
                        this.additional_info_input.fabric_weight = response.data.value.fabric_weight;
                        this.additional_info_input.measurement_complete_dt = response.data.value.measurement_complete_dt;
                    }
                    this.additional_info_dialog = true;
                });
        },
        additional_info_update_or_create() {
            this.additionalInfoBtnLoader = true;
            axios
                .post(
                    "/store_inventory/inspection/fabric-inspection-additional-info-update",
                    {
                        gate_in_id: this.item.gate_in_id,
                        ref_clr_name: this.item.ref_clr_name,
                        reference_clr_id: this.item.reference_clr_id,
                        reference_clr_code: this.item.reference_clr_code,
                        stl_id: this.item.stl_id,
                        additional_info_input: this.additional_info_input,
                    },
                )
                .then((response) => {
                    if (response.data.type === "success") {
                        $.notify(response.data.message, response.data.type);
                        this.additionalInfoBtnLoader = false;
                        this.additional_info_dialog = false;
                    }
                });
        },
        no_of_wash_generate(number) {
            this.number_of_wash = this.number_of_wash + number;
            if (this.number_of_wash == '0') {
                this.number_of_wash = 1;
            }
            let pre_wash_count = Object.values(this.inspection_data[0].wash_data).length;

            if (this.number_of_wash < pre_wash_count) {
                let def_bet_pre_to_new = pre_wash_count - this.number_of_wash;
                Object.values(this.inspection_data).forEach(ins_data => {
                    // Object.values(ins_data).forEach(ins => {
                        for (let i = 0; i < def_bet_pre_to_new; i++) {
                            ins_data.wash_data.pop()
                        }
                    // });
                });
            }

            if (this.number_of_wash > pre_wash_count) {
                let def_bet_pre_to_new = this.number_of_wash - pre_wash_count;
                Object.values(this.inspection_data).forEach(ins_data => {
                    // Object.values(ins_data).forEach(ins => {
                        for (let i = 0; i < def_bet_pre_to_new; i++) {
                            ins_data.wash_data.push({
                                id: null,
                                before_wash_length: '50',
                                length_1: null,
                                length_2: null,
                                length_3: null,
                                before_wash_width: '50',
                                width_1: null,
                                width_2: null,
                                width_3: null,
                                avg_length: null,
                                avg_width: null,
                                shrinkage_length: null,
                                shrinkage_width: null,
                            });
                        }
                    // });
                });
            }
        },
        common_before_wash_length_calc(index) {
            Object.values(this.inspection_data).forEach(item => {
                item.wash_data[index].before_wash_length = this.common_before_wash_length[index];
                this.calculate_avg_length(item, index);
            });
        },
        common_before_wash_width_calc(index) {
            Object.values(this.inspection_data).forEach(item => {
                item.wash_data[index].before_wash_width = this.common_before_wash_width[index];
                this.calculate_avg_width(item, index);
            });
        },
        setStyle(row) {
            let order_data = this.order_list.filter(order => parseInt(order.order_id) === parseInt(row.order_id))[0];
            row.stl_id = order_data.stl_id;
        },
        getFabricRollData() {
            this.color = [],
            this.order_list = [],
            this.po_list = [],
            this.pi_list = [],
            axios
                .get(
                    "/store_inventory/inspection-entry-from-gate-in-to-inventory",
                    {
                        params: {
                            // challan_no: this.item.challan_no,
                            gate_in_id: this.item.gate_in_id,
                            ref_clr_name: this.item.ref_clr_name,
                            reference_clr_id: this.item.reference_clr_id,
                            reference_clr_code: this.item.reference_clr_code,
                            stl_id: this.item.stl_id,
                        },
                    }
                )
                .then((response) => {
                    if (response.data.type === "success") {
                        this.total_page = _.chunk(response.data.inspection_data,30).length;
                        this.current_page = 0;
                        this.inspection_data = response.data.inspection_data;
                        this.color = response.data.color;
                        this.order_list = response.data.order_list;
                        this.po_list = response.data.po_list;
                        this.pi_list = response.data.gate_id_details;
                        this.gate_in_data = response.data.gate_in_data;
                        this.shrinkage_group_data = response.data.shrinkage_group;
                        this.filterShrinkageGroup('load');
                        this.loader = false;
                        if (Object.values(this.inspection_data).length > 0) {
                            this.number_of_wash = Object.values(this.inspection_data[0].wash_data).length;
                        }
                    }
                });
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

                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more row are exist !', 'error');
                }
            }
        },
        focusRight(event, roll, column, dynamic_column = '') {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);


            if (index < inputs.length) {

                const current_input = event.target.name

                const current_input_prefix = current_input.split('_')[0];

                let new_input = ''
                this.tableData.forEach((val) => {
                    if (val.column == column + 1) {
                        new_input = val.input_name_prefix + dynamic_column;
                    }
                });
                const current_input_sl = current_input.split('_')[1]
                new_input += '_' + current_input_sl;
                let focusInput = document.getElementsByName(new_input)[0];
                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more column are exist !', 'error');
                }
            }
        },
        focusLeft(event, roll, column, dynamic_column = '') {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);


            if (index < inputs.length) {

                const current_input = event.target.name

                const current_input_prefix = current_input.split('_')[0];

                let new_input = ''
                this.tableData.forEach((val) => {
                    if (val.column == column - 1) {
                        new_input = val.input_name_prefix + dynamic_column;
                    }
                });

                const current_input_sl = current_input.split('_')[1]
                new_input += '_' + current_input_sl;

                let focusInput = document.getElementsByName(new_input)[0];
                if (focusInput) {
                    focusInput.focus()
                } else {
                    $.notify('No more column are exist !', 'error');
                }
            }
        },
        length_1_input(row, index) {
            row.wash_data[index].length_2 = row.wash_data[index].length_3 = row.wash_data[index].length_1;
            this.calculate_avg_length(row, index);
        },
        calculate_avg_length(row, index) {
            let avg = 0;
            avg = parseFloat(row.wash_data[index].length_1 ? row.wash_data[index].length_1 : 0) + parseFloat(row.wash_data[index].length_2 ? row.wash_data[index].length_2 : 0) + parseFloat(row.wash_data[index].length_3 ? row.wash_data[index].length_3 : 0);
            avg = parseFloat(avg / 3).toFixed(2);
            row.wash_data[index].avg_length = avg;

            let shrinkageGroup = 0;
            shrinkageGroup = (((parseFloat(avg) - parseFloat(row.wash_data[index].before_wash_length ? row.wash_data[index].before_wash_length : 0)) / parseFloat(row.wash_data[index].before_wash_length ? row.wash_data[index].before_wash_length : 0)) * 100);
            row.wash_data[index].shrinkage_length = parseFloat(shrinkageGroup).toFixed(2) + ' %';

            let avg_shrinkage_length = 0;
            Object.values(row.wash_data).forEach(val => {
                avg_shrinkage_length += parseFloat(val.shrinkage_length || 0);
            });
            row.avg_shrinkage_length = parseFloat(avg_shrinkage_length / this.number_of_wash).toFixed(2) + ' %';
            this.calculate_shrinkage_group(row);
        },
        width_1_input(row, index) {
            row.wash_data[index].width_2 = row.wash_data[index].width_3 = row.wash_data[index].width_1;
            this.calculate_avg_width(row, index);
        },
        calculate_avg_width(row, index) {
            let avg = 0;
            avg = parseFloat(row.wash_data[index].width_1 ? row.wash_data[index].width_1 : 0) + parseFloat(row.wash_data[index].width_2 ? row.wash_data[index].width_2 : 0) + parseFloat(row.wash_data[index].width_3 ? row.wash_data[index].width_3 : 0);
            avg = parseFloat(avg / 3).toFixed(2);
            row.wash_data[index].avg_width = avg;

            let shrinkageGroup = 0;
            shrinkageGroup = (((parseFloat(avg) - parseFloat(row.wash_data[index].before_wash_width ? row.wash_data[index].before_wash_width : 0)) / parseFloat(row.wash_data[index].before_wash_width ? row.wash_data[index].before_wash_width : 0)) * 100);
            row.wash_data[index].shrinkage_width = parseFloat(shrinkageGroup).toFixed(2) + ' %';

            let avg_shrinkage_width = 0;
            Object.values(row.wash_data).forEach(val => {
                avg_shrinkage_width += parseFloat(val.shrinkage_width || 0);
            });
            row.avg_shrinkage_width = parseFloat(avg_shrinkage_width / this.number_of_wash).toFixed(2) + ' %';
            this.calculate_shrinkage_group(row);
        },
        calculate_shrinkage_group(row) {

            if (row.avg_shrinkage_length != null && row.avg_shrinkage_width != null) {
                let avg_shrinkage_length = parseFloat(row.avg_shrinkage_length);
                let avg_shrinkage_width = parseFloat(row.avg_shrinkage_width);

                let shrinkage_group;
                if (this.number_of_wash == 1) {
                    shrinkage_group = Object.values(this.shrinkage_group).filter(stage => stage.stage == "one");
                } else {
                    shrinkage_group = Object.values(this.shrinkage_group).filter(stage => stage.stage == "many");
                }
                // console.log(shrinkage_group);
                /*if(this.item.b_id == '68' && this.item.shrinkage_sheet == '1'){
                    shrinkage_group = Object.values(shrinkage_group).filter(stage => stage.buyer_id == "68");
                }else{
                    shrinkage_group = Object.values(shrinkage_group).filter(stage => stage.buyer_id == "0");
                }*/
                // console.log(shrinkage_group);
                // console.log(avg_shrinkage_length,avg_shrinkage_width,shrinkage_group);
                Object.values(shrinkage_group).forEach(val => {
                    if (((val.min_length_percentage <= avg_shrinkage_length && val.max_length_percentage >= avg_shrinkage_length) || (val.max_length_percentage <= avg_shrinkage_length && val.min_length_percentage >= avg_shrinkage_length)) && ((val.min_width_percentage <= avg_shrinkage_width && val.max_width_percentage >= avg_shrinkage_width) || (val.max_width_percentage <= avg_shrinkage_width && val.min_width_percentage >= avg_shrinkage_width))) {
                        row.shrinkage_group = val.group;
                        // console.log(val.group);
                    }
                });
            }
        },
        save(event) {
            event.preventDefault();
            let self = this;
            let counter = 0;
            Object.values(self.inspection_data).forEach((item) => {
                if (!item.order_id) {
                    counter++;
                }
            });
            if (counter === 0) {
                self.btnLoader = true;
                let ids = [];
                this.inspection_data.map(r => {
                    if (r.checked) { 
                        ids.push(r.id);
                    }
                });
                // console.log(ids);

                http.get("/store_inventory/transfer-to-bin-without-stock", {
                    params: { "ids": ids, "unit": this.unit }
                }).then(res => {
                    $.notify(res.data.message, "success");

                    this.$emit('hideModal');
                    // console.log(res)
                });
                
                // axios.post("/store_inventory/inspection/fabric-inspection-bulk-store", { inspection_data: this.inspection_data, shrinkage_sheet: this.item.shrinkage_sheet, gate_id:this.item.gate_id })
                //     .then(function (response) {
                //         $.notify(response.data.message, response.data.type);
                //         self.btnLoader = false;
                //         // self.$emit('hideModal');
                //         // if (response.data.type === "success") {
                //         //     setTimeout(function () {
                //         //         window.location.href =
                //         //             window.location.origin +
                //         //             "/store_inventory/inspection/fabric-inspection";
                //         //     }, 500);
                //         // }


                //     });
            } else {
                $.notify('Please select order', 'error');
            }

        },
        filterShrinkageGroup(type){
            if(this.item.b_id == '68' && this.item.shrinkage_sheet == '1'){
                this.shrinkage_group = Object.values(this.shrinkage_group_data).filter(stage => stage.buyer_id == "68");
            }else{
                this.shrinkage_group = Object.values(this.shrinkage_group_data).filter(stage => stage.buyer_id == "0");
            }
            if(type == 'change'){
                $('.app-loader').show();
                Object.values(this.inspection_data).forEach(row => {
                    if (row.avg_shrinkage_length != null && row.avg_shrinkage_width != null) {
                        this.calculate_shrinkage_group(row);
                    }
                });
                $('.app-loader').hide();
            }
        },
        shrinkageGroupOnChange(){
            // $('.app-loader').show();
            this.filterShrinkageGroup('change');
            // $('.app-loader').hide();
        },
        printSlip(roll_no, roll, color) {
            this.printDialog = false;
            roll.barcode_status = '1';
            // roll.article = article;
            // roll.composition = this.pi_list[0].composition;
            // this.updateBarcodeStatus(roll);
            setTimeout(() => {
                this.slip_data.roll = roll;
                this.slip_data.roll_no = roll_no;
                this.slip_data.inv_yds = roll.inv_yds;
                this.slip_data.sup_roll_no = roll.sup_roll_no;
                this.slip_data.article = roll.article;
                this.slip_data.color = color;
                this.slip_data.gate_in_data = this.gate_in_data;
                // console.log(this.slip_data, roll);
                this.printDialog = true;
            }, 10);
        },
        printAllSlip() {
            this.allPrint = true;
            setTimeout(() => {
                this.allPrint = false;
            }, 10);
        }
    },
};
</script>

<style scoped>
.bt-1 {
    border-top: 1px solid #000;
    width: 137px !important;
}

.fixed-a4-height table.table-bordered>tbody>tr>td {
    border: 1px solid #000;
}

.bb-2 {
    border-bottom: 2px solid #000;
}

.bb-1 {
    border-bottom: 1px solid #000;
    font-size: 9pt !important;
}

.bb-2 p {
    margin-left: 10px !important;
    font-family: "Z003";
    font-size: 20px !important;
}

.br-2 {
    border-right: 3px solid #000;
    margin-top: 5px;
}

.fixed-a4-height {
    height: 800px !important;
    min-height: 800px !important;
}

.modal-footer {
    position: sticky;
    bottom: 0;
    background-color: inherit;
    /* [1] */
    z-index: 1055;
    /* [2] */
}

span {
    font-size: 12px;
}

.roll_table tr>th:first-child,
tr>td:first-child {
    position: sticky;
    left: 0;
    z-index: 999;
    background: white;
}

.roll_table tr>th:nth-child(2),
tr>td:nth-child(2) {
    position: sticky;
    left: 42px;
    z-index: 999;
    background: white;
}

.roll_table tr>th:nth-child(3),
tr>td:nth-child(3) {
    position: sticky;
    left: 132px;
    z-index: 999;
    background: white;
}

.roll_table tr>th:nth-child(4),
tr>td:nth-child(4) {
    position: sticky;
    left: 213px;
    z-index: 999;
    background: white;
}

.roll_table tr:hover td:first-child,
.roll_table tr:hover td:nth-child(2),
.roll_table tr:hover td:nth-child(3),
.roll_table tr:hover td:nth-child(4) {
    background: #deefbc !important;
}

/* .roll_table tr:nth-child(odd) td {
   background: white;
}

.roll_table tr:nth-child(even) td {
   background: white;
} */
</style>
