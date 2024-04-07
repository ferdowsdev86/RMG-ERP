<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">
        <div class="modal-dialog modal-lg right-modal-width w-100" role="document" style="width:100% !important;">
            <div class="modal-content" style="overflow-y: hidden; overflow-x: hidden;">
                <div class="modal-header" style="position: sticky; top: 0; background-color: inherit; z-index: 1055;">
                    <div class="row">
                        <div class="col-md-5">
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
                        <div class="col-sm-5" style="padding-right:0px;padding-left:5px;">
                            <div class="alert bg-white alert-primary" role="alert" v-if="selectionMessage.length > 0">
                              <div class="iq-alert-text" v-html="selectionMessage"></div>
                           </div> 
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
                                        <!-- <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Supplier Length (Yds.)
                                        </th> -->
                                        <th scope="col" rowspan="2" class="text-center bg-primary">
                                            Style | Order
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary">
                                            PO No
                                        </th>
                                        <!-- <th scope="col" rowspan="2" class="text-center bg-primary">
                                            PI No
                                        </th> -->


                                        <!-- <th scope="col" class="text-center bg-primary" style="width: 110px;">
                                            Style No
                                        </th> -->

                                        <!-- <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Actual Width
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Shrinkage Group
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Shade
                                        </th> -->
                                        
                                        <th scope="col" rowspan="2" class="text-center" style="width: 110px; position: relative; background-color: #0cb1c4;">
                                            After Color
                                        </th>
                                        <!-- <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Avg. Shrinkage Length
                                        </th>
                                        <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;">
                                            Avg. Shrinkage Width
                                        </th> -->
                                        
                                        <!-- <template v-for="(wash_index,m) in number_of_wash">
                                            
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
                                        </template> -->
                                        <th scope="col" class="text-center" style="width: 110px; background: rgb(108, 178, 235) !important;">Four Point</th>
                                        <th scope="col" class="text-center" style="width: 110px; background: rgb(108, 178, 235) !important;">Shade Shrinkage</th>
                                        <th scope="col" class="text-center" style="width: 110px; background: rgb(108, 178, 235) !important;">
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
                                        <!-- <td class="text-center">
                                            {{ row.inv_yds }}
                                        </td> -->
                                        <td class="text-center">
                                            {{ row.order_id.length > 0 && Object.values(order_list)[Object.values(order_list).findIndex(r => r.order_id = row.order_id)] ? Object.values(order_list)[Object.values(order_list).findIndex(r => r.order_id = row.order_id)].style_order : '-' }}
                                        </td>

                                        <td class="text-center">
                                            {{ row.po_id.length > 0 && Object.values(po_list)[Object.values(po_list).findIndex(r => r.po_id = row.po_id)] ? Object.values(po_list)[Object.values(po_list).findIndex(r => r.po_id = row.po_id)].po_no : '-' }}
                                        </td>
                                        <!-- <td class="text-center">
                                            {{ row.gi_child_id.length > 0 && Object.values(pi_list)[Object.values(pi_list).findIndex(r => r.po_id = row.gi_child_id)] ? Object.values(pi_list)[Object.values(pi_list).findIndex(r => r.po_id = row.gi_child_id)].pi_no : '-' }}
                                        </td> -->
                                        <!-- <td class="text-center">
                                            {{ row.stl_no }}
                                        </td> -->

                                        <!-- <td class="text-center">
                                            {{ row.act_width }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.shrinkage_group }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.shade }}
                                        </td> -->
                                        <!-- <template v-for="(wash, w_i) in row.wash_data">
                                            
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
                                        </template> -->
                                        <td class="text-center">
                                            {{ row.ref_clr_name }}
                                            <!-- {{ row.after_clr_id && row.after_clr_id.length > 0 && Object.values(color)[Object.values(color).findIndex(r => r.clr_id = row.after_clr_id)] ? Object.values(color)[Object.values(color).findIndex(r => r.clr_id = row.after_clr_id)].clr_name : '-' }} -->
                                        </td>
                                        <!-- <td class="text-center">
                                            {{ row.avg_shrinkage_length }}
                                        </td>
                                        <td class="text-center">
                                            {{ row.avg_shrinkage_width }}
                                        </td> -->
                                        <td class="text-center" :class="row.four_point_status == 'No' ? 'bg-danger' : 'bg-success'">
                                            {{ row.four_point_status }}
                                        </td>
                                        <td class="text-center" :class="row.shade_shrinkage_status   == 'No' ? 'bg-danger' : 'bg-success'">
                                            {{ row.shade_shrinkage_status }}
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

        selectionMessage() {
            if (this.inspection_data != null) {
                let inspectionData = Object.values(this.inspection_data);

                let numberOfRoll = 0;
                let numberOfYds = 0;

                inspectionData.map(f => {
                    if (f.checked) {
                        numberOfRoll++;
                        numberOfYds += parseFloat(f.inv_yds)
                    }
                });

                if (numberOfRoll == 0) {
                    return '';
                }

                return `<strong>${numberOfRoll} ${numberOfRoll > 1 ? 'rolls' : 'roll'}</strong> with <strong>${numberOfYds} ${numberOfYds > 1 ? 'Yds' : 'Yd'}</strong> is going to be marked as bin without updating stock`;
            }
            
            return '';
        }
    },
    methods: {
        checkAll() {
            setTimeout(() => {
                this.inspection_data = Object.values(this.inspection_data).map(r => {
                    r.checked = this.checkAllStatus;

                    return r;
                });
            }, 50);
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
                        // this.filterShrinkageGroup('load');
                        this.loader = false;
                        if (Object.values(this.inspection_data).length > 0) {
                            this.number_of_wash = Object.values(this.inspection_data[0].wash_data).length;
                        }
                    }
                });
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
                });
            } else {
                $.notify('Please select order', 'error');
            }

        },
        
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
