<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Create New Challan
                        </h5>
                    </div>
                    <div class="d-flex">
                        <div class="mb-0 mr-2 mt-1">
                            <span style="font-size: 16px; font-weight: 700;">Checked: </span>
                        </div>
                        <div class="form-group has-float-label mb-0 mr-2">
                            <input type="text" id="total_roll" :value="totalRoll" style="width: 120px;" class="form-control text-center" readonly>
                            <label for="total_roll">Total Roll</label>
                        </div>
                        <div class="form-group has-float-label mb-0 mr-2">
                            <input type="text" id="total_roll" :value="totalRollQuantity" style="width:150px;" class="form-control text-center" readonly>
                            <label for="total_roll">Total Roll Qty</label>
                        </div>
                        <div class="form-group mb-0">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" :disabled="btnDisable"
                                @click="$emit('hideModal')">
                                <i class="fa fa-times-circle"></i> Close
                            </button>
                            <button v-if="this.hasPermission('Transfer Inventory')" type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white mr-2" :disabled="btnDisable"
                                @click="save(1)">
                                <i class="fa fa-spinner fa-spin" v-if="btnLoader"></i><i class="fa fa-check-circle" v-else></i> Save
                            </button>
                            <button v-if="this.hasPermission('Transfer Inventory With Existing Data')" type="button" id="splTrackDone" class="btn btn-success btn-sm text-white" :disabled="btnDisableTransfer"
                                @click="save(2)">
                                <i class="fa fa-spinner fa-spin" v-if="btnLoaderTransfer"></i><i class="fa fa-check-circle" v-else></i> Tranfer With Current Data
                            </button>
                            </div>
                    </div>

                </div>
                <div class="modal-body" style="padding-top: 20px">
                    <template v-if="loader">
                        <div class="row" >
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
                    </template>
                    <template v-else>
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group has-required has-float-label mb-0">
                                    <v-select id="unit" class="select-data" v-model="inputField.unit_id"
                                        :options="Object.values($parent.attributes.units)" :disabled="!isDeveloper()" label="hr_unit_short_name"
                                            :reduce="(unit) => unit.hr_unit_id"
                                        placeholder="Select Unit..."></v-select>
                                    <label for="unit">Unit</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-required has-float-label mb-0">
                                    <v-select id="unit" class="select-data" v-model="inputField.to_unit_id"
                                        :options="Object.values($parent.attributes.units)" label="hr_unit_short_name"
                                            :reduce="(unit) => unit.hr_unit_id"
                                        placeholder="Select Unit..."></v-select>
                                    <label for="unit">Transfer Unit</label>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-4 px-1">
                                <div class="form-group has-required has-float-label mb-0">
                                    <v-select v-model="inputField.gi_id" :filterable="false" @input="getRollList" :options="challans" label="challan_no"
                                        :reduce="challan=>challan.id" @search="onSearch" id="challan_no" placeholder="Type to search challan ...">
                                    <template slot="no-options">
                                    Type to search challan ...
                                    </template>
                                    </v-select>
                                    <label for="challan_no" >Challan</label>
                                </div>
                            </div>

                            <div class="col-md-2" style="position:relative;">
                                <div class="form-group has-float-label mb-0 has-required">
                                    <input type="text" id="challan_no" v-model="inputField.challan_no"
                                        class="form-control" />
                                    <label for="challan_no">Transfer Challan No.</label>
                                </div>
                                <i class="fa fa-refresh generatebtn" @click="generateChallanNo"></i>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="date" v-model="inputField.challan_date"
                                        class="form-control" id="challan_date" />
                                    <label for="challan_date">Challan Date</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label  mb-0">
                                    <input  type="text" id="transport_name" v-model="inputField.transport_name"
                                        class="form-control" />
                                    <label for="transport_name">Transport Name</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label  mb-0">
                                    <input type="text" id="vehicle_no" v-model="inputField.vehicle_no"
                                        class="form-control"  />
                                    <label for="vehicle_no">Vehicle Number</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label  mb-0">
                                    <input type="text" id="driver_name" v-model="inputField.driver_name"
                                        class="form-control"  />
                                    <label for="driver_name">Driver Name</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label  mb-0">
                                    <input type="text" id="licence_no" v-model="inputField.licence_no"
                                        class="form-control" />
                                    <label for="licence_no">Licence Number</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label  mb-0">
                                    <input type="text" id="contact" v-model="inputField.contact" class="form-control" />
                                    <label for="contact">Contact</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label  mb-0">
                                    <input type="text" id="total_display_roll_qty" v-model="totalDisplay" class="form-control" readonly />
                                    <label for="total_display_roll_qty">Total Display Roll Qty.</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="px-3 w-100 table-responsive"
                                style="max-height: calc(100vh - 220px); z-index: 0">
                                <table class="table table-sm table-bordered table-hover">
                                    <thead>
                                        <tr class="sticky-top" style="background: aliceblue;">
                                            <th class="bg-primary sticky-head text-center">Check</th>
                                            <th class="bg-primary sticky-head text-center">Sl</th>
                                            <th class="bg-primary sticky-head text-center">Roll No.</th>
                                            <th class="bg-primary sticky-head text-center">Supplier Roll No.</th>
                                            <th class="bg-primary sticky-head text-center">Order</th>
                                            <th class="bg-primary sticky-head text-center">Style</th>
                                            <th class="bg-primary sticky-head text-center">PO No.</th>
                                            <th class="bg-primary sticky-head text-center">Supplier Color</th>
                                            <th class="bg-primary sticky-head text-center">Color</th>
                                            <th class="bg-primary sticky-head text-center">Qty (Yds)</th>
                                            <th class="bg-primary sticky-head text-center">Four Point</th>
                                            <th class="bg-primary sticky-head text-center">Fabric Inspection</th>
                                            <th class="bg-primary sticky-head text-center">BIN</th>
                                        </tr>
                                        <tr>
                                            <td class="sticky-head2 text-center"><input type="checkbox" :checked="checkAll" @change="checkAllRolls" /></td>
                                            <td class="sticky-head2"></td>
                                            <td class="sticky-head2">
                                                <input type="text" class="form-control bg-white" style="width:120px;" id="roll_no"
                                                   v-model="search_params.roll_no" autocomplete="off" />
                                            </td>
                                            <td class="sticky-head2">
                                                <input type="text" class="form-control bg-white" style="width:120px;" id="sup_roll_no"
                                                   v-model="search_params.sup_roll_no" autocomplete="off" />
                                            </td>
                                            <td class="sticky-head2">
                                                <!-- <input type="text" class="form-control bg-white" style="width:120px;" id="order_code"
                                                   v-model="search_params.order_code" autocomplete="off" /> -->
                                                <v-select v-model="search_params.order_code" :filterable="false" :options="orders" label="label"
                                                    :reduce="color=>color.value" id="order_code" placeholder="Select orders">
                                                    <template slot="no-options">
                                                    Select Orders
                                                    </template>
                                                </v-select>
                                            </td>
                                            <td class="sticky-head2">
                                                <!-- <input type="text" class="form-control bg-white" style="width:120px;" id="stl_no"
                                                   v-model="search_params.stl_no" autocomplete="off" /> -->
                                                <v-select v-model="search_params.stl_no" :filterable="false" :options="styles" label="label"
                                                    :reduce="color=>color.value" id="style_no" placeholder="Select style">
                                                    <template slot="no-options">
                                                    Select Style
                                                    </template>
                                                </v-select>
                                            </td>
                                            <td class="sticky-head2">
                                                <input type="text" class="form-control bg-white" style="width:120px;" id="po_no"
                                                   v-model="search_params.po_no" autocomplete="off" />
                                            </td>
                                            <!-- <td class="sticky-head2">
                                                <input type="text" class="form-control bg-white" style="width:120px;" id="clr_name"
                                                   v-model="search_params.clr_name" autocomplete="off" />
                                            </td> -->
                                            <td class="sticky-head2">
                                                <!-- <input type="text" class="form-control bg-white" style="width:120px;" id="clr_name"
                                                   v-model="search_params.clr_name" autocomplete="off" /> -->
                                                <v-select v-model="search_params.clr_name" :filterable="false" :options="colors" label="label"
                                                    :reduce="color=>color.value" id="color_name" placeholder="Select color ...">
                                                    <template slot="no-options">
                                                    Select Color
                                                    </template>
                                                </v-select>
                                                <!-- <label for="challan_no" >Challan</label> -->
                                            </td>
                                            <td class="sticky-head2">
                                                <input type="text" class="form-control bg-white" style="width:100%;" id="after_clr_group_name"
                                                   v-model="search_params.after_clr_group_name" autocomplete="off" />
                                            </td>
                                            <td class="sticky-head2" colspan="4"></td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="rollLoader">
                                            <tr><td colspan="13" class="text-center"><i class="fa fa-spinner fa-spin fa-3x text-primary"></i></td></tr>
                                        </template>
                                        <template v-else>
                                            <template v-if="rollListData.length > 0">
                                                <template v-for="(rollList,i) in rollListData">
                                                    <tr v-for="(roll,j) in rollList" :key="i+'_'+j" :style="`background:${roll.checked ? '#c6e7c6' : ''}`">
                                                        <td class="text-center">
                                                            <input type="checkbox" :id="`bci_id_${roll.id}`" :name="`roll_id_${roll.id}`" v-model="roll.checked" @change="selectRoll()" :checked="roll.checked" />
                                                        </td>
                                                        <td class="text-center">{{ roll.serial }}</td>
                                                        <td class="text-center">{{ roll.roll_no }}</td>
                                                        <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                        <td class="text-center">{{ roll.order_code }}</td>
                                                        <td class="text-center">{{ roll.stl_no }}</td>
                                                        <td class="text-center">{{ roll.po_no }}</td>
                                                        <td class="text-center">{{ roll.clr_name }}</td>
                                                        <td class="text-center">{{ roll.after_clr_group_name }}</td>
                                                        <td class="text-center">{{ roll.inv_yds }}</td>
                                                        <td class="text-center" :class="parseInt(roll.fp_status) === 1 ? 'bg-success' : 'bg-danger'">{{ parseInt(roll.fp_status) === 1 ? 'Yes' : 'No' }}</td>
                                                        <td class="text-center" :class="parseInt(roll.wash_shrinkage_status) === 1 ? 'bg-success' : 'bg-danger'">{{ parseInt(roll.wash_shrinkage_status) === 1 ? 'Yes' : 'No' }}</td>
                                                        <td class="text-center" :class="roll.bin_id ? 'bg-success' : 'bg-danger'">{{ roll.bin_id ? 'Yes' : 'No' }}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <template v-else><tr><td colspan="13" class="text-center text-danger font-weight-bold">No Data Available</td></tr></template>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </template>
                </div>
                <!-- <div class="modal-footer">
                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                        @click="$emit('hideModal')">
                        <i class="fa fa-times-circle"></i> Close
                    </button>
                    <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" :disabled="btnDisable"
                        @click="save()">
                        <i class="fa fa-spinner fa-spin" v-if="btnLoader"></i><i class="fa fa-check-circle" v-else></i> Save
                    </button>
                </div> -->
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "TransferInventoryCreate",
    data() {
        return {
            rollLoader: false,
            loader: true,
            btnLoader: false,
            btnDisable: false,
            btnLoaderTransfer: false,
            btnDisableTransfer: false,
            checkAll: false,
            challans: [],
            roll_list:[],
            checkedRolls:[],
            resultData: null,
            selected_rolls:[],
            inputField: {
                unit_id: null,
                to_unit_id: null,
                gi_id: null,
                challan_no: null,
                challan_date: null,
                challan_type: 3,
                transport_name: null,
                vehicle_no:null,
                driver_name:null,
                licence_no:null,
                contact:null,
                destination:null,
                total_rolls:0,
                total_roll_qty:0,
                rolls: [],
            },
            search_params:{
                roll_no:'',
                sup_roll_no:'',
                order_code:'',
                stl_no:'',
                po_no:'',
                clr_name:'',
                after_clr_group_name:''
            },
            dialog: false,
            order: [],
            selectedOrder: [],
            cat_item: [],
            filter_po_no: "",
            search_po_no: "",
            totalDisplay: 0,
        };
    },
    created() {
        this.loader = false;
        this.inputField.unit_id = parseInt(this.$parent.attributes.user_unit_id);
        this.inputField.challan_date = this.$parent.attributes.current_date;
    },
    watch:{
        "inputField.to_unit_id": function(value){
            if(parseInt(this.inputField.unit_id) === parseInt(value))
            {
                this.inputField.to_unit_id = null;
                $.notify('From unit and to unit can\'t be same!','error');
            }else{
                this.inputField.destination = Object.values(this.$parent.attributes.units).find(item => parseInt(item.hr_unit_id) === parseInt(this.inputField.to_unit_id)).hr_unit_short_name;
            }
        },
    },
    computed: {
        totalRoll() {
            let qty = 0;
            let checkedRolls = this.roll_list.filter(x => x.checked);

            qty = checkedRolls.length;
            // console.log(qty)

            return qty;
        },
        totalRollQuantity() {
            let inv_yds = 0;
            let checkedRolls = this.roll_list.filter(x => x.checked);

            inv_yds = parseFloat(checkedRolls.reduce((a, b) => a + parseFloat(b.inv_yds), 0)).toFixed(2);

            return inv_yds;
        },
        rollListData()
        {
            if (this.roll_list.length > 0) {
                let rolls = this.roll_list.filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.search_params).some(value => {
                        if (value) {
                            return value.trim() !== ''
                        }
                        return false;
                    });
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.search_params).every(([key, conditionValue]) => {

                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if (conditionValue && conditionValue.trim() === '') {
                            return true;
                        }
                        return conditionValue ? itemValue.includes(conditionValue.toLowerCase().trim()) : true;
                    });
                });

                this.totalDisplay = rolls.length;
                // this.checkedRolls = this.selected_rolls.length > 0 && rolls.length > 0 ? rolls.filter(item => this.selected_rolls.includes(item.id)) : [];
                this.checkedRolls = rolls.filter(roll => roll.checked);
                // this.checkAll = this.checkedRolls.length == rolls.length ? true : false;
                this.checkAll = this.checkedRolls.length == rolls.length;

                return _.chunk(rolls,100);
            }
            return [];
        },

        colors() {
            if (this.roll_list.length > 0) {
                const rolls = this.roll_list;

                let clrs = Object.values(Object.assign({}, rolls)).map(roll => {
                    return Object.assign({}, roll).clr_name
                }).filter(function (value, index, array) {
                    return array.indexOf(value) === index;
                }).map(x => {
                    return { 'label': x, 'value': x };
                });

                clrs.unshift({ 'label': 'Select a Color', 'value' : '' });

                return clrs;
            }

            return [];
        },

        orders() {
            if (this.roll_list.length > 0) {
                const rolls = this.roll_list;

                let orders = Object.values(Object.assign({}, rolls)).map(roll => {
                    return Object.assign({}, roll).order_code
                }).filter(function (value, index, array) {
                    return array.indexOf(value) === index;
                }).map(x => {
                    return { 'label': x, 'value': x };
                });

                orders.unshift({ 'label': 'Select an Order', 'value' : '' });

                return orders;
            }

            return [];
        },

        styles() {
            if (this.roll_list.length > 0) {
                const rolls = this.roll_list;

                let orders = Object.values(Object.assign({}, rolls)).map(roll => {
                    return Object.assign({}, roll).stl_no
                }).filter(function (value, index, array) {
                    return array.indexOf(value) === index;
                }).map(x => {
                    return { 'label': x, 'value': x };
                });

                orders.unshift({ 'label': 'Select a Style', 'value' : '' });

                return orders;
            }

            return [];
        },
    },
    methods: {
        async onSearch(search, loading){
            if(search.length >= 3) {
                loading(true);
                await axios.post(`/store_inventory/challan-list`,{challan_no:search})
                .then(response => {
                    this.challans = response.data;
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                })
                .finally(() => {
                    loading(false);
                })
            }
        },
        async getRollList() {
            this.check_rolls = [];
            this.roll_list = [];
            if (this.inputField.gi_id) {
                this.rollLoader = true;
                await axios.get(`/store_inventory/roll-list/${this.inputField.gi_id}`, { params: { unit_id: this.inputField.unit_id } })
                    .then((response) => {
                        this.roll_list = response.data;
                        this.rollLoader = false;
                    });
            }
        },

        checkAllRolls()
        {
            this.checkAll = !this.checkAll;

            if (this.roll_list.length > 0) {
                let rolls = this.roll_list.filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.search_params).some(value => {
                        if (value) {
                            return value.trim() !== ''
                        }
                        return false;
                    });
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.search_params).every(([key, conditionValue]) => {

                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if (conditionValue && conditionValue.trim() === '') {
                            return true;
                        }
                        return conditionValue ? itemValue.includes(conditionValue.toLowerCase().trim()) : true;
                    });
                });

                rolls = rolls.map(roll => {
                    roll.checked = this.checkAll;

                    return roll;
                })
                this.checkedRolls = this.selected_rolls.length > 0 && rolls.length > 0 ? rolls.filter(item => this.selected_rolls.includes(item.id)) : [];
                this.checkAll = this.checkedRolls.length == rolls.length ? true : false;
                return _.chunk(rolls,100);
            }

            // if(this.checkAll)
            // {
            //     console.log('checked');
            //     if(this.rollListData.flatMap(chunk => chunk).length == this.roll_list.length)
            //     {
            //         this.selected_rolls = [];
            //         this.selected_rolls = this.roll_list.map(item => item.id);
            //     }else{
            //         if(this.checkedRolls.length > 0)
            //         {
            //             this.selected_rolls = this.selected_rolls.filter(roll => !this.checkedRolls.includes(roll));
            //         }
            //         this.checkedRolls = [];
            //         this.checkedRolls = this.rollListData.flatMap(chunk => chunk).filter(item => item.id);
            //         console.log(this.checkedRolls);
            //         this.selected_rolls.push(this.checkedRolls);
            //     }
            // }else{
            //     if(this.rollListData.flatMap(chunk => chunk).length == this.roll_list.length)
            //     {
            //         this.selected_rolls = [];
            //         this.checkedRolls = [];
            //     }else{
            //         this.checkedRolls = this.rollListData.flatMap(chunk => chunk).filter(item => this.selected_rolls.includes(item.id));
            //         console.log(this.checkedRolls.length);
            //         if(this.checkedRolls.length > 0)
            //         {
            //             console.log(this.selected_rolls.filter(roll => !this.checkedRolls.includes(roll)));
            //             this.selected_rolls = this.selected_rolls.filter(roll => !this.checkedRolls.includes(roll));
            //             console.log(this.selected_rolls.length);
            //         }
            //         this.checkedRolls = [];
            //     }

            // }
            // this.totalRollQty();
        },
        selectRoll()
        {
            // console.log("i am hit");
            this.checkAll = this.selected_rolls.length === this.rollListData.flatMap(chunk => chunk).length ? true : false;
            this.totalRollQty();
        },
        totalRollQty()
        {
            this.inputField.total_rolls = this.selected_rolls.length;
            this.inputField.total_roll_qty = parseInt(this.selected_rolls) > 0 ?  this.roll_list.filter(item => (this.selected_rolls).includes(item.id)).reduce((total,item) => parseFloat(total) + parseFloat(item.inv_yds||0),0) : 0;
        },
        save(save_or_transfer) {
            if(this.btnDisable)
            {
                return;
            }
            let checkedRolls = this.roll_list.filter(roll => roll.checked);
            if (this.inputField.to_unit_id == null) {
                $.notify("Transfer unit is required!", "error");
            } else if (this.inputField.gi_id == null) {
                $.notify("Transfer challan is required First!", "error");
            } else if (this.inputField.challan_no == null) {
                $.notify("New challan no is required!", "error");
            } else if (this.inputField.challan_date == null) {
                $.notify("New challan date is required!", "error");
            } else if (checkedRolls.length == 0) {
                $.notify("Please select rolls", "error");
            } else {
                if(save_or_transfer == 1){
                    this.btnLoader = true;
                    this.btnDisable = true;
                }else{
                    this.btnLoaderTransfer = true;
                    this.btnDisableTransfer = true;
                }
                this.inputField.rolls = checkedRolls.map(roll => roll.id);
                this.inputField.saveOrTransfer = save_or_transfer;

                this.inputField.total_rolls = this.totalRoll;
                this.inputField.total_roll_qty = this.totalRollQuantity;

                console.log(this.inputField);

                axios
                    .post("/store_inventory/transfer-inventory", this.inputField)
                    .then((response) => {
                        if(save_or_transfer == 1) {
                            this.btnLoader = false;
                            this.btnDisable = false;
                        } else {
                            this.btnLoaderTransfer = false;
                            this.btnDisableTransfer = false;
                        }
                        $.notify(response.data.message, response.data.status);
                        if (response.data.status === "success") {
                            this.$parent.getListData();
                            this.$emit('hideModal');
                        }
                    });
            }
        },

        generateChallanNo()
        {
            if(this.inputField.unit_id)
            {
                const length = 10;
                const currentDate = new Date();
                const year = currentDate.getFullYear().toString().slice(-2);
                const month = (currentDate.getMonth() + 1).toString().padStart(2, '0');
                const date = currentDate.getDate().toString().padStart(2, '0');

                const characters = '0123456789';
                let result = year + month + date;

                for (let i = result.length; i < length; i++) {
                    const randomIndex = Math.floor(Math.random() * characters.length);
                    result += characters.charAt(randomIndex);
                }
                this.inputField.challan_no = (Object.values(this.$parent.attributes.units).find(u => parseInt(u.hr_unit_id) === parseInt(this.inputField.unit_id)).hr_unit_short_name)+'-'+result;
            }else{
                $.notify('Please select unit','error');
            }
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
    position: sticky;
    top: 0;
    z-index: 999;
    background: #089bab;
}
.sticky-head2{
    position: sticky;
    top: 30px;
    z-index: 999;
    background: #f3f3f3;
}
.generatebtn{
    position: absolute;
    top: 15px;
    right: 20px;
    padding: 7px 5px;
    width: 25px;
    height: 25px;
    font-size: 15px;
    color: #089bab;
}
</style>
