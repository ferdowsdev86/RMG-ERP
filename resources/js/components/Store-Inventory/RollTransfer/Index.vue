<template>
    <div class="panel panel-info">
        <div class="row mx-3">
            <div class="col-md-2 col-sm-12 px-1">
                <div class="form-group has-required has-float-label mb-0">
                    <v-select id="unit" class="select-data" v-model="inputField.to_unit_id"
                        :options="Object.values(attributes.units)" label="hr_unit_short_name"
                        :reduce="(unit) => unit.hr_unit_id" placeholder="Select Unit..."></v-select>
                    <label for="unit">Transfer Unit</label>
                </div>
            </div>
            <div class="col-md-3 col-sm-12 px-1">
                <div class="form-group has-required has-float-label mb-0">
                    <v-select v-model="inputField.gi_id" :filterable="false" @input="getRollList" :options="challans"
                        label="challan_no" :reduce="challan=>challan.id" @search="onSearch" id="challan_no"
                        placeholder="Type to search challan ...">
                        <template slot="no-options">
                            Type to search challan ...
                        </template>
                    </v-select>
                    <label for="challan_no">Challan</label>
                </div>
            </div>
            <div class="col-md-1 col-sm-12 px-1 text-right">
                <div class="form-group has-required has-float-label mb-0">
                    <input type="text" readonly :value="totalRoll" class="form-control">
                    <label for="challan_no">Total Roll</label>
                </div>
            </div>
            <div class="col-md-1 col-sm-12 px-1 text-right">
                <div class="form-group has-required has-float-label mb-0">
                    <input type="text" readonly :value="totalRollQuantity" class="form-control">
                    <label for="challan_no">Total Roll Qty</label>
                </div>
            </div>
            <div class="col-md-5 col-sm-12 px-1 text-right">
                <div class="form-group has-required has-float-label mb-0">
                    <button type="button" class="btn btn-sm btn-outline-danger mr-2" @click="resetAll()"><i class="fa fa-window-close-o"></i>Cancel</button>
                    <!-- <button type="button" class="btn btn-sm btn-outline-success" @click="save()" :disabled="btnDisable">
                        <i class="fa fa-spinner fa-spin" v-if="btnLoader"></i><i class="fa fa-save"></i> Transfer
                    </button> -->
                </div>
            </div>
        </div>
        <div class="row">
            <div class="px-3 w-100 table-responsive" style="max-height: calc(100vh - 220px); z-index: 0">
                <table class="table table-sm table-bordered table-hover" id="roll_table">
                    <thead>
                        <tr class="sticky-top" style="background: aliceblue;">
                            <th class="bg-primary sticky-head text-center">Check</th>
                            <th class="bg-primary sticky-head text-center">Sl</th>
                            <th class="bg-primary sticky-head text-center">BIN</th>
                            <th class="bg-primary sticky-head text-center">Unit</th>
                            <th class="bg-primary sticky-head text-center">Roll No.</th>
                            <th class="bg-primary sticky-head text-center">Supplier Roll No.</th>
                            <th class="bg-primary sticky-head text-center">Order</th>
                            <th class="bg-primary sticky-head text-center">Style</th>
                            <th class="bg-primary sticky-head text-center">Supplier Color</th>
                            <th class="bg-primary sticky-head text-center">Color</th>
                            <th class="bg-primary sticky-head text-center">Qty (Yds)</th>
                            <th class="bg-primary sticky-head text-center">Four Point</th>
                            <th class="bg-primary sticky-head text-center">Fabric Inspection</th>
                            <th class="bg-primary sticky-head text-center">Roll Type</th>
                            <th class="bg-primary sticky-head text-center">Roll Stage</th>
                            <th class="bg-primary sticky-head text-center">Remarks</th>
                        </tr>
                        <tr class="sticky-head2">
                            <td class="sticky-head2 text-center"><input type="checkbox" :checked="checkAll"
                                    @change="checkAllRolls" /></td>
                            <td class="sticky-head2" colspan="2"></td>
                            <td class="sticky-head2">
                                <input type="text" class="form-control bg-white" style="width:120px;" id="unit"
                                    v-model="search_params.unit" autocomplete="off" />
                            </td>
                            <td class="sticky-head2">
                                <input type="text" class="form-control bg-white" style="width:120px;" id="roll_no"
                                    v-model="search_params.roll_no" autocomplete="off" />
                            </td>
                            <td class="sticky-head2">
                                <input type="text" class="form-control bg-white" style="width:120px;" id="sup_roll_no"
                                    v-model="search_params.sup_roll_no" autocomplete="off" />
                            </td>
                            <td class="sticky-head2">
                                <v-select v-model="search_params.order_code" :filterable="false" :options="orders"
                                    label="label" :reduce="color=>color.value" id="order_code"
                                    placeholder="Select orders">
                                    <template slot="no-options">
                                        Select Orders
                                    </template>
                                </v-select>
                            </td>
                            <td class="sticky-head2">
                                <v-select v-model="search_params.stl_no" :filterable="false" :options="styles"
                                    label="label" :reduce="color=>color.value" id="style_no" placeholder="Select style">
                                    <template slot="no-options">
                                        Select Style
                                    </template>
                                </v-select>
                            </td>
                            <td class="sticky-head2">
                                <v-select v-model="search_params.clr_name" :filterable="false" :options="colors"
                                    label="label" :reduce="color=>color.value" id="color_name"
                                    placeholder="Select color ...">
                                    <template slot="no-options">
                                        Select Color
                                    </template>
                                </v-select>
                            </td>
                            <td class="sticky-head2">
                                <input type="text" class="form-control bg-white" style="width:100%;"
                                    id="after_clr_group_name" v-model="search_params.after_clr_group_name"
                                    autocomplete="off" />
                            </td>
                            <td class="sticky-head2" colspan="6"></td>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-if="rollLoader">
                            <tr>
                                <td colspan="13" class="text-center"><i
                                        class="fa fa-spinner fa-spin fa-3x text-primary"></i></td>
                            </tr>
                        </template>
                        <template v-else>
                            <template v-if="rollListData.length > 0">
                                <template v-for="(rollList,i) in rollListData">
                                    <tr v-for="(roll,j) in rollList" :key="i+'_'+j"
                                        :style="`background:${roll.checked ? '#c6e7c6' : ''}`">
                                        <td class="text-center">
                                            <template v-if="!roll.disabled">
                                                <input type="checkbox" :disabled="roll.disabled" :id="`bci_id_${roll.id}`"
                                                :name="`roll_id_${roll.id}`" v-model="roll.checked"
                                                @change="selectRoll()" :checked="roll.checked" />
                                            </template>

                                        </td>
                                        <td class="text-center">{{ (i*100) + (j+1) }}</td>
                                        <td class="text-center" :class="roll.bin_id ? 'bg-success' : 'bg-danger'">
                                            {{ roll.bin_id ? 'Yes' : 'No' }}</td>
                                        <td class="text-center">{{ roll.unit }}</td>
                                        <td class="text-center">{{ roll.roll_no }}</td>
                                        <td class="text-center">{{ roll.sup_roll_no }}</td>
                                        <td class="text-center">{{ roll.order_code }}</td>
                                        <td class="text-center">{{ roll.stl_no }}</td>
                                        <td class="text-center">{{ roll.clr_name }}</td>
                                        <td class="text-center">{{ roll.after_clr_group_name }}</td>
                                        <td class="text-center">{{ roll.inv_yds }}</td>
                                        <td class="text-center"
                                            :class="parseInt(roll.fp_status) === 1 ? 'bg-success' : 'bg-danger'">
                                            {{ parseInt(roll.fp_status) === 1 ? 'Yes' : 'No' }}</td>
                                        <td class="text-center"
                                            :class="parseInt(roll.wash_shrinkage_status) === 1 ? 'bg-success' : 'bg-danger'">
                                            {{ parseInt(roll.wash_shrinkage_status) === 1 ? 'Yes' : 'No' }}</td>
                                        <td class="text-center">
                                            {{ roll.roll_type_name }}</td>
                                        <td class="text-center">
                                            {{ roll.roll_stage ?? 'N/a' }}</td>
                                        <td>
                                            <input class="form-control" type="text" v-model="roll.remarks">
                                        </td>
                                    </tr>
                                </template>
                            </template>
                            <template v-else>
                                <tr>
                                    <td colspan="13" class="text-center text-danger font-weight-bold">No Data Available
                                    </td>
                                </tr>
                            </template>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script>

    export default {
        name: "RollTransfer",
        props: ['attributes'],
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
                    to_unit_id: null,
                    gi_id: null,
                    total_rolls:0,
                    total_roll_qty:0,
                    rolls: [],
                },
                search_params:{
                    unit:'',
                    roll_no:'',
                    sup_roll_no:'',
                    order_code:'',
                    stl_no:'',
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
            }
        },

        watch: {},
        created() {},
        computed: {
            totalRoll() {
                let qty = 0;
                let checkedRolls = this.roll_list.filter(x => x.checked && !x.disabled);
                qty = checkedRolls.length;
                return qty;
            },
            totalRollQuantity() {
                let inv_yds = 0;
                let checkedRolls = this.roll_list.filter(x => x.checked && !x.disabled);

                inv_yds = parseFloat(checkedRolls.reduce((a, b) => a + parseFloat(b.inv_yds), 0)).toFixed(2);

                return inv_yds;
            },
            rollListData()
            {
                if (this.roll_list.length > 0) {
                    let rolls = this.roll_list.filter((item) => {
                        const anyConditionNonEmpty = Object.values(this.search_params).some(value => {
                            if(value) {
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
                    await axios.get(`/store_inventory/internal-transfer-roll-list/${this.inputField.gi_id}`)
                        .then((response) => {
                            this.roll_list = response.data;
                            this.rollLoader = false;
                        });
                }
            },

            checkAllRolls()
            {
                this.checkAll = !this.checkAll;
                console.log(this.checkAll);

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
                    // rolls = rolls.map(roll => {
                    //     roll.checked = this.checkAll;
                    //     if(roll.disabled)
                    //     {
                    //         roll.checked = false;
                    //     }
                    //     return roll;
                    // });
                    rolls = rolls.map(roll => {
                        roll.checked = this.checkAll;
                        return roll;
                    });

                    this.checkedRolls = this.selected_rolls.length > 0 && rolls.length > 0 ? rolls.filter(item => this.selected_rolls.includes(item.id)) : [];
                    this.checkAll = this.checkedRolls.length == rolls.length ? true : false;

                    return _.chunk(rolls,100);
                }
            },
            selectRoll()
            {
                this.checkAll = this.selected_rolls.length === this.rollListData.flatMap(chunk => chunk).length ? true : false;
                this.totalRollQty();
            },
            totalRollQty()
            {
                this.inputField.total_rolls = this.selected_rolls.length;
                this.inputField.total_roll_qty = parseInt(this.selected_rolls) > 0 ?  this.roll_list.filter(item => (this.selected_rolls).includes(item.id)).reduce((total,item) => parseFloat(total) + parseFloat(item.inv_yds||0),0) : 0;
            },
            save() {
                if(this.btnDisable)
                {
                    return;
                }
                let checkedRolls = this.roll_list.filter(roll => roll.checked).map(roll => ({id:roll.id,unit:roll.unit_id,disabled:roll.disabled,checked:roll.checked,is_bin: roll.is_bin,remarks:roll.remarks}));
                if (this.inputField.gi_id == null) {
                    $.notify("Transfer challan is required First!", "error");
                } else if (checkedRolls.length == 0) {
                    $.notify("Please select rolls", "error");
                } else {
                    this.btnLoader = this.btnDisable = true;
                    this.inputField.rolls = checkedRolls;
                    this.inputField.total_rolls = this.totalRoll;
                    this.inputField.total_roll_qty = this.totalRollQuantity;

                    axios
                        .post("/store_inventory/internal-roll-transfer-store", this.inputField)
                        .then((response) => {
                            this.btnLoader = this.btnDisable = false;
                            $.notify(response.data.message, response.data.status);
                            if(response.data.status === 'success')
                            {
                                this.getRollList();
                                this.check_rolls = [];
                                this.roll_list = [];
                                this.checkAll = false;
                            }
                        });
                }
            },
            resetAll()
            {
                this.inputField = {
                    to_unit_id: null,
                    gi_id: null,
                    total_rolls:0,
                    total_roll_qty:0,
                    rolls: [],
                };
            }

        },
    };
</script>
<style scoped>
    .report-header {
        display: none;
    }
    .wd100 {
        width: 100px !important;
    }
    .form-control {
        height: 35px !important;
    }
    .form-group label {
        color: black !important;
    }

    .vs__search {
        height: 16px !important;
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
    #amendment_section td {
        vertical-align: middle !important;
    }
    #amendment_section th,
    #amendment_section td {
        font-size: 11px;
    }
    #amendment_section th,
    #charge_section td {
        vertical-align: baseline !important;
    }
    .cancel_section {
        border: 1px solid #eee;
    }
    .cursor-pointer {
        cursor: pointer;
    }
    .font12 {
        font-size: 12px !important;
    }
    .v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
    .v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
    .v-data-table > .v-data-table__wrapper > table > thead > tr > td {
        font-size: 12px !important;
    }
    .delete_title {
        width: 400px;
        margin: 0 auto;
        font-weight: bold;
    }
    .action-btn::after {
        display: none !important;
    }
    .card {
        z-index: 0;
        border: none;
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
        word-wrap: break-word;
        background-color: #fff;
        background-clip: border-box;
        border-radius: 0.25rem;
    }
    .card-body {
        flex: 1 1 auto;
        min-height: 1px;
        padding-top: 20px !important;
        padding-bottom: 0px !important;
    }
    .bordered {
        border: 1px #ccc solid;
    }
    .floating-title {
        position: absolute;
        top: -13px;
        left: 15px;
        background: white;
        padding: 0px 5px 5px 5px;
        font-weight: 500;
    }
    .form-group {
        margin-bottom: 0px !important;
    }
    .float-span {
        position: absolute;
        top: 0px;
        right: 16px;
        background: white;
        width: 35px;
        height: 35px;
        border-radius: 0 6px 6px 0;
        padding: 9px 0;
        font-size: 10px;
        text-align: center;
        border: 1px solid #d7dbda;
    }
    .w-80px {
        width: 80px !important;
    }
    .icon-input {
        position: relative;
    }
    .icon-input i {
        position: absolute;
        top: 0;
        right: 0px;
        width: 30px;
        height: 35px;
        background: #0796a5;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 0 6px 6px 0;
        color: white;
    }
    .remove-icon {
        position: absolute;
        left: -5px;
        top: -5px;
        z-index: 99;
        font-size: 17px;
        color: red;
        background: white;
        border-radius: 50%;
    }

    /* This bridges the gap so you can mouse into the tooltip without it disappearing */
    .tooltip-wrapper {
        position: relative;
    }

    .tooltip-wrapper .toolTip {
        background: #ff6f00;
        bottom: 100%;
        color: #fff;
        display: block;
        left: -65px;
        margin-bottom: 5px;
        opacity: 0;
        padding: 5px;
        pointer-events: none;
        position: absolute;
        width: 250px;
        transform: translateY(10px);
        transition: all 0.25s ease-out;
        -ms-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
        -o-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
        box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
        border-radius: 5px;
        text-align: center;
        z-index: 999;
    }

    .tooltip-wrapper .toolTip:before {
        bottom: -20px;
        content: " ";
        display: block;
        height: 20px;
        left: 0;
        position: absolute;
        width: 100%;
    }

    /* CSS Triangles - see Trevor's post */
    .tooltip-wrapper .toolTip:after {
        border-left: solid transparent 10px;
        border-right: solid transparent 10px;
        border-top: solid #ff6f00 10px;
        bottom: -10px;
        content: " ";
        height: 0;
        left: 50%;
        margin-left: -13px;
        position: absolute;
        width: 0;
    }

    .tooltip-wrapper:hover .toolTip {
        opacity: 1;
        pointer-events: auto;
        -webkit-transform: translateY(0px);
        -moz-transform: translateY(0px);
        -ms-transform: translateY(0px);
        -o-transform: translateY(0px);
        transform: translateY(0px);
    }
    .custom-bg {
        background: #e9ecef;
    }
    .sticky-head {
        position: sticky;
        top: 0;
        background: #fff;
    }
    .c-table td {
        white-space: nowrap;
    }
    .custom-input-div {
        border: 1px solid #d7dbda;
        height: 35px;
        border-radius: 5px;
        display: flex;
        justify-content: flex-start;
        align-items: center;
        padding-left: 10px;
    }
    .icon-input {
        position: relative;
    }
    .icon-input i {
        position: absolute;
        top: 0;
        right: 0px;
        width: 30px;
        height: 35px;
        background: #0796a5;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 0 6px 6px 0;
        color: white;
    }
    .sticky-head {
        position: sticky;
        top: 0;
        background: #fff;
    }
    .table-title {
        background-color: #089bab;
        color: #ffffff;
    }

    .per_page {
        border: 1px solid #089bab;
    }

    .has-search {
        margin-bottom: -5px !important;
    }

    .has-search .form-control-feedback {
        position: absolute;
        width: 25px;
        height: 25px;
        pointer-events: none;
        color: #aaa;
        background: white;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 5px;
        margin-left: 2px;
        border-radius: 50%;
    }

    .has-search .form-control-clear {
        position: relative;
        /*z-index: 2;*/
        display: block;
        width: 27.375rem;
        height: 0;
        text-align: center;
        pointer-events: none;
        color: #aaa;
    }

    .search-input {
        border-radius: 5px !important;
        padding-left: 30px !important;
    }

    #per-page-dropdown:hover {
        background-color: #089bab !important;
        color: #ffffff !important;
    }

    .scroll {
        height: 140px;
        width: 100%;
        overflow-y: auto;
    }

    .scroll:active::-webkit-scrollbar-thumb,
    .scroll:focus::-webkit-scrollbar-thumb,
    .scroll:hover::-webkit-scrollbar-thumb {
        visibility: visible;
    }

    .scroll::-webkit-scrollbar-thumb {
        background-color: darkgrey;
        visibility: hidden;
    }

    .scroll::-webkit-scrollbar {
        width: 4px;
        height: 4px;
    }

    .row-pagination {
        margin-top: 0px;
    }

    .dropdown-button-menu {
        left: -50px !important;
    }

    /*Scrollable and fixed column table*/
    .table-container {
        width: 100%;
        height: 550px;
        overflow: scroll;
    }

    table#app-table th,
    table#app-table td {
        white-space: nowrap;
    }

    table#app-table tr th:last-child {
        position: sticky;
        width: 10px !important;
        right: 0;
        z-index: 11;
        /* background: #089bab; */
    }

    table#app-table td:last-child {
        position: sticky;
        width: 10px !important;
        right: 0;
        z-index: 10;
        background: #fff;
    }

    table#app-table tr th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #089bab;
    }
    .custom-label-warning {
        background: orange !important;
        color: #fff !important;
    }
    .custom-label-success {
        background: #2fa360 !important;
        color: #fff !important;
    }
    .c-table {
    }

    table.c-table thead th {
        white-space: nowrap !important;
        vertical-align: middle !important;
    }

    table.c-table thead th span {
        position: absolute;
        right: 0;
    }

    th {
        white-space: nowrap !important;
    }
    td {
        white-space: nowrap !important;
    }
    span.pull-right.cursor-pointer {
        position: absolute;
        right: 0;
    }
    th.text-center.table-title {
        vertical-align: middle;
    }
    table th input {
        width: 100%;
    }
    div#challan_type_name div#vs1__combobox {
        padding: 0px !important;
    }
    #roll_table th,
    #roll_table td{
        font-size: 10px !important;
    }
    .sticky-head2{
    position: sticky;
    top: 30px;
    z-index: 999;
    background: #f3f3f3;
}
</style>
