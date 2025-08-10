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
                                    <!-- <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ invoice_no ?? challans }}
                                        {{ order != null ? '- <code>' + order + '</code> - ': '' }}
                                        - {{ clr_name }} - {{ item.art_name != null ? ' - ' + item.art_name : '' }}
                                       
                                    </h5>                                     -->
                                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                        {{ invoice_no || challans }}
                                        - {{ clr_name }}
                                        <code v-if="item.art_name" style="font-size: 16px;"> - {{ item.art_name }} </code>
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
                            
                        </div>
                    </div>


                </div>
                <div class="modal-body p-0">
                    <div class="row">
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
                            <!-- <form> -->
                                <table class="table table-sm table-bordered table-hover roll_table" style="display: table; width: 98vw; margin: 0 auto;">
                                    <thead class="sticky-top">
                                        <tr>
                                            <th scope="col" rowspan="2" class="text-center bg-primary" style="width:20px;">
                                                Sl&nbsp;No.
                                            </th>
                                            <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;" nowrap>
                                                Challan No.
                                            <th scope="col" rowspan="2" class="text-center bg-primary" style="width: 110px;" nowrap>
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
                                            
                                            <th scope="col" rowspan="2" class="text-center" style="width: 110px; position: relative; background-color: #0cb1c4;">
                                                After Color
                                            </th>
                                            <th scope="col" class="text-center" style="width: 110px; background: rgb(108, 178, 235) !important;">Four Point</th>
                                            <th scope="col" class="text-center" style="width: 110px; background: rgb(108, 178, 235) !important;">Shade Shrinkage</th>
                                            <th scope="col" class="text-center" style="width: 110px; background: rgb(108, 178, 235) !important;">Yds.</th>
                                            <th scope="col" class="text-center" style="width: 110px; background: rgb(108, 178, 235) !important;">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input bg-success" id="checkall" v-model="checkAllStatus" @click="checkAll()">
                                                    <label class="custom-control-label" for="checkall">Check all</label>
                                                </div>
                                            </th>
                                        </tr>
                                        
                                    </thead>
                                    <tbody>
                                        <template v-if="filteredInspectionData && filteredInspectionData.length > 0">
                                            <tr v-for="(row, index) in filteredInspectionData" :key="index">
                                                <td class="text-center">
                                                    {{ index + 1 }}
                                                </td>
                                                <td class="text-center" nowrap>
                                                    {{ row.challan_no ?? '' }}
                                                </td>
                                                <td class="text-center" nowrap>
                                                    {{ row.roll_no ?? '' }}
                                                    <span v-if="row.is_claimed" class="mt-2 badge border border-danger text-danger mt-2">Claimed</span>
                                                </td>
                                                <td class="text-center" nowrap>
                                                    {{ row.sup_roll_no ?? '' }}
                                                </td>
                                                <td class="text-center">
                                                    {{ row.style }} | {{ row.order }}
                                                </td>

                                                <td class="text-center">
                                                {{ row.po }}
                                                </td>
                                            
                                                <td class="text-center">
                                                    {{ row.ref_clr_name }}
                                                </td>
                                                <td class="text-center" :class="row.four_point_status == 'No' ? 'bg-danger' : 'bg-success'">
                                                    {{ row.four_point_status }}
                                                </td>
                                                <td class="text-center" :class="row.shade_shrinkage_status == 'No' ? 'bg-danger' : 'bg-success'">
                                                    {{ row.shade_shrinkage_status }}
                                                </td>
                                                <td class="text-center">
                                                    {{ row.inv_yds }}
                                                </td>
                                                <td>
                                                    <input v-if="row.is_claimed == false" :disabled="row.disabled" type="checkbox" :id="`check_${index}`" :name="`check_${index}`" style="margin-right: 5px;" v-model="row.checked" />
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td colspan="10" class="text-center">No Roll Found.</td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            <!-- </form> -->
                            
                            
                        </div>
                    </div>
                    
                    <template v-if="filteredInspectionData && filteredInspectionData.length > 0">
                        <div class="row">
                            <template v-if="canAny(['Fabric Transfer From Inprocess'])">
                                <div class="col-md-2 pb-0 pl-5" style="display: inline-flex">
                                    <div class="d-flex gap-2 flex-wrap" v-for="(unit, u) in units" :key="u">
                                        <div class="custom-control custom-radio custom-radio-color-checked custom-control-inline">
                                            <input type="radio" :id="`customRadio-${unit.label}`" name="customRadio" class="custom-control-input bg-primary me-1" :value="unit.value" v-model="fields.unit">
                                            <label class="custom-control-label" :for="`customRadio-${unit.label}`"> {{ unit.label }} </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-0">
                                    <button type="button" class="btn btn-sm btn-primary" @click="transfer">Transfer</button>
                                </div>
                            </template>
                            
                            <div class="col-md-2 pb-0">
                                <button type="button" class="btn btn-outline-danger btn-sm" :disabled="loader" @click="clearInprocess" tabindex="0">
                                    <i v-if="btnLoader === true" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-times"></i> Clear Inprocess
                                </button>
                            </div>

                            <div class="col-md-2 pb-0" v-if="canAny(['Claim Roll'])">
                                <button type="button" class="btn btn-warning btn-sm" :disabled="loader" @click="claim" tabindex="0">
                                    <i v-if="btnLoaderClaim === true" class="fa fa-spinner fa-spin"></i><i v-else class="las la-undo-alt"></i> Claim Rolls
                                </button>
                            </div>

                            <div class="col-md-2 pb-0" v-if="canAny(['Delete Roll'])">
                                <button type="button" class="btn btn-danger btn-sm" :disabled="loader" @click="deleteRoll" tabindex="0">
                                    <i v-if="btnLoaderDelete === true" class="fa fa-spinner fa-spin"></i><i v-else class="las la-times"></i> Delete Rolls
                                </button>
                            </div>
                            
                        </div>

                        <div class="row" style="margin-top: 10rem;">
                        <div class="col">
                                <div class="alert alert-top alert-info alert-dismissible fade show mb-3 d-flex gap-2" role="alert" style="width: 80%; margin: 0 auto; border: 1px solid #6ce6f4; border-radius: 4px;border-top: 5px solid #6ce6f4; color: #272626;">
                                    <ul>
                                        <li v-if="canAny(['Fabric Transfer From Inprocess'])" style="line-height: 40px;">By clicking on <button type="button" class="btn btn-sm btn-primary" disabled>Transfer</button> upon selection of inprocess roll your selected roll will be transfered to respective unit.</li>
                                        <li style="line-height: 40px;">By clicking on 
                                            <button type="button" class="btn btn-outline-danger btn-sm" disabled>
                                                <i class="fa fa-times"></i> Clear Inprocess
                                            </button> the selected inprocess roll will be marked as bin without hit the stock.</li>
                                        <li v-if="canAny(['Claim Roll'])" style="line-height: 40px;">By clicking on the 
                                            <button type="button" class="btn btn-warning btn-sm" disabled>
                                                <i class="las la-undo-alt"></i> Claim Rolls
                                            </button> upon selection of inprocess rolls will be returned as claim to the supplier.
                                        </li>
                                        <li v-if="canAny(['Delete Roll'])" style="line-height: 40px;">By clicking on the 
                                            <button type="button" class="btn btn-danger btn-sm" disabled>
                                                <i class="las la-times"></i> Delete Rolls
                                            </button> upon selection of inprocess rolls will be deleted.
                                        </li>
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                        </div> 
                        </div>
                    </template>
                    
                </div>
                <div class="modal-footer">
                    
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
            btnLoaderClaim: false,
            btnLoaderDelete: false,
            inspection_data: null,
            invoice_no: null,
            clr_name: null,
            challans: null,
            order: null,
            color: [],
            order_list: [],
            po_list: [],
            pi_list: [],
            units: [],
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
            fields: {
                unit: null,
            }
        };
    },
    props: ["item", "unit"],

    mounted() {
    },
    created() {
        this.invoice_no = this.item.inv_no;
        this.challans = this.item.challan_no;
        this.order = this.item.order_code;
        this.clr_name = this.item.color;
        // this.clr_name = this.item.ref_clr_name;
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
        async claim () {
            let checkedRolls = this.inspection_data.filter(data => data.checked).map(d => d.roll_no);

            if (checkedRolls == 0) {
                $.notify("Please select at least one roll", 'error');
            } else {
                let concent = confirm("Are you sure you want to claimed the checked rolls?");

                if (concent) {
                    this.btnLoaderClaim = true;
                    await http.post("/store_inventory/claim-rolls", {
                        rolls: checkedRolls,
                        unit: this.fields.unit
                    })
                    .then(res => {
                        if (res.status == 200) {
                            $.notify(res.data.message, res.data.status);

                            setTimeout(() => {
                                this.$emit('hideModal');
                            }, 500);
                        }
                    })
                    .catch(err => {
                        if (err && err.response && err.response.data && err.response.data.status == 400) {
                            $.notify(err.response.data.message, err.response.data.status);
                        }
                    })
                    .finally(() => {
                        this.btnLoaderClaim = false;
                    });
                }
            }
        },
        async deleteRoll () {
            let checkedRolls = this.inspection_data.filter(data => data.checked).map(d => d.roll_no);

            if (checkedRolls == 0) {
                $.notify("Please select at least one roll", 'error');
            } else {
                let concent = confirm("Are you sure you want to delete the checked rolls?");

                if (concent) {
                    this.btnLoaderDelete = true;
                    await http.post("/store_inventory/delete-rolls", {
                        rolls: checkedRolls,
                        unit: this.fields.unit
                    })
                    .then(res => {
                        if (res.status == 200) {
                            $.notify(res.data.message, res.data.status);

                            setTimeout(() => {
                                this.$emit('hideModal');
                            }, 500);
                        }
                    })
                    .catch(err => {
                        if (err && err.response && err.response.data && err.response.data.status == 400) {
                            $.notify(err.response.data.message, err.response.data.status);
                        }
                    })
                    .finally(() => {
                        this.btnLoaderDelete = false;
                    });
                }
            }
        },
        async transfer() {
            let checkedRolls = this.inspection_data.filter(data => data.checked);

            if (checkedRolls == 0) {
                $.notify("Please select at least one roll", 'error');
            } else {
                let concent = confirm("Are you sure you want to transfer the checked rolls?");

                if (concent) {
                    await http.post("/store_inventory/transfer-from-gate-in-to-inventory", {
                        rolls: checkedRolls,
                        unit: this.fields.unit
                    })
                    .then(res => {
                        if (res.status == 200) {
                            $.notify(res.data.message, res.data.status);

                            setTimeout(() => {
                                this.$emit('hideModal');
                            }, 500);
                        }
                    })
                    .catch(err => {
                        if (err && err.response && err.response.data && err.response.data.status == 400) {
                            $.notify(err.response.data.message, err.response.data.status);
                        }
                    });
                }
            }
        },
        checkAll() {
            setTimeout(() => {
                this.inspection_data = Object.values(this.inspection_data)
                // .filter(r => {
                //     return r.is_claimed == false;
                // })
                .map(r => {
                    if (r.is_claimed == false) {
                        r.checked = this.checkAllStatus;
                    }

                    return r;
                });
            }, 50);
        },
        getFabricRollData() {
            console.log(this.item);
            this.color = [],
            this.order_list = [],
            this.po_list = [],
            this.pi_list = [],
            http
                .get(
                    "/store_inventory/inspection-entry-from-gate-in-to-inventory",
                    {
                        params: {
                            order_id: this.item.order_id,
                            // challan_no: this.item.challan_no,
                            gi_id: this.item.gi_ids,
                            aw_clr_id: this.item.aw_clr_id,
                            art_id: this.item.art_id,
                            unit_id: this.item.unit_id,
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
                        this.units = response.data.units;
                        // this.filterShrinkageGroup('load');
                        this.loader = false;
                        if (Object.values(this.inspection_data).length > 0) {
                            this.number_of_wash = Object.values(this.inspection_data[0].wash_data).length;
                        }
                    }
                })
                .catch((err) => {
                    this.loader = false;
                });
        },
        clearInprocess(event) {
            event.preventDefault();
            let self = this;
            let counter = 0;
            Object.values(self.inspection_data).forEach((item) => {
                if (!item.order_id) {
                    counter++;
                }
            });
            if (counter === 0) {
                let concent = confirm("Are you sure you want to clear the checked rolls from inprocess?");

                if (concent) {
                    self.btnLoader = true;
                    let ids = [];
                    this.inspection_data.map(r => {
                        if (r.checked) { 
                            ids.push(r.id);
                        }
                    });

                    http.get("/store_inventory/transfer-to-bin-without-stock", {
                        params: { "ids": ids, "unit": this.unit }
                    }).then(res => {
                        $.notify(res.data.message, "success");

                        this.$emit('hideModal');
                    });
                }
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
