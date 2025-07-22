<template>
    <div>
        <div class="panel panel-success">
            <div class="panel-body">
                <div class="w-100" v-if="pageLoader">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
                <div v-else class="row">
                    <div class="offset-sm-2 col-sm-8">
                        <div class="row">
                            <div class="col-2"></div>
                            <div class="col-8">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select v-model="order" :filterable="false" :options="style_list" label="stl_no" :reduce="(style) =>style" id="stl_id" @search="onStyleSearch" @input="onChangeStyle" placeholder="Search style No. ...">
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
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label">
                                <input type="text" class="form-control" id="ord-buyer" placeholder="Buyer Name" :value="attributes.buyer_list[order.mr_buyer_b_id]" readonly />
                                <label for="ord-buyer" >Buyer </label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label">
                                <input type="text" class="form-control" id="ord-brand" placeholder="Buyer Name" :value="attributes.brand_list[order.mr_brand_br_id]" readonly />
                                <label for="ord-brand" >Brand </label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label">
                                <input type="text" class="form-control" id="prod_type_stl" placeholder="Product Type" :value="attributes.product_list[order.prd_type_id]" autocomplete="off" readonly />
                                <label for="prod_type_stl" > Product Type </label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label">
                                <input type="text" class="form-control" id="garment_type_stl" placeholder="Product Type" :value="attributes.garment_list[order.gmt_id]" autocomplete="off" readonly />
                                <label for="garment_type_stl" > Garment Type </label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label">
                                <input type="text" class="form-control" id="stl_ref_2_stl" placeholder="Product Type" v-model="order.stl_product_name" autocomplete="off" readonly />
                                <label for="stl_ref_2_stl" >Style Reference 2</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-required has-float-label">
                                <input type="text" class="form-control" id="seanson-name-stl" placeholder="Season Name" :value="attributes.season_list[order.mr_season_se_id]+'-'+order.stl_year" autocomplete="off" readonly />
                                <label for="seanson-name-stl" > Season </label>
                            </div>
                        </div>
                    </div>
                    <template v-if="order.prd_status == 1 && order.size_group_id != null">
                        <div class="row">
                            <div class="col-sm-2 pr-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select v-model="order.order_type" :options="order_type" label="key" :reduce="(type) => type.value" placeholder="Choose production type..." id="order-type-stl"></v-select>
                                    <label for="order-type-stl" > Order Type </label>
                                </div>
                            </div>
                            <div class="col-sm-3 pr-0">
                                <div class="form-group has-required has-float-label select-search-group">
                                    <v-select v-model="order.unit_id" :options="attributes.unit_select_list" label="hr_unit_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="order-unit_stl"></v-select>
                                    <label for="order-unit_stl" > Order Unit Name </label>
                                </div>
                            </div>
                            <div class="col-sm-3 pr-0">
                                <div class="form-group has-required has-float-label select-search-group">
                                    <v-select v-model="order.prod_unit" :options="attributes.prod_unit_list" label="hr_unit_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose production unit..." id="prod-unit_stl"  @input="onChangeReservation(order)"></v-select>
                                    <label for="prod-unit_stl"> Production Unit </label>
                                </div>
                            </div>
                            
                            <div v-if="order.mr_buyer_b_id == '68'" class="col-sm-2 pr-0">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <v-select v-model="order.lsa_status" :options="lsa_type" placeholder="Choose LSA status..." id="lsa-status_stl"></v-select>
                                    <label for="lsa-status_stl">LSA Status</label>
                                </div>
                            </div>
                            <div class="col-sm-2 pr-0">
                                <div class="form-group  has-float-label">
                                    <input type="text" class="form-control" id="reference-no" placeholder="Reference No" v-model="order.order_ref_no" autocomplete="off" />
                                    <label for="reference-no" > Reference No </label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-2 pr-0">
                                <div class="form-group has-required has-float-label">
                                    <input type="month" class="form-control" id="year-month-order_stl" v-model="order.yr_mon" placeholder=" Month-Year"required="required" autocomplete="off" @input="onChangeReservation(order)" :min="order.yr_mon_min" :max="order.yr_mon_max" :readonly="!order.yr_mon_max" />
                                    <label for="year-month-order_stl" > Production Month </label>
                                </div>
                            </div>
                            <div class="col-sm-2 pr-0">
                                <div class="form-group has-required has-float-label">
                                    <input type="date" class="form-control" id="delivery-ex-factory_stl" placeholder="Order Delivery/Ex-factory Date" required="required" v-model="order.order_delivery_date" :min="order.min_delivery_date" autocomplete="off" @change="onChangeDeliveryDate(order)" />
                                    <label for="delivery-ex-factory_stl" > Order Ex-factory </label>
                                </div>
                            </div>
                            <div class="col-sm-2 pr-0">
                                <div class="form-group has-required has-float-label">
                                    <input type="date" id="pcd-date-new_stl" placeholder="Enter PCD" class="form-control" autocomplete="off" v-model="order.pcd" required :min="order.pcd_min" :max="order.pcd_max" />
                                    <label for="pcd-date-new_stl" > PCD </label>
                                </div>
                            </div>
                            <div class="col-sm-2 pr-0">
                                <div class="form-group has-required has-float-label">
                                    <input type="number" id="quantity_stl" placeholder="Enter Quantity" class="form-control" autocomplete="off" v-model="order.order_qty" onClick="this.select()" @input="onChangeNewQty" required />
                                    <label for="quantity_stl" >Order Quantity </label>
                                </div>
                            </div>
                            <div class="col-sm-2 pr-0">
                                <div class="form-group has-required has-float-label">
                                    <input type="number" id="res_quantity_stl" placeholder="Enter Reservation Quantity" class="form-control" autocomplete="off" v-model="order.res_qty" onClick="this.select()" @input="onChangeNewQty" required />
                                    <label for="res_quantity_stl" > Reservation Quantity </label>
                                </div>
                            </div>
                            <div class="col-sm-2 pr-0">
                                <div class="form-group has-required has-float-label">
                                    <input type="number" class="form-control" id="'res_smv" placeholder="reservation SMV" required="required" v-model="order.res_sewing_smv" :min="order.min_delivery_date" autocomplete="off" />
                                    <label for="'res_smv" > Reservation SMV </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-10">
                                <div class="w-100 text-center">
                                    <h5 class="text-primary">{{ order.pcd_msg }}</h5>
                                    <h5 class="text-red">{{ order.error_msg }}</h5>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="form-group">
                                    <button v-if="updateBtn" @click="saveOrder" class="btn btn-outline-success pull-right" type="button">
                                        <i class="fa fa-save"></i> Save
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                    <template v-else>
                        <div class="text-center">
                            <strong v-if="order.prd_status == 0" class="style-notice text-danger">
                                The product type for your selected style has not been updated, please <a target="_blank" class="text-primary" style="text-decoration: underline;" :href="base_url+'/merch/style/edit/'+order.mr_style_stl_id">click here</a> to update a new selection for the product and garment type, then reload this page.
                            </strong>
                            <br>    
                            <strong v-if="order.size_group_id == null" class="style-notice text-danger">
                                The Size Group for your selected style has not been updated, please <a target="_blank" class="text-primary" style="text-decoration: underline;" :href="base_url+'/merch/style/edit/'+order.mr_style_stl_id">click here</a> to edit style and selection for the size group, then reload this page.
                            </strong>
                        </div>
                    </template>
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
            order_type: [{key:"Bulk",value:'1'},{key:"Sample",value:'2'},{key:"Combined",value:'3'},{key:"SMS",value:'5'},{key:"2nd Quality",value:'7'},{key:"Liability",value:'8'},{key:"Excess Quantity",value:'9'},{key:"Development",value:'11'}],
            lsa_type: ['LSA', 'NON LSA'],
            loaderContent: '<div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>',
            pageLoader: false,
            updateBtn: false,
            order:{},
            style_list:[],
            attributes:[],
        };
    },
    created() {
        this.pageLoader = true;
        let urlParams = new URLSearchParams(window.location.search);
        if(urlParams.has('stl_id') && urlParams.get('stl_id') != null){
            axios.get(`/merch/search/style-info-by-id?stl_id=${urlParams.get('stl_id')}&stl_size_group=1`)
            .then((response) => {
                this.order = response.data;
                this.order.order_delivery_date = null;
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
            // const previousMonthYear = moment(subtractMonths(cd, 1)).format("YYYY-MM");
            const previousMonthYear = moment(cd).subtract(1, 'months').format("YYYY-MM");

            // Calculate max and min PCD month
            const maxPcdForMonth = day > 10 ? currentMonthYear : previousMonthYear;
            let minPcdForMonth = moment(exMinDate).format("YYYY-MM");

            // Adjust minPcdForMonth if the date is greater than or equal to 25
            if (exMinDate.getDate() >= 25) {
                // minPcdForMonth = moment(addMonths(exMinDate, 1)).format("YYYY-MM");
                minPcdForMonth = moment(exMinDate).add(1, 'months').format("YYYY-MM");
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
            // const previousMonthYear = moment(subtractMonths(cd, 1)).format("YYYY-MM");
            const previousMonthYear = moment(cd).subtract(1, 'months').format("YYYY-MM");

            // Calculate max and min PCD month based on the day
            const maxPcdForMonth = day > 10 ? currentMonthYear : previousMonthYear;
            let minPcdForMonth = moment(minPcdDate).format("YYYY-MM");

            // Adjust minPcdForMonth if needed
            if (minPcdDate.getDate() >= 25) {
                // minPcdForMonth = moment(addMonths(minPcdDate, 1)).format("YYYY-MM");
                minPcdForMonth = moment(minPcdDate).add(1, 'months').format("YYYY-MM");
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
        onStyleSearch(search, loading) { 
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.style_list = [];
                    axios.get(`/merch/search/buyer-style-info-list?search_text=${search}&stl_size_group=1`)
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
        onChangeStyle(){
            this.order.order_delivery_date = null;
        },
        onChangeNewQty(){

        },
        async onChangeReservation(order){
            if(!order.yr_mon){
                return;
            }
            let yrMonSplit = order.yr_mon.split('-');
            if(!yrMonSplit[1]){
                $.notify('Production Month not found!', 'error');
                this.updateBtn = false;
                return;
            }else{
                this.updateBtn = true;
            }
            
            await axios.get(this.base_url+'/merch/unit-reservation-data', {
                params: {
                    buyer_id: order.mr_buyer_b_id,
                    unit_id: order.prod_unit,
                    style_id: order.mr_style_stl_id,
                    year: yrMonSplit[0],
                    month: yrMonSplit[1],
                }
            })
            .then(response => {
                // console.log(response.data)
                if(response.data.type === 'success'){
                    order.res_id = response.data.res_id;
                    order.res_qty = response.data.res_qty;
                    order.error_msg = '';
                    this.updateBtn = true;
                }else{
                    $.notify(response.data.message, response.data.type);
                    order.res_id = '';
                    order.res_qty = 0;
                    order.error_msg = order.yr_mon+' - No reservation found!';
                    this.updateBtn = false;
                }

            })
            .finally(error => {
                this.$forceUpdate();
            })
        },
        saveOrder(){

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