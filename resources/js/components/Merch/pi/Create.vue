<template>
    <div>
        <div class="section-content">
            <div class="panel">
                <div class="panel-body">
                    <div class="row">
                        <div class="offset-3 col-4">
                            <div class="form-group has-float-label has-required select-search-group">
                                <input type="text" class="form-control" id="booking-no" v-model="booking_no"
                                    placeholder="Search Booking Number" v-on:keyup.enter="bookingSearch"
                                    autocomplete="off" />
                                <label for="booking-no"> Booking No </label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <button type="button" class="btn btn-outline-success btn-md" @click="bookingSearch()"><i
                                    class="fa fa-search"></i> Search</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="load-costing">
            <div class="page-content content-show table-section-content">
                <div class="panel panel-info border-panel">
                    <div v-if="singleBom.length && (singleBom[0].item_name === 'Thread' || singleBom[0].item_name === 'D-CORE') || singleBom.length && (singleBom[0].item_name === 'Zipper' || singleBom[0].item_name === 'Hidden Zipper' || singleBom[0].item_name === 'Drawcord')" class="panel-heading">PI Details</div>
                    <div class="panel-body">
                        <div class="row" v-if="dataLoading">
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

                        <div v-else class="item_section">
                            <div v-if="singleBom.length && (singleBom[0].item_name === 'Thread' || singleBom[0].item_name === 'D-CORE')">
                                <div class="panel panel-info border-panel">
                                    <div class="panel-body">
                                        <ThreadComponent  v-if="parseInt(booking_master.library_type) == 1" :singleBoms="singleBom" :shades="shades"
                                                         :booking_master="booking_master"
                                                         :thread_brands="thread_brands"
                                                         :inputs="inputs" :pi_categories="pi_categories" :units="units"
                                                         :ship_modes="ship_modes" @submitForm="submitFormData"/>
                                        <ThreadComponentManual v-else-if="parseInt(booking_master.library_type) == 2" :singleBoms="singleBom" :shades="shades" :texes="texes"
                                                         :booking_master="booking_master"
                                                         :thread_brands="thread_brands"
                                                         :inputs="inputs" :pi_categories="pi_categories" :units="units"
                                                         :ship_modes="ship_modes" @submitForm="submitFormData"/>
                                        <ThreadComponentIELibrary v-else :singleBoms="singleBom" :shades="shades" :texes="texes"
                                                         :booking_master="booking_master"
                                                         :thread_brands="thread_brands"
                                                         :inputs="inputs" :pi_categories="pi_categories" :units="units"
                                                         :ship_modes="ship_modes" @submitForm="submitFormData"/>
                                    </div>
                                </div>
                            </div>
                            <div v-else-if="singleBom.length && (singleBom[0].item_name === 'Zipper' || singleBom[0].item_name === 'Hidden Zipper' || singleBom[0].item_name === 'Drawcord')">
                                <ZipperComponent :singleBoms="singleBom" :tapes="tapes" :inputs="inputs"
                                                 :pi_categories="pi_categories"
                                                 :uom="uom" :booking_master="booking_master"
                                                 :ship_modes="ship_modes"  :suppliers="suppliers" :units="units"
                                                 @submitForm="submitFormData"/>
                            </div>
                            <div v-else>
                                <BookingDetails :getdata="getdata"
                                    :booking_master="booking_master" :articles="articles" :summary="summary" :inputs="inputs" :ship_modes="ship_modes" :pi_categories="pi_categories" :suppliers="suppliers" :cartontypes="carton_types" :units="units"></BookingDetails>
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
import ThreadComponent from './ThreadComponent.vue';
import ThreadComponentManual from './ThreadComponentManual.vue';
import ThreadComponentIELibrary from './ThreadComponentIELibrary.vue';
import BookingDetails from './BookingDetails.vue';
import ZipperComponent from './ZipperComponent.vue';

