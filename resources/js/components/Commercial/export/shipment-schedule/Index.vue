<template>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-info">
            <div class="panel-body">
                <div class="col-md-12">
                    <div class="panel panel-info">
                        <div class="panel-body pb-0">
                            <div class="row">

                                <div class="col-sm-3 px-1">
                                    <!-- Start :: Brand Select Box -->
                                    <div class="form-group m-0 has-float-label select-search-group">
                                        <v-select
                                            v-model="query.unit"
                                            multiple id="unit"
                                            :options="attributes.units"
                                            label="hr_unit_short_name"
                                            :reduce="(unit) => unit.hr_unit_id"
                                            placeholder="Choose Unit..."
                                        ></v-select>
                                        <label for="unit">Unit</label>
                                    </div>
                                    <!-- End :: Brand Select Box -->
                                </div>
                                <div class="col-md-3 px-1">
                                    <div class="form-group m-0 has-float-label select-search-group">
                                        <v-select
                                            v-model="query.buyer"
                                            multiple
                                            :options="attributes.buyers"
                                            label="b_name"
                                            :reduce="(buyer) => buyer.b_id"
                                            placeholder="Choose Buyer..."
                                        ></v-select>
                                        <label for="buyer">Buyer</label>
                                    </div>
                                </div>
                                <div class="col-md-3 px-1">
                                    <!-- Start :: Brand Select Box -->
                                    <div class="form-group m-0 has-float-label select-search-group">
                                        <v-select
                                            v-model="query.brand"
                                            multiple
                                            :options="attributes.brands"
                                            label="br_name"
                                            :reduce="(brand) => brand.br_id"
                                            placeholder="Choose Brand..."
                                        ></v-select>
                                        <label for="brand">Brand</label>
                                    </div>
                                    <!-- End :: Brand Select Box -->
                                </div>
                                <div class="col-md-3 px-1">
                                    <!-- Start :: Style Select Box -->
                                    <div class="form-group m-0 has-float-label select-search-group">
                                        <v-select
                                            v-model="query.style"
                                            multiple
                                            :options="attributes.styles"
                                            label="stl_no"
                                            :reduce="(style) => style.stl_id"
                                            placeholder="Choose Style..."
                                        ></v-select>
                                        <label for="style">Style</label>
                                    </div>
                                    <!-- End :: Style Select Box -->
                                </div>
                                <div class="col-md-3 px-1">
                                    <!-- Start :: Order Select Box -->
                                    <div class="form-group m-0 has-float-label select-search-group">
                                        <v-select
                                            v-model="query.order" multiple
                                            :options="attributes.orders"
                                            label="order_code"
                                            :reduce="(order) => order.order_id"
                                            placeholder="Choose Order..."
                                        ></v-select>
                                        <label for="order">Order</label>
                                    </div>
                                    <!-- End :: Order Select Box -->
                                </div>
                                <div class="col-md-3 px-1">
                                    <!-- Start :: PO Number Input Box -->
                                    <div class="form-group m-0 has-float-label select-search-group">
                                        <v-select
                                            v-model="query.po_no" multiple
                                            :options="attributes.po_list"
                                            label="po_no"
                                            :reduce="(po) => po.po_id"
                                            placeholder="Choose PO..."
                                        ></v-select>
                                        <label for="po_no">PO No.</label>
                                    </div>
                                    <!-- End :: PO Number Input Box -->
                                </div>
                                <div class="col-md-4 px-1">
                                    <div class="row">
                                        <div class="col-md-4 pl-3 pt-1">
                                            <div class="form-inline m-0">
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input
                                                        type="radio"
                                                        id="form-week"
                                                        class="date_type custom-control-input"
                                                        v-model="query.date_type"
                                                        value="week"
                                                        checked/>
                                                    <label
                                                        class="custom-control-label cursor-pointer"
                                                        for="form-week">
                                                        Week
                                                    </label>
                                                </div>

                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input
                                                        type="radio"
                                                        id="form-range"
                                                        class="date_type custom-control-input"
                                                        v-model="query.date_type"
                                                        value="range"
                                                    />
                                                    <label
                                                        class="custom-control-label cursor-pointer"
                                                        for="form-range"
                                                    >
                                                        Range
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-8 p-0">
                                            <div class="col-md-12 px-0" v-if="query.date_type === 'week'">
                                                <div class="form-group m-0 has-float-label"
                                                    >
                                                    <input type="week" id="week"
                                                        v-model="query.week"
                                                        placeholder="Enter week"
                                                        required="required"
                                                        autocomplete="off"
                                                        class="form-control"
                                                    />
                                                    <label for="week">Week</label>
                                                </div>
                                            </div>
                                            <div class="col-md-12 px-0" id="range-form" v-if="query.date_type === 'range'">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group m-0 has-float-label">
                                                            <input
                                                                type="date"
                                                                v-model="query.from_date"
                                                                @change="setFromDate"
                                                                class="report_date datepicker form-control"
                                                                id="from_date"
                                                                placeholder="Y-m-d"
                                                                autocomplete="off"
                                                            />
                                                            <label for="from_date">From Delivery Date</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 pl-2">
                                                        <div class="form-group m-0 has-float-label">
                                                            <input
                                                                type="date"
                                                                v-model="query.to_date"
                                                                @change="setToDate"
                                                                class="report_date datepicker form-control"
                                                                id="to_date"
                                                                placeholder="Y-m-d"
                                                                autocomplete="off"
                                                            />
                                                            <label for="to_date">To Delivery Date</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                
                                            </div>
                                        </div>
                                    
                                    </div>
                                    
                                    
                                </div>
                                
                                <div class="col-md-2">
                                    <div class="form-group m-0 text-center pull-right">
                                        <button
                                            type="button"
                                            class="btn btn-success"
                                            @click="getData()"
                                        >
                                            <i class="fa fa-search"></i> Search
                                        </button>
                                    </div>
                                </div>
                            
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="panel panel-info">
            <div class="panel-body">
                <div class="col-md-12">
                    <table class="table table-hover table-bordered table-striped table-sm">
                  <thead>
                    <tr>
                        <th scope="col" class="text-center">SL</th>
                        <th class="capitalize cursor-pointer text-center">unit</th>
                        <th class="capitalize cursor-pointer text-center">style</th>
                        <th class="capitalize cursor-pointer text-center">order no</th>
                        <th class="capitalize cursor-pointer text-center">buyer</th>
                        <th class="capitalize cursor-pointer text-center">brand</th>
                        <th class="capitalize cursor-pointer text-center">po no</th>
                        <th class="capitalize cursor-pointer text-center">country</th>
                        <th class="capitalize cursor-pointer text-center">po qty></th>
                        <th class="capitalize cursor-pointer text-center">color name</th>
                        <th class="capitalize cursor-pointer text-center">color qty</th>
                        <th class="capitalize cursor-pointer text-center">Carton Qty</th>
                        <th class="capitalize cursor-pointer text-center">Carton Size</th>
                        <th class="capitalize cursor-pointer text-center">final inspection <br>date</th>
                        <th class="capitalize cursor-pointer text-center">po ex fty</th>
                        <th class="cursor-pointer text-center">Time Of<br>Delivery</th>
                        <th class="cursor-pointer text-center">CM</th>
                        <th class="cursor-pointer text-center">FOB</th>
                        <th class="cursor-pointer text-center">Wash</th>
                        <th class="cursor-pointer text-center">SMV</th>
                        
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-show="!tableData.length"><td class="text-center text-danger" colspan="8">No Data Found</td></tr>
                    <tr v-show="tableData.length" v-for="(item, i) in tableData" :key="i">
                      <td class="text-center">{{ i+1 }}</td>
                      <td class="text-left">{{ item.unit }}</td>
                      <td class="text-left">{{ item.style }}</td>
                      <td class="text-left">{{ item.order_no }}</td>
                      <td class="text-center">{{ item.buyer }}</td>
                      <td class="text-center">{{ item.brand }}</td>
                      <td class="text-center">{{ item.po_no }}</td>
                      <td class="text-center">{{ item.country }}</td>
                      <td class="text-center">{{ item.po_qty }}</td>
                      <td class="text-center">{{ item.color_name }}</td>
                      <td class="text-center">{{ item.color_qty }}</td>
                      <td class="text-center">{{ item.carton_qty }}</td>
                      <td class="text-center">{{ item.carton_size }}</td>
                      <td class="text-center">{{ item.final_inspection_date }}</td>
                      <td class="text-center">{{ item.po_ex_fty }}</td>
                      <td class="text-center">{{ item.tod }}</td>
                      <td class="text-center">{{ item.cm }}</td>
                      <td class="text-center">{{ item.fob }}</td>
                      <td class="text-center">{{ item.wash }}</td>
                      <td class="text-center">{{ item.smv }}</td>
                    </tr>
                  </tbody>
                </table>
                <br>
                <pagination v-if="pagination.last_page > 1" :pagination="pagination" :offset="5" 
                  @paginate="getData()"
                  />
                </div>
            </div>
        </div>
    </div>
