<template>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0"><i class="fa fa-users"></i> Booking List</h3>
                    <div class="card-tool">
                        <a class="btn btn-sm btn-primary text-white" href="/mcontrading/bookings/create">
                                <i class="las la-plus"></i> Create New
                            </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row filter-form-custom-container">
                        <div class="col-md-4">
                            <div class="form-group has-float-label">
                                <label>Booking No.</label>
                                <input class="form-control" type="text" placeholder="Booking No."
                                    v-model.lazy="options.filter.booking_id" />
                            </div>
                        </div>
                        <div class="col-md-8 text-right">
                            <div class="btn-group" role="group">
                                <button id="per-page-dropdown" type="button"
                                    class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage"
                                        :key="show_per_page_index" class="dropdown-item"
                                        @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                </div>
                                <div id="filter-button-div"></div>
                            </div>
                            <a href="javascript:void(0)" @click.prevent="refreshTable"
                                class="btn btn-primary btn-sm ml-2">
                                <i class="la la-refresh"></i> Refresh
                            </a>
                        </div>
                    </div>
                    <!-- Table -->
                    <div class="row mt-3">
                        <div class="col-lg-12">
                            <table class="table table-bordered table-hover table-striped mb-0">
                                <thead>
                                    <tr class="text-center">
                                        <th>Sl</th>
                                        <th>Booking No.</th>
                                        <th>Supplier</th>
                                        <th>Total Qty</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="text-center" v-if="dataLoading">
                                        <th colspan="10">Data Loading. Please wait...</th>
                                    </tr>
                                    <tr v-else v-for="(booking, index) in bookingData" :key="index" class="text-center">
                                        <td>{{ index + 1 }}</td>
                                        <td>
                                            <a href="javascript:void(0)" @click="openBookingModal(booking)">{{
                                                booking.booking_id }}</a>
                                        </td>
                                        <td>{{ booking.supplier.name }}</td>
                                        <td>{{ booking.total_booking_qty }}</td>
                                        <td>
                                            <a class="btn btn-sm btn-info text-white"
                                                :href="'/mcontrading/bookings/' + booking.id + '/edit'">
                                                <i class="las la-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Pagination -->
                <div class="card-footer">
                    <div class="row row-pagination pt-3" v-if="dataLoading === false">
                        <div class="col-sm-12 col-md-12 d-flex justify-content-center">
                            <nav aria-label="Page navigation example">
                                <ul class="pagination justify-content-end">
                                    <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                        <a class="page-link" @click.prevent="getBookingList(options.links.first)"> <i
                                                class="las la-angle-double-left"></i> First </a>
                                    </li>
                                    <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                        <a class="page-link" @click.prevent="getBookingList(options.links.prev)"
                                            title="Previous">
                                            <i class="las la-angle-left"></i>
                                        </a>
                                    </li>

                                    <tr v-for="(pagination, index) in options.links.pagination_links" :key="index"
                                        class="text-center">
                                        <li class="page-item1"
                                            :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                            <a class="page-link" @click.prevent="getBookingList(pagination.url)">
                                                {{ pagination.label }}
                                            </a>
                                        </li>
                                    </tr>

                                    <li class="page-item"
                                        :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                        <a class="page-link" title="Next"
                                            @click.prevent="getBookingList(options.links.next)">
                                            <i class="las la-angle-right"></i>
                                        </a>
                                    </li>
                                    <li class="page-item"
                                        :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                        <a class="page-link" @click.prevent="getBookingList(options.links.last)"> Last
                                            <i class="las la-angle-double-right"></i> </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" tabindex="-1" role="dialog" :class="{ show: showBookingModal }"
                :style="{ display: showBookingModal ? 'block' : 'none' }">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header d-flex flex-column align-items-start">
                            <div class="w-100 d-flex justify-content-between">
                                <h5 class="modal-title">Booking Details</h5>
                            </div>
                            <template v-if="selectedBooking">
                                <div class="w-100 d-flex justify-content-between">
                                    <!-- Left Side -->
                                    <div>
                                        <p><strong>Booking ID:</strong> {{ selectedBooking.booking_id }}</p>
                                        <p><strong>Notes:</strong> {{ selectedBooking.remarks }}</p>
                                    </div>

                                    <!-- Right Side -->
                                    <div class="text-end">
                                        <p><strong>Supplier:</strong> {{ selectedBooking.supplier?.name }}</p>
                                        <p><strong>Total Quantity:</strong> {{ selectedBooking.total_booking_qty }}</p>
                                        
                                    </div>
                                </div>
                            </template>

                        </div>
                        <div class="modal-body">
                            <template
                                v-if="selectedBooking && selectedBooking.booking_child && selectedBooking.booking_child.length">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Product Name</th>
                                            <th>Category</th>
                                            <th>Quantity</th>
                                            <th>UOM</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(child, index) in selectedBooking.booking_child" :key="index">
                                            <td>{{ child?.product?.name }}</td>
                                            <td>{{ attributes.categories[child?.product?.category_id]?.name }}</td>
                                            <td>{{ child.qty }}</td>
                                            <td>{{
                                                attributes.uom[child?.product?.product_unit_id]?.measurement_short_name
                                            }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </template>
                            <p v-else>No booking details data available.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                @click="showBookingModal = false">Close</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>

<script>
export default {
    name: "BookingList",
    data() {
        return {
            selectedBooking: null,
            showBookingModal: false,
            dataLoading: false,
            checkPerPage: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            options: {
                meta: {},
                links: {},
                request: {
                    per_page: 10,
                    search: "",
                },
                filter: {
                    booking_id: "",
                },
            },
            bookingData: [],
        };
    },
    props: ["attributes"],
    mounted() {
        this.getBookingList();
    },
    methods: {
        async getBookingList(url) {
            this.dataLoading = true;

            this.bookingData = [];

            await axios.get((url ? url : '/mcontrading/bookingData'), {
                params: Object.assign(this.options.request, this.options.filter)
            })
                .then((rsp) => {
                    console.log(rsp);
                    this.dataLoading = false;
                    this.bookingData = rsp.data.data;
                    this.options.links = rsp.data.links;
                    this.options.meta = rsp.data.meta;
                    console.log(this.bookingData);
                })
        },
        loadPerPageData(value) {
            this.checkPerPage = value;
            this.options.request.per_page = value === "All" ? this.options.meta.total : value;
        },
        refreshTable() {
            this.options.request.search = "";
            this.options.filter = {
                booking_id: "",
            },
                this.getBookingList();
        },
        openBookingModal(booking) {
            this.selectedBooking = booking;
            this.showBookingModal = true;
        },
        watch: {
            'options.filter.booking_id': function () {
                this.getBookingList();
            },
            "options.request.per_page": function () {
                this.getBookingList();
            },
        },
    },
};
</script>

<style>
.page-item1.active .page-link {
    z-index: 3;
    color: #fff;
    background-color: #089bab;
    border-color: #089bab;
}
</style>