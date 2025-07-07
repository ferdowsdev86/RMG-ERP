<template>
    <div>        
        <div class="section-content">
            <div class="card card-info">
                <div class="card-header py-2 d-flex align-items-center justify-content-between">
                    <h3 class="card-title mb-0"><i class="fa fa-edit"></i> Booking Create</h3>
                    <div class="card-tool">
                        <a href="/wash/booking" class="btn btn-primary btn-sm">
                            <i class="fa fa-list"></i> List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.unit_id" :options="attributes.unit" label="hr_unit_short_name" :reduce="hr_unit_short_name=>hr_unit_short_name.hr_unit_id" placeholder="Choose Unit..." id="unit">
                                </v-select>
                                <label for="unit">Unit </label>
                            </div>
                        </div>
                        <div class='col-sm-2 pr-0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.buyer_id" :options="attributes.buyer" label="b_name" :reduce="b_name=>b_name.b_id" placeholder="Choose Buyer..." id="buyer" @input="getBrand">
                                </v-select>
                                <label for="buyer">Buyer </label>
                            </div>
                        </div>
                        <div class='col-sm-2 pr-0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.brand_id" :options="brands" label="br_name" :reduce="brand=>brand.br_id" placeholder="Choose Brand...">
                                </v-select>
                                <label for="buyer">Brand</label>
                            </div>
                        </div>
                        <div class="col-sm-1">
                            <button type="button" class="btn btn-primary btn-sm" @click="bookingFilter()">
                                <i class="fa fa-search"></i> 
                            </button>
                        </div>
                    </div>
                    <div v-if="pageLoader" class="panel">
                        <div class="panel-body">
                            <div class="pageload report-section-fixed">
                                <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                            </div>
                        </div>
                    </div>
                    <div v-else>
                        <div class="row mt-3" v-if="fields.getStoneTypes && parseFloat(fields.getStoneTypes.length) > 0">
                            <div class="col-lg-12">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="text-center bg-aliceblue">
                                            <th class="py-1" width="100">Sl</th>
                                            <th class="py-1">Category</th>
                                            <th class="py-1">Item Name</th>
                                            <th class="py-1" width="200">UOM</th>
                                            <th class="py-1" width="150">Qty</th>
                                            <!-- <th class="py-1" width="150">Price</th>
                                            <th class="py-1" width="150">Value</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(dt, i) in fields.getStoneTypes" :key="i">
                                            <td width="100" class="text-center">{{ i+1 }}</td>
                                            <td>{{ dt.sub_cat }}</td>
                                            <td>{{ dt.stone_name }}</td>
                                            <td width="200" class="text-center">
                                                <v-select v-model="dt.uom_id" :options="attributes.uom" label="measurement_short_name" :reduce="name=>name.id" placeholder="Choose UoM..." id="uom_id">
                                                </v-select>
                                            </td>
                                            <td width="150">
                                                <input type="number" class="form-control text-center" v-model="dt.qty" @input="getCalc(dt)" placeholder="Qty">
                                            </td>
                                            <!-- <td width="150">
                                                <input type="number" class="form-control text-right" v-model="dt.price" @input="getCalc(dt)" placeholder="Unit Price">
                                            </td>
                                            <td width="150">
                                                <input type="number" class="form-control text-right" v-model="dt.total" disabled>
                                            </td> -->
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row mt-3" v-if="fields.getStoneData && parseFloat(fields.getStoneData.length) > 0">
                            <div class="col-lg-12">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="text-center bg-aliceblue">
                                            <th class="py-1" width="100">Sl</th>
                                            <th class="py-1">Style No</th>
                                            <th class="py-1" width="150">Qty</th>
                                            <th class="py-1" width="150">Order No</th>
                                            <th class="py-1" width="150">Category</th>
                                            <th class="py-1" width="150">Item</th>
                                            <th class="py-1" width="150">Qty</th>
                                            <!-- <th class="py-1" width="150">Unit Price</th>
                                            <th class="py-1" width="150">Value</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(dt, k) in fields.getStoneData" :key="k">
                                            <td width="100" class="text-center">{{ k+1 }}</td>
                                            <td>{{ dt.style }}</td>
                                            <td class="text-center">{{ dt.order_qty }}</td>
                                            <td>{{ dt.order_code }}</td>
                                            <td>{{ dt.sub_cat }}</td>
                                            <td>{{ dt.stone_name }}</td>
                                            <td class="text-center">{{ dt.qty }}</td>
                                            <!-- <td class="text-right">{{ dt.unit_price }}</td>
                                            <td class="text-right">{{ dt.total_price }}</td> -->
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row" v-if="fields.getStoneData && parseFloat(fields.getStoneData.length) > 0">
                            <!-- add supplier before saving --> 
                            <div class="col-lg-8"></div>
                            <div class='col-lg-3 text-right'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <v-select v-model="fields.supplier_id" :options="attributes.booking_supplier" label="sup_name" :reduce="sup_name=>sup_name.sup_id" placeholder="Choose Supplier..." id="supplier" >
                                    </v-select>
                                    <label for="supplier">Supplier</label>
                                </div>
                            </div>
                            <div class="col-lg-1 text-right">
                                <button class="btn btn-sm btn-primary btn-block" @click="save" :disabled="saveBtnDisable">
                                    <i class="fa fa-spin fa-spinner" v-if="saveBtnLoader"></i>
                                    <i class="fa fa-save" v-else></i> Save
                                </button>
                            </div>
                        </div>    
                    </div>
                </div>
            </div>
        </div>

        <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-4 d-flex">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" @click="allCheckedReset">
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Choose Booking Item </h5>
                            </div>
                            <div class="col-md-4 d-flex justify-content-end">
                                <div class="icon-input">
                                    <input class="form-control float-right" style="width: 250px" type="text" v-model="searchValue" placeholder="Search..." @input="allItemChecked"/>
                                    <i class="fa fa-search"></i>
                                </div>
                                <div>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="allCheckedReset">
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
                                            <table class="table table-borderless "  style= "width:100%;">
                                                <tr>
                                                    <td>
                                                        <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                            <input id="orderSearch" type="text" class="text form-control " placeholder="Order" v-model="searchOrder" @input="allItemChecked" autocomplete="off">
                                                            <label for="orderSearch" >Order: </label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                            <input id="searchDeliveryDate" type="text" class="text form-control " placeholder="Delivery Date" v-model="searchDeliveryDate" @input="allItemChecked" >
                                                            <label for="searchDeliveryDate" >Delivery Date: </label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                            <input id="searchStyle" type="text" class="text form-control " placeholder="Style" v-model="searchStyle" @input="allItemChecked" autocomplete="off">
                                                            <label for="searchStyle" >Style: </label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                            <input id="seasonSearch" type="text" class="text form-control" placeholder="Season" v-model="searchSeason" @input="allItemChecked" autocomplete="off">
                                                            <label for="seasonSearch" >Season: </label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                            <input id="searchItem" type="text" class="text form-control" placeholder="Item" v-model="searchItem" @input="allItemChecked" autocomplete="off">
                                                            <label for="searchItem" >Item: </label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                            <input id="searchOrderType" type="text" class="text form-control" placeholder="Order Type" v-model="searchOrderType" @input="allItemChecked" autocomplete="off">
                                                            <label for="searchOrderType" >Order Type: </label>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </table>

                                            <div class="table-responsive"  style="max-height: calc(100vh - 190px)">
                                                <table class="table table-bordered table-fixed table-head table-quick" id="itemList" style= "width:100%">
                                                    <thead>
                                                        <tr class="text-center sticky-top active">
                                                            <th style= " width:2% !important">
                                                                <div class="custom-control custom-checkbox custom-control-inline move-checkbox" >
                                                                    <input type="checkbox" class="custom-control-input" :id="'itemAll'" v-model="fields.all_checked" @input="allChecked()">
                                                                    <label class="custom-control-label control-labelbox" :for="'itemAll'" ></label>
                                                                </div>
                                                            </th>
                                                            <th class="vertical-align" style= " width:6% !important">Order No </th>
                                                            <th class="vertical-align" style= " width:6% !important">Order Delivery</th>
                                                            <th class="vertical-align" style= " width:6% !important">Style</th>
                                                            <th class="vertical-align" style= " width:6% !important">Season </th>
                                                            <th class="vertical-align" style= " width:6% !important">Item </th>
                                                            <th class="vertical-align" style= " width:6% !important">Garment Qty</th>
                                                            <th class="vertical-align" style= " width:6% !important">Order Type</th>
                                                            <th class="vertical-align" style= " width:6% !important">Unit Price</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="xyz-body">
                                                        <tr v-for="(item, f) in orderList" :key="f" class="">
                                                            <td class="text-center">
                                                                <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                                    <input type="checkbox" class="custom-control-input" :id="'item-'+item.id" v-model="selectedItems" :value="item" @input="allItemChecked" @change="itemOnChange(item, $event)">
                                                                    <label class="custom-control-label control-labelbox" :for="'item-'+item.id"></label>
                                                                </div>
                                                            </td>
                                                            <td class="text-center">{{ item.order_code }}</td>
                                                            <td class="text-center">{{ item.dlv_date }}</td>
                                                            <td class="text-center">{{ item.style }}</td>
                                                            <td class="text-center">{{ item.season }}</td>
                                                            <td class="text-center">{{ item.opr_name }}</td>
                                                            <td class="text-center">{{ item.order_qty ?? 0 }}</td>
                                                            <td class="text-center">{{ orderTypes[item.order_type] }}</td>
                                                            <td class="text-right">{{ item.unit_price ?? 0 }}</td>
                                                        </tr>
                                                        <tr v-if="orderList.length === 0" >
                                                            <td colspan="9"> <h4 class="text-center"> No item found! </h4></td>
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
                        <div class="row w-50">
                            <div class="col-lg-4"></div>
                            <div class="col-lg-4">
                                <p><b>Garments Qty: <label class="text-primary">{{ check_garment_qty }}</label> </b></p>
                            </div>
                            <div class="col-lg-4 text-right">
                                <button class=" btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit" tabindex="0" @click="selectedOk"><i class="las la-check"></i> Done</button>
                                <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal" @click="allCheckedReset"><i class="las la-times"></i> Cancel </a>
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
    name: "BookingCreate",
    props: [],
    data() {
        return {
            saveBtnLoader: false,
            saveBtnDisable: false,
            url: window.location.origin,
            attributes:[],
            pageLoader: false,
            dataLoading: false,
            itemLoading: false,
            libraryType: false,
            btnReloader:false,
            fields: {
                unit_id: '',
                buyer_id: '',
                brand_id: '',
                supplier_id: '',
                all_checked:[],
                getStoneTypes: [],
                getStoneData: [],
            },
            check_garment_qty:0,
            //1 for bulk, 2 for sample, 3 for combine, 4 for chemical, 5 for SMS, 6 for Sample Courier, 7 for 2nd quality, 8 for Liability, 9 for Excess Quantity, 10 for replenishment, 99 for Dummy
            orderTypes: ['', 'Bulk', 'Sample', 'Combine', 'Chemical', 'SMS', 'Sample Courier', '2nd Quality', 'Liability', 'Excess Quantity', 'Replenishment', 'Dummy'],
            chooseItem: {},
            searchValue:"",
            searchOrder:"",
            searchDeliveryDate:"",
            searchStyle:"",
            searchSeason:"",
            searchItem:"",
            searchOrderType:"",
            selectedItems:[],
            brands: [],
            errors: {},
            checkAll:''
        }
    },
    computed:{
        orderList(){
            let resultArray = $.map(
                this.chooseItem,
                function (value, index) {
                    return [value];
                }
            );

            if (this.searchValue != "" && this.searchValue) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.item_name
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                        ) ||
                        item.order_code
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                        ) ||
                        item.season_name
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                        ) ||
                        item.stl_no
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                        ) ||
                        item.order_delivery_date
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                        ) ||
                        JSON.stringify(item.unit_consumption)
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                        ) ||
                        JSON.stringify(item.precost_unit_price)
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                        ) ||
                        JSON.stringify(item.order_type_data)
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                        )
                        ||
                        JSON.stringify(item.lc_contract_no)
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                        )
                    );
                });
            }

            if (
                (this.searchOrder && this.searchOrder.length != 0) || 
                (this.searchStyle && this.searchStyle.length != 0) || 
                (this.searchSeason && this.searchSeason.length != 0) || 
                (this.searchItem && this.searchItem.length != 0) || 
                (this.searchOrderType && this.searchOrderType.length != 0) || 
                (this.searchDeliveryDate && this.searchDeliveryDate.length != 0) 
            ){
                resultArray = resultArray.filter((item) => {
                    return ( (item.order_code
                        ?.toLowerCase()
                        .includes(
                            this.searchOrder.toLowerCase().trim())) &&
                            (item.item_name
                        ?.toLowerCase()
                        .includes(
                            this.searchSeason.toLowerCase().trim()))
                            &&
                            (item.stl_no
                        ?.toLowerCase()
                        .includes(
                            this.searchStyle.toLowerCase().trim()))
                            &&
                            (item.order_delivery_date
                        ?.toLowerCase()
                        .includes(
                            this.searchDeliveryDate.toLowerCase().trim()))
                            &&
                            (item.lc_contract_no
                        ?.toLowerCase()
                        .includes(this.searchOrderType.toLowerCase().trim()))
                    );
                });
            }

            return resultArray;
        }
    },
    created() {
        this.loadAttributes();
    },
    methods:{
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/merch/order-booking-create-attributes`)
            .then((response) => {
                console.log(response.data);
                if(response.data.type == 'success'){
                    this.pageLoader = false;
                    this.attributes = response.data.values;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },

        getBrand(){
            this.brands = this.attributes.brands.filter(item => this.fields.buyer_id.includes(item.b_id));
            console.log(this.brands);
        },

        bookingFilter(){
            let flag = 0;
            let message = 'Something wrong, please try again!';
            if(this.fields.unit_id === ''){
                flag = 1;
                message = 'Unit fields is required';
            }else if(this.fields.buyer_id === ''){
                flag = 1;
                message = 'Buyer fields is required';
            }
            if(flag === 0){
                $("#right_modal_common").modal('show');
                this.filterBookSearch();
            }else{
                $.notify(message, 'error');
            }
        },
        
        filterBookSearch(){
            // this.selectedItems = [];
            this.itemLoading = true;
            console.log(this.url);
            axios.get(this.url+'/wash/get-order-booking-items', {
                params: this.fields,
            })
            .then(rsp => {
                console.log(rsp.data)
                // if(rsp.data.type === 'success'){
                    if(rsp.data === '' || rsp.data === null){
                        // $.notify('No booking Item found!', 'error');
                        this.chooseItem = '';
                    }else{
                        this.chooseItem = rsp.data;
                    }
                // }else{
                //     $.notify(rsp.data.message, rsp.data.type);
                // }

                setTimeout(() => this.itemLoading = false, 500);
            })
            .catch(error => {
                console.log(error)
                this.errors = true;
            });
        },
        allCheckedReset(){
            this.check_garment_qty = 0;
            // console.log(this.chooseItem);
            Object.values(this.chooseItem).forEach(function callback(value, index) {
                let x = 'item-'+value.id;
                value.selectedItems = false;
                if(value.id != null){
                    document.getElementById(x).checked = false;
                }
            });

            this.selectedItems=[];
            document.getElementById('itemAll').checked = false;
        },
        allItemChecked(){
            let self = this;
            let checkAll = false;
            let items = 0;
            Object.values(this.orderList).forEach(function callback(value, index) {
                let x = 'item-'+value.id;
                // console.log(x,document.getElementById(x));
                if(document.getElementById(x) != null){
                    // console.log(value.item_name);
                    if(document.getElementById(x).checked == false && document.getElementById(x).disabled == false){
                        // console.log(1);
                        checkAll = true;
                    }
                }
            });

            this.libraryType = items > 0 ? true : false;

            if(checkAll){
                document.getElementById('itemAll').checked = false;
            }else{
                document.getElementById('itemAll').checked = true;
            }

            if(Object.values(this.orderList).length == 0){
                document.getElementById('itemAll').checked = false;
            }
        },
        selectedOk(){
            console.log(this.selectedItems);
            if(this.selectedItems.length > 0){
                $('.app-loader').show();
                let baseUrl = this.url+'/wash/get-selected-style-stone-types';
                axios.post(baseUrl, {
                    items: this.selectedItems
                })
                .then(rsp => {
                    // console.log(rsp);
                    $('.app-loader').hide();
                    $("#right_modal_common").modal('hide');
                    this.dataLoading = false;
                    this.fields.getStoneTypes = rsp.data.stone_types;
                    this.fields.getStoneData = rsp.data.data;
                    console.log(this.fields.getStoneData);
                }).catch(error => {
                    $('.app-loader').hide();
                    // $.notify("Something wrong, please try again!", 'error');
                    console.log(error);
                    console.log('error');
                });
            }
        },
        save(){
            if(this.selectedItems.length > 0){
                let baseUrl = this.url+'/wash/booking';
                this.saveBtnLoader = this.saveBtnDisable = true;
                axios.post(baseUrl, {
                    params: this.fields
                })
                .then(rsp => {
                    console.log(rsp);
                    this.saveBtnLoader = this.saveBtnDisable = false;
                    if(rsp.data.error == false){                        
                        this.fields = {
                            unit_id: '',
                            buyer_id: '',
                            supplier_id: '',
                            all_checked:[],
                            getStoneTypes: [],
                            getStoneData: [],
                        }
                        window.location = '/wash/booking';
                        $.notify(rsp.data.msg, 'success');
                    } else {
                        $.notify(rsp.data.msg, 'error');
                    }                    
                }).catch(error => {
                    this.saveBtnLoader = this.saveBtnDisable = false;
                    $.notify("Something wrong, please try again!", 'error');
                    console.log(error);
                    console.log('error');
                });
            }
        },
        itemOnChange(item, event){
            let qty = 0;
            if(item.order_qty !== '' && item.order_qty !== null){
                qty = item.order_qty;
            }
            
            if(event.target.checked){
                this.check_garment_qty += parseInt(qty);
            }else{
                this.check_garment_qty -= parseInt(qty);
            }
            this.itemCheck();
        },
        itemCheck(){
            let items = 0;
            let checkAll = false;
            Object.values(this.orderList).forEach(function callback(value, index) {
                let x = 'item-'+value.id;
                // console.log(x,document.getElementById(x));

                if(document.getElementById(x) != null){
                    if(document.getElementById(x).checked == false && document.getElementById(x).disabled == false){
                        checkAll = true;
                    }else{
                        if((['Thread','D-CORE']).includes(value.item_name)){
                            items++;
                        }
                    }
                }
            });
            this.libraryType = items > 0 ? true : false;
        },
        allChecked() {
            this.check_garment_qty = 0;
            let items = 0;
            if ( document.getElementById('itemAll').checked==true) {

                for (let i = 0; i < Object.values(this.orderList).length; i++)
                {
                    if(this.orderList[i].order_qty !== '' && this.orderList[i].order_qty !== null){
                        this.check_garment_qty += parseInt(this.orderList[i].order_qty);
                    }

                    if(document.getElementById('item-'+this.orderList[i].id).disabled== false && document.getElementById('item-'+this.orderList[i].id).checked == false)
                    {
                        document.getElementById('item-'+this.orderList[i].id).checked = true;
                        this.selectedItems.push(this.orderList[i]);
                        items++;
                    }
                }
            }
            this.libraryType = items > 0 ? true : false;
            if (document.getElementById('itemAll').checked==false) {
                for (let i = 0; i < Object.values(this.orderList).length; i++)
                {
                    if(document.getElementById('item-'+this.orderList[i].id).disabled== false)
                    {
                        document.getElementById('item-'+this.orderList[i].id).checked = false;
                    }

                    for (let j = 0; j < Object.values(this.selectedItems).length; j++)
                    {
                    if(this.selectedItems[j].id == this.orderList[i].id)
                    {
                        this.selectedItems.splice(j, 1);
                    }

                    }
                }
                this.check_garment_qty = 0;
                // this.selectedItems=[];
            }
        },
        getCalc(dt){
            let total = dt.qty * dt.price;
            dt.total = total ?? 0;

            this.fields.getStoneData.forEach(el => {
                if(el.stone_id == dt.stone_id){
                    const stone_qty = dt.total_order_qty > 0 ? (dt.qty / dt.total_order_qty) * el.order_qty : 0;
                    el.qty = parseFloat(stone_qty).toFixed(0),
                    el.unit_price = dt.price ?? 0,
                    el.total_price = parseFloat(el.qty * el.unit_price).toFixed(2)
                }
            });
        }
    }    
}
</script>
<style scoped>
    .bg-aliceblue{
        background: aliceblue;
    }
    .color-bar1 li {
        display: inline-block;
        vertical-align: middle;
        width: auto;
        height: 20px;
        font-size: 14px;
    }
    .badge-dark, .bg-dark {
        background: linear-gradient(to right,#aaa 0,#aaa 100%);
    }
    .has-float-text p {
        top: 10px;
    }
    .form-control { line-height: 20px;}
    .fixed_making{
        height: calc(45vh);
        overflow: auto;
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
    .modal-content{
        position:relative;
    }
    .modal-header{
        position: fixed;
        top: 0;
        right: 0;
        width: 100%;
        z-index: 999999;
        background: white;
    }
    .modal-body{
        padding-top: 0px;
        margin-top: 60px;
        height: 100%;
        overflow: scroll;
    }
    .modal-footer{
        position: fixed;
        bottom: 0;
        right: 0;
        width: 100%;
        z-index: 999999;
        background: white;
    }

    .sticky-heading{
        position: sticky;
        top:62px;
        z-index: 999;
        background: #f0f0f0;
        box-shadow: 0 0.5px 1px 0px rgba(0,0,0,0.2);

    }
    .has-float-label label, .has-float-label > span
    {
        z-index: 0 !important;
    }
    .disable-color::after{
        background-color: #c8c8c8;
    }
    .control-labelbox{
        min-width: 10px !important;
    }
</style>