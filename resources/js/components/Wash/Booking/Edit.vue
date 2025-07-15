<template>
    <div>
        <div class="card card-info">
            <div class="card-header py-2 d-flex align-items-center justify-content-between">
                <h3 class="card-title mb-0"><i class="fa fa-list"></i> Booking Edit</h3>
                <div class="card-tool">
                    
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
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "BookingEdit",
    props: [],
    data() {
        return {
            saveBtnLoader: false,
            saveBtnDisable: false,
            pageLoader: false,
            modalLoader: false,
            url: window.location.origin,
            attributes:[],
            rspData: [],
            brands: [],
            bookingStatus:[
                {key:'Done', value:1},
                {key:'Not Done', value:0}
            ],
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
        this.loadAttributes();
    },
    methods:{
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
        getBrand(){
            this.brands = this.attributes.brands.filter(item => this.fields.buyer_id.includes(item.b_id));
            console.log(this.brands);
        },
    }
}
</script>
<style scoped>
.table td, .table th{
    vertical-align: middle;
}
</style>