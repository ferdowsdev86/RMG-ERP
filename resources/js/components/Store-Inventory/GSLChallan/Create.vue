<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip"
                            data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Create New Challan
                        </h5>
                    </div>
                    <div class="d-flex">
                        <div class="form-group has-float-label mb-0 mr-2">
                            <input type="text" id="total_roll" :value="totalRoll" style="width: 120px;"
                                class="form-control text-center" readonly>
                            <label for="total_roll">Total Roll</label>
                        </div>
                        <div class="form-group has-float-label mb-0 mr-2">
                            <input type="text" id="total_roll" :value="totalRollQuantity" style="width:150px;"
                                class="form-control text-center" readonly>
                            <label for="total_roll">Total Roll Qty</label>
                        </div>
                        <div class="form-group mb-0">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                :disabled="$parent.btnDisable" @click="$emit('hideModal')">
                                <i class="fa fa-times-circle"></i> Close
                            </button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white mr-2"
                                :disabled="$parent.btnDisable" @click="save()">
                                <i class="fa fa-spinner fa-spin" v-if="$parent.btnLoader"></i><i
                                    class="fa fa-check-circle" v-else></i> Save
                            </button>
                        </div>
                    </div>

                </div>
                <div class="modal-body" style="padding-top: 20px">
                    <template v-if="loader">
                        <div class="row">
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
                                    <v-select id="unit" class="select-data" v-model="inputField.user_unit_id"
                                        :options="Object.values($parent.units)" label="hr_unit_short_name"
                                        :reduce="(unit) => unit.hr_unit_id" placeholder="Select Unit..."></v-select>
                                    <label for="unit">From Unit</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-required has-float-label mb-0">
                                    <v-select id="unit" class="select-data" v-model="inputField.os_unit_id"
                                        :options="Object.values($parent.os_units)" label="unit_name"
                                        :reduce="(unit) => unit.id" placeholder="Select Unit..."></v-select>
                                    <label for="unit">Transfer Unit</label>
                                </div>
                            </div>

                            <div class="col-md-2" style="position:relative;">
                                <div class="form-group has-float-label mb-0 has-required">
                                    <input type="text" id="challan_no" v-model="inputField.challan_no"
                                        class="form-control" />
                                    <label for="challan_no">Challan No.</label>
                                </div>
                                <i class="fa fa-refresh generatebtn" @click="generateChallanNo"></i>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="date" v-model="inputField.challan_date" :max="currentDate"
                                        class="form-control" id="challan_date" />
                                    <label for="challan_date">Challan Date</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label  mb-0">
                                    <input type="text" id="transport_name" v-model="inputField.transport_name"
                                        class="form-control" />
                                    <label for="transport_name">Transport Name</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label  mb-0">
                                    <input type="text" id="vehicle_no" v-model="inputField.vehicle_no"
                                        class="form-control" />
                                    <label for="vehicle_no">Vehicle Number</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label  mb-0">
                                    <input type="text" id="driver_name" v-model="inputField.driver_name"
                                        class="form-control" />
                                    <label for="driver_name">Driver Name</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label  mb-0">
                                    <input type="text" id="licence_no" v-model="inputField.licence_no"
                                        class="form-control" />
                                    <label for="licence_no">Lock No</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group has-float-label  mb-0">
                                    <input type="text" id="contact" v-model="inputField.contact" class="form-control" />
                                    <label for="contact">Contact</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <button type="button" class="btn btn-sm btn-outline-success" @click="rollModal()"><i class="fa fa-plus-circle"></i>Add Roll</button>
                            </div>
                            <div class="px-3 w-100 table-responsive"
                                style="max-height: calc(100vh - 220px); z-index: 0">
                                <table class="table table-sm table-bordered table-hover">
                                    <thead>
                                        <tr class="sticky-top" style="background: aliceblue;">
                                            <th class="bg-primary sticky-head text-center"><i
                                                    class="fa fa-trash text-white"></i></th>
                                            <th class="bg-primary sticky-head text-center">Sl</th>
                                            <th class="bg-primary sticky-head text-center">Challan No.</th>
                                            <th class="bg-primary sticky-head text-center">Roll No.</th>
                                            <th class="bg-primary sticky-head text-center">Supplier Roll No.</th>
                                             <th class="bg-primary sticky-head text-center">GSL Order</th>
                                             <th class="bg-primary sticky-head text-center">GSL Style</th>
                                            <th class="bg-primary sticky-head text-center">Order</th>
                                            <th class="bg-primary sticky-head text-center">Style</th>
                                            <th class="bg-primary sticky-head text-center">Color</th>
                                            <th class="bg-primary sticky-head text-center">Article</th>
                                            <th class="bg-primary sticky-head text-center">Pkg</th>
                                            <th class="bg-primary sticky-head text-center">Qty (Yds)</th>
                                            <th class="bg-primary sticky-head text-center">Shade</th>
                                            <th class="bg-primary sticky-head text-center">Pattern</th>
                                            <!-- <th class="bg-primary sticky-head text-center">Four Point</th>
                                            <th class="bg-primary sticky-head text-center">Fabric Inspection</th>
                                            <th class="bg-primary sticky-head text-center">BIN</th> -->
                                        </tr>

                                    </thead>
                                    <tbody>

                                        <template v-if="inputField.rolls.length > 0">
                                            <tr v-for="(roll,i) in inputField.rolls" :key="i">
                                                <td class="text-center"><button type="button" class="btn btn-sm btn-danger"  @click="removeRoll(i)"><i class="fa fa-trash"
                                                       ></i></button></td>
                                                <td class="text-center">{{ i+1 }}</td>
                                                <td class="text-center">{{ roll.challan_no }}</td>
                                                <td class="text-center">{{ roll.roll_no }}</td>
                                                <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                <td class="text-center">{{ roll.os_order_code }}</td>
                                                <td class="text-center">{{ roll.style }}</td>
                                                <td class="text-center">{{ roll.order_code }}</td>
                                                <td class="text-center">{{ roll.stl_no }}</td>
                                                <td class="text-center">{{ roll.clr_name }}</td>
                                                <td class="text-center">{{ roll.art_name }}</td>
                                                <td class="text-center">{{ roll.package }}</td>
                                                <td class="text-center">{{ roll.inv_yds }}</td>
                                                <td class="text-center">{{ roll.shade }}</td>
                                                <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                <!-- <td class="text-center"
                                                    :class="parseInt(roll.fp_status) === 1 ? 'bg-success' : 'bg-danger'">
                                                    {{ parseInt(roll.fp_status) === 1 ? 'Yes' : 'No' }}</td>
                                                <td class="text-center"
                                                    :class="parseInt(roll.wash_shrinkage_status) === 1 ? 'bg-success' : 'bg-danger'">
                                                    {{ parseInt(roll.wash_shrinkage_status) === 1 ? 'Yes' : 'No' }}</td>
                                                <td class="text-center"
                                                    :class="roll.bin_id ? 'bg-success' : 'bg-danger'">
                                                    {{ roll.bin_id ? 'Yes' : 'No' }}</td> -->
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td colspan="15" class="text-center text-danger font-weight-bold">No Data Available</td>
                                            </tr>
                                        </template>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div id="splTrack-modal" v-if="dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show"
            style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg"
                style="position: absolute;top: 70px;left: 0%;width: 95% !important;height: 600px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-5 d-flex">
                             <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="dialog = false">
                                <i class="fa fa-times-circle"></i>
                            </button>
                            <h4 class="modal-title text-primary"> Roll Information </h4>
                        </div>
                        <div class="col-md-7">
                            <div class="row">
                                <div class="col-md-5 offset-md-5">
                                    <div class="form-group mb-0 has-float-label">
                                        <v-select v-model="os_order_id" :filterable="true"
                                            :options="orders" label="order_code" :reduce="(order) =>order.id"
                                            id="os_order_id" @search="onOrderSearch"
                                            placeholder="Search GSL order No. ...">
                                            <template slot="no-options">
                                                Type to search GSL Order No. ...
                                            </template>
                                        </v-select>
                                        <label for="order_id">GSL Order No.</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-sm btn-success" @click="confirmRoll()"><i class="fa fa-check-circle"></i>Confirm</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body" style="padding: 0px 5px;position: relative;">
                        <div class="container-fluid">
                            <div class="col-md-12 pt-3" style="padding-bottom: 60px;">
                                <div class="row">

                                    <div class="col-md-2">
                                        <div class="form-group mb-0 has-float-label select-search-group">
                                            <input type="text" v-model="search_params.challan_no" @keydown.enter="getRollList()" class="form-control">
                                            <label>Challan No</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group mb-0 has-float-label select-search-group">
                                            <input type="text" v-model="search_params.package" @keydown.enter="getRollList()" class="form-control">
                                            <label>Package</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group mb-0 has-float-label select-search-group">
                                            <input type="text" v-model="search_params.roll_no" @keydown.enter="getRollList()" class="form-control">
                                            <label>Roll No</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group mb-0 has-float-label select-search-group">
                                            <input type="text" v-model="search_params.sup_roll_no"  @keydown.enter="getRollList()"
                                                class="form-control">
                                            <label>Supplier Roll No</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 pb-0 ">
                                        <div class="form-group mb-0 has-float-label select-search-group">
                                            <input type="text" v-model="search_params.order_code"  @keydown.enter="getRollList()"
                                                class="form-control">
                                            <label>Order No</label>
                                        </div>
                                        <!-- <div class="form-group mb-0 has-float-label">
                                            <v-select v-model="search_params.os_order_code" :filterable="true"
                                                :options="orders" label="order_code" :reduce="(order) =>order.os_order_code"
                                                id="order_id" @search="onOrderSearch" @input="getRollList()"
                                                placeholder="Search order No. ...">
                                                <template slot="no-options">
                                                    Type to search Order No. ...
                                                </template>
                                            </v-select>
                                            <label for="order_id">Order No.</label>
                                        </div> -->
                                    </div>
                                    <div class="col-md-1 pb-0 ">
                                        <div class="form-group mb-0 has-float-label">
                                            <!-- <button type="button" class="btn btn-sm btn-outline-success"
                                                @click="getRollList()"><i class="fa fa-search"></i> Search</button> -->
                                            <button type="button" class="btn btn-sm btn-outline-danger ml-3"
                                                @click="resetData()"><i class="fa fa-undo"></i></button>
                                        </div>
                                    </div>
                                </div>

                                <div class="w-100 table-responsive mt-4" style="height: 400px;">

                                    <table class="table table-sm table-bordered table-hover w-100">
                                        <thead>
                                            <tr class="sticky-top bg-primary" style="background: aliceblue">
                                                <th class="text-center sticky-head" scope="col"
                                                    style="width: 12px;padding: 0 5px;">
                                                    <input style="width: 12px" type="checkbox" v-model="checkAll"
                                                        @click="selectAll()" />
                                                </th>
                                                <th class="text-center sticky-head" scope="col">SL</th>
                                                <th class="text-center sticky-head" scope="col">Buyer</th>
                                                <th class="text-center sticky-head" scope="col">Challan No</th>
                                                <th class="text-center sticky-head" scope="col">Roll No</th>
                                                <th class="text-center sticky-head" scope="col">Supplier Roll No</th>
                                                <th class="text-center sticky-head" scope="col">Order Code</th>
                                                <th class="text-center sticky-head" scope="col">Style</th>
                                                <th class="text-center sticky-head" scope="col">Color</th>
                                                <th class="text-center sticky-head" scope="col">Article</th>
                                                <th class="text-center sticky-head" scope="col">Pkg</th>
                                                <th class="text-center sticky-head" scope="col">Shade</th>
                                                <th class="text-center sticky-head" scope="col">Pattern</th>
                                                <th class="text-center sticky-head" scope="col">Qty (Yds)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="rollLoader">
                                                <tr>
                                                    <td colspan="15" class="text-center"><i
                                                            class="fa fa-spinner fa-spin fa-2x text-primary"></i></td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <template v-if="roll_list.length">
                                                    <tr v-for="(roll, index) in roll_list" :key="index">
                                                        <td>
                                                            <input type="checkbox" :disabled="inputField.rolls.map(roll => roll.roll_no).includes(roll.roll_no) ? true  : false" v-model="selectedRolls" :value="roll" />
                                                        </td>
                                                        <td class="text-center">{{ index+1 }}</td>
                                                        <td class="text-center">{{ $parent.buyers[roll.buyer_id] }}</td>
                                                        <td class="text-center">{{ roll.challan_no }}</td>
                                                        <td class="text-center">{{ roll.roll_no }}</td>
                                                        <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                        <td class="text-center">{{ roll.order_code }}</td>
                                                        <td class="text-center">{{ roll.stl_no }}</td>
                                                        <td class="text-center">{{ roll.clr_name }}</td>
                                                        <td class="text-center">{{ roll.art_name }}</td>
                                                        <td class="text-center">{{ roll.package }}</td>
                                                        <td class="text-center">{{ roll.shade }}</td>
                                                        <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                        <td class="text-center">{{ roll.inv_yds }}</td>
                                                    </tr>
                                                </template>
                                                <template v-else>
                                                    <tr>
                                                        <td colspan="14" class="text-center text-danger"><b>No Data Available</b></td>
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
</template>

