<template>
    <div>
        <div class="panel">
            <div class="panel-body panel-info">
                <div class="row">
                    <div class="col-2">
                        <div class="form-group has-float-label select-search-group">
                            <input type="date" v-model="fields.from_date" class="report_date datepicker form-control"
                                id="to_date_from" placeholder="Y-m-d" @change="setFromDate" autocomplete="off" />
                            <label for="ex_factory_from">Challan From Date</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group has-float-label select-search-group">
                            <input type="date" v-model="fields.to_date" @change="setToDate"
                                class="report_date datepicker form-control" id="to_date" placeholder="Y-m-d"
                                autocomplete="off" />
                            <label for="ex_factory_to">Challan To Date</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group has-float-label select-search-group">
                            <input type="text" id="challan_no" v-model="fields.challan_no"
                                placeholder="Enter Challan No" autocomplete="off" class=" form-control" />
                            <label for="challan_no"> Challan #</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group has-float-label select-search-group">
                            <input type="text" id="vehicle_no" v-model="fields.vehicle_no"
                                placeholder="Enter Vehicle No" autocomplete="off" class=" form-control" />
                            <label for="vehicle_no"> Vehicle #</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group has-float-label select-search-group">
                            <input type="text" id="lock_no" v-model="fields.lock_no" placeholder="Enter Lock No"
                                autocomplete="off" class=" form-control" />
                            <label for="lock_no"> Lock #</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group has-float-label select-search-group">
                            <v-select v-model="fields.buyer_id" multiple :options="Object.values(data.buyer)"
                                label="b_shortname" :reduce="(buyer) => buyer.b_id" placeholder="Choose Buyer...">
                            </v-select>
                            <label for="buyer">Buyer</label>
                        </div>
                    </div>
                </div>
                <div class="row py-0 my-0">
                    <div class="col-2 py-0 my-0">
                        <div class="form-group has-float-label ">
                            <v-select id="challan_type" class="select-data has-required" v-model="fields.challan_type"
                                :options="challan_types" label="key" :reduce="(label) => label.value" @input="resetData()" placeholder="Select Challan Type...">
                            </v-select>
                            <label for="challan_type">Challan Type</label>
                        </div>
                    </div>
                    <div class="col-2 py-0 my-0" v-if="parseInt(fields.challan_type) === 2">
                        <div class="form-group has-float-label ">
                            <v-select id="wash_type" class="select-data has-required" v-model="fields.wash_type"
                                :options="wash_challan_types" label="key" :reduce="(label) => label.value" placeholder="Select Wash Type...">
                            </v-select>
                            <label for="wash_type">Wash Type</label>
                        </div>
                    </div>
                    <div class="col-2 py-0 my-0" v-if="fields.challan_type && [2,4,5].includes(parseInt(fields.challan_type))">
                        <div class="form-group has-float-label ">
                            <v-select id="challan_type" class="select-data has-required" v-model="fields.send_receive"
                                :options="[
                                    {
                                        key: 1,
                                        label: 'Send',
                                    },
                                    {
                                        key: 2,
                                        label: 'Receive',
                                    }
                                ]" label="label" :reduce="(label) => label.key" placeholder="Select Please...">
                            </v-select>
                            <label for="challan_type">Status</label>
                        </div>
                    </div>
                    <div class="col-2 py-0 my-0">
                        <div class="form-group has-float-label select-search-group">
                            <v-select v-model="fields.unit_id" multiple :options="Object.values(data.unit)"
                                label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose Unit...">
                            </v-select>
                            <label for="unit">Unit</label>
                        </div>
                    </div>
                    <div class="col-2 py-0 my-0" v-if="parseInt(fields.challan_type) !== 2">
                        <div class="form-group has-float-label select-search-group" >
                            <v-select
                                @search="onSearchOrder"
                                v-model="fields.order_id"
                                :options="ordersList"
                                label="order_code"
                                :reduce="(order) => order.order_id"
                                placeholder="Choose Order...">
                                <template slot="no-options">
                                    Type to search Order No. ...
                                </template>
                            </v-select>
                            <label for="order">Order</label>
                        </div>
                    </div>
                    <div class="col-md-2 py-0 my-0"  v-if="parseInt(fields.challan_type) === 2">
                        <!-- Start :: Style Select Box -->
                        <div class="form-group mb-0 has-float-label select-search-group">
                            <v-select v-model="style_items" multiple :options="Object.values(style_list)"
                                label="stl_no" @search="onStyleSearch" :filterable="true" @close="style_list = style_items"
                                placeholder="Choose Style..." :close-on-select="true" clear-search-on-select></v-select>
                            <label for="style">Style</label>
                        </div>
                        <!-- End :: Style Select Box -->
                    </div>
                    <div class="col-md-2 py-0 my-0"  v-if="parseInt(fields.challan_type) === 2">
                        <!-- Start :: Order Select Box -->
                        <div class="form-group mb-0 has-float-label select-search-group">
                            <v-select v-model="order_items" multiple :options="Object.values(order_list)" :filterable="true"
                                label="order_code" @search="onOrderSearch"  @close="order_list = order_items"
                                placeholder="Choose Order..." :close-on-select="true" clear-search-on-select></v-select>
                            <label for="order">Order</label>
                        </div>
                        <!-- End :: Order Select Box -->
                    </div>
                    <div class="col-md-2 py-0 my-0"  v-if="parseInt(fields.challan_type) === 2">
                        <!-- Start :: PO Number Input Box -->
                        <div class="form-group mb-0 has-float-label select-search-group">
                            <v-select v-model="po_items" multiple :options="Object.values(po_list)" :filterable="true"
                                label="po_text"  @search="onPOSearch" @close="po_list = po_items"
                                placeholder="Choose PO..." :close-on-select="true" clear-search-on-select></v-select>
                            <label for="po_id">PO No.</label>
                        </div>
                        <!-- End :: PO Number Input Box -->
                    </div>
                    <!-- :class="fields.challan_type && [2,4,5].includes(parseInt(fields.challan_type)) ? 'col-6' : 'col-8'" -->
                    <div class="col-2 py-0 my-0"  >
                        <div class="form-group text-center pull-right">
                            <button type="button" class="btn btn-success" @click="filter()">
                                <i class="fa fa-search"></i> Generate
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel" id="reportSection" v-if="ReportSection">
            <div class="panel-body panel-info">
                <Report :challan_data="challan_data" :report_fields="report_fields" :loader="loader" />
            </div>
        </div>

    </div>


