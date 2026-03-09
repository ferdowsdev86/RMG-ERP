<template>
    <div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="panel panel-info border-panel">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label">
                                <v-select v-model="fields.unit_id" :options="unitList" @input="getFloors" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit"></v-select>
                                <label for="unit">Unit</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label">
                                <v-select v-model="fields.buyer_id" :options="buyerList" label="b_shortname" :reduce="(buyer) => buyer.b_id" @input="dataChange(1)" placeholder="Choose buyer..." id="buyer"></v-select>
                                <label for="buyer">Buyer</label>
                            </div>
                        </div>

                        <div class="col-md-2 pr-0">
                            <div class="form-group has-float-label has-required">
                                <vue-autosuggest
                                    v-model="fields.requisition.requisition_no"
                                    :suggestions="items"
                                    :input-props="{id:'autosuggest__input', class:'autosuggest_custom_input', placeholder:'Type to search type ...'}"
                                    @input="reqInputOnInputChange"
                                    @selected="reqInputOnSelected"
                                    :get-suggestion-value="getReqValue">
                                    <template slot-scope="{suggestion}">
                                        <span class="my-suggestion-item">{{suggestion.item.requisition_no}}</span>
                                    </template>
                                </vue-autosuggest>
                                <label for="requisition_no">Requisition No.</label>
                                <small v-if="errors.requisition_no" class="text-danger">{{errors.requisition_no[0]}}</small>
                            </div>
                        </div>

                        <div class="col-md-1 pr-0">
                            <div class="form-group has-float-label has-required">
                                <input type="number" class="form-control" id="requisition_qty" v-model="fields.requisition.requisition_qty" autocomplete="off" />
                                <label for="requisition_qty">Req. Qty.</label>
                                <small v-if="errors.requisition_qty" class="text-danger">{{errors.requisition_qty[0]}}</small>
                            </div>
                        </div>
                        <div class="col-md-1 pr-0">
                            <div class="form-group has-float-label">
                                <input type="number" class="form-control" id="requisition_qty" v-model="fields.requisition.issue_qty" autocomplete="off" readonly />
                                <label for="requisition_qty">Issue Qty.</label>

                            </div>
                        </div>
                        <div class="col-md-2 pr-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.order" :filterable="false" :options="order_list" label="order_code"
                                    :reduce="(order) =>order" id="order_id" @search="onOrderSearch" @input="setData('manual')" placeholder="Search order No. ...">
                                    <template slot="no-options">
                                        Type to search Order No. ...
                                    </template>
                                </v-select>
                                <label for="order_id">Order No.</label>
                                <small v-if="errors.order_id" class="text-danger">{{errors.order_id[0]}}</small>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                <input type="text" class="form-control" id="order_qty" v-model="fields.order_qty" readonly autocomplete="off" />
                                <label for="order_qty">Order Qty</label>
                                <small v-if="errors.order_qty" class="text-danger">{{ errors.order_qty[0] }}</small>
                            </div>
                        </div>
                        <div class="col-md-4 pr-0">
                            <div class="form-group has-float-label has-required">
                                <input type="text" class="form-control" id="stl_id" v-model="fields.stl_no" readonly autocomplete="off" />
                                <label for="stl_id">Style</label>
                            </div>
                        </div>

                        <div class="col-sm-2 pr-0">
                            <button type="button" class="btn btn-outline-success btn-sm" @click="onClickFilter('manual')"><i class="fa fa-search"></i></button>
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="reset data" @click="resetData()" class="btn btn-sm btn-outline-danger ml-3"><i class="fa fa-refresh"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel panel-info border-panel" v-if="selectedItems.length > 0">
                <div class="panel-heading">Issue Details - {{ fields?.order?.order_code }}</div>
                <div class="panel-body p-1">
                    <div v-for="(details, i) in selectedItems" :key="i">
                        <div class="panel border-1">
                            <div class="panel-body pb-0" :class="details.t_count > 5?'fixed_making':''">
                                <div class="row ">
                                    <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                        <thead class="top_fixed_area">
                                            <tr class="text-center active ">
                                                <!-- <th class="vertical-align" width="120">Item</th> -->
                                                <th class="vertical-align" width="220">Item Description</th>
                                                <!-- <th class="vertical-align" width="120">UOM</th> -->
                                                <th class="vertical-align" width="100">Article</th>
                                                <th class="vertical-align" width="100">Garment Qty</th>
                                                <th class="vertical-align" width="80">Receive Qty</th>
                                                <th class="vertical-align" width="80">PO</th>
                                                <th class="vertical-align" width="80">CNT</th>
                                                <!-- <th class="vertical-align" width="80">
                                                    <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="PI Consumption">PI Cons.</a>
                                                </th>
                                                <th class="vertical-align" width="80">
                                                    <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Bulk Consumption">Bulk Cons.</a>
                                                </th> -->
                                                <th class="vertical-align" width="80">App Consumption</th>
                                                <th class="vertical-align" width="80">Total Required</th>
                                                <th class="vertical-align" width="80">Total Issued</th>
                                                <th class="vertical-align" width="100">Inventory</th>
                                                <th class="vertical-align" width="100">Stock</th>
                                                <th class="vertical-align" width="80">Required Qty</th>
                                                <th class="vertical-align" width="100">Booked Qty</th>
                                                <th class="vertical-align" width="100">Issue Inventory</th>
                                                <!-- <th class="vertical-align" width="100">Issue Stock</th> -->
                                                <th class="vertical-align" width="100">Issue Booked</th>
                                            </tr>
                                        </thead>
                                        <tbody class="xyz-body">
                                            <tr class="type-active top_fixed_area">
                                                <td colspan="6">
                                                    <h4 class="capilize text-blue" >
                                                        {{ details.item_name }}
                                                    </h4>
                                                </td>
                                                <td>
                                                    <input type="number" step="any" v-model="details.approved_consumption" class="form-control cursor-pointer" @input="onGlobalChagne(details, 'approved_consumption')">
                                                </td>
                                                <td colspan="2"></td>
                                                <td>{{ (parseFloat(details.total_qty) + details.values.reduce((total,{booking_qty}) => parseFloat(total)+parseFloat(booking_qty||0),0)).toFixed(2)}}</td>
                                                <td colspan="6">{{ parseFloat(details.total_stock).toFixed(2) }}</td>
                                            </tr>
                                            <template v-for="value in details.values">
                                                <tr>
                                                    <td>{{ value.description }}</td>
                                                    <td>{{ value.art_name }}</td>
                                                    <td>
                                                        <input type="number" step="any" v-model="value.order_qty" class="form-control cursor-pointer" @input="onChangeReq(value)">
                                                    </td>
                                                    <td> {{ value.receive_qty }}</td>
                                                    <td>{{ value.po_no }}</td>
                                                    <td>{{ value.cnt_no }}</td>
                                                    <td>
                                                        <input type="number" step="any" v-model="value.approved_consumption" class="form-control cursor-pointer" @input="onChangeReq(value)">
                                                    </td>
                                                    <td>{{ value.total_require_qty }} {{ value.uom_name }}</td>
                                                    <td>{{ parseFloat(value.issued_qty).toFixed(2) }} {{ value.uom_name }}</td>
                                                    <td>{{ parseFloat(value.qty||0)+parseFloat(value.booking_qty||0) }} {{ value.uom_name }}</td>
                                                    <td>{{ value.stock }} {{ value.uom_name }}</td>
                                                    <td> {{ value.required_qty }}</td>
                                                    <td> {{ value.booking_qty }} {{ value.uom_name }}</td>
                                                    <td>
                                                        <input type="text" step="any" v-model="value.issue_qty" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()":disabled="value.qty == 0">
                                                    </td>
                                                    <!-- <td>
                                                        <input type="text" step="any" v-model="value.issue_stock" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()">
                                                    </td>
                                                    <td>
                                                        <input type="text" step="any" v-model="value.issue_booking" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()">
                                                    </td> -->
                                                    <td>
                                                        <input type="text" step="any" v-model="value.issue_booking" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()" :disabled="value.booking_qty == 0">
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="panel panel-info border-panel">
                        <div class="panel-body">
                            <div class='row'>
                                <div class='col-sm-4'>
                                    <div class="form-group has-float-label mb-0">
                                        <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                        <label for="remarks">Remarks</label>
                                    </div>
                                </div>
                                <div class='col-sm-8'>
                                    <div class='row'>
                                        <div class="col-md-4 pr-0">
                                            <div class="form-group has-float-label">
                                                <v-select required v-model="fields.floor_id" :options="floors"
                                                        label="hr_floor_name" @input="getFloorLines('manual')"
                                                        :reduce="floor=>floor.hr_floor_id" id="unit_floor"
                                                        placeholder="Type to search unit floor ...">
                                                    <template slot="no-options">
                                                        Type to search unit floor ...
                                                    </template>
                                                </v-select>
                                                <label for="unit_floor">Unit Floors <span
                                                    class="text-danger">*</span></label>
                                            </div>
                                        </div>
                                        <div class="col-md-4 pr-0">
                                            <div class="form-group has-float-label">
                                                <v-select required v-model="fields.line_id" :options="lines"
                                                        label="hr_line_name"
                                                        :reduce="line=>line.hr_line_id" id="unit_lines"

                                                        placeholder="Type to search unit lines ...">
                                                    <template slot="no-options">
                                                        Type to search unit lines ...
                                                    </template>
                                                </v-select>
                                                <label for="unit_lines">Unit lines <span
                                                    class="text-danger">*</span></label>
                                            </div>
                                        </div>
                                        <div class="col-md-4 pr-0">
                                            <div class="form-group m-0 has-float-label select-search-group">
                                                <v-select v-model="fields.department_id" :options="departments" label="hr_department_name" :reduce="department=>department.hr_department_id" id="department_id" @search="onSearch" placeholder="Type to search department ...">
                                                    <template slot="no-options">
                                                    Type to search department ...
                                                    </template>
                                                </v-select>
                                                <label for="department_id">Department</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4 pr-0">
                                            <div class="form-group m-0 has-float-label select-search-group has-required">
                                                <v-select v-model="fields.employee_id" :options="employees" label="name" :reduce="employee=>employee.id" id="employee_id" @search="onSearch" placeholder="Type to search employee ...">
                                                    <template slot="no-options">
                                                    Type to search employee ...
                                                    </template>
                                                </v-select>
                                                <label for="employee_id">Employee ID</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-3 pr-0">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.ref_order_id" :options="order_list" label="order_code" :reduce="(order) =>order.order_id" id="ref_order_id" @search="onOrderSearch" placeholder="Search order No. ...">
                                                    <template slot="no-options">
                                                        Type to search Order No. ...
                                                    </template>
                                                </v-select>
                                                <label for="ref_order_id">Ref Order No.</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-3 pr-0">
                                            <div class="form-group has-float-label has-required mb-0">
                                                <input type="date" class="form-control" id="issueDate" placeholder="Issue Date" v-model="fields.issue_date" required>
                                                <label for="issueDate"> Issue Date</label>
                                            </div>
                                        </div>
                                        <div class='col-sm-2 pr0'>
                                            <div class="submit-invoice invoice-save-btn pull-right">
                                                <button type="button" class="btn btn-outline-success" @click="formSubmit()"> <i class="fa fa-save"></i> Save</button>
                                            </div>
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
                    <h4 v-if="fields.unit_id === ''" class="text-center text-red">Please Select Unit </h4>
                    <h4 v-else-if="fields.buyer_id === ''" class="text-center text-red">Please Select Buyer </h4>
                    <h4 v-else-if="fields.order_id === ''" class="text-center text-red">Please Select Order </h4>
                    <h4 v-else class="text-center text-red">Please Select items for issue </h4>
                </div>
            </div>
            <!-- search load modal -->
            <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
              <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-4 d-flex">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" >
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Choose Item </h5>
                            </div>
                            <div class="col-4 p-0 text-center">

                            </div>
                            <div class="col-md-4 d-flex justify-content-end">
                                <!-- <div class="icon-input">
                                    <input class="form-control float-right" style="width: 250px" type="text" v-model="searchValue" placeholder="Search..." @input="allItemChecked"/>
                                    <i class="fa fa-search"></i>
                                </div> -->
                                <div>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="h-min-400">
                          <div class="modal-content-result" id="content-result-common">
                            <div v-if="itemLoading" class="animationLoading">
                                <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                            </div>
                            <div v-else class="item_section">
                                <div class="panel">
                                    <div class="panel-body pl-0 pr-0">
                                        <div class="table-responsive"  style="max-height: calc(100vh - 190px)">
                                        <table class="table table-bordered table-fixed table-head table-quick" id="itemList" style= "width:100%">
                                            <thead>
                                                <tr class="text-center sticky-top active">
                                                    <th style= " width:2% !important">
                                                        <!-- <div class="custom-control custom-checkbox custom-control-inline move-checkbox" >
                                                            <input type="checkbox" class="custom-control-input" :id="'itemAll'" v-model="fields.all_checked" @input="allChecked()">
                                                            <label class="custom-control-label control-labelbox" :for="'itemAll'" ></label>
                                                        </div> -->
                                                   </th>
                                                    <th class="vertical-align" style= " width:6% !important">Item Name</th>

                                                    <th class="vertical-align" style= " width:6% !important">Article</th>
                                                    <th class="vertical-align" style= " width:6% !important">Consumption</th>
                                                    <th class="vertical-align" style= " width:6% !important">UOM </th>
                                                </tr>
                                            </thead>

                                            <tbody class="xyz-body">
                                                <tr v-for="(item, f) in itemList" :key="f" class="">
                                                    <td class="text-center">
                                                        <template >
                                                            <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                                <input type="checkbox" class="custom-control-input" :id="'item-'+f" v-model="selectedItems" :value="item">
                                                                <label class="custom-control-label control-labelbox" :for="'item-'+f"></label>
                                                            </div>
                                                        </template>
                                                    </td>

                                                    <td> {{ item.item_name }}</td>
                                                    <td> {{ item.art_name }}</td>
                                                    <td> {{ item.pi_consumption }}</td>
                                                    <td> {{ item.uom_name }}</td>
                                                </tr>
                                                <tr v-if="itemList.length === 0" >
                                                    <td colspan="6"> <h4 class="text-center"> No item found! </h4></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        </div>
                                    </div>
                                </div>

                            </div>
                          </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div style="display: flex; justify-content: center;">

                        </div>
                        <div style="display: flex; justify-content: center;">

                        </div>
                      <div class="inner_buttons">

                        <button class=" btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit" tabindex="0" @click="selectedOk">
                         <i class="las la-check"></i> Done
                        </button>
                        <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"><i class="las la-times"></i> Cancel </a>

                      </div>
                    </div>
                </div>
              </div>
            </div>
        </div>
    </div>
