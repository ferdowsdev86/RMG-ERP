<template>
    <div>
        <div class="panel panel-success">
            <div class="panel-body pb-2">
                <div class="w-100" v-if="pageLoader">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
                <div v-else class="row">
                    <div class="offset-sm-2 col-sm-8">
                        <div class="row">
                            <div class="col-2"></div>
                            <div class="col-8">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select v-model="order" :filterable="false" :options="style_list" label="stl_no" :reduce="(style) =>style" id="stl_id" @search="onStyleSearch" placeholder="Search style No. ...">
                                </v-select>
                                    <label for="stl_id"> Style No </label>
                                </div>
                            </div>

                            <div class="col-2">
                                <!-- <button type="submit" class="btn btn-primary btn-sm activityReportBtn"><i class="fa fa-search"></i> Search </button> -->

                            </div>
                        </div>
                    </div>
                </div>
                <div v-if="!pageLoader && typeof order.mr_style_stl_id !== 'undefined'">
                    <div class="row">
                        <div class="col-sm-3 pr-0">
                            <div class="form-group has-float-label">
                                <input type="text" class="form-control" :id="'byr_name_stl'+order.mr_style_stl_id" placeholder="Buyer Name" :value="attributes.buyer_list[order.mr_buyer_b_id]+'-'+attributes.brand_list[order.mr_brand_br_id]" readonly />
                                <label :for="'byr_name_stl'+order.mr_style_stl_id" >Buyer </label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label">
                                <input type="text" class="form-control" :id="'prod_type_stl'+order.mr_style_stl_id" placeholder="Product Type" :value="attributes.product_list[order.prd_type_id]" autocomplete="off" readonly />
                                <label :for="'prod_type_stl'+order.mr_style_stl_id" > Product Type </label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label">
                                <input type="text" class="form-control" :id="'prod_type_stl'+order.mr_style_stl_id" placeholder="Product Type" :value="attributes.product_list[order.prd_type_id]" autocomplete="off" readonly />
                                <label :for="'prod_type_stl'+order.mr_style_stl_id" > Garment Type </label>
                            </div>
                        </div>
                        <div class="col-sm-3 pr-0">
                            <div class="form-group has-float-label">
                                <input type="text" class="form-control" :id="'stl_ref_2_stl'+order.mr_style_stl_id" placeholder="Product Type" v-model="order.stl_product_name" autocomplete="off" readonly />
                                <label :for="'stl_ref_2_stl'+order.mr_style_stl_id" >Style Reference 2</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-required has-float-label">
                                <input type="text" class="form-control" :id="'seanson-name-stl'+order.mr_style_stl_id" placeholder="Season Name" :value="attributes.season_list[order.mr_season_se_id]+'-'+order.stl_year" autocomplete="off" readonly />
                                <label :for="'seanson-name-stl'+order.mr_style_stl_id" > Season </label>
                            </div>
                        </div>
                        
                    </div>
                    <div class="row">
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select v-model="order.order_type" :options="order_type" label="key" :reduce="(type) => type.value" placeholder="Choose production type..." :id="'order-type-stl'+order.mr_style_stl_id"></v-select>
                                <label :for="'order-type-stl'+order.mr_style_stl_id" > Order Type </label>
                            </div>
                        </div>
                        <div class="col-sm-4 pr-0">
                            <div class="form-group has-required has-float-label select-search-group">
                                <v-select v-model="order.unit_id" :options="attributes.unit_select_list" label="hr_unit_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." :id="'order-unit_stl'+order.mr_style_stl_id"></v-select>
                                <label :for="'order-unit_stl'+order.mr_style_stl_id" > Order Unit Name </label>
                            </div>
                        </div>
                        <div class="col-sm-4 pr-0">
                            <div class="form-group has-required has-float-label select-search-group">
                                <v-select v-model="order.prod_unit" :options="attributes.prod_unit_list" label="hr_unit_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose production unit..." :id="'prod-unit_stl'+order.mr_style_stl_id"  @input="onChangeReservation(ord)"></v-select>
                                <label :for="'prod-unit_stl'+order.mr_style_stl_id"> Production Unit </label>
                            </div>
                        </div>
                        
                        <div v-if="order.mr_buyer_b_id == '68'" class="col-sm-2 pr-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select v-model="order.lsa_status" :options="lsa_type" placeholder="Choose LSA status..." :id="'lsa-status_stl'+order.mr_style_stl_id"></v-select>
                                <label :for="'lsa-status_stl'+order.mr_style_stl_id">LSA Status</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3 pr-0">
                            <div class="form-group  has-float-label">
                                <input type="text" class="form-control" :id="'reference-no'+order.mr_style_stl_id" placeholder="Reference No" v-model="order.order_ref_no" autocomplete="off" />
                                <label :for="'reference-no'+order.mr_style_stl_id" > Reference No </label>
                            </div>
                        </div>
                        <div class="col-sm-3 pr-0">
                            <div class="form-group has-required has-float-label">
                                <input type="month" class="form-control" :id="'year-month-order_stl'+order.mr_style_stl_id" v-model="order.yr_mon" placeholder=" Month-Year"required="required" autocomplete="off" @input="onChangeReservation(ord)" :min="order.yr_mon_min" :max="order.yr_mon_max" :readonly="!order.yr_mon_max" />
                                <label :for="'year-month-order_stl'+order.mr_style_stl_id" > Reservation Month </label>
                            </div>
                        </div>
                        <div class="col-sm-3 pr-0">
                            <div class="form-group has-required has-float-label">
                                <input type="number" :id="'quantity_stl'+order.mr_style_stl_id" placeholder="Enter Quantity" class="form-control" autocomplete="off" v-model="order.qty" onClick="this.select()" @input="onChangeNewQty" required />
                                <label :for="'quantity_stl'+order.mr_style_stl_id" > Reservation Quantity </label>
                            </div>
                        </div>
                        <div class="col-sm-3 pr-0">
                            <div class="form-group has-required has-float-label">
                                <input type="date" class="form-control" :id="'delivery-ex-factory_stl'+order.mr_style_stl_id" placeholder="Order Delivery/Ex-factory Date" required="required" v-model="order.order_delivery_date" :min="order.min_delivery_date" autocomplete="off" @change="onChangeDeliveryDate(ord)" />
                                <label :for="'delivery-ex-factory_stl'+order.mr_style_stl_id" > Reservation SMV </label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3 pr-0">
                            <div class="form-group has-required has-float-label">
                                <input type="month" class="form-control" :id="'year-month-order_stl'+order.mr_style_stl_id" v-model="order.yr_mon" placeholder=" Month-Year"required="required" autocomplete="off" @input="onChangeReservation(ord)" :min="order.yr_mon_min" :max="order.yr_mon_max" :readonly="!order.yr_mon_max" />
                                <label :for="'year-month-order_stl'+order.mr_style_stl_id" > Production Month </label>
                            </div>
                        </div>
                        <div class="col-sm-3 pr-0">
                            <div class="form-group has-required has-float-label">
                                <input type="date" class="form-control" :id="'delivery-ex-factory_stl'+order.mr_style_stl_id" placeholder="Order Delivery/Ex-factory Date" required="required" v-model="order.order_delivery_date" :min="order.min_delivery_date" autocomplete="off" @change="onChangeDeliveryDate(ord)" />
                                <label :for="'delivery-ex-factory_stl'+order.mr_style_stl_id" > Order Ex-factory </label>
                            </div>
                        </div>
                        <div class="col-sm-3 pr-0">
                            <div class="form-group has-required has-float-label">
                                <input type="date" :id="'pcd-date-new_stl'+order.mr_style_stl_id" placeholder="Enter PCD" class="form-control" autocomplete="off" v-model="order.pcd" required :min="order.pcd_min" :max="order.pcd_max" />
                                <label :for="'pcd-date-new_stl'+order.mr_style_stl_id" > PCD </label>
                            </div>
                        </div>
                        <div class="col-sm-3 pr-0">
                            <div class="form-group has-required has-float-label">
                                <input type="number" :id="'quantity_stl'+order.mr_style_stl_id" placeholder="Enter Quantity" class="form-control" autocomplete="off" v-model="order.qty" onClick="this.select()" @input="onChangeNewQty" required />
                                <label :for="'quantity_stl'+order.mr_style_stl_id" >Order Quantity </label>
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
    name: "orderCreate",
    data() {
        return {
            base_url: window.location.origin,
            order_type: [{key:"Bulk",value:'1'},{key:"Sample",value:'2'},{key:"Combined",value:'3'},{key:"SMS",value:'5'},{key:"2nd Quality",value:'7'},{key:"Liability",value:'8'}],
            lsa_type: ['LSA', 'NON LSA'],
            loaderContent: '<div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>',
            pageLoader: false,
            order:{},
            style_list:[],
            attributes:[],
        };
    },
    created() {
        this.pageLoader = true;
        let urlParams = new URLSearchParams(window.location.search);
        if(urlParams.has('stl_id') && urlParams.get('stl_id') != null){
            axios.get(`/merch/search/style-info-by-id?stl_id=${urlParams.get('stl_id')}`)
            .then((response) => {
                this.order = response.data;
                this.style_list = [response.data];
                this.loadAttributes();
            })
            .catch((error) => {
                console.log(error);
            });
        }else{
            this.loadAttributes();
        }
    },
    computed: { 
        
    },
    methods: {
        loadAttributes() {
            axios.get(`/merch/orders-create-attributes`)
            .then((response) => {
                if(response.data.type == 'success'){
                    this.attributes = response.data.values;
                    this.pageLoader = false;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },
        showModal(title) {
            this.modalTitle = title;
            $('#modal-title-right').html(this.modalTitle);
            $("#content-result").empty().html(this.loaderContent);
            $('#right_modal_item').modal('show');
        },
        
        resetPcdDate(order) {
            const date = order.order_delivery_date;
            if (!date) {
                return; // Early exit if no date is provided
            }

            const cd = new Date(date);
            const day = cd.getDate();

            // Calculate max and min PCD dates
            const exMaxDate = new Date(cd);
            exMaxDate.setDate(cd.getDate() - 21);
            const maxPcd = moment(exMaxDate).format("YYYY-MM-DD");

            const exMinDate = new Date(cd);
            exMinDate.setDate(cd.getDate() - 60);
            const minPcd = moment(exMinDate).format("YYYY-MM-DD");

            // Get current and previous month-year
            const currentMonthYear = moment(cd).format("YYYY-MM");
            const previousMonthYear = moment(subtractMonths(cd, 1)).format("YYYY-MM");

            // Calculate max and min PCD month
            const maxPcdForMonth = day > 10 ? currentMonthYear : previousMonthYear;
            let minPcdForMonth = moment(exMinDate).format("YYYY-MM");

            // Adjust minPcdForMonth if the date is greater than or equal to 25
            if (exMinDate.getDate() >= 25) {
                minPcdForMonth = moment(addMonths(exMinDate, 1)).format("YYYY-MM");
            }

            // Set order info and message
            order.yr_mon = maxPcdForMonth;
            order.pcd_msg = `[N.B.: Your PCD date should be between ${minPcd} and ${maxPcd}, based on the order ex-factory date.]`;

            // Set attributes for date and year-month input fields
            order.yr_mon_max = maxPcdForMonth;
            order.yr_mon_min = minPcdForMonth;
            order.pcd_max = maxPcd;
            order.pcd_min = minPcd;
            
        },
        onChangeDeliveryDate(order) {
            const date = order.order_delivery_date;
            if (!date) return; // Exit early if no date is provided

            const cd = new Date(date);
            const day = cd.getDate();

            // Calculate max and min PCD dates
            const maxPcdDate = new Date(date);
            maxPcdDate.setDate(cd.getDate() - 21);
            const maxPcd = moment(maxPcdDate).format("YYYY-MM-DD");

            const minPcdDate = new Date(date);
            minPcdDate.setDate(cd.getDate() - 60);
            const minPcd = moment(minPcdDate).format("YYYY-MM-DD");

            // Format month-year values
            const currentMonthYear = moment(cd).format("YYYY-MM");
            const previousMonthYear = moment(subtractMonths(cd, 1)).format("YYYY-MM");

            // Calculate max and min PCD month based on the day
            const maxPcdForMonth = day > 10 ? currentMonthYear : previousMonthYear;
            let minPcdForMonth = moment(minPcdDate).format("YYYY-MM");

            // Adjust minPcdForMonth if needed
            if (minPcdDate.getDate() >= 25) {
                minPcdForMonth = moment(addMonths(minPcdDate, 1)).format("YYYY-MM");
            }
            // Update order info and message
            order.yr_mon = maxPcdForMonth;
            order.pcd = '';
            order.pcd_msg = `[N.B.: Your PCD date should be between ${minPcd} and ${maxPcd}, based on the order ex-factory date.]`;

            // Set attributes for the date and year-month input fields
            order.yr_mon_max = maxPcdForMonth;
            order.yr_mon_min = minPcdForMonth;
            order.pcd_max = maxPcd;
            order.pcd_min = minPcd;
            this.onChangeReservation(order);
            
        },
        onChangeQty(){
            let liability = parseInt(this.order_edit.other_info.garment_qty) + parseInt(this.order_edit.other_info.liability_qty);
            let remainingLiability = liability - parseInt(this.order_edit.order_info.order_qty);
            this.remainingLiability = remainingLiability;
            if(remainingLiability > 0){
                this.updateBtn = false;
                this.remainingFlag = true;
            }else{
                this.remainingFlag = false;
                this.updateBtn = true;
            }
            this.setInitialBucket();
        },
        
        onStyleSearch(search, loading) { 
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.style_list = [];
                    axios.get(`/merch/search/buyer-style-info-list?search_text=${search}`)
                        .then((response) => {
                            // console.log(response);
                            this.style_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
        onChangeNewQty(){

        }
    }
};
</script>
<style scoped>
    .has-float-text p {
        top: -5px;
    }
    .info-box1 {
        margin-top: 0;
    }
    #operationModal .modal-content {
        box-shadow: none !important;
    }
    a.tooltip-container {
        position: relative;
    }
    .tooltip-text {
        display: none;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        z-index: 99999999999999999999;
        font-family: sans-serif;
        padding: 5px 8px;
        background-color: black;
        color: #fff;
        border-radius: 6px;
        text-wrap: nowrap;
    }
    .tooltip-container:hover .tooltip-text {
        display: block;
    }
</style>