</div>
    
</template>

<script>
import Pagination from '../../../Pagination.vue';
export default {
    name: "ShipmentScheduleList",
    components:{
      Pagination
    },
    data() {
        return {
            tableData:[],
            query: {
                unit: [],
                buyer: [],
                brand: [],
                style: [],
                order: [],
                po_no: [],
                date_type: "week",
                week: "",
                from_date: "",
                to_date: "",
            },
            pagination: {
                current_page: 1
            },
            limit:15,
            per_page_data:[5, 10, 15, 25, 50, 100, 1000, 10000, "All"]
        };
    },

    props: ["attributes"],
    created() {
        this.getData();
    },
    methods: {
        getData() {
            const query = $.param(this.query);
            axios
                .get("shipment_schedule_data?page=" + this.pagination.current_page + "&limit="+this.limit+"&"+ query)
                .then(res => {
                    // console.log(res);
                    this.tableData = res.data.data;
                    this.pagination = res.data.meta;

                })
                .catch(e => {
                    console.log(e);
                });
        },
        reload() {
            this.query = {
                unit: [],
                buyer: [],
                brand: [],
                style: [],
                order: [],
                po_no: [],
                date_type: "week",
                week: "",
                from_date: "",
                to_date: "",
            };
            this.pagination = {
                current_page: 1
            },
            this.getData();
        },

    },
};
</script>
<style></style>
