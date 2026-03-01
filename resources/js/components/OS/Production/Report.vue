<template>
    <div>
        <div class="breadcrumbs ace-save-state  top-nav-btn top-nav-adjust" id="breadcrumbs">
            <!-- <router-link :to="{ name: 'os-order-list' }" tag="a" class="btn btn-sm btn-primary text-white"><i class="las la-list-ol"></i> Order List </router-link> -->
        </div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
            <!-- order transfer -->
            <div class="panel">
                <div class="panel-body pb-0">
                    <div class="filter-option row">
                        <div class="col-sm-4 pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <v-select v-model="fields.unit_id" label="shortcode"
                                    :reduce="unit => unit.id"
                                    :filterable="true" :options="unitOptions" id="unit"
                                    placeholder="Type to search unit ..." @input="onChangeOperation">
                                </v-select>
                                <label for="unit"> Unit</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pb-0 pr-0">
                            <div class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.from_date"
                                    class="form-control" id="from-date" required>
                                <label for="from-date">From Date</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pb-0 pr-0">
                            <div class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.to_date"
                                    class="form-control" id="to-date" required>
                                <label for="to-date">To Date</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pb-0 pl-0">
                            <div class="form-group text-center pull-right">
                                <button type="button" class="btn btn-success" @click="dailyProductionLoad"><i class="fa fa-search"></i> Search</button>
                            </div>
                        </div>  
                    </div>
                    
                </div>
            </div>

            <div v-if="resultLoader" class="panel panel-info">
                <div class="panel-body p-1" style="min-height:250px;" >
                    <div class="row" v-if="loader">
                        <div class="col">
                            <div class="panel">
                                <div class="panel-body pt-5">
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
                        </div>
                    </div>
                    <div v-else class="row mx-1" style="overflow-x:scroll;">
                        <div class="col-md-12 px-0">
                            <div class="table-responsive" style="max-height: calc(100vh - 190px)">
                                <table class="table table-bordered table-sm custom-table">
                                  <thead>
                                    <tr class="bg-primary sticky-top">
                                        <th width="2%" class="text-center">#</th>
                                        <th nowrap width="12%" class="text-center">Prod Date</th>
                                        <th width="12%" class="text-center bg-custom">Style</th>
                                        <th class="text-center bg-custom">Order no</th>
                                        <th class="text-center bg-custom">Clr Name</th>
                                        <th class="text-center bg-custom">Clr Qty</th>
                                        <th class="text-center bg-custom">Cutting Qty</th>
                                        <th class="text-center bg-custom">Sewing Qty</th>
                                        <th class="text-center bg-custom">Wash Send</th>
                                        <th class="text-center bg-custom">Wash Receive</th>
                                        <th class="text-center bg-custom">Finish Qty</th>
                                        <th class="text-center bg-custom">Packing Qty</th>
                                        <th class="text-center bg-custom">Ship Qty</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr v-for="(item, index) in result_data.data" :key="index">
                                        <td class="bg-custom">{{ index + 1 }}</td>
                                        <td nowrap class="bg-custom">{{ item.prod_date }}</td>
                                        <td nowrap class="bg-custom">
                                            <a data-toggle="tooltip" data-placement="top" :title="item.style" :data-original-title="item.style">
                                                {{ item.style && item.style.length >= 15 ? item.style.substring(0,15) + ".." : item.style }}
                                            </a>
                                        </td>
                                        <td nowrap class="bg-custom">{{ item.mr_order_code || item.os_order_code }}</td>
                                        <td nowrap class="bg-custom">
                                            {{ item.clr_id }}
                                        </td>
                                        <td class="bg-custom">{{ item.clr_qty | formatNumber }}</td>
                                        <td class="bg-custom">{{ item.cutting_qty | formatNumber }}</td>
                                        <td class="bg-custom">{{ item.sewing_qty | formatNumber }}</td>
                                        <td class="bg-custom">{{ item.wash_send | formatNumber }}</td>
                                        <td class="bg-custom">{{ item.wash_qty | formatNumber }}</td>
                                        <td class="bg-custom">{{ item.finish_qty | formatNumber }}</td>
                                        <td class="bg-custom">{{ item.packing_qty | formatNumber }}</td>
                                        <td class="bg-custom">{{ item.ship_qty | formatNumber }}</td>
                                    </tr> 
                                    <tr v-if="result_data.data.length > 0">
                                      <td colspan="6"><h4 class="text-center">Total</h4></td>
                                      <td class="bg-custom"><h4>{{ result_data.summary.total_cutting | formatNumber }}</h4></td>
                                      <td class="bg-custom"><h4>{{ result_data.summary.total_sewing | formatNumber }}</h4></td>
                                      <td class="bg-custom"><h4>{{ result_data.summary.total_wash_send | formatNumber }}</h4></td>
                                      <td class="bg-custom"><h4>{{ result_data.summary.total_wash | formatNumber }}</h4></td>
                                      <td class="bg-custom"><h4>{{ result_data.summary.total_finish | formatNumber }}</h4></td>
                                      <td class="bg-custom"><h4>{{ result_data.summary.total_packing | formatNumber }}</h4></td>
                                      <td class="bg-custom"><h4>{{ result_data.summary.total_ship | formatNumber }}</h4></td>
                                    </tr> 
                                    <tr v-if="result_data.data.length === 0">
                                      <td colspan="13"><h4 class="text-center">No records found</h4></td>
                                    </tr>
                                  </tbody>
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
import moment from 'moment'