</template>

<script>

import Report from "./Report.vue";

export default {
    name: "Challan_Report",
    components: {
        Report
    },
    data() {
        return {
            ReportSection: false,
            challan_data: null,
            report_fields:{},
            loader: true,
            ordersList: [],
            fields: {
                from_date: "",
                to_date: "",
                challan_no: "",
                vehicle_no: "",
                lock_no: "",
                order_id: "",
                buyer_id: [],
                unit_id: [],
                challan_type: null,
                wash_type: null,
                send_receive:'',
                download:null,
                style: [],
                order: [],
                po_id: [],
            },
            challan_types:[{key:'Export', value:0},{key:'General/Get Pass',value:1},{key:'Wash',value:2},{key:'RM/Garments',value:3}],
            wash_challan_types:[{key:'Wash',value:1},{key:'Rewash',value:2},{key:'Reinstone',value:3},{key:'Return Production',value:4}],
            style_items:[],
            order_items:[],
            po_items:[],
            delayTimeout:null,
            style_list:[],
            order_list:[],
            po_list: [],
        };
    },
    props: ["data"],
    mounted() { },
    created() { },
    computed: {},
    methods: {
        onStyleSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    axios.get(`/production/ind-style-list?search_text=${search}`)
                        .then((response) => {
                            const selected = Array.isArray(this.style_items)
                                ? this.style_items
                                : [];

                            const results = Array.isArray(response.data)
                                ? response.data
                                : Object.values(response.data); 

                            const map = new Map();

                            selected.forEach(item => map.set(item.stl_id, item));
                            results.forEach(item => map.set(item.stl_id, item));

                            this.style_list = Array.from(map.values());
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },

        onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    axios.get(`/production/buyer-order-list?search_text=${search}&b_id=`)
                        .then((response) => {
                             const selected = Array.isArray(this.order_items)
                                ? this.order_items
                                : [];

                            const results = Array.isArray(response.data)
                                ? response.data
                                : Object.values(response.data);

                            const map = new Map();

                            selected.forEach(item => map.set(item.order_id, item));
                            results.forEach(item => map.set(item.order_id, item));

                            this.order_list = Array.from(map.values());
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
        onPOSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    axios.get(`/production/newchallan/buyer-po-list?po_no=${search}&b_id=`)
                        .then((response) => {

                            const selected = Array.isArray(this.po_items)
                                ? this.po_items
                                : [];

                            const results = Array.isArray(response.data)
                                ? response.data
                                : Object.values(response.data);

                            const map = new Map();

                            selected.forEach(item => map.set(item.po_id, item));
                            results.forEach(item => map.set(item.po_id, item));

                            this.po_list = Array.from(map.values());
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
        resetData()
        {
            this.challan_data = [];
            this.fields.send_receive = '';
        },
        setFromDate() {
            if (this.fields.from_date) {
                this.fields.to_date = this.fields.from_date;
            }
        },
        setToDate() {
            if (this.fields.from_date === "") {
                $.notify("From date is required", "error");
            } else if (this.fields.from_date && this.fields.to_date) {
                if (
                    Date.parse(this.fields.to_date) <
                    Date.parse(this.fields.from_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },
        filter() {
            if ((this.fields.from_date == '' && this.fields.to_date != '') || (this.fields.from_date != '' && this.fields.to_date == '')) {
                if (this.fields.from_date == "") {
                    $.notify("From date is required", "error");
                }
                if (this.fields.to_date == "") {
                    $.notify("To date is required", "error");
                }
            } else if(![0,1,2,3].includes(this.fields.challan_type)){
                $.notify("Challan type is required", "error");
            } else if(parseInt(this.fields.challan_type) === 2 && !this.fields.send_receive){
                $.notify("Status is required", "error");
            }else {
                this.challan_data = null;
                this.report_fields = {};
                this.ReportSection = true;
                this.loader = true;
                setTimeout(() => {
                    document.getElementById("reportSection").scrollIntoView({ behavior: "smooth", block: "end", inline: "nearest" });
                }, 10)

                this.fields.style = this.style_items.length ? Object.values(this.style_items).map(st => st.stl_id) : [];
                this.fields.order = this.order_items.length ? Object.values(this.order_items).map(ord => ord.order_id) : [];
                this.fields.po_id = this.po_items.length ? Object.values(this.po_items).map(po => po.po_id) : [];

                axios
                    .get("/production/newchallan/report/get_challan_data", {
                        params: {
                            fields: this.fields
                        },
                    })
                    .then((response) => {
                        if (response.data.status) {
                            this.loader = false;
                            this.challan_data = response.data.value;
                            this.report_fields = response.data.fields;
                        } else {
                            console.log(response.data.message);
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
            }
        },
        onSearchOrder(search, loading) {
            if (search.length) {
                search = search.trim()
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    axios.get('/merch/search/get-order-search', {
                        params: {
                          keyword: search
                        }
                    })
                    .then((response) => {
                        // console.log(response);
                        this.ordersList = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
                    .finally(() => {
                        loading(false);
                    });
                }, 1000);
            }
        },
    },
};
</script>
<style scoped>

</style>
