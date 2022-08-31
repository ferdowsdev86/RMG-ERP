<template>
    <div>
        <div class="section-content">
            <div class="panel">
                <div class="panel-body">
                    <div class="row">
                        <div class='col-sm-3 pr0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.unit_id" :options="attributes.unit" label="hr_unit_name" :reduce="hr_unit_name=>hr_unit_name.hr_unit_id" placeholder="Choose Unit..." id="unit">
                                    <template slot="option.hr_unit_id" slot-scope="option">
                                        <div style="display: flex; align-items: baseline">
                                        <p>{{ option.hr_unit_name }}</p>
                                        </div>
                                    </template>
                                </v-select>
                                <label for="unit">Unit </label>
                            </div>
                        </div>
                        <div class='col-sm-3 pr0'>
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
                        <div class='col-sm-3 pr0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.supplier_id" :options="attributes.supplier" label="sup_name" :reduce="sup_name=>sup_name.sup_id" placeholder="Choose Supplier..." id="supplier">
                                    <template slot="option.sup_id" slot-scope="option">
                                        <div style="display: flex; align-items: baseline">
                                        <p>{{ option.sup_name }}</p>
                                        </div>
                                    </template>
                                </v-select>
                                <label for="supplier">Supplier </label>
                            </div>
                        </div>
                        <div class='col-sm-2 pr-0' v-if="bookingCatFlag">
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.booking_category" :options="getBookingCategory" placeholder="Choose Booking category..." id="booking-category">
                                    
                                </v-select>
                                <label for="booking-category">Booking Category </label>
                            </div>
                        </div>
                        <div class="col-2">
                            <button type="button" class="btn btn-outline-success btn-md" @click="bookingFilter()"><i class="fa fa-search"></i> Search</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- search load modal -->
        <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
          <div class="modal-dialog modal-lg right-modal-width" role="document" > 
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-7 d-flex">
                            <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                            <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Choose Booking Item </h5>
                        </div>
                        <div class="col-md-5 d-flex justify-content-end">
                            <div class="icon-input">
                                <input class="form-control float-right" style="width: 250px" type="text" v-model="searchValue" placeholder="Search..." />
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

                                    <table class="table table-bordered table-fixed table-head table-quick" id="itemList">
                                        <thead>
                                            <tr class="text-center active">
                                                
                                                <th class="vertical-align">Order No </th>
                                                <th class="vertical-align">Season </th>
                                                <th class="vertical-align">Item </th>
                                                <th class="vertical-align">Item Description </th>
                                                <th class="vertical-align">Supplier</th>
                                                <th class="vertical-align">Article</th>
                                                <!-- <th class="vertical-align">Color</th> -->
                                                <th class="vertical-align">Unit Consumption</th>
                                                <th class="vertical-align">UOM</th>
                                                <!-- <th class="vertical-align">Size</th> -->
                                                <!-- <th class="vertical-align">Currency</th> -->
                                                <th class="vertical-align">Unit Price</th>
                                                <th class="vertical-align">Required Qty</th>
                                                <th> &nbsp; </th>
                                            </tr>
                                        </thead>
                                        
                                        <tbody class="xyz-body">
                                            <tr v-for="(item, f) in orderList" :key="f" class="">
                                                
                                                <td> {{ item.order_code }} </td>
                                                <td> {{ item.season_name }} </td>
                                                <td> {{ item.item_name }}</td>
                                                <td>
                                                    {{ item .item_description }}
                                                    <br>
                                                    {{ item.composition }}, {{ item.construction }}
                                                </td>
                                                <td> {{ item.supplier_name }} </td>
                                                <td> {{ item.article_name }}</td>
                                                <!-- <td> {{ item.color_name }}</td> -->
                                                <td> {{ item.unit_consumption }}</td>
                                                <td> {{ item.uom }}</td>
                                                <!-- <td>
                                                    {{ item.tex_count }} - <br>
                                                    {{ item.size }}
                                                </td> -->
                                                <!-- <td> {{ item.currency }}</td> -->
                                                <td> {{ item.precost_unit_price }}</td>
                                                <td> {{ item.precost_req_qty }}</td>
                                                <td class="">
                                                    <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                      <input type="checkbox" class="custom-control-input" :id="'item-'+item.id" v-model="selectedItems" :value="item">
                                                      <label class="custom-control-label" :for="'item-'+item.id"></label>
                                                   </div>
                                                </td>
                                            </tr>
                                            <tr v-if="orderList.length === 0" >
                                                <td colspan="11"> <h4 class="text-center"> No item found! </h4></td>
                                            </tr>
                                        </tbody>
                                    </table>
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
        
        <div v-if="bookingGreigeFlag">
            <bookingGreige :getdata="getdata" :summary="summary" :fields="fields"></bookingGreige>
        </div>
        <div v-else>
            <!-- PI details -->
            <div class="load-costing">
                <div class="page-content content-show table-section-content">
                    <div v-if="singleBom.item_name === 'Thread'">
                        <div class="panel panel-info border-panel">
                            <div class="panel-heading">PI Details</div>
                            <div class="panel-body">
                                <ThreadComponent :singleBom="singleBom" :shades="shades" :threadBrands="getThreadBrand" :ship_mode="attributes.ship_mode" :fields="fields" :currencies="currencies" @submitForm="submitFormData" />
                            </div>
                        </div>
                    </div>
                    <div v-else-if="singleBom.item_name === 'Zipper'">
                        <div class="panel panel-info border-panel">
                            <div class="panel-heading">PI Details</div>
                            <div class="panel-body">
                                <ZipperComponent :singleBom="singleBom" :tapes="tapes" :fields="fields"  :ship_mode="attributes.ship_mode" :currencies="currencies" @submitForm="submitFormData" />
                            </div>
                        </div>
                    </div>
                    <div v-else-if="summary.mr_material_category_mcat_id === '1'">
                        <bookingDetails :getdata="getdata" :summary="summary" :fields="fields" :suppliers="attributes.supplier"></bookingDetails>
                    </div>
                    <div v-else>
                        <div class="panel panel-info border-panel">
                            <div class="panel-heading">PI Details</div>

                            <div class="panel-body">
                                <div class="panel panel-info border-panel">
                                    <div class="panel-body">
                                        <div class='row'>
                                            <div class='col-xs-12 col-sm-2'>
                                                <div class="form-group has-float-label has-required mb-0">
                                                    <input type="text" class="form-control" id="pi-no" placeholder="Enter PI Number..." v-model="fields.pi_no" required autocomplete="off">
                                                    <label for="pi-no">PI No.</label>
                                                </div>
                                            </div>
                                            <div class='col-xs-12 col-sm-2'>
                                                <div class="form-group has-float-label has-required mb-0">
                                                    <input type="date" class="form-control" id="piDate" placeholder="PI Date" v-model="fields.pi_date" required>
                                                    <label for="piDate">PI Date</label>
                                                </div>
                                            </div>
                                            <div class='col-sm-2 pr0'>
                                                <div class="form-group has-float-label has-required mb-0">
                                                    <v-select v-model="fields.pi_category" :options="pi_categories" placeholder="Choose PI Category..." id="pi-category">
                                                    </v-select>
                                                    <label for="pi-category">PI Category </label>
                                                </div>
                                            </div>
                                            <div class='col-sm-2 pr0'>
                                                <div class="form-group has-float-label has-required mb-0">
                                                    <v-select v-model="fields.currency" :options="currencies" label="currency_name" :reduce="currency=>currency.id" placeholder="Choose Currency..." id="currency">
                                                    </v-select>
                                                    <label for="currency">Currency </label>
                                                </div>
                                            </div>
                                            <div class='col-sm-2 pr0'>
                                                <div class="form-group has-float-label has-required mb-0">
                                                    <v-select v-model="fields.ship_mode" :options="attributes.ship_mode" label="shipping_mode_name" :reduce="shipping_mode_name=>shipping_mode_name.id" placeholder="Choose shipping mode..." id="ship-mode">
                                                        <template slot="option.id" slot-scope="option">
                                                        <div style="display: flex; align-items: baseline">
                                                            <p>{{ option.shipping_mode_name }}</p>
                                                        </div>
                                                        </template>
                                                    </v-select>
                                                    <label for="ship-mode">Ship Mode </label>
                                                </div>
                                            </div>
                                            
                                            <div class='col-xs-12 col-sm-2 pl-0'>
                                                <div class="form-group has-float-label mb-0">
                                                    <input type="file" class="form-control" id="pi-file" placeholder="PI file" @change="fileChange">
                                                    <label for="pi-file">PI Upload</label>
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="item_section fixed_making border-1">
                                    <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                                        <thead>
                                            <tr class="text-center active">
                                                
                                                <th class="vertical-align">Item </th>
                                                <th class="vertical-align">Item Description </th>
                                                <th class="vertical-align">Supplier</th>
                                                <th class="vertical-align">Article</th>
                                                <th class="vertical-align">Unit Consumption</th>
                                                <th class="vertical-align">UOM</th>
                                                <th class="vertical-align">Unit Price</th>
                                                <th class="vertical-align">Garments Qty</th>
                                                <th class="vertical-align">Required Qty</th>
                                                <th class="vertical-align" width="120">Booking Qty</th>
                                                <th class="vertical-align">Total Value</th>
                                            </tr>
                                        </thead>
                                        <tbody v-if="dataLoading">
                                            <tr>
                                                <td colspan="11"><h4 class="text-center">Loading...</h4></td>
                                            </tr>
                                        </tbody>
                                        <tbody v-else class="xyz-body">
                                            <tr v-for="(item, f) in getdata" :key="f" class="">
                                                
                                                <td> {{ item.item_name }}</td>
                                                <td>
                                                    {{ item .item_description }}
                                                    <br>
                                                    {{ item.composition }}, {{ item.construction }}
                                                </td>
                                                <td> {{ item.supplier_name }} </td>
                                                <td> {{ item.article_name }}</td>
                                                <td> {{ item.unit_consumption }}</td>
                                                <td> {{ item.uom }}</td>
                                                <td> {{ item.precost_unit_price }}</td>
                                                <td> {{ item.garments_qty }}</td>
                                                <td> {{ item.precost_req_qty }}</td>
                                                <td> 
                                                    <input type="number" step="any" :value="item.booking_qty" class="form-control cursor-pointer" @click="selectedBom(item,f)" readonly>
                                                </td>
                                                <td> {{ item.total_value }}</td>
                                                
                                            </tr>
                                            <tr v-if="getdata.length === 0" >
                                                <td colspan="13"> <h4 class="text-center"> No item found! </h4></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>  
                                <div class="panel panel-info border-panel pt-2 mt-2">
                                    <div class="panel-body">
                                        <div class='row'>
                                            <div class='col-xs-12 col-sm-8 pr0'>
                                                <div class="form-group has-float-label mb-0">
                                                    <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                                    <label for="remarks">Remarks</label>
                                                </div>
                                            </div> 
                                            <div class='col-xs-12 col-sm-4 pr0'>
                                                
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
            </div>
        </div>
    </div>