export default {
    name: "OsProductionReport",
    components: {
        //
    },
    data() {
        return {
            base_url: window.location.origin,
            attributes:[],
            pageLoader: false,
            resultLoader: false,
            ordClrLoading: false,
            loader: false,
            total_order_qty: 0,
            selected_ord_clr: [],
            ordClrList: [],
            result_data: {
                data:[],
                users:[]
            },
            search_params:{
                style:'',
                order:'',
                color:'',
                delivery_date:'',
            },
            fields: {
                unit_id: null, // null will represent "All Units"
                from_date: null,
                to_date: null,
            },
        };
    },
    computed: {
        // Create computed property for unit options with "All Units" option
        unitOptions() {
            if (!this.attributes.unit_select_list) return [];
            
            // Add "All Units" option at the beginning of the list
            return [
                { id: null, shortcode: 'All Units', name: 'All Units' },
                ...this.attributes.unit_select_list
            ];
        }
    },
    created() {
        var now = moment(new Date());
        this.fields.from_date = moment(now).format('YYYY-MM-DD');
        this.fields.to_date = moment(now).format('YYYY-MM-DD');
        this.loadAttributes();
    },
    filters: {
        formatNumber(value) {
            if (!value) return '0';
            return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }
    },
    methods: {
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/os-production-entry-attributes`)
            .then((response) => {
                if(response.data.type == 'success'){
                    this.attributes = response.data.values;
                    this.pageLoader = false;
                    
                    // Optional: Set default unit to "All Units" (null)
                    this.fields.unit_id = null;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
                this.pageLoader = false;
            })
        },
        dailyProductionLoad() {
            let flag = 0;
            let self = this;
            
            // Unit ID can be null (for All Units), so no validation needed
            if (this.fields.from_date === null) {
                flag = 1;
            }
            if (this.fields.to_date === null) {
                flag = 1;
            }
            
            if (flag === 0) {
                this.result_data = { data: [], summary: {} };
                this.loader = true;
                this.resultLoader = true;
                
                axios.get(this.base_url + '/os-production-report-data', {
                    params: self.fields
                })
                .then(response => {
                    if (response.data.type === 'success') {
                        this.result_data = response.data.values;
                        this.loader = false;
                    } else {
                        $.notify(response.data.message, response.data.type);
                        this.loader = false;
                    }
                })
                .catch(error => {
                    this.loader = false;
                    if (error && error.response && (error.response.status == 419 || error.response.status == 401)) {
                        $.notify("Your session has expired. Redirect to login in 3 second.", "error");

                        setTimeout(() => {
                            window.location.replace(`${window.location.origin}/login`);
                        }, 3000);
                    } else {
                        $.notify('An error occurred while fetching data', 'error');
                    }
                });
            } else {
                $.notify('Please select from date and to date', 'error');
            }
        },
        
        onChangeOperation() {
            this.resultLoader = false;
            this.result_data = { data: [], summary: {} };
        },
    }
};
</script>

<style>
ul.vs__dropdown-menu {
    z-index: 1111 !important;
}
</style>

<style scoped>
    .lh-add{
        line-height:20px;
    }
    ul.vs__dropdown-menu {
       z-index: 1111 !important;
    }
    .bg-custom {
        padding-left:5px;
        padding-right:5px;
        vertical-align: middle;
        text-align: center;
    }
    .sticky-top {
        position: sticky;
        top: 0;
        z-index: 10;
    }
</style>