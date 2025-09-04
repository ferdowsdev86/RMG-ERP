<template>
    <div>
        <div class="section-content">
            <div class="card card-info">
                <div class="card-header py-2 d-flex align-items-center justify-content-between">
                    <h3 class="card-title mb-0"><i class="fa fa-list"></i> Booking Create</h3>
                    <div class="card-tool">
                        <a @click="getSelectedOrders" class="btn btn-primary btn-sm">
                            <i class="fa fa-plus-circle"></i> Create Booking
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-1 pr-0">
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
                        <div class='col-sm-2 pr-0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="filter.booking_status" :options="bookingStatus" label="key" :reduce="bs=>bs.value" placeholder="Choose...">
                                </v-select>
                                <label>Booking Status</label>
                            </div>
                        </div>
                        <div class='col-sm-2 pr-0'>
                            <div class="form-group has-float-label mb-0">
                                <input type="text" class="form-control" v-model="filter.order_no">
                                <label>Order No</label>
                            </div>
                        </div>
                        <div class='col-sm-2 pr-0'>
                            <div class="form-group has-float-label mb-0">
                                <input type="text" class="form-control" v-model="filter.style_no">
                                <label>Style No</label>
                            </div>
                        </div>
                        <div class="col-lg-1 text-right">
                            <div class="btn-group" role="group">
                                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index"
                                        class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page
                                        }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-if="pageLoader" class="panel">
                        <div class="panel-body">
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
                    <div v-else>
                        <div class="row mt-3">
                            <div class="col-lg-12">
                                <table class="table table-bordered mb-0">
                                    <thead>
                                        <tr class="text-center bg-aliceblue">
                                            <th class="py-1">Sl</th>
                                            <th class="py-1">
                                                <div class="custom-control custom-checkbox custom-control-inline move-checkbox" >
                                                    <input type="checkbox" class="custom-control-input" :id="'itemAll'" v-model="fields.all_checked" @input="allChecked()">
                                                    <label class="custom-control-label control-labelbox" :for="'itemAll'" ></label>
                                                </div>
                                            </th>
                                            <th class="py-1">Unit</th>
                                            <th class="py-1">Order No</th>
                                            <th class="py-1">Style</th>
                                            <th class="py-1">Buyer</th>
                                            <th class="py-1">Brand</th>
                                            <th class="py-1">Order Qty</th>
                                            <th class="py-1">Booking Status</th>
                                            <th class="py-1">TNA</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(dt, i) in rspData" :key="i">
                                            <td class="text-center">
                                                {{ options.meta.current_page > 1 ? options.meta.per_page * (options.meta.current_page - 1) + i + 1 : i + 1 }}
                                            </td>
                                            <td class="text-center">
                                                <div v-if="parseFloat(dt.wash_status) == 0" class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                    <input type="checkbox" class="custom-control-input" :id="'item-'+dt.id" v-model="selectedItems" :value="dt" @input="allItemChecked" @change="itemOnChange(dt, $event)">
                                                    <label class="custom-control-label control-labelbox" :for="'item-'+dt.id"></label>
                                                </div>
                                            </td>
                                            <td class="text-center">{{ dt.unit }}</td>
                                            <td class="text-center">{{ dt.order_code }}</td>
                                            <td class="text-center">{{ dt.style }}</td>
                                            <td class="text-center">{{ dt.buyer }}</td>
                                            <td class="text-center">{{ dt.brand }}</td>
                                            <td class="text-center">{{ dt.order_qty }}</td>
                                            <td class="text-center">
                                                <label v-if="dt.wash_status == 1" class="mb-0">
                                                    <i class="fa fa-check fa-2x text-success"></i>
                                                </label>
                                                <label class="mb-0" v-else>
                                                    <i class="fa fa-times-circle fa-2x text-danger"></i>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <a class="btn btn-primary btn-sm" @click="getBookingHistory(dt)">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr class="bg-aliceblue">
                                            <th class="text-right py-1" colspan="7">Total</th>
                                            <th class="text-center py-1">{{ total_order_qty }}</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        <!-- pagination start -->
                        <div class="row row-pagination pt-3" v-if="options.loader === false">
                            <div class="col-sm-6 col-md-6">
                                <div class="dataTables_info" id="example_info" role="status" aria-live="polite">
                                    Showing
                                    {{ (options.meta.current_page - 1) * options.meta.per_page + 1 }}
                                    to
                                    {{ Math.min(options.meta.total, options.meta.current_page * options.meta.per_page) }}
                                    of
                                    {{ options.meta.total }} entries
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6">
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination justify-content-end">
                                        <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getData(options.links.first)"> <i
                                                    class="las la-angle-double-left"></i> First </a>
                                        </li>
                                        <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getData(options.links.prev)" title="Previous">
                                                <i class="las la-angle-left"></i>
                                            </a>
                                        </li>

                                        <template v-for="(pagination, i) in options.links.pagination_links">
                                            <li class="page-item" :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]" :key="i">
                                                <a class="page-link" @click.prevent="getData(pagination.url)">
                                                    {{ pagination.label }}
                                                </a>
                                            </li>
                                        </template>

                                        <li class="page-item"
                                            :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                            <a class="page-link" title="Next" @click.prevent="getData(options.links.next)">
                                                <i class="las la-angle-right"></i>
                                            </a>
                                        </li>
                                        <li class="page-item"
                                            :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getData(options.links.last)"> Last <i
                                                    class="las la-angle-double-right"></i> </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <!-- pagination end -->
                    </div>
                </div>
            </div>
        </div>
        <!-- selected items -->
        <div class="modal fade" id="createBookingModal" tabindex="-1" role="dialog" aria-labelledby="piSendModalTitle"
            aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Create Booking</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row mt-3 d-none" v-if="fields.getStoneTypes && parseFloat(fields.getStoneTypes.length) > 0">
                            <div class="col-lg-12">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="text-center bg-aliceblue">
                                            <th class="py-1" width="100">Sl</th>
                                            <th class="py-1">Category</th>
                                            <th class="py-1">Item Name</th>
                                            <!-- <th class="py-1" width="200">UOM</th> -->
                                            <th class="py-1" width="150">Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(dt, i) in fields.getStoneTypes" :key="i">
                                            <td width="100" class="text-center">{{ i+1 }}</td>
                                            <td>{{ dt.sub_cat }}</td>
                                            <td>{{ dt.stone_name }}</td>
                                            <!-- <td width="200" class="text-center">
                                                <v-select v-model="dt.uom_id" :options="attributes.uom" label="measurement_short_name" :reduce="name=>name.id" placeholder="Choose UoM..." id="uom_id">
                                                </v-select>
                                            </td> -->
                                            <td width="150">
                                                <!-- <input type="number" class="form-control text-center" v-model="dt.qty" @input="getCalc(dt)" placeholder="Qty"> -->
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div v-if="modalLoader" class="panel">
                            <div class="panel-body">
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
                        <template v-else>
                            <div class="row mt-3" v-if="fields.getStoneData && parseFloat(fields.getStoneData.length) > 0">
                                <div class="col-lg-12">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr class="text-center bg-aliceblue">
                                                <th class="py-1" width="100">Sl</th>
                                                <th class="py-1" width="200">Order No</th>
                                                <th class="py-1" width="250">Style No</th>
                                                <th class="py-1" width="150">Order Qty</th>
                                                <th class="py-1" width="250">Category</th>
                                                <th class="py-1" width="150">Item</th>
                                                <th class="py-1" width="200">Qty</th>
                                                <th class="py-1" width="200">UOM</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(dt, k) in fields.getStoneData" :key="k">
                                                <td width="100" class="text-center">{{ k+1 }}</td>
                                                <td class="text-center">{{ dt.order_code }}</td>
                                                <td>{{ dt.style }}</td>
                                                <td class="text-center">{{ dt.order_qty }}</td>
                                                <td>{{ dt.sub_cat }}</td>
                                                <td>{{ dt.stone_name }}</td>
                                                <td class="text-center">
                                                    <input type="number" class="form-control text-center" v-model="dt.qty" @input="getCalc(dt)" placeholder="Qty">
                                                </td>
                                                <td class="text-center">
                                                    <v-select v-model="dt.uom_id" :options="attributes.uom" label="measurement_short_name" :reduce="name=>name.id" placeholder="Choose UoM..." id="uom_id" @input="getCalc(dt)">
                                                    </v-select>
                                                </td>
                                            </tr>
                                        </tbody>
                                        <thead>
                                            <tr class="text-center bg-aliceblue">
                                                <th class="py-1" width="100"></th>
                                                <th class="py-1" width="200"></th>
                                                <th class="py-1" width="250">Total</th>
                                                <th class="py-1" width="150">{{ dt_order_qty }}</th>
                                                <th class="py-1" width="250"></th>
                                                <th class="py-1" width="150"></th>
                                                <th class="py-1" width="200">{{ dt_booking_qty }}</th>
                                                <th class="py-1" width="200"></th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-lg-7"></div>
                                <div class='col-lg-3 text-right'>
                                    <div class="form-group has-float-label has-required mb-0">
                                        <v-select v-model="fields.supplier_id" :options="attributes.booking_supplier" label="sup_name" :reduce="sup_name=>sup_name.sup_id" placeholder="Choose Supplier..." id="supplier" >
                                        </v-select>
                                        <label for="supplier">Supplier</label>
                                    </div>
                                </div>
                                <div class="col-lg-2 text-right">
                                    <button class="btn btn-sm btn-primary btn-block" @click="save" :disabled="saveBtnDisable">
                                        <i class="fa fa-spin fa-spinner" v-if="saveBtnLoader"></i>
                                        <i class="fa fa-save" v-else></i> Save
                                    </button>
                                </div>
                            </div>
                        </template>
                        <!--
                        <div class="row">
                            <div class="col-lg-12">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="bg-aliceblue text-center">
                                            <th class="py-1">Sl</th>
                                            <th class="py-1">Order No</th>
                                            <th class="py-1">Style</th>
                                            <th class="py-1">Category</th>
                                            <th class="py-1">Item</th>
                                            <th class="py-1">Req Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(dt, i) in selectedItems" :key="i">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">{{ dt.order_code }}</td>
                                            <td class="text-center">{{ dt.style }}</td>
                                            <td></td>
                                            <td></td>
                                            <td width="125">
                                                <input type="number" v-model="dt.booking_qty" class="form-control text-center">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="bookingHistoryModal" tabindex="-1" role="dialog" aria-labelledby="piSendModalTitle"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Booking TnA</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <div v-if="bookingHistoryModalLoader" class="panel">
                            <div class="panel-body">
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
                        <template v-else>
                            <!-- <div class="row">
                                <div class="col-lg-12">
                                    <h5>Order Confirm</h5>
                                    <div class="ml-2">
                                      <strong>{{ booking_history.order_created_by }}</strong><br>
                                        {{ booking_history.order_created_at }}  
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-lg-12">
                                    <h5>PI</h5>
                                    <strong>{{ booking_history.pi_created_by }}</strong><br>
                                    {{ booking_history.pi_created_at }}
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-lg-12">
                                    <h5>LC</h5>
                                    <strong>{{ booking_history.btb_created_by }}</strong><br>
                                    {{ booking_history.btb_created_at }}
                                </div>
                            </div> -->
                            <div class="row">
                                <div class="col-lg-12">
                                    <fieldset class="fieldset-success">
                                        <legend class="legend-success"><h5>Order Confirm</h5></legend>
                                        <div class="row mx-0">
                                            <div class="col-lg-1 text-center px-0"><i class="fa fa-user fa-3x text-muted"></i></div>
                                            <div class="col-lg-11 px-0">
                                                <strong>{{ booking_history.order_created_by }}</strong><br>
                                                {{ booking_history.order_created_at }}
                                            </div>
                                        </div>
                                    </fieldset>
                                    
                                    <fieldset class="fieldset-success mt-4" v-if="booking_history.pi_created_by">
                                        <legend class="legend-success"><h5>PI Create</h5></legend>
                                        <div class="row mx-0">
                                            <div class="col-lg-1 text-center px-0"><i class="fa fa-user fa-3x text-muted"></i></div>
                                            <div class="col-lg-11 px-0">
                                                <strong>{{ booking_history.pi_created_by }}</strong><br>
                                                {{ booking_history.pi_created_at }}
                                            </div>
                                        </div>
                                    </fieldset>
                                    <fieldset class="fieldset-danger mt-4" v-else>
                                        <legend class="legend-danger"><h5>PI Create</h5></legend>
                                        <div class="row mx-0">
                                            <div class="col-lg-12 px-0 text-center"><h3 class="text-danger">Pending</h3></div>
                                        </div>
                                    </fieldset>

                                    <fieldset class="fieldset-success mt-4" v-if="booking_history.btb_created_by">
                                        <legend class="legend-success"><h5>LC Open</h5></legend>
                                        <div class="row mx-0">
                                            <div class="col-lg-1 text-center px-0"><i class="fa fa-user fa-3x text-muted"></i></div>
                                            <div class="col-lg-11 px-0">
                                                <strong>{{ booking_history.btb_created_by }}</strong><br>
                                                {{ booking_history.btb_created_at }}
                                            </div>
                                        </div>
                                    </fieldset>
                                    <fieldset class="fieldset-danger mt-4" v-else>
                                        <legend class="legend-danger"><h5>LC Open</h5></legend>
                                        <div class="row mx-0">
                                            <div class="col-lg-12 px-0 text-center"><h3 class="text-danger">Pending</h3></div>
                                        </div>
                                    </fieldset>
                                </div>
                            </div>
                        </template>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "BookingList",
    props: [],
    data() {
        return {
            saveBtnLoader: false,
            saveBtnDisable: false,
            pageLoader: false,
            modalLoader: false,
            bookingHistoryModalLoader: false,
            url: window.location.origin,
            attributes:[],
            rspData: [],
            brands: [],
            bookingStatus:[
                {key:'Done', value:1},
                {key:'Not Done', value:0}
            ],
            booking_history: {},
            total_order_qty: 0,
            dt_order_qty: 0,
            dt_booking_qty: 0,
            showPerPage: [50, 150, 250, 500, 1000, "All"],
            options: {
                loader: false,
                meta: {},
                links: {},
                request: {
                    per_page: 50,
                    search: "",
                    orderBy: "",
                    orderDir: "",
                },
            },
            checkPerPage: "",
            filter: {
                unit_id: '',
                buyer_id: '',
                brand_id: '',
                order_no: '',
                style_no: '',
                booking_status: '',
                req_data: true
            },
            selectedItems:[],
            checkAll:'',
            fields: {
                unit_id: '',
                buyer_id: '',
                brand_id: '',
                all_checked:[],
                getStoneTypes: [],
                getStoneData: [],
            }
        }
    },
    created() {
        this.getData();
        this.loadAttributes();
    },
    watch: {
        "options.request.per_page": function () {
            this.getData();
        },
        "fields.unit_id": function () {
            this.getData();
        },
        "fields.buyer_id": function () {
            this.getData();
        },
        "fields.brand_id": function () {
            this.getData();
        },
        "filter.order_no": function () {
            this.getData();
        },
        "filter.style_no": function () {
            this.getData();
        },
        "filter.booking_status": function () {
            this.getData();
        },
    },
    methods:{
        getBookingHistory(dt){
            console.log(dt);
            this.bookingHistoryModalLoader = true;
            this.booking_history = {};
            $("#bookingHistoryModal").modal('show');
            axios.get(this.url+'/wash/booking-history', {
                params: dt
            })
            .then((rsp) => {
                this.bookingHistoryModalLoader = false;
                this.booking_history = rsp.data;
            })
            .catch((err) => {
                console.log(err);
            })
        },
        save(){
            let flag = 0;
            let message = 'Something wrong, please try again!';
            if(this.fields.unit_id === ''){
                flag = 1;
                message = 'Unit field is required';
            } else if (this.fields.buyer_id === ''){
                flag = 1;
                message = 'Buyer field is required';
            }
            
            if(flag === 0){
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
                            // window.location = '/wash/booking';
                            $.notify(rsp.data.msg, 'success');
                            this.getData();
                            $("#createBookingModal").modal('hide');
                        } else {
                            $.notify(rsp.data.msg, 'error');
                        }                    
                    }).catch(error => {
                        this.saveBtnLoader = this.saveBtnDisable = false;
                        $.notify("Something wrong, please try again!", 'error');
                        console.log(error);
                        console.log('error');
                    });
                } else {
                    $.notify("No Items Selected", 'error');
                }
            } else{
                $.notify(message, 'error');
            }
        },
        getData(url) {
            this.pageLoader = true;
            this.options.meta = {};
            this.options.links = {};
            this.filter.unit_id = this.fields.unit_id;
            this.filter.buyer_id = this.fields.buyer_id;
            this.filter.brand_id = this.fields.brand_id;
            axios.get(url ?? `/wash/booking/create`, { params: Object.assign(this.options.request, this.filter)})
            .then((rsp) => {
                this.pageLoader = false;
                this.rspData = rsp.data.data;
                console.log(this.rspData);
                this.options.links = rsp.data.links;
                this.options.meta = rsp.data.meta;
                // console.log(rsp.data);

                const totals = this.rspData.reduce((acc, item) => {
                    acc.qty += Number(item.order_qty);
                    return acc;
                }, { qty: 0 });

                this.total_order_qty = totals.qty;
            })
            .catch((error) => {
                console.log(error);
            })
        },
        loadAttributes() {
            axios.get(`/merch/order-booking-create-attributes`)
            .then((rsp) => {
                if(rsp.data.type == 'success'){
                    this.attributes = rsp.data.values;
                }else{
                    $.notify(rsp.data.message, rsp.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },
        loadPerPageData(value) {
            console.log(value);
            this.checkPerPage = value;
            this.options.request.per_page = value === "All" ? this.options.meta.total : value;
            this.getData();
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

                for (let i = 0; i < Object.values(this.orderList).length; i++){
                    if(this.orderList[i].order_qty !== '' && this.orderList[i].order_qty !== null){
                        this.check_garment_qty += parseInt(this.orderList[i].order_qty);
                    }

                    if(document.getElementById('item-'+this.orderList[i].id).disabled== false && document.getElementById('item-'+this.orderList[i].id).checked == false){
                        document.getElementById('item-'+this.orderList[i].id).checked = true;
                        this.selectedItems.push(this.orderList[i]);
                        items++;
                    }
                }
            }
            this.libraryType = items > 0 ? true : false;
            if (document.getElementById('itemAll').checked==false) {
                for (let i = 0; i < Object.values(this.orderList).length; i++){
                    if(document.getElementById('item-'+this.orderList[i].id).disabled== false){
                        document.getElementById('item-'+this.orderList[i].id).checked = false;
                    }

                    for (let j = 0; j < Object.values(this.selectedItems).length; j++){
                        if(this.selectedItems[j].id == this.orderList[i].id){
                            this.selectedItems.splice(j, 1);
                        }
                    }
                }
                this.check_garment_qty = 0;
                // this.selectedItems=[];
            }
        },
        
        getSelectedOrders(){
            console.log(this.selectedItems);
            $("#createBookingModal").modal('show');
            this.modalLoader = true;
            if(this.selectedItems.length > 0){
                // $('.app-loader').show();
                let baseUrl = this.url+'/wash/get-selected-style-stone-types';
                axios.post(baseUrl, {
                    items: this.selectedItems
                })
                .then(rsp => {
                    console.log(rsp.data);
                    // $('.app-loader').hide();
                    // $("#right_modal_common").modal('hide');
                    // this.dataLoading = false;
                    this.fields.getStoneTypes = rsp.data.stone_types;
                    this.fields.getStoneData = rsp.data.data;
                    
                    const totals = this.fields.getStoneData.reduce((acc, item) => {
                        acc.order_qty += Number(item.order_qty);
                        return acc;
                    }, { order_qty: 0 });

                    this.dt_order_qty = totals.order_qty;                    
                    // console.log(this.fields.getStoneData);
                    this.modalLoader = false;
                }).catch(error => {
                    // $('.app-loader').hide();
                    // $.notify("Something wrong, please try again!", 'error');
                    console.log(error);
                    console.log('error');
                    this.modalLoader = false;
                });
            }
        },
        getCalc(dt){
            // let total = dt.qty * dt.price;
            // dt.total = total ?? 0;
            // console.log(this.fields.getStoneTypes);
            // console.log(this.fields.getStoneData);            
            this.fields.getStoneTypes.forEach(el => {                
                if(el.stone_id == dt.stone_id){
                    el.qty = 0;
                    // const stone_qty = dt.total_order_qty > 0 ? (dt.qty / dt.total_order_qty) * el.order_qty : 0;
                    el.qty += parseFloat(dt.qty) ?? 0;
                    el.uom_id = dt.uom_id;
                    console.log(el.uom_id, dt.uom_id);
                    // el.unit_price = dt.price ?? 0,
                    // el.total_price = parseFloat(el.qty * el.unit_price).toFixed(2)
                }
            });

            const totals = this.fields.getStoneData.reduce((acc, item) => {
                acc.booking_qty += item.qty ? parseFloat(item.qty) : 0;
                return acc;
            }, { booking_qty: 0 });
            this.dt_booking_qty = totals.booking_qty;
        },
        getBrand(){
            this.brands = this.attributes.brands.filter(item => this.fields.buyer_id.includes(item.b_id));
            console.log(this.brands);
        }
    }
}
</script>
<style scoped>
.table td, .table th{
    vertical-align: middle;
}
fieldset{
    min-width: 0;
    padding: 5px 10px;
    margin: 0;
    border: 1px solid #CCC;
    border-radius: 5px;
}
.fieldset-success, .legend-success{
    background: #e5f5e5;
}
.fieldset-danger, .legend-danger{
    background: #f9dddd;
}
legend{
    margin-bottom: 0;
    width: inherit;
    padding: 0 10px;
    border-radius: 5px;
    border: 1px solid #CCC;
    text-align: center;
    width: 185px;
}
</style>