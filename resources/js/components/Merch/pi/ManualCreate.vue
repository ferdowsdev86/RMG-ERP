<template>
    <div>
        <div class="section-content">
            <div class="panel">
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
                        <div class='col-sm-2 pr-0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.supplier_id" multiple :options="attributes.supplier" label="sup_name" :reduce="sup_name=>sup_name.sup_id" placeholder="Choose Supplier..." id="supplier" @input="changeSupplier()">
                                    <template slot="option.sup_id" slot-scope="option">
                                      <div style="display: flex; align-items: baseline">
                                        <p>{{ option.sup_name }}</p>
                                      </div>
                                    </template>
                                </v-select>
                                <label for="supplier">Costing Supplier </label>
                            </div>
                        </div>
                        <div class='col-sm-2 pr-0' v-if="fields.supplier_id">
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.booking_supplier_id" :options="attributes.booking_supplier" label="sup_name" :reduce="sup_name=>sup_name.sup_id" placeholder="Choose Supplier..." id="supplier" >
                                    <template slot="option.sup_id" slot-scope="option">
                                      <div style="display: flex; align-items: baseline">
                                        <p>{{ option.sup_name }}</p>
                                      </div>
                                    </template>
                                </v-select>
                                <label for="supplier">Booking Supplier </label>
                            </div>
                        </div>

                        <div class="col-sm-1">
                            <button type="button" class="btn btn-outline-success btn-md" @click="bookingFilter()"><i class="fa fa-search"></i> </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- search load modal -->
        <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
          <div class="modal-dialog modal-lg right-modal-width" role="document" >
            <div class="modal-content">
                <div class="modal-header pb-0">
                    <div class="row w-100">
                        <div class="col-md-4 d-flex">
                            <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                            <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title capitalize" id="modal-title-common">
                                Choose Item <br>
                                <span class="text-danger">* Last Order Ex-factory  {{ attributes.last_showing_date }}</span></h5>
                        </div>
                        <div class="col-4 p-0 text-center">
                            <ul class="color-bar1 m-0 p-0">
                                <li><span class="color-label bg-danger"></span><span class="lib-label"> Costing Not Completed </span></li>
                                <li><span class="color-label bg-warning"></span><span class="lib-label"> Sales Contract Missing </span></li>
                                <li><span class="color-label bg-dark"></span><span class="lib-label"> Depends On Issue </span></li>
                            </ul>

                        </div>
                        <div class="col-md-4 d-flex justify-content-end">
                            <div class="icon-input">
                                <input class="form-control float-right" style="width: 250px" type="text" v-model="searchValue" placeholder="Search..." @input="allItemChecked"/>
                                <i class="fa fa-search"></i>
                            </div>
                            <div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body" style="padding-top: 0;">
                    <div class="col-12 h-min-400">
                      <div class="modal-content-result" id="content-result-common">
                        <div v-if="itemLoading" class="animationLoading">
                            <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                        </div>
                        <div v-else class="item_section">
                            <div class="panel">
                                <div class="panel-body">
                                    <table class="table table-borderless "  style= "width:100%;">
                                    <tr>
                                        <td>
                                        <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                            <input id="orderSearch" type="text" class="text form-control " placeholder="Order" v-model="searchOrder" @input="allItemChecked">
                                            <label for="orderSearch" >Order: </label>
                                        </div>
                                        </td>
                                        <td>
                                        <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                            <input id="styleSearch" type="text" class="text form-control " placeholder="Delivery Date" v-model="searchDeliveryDate" @input="allItemChecked">
                                            <label for="styleSearch" >Delivery Date: </label>
                                        </div>
                                        </td>
                                        <td>
                                        <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                            <input id="brandSearch" type="text" class="text form-control " placeholder="Style" v-model="searchStyle" @input="allItemChecked">
                                            <label for="brandSearch" >Style: </label>
                                        </div>
                                        </td>

                                        <td>
                                        <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                            <input id="seasonSearch" type="text" class="text form-control" placeholder="Season" v-model="searchSeason" @input="allItemChecked">
                                            <label for="seasonSearch" >Season: </label>
                                        </div>
                                        </td>
                                        <td>
                                        <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                            <input id="deliverySearch" type="text" class="text form-control" placeholder="Item" v-model="searchItem" @input="allItemChecked">
                                            <label for="deliverySearch" >Item: </label>
                                        </div>
                                        </td>
                                        <td>
                                        <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                            <input id="searchArticle" type="text" class="text form-control" placeholder="Article" v-model="searchArticle" @input="allItemChecked">
                                            <label for="searchArticle" >Article: </label>
                                        </div>
                                        </td>
                                        <td>
                                        <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                            <input id="searchSalesContract" type="text" class="text form-control" placeholder="Sales Contract" v-model="searchSalesContract" @input="allItemChecked" >
                                            <label for="searchSalesContract" >Sales Contract: </label>
                                        </div>
                                        </td>
                                        <td>
                                        <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                            <input id="searchOrderType" type="text" class="text form-control" placeholder="Order Type" v-model="searchOrderType" @input="allItemChecked" >
                                            <label for="searchOrderType" >Order Type: </label>
                                        </div>
                                        </td>
                                        <td>
                                        <!-- <div class="form-group has-float-label select-search-group" style="margin-bottom:0 !important;">
                                            <button type="button" class="btn btn-primary" id="searchFilter"><i class="fa fa-search"></i></button>
                                        </div> -->
                                        </td>
                                    </tr>
                                    </table>
                                    <div class="table-responsive"  style="max-height: calc(100vh - 190px)">
                                    <table class="table table-bordered table-fixed table-head table-quick" id="itemList" style= "width:100%">
                                        <thead>
                                            <tr class="text-center sticky-top active">
                                                <th style= " width:2% !important" class="text-center" >
                                                    <div class="custom-control custom-checkbox custom-control-inline move-checkbox pr-1">
                                                            <input type="checkbox" class="custom-control-input" :id="'itemAll'" v-model="fields.all_checked" @input="allChecked($event)">
                                                            <label class="custom-control-label" :for="'itemAll'" ></label>
                                                    </div>
                                               </th>
                                                <th class="vertical-align" style= " width:6% !important">Order No </th>
                                                <th class="vertical-align" style= " width:6% !important">Order Delivery</th>
                                                <th class="vertical-align" style= " width:6% !important">Style</th>
                                                <th class="vertical-align" style= " width:6% !important">Mill</th>
                                                <th class="vertical-align" style= " width:6% !important">Season </th>
                                                <th class="vertical-align" style= " width:6% !important">Item </th>
                                                <!-- <th class="vertical-align" style= " width:6% !important">Item Description </th> -->
                                                <th class="vertical-align" style= " width:6% !important">Supplier</th>
                                                <th class="vertical-align" style= " width:6% !important">Article</th>
                                                <!-- <th class="vertical-align">Color</th> -->
                                                <th class="vertical-align" style= " width:6% !important">Depends On</th>
                                                <th class="vertical-align" style= " width:6% !important">Unit Consumption</th>
                                                <th class="vertical-align" style= " width:6% !important">UOM</th>
                                                <th class="vertical-align" style= " width:6% !important">Order Type</th>
                                                <th class="vertical-align" style= " width:6% !important">Sales Contract</th>

                                                <!-- <th class="vertical-align">Currency</th> -->
                                                <th class="vertical-align" style= " width:6% !important">Unit Price</th>
                                                <th class="vertical-align" style= " width:6% !important">Required Qty</th>

                                            </tr>
                                        </thead>

                                        <tbody class="xyz-body">
                                            <tr v-for="(item, f) in orderList" :key="f" class="">
                                                <!-- <td class="text-center" :class="item.lc_contract_no ==''?'bg-warning':''"> -->
                                                <td class="text-center" :class="item.sales_contract_id =='' || item.sales_contract_id ==null?'bg-warning':item.costing_status != '1'?'bg-danger':''">
                                                    <template v-if="item.item_name === 'Thread' || item.item_name === 'Zipper' || item.item_name === 'Hidden Zipper'">
                                                        <div v-if="item.item_name === 'Thread'" class="custom-control custom-checkbox custom-control-inline move-checkbox pr-1">
                                                            <input :disabled="parseInt(item.depends_on) === 0 || item.sales_contract_id=='' || item.sales_contract_id==null || item.costing_status != '1'" type="checkbox" class="custom-control-input" :id="'item-'+item.id" v-model="selectedItems" :value="item" @input="allItemChecked">
                                                            <label class="custom-control-label" :class="parseInt(item.depends_on) === 0 ? 'disable-color' : ''" :for="'item-'+item.id"></label>
                                                        </div>
                                                        <div v-if="item.item_name === 'Zipper' || item.item_name === 'Hidden Zipper'" class="custom-control custom-checkbox custom-control-inline move-checkbox pr-1">
                                                            <input :disabled="parseInt(item.depends_on) !== 3 || item.sales_contract_id=='' || item.sales_contract_id==null || item.costing_status != '1'" type="checkbox" class="custom-control-input" :id="'item-'+item.id" v-model="selectedItems" :value="item" @input="allItemChecked">
                                                            <label class="custom-control-label" :class="parseInt(item.depends_on) === 0 ? 'disable-color' : ''" :for="'item-'+item.id"></label>
                                                        </div>
                                                    </template>
                                                    <template v-else>
                                                        <div class="custom-control custom-checkbox custom-control-inline move-checkbox pr-1">
                                                            <input type="checkbox" :disabled="item.sales_contract_id=='' || item.sales_contract_id==null || item.costing_status != '1'" class="custom-control-input" :id="'item-'+item.id" v-model="selectedItems" :value="item" @input="allItemChecked">
                                                            <label class="custom-control-label" :for="'item-'+item.id"></label>
                                                        </div>
                                                    </template>

                                                </td>
                                                <td> {{ item.order_code }} </td>
                                                <td> {{ item.order_delivery_date }} </td>
                                                <td> {{ item.stl_no }} </td>
                                                <td> {{ item.mill }} </td>
                                                <td> {{ item.season_name }} </td>
                                                <td> {{ item.item_name }}</td>
                                                <!-- <td>
                                                    {{ item .item_description }}
                                                    <br>
                                                    {{ item.composition }}, {{ item.construction }}
                                                </td> -->
                                                <td> {{ item.supplier_name }} </td>
                                                <td> {{ item.article_name }}</td>
                                                <td class="text-center">
                                                    <span v-if="parseInt(item.depends_on) === 0">None</span>
                                                     <span v-if="parseInt(item.depends_on) === 1">Color</span>
                                                     <span v-if="parseInt(item.depends_on) === 2">Size</span>
                                                     <span v-if="parseInt(item.depends_on) === 3">Color & Size</span>
                                                     <span v-if="parseInt(item.depends_on) === 4">Country</span>
                                                     <span v-if="parseInt(item.depends_on) === 5">PO</span>
                                                     <span v-if="parseInt(item.depends_on) === 6">Waist</span>
                                                </td>
                                                <!-- <td> {{ item.color_name }}</td> -->
                                                <td> {{ item.unit_consumption }}</td>
                                                <td> {{ item.uom }}</td>
                                                <!-- <td>
                                                    {{ item.tex_count }} - <br>
                                                    {{ item.size }}
                                                </td> -->
                                                <!-- <td> {{ item.currency }}</td> -->
                                                <td> {{ item.order_type_data}}</td>
                                                <td :class="item.sales_contract_id == '' || item.sales_contract_id == null?'bg-warning':''">
                                                    <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="Sales contract is not locked" data-original-title="Sales contract is not locked" v-if="item.sales_contract_id == '' || item.sales_contract_id == null">{{ item.lc_contract_no}} </a>
                                                    <p v-else>{{ item.lc_contract_no }}</p>
                                                </td>
                                                <td> {{ item.precost_unit_price }}</td>
                                                <td> {{ item.precost_req_qty }}</td>

                                            </tr>
                                            <tr v-if="orderList.length === 0" >
                                                <td colspan="15"> <h4 class="text-center"> No item found! </h4></td>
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


        <!-- Booking details -->
        <div class="load-costing">
            <div class="page-content content-show table-section-content">
                <div v-if="singleBom.item_name === 'Thread'">
                    <div class="panel panel-info border-panel">
                        <div class="panel-heading">PI Details</div>
                        <div class="panel-body">
                            <ThreadComponentManualCreate :singleBom="singleBom" :shades="shades" :thread_brands="thread_brands" :pi_categories="pi_categories" :ship_modes="ship_modes" :fields="fields" @submitForm="submitFormData" />
                        </div>
                    </div>
                </div>
                <div v-else-if="singleBom.item_name === 'Zipper' || singleBom.item_name === 'Hidden Zipper'">
                    <div class="panel panel-info border-panel">
                        <div class="panel-heading">PI Details</div>
                        <div class="panel-body">
                            <ZipperComponentManualCreate :singleBom="singleBom" :tapes="tapes" :fields="fields" :pi_categories="pi_categories" :ship_modes="ship_modes" :uom="attributes.uom" @submitForm="submitFormData" />
                        </div>
                    </div>
                </div>
                <div v-else>
                    <BookingDetailsManualCreate v-if="dataLoading" :getdata="getdata" :articles="articles" :summary="summary" :fields="fields" :pi_categories="pi_categories" :ship_modes="ship_modes" :suppliers="attributes.supplier" :colors="colors"></BookingDetailsManualCreate>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import moment from 'moment'