</template>
<script>
import moment from 'moment'
import bookingGreige from './BookingGreige.vue';
import ThreadComponent from './ThreadComponent.vue';
import bookingDetails from './BookingDetails.vue';
import ZipperComponent from './ZipperComponent.vue';
    
export default {
    name: "ManualPICreate",
    components: {
        bookingGreige,ThreadComponent, bookingDetails,ZipperComponent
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
                pi_no: '',
                ship_mode: '2',
                pi_date: '',
                pi_category: 'Foreign',
                remarks: '',
                description: '',
                booking_category: 'Assort',
                currency:'1'
            },
            inputs: {
                total_booking_qty: 0,
                total_booking_value: 0,
            },
            getdata:[],
            getThreadBrand: ['Astra', 'Dual Duty', 'Epic', 'PPC'],
            getBookingCategory: ['Greige', 'Assort'],
            pi_categories: ['Foreign', 'Local'],
            singleBom:{},
            summary:{},
            chooseItem: {},
            searchValue:"",
            selectedItems:[],
            errors: {},
            shades:[], 
            tapes:[], 
            editIndex:'',
            bookingGreigeFlag: false,
            bookingCatFlag: false,
            attachments:'',
            currencies:[]
        }
    },

    computed:{
        orderList()
        {
            // let resultArray = this.chooseItem;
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
                        )
                    );
                });
            }
            return resultArray;
        },
    },
    created() {
        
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
            }
            if(flag === 0){
                $("#right_modal_common").modal('show');
                this.filterBookSearch();
            }else{
                $.notify(message, 'error');
            }
        },
        filterBookSearch(){
            this.selectedItems = [];
            this.itemLoading = true;
            axios.get('/merch/manual-pi-get-item', {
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
                let baseUrl = '/merch/selected-manual-pi-item-booking';
                if(this.fields.booking_category === 'Greige'){
                    baseUrl = '/merch/selected-manual-pi-group-item-booking';
                }
                axios.post(baseUrl, this.selectedItems)
                .then(response => {
                    $('.app-loader').hide();
                    if(this.fields.booking_category == 'Greige'){
                        this.bookingGreigeFlag = true;
                    }else{
                        this.bookingGreigeFlag = false;
                    }
                    console.log(response.data)
                    if(response.data.type === 'success'){
                        this.getdata = response.data.value;
                        if(this.fields.booking_category == 'Greige'){
                            this.summary = response.data.summary;
                        }else{
                            this.summary = response.data.summary.item;
                            if(response.data.summary.item.item_name === 'Thread')
                            {
                                this.editIndex = response.data.summary.item_key;
                                this.fields.description = response.data.summary.item_description;
                                this.shades = response.data.shades;
                                this.singleBom = response.data.summary.item;
                            }
                            if(response.data.summary.item.item_name === 'Zipper')
                            {
                                this.editIndex = response.data.summary.item_key;
                                this.fields.description = response.data.summary.item_description;
                                this.tapes = response.data.tapes;
                                this.singleBom = response.data.summary.item;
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
                    console.log(error)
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
            axios.post('/merch/manual-pi-booking', this.fields)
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
            this.fields.shipment_date = data.shipment_date;
            this.fields.pi_no = data.pi_no;
            this.fields.ship_mode = data.ship_mode;
            this.fields.pi_date = data.pi_date;
            this.fields.pi_category = data.pi_category;
            this.fields.remarks = data.remarks;
            this.fields.description = data.description;
            axios.post('/merch/manual-pi-booking', this.fields)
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
            if(supItem !== undefined && supItem.includes('1')){
                this.bookingCatFlag = true;
            }else{
                this.bookingCatFlag = false;
            }
        },
        fileChange(e){
                this.attachments = e.target.files[0];
                // let selectFiles = e.target.files;
                // if(!selectFiles.length){
                //     return false;
                // }
                // for (let i = 0; i < selectFiles.length; i++) {
                //     this.attachments.push(selectFiles[i]);
                // }

            }
    },
    mounted(){
        this.fields.pi_date = this.attributes.date;
        this.currencies = this.attributes.currencies;
    }
}
</script>
<style scoped>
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
</style>
