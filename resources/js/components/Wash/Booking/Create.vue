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
            <div class="section-content">
                <div class="panel">
                    <div class="panel-headline top-nav-btn top-nav-adjust">
                        <!-- <router-link :to="{ name: 'bookingList' }">
                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Booking List" class="btn btn-sm btn-primary text-white" ><i class="las la-list"></i> List</a>
                        </router-link> -->
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-2">
                                <div class="form-group has-float-label has-required mb-0">
                                    <v-select v-model="fields.unit_id" :options="attributes.unit" label="hr_unit_short_name" :reduce="hr_unit_short_name=>hr_unit_short_name.hr_unit_id" placeholder="Choose Unit..." id="unit">
                                        <template slot="option.hr_unit_id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.hr_unit_short_name }}</p>
                                          </div>
                                        </template>
                                    </v-select>
                                    <label for="unit">Unit </label>
                                </div>
                            </div>

                            <div class='col-sm-2 p-0'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <v-select v-model="fields.buyer_id" :options="attributes.buyer" label="b_name" :reduce="b_name=>b_name.b_id" placeholder="Choose Buyer..." id="buyer">
                                        <template slot="option.b_id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.b_name }}</p>
                                          </div>
                                        </template>
                                    </v-select>
                                    <label for="buyer">Buyer </label>
                                </div>
                            </div>
                            <!-- add supplier before saving -->
                            <!-- 
                            <div class='col-sm-2 pr-0'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <v-select v-model="fields.booking_supplier_id" :options="attributes.booking_supplier" label="sup_name" :reduce="sup_name=>sup_name.sup_id" placeholder="Choose Supplier..." id="supplier" >
                                        <template slot="option.sup_id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.sup_name }}</p>
                                          </div>
                                        </template>
                                    </v-select>
                                    <label for="supplier">Supplier</label>
                                </div>
                            </div> -->
                            <div class="col-sm-1">
                                <button type="button" class="btn btn-primary btn-sm" @click="bookingFilter()">
                                    <i class="fa fa-search"></i> 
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
                        <div class="form-group has-float-label" v-if="libraryType">
                            <label>Form Type</label>
                            <div style="border:1px solid #d1d1d1;padding: 5px;">
                                <input type="radio" name="library_type" v-model="fields.library_type" value="1"/> Library Wise
                                <input type="radio" name="library_type" v-model="fields.library_type" value="2"/> Manual
                                <input type="radio" name="library_type" v-model="fields.library_type" value="3"/> IE Library
                            </div>
                        </div>
                        <div style="display: flex; justify-content: center;">
                            <div class="info-box1 has-float-text">
                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Garments Qty"  class="number fwb">{{ check_garment_qty }}</a>
                                <p><b>Garments Qty</b></p>
                            </div>
                        </div>
                        <div class="inner_buttons">
                            <button class=" btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit" tabindex="0" @click="selectedOk">
                                <i class="las la-check"></i> Done
                            </button>
                            <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal" @click="allCheckedReset"><i class="las la-times"></i> Cancel </a>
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
    props: ["attrs"],
    data() {
        return {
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
                supplier_id: '',
                booking_supplier_id: '',
                shipment_date: '',
                remarks: '',
                description: '',
                booking_category: 'Assort',
                po_status: 'yes',
                zipper_uom:'',
                auto_pi:'',
                all_checked:[],
                library_type:1,
            },
            inputs: {
                total_booking_qty: 0,
                total_booking_value: 0,
            },
            articles:[],
            check_garment_qty:0,
            getdata:[],
            getThreadBrand: ['Astra', 'Dual Duty', 'Epic', 'PPC'],
            //1 for bulk, 2 for sample, 3 for combine, 4 for chemical, 5 for SMS, 6 for Sample Courier, 7 for 2nd quality, 8 for Liability, 9 for Excess Quantity, 10 for replenishment, 99 for Dummy
            orderTypes: ['', 'Bulk', 'Sample', 'Combine', 'Chemical', 'SMS', 'Sample Courier', '2nd Quality', 'Liability', 'Excess Quantity', 'Replenishment', 'Dummy'],
            getBookingCategory: ['Greige', 'Assort'],
            getBookingPo: ['yes', 'no'],
            singleBom:{},
            summary:{},
            chooseItem: {},
            searchValue:"",
            searchOrder:"",
            searchDeliveryDate:"",
            searchStyle:"",
            searchSeason:"",
            searchItem:"",
            searchArticle:"",
            searchSalesContract:"",
            searchOrderType:"",
            selectedItems:[],
            errors: {},
            shades:[],
            texes:[],
            thread_brands:[],
            tapes:[],
            editIndex:'',
            checkAll:'',
            article_measurements:[],
            bookingGreigeFlag: false,
            bookingPoFlag: true,
            bookingCatFlag: false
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
                            this.searchArticle.toLowerCase().trim()))
                            &&
                            (item.season_name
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
                    // this.fields.carton_types = this.attributes.carton_types;
                    // this.fields.library_type = 1;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },

        bookingFilter(){
            let flag = 0;
            let message = 'Something wrong, please try again!';
            // if(this.fields.unit_id === ''){
            //     flag = 1;
            //     message = 'Unit fields is required';
            // }else if(this.fields.buyer_id === ''){
            //     flag = 1;
            //     message = 'Buyer fields is required';
            // }
            // if(flag === 0){
                $("#right_modal_common").modal('show');
                this.filterBookSearch();
            // }else{
            //     $.notify(message, 'error');
            // }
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
            if(this.selectedItems.length > 0){
                $('.app-loader').show();
                let baseUrl = this.url+'/merch/selected-order-item-booking';
                if(this.fields.booking_category === 'Greige'){
                    baseUrl = this.url+'/merch/selected-order-group-item-booking';
                }
                axios.post(baseUrl, {
                    booking_supplier_id:this.fields.booking_supplier_id,
                    buyer_id:this.fields.buyer_id,
                    po_status:this.fields.po_status,
                    booking_category:this.fields.booking_category,
                    items:this.selectedItems,
                    library_type: this.fields.library_type
                })
                .then(response => {
                    $('.app-loader').hide();
                    if(this.fields.booking_category == 'Greige'){
                        this.bookingGreigeFlag = true;
                    }else{
                        this.bookingGreigeFlag = false;
                    }

                    // console.log(response.data)
                    if(response.data.type === 'success'){
                        this.dataLoading = false;
                        this.getdata = response.data.value;
                        this.singleBom = {};
                        this.editIndex = '';
                        this.fields.description = '';
                        this.articles = response.data.articles;
                        if(this.fields.booking_category == 'Greige'){
                            this.summary = response.data.summary;
                        }else{
                            this.summary = response.data.summary.item;
                            this.fields.supplier_type = response.data.summary.item[0].supplier_type;
                            this.fields.shipment_date = this.attributes.date;

                            if (response.data.summary.item[0].item_name === 'Thread' || response.data.summary.item[0].item_name === 'D-CORE') {
                                this.editIndex = "";
                                this.fields.description = response.data.summary.item_description;
                                this.shades = response.data.shades;
                                this.texes = [2,3].includes(parseInt(this.fields.library_type)) ? response.data.texes : [];
                                this.thread_brands = response.data.thread_brands;
                                if(parseInt(this.fields.library_type) == 1)
                                {
                                    Object.values(response.data.summary.item).forEach((items,key) => {
                                        Object.values(items.orderDetails).forEach((itemsDe,key1) => {
                                            Object.values(itemsDe.orderPo).forEach((order,index) => {
                                                response.data.summary.item[key].orderDetails[key1].orderPo[index].shades = Object.values(order.shades);
                                            });
                                        });
                                    });
                                }
                                this.singleBom = response.data.summary.item;
                            } else if (response.data.summary.item[0].item_name === 'Zipper' || response.data.summary.item[0].item_name === 'Hidden Zipper' || response.data.summary.item[0].item_name === 'Drawcord') {
                                this.editIndex = "";
                                this.fields.description = response.data.summary.item_description;

                                this.tapes = response.data.tapes;
                                this.article_measurements = response.data.article_measurements;
                                this.singleBom = response.data.summary.item;
                                this.zipperOnLoadComponentCalcultation();
                            }else{
                                this.dataLoading = true;
                            }
                        }
                        $('.close').click();
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {
                    $('.app-loader').hide();
                    $.notify("Something wrong, please try again!", 'error');
                    console.log(error);
                    console.log('error');
                })
            }else{
                $.notify('No item choose!', 'error');
            }
        },
        itemOnChange(item, event){
            let qty = 0;
            if(item.garments_qty !== '' && item.garments_qty !== null){
                qty = item.garments_qty;
            }
            let req_qty = item.precost_req_qty;
            if(event.target.checked){
                this.check_garment_qty += parseInt(qty);
                this.check_req_qty += parseFloat(req_qty);
            }else{
                this.check_garment_qty -= parseInt(qty);
                this.check_req_qty -= parseFloat(req_qty);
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
    }    
}
</script>
<style scoped>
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