<script>
import moment from 'moment';
export default {
    name: "GSLChallanCreate",
    data() {
        return {
            rollLoader: false,
            loader: true,
            checkAll: false,
            roll_list:[],
            inputField: {
                user_unit_id: null,
                from_unit_id:16,
                os_unit_id: null,
                challan_no: null,
                challan_date: null,
                transport_name: null,
                vehicle_no:null,
                driver_name:null,
                licence_no:null,
                contact:null,
                total_rolls:0,
                total_roll_qty:0,
                rolls: [],
            },
            search_params:{
                challan_no:'',
                package:'',
                roll_no:'',
                sup_roll_no:'',
                order_code:'',
                stl_id:'',
                unit_id:'',
                os_unit_id:''
            },
            dialog: false,
            orders: [],
            styles: [],
            currentDate:null,
            delayTimeout:null,
            selectedRolls:[],
            os_order_id:null
        };
    },
    created() {
        this.loader = false;
        this.inputField.user_unit_id = this.$parent.user_unit_id;
        this.inputField.challan_date = moment().format('YYYY-MM-DD');
        this.currentDate = moment().format('YYYY-MM-DD');
        this.generateChallanNo();
    },
    watch:{

    },
    computed: {
        totalRoll() {
            return this.inputField.rolls.length;
        },
        totalRollQuantity() {
            return (this.inputField.rolls.reduce((a, b) => parseFloat(a) + parseFloat(b.inv_yds||0), 0)).toFixed(2);
        },
        // rollListData()
        // {
        //     if (this.roll_list.length > 0) {
        //         let rolls = this.roll_list.filter((item) => {
        //             const anyConditionNonEmpty = Object.values(this.search_params).some(value => {
        //                 if (value) {
        //                     return value.trim() !== ''
        //                 }
        //                 return false;
        //             });
        //             if (!anyConditionNonEmpty) {
        //                 // If all conditions are empty, return true for all items
        //                 return true;
        //             }
        //             return Object.entries(this.search_params).every(([key, conditionValue]) => {

        //                 const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
        //                 // Check if condition is non-empty before filtering
        //                 if (conditionValue && conditionValue.trim() === '') {
        //                     return true;
        //                 }
        //                 return conditionValue ? itemValue.includes(conditionValue.toLowerCase().trim()) : true;
        //             });
        //         });

        //         this.totalDisplay = rolls.length;
        //         // this.checkedRolls = this.selected_rolls.length > 0 && rolls.length > 0 ? rolls.filter(item => this.selected_rolls.includes(item.id)) : [];
        //         this.checkedRolls = rolls.filter(roll => roll.checked);
        //         // this.checkAll = this.checkedRolls.length == rolls.length ? true : false;
        //         this.checkAll = this.checkedRolls.length == rolls.length;

        //         return _.chunk(rolls,100);
        //     }
        //     return [];
        // },

    },
    methods: {
        confirmRoll()
        {
            if(this.os_order_id)
            {
                const gsl_order = this.orders.find(order => parseInt(order.id) === parseInt(this.os_order_id));
                this.selectedRolls.forEach(roll => {
                    roll.os_order_id = this.os_order_id,
                    roll.os_order_code = gsl_order.os_order_code;
                    roll.style = gsl_order.style;
                    roll.season = gsl_order.season;
                });
                if(this.selectedRolls.length > 0)
                {
                    const newRolls = this.selectedRolls.filter(newRoll =>
                        !this.inputField.rolls.some(existingRoll => existingRoll.roll_no === newRoll.roll_no)
                    );
                    this.inputField.rolls.push(...newRolls);
                    this.selectedRolls = [];
                    this.dialog = false;
                }else{
                    $.notify("Please select rolls","error");
                }
            }else{
                $.notify("Please select GSL Order for selected rolls","error");
            }
        },
        selectAll()
        {
            this.checkAll = !this.checkAll;
            this.selectedRolls = this.checkAll === true ? this.roll_list : [];
        },
        rollModal(){
            if(!this.inputField.os_unit_id)
            {
                $.notify("Please select transfer unit first","error");
                return
            }
            this.dialog = true;
            this.os_order_id = null;
        },
        removeRoll(i)
        {
            if(confirm("Are you sure to remove this roll?"))
            {
                this.inputField.rolls.splice(i,1);
            }
        },
        resetData()
        {
            this.search_params = {
                challan_no:'',
                package:'',
                roll_no:'',
                sup_roll_no:'',
                order_code:'',
                stl_id:'',
                os_unit_id:'',
                unit_id:this.inputField.user_unit_id
            };
            this.roll_list = [];
        },
        // onStyleSearch(search, loading) {
        //     if (search.length) {
        //         clearTimeout(this.delayTimeout);
        //         this.delayTimeout = setTimeout(() => {
        //             loading(true);
        //             this.styles = [];
        //             axios.get(`/store_inventory/gsl-challan-style-list?stl_no=${search}&&os_unit_id=${this.inputField.os_unit_id}`)
        //                 .then((response) => {
        //                     this.styles = response.data;
        //                 })
        //                 .catch((error) => {
        //                     console.log(error);
        //                     this.errors = true;
        //                 })
        //                 .finally(() => {
        //                     loading(false);
        //                 });
        //         }, 1000);
        //     }
        // },

        onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.orders = [];
                    axios.get(`/store_inventory/gsl-challan-order-list?order_code=${search}&&os_unit_id=${this.inputField.os_unit_id}`)
                        .then((response) => {
                            this.orders = response.data;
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

        async getRollList() {
            this.checkAll = false;
            this.roll_list = [];
            this.search_params.unit_id = this.inputField.user_unit_id;
            this.search_params.os_unit_id = this.inputField.os_unit_id;
            const hasFilter = this.search_params.challan_no || this.search_params.package || this.search_params.roll_no || this.search_params.sup_roll_no || this.search_params.order_code;
            if (hasFilter) {
                this.rollLoader = true;
                await axios.post(`/store_inventory/gsl-challan-roll-list`,this.search_params)
                    .then((response) => {
                        this.roll_list = response.data;
                        this.rollLoader = false;
                    });
            }else{
                $.notify("Please enter any search data","error");
            }
        },


        save() {
            if(this.$parent.btnDisable) return;

            if (!this.inputField.user_unit_id) {
                $.notify("From unit is required!", "error");
                return;
            }
            if (!this.inputField.os_unit_id) {
                $.notify("Transfer unit is required!", "error");
                return;
            }
            if (!this.inputField.challan_no) {
                $.notify("Challan no is required!", "error");
                return;
            }
            if (!this.inputField.challan_date) {
                $.notify("Challan date is required!", "error");
                return;
            }
            if (!this.inputField.rolls) {
                $.notify("Select at least one roll to transfer!", "error");
                return;
            }

            this.inputField.total_rolls = this.totalRoll;
            this.inputField.total_roll_qty = this.totalRollQuantity;

            this.$parent.btnLoader = this.$parent.btnDisable = true;
            axios
                .post("/store_inventory/gsl-challan", this.inputField)
                .then((response) => {
                    this.$parent.btnLoader = this.$parent.btnDisable = false;
                    $.notify(response.data.message, response.data.status);
                    if (response.data.status === "success") {
                        this.inputField = {};
                        this.$parent.options.request.search = response.data.challan_no;
                        this.$parent.getListData();
                        this.$emit('hideModal');
                    }
                });
        },

        generateChallanNo()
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
            this.inputField.challan_no = 'GSL-'+result;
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
