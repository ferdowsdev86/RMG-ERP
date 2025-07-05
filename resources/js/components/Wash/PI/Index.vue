<template>
    <div>
        <div class="section-content">
            <div class="card card-info">
                <div class="card-header py-2 d-flex align-items-center justify-content-between">
                    <h3 class="card-title mb-0"><i class="fa fa-list"></i> PI List</h3>
                    <div class="card-tool">
                        <!-- <a href="/wash/pi/create" class="btn btn-primary btn-sm">
                            <i class="fa fa-plus-circle"></i> Create New
                        </a> -->
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-2">
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="filter.unit_id" :options="attributes.unit" label="hr_unit_short_name" :reduce="hr_unit_short_name=>hr_unit_short_name.hr_unit_id" placeholder="Choose Unit..." id="unit">
                                </v-select>
                                <label for="unit">Unit </label>
                            </div>
                        </div>

                        <div class='col-sm-2 p-0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="filter.buyer_id" :options="attributes.buyer" label="b_name" :reduce="b_name=>b_name.b_id" placeholder="Choose Buyer..." id="buyer">                                        
                                </v-select>
                                <label for="buyer">Buyer </label>
                            </div>
                        </div>
                        <div class='col-lg-3 text-right'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="filter.supplier_id" :options="attributes.booking_supplier" label="sup_name" :reduce="sup_name=>sup_name.sup_id" placeholder="Choose Supplier..." id="supplier" >
                                </v-select>
                                <label for="supplier">Supplier</label>
                            </div>
                        </div>
                        <div class="col-lg-5 text-right">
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
                                            <th class="py-1">Unit</th>
                                            <th class="py-1">Buyer</th>
                                            <th class="py-1">Supplier</th>
                                            <th class="py-1">PI No</th>
                                            <th class="py-1">Booking No</th>
                                            <th class="py-1">Category</th>
                                            <th class="py-1">PI Date</th>
                                            <th class="py-1">Created by</th>
                                            <th class="py-1">Audited by</th>
                                            <th class="py-1">Total Qty</th>
                                            <th class="py-1">Total Value</th>                                            
                                            <th class="py-1"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(dt, i) in rspData" :key="i">
                                            <td class="text-center">
                                                {{ options.meta.current_page > 1 ? options.meta.per_page * (options.meta.current_page - 1) + i + 1 : i + 1 }}
                                            </td>
                                            <td class="text-center">{{ dt.unit }}</td>
                                            <td>{{ dt.buyer }}</td>
                                            <td>{{ dt.supplier }}</td>
                                            <td class="text-center">{{ dt.pi_no }}</td>
                                            <td class="text-center">{{ dt.booking_no }}</td>
                                            <td class="text-center">{{ dt.pi_category }}</td>
                                            <td class="text-center">{{ dt.pi_date }}</td>
                                            <td class="">{{ dt.created_by }}</td>
                                            <td class="">{{ dt.audited_by }}</td>
                                            <td class="text-center">{{ dt.pi_qty }}</td>
                                            <td class="text-right">{{ dt.pi_value }}</td>                                            
                                            <td class="text-center">
                                                <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                                                    <div class="btn-group" role="group">
                                                        <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm px-3 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            
                                                        </button>
                                                        <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                                            <a class="dropdown-item" @click="editBooking(dt)">
                                                                <i class="fa fa-edit"></i> Edit
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr class="bg-aliceblue">
                                            <th class="text-right py-1" colspan="10">Total</th>
                                            <th class="text-center py-1">{{ total_qty }}</th>
                                            <th class="text-right py-1">{{ total_value }}</th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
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
    name: "PiList",
    props: [],
    data() {
        return {
            pageLoader: false,
            url: window.location.origin,
            attributes:[],
            rspData: [],
            total_qty: 0,
            total_value: 0,
            showPerPage: [10, 20, 30, 50, 100, "All"],
            options: {
                loader: false,
                meta: {},
                links: {},
                request: {
                    per_page: 20,
                    search: "",
                    orderBy: "",
                    orderDir: "",
                },
            },
            checkPerPage: "",
            filter: {
                unit_id: '',
                buyer_id: '',
                supplier_id: ''
            }
        }
    },
    created() {
        this.getData();
        this.loadAttributes();
    },
    watch: {
        // "options.request.per_page": function () {
        //     this.getData();
        // },
        "filter.unit_id": function () {
            this.getData();
        },
        "filter.buyer_id": function () {
            this.getData();
        },
        "filter.supplier_id": function () {
            this.getData();
        },
    },
    methods:{
        getData(url) {
            this.pageLoader = true;
            this.options.meta = {};
            this.options.links = {};
            axios.get(url ?? `/wash/get-pi-data`, { params: Object.assign(this.options.request, this.filter)})
            .then((rsp) => {
                this.pageLoader = false;
                this.rspData = rsp.data.data;
                console.log(this.rspData);
                this.options.links = rsp.data.links;
                this.options.meta = rsp.data.meta;
                // console.log(rsp.data);

                const totals = this.rspData.reduce((acc, item) => {
                    acc.qty += Number(item.pi_qty);
                    acc.value += Number(item.pi_value);
                    return acc;
                }, { qty: 0, value: 0 });

                this.total_qty = totals.qty;
                this.total_value = totals.value;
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
            this.checkPerPage = value;
            this.options.request.per_page = value === "All" ? this.options.meta.total : value;
        },
    }
}
</script>