export default {
    name: "PI-Create",
    components: {
        ThreadComponent,ThreadComponentManual, BookingDetails,ZipperComponent,ThreadComponentIELibrary
    },
    props:['attributes'],
    data() {
        return {
            url: window.location.origin,
            dataLoading: false,
            itemLoading: false,
            // fields: {
            //     unit_id: '',
            //     buyer_id: '',
            //     supplier_id: '',
            //     booking_supplier_id: '',
            //     shipment_date: '2022-09-04',
            //     remarks: '',
            //     description: '',
            //     po_status: 'yes',
            //     zipper_uom:''
            // },
            // inputs: {
            //     total_booking_qty: 0,
            //     total_booking_value: 0,
            // },
            getdata:[],
            getThreadBrand: ['Astra', 'Dual Duty', 'Epic', 'PPC'],
            getBookingCategory: ['Greige', 'Assort'],
            singleBom:{},
            summary:{},
            chooseItem: {},
            searchValue:"",
            selectedItems:[],
            errors: {},
            shades:[],
            texes:[],
            thread_brands:[],
            tapes:[],
            editIndex:'',
            booking_no:"",
            bookingGreigeFlag: false,
            bookingPoFlag: true,
            bookingCatFlag: false,
            inputs: {
                pi_no: '',
                ship_mode: '2',
                pi_date: '',
                pi_category: 'Foreign',
                hs_code:'',
                remarks: '',
                total_pi_qty: 0,
                total_pi_value: 0,
                pi_per_unit_price: 0,
                last_shipment_date: '',
                notify_unit_id:''
            },
            pi_categories: ['Foreign', 'Local'],
            attachments:"",
            uom:[],
            suppliers:[],
            units:[],
            booking_master:{},
            ship_modes:[],
            carton_types:[],
            articles:[]
        }
    },

    created() {

        this.booking_no = this.attributes.booking_no;
        this.ship_modes = this.attributes.ship_mode;
        this.carton_types = this.attributes.carton_types;
        this.units = this.attributes.unit;
        this.bookingSearch();
    },
    methods:{

        bookingSearch()
        {
            if(this.booking_no.length > 0){
                this.dataLoading = true;
                axios.get(this.url+'/merch/booking-place-info', {
                    params: {
                        booking_no: this.booking_no
                    }
                })
                .then(response => {
                    if(response.data.type === 'success' && response.data.booking_master){
                        this.getdata = response.data.value;
                        this.singleBom = {};
                        // this.editIndex = '';
                        // this.fields.description =  response.data.summary.item_description;
                        // this.fields.zipper_uom =  response.data.booking_master.zipper_uom;
                        // this.fields.remarks = response.data.booking_master.remarks;

                        this.summary = response.data.summary.item;
                        this.booking_master = response.data.booking_master;
                        this.uom = response.data.uom;
                        this.suppliers = response.data.suppliers;
                        this.articles = response.data.articles;
                        if (response.data.summary.item.length) {
                            if (response.data.summary.item[0].item_name === 'Thread' || response.data.summary.item[0].item_name === 'D-CORE') {
                                this.editIndex = response.data.summary.item_key;
                                this.shades = response.data.shades;
                                this.texes = response.data.texes;
                                this.thread_brands = response.data.thread_brands;
                                this.singleBom = response.data.summary.item;
                            } else if (response.data.summary.item[0].item_name === 'Zipper' || response.data.summary.item[0].item_name === 'Hidden Zipper' ||  response.data.summary.item[0].item_name === 'Drawcord') {
                                this.editIndex = response.data.summary.item_key;
                                this.tapes = response.data.tapes;
                                this.singleBom = response.data.summary.item;
                                // this.zipperOnLoadComponentCalcultation();
                            }
                        }
                        if(typeof response.data.booking_master.sup_type !== 'undefined' && response.data.booking_master.sup_type != ''){
                            this.inputs.pi_category = response.data.booking_master.sup_type;
                        }
                        this.dataLoading = false;

                    }else{
                        $.notify('No Data Found','error');
                    }
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true;
                })
            }
            $('.app-loader').hide();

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
            axios.post(this.url+'/merch/order-booking', this.fields)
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
        submitFormData(data) {
            $('.app-loader').show();
            this.getdata[this.editIndex] = data;
            this.fields.data = this.getdata;
            // this.fields.shipment_date = data.shipment_date;
            this.fields.remarks = data.remarks;
            this.fields.description = data.description;
            this.fields.zipper_uom = data.zipper_uom;
            this.fields.booking_master = this.attributes.booking_master;
            axios.post('/merch/order-booking-global-update', this.fields)
                .then(response => {
                    $('.app-loader').hide();
                    console.log(response.data)
                    $.notify(response.data.message, response.data.type);
                    if (response.data.type === 'success') {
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
            this.fields.booking_supplier_id = this.fields.supplier_id;
            if(supItem !== undefined && supItem.includes('1')){
                this.bookingCatFlag = true;
            }else{
                this.bookingCatFlag = false;
            }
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
                // let result = [];
                // po.poSize.reduce(function(res, value) {

                //     console.log(value.size_length+' = '+value.booking_qty);
                //     let size_length = parseFloat(value.size_length);
                //     if(value.size_length){
                //         if (!res[size_length]) {
                //             res[size_length] = { po_id:value.po_id,clr_id:po.clr_id,size_length: size_length, qty: value.booking_qty ? parseInt(value.booking_qty) : 0,act_qty: value.booking_qty ? parseInt(value.booking_qty) : 0, max_qty: value.booking_max_qty ? parseInt(value.booking_max_qty) : 0 };
                //             result.push(res[size_length]);
                //         }else{
                //             res[size_length].qty += value.booking_qty ? parseInt(value.booking_qty) : 0;
                //             res[size_length].act_qty += value.booking_qty ? parseInt(value.booking_qty) : 0;
                //             res[size_length].max_qty +=  value.booking_max_qty ? parseInt(value.booking_max_qty) : 0;
                //         }
                //     }
                //     return res;
                // }, {});

                // size_measurements.push(result);

                // let color_booking_qty = 0;
                // let color_booking_max_qty = 0;
                // Object.values(result).forEach((size_length) => {
                //     actual_qty += parseInt(size_length.act_qty);
                //     if(size_length.qty <= 30)
                //     {
                //         size_length.qty += 3;
                //     }else if(size_length.qty > 30 && size_length.qty <= 100)
                //     {
                //         size_length.qty += 5;
                //     }else{
                //         size_length.qty += 0;
                //     }
                //     // if(size_length.max_qty <= 30)
                //     // {
                //     //     size_length.max_qty += 3;
                //     // }else if(size_length.max_qty > 30 && size_length.max_qty <= 100)
                //     // {
                //     //     size_length.max_qty += 5;
                //     // }else{
                //     //     size_length.max_qty += 0;
                //     // }
                //     color_booking_qty +=  size_length.qty;
                //     color_booking_max_qty +=  size_length.max_qty;
                // });
                // // console.log(result);
                // po.booking_qty = color_booking_qty;
                // po.booking_max_qty = color_booking_max_qty;

                // total_booking_qty += color_booking_qty;
                // total_booking_max_qty += color_booking_max_qty;
            });
            // console.log(size_measurements);

            // var result = [];
            // size_measurements.reduce(function(res, value) {
            //     let size_length = value.size_length;
            // if (!res[size_length]) {
            //     res[size_length] = { size_length: size_length, qty: value.qty ? parseInt(value.qty) : 0, act_qty: value.qty ? parseInt(value.qty) : 0, max_qty: value.max_qty ? parseInt(value.max_qty) : 0 };
            //     result.push(res[size_length])
            // }else{
            //     res[size_length].qty += value.qty ? parseInt(value.qty) : 0;
            //     res[size_length].act_qty += value.qty ? parseInt(value.qty) : 0;
            //     res[size_length].max_qty +=  value.max_qty ? parseInt(value.max_qty) : 0;
            // }
            // return res;
            // }, {});

            // let actual_qty = 0;
            // Object.values(result).forEach((size_length) => {
            //     actual_qty += parseInt(size_length.qty);
            //     if(size_length.qty <= 30)
            //     {
            //         size_length.qty += 3;
            //     }else if(size_length.qty > 30 && size_length.qty <= 100)
            //     {
            //         size_length.qty += 5;
            //     }else{
            //         size_length.qty += 0;
            //     }
            //     // if(size_length.max_qty <= 30)
            //     // {
            //     //     size_length.max_qty += 3;
            //     // }else if(size_length.max_qty > 30 && size_length.max_qty <= 100)
            //     // {
            //     //     size_length.max_qty += 5;
            //     // }else{
            //     //     size_length.max_qty += 0;
            //     // }
            //     total_booking_qty +=  parseInt(size_length.qty);
            //     total_booking_max_qty +=  parseInt(size_length.max_qty);
            // });

            // console.log(size_measurements);

            const total_bk_price = total_item > 0 ? total_booking_price/total_item : 0;
            const total_u_price = total_item > 0 ? total_unit_price/total_item : 0;
            const total_bk_consumption = total_consumption_item > 0 ? total_booking_consumption/total_consumption_item : 0;

            this.singleBom.orderDetails[0].orderBom.total_booking_price = parseFloat(total_bk_price).toFixed(4);
            this.singleBom.orderDetails[0].orderBom.booking_unit_price = total_booking_qty > 0 ? parseFloat((total_booking_value > 0 ? parseFloat(total_booking_value) : 0)/parseInt(Math.round(total_booking_qty))).toFixed(4) : 0;
            this.singleBom.orderDetails[0].orderBom.total_price_variation = (parseFloat(total_order_price) - parseFloat(total_bk_price)).toFixed(4);
            this.singleBom.orderDetails[0].orderBom.total_booking_require_qty = parseInt(Math.round(total_booking_max_qty));
            this.singleBom.orderDetails[0].orderBom.total_booking_qty = parseInt(Math.round(total_booking_qty));
            // this.singleBom.orderDetails[0].orderBom.total_booking_actual_qty = parseInt(Math.round(actual_qty));
            this.singleBom.orderDetails[0].orderBom.total_booking_value = parseFloat(total_booking_value).toFixed(4);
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
        // this.fields.shipment_date = this.attributes.date;
    }
}
</script>
<style scoped>
    .form-control { line-height: 20px;}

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
