<template>
    <div>

        <div v-if="bookingGreigeFlag">
            <bookingGreigeEdit :getdata="getdata" :summary="summary" :fields="fields" :booking_master="attributes.booking_master"></bookingGreigeEdit>
        </div>
        <div v-else>
            <!-- Booking details -->
            <div class="load-costing">
                <div class="page-content content-show table-section-content">
                    <div v-if="singleBom.length && (singleBom[0].item_name === 'Thread' || singleBom[0].item_name === 'D-CORE')">
                        <div class="panel panel-info border-panel">
                            <div class="panel-heading">Order Booking For</div>
                            <div class="panel-body">
                                <ThreadComponentEdit v-if="parseInt(attributes.booking_master.library_type) == 1" :singleBoms="singleBom" :shades="shades"
                                                     :booking_master="attributes.booking_master"
                                                     :thread_brands="thread_brands" :fields="fields"
                                                     @submitForm="submitFormData"/>
                                <ThreadComponentManualEdit v-else-if="parseInt(attributes.booking_master.library_type) == 2" :singleBoms="singleBom" :booking_master="attributes.booking_master"
                                 :shades="shades" :texes="texes" :thread_brands="thread_brands"
                                                 :fields="fields" @submitForm="submitFormData"/>
                                <ThreadComponentIELibraryEdit v-else :singleBoms="singleBom" :booking_master="attributes.booking_master"
                                 :shades="shades" :texes="texes" :thread_brands="thread_brands"
                                                 :fields="fields" @submitForm="submitFormData"/>
                            </div>
                        </div>
                    </div>
                    <div v-else-if="singleBom.length && (singleBom[0].item_name === 'Zipper' || singleBom[0].item_name === 'Hidden Zipper' || singleBom[0].item_name === 'Drawcord')">
                        <div class="panel panel-info border-panel">
                            <div class="panel-heading">Order Booking For</div>
                            <div class="panel-body">
                                <ZipperComponentEdit :singleBoms="singleBom" :tapes="tapes" :fields="fields"
                                                     :uom="attributes.uom" @submitForm="submitFormData"/>
                            </div>
                        </div>
                    </div>
                    <div v-else>
                        <bookingDetailsEdit v-if="dataLoading" :getdata="getdata" :articles="articles" :booking_master="attributes.booking_master" :summary="summary" :fields="fields" :suppliers="attributes.supplier" :cartontypes="attributes.carton_types"></bookingDetailsEdit>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>