</template>
<script>
    import { VueAutosuggest } from "vue-autosuggest";
    export default {
        name: "storeInventoryIssueCreate",
        components: { VueAutosuggest },
        data() {
            return {
                url: window.location.origin,
                attributes: [],
                pageLoader: false,
                order_list:[],
                clr_list:[],
                items:[],
                errors:{},
                fields:{
                    unit_id:"",
                    order_id:"",
                    ref_order_id:"",
                    style_id:"",
                    buyer_id:"",
                    remarks:"",
                    stl_no:"",
                    issue_date: '',
                    floor_id:'',
                    line_id:'',
                    employee_id:'',
                    department_id:'65',
                    requisition:{
                        requisition_no: '',
                        requisition_qty: 0,
                        issue_qty: 0,
                    }

                },
                unitList: [],
                buyerList: [],
                poList: [],
                itemList: [],
                selectedItems: [],
                uomList: [],
                employees: [],
                departments: [],
                lines: [],
                floors: [],
                item_type: [{key:"Fabric",value:1},{key:"Accessories",value:2}],
                loading:false,
                itemLoading:false,
                req_flag:false,
                ord_search_flag:false
            };
        },
        //
        created() {
            this.loadAttributes();
        },
        methods: {
            loadAttributes() {
                this.pageLoader = true;
                axios.get(`/store_inventory/store-issue-attributes`)
                .then((response) => {
                    if(response.data.type == 'success'){
                        this.attributes = response.data.values;
                        this.buyerList = this.attributes.buyerList;
                        this.uomList = this.attributes.uomList;
                        this.unitList = this.attributes.unitList;
                        this.fields.issue_date = this.attributes.current_date;
                        this.fields.type = 1;
                        this.fields.unit_id = this.attributes.unit_id;
                        this.fields.buyer_id = this.attributes.buyer_id;
                        this.departments = this.attributes.departments;
                        this.getFloors();
                        this.pageLoader = false;
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                })
            },
            dataChange(type){

            },
            getFloorLines(category) {
                let floor_id = this.fields.floor_id;
                this.fields.line_id = '';
                this.lines = [];
                axios.get('/production-tracking/floor-lines?floor_id=' + floor_id)
                    .then(response => {
                        this.lines = response.data;
                        /*if(category == 'initial'){
                            if(this.fields.unit_id == 1){
                                this.fields.line_id = 620;
                            }else if(this.fields.unit_id == 2){
                                this.fields.line_id = 290;
                            }else if(this.fields.unit_id == 3){
                                this.fields.line_id = 241;
                            }
                        }*/
                    })
                    .catch(err => {
                        console.error(err)
                    })
            },
            getEmployees() {
                let unit_id =  this.fields.unit_id;
                this.employees = [];
                this.fields.employee_id = '';
                if (unit_id !== null) {
                    axios.get('/store_inventory/direct-issue-employees?unit_id=' + unit_id)
                        .then(response => {
                            this.employees = response.data
                        })
                        .catch(err => {
                            console.error(err)
                        })
                }
            },
            getFloors() {
                let unit_id =  this.fields.unit_id;
                this.floors = [];
                this.lines = [];
                this.fields.floor_id = '';
                this.fields.line_id = '';
                if (unit_id !== null) {
                    axios.get('/production-tracking/floors?unit_id=' + unit_id)
                        .then(response => {
                            this.floors = response.data;
                            /*if(unit_id == 1){
                                this.fields.floor_id = 112;
                            }else if(unit_id == 2){
                                this.fields.floor_id = 85;
                            }else if(unit_id == 3){
                                this.fields.floor_id = 67;
                            }*/
                            this.getFloorLines('initial');
                        })
                        .catch(err => {
                            console.error(err)
                        })
                }
            },
            onSearch(search, loading){
                if(this.fields.unit_id != '' && search.length) {
                    loading(true);
                    axios.get('/hr/unit-associate-search', {
                        params: {
                          keyword: search,
                          unit_id: this.fields.unit_id
                        }
                    })
                    .then(response => {
                        this.employees = response.data
                        // console.log(response.data)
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
            setData(loadType)
            {
                this.fields.style_id = this.fields.order.stl_id;
                this.fields.order_qty = this.fields.order.order_qty;
                this.fields.stl_no = this.fields.order.stl_no;
                this.fields.order_id = this.fields.order.order_id;
                this.onClickFilter(loadType);
            },
            onOrderSearch(search, loading) {
                if (search.length) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        this.order_list = [];
                        axios
                            .get(`/production/buyer-order-list?search_text=${search}&b_id=${this.fields.buyer_id}`)
                            .then((response) => {
                                // console.log(response);
                                this.order_list = response.data;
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
            onClickFilter(loadType){
                let flag = 0;
                let message = 'Something wrong, please try again!';
                if(this.fields.unit_id === ''){
                    flag = 1;
                    message = 'Unit fields is required';
                }else if(this.fields.buyer_id === ''){
                    flag = 1;
                    message = 'Buyer fields is required';
                }else if(this.fields.order_id === ''){
                    flag = 1;
                    message = 'Order fields is required';

                }
                if(flag === 0){
                    $("#right_modal_common").modal('show');
                    this.selectedItems = [];
                    this.filterIssueSearch(loadType);
                }else{
                    $.notify(message, 'error');
                }
            },
            filterIssueSearch(loadType){
                this.itemLoading = true;
                axios.get(this.url+'/store_inventory/stock-order-wise-items', {
                    params: this.fields,
                })
                .then(response => {
                    // console.log(response.data)
                    if(response.data.type === 'success'){
                        this.itemList = response.data.value;
                        this.fields.ref_order_id = this.fields.order_id;
                        if(loadType == 'auto'){
                            this.setItemsAuto();
                        }
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }

                    setTimeout(() => this.itemLoading = false, 500);

                })
                .catch(error => {
                    console.log(error)
                    this.errors = true;
                })
            },
            setItemsAuto(){
                Object.values(this.fields.requisition.req_items).forEach(item_id => {
                    this.selectedItems.push(this.itemList[item_id]);
                });
                setTimeout(() => this.selectedOk(), 500);
            },
            selectedOk(){
                if(this.selectedItems.length > 0){
                    $('.close').click();
                }else{
                    $.notify('No item choose!', 'error');
                }
            },
            onGlobalChagne(data, col){
                let self = this;
                // let setValue = data.approved_consumption;
                $.each(data.values, function(key, val){
                    if(col == 'approved_consumption'){
                        val.approved_consumption = data.approved_consumption;
                    }
                });
            },
            onChangeReq(value){
                // console.log(value)
                value.total_require_qty = 0;
                if(parseFloat(value.approved_consumption) > 0 && parseFloat(value.order_qty) > 0){
                    value.required_qty = parseFloat((value.approved_consumption*value.order_qty)-value.issued_qty).toFixed(2);
                    // console.log(value.required_qty)
                    value.total_require_qty = parseFloat(value.approved_consumption*value.order_qty).toFixed(2);
                    if(value.required_qty < 0){
                        value.required_qty = 0;
                    }
                }else{
                    value.required_qty = 0;
                }
            },
            formSubmit(){
                if(this.selectedItems.length > 0)
                {
                    let count = 0;
                    let qty = 0;
                    let msg = '';
                    Object.values(this.selectedItems).forEach((seItem) => {
                        Object.values(seItem.values).forEach((item) => {
                            if(parseFloat(item.issue_qty) > 0 && parseFloat(item.issue_qty) > (parseFloat(item.qty||0)+parseFloat(item.booking_qty||0)))
                            {
                                msg = 'Issue qty can not be exceed inventory qty';
                                count++;
                            }
                            // else if(parseFloat(item.issue_stock) > 0 && parseFloat(item.issue_stock) > parseFloat(item.stock))
                            // {
                            //     msg = 'Issue stock can not be exceed stock qty';
                            //     count++;
                            // }else if(parseFloat(item.issue_booking) > 0 && parseFloat(item.issue_booking) > parseFloat(item.booking_qty))
                            // {
                            //     msg = 'Issue booking can not be exceed booking qty';
                            //     count++;
                            // }else if(parseFloat(item.issue_qty) > 0)
                            // {
                                // if(typeof item.approved_consumption == 'undefined' || parseFloat(item.approved_consumption) == 0){
                                //     msg = 'Approve consumption can not be null!';
                                //     count++;
                                // }
                                // else if(parseFloat(item.bulk_consumption) == 0){
                                //     msg = 'Bulk consumption can not be null!, Please Contract the CAD Manager';
                                //     count++;
                                // }
                                // else if(parseFloat(item.bulk_consumption) > 0 && parseFloat(item.approved_consumption) > parseFloat(item.bulk_consumption)){
                                //     msg = 'Approve consumption can not be greater than bulk consumption!';
                                //     count++;
                                // }
                            // }
                            qty += parseFloat(item.issue_qty||0);
                        });
                    });

                    if(parseFloat(qty) < 0.1){
                        msg = 'Issue qty can not be null!';
                        count++;
                    }
                    if(this.fields.ref_order_id == null){
                        msg = 'Ref order can not be null!';
                        count++;
                    }
                    // if(this.fields.requisition.requisition_no == ''){
                    //     msg = 'Requisition no can not be null!';
                    //     count++;
                    // }
                    // if(parseFloat(this.fields.requisition.requisition_qty) == 0){
                    //     msg = 'Requisition Quantity can not be null/0!';
                    //     count++;
                    // }
                    if(count === 0)
                    {
                        $('.app-loader').show();
                        this.fields.items = this.selectedItems;
                        this.fields.total_issue_qty = qty;
                        axios.post(this.url + "/store_inventory/manual-issue", this.fields)
                        .then((response) => {
                            $('.app-loader').hide();
                            // console.log(response);
                            if (response.data.type === "success") {
                                window.location.href = response.data.url;
                            }
                            $.notify(response.data.message, response.data.type);
                        })
                        .catch((error) => {
                            $.notify("Something wrong, please try again!", "error");
                        });
                    }else{
                        $.notify(msg, "error");
                    }

                }else{
                    $.notify("Please select item!", "error");
                }
            },
            reqInputOnSelected(item) {
                if (item) {
                    // this.fields.requisition_no = item.item.requisition_no;
                    // this.fields.requisition_qty = item.item.requisition_qty;
                    this.req_flag = false;
                    this.fields.requisition = item.item;
                    this.order_list = [];
                    if(item.item.order_no != ''){
                        let order = {
                            order_code: item.item.order_no,
                            order_id: item.item.order_id,
                            order_qty: item.item.order_qty,
                            stl_id: item.item.order_id,
                            stl_no: item.item.stl_no,
                            unit_id:this.fields.unit_id,
                        };
                        this.order_list = [order];
                        this.fields.order = order;
                        this.setData('auto');
                        this.req_flag = true;
                    }
                }
            },
            reqInputOnInputChange(text,loading) {
                if (text === '' || text === undefined) {
                    return;
                }
                if (this.fields.unit_id === '' || this.fields.unit_id === undefined) {
                    $.notify('Please select unit first', 'error');
                    return;
                }
                if(this.req_flag){
                    this.resetData();
                }
                if (text.length > 3) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        this.requisitions = [];
                        axios.post('/store_inventory/search-requisition-no', {
                                s: text,
                                unit_id: this.fields.unit_id
                            })
                            .then((response) => {
                                // console.log(response);
                                this.items = [{data: response.data}];
                            })
                            .catch((error) => {
                                console.log(error);
                                this.errors = true;
                            })
                            .finally(() => {

                            });
                    }, 500);
                }
            },
            getReqValue(item){
                return item.item.requisition_no;
            },
            resetData(){
                let requisitionNo = this.fields.requisition.requisition_no;
                this.fields.requisition_qty = 0;
                this.fields.issue_qty = 0;
                this.fields.order = {};
                this.order_list = [];
                this.selectedItems = [];
                this.fields.order_id = '';
                this.fields.requisition = {
                    requisition_no: requisitionNo,
                    requisition_qty: 0,
                    issue_qty: 0,
                };
                this.fields.stl_no = '';
                this.fields.style_id = '';
                this.req_flag = false;
            }
        },
    };
</script>

<style scoped>
.fixed_making{
    height: calc(48vh);
    overflow: auto;
}
.form-group {
    margin-bottom: 0px;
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
    top: -16px;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
    z-index: 5;
}
.border-panel {
    border-radius: 7px;
    border: 1px solid #ccc;
}
.form-group input{
    height:33px !important;
}

#autosuggest__input {
    outline: none;
    position: relative;
    display: block;
    border: 1px solid #616161;
    padding: 5px;
    width: 100%;
    box-sizing: border-box;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
}

#autosuggest__input.autosuggest__input-open {
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
}

.autosuggest__results-container {
    position: relative;
    width: 100%;
}

.autosuggest__results {
    font-weight: 300;
    margin: 0;
    position: absolute;
    z-index: 10000001;
    width: 100%;
    border: 1px solid #e0e0e0;
    border-bottom-left-radius: 4px;
    border-bottom-right-radius: 4px;
    background: white;
    padding: 0px;
}

.autosuggest__results ul {
    list-style: none;
    padding-left: 0;
    margin: 0;
}

.autosuggest__results .autosuggest__results-item {
    cursor: pointer;
    padding: 15px;
}

#autosuggest ul:nth-child(1) > .autosuggest__results_title {
    border-top: none;
}

.autosuggest__results .autosuggest__results_title {
    color: gray;
    font-size: 11px;
    margin-left: 0;
    padding: 15px 13px 5px;
    border-top: 1px solid lightgray;
}

.autosuggest__results .autosuggest__results-item:active,
.autosuggest__results .autosuggest__results-item:hover,
.autosuggest__results .autosuggest__results-item:focus,
.autosuggest__results .autosuggest__results-item.autosuggest__results-item--highlighted {
    background-color: #f6f6f6;
}
.autosuggest__results ul {
    height: 200px;
    overflow: auto;
}
</style>
