<template>
    <div>
        <div class="panel panel-info border-panel">
            <div class="panel-body">
                <div class="row">
                    <div class="col-sm-2 pr-0">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.type" :options="item_type" label="key" :reduce="(type) => type.value" placeholder="Choose Type..." id="item_type"></v-select>
                            <label for="item_type">Type</label>
                        </div>
                    </div>
                    <div class="col-sm-2 pr-0 pb-0">
                        <div class="form-group has-float-label has-required">
                            <v-select v-model="fields.unit_id" :options="unitList" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit"></v-select>
                            <label for="unit">Unit</label>
                        </div>
                    </div>
                    <div class="col-sm-2 pr-0 pb-0">
                        <div class="form-group has-float-label has-required">
                            <v-select v-model="fields.buyer_id" :options="buyerList" label="b_shortname" :reduce="(buyer) => buyer.b_id" @input="dataChange(1)" placeholder="Choose buyer..." id="buyer"></v-select>
                            <label for="buyer">Buyer</label>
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
                    <div class="col-md-2 pr-0">
                        <div class="form-group has-float-label has-required">
                            <input type="text" class="form-control" id="stl_id" v-model="fields.stl_no" readonly autocomplete="off" />
                            <label for="stl_id">Style</label>
                        </div>
                    </div>
                    <div class="col-md-1 pr-0">
                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                            <input type="text" class="form-control" id="order_qty" v-model="fields.order_qty" readonly autocomplete="off" />
                            <label for="order_qty">Order Qty</label>
                            <small v-if="errors.order_qty" class="text-danger">{{ errors.order_qty[0] }}</small>
                        </div>
                    </div>
                    <div class="col-sm-1">
                        <button type="button" class="btn btn-outline-success btn-sm" @click="onClickFilter('manual')"><i class="fa fa-search"></i></button>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel panel-info border-panel" v-if="selectedItems.length > 0">
            <!-- <div class="panel-heading">Issue Details</div> -->
            <div class="panel-body panel-body-content">
                <div v-for="(details, i) in selectedItems" :key="i">
                    <div class="panel border-1">
                        <div class="panel-body pb-0 fixed_making">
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
                                            <th class="vertical-align" width="80">
                                                <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Consumption">Cons.</a>
                                            </th>
                                            <th class="vertical-align" width="80">Cutting Percent</th>
                                            <th class="vertical-align" width="80">Total Issued</th>
                                            <th class="vertical-align" width="100">Inventory</th>
                                            <th class="vertical-align" width="100">Stock</th>
                                            <th class="vertical-align">Shrinkage</th>
                                            <th class="vertical-align">Width</th>
                                            <th class="vertical-align">Total Roll</th>
                                            <th class="vertical-align">Yds</th>
                                            <th class="vertical-align" width="80">Required Garment</th>
                                        </tr>
                                    </thead>
                                    <tbody class="xyz-body">
                                        <tr class="type-active top_fixed_area">
                                            <td colspan="5">
                                                <h4 class="capilize text-blue" >
                                                    {{ details.item_name }}
                                                </h4>
                                            </td>
                                            <td>
                                                <!-- <input type="number" step="any" v-model="details.cutting_percentage" class="form-control cursor-pointer" @input="onGlobalChagne(details, 'cutting_percentage')"> -->
                                            </td>
                                            <td ></td>
                                            <td>{{ parseFloat(details.total_qty).toFixed(2) }}</td>
                                            <td colspan="6">{{ parseFloat(details.total_stock).toFixed(2) }}</td>
                                        </tr>
                                        <template v-for="(value,i) in details.values">
                                            <tr class="top_fixed_color">
                                                <td colspan="14">{{ value.description }}</td>
                                                <!-- <td>{{ value.art_name }}</td> -->
                                            </tr>
                                            <tr>
                                                <td :rowspan="value.shrinkage_row">{{ value.description }}</td>
                                                <td :rowspan="value.shrinkage_row">{{ value.art_name }}</td>
                                                <td :rowspan="value.shrinkage_row" :class="value.order_qty > 0?'table-success':'table-warning'"> 
                                                    <input type="number" step="any" v-model="value.order_qty" class="form-control cursor-pointer">
                                                </td>
                                                <td :rowspan="value.shrinkage_row"> {{ value.receive_qty }}</td>
                                                <td :rowspan="value.shrinkage_row">{{ value.pi_consumption }}</td>
                                                <td :rowspan="value.shrinkage_row" class="table-warning">
                                                    <input type="number" step="any" v-model="value.cutting_percentage" class="form-control cursor-pointer">
                                                </td>
                                                
                                                <td :rowspan="value.shrinkage_row">{{ parseFloat(parseFloat(value.issued_qty)+parseFloat(value.issued_stock)).toFixed(2) }} {{ value.uom_name }}</td>
                                                <td :rowspan="value.shrinkage_row">{{ value.qty }} {{ value.uom_name }}</td>
                                                <td :rowspan="value.shrinkage_row">{{ value.stock }} {{ value.uom_name }}</td>

                                                <!-- <td :rowspan="value.shrinkage_row"> {{ value.required_qty }}</td> -->
                                                <!-- <template v-if="value.shrinkage_row == 1">
                                                    <td :rowspan="value.shrinkage_row" class="table-warning">
                                                        <input type="text" step="any" v-model="value.shrinkage" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()">
                                                    </td>
                                                    <td :rowspan="value.shrinkage_row" class="table-warning">
                                                        <input type="text" step="any" v-model="value.widht" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()">
                                                    </td>
                                                    <td :rowspan="value.shrinkage_row" class="table-warning">
                                                        <input type="text" step="any" v-model="value.issue_qty" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()">
                                                    </td>
                                                </template> -->
                                            </tr>
                                            <template v-if="value.shrinkage_row > 0">
                                                <tr v-for="(shrink_wid,s) in value.shrinkage_width">
                                                    <td :class="shrink_wid.shrinkage != null && shrink_wid.check?'table-success':'table-warning'">
                                                        <!-- <input type="text" step="any" v-model="shrink_wid.shrinkage" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()"> -->
                                                        {{ shrink_wid.shrinkage }}
                                                    </td>
                                                    <td :class="shrink_wid.width != null && shrink_wid.check?'table-success':'table-warning'">
                                                        <!-- <input type="text" step="any" v-model="shrink_wid.width" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()"> -->
                                                        {{ shrink_wid.width }}
                                                    </td>
                                                    <td>
                                                        <a @click="onClickRollDetails(shrink_wid.data, shrink_wid.qty)" data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show Roll" class="number fwb">{{ shrink_wid.no_of_roll }}</a>
                                                    </td>
                                                    <td> 
                                                        <a @click="onClickRollDetails(shrink_wid.data, shrink_wid.qty)" data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show Roll" class="number fwb">{{ shrink_wid.qty }}</a>
                                                    </td>
                                                    <td v-if="shrink_wid.qty > 0" class="text-center" :class="shrink_wid.check?'table-success':'table-warning'">
                                                        <!-- <input type="text" step="any" v-model="shrink_wid.require_garment" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()"> -->
                                                        <input type="checkbox" v-model="shrink_wid.check" :id="'checkbox_'+i+s" style="width:20px; height: 20px;">
                                                    </td>
                                                    <td v-else>
                                                        <p class="text-center">-</p>
                                                    </td>
                                                </tr>
                                            </template>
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
                                    <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="1"></textarea>
                                    <label for="remarks">Remarks</label>
                                </div>
                            </div>
                            <div class='col-sm-8'>
                                <div class='row'>
                                    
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
                                    <div class="col-sm-4">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="date" class="form-control" id="issueDate" placeholder="Issue Date" v-model="fields.requisition_date" required>
                                            <label for="issueDate"> Requisition Date</label>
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
        <div class="modal fade apps-modal" id="roll-details" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:220px;width: 400px;left: 25%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area pt-4 pl-4 pb-0">
                        <h4 class="font-weight-bold text-center">Roll Details</h4>
                    </div>
                    <div id="po-priority" class="pb-1" style="overflow:auto">
                        <div class="panel">
                            <div class="panel-body">
                                <div class="row">
                                    <div class='col quick-bom-table table-custom-scrollbar' id="po-list-section">
                                        <table class="table table-bordered table-hover table-fixed modal-table" id="itemList">
                                            <thead>
                                                <tr>
                                                    <th>Roll</th>
                                                    <th>Qty</th>
                                                    <th>Remaining</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template>
                                                    <tr v-for="roll in roll_info.data">
                                                        <td>{{ roll.roll }}</td>
                                                        <td>{{ roll.fab_yds }}</td>
                                                        <td>{{ roll.qty }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2" class="text-center">Total</td>
                                                        <td>{{ roll_info.total_yds }}</td>
                                                    </tr>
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
    </div>
</template>
<script>
    export default {
        name: "CuttingRequisitionCreate",
        components: { 
            //
        },
        data() {
            return {
                url: window.location.origin,
                order_list:[],
                clr_list:[],
                items:[],
                errors:{},
                roll_info:{
                    total_yds: 0,
                    data:[]
                },
                fields:{
                    unit_id:"",
                    order_id:"",
                    ref_order_id:"",
                    style_id:"",
                    buyer_id:"",
                    remarks:"",
                    stl_no:"",
                    requisition_date: '',
                    type: 1
                },
                unitList: [],
                buyerList: [],
                itemList: [],
                selectedItems: [],
                uomList: [],
                employees: [],
                item_type: [{key:"Fabric",value:1},{key:"Accessories",value:2}],
                loading:false,
                itemLoading:false,
                req_flag:false,
                ord_search_flag:false
            };
        },
        props: ["attributes"],
        created() {
            this.buyerList = this.attributes.buyerList;
            this.uomList = this.attributes.uomList;
            this.unitList = this.attributes.unitList;
            this.fields.requisition_date = this.attributes.current_date;
            // this.fields.type = 1;
            this.fields.unit_id = this.attributes.unit_id;
            this.fields.buyer_id = this.attributes.buyer_id;
        },
        methods: {
            dataChange(type){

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
                axios.get(this.url+'/store_inventory/stock-shrinkage-wise-items', {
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
            /*onGlobalChagne(data, col){
                let self = this;
                $.each(data.values, function(key, val){
                    if(col == 'cutting_percentage'){
                        val.cutting_percentage = data.cutting_percentage;
                        this.onChangeReq(val)
                    }
                });
            },*/
            onChangeReq(value){
                if(parseFloat(value.cutting_percentage) > 0 && parseFloat(value.order_qty) > 0){
                    
                    value.required_qty = parseFloat(parseFloat((value.cutting_percentage/100)*value.order_qty)+parseFloat(value.order_qty)).toFixed(2);
                    if(value.required_qty < 0){
                        value.required_qty = 0;
                    }
                }else{
                    value.required_qty = 0;
                }
            },
            onClickRollDetails(value, total_yds){
                this.roll_info = {
                    'data': value,
                    'total_yds': total_yds,
                };
                $('#roll-details').modal('show');
            },
            formSubmit(){
                if(this.selectedItems.length > 0)
                {
                    let count = 0;
                    let qty = 0;
                    let msg = '';
                    Object.values(this.selectedItems).forEach((seItem) => {
                        Object.values(seItem.values).forEach((item) => {
                            Object.values(item.shrinkage_width).forEach((s) => {
                                if(s.check){
                                    qty = 1;
                                    if(parseInt(item.cutting_percentage) == 0){
                                        msg = 'Cutting percentage can not be null!';
                                        count++; 
                                        return ;
                                    }
                                }
                            });
                        });
                    });
                    
                    if(qty == 0){
                        msg = 'Requisition item can not be null!';
                        count++; 
                    }
                    
                    if(count === 0)
                    {
                        $('.app-loader').show();
                        this.fields.items = this.selectedItems;
                        axios.post(this.url + "/production/raw-material/requisitions", this.fields)
                        .then((response) => {
                            $('.app-loader').hide();
                            console.log(response);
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
            
            
        },
    };
</script>

<style scoped>
.fixed_making{
    height: calc(50vh);
    overflow: auto;
}
.form-group {
    margin-bottom: 0px;
}
.panel{
    margin-bottom: 5px;
}
.panel-body-content{
    padding: 10px !important;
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
.top_fixed_color td{
    position: sticky;
    top: 51px;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
    z-index: 1;
    border-bottom: 1px solid #ccc;
    background: #ccc;
}
</style>
