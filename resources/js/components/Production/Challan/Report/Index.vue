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
                                :options="[
                                    {
                                        key: 0,
                                        label: 'Export',
                                    },
                                    {
                                        key: 1,
                                        label: 'General',
                                    },
                                    {
                                        key: 2,
                                        label: 'Wash',
                                    },
                                    {
                                        key: 4,
                                        label: 'Rewash',
                                    },
                                    {
                                        key: 5,
                                        label: 'GSL production',
                                    },
                                ]" label="label" :reduce="(label) => label.key" @input="resetData()" placeholder="Select Challan Type...">
                            </v-select>
                            <label for="challan_type">Challan Type</label>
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
                    <div class="col-2 py-0 my-0">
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
                <Report :challan_data="challan_data" :loader="loader" />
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
                send_receive:'',
            }

        };
    },
    props: ["data"],
    mounted() { },
    created() { },
    computed: {},
    methods: {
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
            } else if(![0,1,2,4,5].includes(this.fields.challan_type)){
                $.notify("Challan type is required", "error");
            } else if(parseInt(this.fields.challan_type) === 2 && !this.fields.send_receive){
                $.notify("Status is required", "error");
            }else {
                this.challan_data = null;
                this.ReportSection = true;
                this.loader = true;
                setTimeout(() => {
                    document.getElementById("reportSection").scrollIntoView({ behavior: "smooth", block: "end", inline: "nearest" });
                }, 10)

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