<script>
    import moment from 'moment'
    import bookingGreigeEdit from './BookingGreigeEdit.vue';
    import ThreadComponentEdit from './ThreadComponentEdit.vue';
    import ThreadComponentManualEdit from './ThreadComponentManualEdit.vue';
    import bookingDetailsEdit from './BookingDetailsEdit.vue';
    import ZipperComponentEdit from './ZipperComponentEdit.vue';
    import ThreadComponentIELibraryEdit from './ThreadComponentIELibraryEdit.vue';

    export default {
        name: "Booking-Create",
        components: {
            bookingGreigeEdit,ThreadComponentEdit,ThreadComponentManualEdit, bookingDetailsEdit,ZipperComponentEdit,ThreadComponentIELibraryEdit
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
                    shipment_date: '2022-09-04',
                    remarks: '',
                    description: '',
                    booking_category: 'Assort',
                    po_status: 'yes',
                    zipper_uom:''
                },
                inputs: {
                    total_booking_qty: 0,
                    total_booking_value: 0,
                },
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
                bookingGreigeFlag: false,
                bookingPoFlag: true,
                bookingCatFlag: false,
                articles:[],

            }
        },

        created() {
            $('.app-loader').hide();

            this.dataLoading = false;
            this.getdata = this.attributes.value;
            this.singleBom = {};
            this.editIndex = '';
            this.fields.description =  this.attributes.summary.item_description;
            this.fields.zipper_uom =  this.attributes.booking_master.zipper_uom;
            this.fields.remarks = this.attributes.booking_master.remarks;
            this.fields.shipment_date = this.attributes.booking_master.delivery_date;
            this.fields.buyer_id = this.attributes.booking_master.mr_buyer_b_id;
            this.fields.booking_supplier_id = this.attributes.booking_master.booking_supplier_id;
            this.fields.unit_id = this.attributes.booking_master.unit_id;
            this.articles = this.attributes.articles;
            // console.log('Edit = '+this.fields.shipment_date);
            if(this.attributes.booking_master.category === 'Greige'){
                this.bookingGreigeFlag = true;
                this.summary = this.attributes.summary;
            }else{
                this.summary = this.attributes.summary.item;

                if (this.attributes.summary.item[0].item_name === 'Thread' || this.attributes.summary.item[0].item_name === 'D-CORE') {
                    this.editIndex = this.attributes.summary.item_key;
                    this.shades = this.attributes.shades;
                    this.texes = this.attributes.texes;
                    this.thread_brands = this.attributes.thread_brands;
                    this.singleBom = this.attributes.summary.item;
                } else if (this.attributes.summary.item[0].item_name === 'Zipper' || this.attributes.summary.item[0].item_name === 'Hidden Zipper' || this.attributes.summary.item[0].item_name === 'Drawcord') {
                    this.editIndex = this.attributes.summary.item_key;
                    this.tapes = this.attributes.tapes;
                    this.singleBom = this.attributes.summary.item;
                    // this.zipperOnLoadComponentCalcultation();
                } else{
                    this.dataLoading = true;
                }
                this.bookingGreigeFlag = false;

            }


        },
        methods:{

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
            submitFormData(bookingInfo) {
                $('.app-loader').show();
                // this.getdata[this.editIndex] = data;
                // this.fields.data = this.getdata;
                // this.fields.shipment_date = data.shipment_date;
                // this.fields.remarks = data.remarks;
                // this.fields.description = data.description;
                // this.fields.zipper_uom = data.zipper_uom;
                // this.fields.booking_master = this.attributes.booking_master;
                // this.fields.total_garment_qty = bookingInfo.totalGarmentQty
                this.fields.data = bookingInfo.singleBoms;
                this.fields.shipment_date = bookingInfo.shipment_date;
                this.fields.notify_unit_id = bookingInfo.notify_unit_id;
                this.fields.remarks = bookingInfo.remarks;
                this.fields.total_booking_qty = bookingInfo.totalBookingQty
                this.fields.total_booking_require_qty = bookingInfo.totalBookingRequireQty
                this.fields.total_booking_value = parseFloat(bookingInfo.totalBookingValue)
                this.fields.zipper_uom = bookingInfo.zipper_uom
                this.fields.booking_master = this.attributes.booking_master;
                axios.post('/merch/order-booking-global-update', this.fields)
                    .then(response => {
                        $('.app-loader').hide();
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
            zipperOnLoadComponentCalcultation() {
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
                        if (size.size_length) {
                            if (parseFloat(size.unit_consumption) > 0) {

                                total_booking_consumption += parseFloat(size.unit_consumption);
                                total_consumption_item++;
                                if (parseFloat(size.booking_price) > 0) {
                                    total_booking_price += parseFloat(size.unit_consumption) * parseFloat(size.booking_price);
                                    total_unit_price += parseFloat(size.booking_price);
                                    total_booking_value += parseFloat(size.booking_value);
                                    total_item++;
                                } else {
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
                            } else {
                                total_booking_consumption += 0;
                            }
                        }
                    });
                });

                const total_bk_price = total_item > 0 ? total_booking_price / total_item : 0;
                const total_u_price = total_item > 0 ? total_unit_price / total_item : 0;
                const total_bk_consumption = total_consumption_item > 0 ? total_booking_consumption / total_consumption_item : 0;

                this.singleBom.orderDetails[0].orderBom.total_booking_price = parseFloat(total_bk_price).toFixed(4);
                this.singleBom.orderDetails[0].orderBom.booking_unit_price = total_booking_qty > 0 ? parseFloat((total_booking_value > 0 ? parseFloat(total_booking_value) : 0) / parseInt(Math.round(total_booking_qty))).toFixed(4) : 0;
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
