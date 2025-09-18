<template>
    <div>
        <div v-if="pageLoader">
            <div class="panel">
                <div class="panel-body">
                    <div class="pageload report-section-fixed">
                        <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="panel panel-info border-panel">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-2 pr-0 pb-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.unit_id" :options="unitList" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit"></v-select>
                                <label for="unit">Unit</label>
                            </div>
                        </div>
                        <div class="col-sm-5 pr-0 pb-0">

                            <div class="form-group has-float-label has-required">
                                <v-select v-model="challans" :filterable="false" :options="challan_list" label="challan_key"
                                    :reduce="(challan) =>challan" id="challan_id" @search="onChallanSearch" @input="setData()" placeholder="Search challan/invoice No. ..." multiple>
                                    <template slot="no-options">
                                        Type to search Challan/Invoice No. ...
                                    </template>
                                </v-select>
                                <label for="challan_id">Challan/Invoice No.</label>
                            </div>
                        </div>

                        <div class="col-sm-1 pb-0">
                            <button type="button" class="btn btn-outline-success btn-sm" @click="getAllRolls" :disabled="disableGetRollBtn"><i class="fa fa-search"></i></button>
                        </div>
                        <div class="col-sm-4 pl-0 pb-0 text-right">
                            <!-- <template v-if="!washChallan">
                                <button type="button" class="btn btn-outline-primary btn-sm" @click="washChallan = !washChallan"><i class="fa fa-plus-square"></i> Create Wash Challan</button>
                            </template>
                            <template v-else>
                                <button type="button" class="btn btn-outline-success btn-sm" @click="generateWashChallan" :disabled="disableWashChallanBtn">
                                    <i v-if="loaderWashChallanBtn" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i> Generate Wash Challan
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-sm" @click="washChallan = !washChallan" :disabled="disableWashChallanBtn"><i class="fa fa-times-circle"></i> Cancel</button>
                            </template> -->

                        </div>
                    </div>
                </div>
            </div>

            <div class="panel panel-info border-panel" v-if="washChallan">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-2 pr-0 pb-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="washChallanData.to_unit_id" :options="washUnits" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit"></v-select>
                                <label for="wash_unit">Wash Unit</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label has-required mb-0">
                                <input type="date" v-model="washChallanData.challan_date"
                                    class="form-control" id="challan_date" />
                                <label for="challan_date">Challan Date</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label  mb-0">
                                <input  type="text" id="transport_name" v-model="washChallanData.transport_name"
                                    class="form-control" />
                                <label for="transport_name">Transport Name</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label  mb-0">
                                <input type="text" id="vehicle_no" v-model="washChallanData.vehicle_no"
                                    class="form-control"  />
                                <label for="vehicle_no">Vehicle Number</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label  mb-0">
                                <input type="text" id="driver_name" v-model="washChallanData.driver_name"
                                    class="form-control"  />
                                <label for="driver_name">Driver Name</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label  mb-0">
                                <input type="text" id="contact" v-model="washChallanData.contact" class="form-control" />
                                <label for="contact">Contact</label>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div v-if="resultFlag">
                <div class="panel panel-info border-panel">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col">
                                <b><i style="font-size: 18px;margin-right: 5px;background:#ececec;" class="fa" @click="summary_expand = !summary_expand" :class="summary_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i> Summary</b>
                            </div>
                            <div class="col text-right pa-7">
                                <!-- <a target="_blank" :href="excelDownloadUrl" v-if="result.rolls.length > 0" type="button" class="btn btn-sm btn-outline-primary"> <i class="fa fa-file-excel-o"></i> Excel</a> -->
                            </div>
                        </div>
                    </div>
                    <div v-if="summary_expand" class="panel-body">
                        <div class="row">
                            <div class="col-8 pr-0">
                                <div class="panel border-1 p-1 m-0 mb-1">
                                    <div class="panel-heading p-1"><b><i style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="pi_expand = !pi_expand" :class="pi_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>PI Info</b></div>
                                    <div class="panel-body p-0" v-if="pi_expand">
                                        <table class="table table-bordered table-sm mb-0" id="app-table" >
                                            <tr class="table-info">
                                                <th>PI</th>
                                                <th>Style</th>
                                                <th>Order</th>
                                                <th>Ex-factory</th>
                                                <th>Color</th>
                                                <th>Gmt Qty</th>
                                                <th>Cons.</th>
                                                <th>PI Yds</th>
                                            </tr>
                                            <tr v-for="(pi, k) in pi_info">
                                                <td>{{ pi.pi_no }}</td>
                                                <td>{{ pi.stl_no }}</td>
                                                <td>{{ pi.order_no }}</td>
                                                <td nowrap>{{ pi.delivery_date }}</td>
                                                <td>
                                                    {{ pi.clr_name }} ({{ pi.addt_clr_name }})
                                                </td>
                                                <td>{{ pi.garments_qty }}</td>
                                                <td>{{ pi.consumption }}</td>
                                                <td>{{ pi.pi_qty }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="panel border-1 p-1 m-0 mb-1">
                                    <div class="panel-heading p-1"><b>Color Allocation</b></div>
                                    <div class="panel-body p-0">
                                        <table class="table table-bordered table-sm mb-0" id="app-table" >
                                            <thead>
                                                <tr class="table-info">
                                                    <th>Color</th>
                                                    <th>Color Qty</th>
                                                    <th>Order</th>
                                                    <th>Garment Qty</th>
                                                    <th>Consumption</th>
                                                    <th>PI</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="sum in po_color_allocation">
                                                    <td>{{ sum.clr_name }}</td>
                                                    <td>{{ sum.qty }}</td>
                                                    <td>{{ sum.order_code }}</td>
                                                    <td>{{ sum.order_qty }}</td>
                                                    <td>{{ sum.consumption }}</td>
                                                    <td>{{ sum.po_id }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                            <div class="col-4">
                                <table class="table table-bordered table-sm" id="app-table" >
                                    <tr>
                                        <th>Challan No</th>
                                        <td>
                                            <span v-for="challan in challans">{{ challan.challan_no }},</span>
                                        </td>
                                        <th>Invoice No</th>
                                        <td>
                                            <span v-for="challan in challans">{{ challan.inv_no }},</span>
                                        </td>
                                        <th>Package</th>
                                        <td>
                                            <span v-for="challan in challans">{{ challan.package }},</span>
                                        </td>
                                    </tr>

                                </table>
                                <div class="panel border-1 p-1 m-0 mb-1">
                                    <div class="panel-heading p-1"><b>Wash Color Summary</b></div>
                                    <div class="panel-body p-0">
                                        <table class="table table-bordered table-sm mb-0" id="app-table" >
                                            <thead>
                                                <tr class="table-success">
                                                    <th v-if="washChallan">
                                                        <input type="checkbox" v-model="wash_colors_checkall" @click="selectAllWashColor()" />
                                                    </th>
                                                    <th>Color</th>
                                                    <th>Rolls</th>
                                                    <th>Yds</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(sum,i) in result.roll_summary" :key="i">
                                                    <td class="text-center" v-if="washChallan">
                                                        <input type="checkbox" :disabled="sum.wash_challan_status === 1 ? true : false" :id="`clr_id_${sum.clr_id}`" :name="`clr_id_${sum.clr_id}`" v-model="wash_colors" @change="selectSingleWashColor()" :value="sum.clr_id" />
                                                    </td>
                                                    <td>{{ sum.clr_code }}</td>
                                                    <td>{{ sum.total_roll }}</td>
                                                    <td>{{ sum.total_yds }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel panel-info border-panel">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col">
                                Details
                            </div>
                            <div class="col text-center" v-if="roll_ids.length > 0">
                                <b class="text-red">Selected Rolls: {{ roll_ids.length }}, Total selected yds: {{ total_selected_yds }}</b>
                            </div>
                            <div class="col text-right pa-7">
                                <!-- <button v-if="roll_ids.length > 0" type="button" class="btn btn-sm btn-outline-success" @click="approvedUpdate"> <i class="fa fa-check"></i> Approved</button> -->
                            </div>
                        </div>
                    </div>
                    <div class="panel-body pa-5">
                        <div class="table-container" style="position: relative;">
                            <div class="fixed_making">
                                <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                    <thead class="top_fixed_area">
                                        <tr class="text-center active">
                                            <th class="capitalize cursor-pointer text-center" width="50">
                                                <input type="checkbox" id="check_all" v-model="isCheckAll" style="width:20px; height: 20px;" @click="checkAll($event)">
                                            </th>
                                            <th class="vertical-align" width="100">
                                                <v-select v-model="search.sup_rolls" @input="onChangeSearch()" multiple :options="result.supRollList" :reduce="item=>item" id="sup_rolls" placeholder="Sup Roll"></v-select>
                                            </th>
                                            <th class="vertical-align" width="120">
                                                <v-select v-model="search.rolls" @input="onChangeSearch()" multiple :options="result.rollList" :reduce="item=>item" id="factory_rolls" placeholder="Roll"></v-select>
                                            </th>
                                            <th class="vertical-align" width="50">Inv Yds</th>
                                            <th class="vertical-align" width="90">
                                                <v-select v-model="search.inv_widths" @input="onChangeSearch()" multiple :options="result.invWidthList" :reduce="item=>item" id="inv_width" placeholder="Inv Width"></v-select>
                                            </th>
                                            <th class="vertical-align" width="90">
                                                <v-select v-model="search.cutable_widths" @input="onChangeSearch()" multiple :options="result.cutableWidthList" :reduce="item=>item" id="cutable_widths" placeholder="Cutable Width"></v-select>
                                            </th>
                                            <th class="vertical-align" width="90">
                                                <v-select v-model="search.act_widths" @input="onChangeSearch()" multiple :options="result.actWidthList" :reduce="item=>item" id="act_widths" placeholder="Act Width"></v-select>
                                            </th>
                                            <th nowrap class="vertical-align nowrap" width="90">
                                                <v-select v-model="search.head_cut_status" @input="onChangeSearch()" :options="result.headCutStatusList" :reduce="item=>item" id="head_cut_status" placeholder="Head Cut"></v-select>
                                            </th>
                                            <th class="vertical-align" width="120">
                                                <v-select v-model="search.colors" @input="onChangeSearch()" multiple :options="result.colorList" :reduce="item=>item" id="colors" placeholder="Color"></v-select>
                                            </th>
                                            <th class="vertical-align" width="80">Article</th>
                                        </tr>

                                    </thead>
                                    <tbody class="xyz-body">
                                        <template v-if="result.rolls && result.rolls.length > 0" v-for="(roll, r) in result.rolls">
                                            <tr :class="roll.order_id == 'Yes'?'table-success':''">
                                                <td class="text-center">
                                                     <!--  -->
                                                    <input v-if="roll.order_id == null" type="checkbox" v-model="roll.checked" :id="'checkbox_'+roll.roll_no" @change="onChangeRoll($event, roll)" style="width:20px; height: 20px;">
                                                </td>
                                                <td>{{ roll.sup_roll_no }}</td>
                                                <td>{{ roll.roll_no }}</td>
                                                <td>{{ roll.inv_yds }}</td>
                                                <td>{{ roll.inv_width }}</td>
                                                <td>{{ roll.cutable_width }}</td>
                                                <td>{{ roll.act_width }}</td>
                                                <td>{{ roll.head_cut_status }}</td>
                                                <td>{{ roll.color_name }}</td>
                                                <td>{{ roll.art_name }}</td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td colspan="10" class="text-center">No data found!</td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                        <div class="panel panel-info border-panel">
                            <div class="panel-body">
                                <div class='row'>
                                    <div class="col-md-3 pr-0">
                                        <div class="form-group has-float-label">
                                            <v-select v-model="fields.clr_id" :options="base_result.colorData" label="clr_name" :reduce="clr=>clr.clr_id" placeholder="Select Color" id="color_name" append-to-body> </v-select>
                                            <label for="clr_name">Color </label>
                                        </div>
                                    </div>

                                    <div class="col-md-3 pr-0">
                                        <div class="form-group has-float-label">
                                            <v-select
                                                v-if="warehouseNBin != undefined && warehouseNBin.warehouses != undefined"
                                                v-model="fields.warehouse_id"
                                                :options="warehouseNBin.warehouses"
                                                label="label"
                                                :reduce="(item) => item.value"
                                                placeholder="Choose a Warehouse"
                                            ></v-select>
                                        </div>
                                    </div>
                                    <div class="col-md-3 pr-0">
                                        <div class="form-group has-float-label">
                                            <v-select
                                                    v-if="fields.warehouse_id != null && warehouseNBin != undefined && warehouseNBin.bins[fields.warehouse_id] != undefined"
                                                v-model="fields.bin_id"
                                                :options="warehouseNBin.bins[fields.warehouse_id]"
                                                label="label"
                                                :reduce="(item) => item.value"
                                                placeholder="Choose a Bin"
                                            ></v-select>
                                        </div>
                                    </div>
                                    <!-- <div class="col-sm-1 pr-0">
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" class="form-control" id="group_name" placeholder="Group" v-model="fields.group">
                                            <label for="group_name"> Group</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-2 pr-0">
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" class="form-control" id="shrinkage_name" placeholder="Shrinkage" v-model="fields.shrinkage_group">
                                            <label for="shrinkage_name"> Shrinkage</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-1 pr-0">
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" class="form-control" id="shade_name" placeholder="Shade" v-model="fields.shade">
                                            <label for="shade_name"> Shade</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-3 pr-0">
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" class="form-control" id="remarks_name" placeholder="Remarks" v-model="fields.remarks">
                                            <label for="remarks_name"> Remarks</label>
                                        </div>
                                    </div> -->
                                    <div class='col-sm-2 pr0'>
                                        <div class="submit-invoice invoice-save-btn pull-right">
                                            <button type="button" class="btn btn-outline-success" @click="formSubmit()"> <i class="fa fa-save"></i> Update</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div v-else class="panel panel-info border-panel">
                <div class="panel-body">
                    <div v-if="itemLoading" class="animationLoading">
                        <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                    </div>
                    <h4 v-else class="text-center text-red">Please Type Challan/Invoice No </h4>
                </div>
            </div>

            <WashChallanView v-if="challanView" :id="challanId" @hideModal="challanView = false"  />
        </div>
    </div>

</template>

<script>
    import { http } from '@/http';
    import WashChallanView from '../../Wash-Challan/View.vue';
    export default {
        name: "WashColorAssign",
        components: {
            WashChallanView
        },
        data() {
            return {
                url: window.location.origin,
                pageLoader: false,
                attributes: [],
                itemLoading: false,
                pi_expand: false,
                summary_expand: false,
                filter_expand: false,
                isCheckAll: false,
                resultFlag: false,
                challans:[],
                warehouseNBin: null,
                fields: {
                    unit_id:null,
                    clr_id: null,
                    remarks: null,
                    warehouse_id: null,
                    bin_id: null,
                },
                search: {
                    rolls: null,
                    sup_rolls: null,
                    act_widths: null,
                    inv_widths: null,
                    cutable_widths: null,
                    head_cut_status: null,
                },
                roll_ids: [],
                colors: [],
                unitList: [],
                challan_list: [],
                disableGetRollBtn: false,
                disableSaveBtn: false,
                base_result:[],
                po_color_allocation:[],
                pi_info:[],
                result:[],
                checked_qty: 0,
                wash_colors_checkall:false,
                wash_colors:[],
                washChallan:false,
                disableWashChallanBtn:false,
                loaderWashChallanBtn:false,
                washChallanData:{
                    unit_id: null,
                    to_unit_id: null,
                    challan_date: null,
                    transport_name: null,
                    vehicle_no:null,
                    driver_name:null,
                    contact:null,
                    colors:[]
                },
                challanView:false,
                challanId:null,
                washUnits:[],
            };
        },
        // props:['attributes'],
        mounted() {
            //
        },

        created() {
            this.loadAttributes();
            
        },
        computed: {
            total_selected_yds() {
                return this.base_result.rolls.reduce((yds, val) => {
                    if (this.roll_ids.includes(val.roll_no)) {
                        yds += parseFloat(val.inv_yds);
                    }
                    return yds;
                }, 0);
            },
            excelDownloadUrl() {
                let rolls = [];
                $.each(this.result.rolls, function(index, val){
                    rolls.push(val.roll_no);
                });
                if(rolls.length > 0){
                    let param = $.param({
                            fields: this.fields,
                            rolls: rolls,
                            color_data: JSON.stringify(this.result.colorData)
                        });

                    return `challan-roll-excel?${param}`;
                }

                return false
            }
        },
        methods: {
            loadAttributes() {
                this.pageLoader = true;
                axios.get(`/store_inventory/roll-update-attributes`)
                .then((response) => {
                    if(response.data.type == 'success'){
                        this.attributes = response.data.values;
                        this.unitList = this.attributes.unitList;
                        this.washUnits = this.attributes.washUnit;
                        this.fields.unit_id = this.attributes.unit_id;
                        this.pageLoader = false;
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                })
            },
            selectAllWashColor()
            {
                this.wash_colors_checkall = !this.wash_colors_checkall;
                this.wash_colors = [];
                if(this.wash_colors_checkall)
                {
                    this.wash_colors = this.result.roll_summary.length > 0 ? this.result.roll_summary.filter(item => item.wash_challan_status === 2).map(item => item.clr_id) : [];
                }
            },
            selectSingleWashColor()
            {
                this.wash_colors_checkall = this.result.roll_summary.length === this.wash_colors.length ? true : false;
            },
            generateWashChallan()
            {
                if(confirm("Are you sure to generate fabric wash challan?"))
                {
                    if(this.disableWashChallanBtn)
                    {
                        return;
                    }
                    if(this.wash_colors.length > 0)
                    {
                        if (this.washChallanData.to_unit_id == null) {
                            $.notify("Transfer unit is required!", "error");
                        } else if (this.washChallanData.challan_date == null) {
                            $.notify("New challan date is required!", "error");
                        }else{
                            this.washChallanData.unit_id = this.fields.unit_id;
                            this.washChallanData.colors = this.result.roll_summary.filter(item => this.wash_colors.includes(parseInt(item.clr_id)));
                            this.disableWashChallanBtn = this.loaderWashChallanBtn = true;
                            axios.post(`/store_inventory/wash-challan`,this.washChallanData)
                                .then((response) => {
                                    this.disableWashChallanBtn = this.loaderWashChallanBtn = false;
                                    $.notify(response.data.message,response.data.status);
                                    if(response.data.status === 'success')
                                    {
                                        this.washChallan = false;
                                        this.challanView=true;
                                        this.challanId = response.data.challan_id;
                                        this.getAllRolls();
                                    }
                                })
                                .catch((error) => {
                                    console.log(error);
                                    this.errors = true;
                                })
                                .finally(() => {
                                    loading(false);
                                });
                        }

                    }else{
                        $.notify('Please Select Color','error');
                    }
                }
            },
            onChallanSearch(search, loading) {
                if(this.fields.unit_id == null){
                    $.notify('Unit can not be null', 'error');
                    return ;
                }
                if (search.length && search.length > 3) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        this.challan_list = [];
                        axios.get(`/store_inventory/challan-invoice-seach?search_text=${search}&unit_id=${this.fields.unit_id}`)
                            .then((response) => {
                                this.challan_list = response.data;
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
            setData()
            {
                // this.fields.gate_in_ids = this.challan.gi_id;
                // this.fields.challan_no = this.challan.challan_no;
            },
            async getAllRolls() {
                this.resultFlag = false;
                this.itemLoading = true;
                this.disableGetRollBtn = true;
                this.resetFilter();
                // this.base_result = [];
                // this.result = [];
                await axios.get(this.url+'/store_inventory/wash-color-roll', {
                        params: {'challans':this.challans, 'unit_id': this.fields.unit_id}
                    })
                    .then(response => {
                        // console.log(response.data)
                        this.resultFlag = true;
                        if(response.data.type === 'success'){
                            this.disableGetRollBtn = false;
                            this.base_result = response.data.values;
                            this.result = JSON.parse(JSON.stringify(this.base_result));
                            this.po_color_allocation = response.data.po_color_allocation;
                            this.pi_info = response.data.pi_info;
                            this.warehouseNBin = response.data.warehouse_n_bins;
                            // this.onChangeSearch();
                            this.itemLoading = false;
                        }else{
                            $.notify(response.data.message, response.data.type);
                        }
                    })
                    .finally(error => {
                        this.disableGetRollBtn = false;
                    })
            },
            async onChangeSearch(){
                let flag = 0;
                if(this.search.colors != null){
                    flag = 1;
                }else if(this.search.cutable_widths != null){
                    flag = 1;
                }else if(this.search.inv_widths != null){
                    flag = 1;
                }else if(this.search.act_widths != null){
                    flag = 1;
                }else if(this.search.remarks != null){
                    flag = 1;
                }else if(this.search.rolls != null){
                    flag = 1;
                }else if(this.search.head_cut_status != null){
                    flag = 1;
                }
                if (flag === 1) {
                    $('.app-loader').show();
                    // let selectedRoll = [];
                    // $.each(this.rolls, function(index, val){
                    //     selectedRoll.push(val.roll_no);
                    // });
                    let data = {
                        search: this.search,
                        rolls: this.base_result.rolls,
                        selected_rolls: this.roll_ids,
                    };
                    await axios.post(this.url+'/store_inventory/wash-color-roll-filter', data)
                    .then(response => {
                        $('.app-loader').hide();
                        // console.log(this.search)
                        if(response.data.type === 'success'){
                            this.result.rolls = response.data.values.rolls;
                            this.checkStatus();
                            this.result.roll_summary = response.data.values.roll_summary;
                            if(this.search.colors == null || this.search.colors.length == 0){
                                this.result.colorList = response.data.values.colorList
                            }

                            if(this.search.rolls == null || this.search.rolls.length == 0){
                                this.result.rollList = response.data.values.rollList
                            }

                            if(this.search.cutable_widths == null || this.search.cutable_widths.length == 0){
                                this.result.cutableWidthList = response.data.values.cutableWidthList
                            }
                            if(this.search.inv_widths == null || this.search.inv_widths.length == 0){
                                this.result.invWidthList = response.data.values.invWidthList
                            }
                            if(this.search.act_widths == null || this.search.act_widths.length == 0){
                                this.result.actWidthList = response.data.values.actWidthList
                            }

                        }else{
                            $.notify(response.data.message, response.data.type);
                        }
                    })
                    .finally(error => {
                        $('.app-loader').hide();
                        // this.disableGetRollBtn = false;
                    })
                }

            },

            async formSubmit(){
                $('.app-loader').show();
                let data = {
                    selected_roll_ids: this.roll_ids,
                    rolls: this.base_result.rolls,
                    fields: this.fields,
                    color_data: this.base_result.colorData
                };
                await http.post('store_inventory/wash-color-update', data)
                    .then(response => {
                        $('.app-loader').hide();
                        $.notify(response.data.message, response.data.type);
                        if(response.data.type == 'success'){
                            this.getAllRolls();
                            this.resetFilter();
                        }
                    })
                    .finally(error => {
                        $('.app-loader').hide();
                    })
            },
            async excelDownload(){
                $('.app-loader').show();
                let rolls = [];
                $.each(this.result.rolls, function(index, val){
                    rolls.push(val.roll_no);
                });
                if(rolls.length > 0){
                    await http.get('store_inventory/challan-roll-excel', {
                        params: {
                            fields: this.fields,
                            rolls: rolls,
                            color_data: JSON.stringify(this.result.colorData)
                        }
                    })
                    .then(response => {
                        $('.app-loader').hide();
                        console.log(response.data)
                    })
                    .finally(error => {
                        $('.app-loader').hide();
                    })
                }
            },
            onChangeRoll(event, roll){
                if (event.target.checked) {
                    this.roll_ids.push(roll.roll_no);
                }else{
                    const index = this.roll_ids.indexOf(roll.roll_no);
                    if (index !== -1) {
                        this.roll_ids.splice(index, 1); // Remove unchecked item from this.rolls
                    }
                }
                this.checkStatus()
            },
            checkAll(event) {
                if (event.target.checked) {
                    // User is checking all items
                    this.isCheckAll = true;
                    this.result.rolls.forEach((item) => {
                        if (item.is_bin === 'No' && !item.checked) {
                            item.checked = true;
                            if (!this.roll_ids.includes(item.roll_no)) {
                                this.roll_ids.push(item.roll_no);
                            }
                        }
                    });
                } else {
                    // User is unchecking all items
                    this.isCheckAll = false;
                    this.result.rolls.forEach((item) => {
                        if (item.checked) {
                            item.checked = false;
                            const index = this.roll_ids.indexOf(item.roll_no);
                            if (index !== -1) {
                                this.roll_ids.splice(index, 1); // Remove unchecked item from this.rolls
                            }
                        }
                    });
                }
            },
            checkStatus(){
                this.isCheckAll = this.result.rolls.every(item => item.checked);
            },
            resetFilter(){
                this.roll_ids = [];
            },

        },
    };
</script>
<style scoped>
    .panel{
        margin-bottom: 5px;
        margin-top: 5px;
    }
    .fixed_making{
        height: calc(48vh);
        overflow: auto;
    }
    .form-group {
        margin-bottom: 5px;
    }
    .type-active {
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
    }
    .top_fixed_area td{
        background: #e5e5e5;
        position: sticky;
        top: 28px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 1;
    }
    .table-fiexed-section thead tr th{
        background: #ceebee;
        position: -webkit-sticky;
        position: sticky;
        top: -2px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 5;
    }
    .table-fiexed-section.table th {
        padding: 7px 5px;
        padding-bottom: 2px;
    }
    .pa-5{
        padding: 5px !important;
    }
    .pa-7{
        padding: 7px !important;
    }
    .v-select-list {
        max-height: 300px;
        overflow-y: auto;
    }
    .v-select-list {
        z-index: 9999;
    }
</style>
