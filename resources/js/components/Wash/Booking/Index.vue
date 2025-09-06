<template>
    <div>
        <div class="section-content">
            <div class="card card-info">
                <div class="card-header py-2 d-flex align-items-center justify-content-between">
                    <h3 class="card-title mb-0"><i class="fa fa-list"></i> Booking List</h3>
                    <div class="card-tool">
                        <a href="/wash/booking/create" class="btn btn-primary btn-sm">
                            <i class="fa fa-plus-circle"></i> Create New
                        </a>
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
                                            <th class="py-1">Booking No</th>
                                            <th class="py-1">Total Qty</th>
                                            <!-- <th class="py-1">Total Value</th> -->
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
                                            <td class="text-center">{{ dt.booking_no }}</td>
                                            <td class="text-center">{{ dt.qty }}</td>
                                            <!-- <td class="text-right">{{ dt.value }}</td> -->
                                            <td class="text-center">
                                                <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                                                    <div class="btn-group" role="group">
                                                        <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm px-3 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            
                                                        </button>
                                                        <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                                            <a v-if="dt.cm_pi_master_id == null" class="dropdown-item" :href="`/wash/booking/${dt.id}/edit`" target="_blank">
                                                                <i class="fa fa-edit"></i> Edit
                                                            </a>
                                                            <!-- <a class="dropdown-item" :href="`/wash/booking/${dt.id}`" target="_blank">
                                                                <i class="fa fa-eye"></i> View
                                                            </a> -->
                                                            <a v-if="dt.cm_pi_master_id == null" class="dropdown-item" :href="`/wash/booking-pi/create/${dt.id}`">
                                                                <i class="fa fa-plus-circle"></i> PI Create
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr class="bg-aliceblue">
                                            <th class="text-right py-1" colspan="5">Total</th>
                                            <th class="text-center py-1">{{ total_qty }}</th>
                                            <!-- <th class="text-right py-1">{{ total_value }}</th> -->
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
    </div>
</template>

<script>
export default {
    name: "BookingList",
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
            axios.get(url ?? `/wash/get-booking-data`, { params: Object.assign(this.options.request, this.filter)})
            .then((rsp) => {
                this.pageLoader = false;
                this.rspData = rsp.data.data;
                console.log(this.rspData);                
                this.options.links = rsp.data.links;
                this.options.meta = rsp.data.meta;
                // console.log(rsp.data);

                const totals = this.rspData.reduce((acc, item) => {
                    acc.qty += Number(item.qty);
                    acc.value += Number(item.value);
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