import ThreadComponentManualCreate from './ThreadComponentManualCreate.vue';
import BookingDetailsManualCreate from './BookingDetailsManualCreate.vue';
import ZipperComponentManualCreate from './ZipperComponentManualCreate.vue';

export default {
    name: "ManualCreate",
    components: {
        ThreadComponentManualCreate, BookingDetailsManualCreate,ZipperComponentManualCreate
    },
    props:['attributes'],
    data() {
        return {
            url: window.location.origin,
            dataLoading: false,
            itemLoading: false,
            fields: {
                unit_id: '',
                buyer_id: '',
                supplier_id: '',
                booking_supplier_id: '',
                shipment_date: '',
                remarks: '',
                description: '',
                po_status: 'yes',
                zipper_uom:'',
                pi_no: '',
                ship_mode: '2',
                pi_date: '',
                pi_category: 'Foreign',
                hs_code:'',
                total_pi_qty: 0,
                total_pi_value: 0,
                pi_per_unit_price: 0,
                booking_category: 'Assort',
            },

            getdata:[],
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
            selectedItems:[],
            searchSalesContract:"",
            searchOrderType:"",
            errors: {},
            shades:[],
            articles:[],
            colors:[],
            thread_brands:[],
            tapes:[],
            editIndex:'',

            bookingGreigeFlag: false,
            bookingPoFlag: true,
            bookingCatFlag: false,
            ship_modes:[],
            pi_categories: ['Foreign', 'Local'],

        }
    },

    computed:{
        orderList()
        {
            // let resultArray = this.chooseItem;//aa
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
                        item.article_name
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
                        item.supplier_name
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
                        JSON.stringify(item.precost_req_qty)
                        ?.toLowerCase()
                        .includes(
                            this.searchValue.toLowerCase().trim()
                        )
                        ||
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

         if ((this.searchOrder && this.searchOrder.lenght != 0) ||
		 (this.searchStyle && this.searchStyle.lenght != 0) ||
		 (this.searchSeason && this.searchSeason.lenght != 0) ||
		 (this.searchItem && this.searchItem.lenght != 0) ||
		 (this.searchArticle && this.searchArticle.lenght != 0) ||
         (this.searchOrderType && this.searchOrderType.lenght != 0) ||
         (this.searchSalesContract && this.searchSalesContract.lenght != 0) ||
		 (this.searchDeliveryDate && this.searchDeliveryDate.lenght != 0) ) {

            resultArray = resultArray.filter((item) => {
                return ( (item.order_code
                            ?.toLowerCase()
                            .includes(
                                this.searchOrder.toLowerCase().trim())) &&
                                (item.item_name
                            ?.toLowerCase()
                            .includes(
                                this.searchItem.toLowerCase().trim()))
                                &&
                                (item.article_name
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
                            .includes(
                                this.searchSalesContract.toLowerCase().trim()))
                                &&
                                (item.order_type_data
                            ?.toLowerCase()
                            .includes(
                                this.searchOrderType.toLowerCase().trim()))

                        );
		 });


        }
            return resultArray;
        },
    },
    created() {
        this.ship_modes = this.attributes.ship_mode;
        this.fields.carton_types = this.attributes.carton_types;
    },
    methods:{
        bookingFilter(){
            let flag = 0;
            let message = 'Something wrong, please try again!';
            if(this.fields.unit_id === ''){
                flag = 1;
                message = 'Unit fields is required';
            }else if(this.fields.buyer_id === ''){
                flag = 1;
                message = 'Buyer fields is required';
            }else if(this.fields.supplier_id === ''){
                flag = 1;
                message = 'Supplier fields is required';

            }else if(this.fields.booking_supplier_id === ''){
                flag = 1;
                message = 'Booking Supplier fields is required';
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
            axios.get(this.url+'/merch/manual-pi-order-get-item', {
                params: this.fields,
            })
            .then(response => {
                // console.log(response.data)
                if(response.data.type === 'success'){
                    if(response.data.getItems === '' || response.data.booking === null){
                        $.notify('No booking Item found!', 'error');
                        this.chooseItem = '';
                    }else{
                        this.chooseItem = response.data.getItems;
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
        selectedOk(){
            if(this.selectedItems.length > 0){
                $('.app-loader').show();
                let baseUrl = this.url+'/merch/selected-order-item-manual-pi';

                axios.post(baseUrl, {
                    booking_supplier_id:this.fields.booking_supplier_id,
                    buyer_id:this.fields.buyer_id,
                    po_status:this.fields.po_status,booking_category:this.fields.booking_category,items:this.selectedItems})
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
                        this.colors = response.data.colors;
                        if(this.fields.booking_category == 'Greige'){
                            this.summary = response.data.summary;

                        }else{
                            this.summary = response.data.summary.item;
                            this.fields.shipment_date = this.attributes.date;
                            if(response.data.summary.item.item_name === 'Thread'){
                                this.editIndex = response.data.summary.item_key;
                                this.fields.description = response.data.summary.item_description;
                                this.shades = response.data.shades;
                                this.thread_brands = response.data.thread_brands;
                                /*Object.values(response.data.summary.item).forEach((items,key) => {
                                    Object.values(items.orderDetails).forEach((itemsDe,key1) => {
                                        Object.values(itemsDe.orderPo).forEach((order,index) => {
                                            response.data.summary.item[key].orderDetails[key1].orderPo[index].shades = Object.values(order.shades);
                                        });

                                    });
                                });*/
                                this.singleBom = response.data.summary.item;
                            }else if(response.data.summary.item.item_name === 'Zipper' || response.data.summary.item.item_name === 'Hidden Zipper'){
                                this.editIndex = response.data.summary.item_key;
                                this.fields.description = response.data.summary.item_description;
                                this.tapes = response.data.tapes;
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
                    $.notify("PO Not Found!", 'error');
                    // console.log('error')
                })
            }else{
                $.notify('No item choose!', 'error');
            }
        },
        checkAllGroup(val){
            if($("#book-"+val).is(':checked')){
                $('.pay-'+id).each(function() {
                    $(this).prop("checked", true);
                });
            }else{
                console.log('no-checked');
            }

        },
        allItemChecked()
            {
                let checkAll = false;
                Object.values(this.orderList).forEach(function callback(value, index) {
                    let x = 'item-'+value.id;
                    // console.log(x,document.getElementById(x));

                    if(document.getElementById(x) != null)
                    {
                    if(document.getElementById(x).checked == false && document.getElementById(x).disabled == false)
                    {
                      checkAll = true;
                    }
                    }

                });

                if(checkAll)
                {
                    document.getElementById('itemAll').checked = false;
                }
                else
                {
                    document.getElementById('itemAll').checked = true;
                }

                if(Object.values(this.orderList).length == 0)
                {
                    document.getElementById('itemAll').checked = false;
                }
             },
        allCheckedReset()
            {
              document.getElementById('itemAll').checked = false;
              // console.log(this.chooseItem);
                Object.values(this.chooseItem).forEach(function callback(value, index) {
                    let x = 'item-'+value.id;
                    value.selectedItems = false;
                    if(value.id != null){
                        document.getElementById(x).checked = false;
                    }

                });
                this.selectedItems=[];
            },
        allChecked(element) {

                if (element.target.checked) {

                    for (let i = 0; i < Object.values(this.orderList).length; i++)
                    {
                        // console.log(i);
                      if(document.getElementById('item-'+this.orderList[i].id).disabled== false && document.getElementById('item-'+this.orderList[i].id).checked == false)
                      {
                         document.getElementById('item-'+this.orderList[i].id).checked = true;
                         // console.log(this.orderList[i]);
                         this.selectedItems.push(this.orderList[i]);
                         // console.log(this.selectedItems);
                      }
                    }
                }
                else
                {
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
                }

            },
        selectedBom(item,index){//Arman
            this.singleBom = item;
            this.editIndex = index;//Arman
            // if(this.singleBom.item_name === 'Zipper')
            // {
            //     Object.values(this.singleBom.orderDetails).forEach((orderDetails,key) => {

            //         Object.values(orderDetails.orderBom).forEach((order,index) => {
            //             let total_booking_qty = 0;
            //             Object.values(order.poSize).forEach((data) => {
            //                 total_booking_qty += data.booking_qty;
            //             });
            //             orderDetails[key].orderBom[index].total_booking_qty = total_booking_qty;
            //         });

            //     });
            // }
            $("#bomModal").modal('show');
        },
        changePrice(category, key){
            let qty = this.getdata.details[category][key].pi_qty??0;
            let price = this.getdata.details[category][key].pi_price??0;
            this.getdata.details[category][key].pi_value = parseFloat(qty*price).toFixed(4);
            this.totoalCalculate()
        },
        totoalCalculate(){
            let totalQty = 0;
            let totalValue = 0;
            $.each(this.getdata.details, function(cat, items) {
                $.each(items, function(index, val) {
                    if(parseFloat(val.pi_price) > 0){
                        totalQty += parseFloat(val.pi_qty);
                        totalValue += parseFloat(val.pi_value);
                    }
                });
            });
            this.inputs.total_pi_qty = parseFloat(totalQty);
            this.inputs.total_pi_value = parseFloat(totalValue).toFixed(4);
        },
        pivalue: function (qty, price) {
            return parseFloat(qty*price).toFixed(4);
        },
        formSubmit(){
            $('.app-loader').show();
            this.fields.data = this.getdata;
            axios.post(this.url+'/merch/manual-pi-common-store', this.fields)
            .then(response => {
                $('.app-loader').hide();
                console.log(response.data)
                $.notify(response.data.message, response.data.type);
                if(response.data.type === 'success'){
                    window.location.href = response.data.url;
                }
            })
            .catch(error => {
                $('.app-loader').hide();
                $.notify("Something wrong, please try again!", 'error');
                console.log(error)
            })
        },
        submitFormData(data)
        {
            $('.app-loader').show();
            this.getdata[this.editIndex] = data;
            this.fields.data = this.getdata;
            this.fields.shipment_date = data.pi_date;
            this.fields.remarks = data.remarks;
            this.fields.description = data.description;
            this.fields.zipper_uom = data.zipper_uom;
            this.fields.pi_no = data.pi_no;
            this.fields.ship_mode = data.ship_mode;
            this.fields.pi_date = data.pi_date;
            this.fields.pi_category = data.pi_category;
            this.fields.hs_code = data.hs_code;
            this.fields.total_pi_qty = data.total_pi_qty;
            this.fields.total_pi_value = data.total_pi_value;
            this.fields.pi_per_unit_price = data.pi_per_unit_price;
            axios.post('/merch/manual-pi-store', this.fields)
            .then(response => {
                $('.app-loader').hide();
                console.log(response.data)
                $.notify(response.data.message, response.data.type);
                if(response.data.type === 'success'){
                    window.location.href = response.data.url;
                }
            })
            .catch(error => {
                $('.app-loader').hide();
                $.notify("Something wrong, please try again!", 'error');
                console.log(error)
            })
        },

        seletedDetailsOk(){
            const index = this.editIndex;
            this.getdata[index] = this.singleBom;
            if(this.singleBom.item_name === 'Thread')
            {
                this.getdata[index].total_value = this.singleBom.total_booking_value;
            }

            this.editIndex = '';
            $('.close').click();
        },
        //End :: Arman
        singleDetailChange(){
            console.log('hi')
        },

        changeSupplier(){
            let supItem = this.attributes.supplier_items[this.fields.supplier_id];
            let supplierId = this.fields.supplier_id[0];
            // this.fields.booking_supplier_id = this.fields.supplier_id[0];
            this.changeBookingSupplier(supplierId)
            if(supItem !== undefined && supItem.includes('1')){
                this.bookingCatFlag = true;
            }else{
                this.bookingCatFlag = false;
            }
        },
        changeBookingSupplier(supId){
            let sup = this.attributes.booking_supplier.filter((item) => {
                return item.sup_id === supId;
            });
            if(sup.length > 0){
                this.fields.booking_supplier_id = supId;
            }else{
                this.fields.booking_supplier_id = '';
            }
            // console.log(sup.length)
        },
        zipperOnLoadComponentCalcultation()
        {
            let total_booking_consumption = 0;
            let total_booking_price = 0;
            let total_unit_price = 0;
            let total_order_price = this.singleBom.orderDetails[0].orderBom.total_price;
            let total_item = 0;
            let total_consumption_item = 0;
            let total_booking_qty = 0;
            let total_booking_max_qty = 0;
            let total_booking_value = 0;
            // let size_measurements = [];
            // let actual_qty = 0;
            Object.values(this.singleBom.orderDetails[0].orderPo).forEach((po) => {

                Object.values(po.poSize).forEach((size) => {
                    if(size.size_length){
                        if(parseFloat(size.unit_consumption) > 0){

                            total_booking_consumption += parseFloat(size.unit_consumption);
                            total_consumption_item++;
                            if(parseFloat(size.booking_price) > 0)
                            {
                                total_booking_price += parseFloat(size.unit_consumption) * parseFloat(size.booking_price);
                                total_unit_price += parseFloat(size.booking_price);
                                total_booking_value += parseFloat(size.booking_value);
                                total_item++;
                            }else{
                                total_booking_price += 0;
                            }
                            // let res = [];
                            // let size_length = parseFloat(size.size_length);
                            // if(size_length){
                            //     // if (!result.includes(size_length)) {
                            //     //     console.log(size_length +' = 1');
                            //         // res[size_length] = { size_length: size_length, qty: size.booking_qty ? parseInt(size.booking_qty) : 0, max_qty: size.booking_max_qty ? parseInt(size.booking_max_qty) : 0 };
                            //         size_measurements.push({ size_length: size_length, qty: size.booking_qty ? parseInt(size.booking_qty) : 0, max_qty: size.booking_max_qty ? parseInt(size.booking_max_qty) : 0 });
                            //     // }else{
                            //     //     console.log(size_length +' = 2');

                            //     //     // console.log(result[size_length]);
                            //     //     // console.log("Before = "+size_length + '  => '+result[size_length].qty);

                            //     //     result[size_length].qty += size.booking_qty ? parseInt(size.booking_qty) : 0;
                            //     //     result[size_length].max_qty +=  size.booking_max_qty ? parseInt(size.booking_max_qty) : 0;
                            //     //     // console.log("After = "+size_length + '  => '+result[size_length].qty);
                            //     // }
                            // }

                            total_booking_qty += size.booking_qty ? parseInt(size.booking_qty) : 0;
                            total_booking_max_qty += size.booking_max_qty ? parseInt(size.booking_max_qty) : 0;
                        }else{
                            total_booking_consumption += 0;
                        }
                    }
                });

            });


            const total_bk_price = total_item > 0 ? total_booking_price/total_item : 0;
            const total_u_price = total_item > 0 ? total_unit_price/total_item : 0;
            const total_bk_consumption = total_consumption_item > 0 ? total_booking_consumption/total_consumption_item : 0;

            this.singleBom.orderDetails[0].orderBom.total_booking_price = parseFloat(total_bk_price).toFixed(4);
            this.singleBom.orderDetails[0].orderBom.booking_unit_price = total_booking_qty > 0 ? parseFloat((total_booking_value > 0 ? parseFloat(total_booking_value) : 0)/parseInt(Math.round(total_booking_qty))).toFixed(4) : 0;
            this.singleBom.orderDetails[0].orderBom.total_price_variation = (parseFloat(total_order_price) - parseFloat(total_bk_price)).toFixed(4);
            this.singleBom.orderDetails[0].orderBom.total_booking_require_qty = parseInt(Math.round(total_booking_max_qty));
            this.singleBom.orderDetails[0].orderBom.total_booking_qty = parseInt(Math.round(total_booking_qty));
            // this.singleBom.orderDetails[0].orderBom.total_booking_actual_qty = parseInt(Math.round(actual_qty));
            this.singleBom.orderDetails[0].orderBom.total_booking_value = parseFloat(total_booking_value).toFixed(2);
        //    this.singleBom.orderDetails[0].size_details = size_measurements;
            // this.singleBom.orderDetails[0].orderBom.total_booking_req_value = (parseFloat(this.singleBom.orderDetails[0].orderBom.total_booking_require_qty) * parseFloat(total_u_price)).toFixed(4);
            this.singleBom.orderDetails[0].orderBom.total_booking_consumption = parseFloat(total_bk_consumption).toFixed(4);

        },
        changeBookingCategory(){
            if(this.fields.booking_category === 'Assort'){
                this.bookingPoFlag = true;
            }else{
                this.bookingPoFlag = false;
            }
        }
    },
    mounted(){
        this.fields.shipment_date = this.attributes.date;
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
</style>
