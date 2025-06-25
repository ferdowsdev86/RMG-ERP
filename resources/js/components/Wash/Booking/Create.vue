<template>
    <div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="section-content">
                <div class="panel">
                    <div class="panel-headline top-nav-btn top-nav-adjust">
                        <!-- <router-link :to="{ name: 'bookingList' }">
                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Booking List" class="btn btn-sm btn-primary text-white" ><i class="las la-list"></i> List</a>
                        </router-link> -->
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-2">
                                <div class="form-group has-float-label has-required mb-0">
                                    <v-select v-model="fields.unit_id" :options="attributes.unit" label="hr_unit_short_name" :reduce="hr_unit_short_name=>hr_unit_short_name.hr_unit_id" placeholder="Choose Unit..." id="unit">
                                        <template slot="option.hr_unit_id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.hr_unit_short_name }}</p>
                                          </div>
                                        </template>
                                    </v-select>
                                    <label for="unit">Unit </label>
                                </div>
                            </div>

                            <div class='col-sm-2 p-0'>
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
                            <div class='col-sm-2 pr-0'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <v-select v-model="fields.booking_supplier_id" :options="attributes.booking_supplier" label="sup_name" :reduce="sup_name=>sup_name.sup_id" placeholder="Choose Supplier..." id="supplier" >
                                        <template slot="option.sup_id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.sup_name }}</p>
                                          </div>
                                        </template>
                                    </v-select>
                                    <label for="supplier">Supplier</label>
                                </div>
                            </div>
                            <div class="col-sm-1">
                                <button type="button" class="btn btn-primary btn-sm" @click="bookingFilter()">
                                    <i class="fa fa-search"></i> 
                                </button>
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
    name: "BookingCreate",
    props: ["attrs"],
    data() {
        return {
            pageLoader: false,
            attributes:[],
            fields: {
                unit_id: '',
                buyer_id: '',
                supplier_id: '',
                booking_supplier_id: '',
                shipment_date: '',
                remarks: '',
                description: '',
                booking_category: 'Assort',
                po_status: 'yes',
                zipper_uom:'',
                auto_pi:'',
                all_checked:[],
                library_type:1,
            },
        }
    },
    created() {
        this.loadAttributes();
    },
    methods:{
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/merch/order-booking-create-attributes`)
            .then((response) => {
                console.log(response.data);
                if(response.data.type == 'success'){
                    this.pageLoader = false;
                    this.attributes = response.data.values;
                    // this.fields.carton_types = this.attributes.carton_types;
                    // this.fields.library_type = 1;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },

        bookingFilter(){
            let flag = 0;
            let message = 'Something wrong, please try again!';
            if(this.fields.unit_id === ''){
                flag = 1;
                message = 'Unit fields is required';
            }else if(this.fields.buyer_id === ''){
                flag = 1;
                message = 'Buyer fields is required';
            }else if(this.fields.booking_supplier_id === ''){
                flag = 1;
                message = 'Booking Supplier fields is required';
            }
            if(flag === 0){
                $("#right_modal_common").modal('show');
                this.filterBookSearch();
            }else{
                $.notify(message, 'error');
            }
        },
        
        filterBookSearch(){
            // this.selectedItems = [];
            this.itemLoading = true;
            axios.get(this.url+'/merch/order-booking-get-item', {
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
    }    
}
</script>
